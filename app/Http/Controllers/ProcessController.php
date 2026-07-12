<?php

namespace App\Http\Controllers;

use App\Models\ProcessingHistory;
use App\Services\PdfService;
use App\Services\ImageService;
use App\Services\OfficeService;
use App\Services\ArchiveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProcessController extends Controller
{
    private PdfService $pdfService;
    private ImageService $imageService;
    private OfficeService $officeService;
    private ArchiveService $archiveService;

    public function __construct()
    {
        // auth middleware applied per-route for history/download only
        $this->pdfService    = new PdfService();
        $this->imageService  = new ImageService();
        $this->officeService = new OfficeService();
        $this->archiveService = new ArchiveService();
    }

    public function process(Request $request, string $category, string $tool)
    {
        $user = auth()->user();

        // ── Guest limits ──────────────────────────────────────────────
        $maxFileSize        = 52428800; // 50 MB
        $dailyLimit         = 20;

        if ($user) {
            // Authenticated: use subscription limits
            $subscription    = $user->getOrCreateSubscription();
            $maxFileSize     = $subscription->max_file_size;
            $dailyLimit      = $subscription->daily_processing_limit;

            // Check daily processing limit
            $todayCount = ProcessingHistory::where('user_id', $user->id)
                ->whereDate('created_at', today())
                ->count();

            if ($todayCount >= $dailyLimit) {
                return response()->json([
                    'error' => 'Daily processing limit reached. Upgrade to Pro for unlimited processing.',
                ], 429);
            }
        } else {
            // Guest: IP-based rate limit
            $ip = $request->ip();
            $todayCount = ProcessingHistory::where('ip_address', $ip)
                ->whereNull('user_id')
                ->whereDate('created_at', today())
                ->count();

            if ($todayCount >= $dailyLimit) {
                return response()->json([
                    'error' => 'Guest daily limit reached. Please sign up for a free account to continue.',
                ], 429);
            }
        }

        // Validate files exist
        if (!$request->hasFile('files')) {
            return response()->json(['error' => 'No files uploaded'], 400);
        }

        $files = $request->file('files');
        
        // Normalize to array (Laravel returns single object if not multiple)
        if (!is_array($files)) {
            $files = [$files];
        }
        
        $inputFiles = [];

        foreach ($files as $file) {
            if ($file->getSize() > $maxFileSize) {
                return response()->json([
                    'error' => "File {$file->getClientOriginalName()} exceeds the " . round($maxFileSize / 1048576) . 'MB size limit.',
                ], 413);
            }
            $inputFiles[] = $file;
        }

        // Ensure output directory exists
        $outputDir = storage_path('app/public');
        if (!is_dir($outputDir)) {
            mkdir($outputDir, 0755, true);
        }

        try {
            $result = match ($category) {
                'pdf'     => $this->processPdf($tool, $inputFiles, $request),
                'image'   => $this->processImage($tool, $inputFiles, $request),
                'office'  => $this->processOffice($tool, $inputFiles, $request),
                'archive' => $this->processArchive($tool, $inputFiles, $request),
                default   => throw new \InvalidArgumentException("Unknown category: $category"),
            };

            // Verify output file was actually created
            if (!file_exists($result['output'])) {
                throw new \RuntimeException('Output file was not created. Processing may have failed silently.');
            }

            // Create processing history
            $history = ProcessingHistory::create([
                'user_id'          => $user?->id,
                'tool_name'        => $tool,
                'tool_category'    => $category,
                'input_file_name'  => $inputFiles[0]->getClientOriginalName(),
                'output_file_name' => $result['output_name'],
                'output_file_path' => $result['output'],
                'input_file_size'  => $inputFiles[0]->getSize(),
                'output_file_size' => $result['size'] ?? 0,
                'status'           => 'success',
                'ip_address'       => $request->ip(),
            ]);

            return response()->json([
                'success'      => true,
                'download_url' => $result['download_url'],
                'output_name'  => $result['output_name'],
                'size'         => $result['size'] ?? 0,
                'message'      => $result['message'] ?? 'Processing complete!',
                'history_id'   => $history->id,
            ]);

        } catch (\Throwable $e) {
            Log::error('YUFILE Processing Error: ' . $e->getMessage(), [
                'tool'     => $tool,
                'category' => $category,
                'user_id'  => $user?->id,
                'trace'    => $e->getTraceAsString(),
            ]);

            try {
                ProcessingHistory::create([
                    'user_id'         => $user?->id,
                    'tool_name'       => $tool,
                    'tool_category'   => $category,
                    'input_file_name' => $inputFiles[0]?->getClientOriginalName() ?? 'unknown',
                    'status'          => 'failed',
                    'error_message'   => $e->getMessage(),
                    'ip_address'      => $request->ip(),
                ]);
            } catch (\Throwable $dbErr) {
                Log::error('YUFILE DB History Error: ' . $dbErr->getMessage());
            }

            return response()->json([
                'error' => 'Processing failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function processPdf(string $tool, array $inputFiles, Request $request): array
    {
        $tempDir = storage_path('app/temp/' . uniqid('pdf_'));
        mkdir($tempDir, 0755, true);

        return match ($tool) {
            'merge-pdf'     => $this->handlePdfMerge($inputFiles, $tempDir),
            'split-pdf'     => $this->handlePdfSplit($inputFiles, $tempDir),
            'compress-pdf'  => $this->handlePdfCompress($inputFiles, $tempDir, $request),
            'rotate-pdf'    => $this->handlePdfRotate($inputFiles, $tempDir, $request),
            'unlock-pdf'    => $this->handlePdfUnlock($inputFiles, $tempDir, $request),
            'protect-pdf'   => $this->handlePdfProtect($inputFiles, $tempDir, $request),
            'watermark-pdf' => $this->handlePdfWatermark($inputFiles, $tempDir, $request),
            'remove-pages'  => $this->handlePdfRemovePages($inputFiles, $tempDir, $request),
            'extract-pages' => $this->handlePdfExtractPages($inputFiles, $tempDir, $request),
            'page-number'   => $this->handlePdfPageNumber($inputFiles, $tempDir),
            'organize-pdf'  => $this->handlePdfOrganize($inputFiles, $tempDir, $request),
            default         => throw new \InvalidArgumentException("Unknown PDF tool: $tool"),
        };
    }

    private function processImage(string $tool, array $inputFiles, Request $request): array
    {
        $tempDir = storage_path('app/temp/' . uniqid('img_'));
        mkdir($tempDir, 0755, true);

        return match ($tool) {
            'compress-image'  => $this->handleImageCompress($inputFiles, $tempDir, $request),
            'resize-image'    => $this->handleImageResize($inputFiles, $tempDir, $request),
            'crop-image'      => $this->handleImageCrop($inputFiles, $tempDir, $request),
            'rotate-image'    => $this->handleImageRotate($inputFiles, $tempDir, $request),
            'convert-jpg-png' => $this->handleImageConvert($inputFiles, $tempDir, 'png'),
            'convert-png-jpg' => $this->handleImageConvert($inputFiles, $tempDir, 'jpg'),
            'convert-webp-jpg'=> $this->handleImageConvert($inputFiles, $tempDir, 'jpg'),
            'convert-jpg-webp'=> $this->handleImageConvert($inputFiles, $tempDir, 'webp'),
            'convert-png-webp'=> $this->handleImageConvert($inputFiles, $tempDir, 'webp'),
            default           => throw new \InvalidArgumentException("Unknown Image tool: $tool"),
        };
    }

    private function processOffice(string $tool, array $inputFiles, Request $request): array
    {
        $tempDir = storage_path('app/temp/' . uniqid('office_'));
        mkdir($tempDir, 0755, true);

        return match ($tool) {
            'word-to-pdf'        => $this->handleOfficeConvert($inputFiles, $tempDir, 'word'),
            'excel-to-pdf'       => $this->handleOfficeConvert($inputFiles, $tempDir, 'excel'),
            'powerpoint-to-pdf'  => $this->handleOfficeConvert($inputFiles, $tempDir, 'powerpoint'),
            'pdf-to-image'       => $this->handlePdfToImage($inputFiles, $tempDir),
            default              => throw new \InvalidArgumentException("Unknown Office tool: $tool"),
        };
    }

    private function processArchive(string $tool, array $inputFiles, Request $request): array
    {
        $tempDir = storage_path('app/temp/' . uniqid('archive_'));
        mkdir($tempDir, 0755, true);

        return match ($tool) {
            'zip-creator'  => $this->handleZipCreate($inputFiles, $tempDir, $request),
            'zip-extractor'=> $this->handleZipExtract($inputFiles, $tempDir),
            default        => throw new \InvalidArgumentException("Unknown Archive tool: $tool"),
        };
    }

    // ======== Helpers ========

    /**
     * Save an uploaded file to temp and return its absolute path
     */
    private function storeTemp($file): string
    {
        $storedPath = $file->store('temp', 'local');
        return storage_path("app/private/{$storedPath}");
    }

    /**
     * Build result array
     */
    private function result(string $outputName, string $outputPath): array
    {
        $url = Storage::disk('public')->url($outputName);

        return [
            'output'      => $outputPath,
            'output_name' => $outputName,
            'download_url'=> $url,
            'size'        => file_exists($outputPath) ? filesize($outputPath) : 0,
            'message'     => 'Processing complete! Your file is ready for download.',
        ];
    }

    // ======== PDF Handlers ========

    private function handlePdfMerge(array $inputFiles, string $tempDir): array
    {
        $filePaths = [];
        foreach ($inputFiles as $file) {
            $filePaths[] = $this->storeTemp($file);
        }

        $outputName = 'merged_' . uniqid() . '.pdf';
        $outputPath = storage_path("app/public/{$outputName}");
        $this->pdfService->merge($filePaths, $outputPath);

        foreach ($filePaths as $p) @unlink($p);

        return $this->result($outputName, $outputPath);
    }

    private function handlePdfSplit(array $inputFiles, string $tempDir): array
    {
        $filePath  = $this->storeTemp($inputFiles[0]);
        $outputDir = $tempDir . '/split';
        mkdir($outputDir, 0755, true);

        $files = $this->pdfService->split($filePath, $outputDir);

        $zipName = 'split_' . uniqid() . '.zip';
        $zipPath = storage_path("app/public/{$zipName}");
        $this->archiveService->createZip($files, $zipPath);

        @unlink($filePath);

        return $this->result($zipName, $zipPath);
    }

    private function handlePdfCompress(array $inputFiles, string $tempDir, Request $request): array
    {
        $quality    = (int) $request->input('quality', 60);
        $filePath   = $this->storeTemp($inputFiles[0]);
        $outputName = 'compressed_' . uniqid() . '.pdf';
        $outputPath = storage_path("app/public/{$outputName}");
        $this->pdfService->compress($filePath, $outputPath, $quality);
        @unlink($filePath);
        return $this->result($outputName, $outputPath);
    }

    private function handlePdfRotate(array $inputFiles, string $tempDir, Request $request): array
    {
        $degrees    = (int) $request->input('degrees', 90);
        $filePath   = $this->storeTemp($inputFiles[0]);
        $outputName = 'rotated_' . uniqid() . '.pdf';
        $outputPath = storage_path("app/public/{$outputName}");
        $this->pdfService->rotate($filePath, $outputPath, $degrees);
        @unlink($filePath);
        return $this->result($outputName, $outputPath);
    }

    private function handlePdfUnlock(array $inputFiles, string $tempDir, Request $request): array
    {
        $password   = $request->input('password');
        $filePath   = $this->storeTemp($inputFiles[0]);
        $outputName = 'unlocked_' . uniqid() . '.pdf';
        $outputPath = storage_path("app/public/{$outputName}");
        $this->pdfService->unlock($filePath, $outputPath, $password);
        @unlink($filePath);
        return $this->result($outputName, $outputPath);
    }

    private function handlePdfProtect(array $inputFiles, string $tempDir, Request $request): array
    {
        $password   = $request->input('password', '');
        $filePath   = $this->storeTemp($inputFiles[0]);
        $outputName = 'protected_' . uniqid() . '.pdf';
        $outputPath = storage_path("app/public/{$outputName}");
        $this->pdfService->protect($filePath, $outputPath, $password);
        @unlink($filePath);
        return $this->result($outputName, $outputPath);
    }

    private function handlePdfWatermark(array $inputFiles, string $tempDir, Request $request): array
    {
        $text       = $request->input('watermark_text', 'YUFILE');
        $filePath   = $this->storeTemp($inputFiles[0]);
        $outputName = 'watermarked_' . uniqid() . '.pdf';
        $outputPath = storage_path("app/public/{$outputName}");
        $this->pdfService->addWatermark($filePath, $outputPath, $text);
        @unlink($filePath);
        return $this->result($outputName, $outputPath);
    }

    private function handlePdfRemovePages(array $inputFiles, string $tempDir, Request $request): array
    {
        $pages      = array_filter(array_map('intval', explode(',', $request->input('pages', ''))));
        $filePath   = $this->storeTemp($inputFiles[0]);
        $outputName = 'trimmed_' . uniqid() . '.pdf';
        $outputPath = storage_path("app/public/{$outputName}");
        $this->pdfService->removePages($filePath, $outputPath, $pages);
        @unlink($filePath);
        return $this->result($outputName, $outputPath);
    }

    private function handlePdfExtractPages(array $inputFiles, string $tempDir, Request $request): array
    {
        $pages      = array_filter(array_map('intval', explode(',', $request->input('pages', ''))));
        $filePath   = $this->storeTemp($inputFiles[0]);
        $outputName = 'extracted_' . uniqid() . '.pdf';
        $outputPath = storage_path("app/public/{$outputName}");
        $this->pdfService->extractPages($filePath, $outputPath, $pages);
        @unlink($filePath);
        return $this->result($outputName, $outputPath);
    }

    private function handlePdfPageNumber(array $inputFiles, string $tempDir): array
    {
        $filePath   = $this->storeTemp($inputFiles[0]);
        $outputName = 'numbered_' . uniqid() . '.pdf';
        $outputPath = storage_path("app/public/{$outputName}");
        $this->pdfService->addPageNumbers($filePath, $outputPath);
        @unlink($filePath);
        return $this->result($outputName, $outputPath);
    }

    private function handlePdfOrganize(array $inputFiles, string $tempDir, Request $request): array
    {
        $pageOrder  = array_filter(array_map('intval', explode(',', $request->input('page_order', ''))));
        $filePath   = $this->storeTemp($inputFiles[0]);
        $outputName = 'organized_' . uniqid() . '.pdf';
        $outputPath = storage_path("app/public/{$outputName}");
        $this->pdfService->organize($filePath, $outputPath, $pageOrder);
        @unlink($filePath);
        return $this->result($outputName, $outputPath);
    }

    // ======== Image Handlers ========

    private function handleImageCompress(array $inputFiles, string $tempDir, Request $request): array
    {
        $quality    = (int) $request->input('quality', 60);
        $file       = $inputFiles[0];
        $ext        = strtolower($file->getClientOriginalExtension());
        $inputPath  = $file->path();
        $outputName = 'compressed_' . uniqid() . '.' . $ext;
        $outputPath = storage_path("app/public/{$outputName}");
        $this->imageService->compress($inputPath, $outputPath, $quality);
        return $this->result($outputName, $outputPath);
    }

    private function handleImageResize(array $inputFiles, string $tempDir, Request $request): array
    {
        $width     = (int) $request->input('width', 800);
        $height    = (int) $request->input('height', 600);
        $maintain  = $request->boolean('maintain_aspect_ratio', true);
        $file      = $inputFiles[0];
        $ext       = strtolower($file->getClientOriginalExtension());
        $outputName = 'resized_' . uniqid() . '.' . $ext;
        $outputPath = storage_path("app/public/{$outputName}");
        $this->imageService->resize($file->path(), $outputPath, $width, $height, $maintain);
        return $this->result($outputName, $outputPath);
    }

    private function handleImageCrop(array $inputFiles, string $tempDir, Request $request): array
    {
        $x      = (int) $request->input('x', 0);
        $y      = (int) $request->input('y', 0);
        $width  = (int) $request->input('width', 400);
        $height = (int) $request->input('height', 400);
        $file   = $inputFiles[0];
        $ext    = strtolower($file->getClientOriginalExtension());
        $outputName = 'cropped_' . uniqid() . '.' . $ext;
        $outputPath = storage_path("app/public/{$outputName}");
        $this->imageService->crop($file->path(), $outputPath, $x, $y, $width, $height);
        return $this->result($outputName, $outputPath);
    }

    private function handleImageRotate(array $inputFiles, string $tempDir, Request $request): array
    {
        $degrees    = (float) $request->input('degrees', 90);
        $file       = $inputFiles[0];
        $ext        = strtolower($file->getClientOriginalExtension());
        $outputName = 'rotated_' . uniqid() . '.' . $ext;
        $outputPath = storage_path("app/public/{$outputName}");
        $this->imageService->rotate($file->path(), $outputPath, $degrees);
        return $this->result($outputName, $outputPath);
    }

    private function handleImageConvert(array $inputFiles, string $tempDir, string $format): array
    {
        $file       = $inputFiles[0];
        $baseName   = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $outputName = $baseName . '_' . uniqid() . '.' . $format;
        $outputPath = storage_path("app/public/{$outputName}");
        $this->imageService->convert($file->path(), $outputPath, $format);
        return $this->result($outputName, $outputPath);
    }

    // ======== Office Handlers ========

    private function handleOfficeConvert(array $inputFiles, string $tempDir, string $type): array
    {
        $file       = $inputFiles[0];
        // Use storeTemp() for reliable access (avoids PHP temp file race conditions)
        $inputPath  = $this->storeTemp($file);
        $baseName   = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $outputName = $baseName . '_' . uniqid() . '.pdf';
        $outputPath = storage_path("app/public/{$outputName}");

        match ($type) {
            'word'        => $this->officeService->wordToPdf($inputPath, $outputPath),
            'excel'       => $this->officeService->excelToPdf($inputPath, $outputPath),
            'powerpoint'  => $this->officeService->powerpointToPdf($inputPath, $outputPath),
        };

        @unlink($inputPath);

        return $this->result($outputName, $outputPath);
    }

    private function handlePdfToImage(array $inputFiles, string $tempDir): array
    {
        $file      = $inputFiles[0];
        $inputPath = $this->storeTemp($file);
        $outputDir = $tempDir . '/images';
        mkdir($outputDir, 0755, true);

        $files = $this->officeService->pdfToImages($inputPath, $outputDir);

        $zipName = 'pdf_images_' . uniqid() . '.zip';
        $zipPath = storage_path("app/public/{$zipName}");
        $this->archiveService->createZip($files, $zipPath);

        @unlink($inputPath);

        return $this->result($zipName, $zipPath);
    }

    // ======== Archive Handlers ========

    private function handleZipCreate(array $inputFiles, string $tempDir, Request $request): array
    {
        $filePaths = [];
        foreach ($inputFiles as $file) {
            $filePaths[] = $this->storeTemp($file);
        }

        $zipName = 'archive_' . uniqid() . '.zip';
        $zipPath = storage_path("app/public/{$zipName}");
        $this->archiveService->createZip($filePaths, $zipPath);

        foreach ($filePaths as $p) @unlink($p);

        return $this->result($zipName, $zipPath);
    }

    private function handleZipExtract(array $inputFiles, string $tempDir): array
    {
        $file      = $inputFiles[0];
        $inputPath = $this->storeTemp($file);
        $outputDir = $tempDir . '/extracted';
        mkdir($outputDir, 0755, true);

        $this->archiveService->extractZip($inputPath, $outputDir);

        $extractedFiles = array_diff(scandir($outputDir), ['.', '..']);

        $zipName   = 'extracted_' . uniqid() . '.zip';
        $zipPath   = storage_path("app/public/{$zipName}");
        $fullPaths = array_map(fn($f) => $outputDir . '/' . $f, $extractedFiles);
        $this->archiveService->createZip($fullPaths, $zipPath);

        @unlink($inputPath);

        return $this->result($zipName, $zipPath);
    }

    /**
     * Get processing history
     */
    public function history(Request $request)
    {
        $query = ProcessingHistory::where('user_id', auth()->id());

        if ($request->has('category') && $request->category !== 'all') {
            $query->where('tool_category', $request->category);
        }

        $history = $query->latest()->paginate(15);
        return response()->json($history);
    }

    /**
     * Download a processed output file by history ID
     */
    public function download($id)
    {
        $history = ProcessingHistory::where('user_id', auth()->id())
            ->where('status', 'success')
            ->findOrFail($id);

        if (empty($history->output_file_path) || !file_exists($history->output_file_path)) {
            abort(404, 'File not found or has expired.');
        }

        $filename = $history->output_file_name ?: basename($history->output_file_path);
        return response()->download($history->output_file_path, $filename);
    }
}
