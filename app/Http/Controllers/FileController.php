<?php

namespace App\Http\Controllers;

use App\Http\Requests\File\UploadFileRequest;
use App\Models\Download;
use App\Models\UserFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    /**
     * Upload a file
     */
    public function upload(UploadFileRequest $request)
    {
        $user = auth()->user();
        $subscription = $user->getOrCreateSubscription();
        $validated = $request->validated();

        // Check subscription limits
        $usedStorage = $user->files()->sum('file_size');
        $availableStorage = $subscription->storage_limit - $usedStorage;
        
        if ($availableStorage < $validated['file']->getSize()) {
            return response()->json([
                'error' => 'Storage limit exceeded. Please upgrade your plan.',
            ], 403);
        }

        $file = $validated['file'];
        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $storedName = uniqid() . '.' . $extension;
        $path = 'uploads/' . date('Y/m/d') . '/' . $storedName;

        $storedPath = $file->storeAs('uploads/' . date('Y/m/d'), $storedName, 'local');

        $userFile = UserFile::create([
            'user_id' => $user->id,
            'original_name' => $originalName,
            'stored_name' => $storedName,
            'file_path' => $storedPath,
            'file_type' => $this->detectFileType($extension),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'disk' => 'local',
        ]);

        return response()->json([
            'success' => true,
            'file_id' => $userFile->id,
            'filename' => $originalName,
            'size' => $userFile->getFormattedFileSize(),
        ]);
    }

    /**
     * Delete a user file
     */
    public function destroy($id)
    {
        $file = UserFile::where('user_id', auth()->id())->findOrFail($id);
        
        Storage::disk($file->disk)->delete($file->file_path);
        $file->delete();

        return response()->json(['success' => true, 'message' => 'File deleted']);
    }

    /**
     * Toggle favorite status
     */
    public function toggleFavorite($id)
    {
        $file = UserFile::where('user_id', auth()->id())->findOrFail($id);
        $file->is_favorite = !$file->is_favorite;
        $file->save();

        return response()->json([
            'success' => true,
            'is_favorite' => $file->is_favorite,
        ]);
    }

    /**
     * Get user files with pagination
     */
    public function index(Request $request)
    {
        $query = UserFile::where('user_id', auth()->id());

        if ($request->has('type') && $request->type !== 'all') {
            $query->where('file_type', $request->type);
        }

        if ($request->has('favorite') && $request->favorite === 'true') {
            $query->where('is_favorite', true);
        }

        $files = $query->latest()->paginate(20);

        return response()->json($files);
    }

    /**
     * Download a file
     */
    public function download($id)
    {
        $file = UserFile::where('user_id', auth()->id())->findOrFail($id);
        $path = Storage::disk($file->disk)->path($file->file_path);

        if (!file_exists($path)) {
            abort(404, 'File not found');
        }

        // Log download event
        Download::create([
            'user_id'      => auth()->id(),
            'file_name'    => $file->original_name,
            'file_path'    => $file->file_path,
            'file_size'    => $file->file_size,
            'ip_address'   => request()->ip(),
        ]);

        return response()->download($path, $file->original_name);
    }

    /**
     * Detect file type based on extension
     */
    private function detectFileType(string $extension): string
    {
        $pdfExtensions = ['pdf'];
        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
        $officeExtensions = ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];
        $archiveExtensions = ['zip', 'rar', '7z', 'tar', 'gz'];

        if (in_array(strtolower($extension), $pdfExtensions)) return 'pdf';
        if (in_array(strtolower($extension), $imageExtensions)) return 'image';
        if (in_array(strtolower($extension), $officeExtensions)) return 'office';
        if (in_array(strtolower($extension), $archiveExtensions)) return 'archive';
        
        return 'other';
    }
}
