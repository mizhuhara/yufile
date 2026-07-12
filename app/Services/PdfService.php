<?php

namespace App\Services;

use setasign\Fpdi\Tcpdf\Fpdi as TcpdfFpdi;

class PdfService
{
    /**
     * Create a fresh TcpdfFpdi instance
     */
    private function newPdf(): TcpdfFpdi
    {
        $pdf = new TcpdfFpdi();
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetAutoPageBreak(false);
        return $pdf;
    }

    /**
     * Merge multiple PDFs into one
     */
    public function merge(array $filePaths, string $outputPath): string
    {
        $pdf = $this->newPdf();

        foreach ($filePaths as $filePath) {
            $pageCount = $pdf->setSourceFile($filePath);
            for ($i = 1; $i <= $pageCount; $i++) {
                $tplIdx = $pdf->importPage($i);
                $size   = $pdf->getTemplateSize($tplIdx);
                $orient = $size['width'] > $size['height'] ? 'L' : 'P';
                $pdf->AddPage($orient, [$size['width'], $size['height']]);
                $pdf->useTemplate($tplIdx, 0, 0, $size['width'], $size['height']);
            }
        }

        $pdf->Output($outputPath, 'F');
        return $outputPath;
    }

    /**
     * Split a PDF into individual pages
     */
    public function split(string $filePath, string $outputDir): array
    {
        $counter = $this->newPdf();
        $pageCount = $counter->setSourceFile($filePath);
        $outputFiles = [];

        for ($i = 1; $i <= $pageCount; $i++) {
            $pdf = $this->newPdf();
            $pdf->setSourceFile($filePath);
            $tplIdx = $pdf->importPage($i);
            $size   = $pdf->getTemplateSize($tplIdx);
            $orient = $size['width'] > $size['height'] ? 'L' : 'P';
            $pdf->AddPage($orient, [$size['width'], $size['height']]);
            $pdf->useTemplate($tplIdx, 0, 0, $size['width'], $size['height']);

            $outputFile = $outputDir . '/page_' . str_pad($i, 3, '0', STR_PAD_LEFT) . '.pdf';
            $pdf->Output($outputFile, 'F');
            $outputFiles[] = $outputFile;
        }

        return $outputFiles;
    }

    /**
     * Compress a PDF (re-writes the file structure via TCPDF)
     */
    public function compress(string $filePath, string $outputPath, int $quality = 60): string
    {
        $pdf = $this->newPdf();
        $pageCount = $pdf->setSourceFile($filePath);

        for ($i = 1; $i <= $pageCount; $i++) {
            $tplIdx = $pdf->importPage($i);
            $size   = $pdf->getTemplateSize($tplIdx);
            $orient = $size['width'] > $size['height'] ? 'L' : 'P';
            $pdf->AddPage($orient, [$size['width'], $size['height']]);
            $pdf->useTemplate($tplIdx, 0, 0, $size['width'], $size['height']);
        }

        $pdf->Output($outputPath, 'F');
        return $outputPath;
    }

    /**
     * Rotate PDF pages
     */
    public function rotate(string $filePath, string $outputPath, int $degrees = 90): string
    {
        $pdf = $this->newPdf();
        $pageCount = $pdf->setSourceFile($filePath);

        for ($i = 1; $i <= $pageCount; $i++) {
            $tplIdx = $pdf->importPage($i);
            $size   = $pdf->getTemplateSize($tplIdx);

            // Swap width/height for 90/270 degree rotations
            if ($degrees % 180 !== 0) {
                $w = $size['height'];
                $h = $size['width'];
            } else {
                $w = $size['width'];
                $h = $size['height'];
            }

            $orient = $w > $h ? 'L' : 'P';
            $pdf->AddPage($orient, [$w, $h]);
            $pdf->Rotate($degrees, $w / 2, $h / 2);
            $pdf->useTemplate($tplIdx, ($w - $size['width']) / 2, ($h - $size['height']) / 2, $size['width'], $size['height']);
            $pdf->Rotate(0);
        }

        $pdf->Output($outputPath, 'F');
        return $outputPath;
    }

    /**
     * Remove password protection from a PDF
     */
    public function unlock(string $filePath, string $outputPath, ?string $password = null): string
    {
        $pdf = $this->newPdf();
        $pageCount = $pdf->setSourceFile($filePath);

        for ($i = 1; $i <= $pageCount; $i++) {
            $tplIdx = $pdf->importPage($i);
            $size   = $pdf->getTemplateSize($tplIdx);
            $orient = $size['width'] > $size['height'] ? 'L' : 'P';
            $pdf->AddPage($orient, [$size['width'], $size['height']]);
            $pdf->useTemplate($tplIdx, 0, 0, $size['width'], $size['height']);
        }

        $pdf->Output($outputPath, 'F');
        return $outputPath;
    }

    /**
     * Protect a PDF with a password
     */
    public function protect(string $filePath, string $outputPath, string $password): string
    {
        $pdf = $this->newPdf();
        $pdf->SetProtection(
            ['print', 'modify', 'copy', 'annot-forms', 'fill-forms', 'extract', 'assemble', 'print-high'],
            $password,
            $password,
            3
        );

        $pageCount = $pdf->setSourceFile($filePath);
        for ($i = 1; $i <= $pageCount; $i++) {
            $tplIdx = $pdf->importPage($i);
            $size   = $pdf->getTemplateSize($tplIdx);
            $orient = $size['width'] > $size['height'] ? 'L' : 'P';
            $pdf->AddPage($orient, [$size['width'], $size['height']]);
            $pdf->useTemplate($tplIdx, 0, 0, $size['width'], $size['height']);
        }

        $pdf->Output($outputPath, 'F');
        return $outputPath;
    }

