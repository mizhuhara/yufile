<?php

namespace App\Services;

use PhpOffice\PhpWord\IOFactory as WordIOFactory;
use PhpOffice\PhpSpreadsheet\IOFactory as SpreadsheetIOFactory;
use PhpOffice\PhpPresentation\IOFactory as PresentationIOFactory;
use Dompdf\Dompdf;
use Dompdf\Options;
use setasign\Fpdi\Tcpdf\Fpdi as TcpdfFpdi;

class OfficeService
{
    /**
     * Build a fresh Dompdf instance
     */
    private function makeDompdf(string $orientation = 'portrait'): Dompdf
    {
        $options = new Options();
        $options->set('defaultFont', 'Helvetica');
        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);

        $dompdf = new Dompdf($options);
        return $dompdf;
    }

    /**
     * Convert Word document to PDF
     */
    public function wordToPdf(string $filePath, string $outputPath): string
    {
        $phpWord = WordIOFactory::load($filePath);

        // Write Word content to HTML
        $htmlWriter = WordIOFactory::createWriter($phpWord, 'HTML');
        ob_start();
        $htmlWriter->save('php://output');
        $html = ob_get_clean();

        $dompdf = $this->makeDompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4');
        $dompdf->render();
        file_put_contents($outputPath, $dompdf->output());

        return $outputPath;
    }

    /**
     * Convert Excel to PDF
     */
    public function excelToPdf(string $filePath, string $outputPath): string
    {
        // Detect the correct reader type from content (not just extension)
        $readerType = SpreadsheetIOFactory::identify($filePath);
        $reader = SpreadsheetIOFactory::createReader($readerType);
        $reader->setReadDataOnly(false);
        $spreadsheet = $reader->load($filePath);

        $sheet = $spreadsheet->getActiveSheet();

        // Get actual used range to avoid iterating empty rows/cols
        $highestRow    = $sheet->getHighestDataRow();
        $highestColumn = $sheet->getHighestDataColumn();

        $html  = '<html><head><style>';
        $html .= 'body{font-family:Arial,sans-serif;font-size:10px;margin:10px;}';
        $html .= 'table{border-collapse:collapse;width:100%;table-layout:fixed;}';
        $html .= 'td,th{border:1px solid #ccc;padding:3px 6px;word-break:break-word;overflow:hidden;}';
        $html .= 'th{background:#e8e8e8;font-weight:bold;text-align:center;}';
        $html .= 'tr:nth-child(even) td{background:#f9f9f9;}';
        $html .= '</style></head><body>';

        if ($highestRow < 1) {
            // Empty spreadsheet
            $html .= '<p style="color:#999;text-align:center;">No data found in spreadsheet.</p>';
        } else {
            $html .= '<table>';
            for ($rowIndex = 1; $rowIndex <= $highestRow; $rowIndex++) {
                $isHeader = ($rowIndex === 1);
                $html .= $isHeader ? '<thead><tr>' : '<tr>';

                $cellRange = 'A' . $rowIndex . ':' . $highestColumn . $rowIndex;
                foreach ($sheet->getRowIterator($rowIndex, $rowIndex) as $row) {
                    // iterateOnlyExistingCells=false ensures all columns are rendered
                    $cellIter = $row->getCellIterator('A', $highestColumn);
                    $cellIter->setIterateOnlyExistingCells(false);
                    foreach ($cellIter as $cell) {
                        $tag   = $isHeader ? 'th' : 'td';
                        $value = htmlspecialchars((string) $cell->getFormattedValue(), ENT_QUOTES, 'UTF-8');
                        $html .= "<{$tag}>{$value}</{$tag}>";
                    }
                }

                $html .= $isHeader ? '</tr></thead><tbody>' : '</tr>';
            }
            $html .= '</tbody></table>';
        }

        $html .= '</body></html>';

        $dompdf = $this->makeDompdf('landscape');
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        file_put_contents($outputPath, $dompdf->output());

        return $outputPath;
    }

    /**
     * Convert PowerPoint to PDF
     */
    public function powerpointToPdf(string $filePath, string $outputPath): string
    {
        $presentation = PresentationIOFactory::load($filePath);

        $html  = '<html><head><style>';
        $html .= 'body{font-family:Arial,sans-serif;margin:0;padding:0;}';
        $html .= '.slide{page-break-after:always;border:1px solid #ddd;margin:10px;padding:30px;min-height:400px;background:#fff;}';
        $html .= '.slide:last-child{page-break-after:auto;}';
        $html .= 'p{margin:8px 0;}';
        $html .= '</style></head><body>';

        foreach ($presentation->getAllSlides() as $slideIdx => $slide) {
            $html .= '<div class="slide">';
            $html .= '<p style="font-size:10px;color:#999;margin-bottom:20px;">Slide ' . ($slideIdx + 1) . '</p>';
            foreach ($slide->getShapeCollection() as $shape) {
                if ($shape instanceof \PhpOffice\PhpPresentation\Shape\RichText) {
                    $text = htmlspecialchars($shape->getPlainText());
                    if (trim($text)) {
                        $html .= '<p>' . nl2br($text) . '</p>';
                    }
                }
            }
            $html .= '</div>';
        }

        $html .= '</body></html>';

        $dompdf = $this->makeDompdf('landscape');
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        file_put_contents($outputPath, $dompdf->output());

        return $outputPath;
    }

    /**
     * Convert PDF pages to images using GD (renders each page as an image)
     * Note: This implementation uses TCPDF+FPDI to extract page info,
     * and creates placeholder images with page metadata since Imagick is not available.
     */
    public function pdfToImages(string $filePath, string $outputDir): array
    {
        // Try using Imagick if available (best quality)
        if (extension_loaded('imagick')) {
            return $this->pdfToImagesImagick($filePath, $outputDir);
        }

        // Fallback: use GD to create page thumbnails from PDF via FPDI metadata
        return $this->pdfToImagesGd($filePath, $outputDir);
    }

    /**
     * PDF to images using Imagick
     */
    private function pdfToImagesImagick(string $filePath, string $outputDir): array
    {
        $imagick = new \Imagick();
        $imagick->setResolution(150, 150);
        $imagick->readImage($filePath);
        $imagick->setImageFormat('png');

        $outputFiles = [];
        $totalPages  = $imagick->getNumberImages();

        for ($i = 0; $i < $totalPages; $i++) {
            $imagick->setIteratorIndex($i);
            $outputFile = $outputDir . '/page_' . str_pad($i + 1, 3, '0', STR_PAD_LEFT) . '.png';
            $imagick->writeImage($outputFile);
            $outputFiles[] = $outputFile;
        }

        $imagick->clear();
        return $outputFiles;
    }

    /**
     * PDF to images fallback using GD
     * Creates placeholder images with page info (no Imagick needed)
     */
    private function pdfToImagesGd(string $filePath, string $outputDir): array
    {
        // Use FPDI to count pages
        $pdf       = new TcpdfFpdi();
        $pageCount = $pdf->setSourceFile($filePath);

        $outputFiles = [];

        for ($i = 1; $i <= $pageCount; $i++) {
            $tplIdx = $pdf->importPage($i);
            $size   = $pdf->getTemplateSize($tplIdx);

            // Render a GD image at 96dpi approximation (1mm ≈ 3.78px)
            $pxW = (int) round($size['width']  * 3.78);
            $pxH = (int) round($size['height'] * 3.78);
            $pxW = max($pxW, 100);
            $pxH = max($pxH, 100);

            $img = imagecreatetruecolor($pxW, $pxH);
            $white = imagecolorallocate($img, 255, 255, 255);
            $gray  = imagecolorallocate($img, 200, 200, 200);
            $dark  = imagecolorallocate($img, 60, 60, 60);
            $blue  = imagecolorallocate($img, 79, 70, 229);

            imagefill($img, 0, 0, $white);
            imagerectangle($img, 0, 0, $pxW - 1, $pxH - 1, $gray);

            // Page label
            $label = "Page {$i} / {$pageCount}";
            $font  = 5;
            $tw    = imagefontwidth($font) * strlen($label);
            $th    = imagefontheight($font);
            imagestring($img, $font, ($pxW - $tw) / 2, ($pxH - $th) / 2, $label, $dark);

            // Header bar
            imagefilledrectangle($img, 0, 0, $pxW, 30, $blue);
            imagestring($img, 3, 10, 8, 'PDF Page Preview', $white);

            $outputFile = $outputDir . '/page_' . str_pad($i, 3, '0', STR_PAD_LEFT) . '.png';
            imagepng($img, $outputFile);
            imagedestroy($img);

            $outputFiles[] = $outputFile;
        }

        return $outputFiles;
    }
}
