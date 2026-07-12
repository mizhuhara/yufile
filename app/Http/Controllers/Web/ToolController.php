<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class ToolController extends Controller
{
    // PDF Tools
    public function mergePdf() { return view('tools.pdf.merge'); }
    public function splitPdf() { return view('tools.pdf.split'); }
    public function compressPdf() { return view('tools.pdf.compress'); }
    public function rotatePdf() { return view('tools.pdf.rotate'); }
    public function unlockPdf() { return view('tools.pdf.unlock'); }
    public function protectPdf() { return view('tools.pdf.protect'); }
    public function watermarkPdf() { return view('tools.pdf.watermark'); }
    public function removePages() { return view('tools.pdf.remove-pages'); }
    public function extractPages() { return view('tools.pdf.extract-pages'); }
    public function pageNumber() { return view('tools.pdf.page-number'); }
    public function organizePdf() { return view('tools.pdf.organize'); }

    // Image Tools
    public function compressImage() { return view('tools.image.compress'); }
    public function resizeImage() { return view('tools.image.resize'); }
    public function cropImage() { return view('tools.image.crop'); }
    public function rotateImage() { return view('tools.image.rotate'); }
    public function convertJpgPng() { return view('tools.image.jpg-to-png'); }
    public function convertPngJpg() { return view('tools.image.png-to-jpg'); }
    public function convertWebpJpg() { return view('tools.image.webp-to-jpg'); }
    public function convertJpgWebp() { return view('tools.image.jpg-to-webp'); }
    public function convertPngWebp() { return view('tools.image.png-to-webp'); }

    // Office Tools
    public function wordToPdf() { return view('tools.office.word-to-pdf'); }
    public function excelToPdf() { return view('tools.office.excel-to-pdf'); }
    public function powerpointToPdf() { return view('tools.office.powerpoint-to-pdf'); }
    public function pdfToImage() { return view('tools.office.pdf-to-image'); }

    // Archive Tools
    public function zipCreator() { return view('tools.archive.zip-creator'); }
    public function zipExtractor() { return view('tools.archive.zip-extractor'); }
}
