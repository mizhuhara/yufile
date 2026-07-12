<?php

namespace App\Services;

use ZipArchive;
use Illuminate\Support\Facades\Storage;

class ArchiveService
{
    /**
     * Create a ZIP archive from multiple files
     */
    public function createZip(array $files, string $outputPath, string $zipName = 'archive.zip'): string
    {
        $zip = new ZipArchive();
        
        if ($zip->open($outputPath, ZipArchive::CREATE) !== true) {
            throw new \RuntimeException('Cannot create zip file');
        }

        foreach ($files as $file) {
            if (is_file($file)) {
                $zip->addFile($file, basename($file));
            } elseif (is_dir($file)) {
                $this->addDirToZip($zip, $file, basename($file));
            }
        }

        $zip->close();
        return $outputPath;
    }

    /**
     * Extract a ZIP archive
     */
    public function extractZip(string $filePath, string $outputDir): array
    {
        $zip = new ZipArchive();
        $extractedFiles = [];

        if ($zip->open($filePath) === true) {
            $zip->extractTo($outputDir);
            
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);
                $extractedFiles[] = $outputDir . '/' . $stat['name'];
            }
            
            $zip->close();
        }

        return $extractedFiles;
    }

    /**
     * Recursively add directory to ZIP
     */
    private function addDirToZip(ZipArchive $zip, string $dir, string $relativePath): void
    {
        $files = scandir($dir);
        
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') continue;
            
            $filePath = $dir . '/' . $file;
            $fileRelative = $relativePath . '/' . $file;
            
            if (is_dir($filePath)) {
                $this->addDirToZip($zip, $filePath, $fileRelative);
            } else {
                $zip->addFile($filePath, $fileRelative);
            }
        }
    }
}