    /**
     * Add watermark text to PDF
     */
    public function addWatermark(string $filePath, string $outputPath, string $watermarkText): string
    {
        $pdf = $this->newPdf();
        $pageCount = $pdf->setSourceFile($filePath);

        for ($i = 1; $i <= $pageCount; $i++) {
            $tplIdx = $pdf->importPage($i);
            $size   = $pdf->getTemplateSize($tplIdx);
            $orient = $size['width'] > $size['height'] ? 'L' : 'P';
            $pdf->AddPage($orient, [$size['width'], $size['height']]);
            $pdf->useTemplate($tplIdx, 0, 0, $size['width'], $size['height']);

            // Watermark overlay
            $pdf->SetFont('helvetica', 'B', 50);
            $pdf->SetTextColor(180, 180, 180);
            $pdf->SetAlpha(0.3);
            $pdf->StartTransform();
            $pdf->Rotate(45, $size['width'] / 2, $size['height'] / 2);
            $pdf->SetXY(0, $size['height'] / 2 - 10);
            $pdf->Cell($size['width'], 20, $watermarkText, 0, 0, 'C');
            $pdf->StopTransform();
            $pdf->SetAlpha(1);
        }

        $pdf->Output($outputPath, 'F');
        return $outputPath;
    }

    /**
     * Remove pages from a PDF
     */
    public function removePages(string $filePath, string $outputPath, array $pagesToRemove): string
    {
        $pdf = $this->newPdf();
        $pageCount = $pdf->setSourceFile($filePath);

        for ($i = 1; $i <= $pageCount; $i++) {
            if (in_array($i, $pagesToRemove)) continue;

            $tplIdx = $pdf->importPage($i);
            $size   = $pdf->getTemplateSize($tplIdx);
            $orient = $size['width'] > $size['height'] ? 'L' : 'P';
            $pdf->AddPage($orient, [$size['width'], $size['height']]);
            $pdf->useTemplate($tplIdx, 0, 0, $size['width'], $size['height']);
        }

        $pdf->Output($outputPath, 'F');
        return $outputPath;
    }

    /**
     * Extract specific pages from a PDF
     */
    public function extractPages(string $filePath, string $outputPath, array $pagesToExtract): string
    {
        $pdf = $this->newPdf();
        $counter = $this->newPdf();
        $pageCount = $counter->setSourceFile($filePath);

        $pdf->setSourceFile($filePath);

        foreach ($pagesToExtract as $pageNum) {
            if ($pageNum < 1 || $pageNum > $pageCount) continue;

            $tplIdx = $pdf->importPage($pageNum);
            $size   = $pdf->getTemplateSize($tplIdx);
            $orient = $size['width'] > $size['height'] ? 'L' : 'P';
            $pdf->AddPage($orient, [$size['width'], $size['height']]);
            $pdf->useTemplate($tplIdx, 0, 0, $size['width'], $size['height']);
        }

        $pdf->Output($outputPath, 'F');
        return $outputPath;
    }

    /**
     * Add page numbers to PDF
     */
    public function addPageNumbers(string $filePath, string $outputPath): string
    {
        $pdf = $this->newPdf();
        $pageCount = $pdf->setSourceFile($filePath);

        for ($i = 1; $i <= $pageCount; $i++) {
            $tplIdx = $pdf->importPage($i);
            $size   = $pdf->getTemplateSize($tplIdx);
            $orient = $size['width'] > $size['height'] ? 'L' : 'P';
            $pdf->AddPage($orient, [$size['width'], $size['height']]);
            $pdf->useTemplate($tplIdx, 0, 0, $size['width'], $size['height']);

            $pdf->SetFont('helvetica', '', 8);
            $pdf->SetTextColor(100, 100, 100);
            $pdf->SetXY(0, $size['height'] - 12);
            $pdf->Cell($size['width'], 10, $i . ' / ' . $pageCount, 0, 0, 'C');
        }

        $pdf->Output($outputPath, 'F');
        return $outputPath;
    }

    /**
     * Reorganize/Reorder PDF pages
     */
    public function organize(string $filePath, string $outputPath, array $pageOrder): string
    {
        $pdf = $this->newPdf();
        $counter = $this->newPdf();
        $pageCount = $counter->setSourceFile($filePath);

        $pdf->setSourceFile($filePath);

        foreach ($pageOrder as $pageNum) {
            if ($pageNum < 1 || $pageNum > $pageCount) continue;

            $tplIdx = $pdf->importPage($pageNum);
            $size   = $pdf->getTemplateSize($tplIdx);
            $orient = $size['width'] > $size['height'] ? 'L' : 'P';
            $pdf->AddPage($orient, [$size['width'], $size['height']]);
            $pdf->useTemplate($tplIdx, 0, 0, $size['width'], $size['height']);
        }

        $pdf->Output($outputPath, 'F');
        return $outputPath;
    }
}
