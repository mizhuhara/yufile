<?php

namespace Tests\Unit;

use App\Services\PdfService;
use Tests\TestCase;

class PdfServiceTest extends TestCase
{
    private PdfService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new PdfService();
    }

    public function test_pdf_service_can_be_instantiated(): void
    {
        $this->assertInstanceOf(PdfService::class, $this->service);
    }

    public function test_pdf_service_has_merge_method(): void
    {
        $this->assertTrue(method_exists($this->service, 'merge'));
    }

    public function test_pdf_service_has_split_method(): void
    {
        $this->assertTrue(method_exists($this->service, 'split'));
    }

    public function test_pdf_service_has_compress_method(): void
    {
        $this->assertTrue(method_exists($this->service, 'compress'));
    }

    public function test_pdf_service_has_rotate_method(): void
    {
        $this->assertTrue(method_exists($this->service, 'rotate'));
    }

    public function test_pdf_service_has_protect_method(): void
    {
        $this->assertTrue(method_exists($this->service, 'protect'));
    }

    public function test_pdf_service_has_unlock_method(): void
    {
        $this->assertTrue(method_exists($this->service, 'unlock'));
    }

    public function test_pdf_service_has_add_watermark_method(): void
    {
        $this->assertTrue(method_exists($this->service, 'addWatermark'));
    }

    public function test_pdf_service_has_remove_pages_method(): void
    {
        $this->assertTrue(method_exists($this->service, 'removePages'));
    }

    public function test_pdf_service_has_extract_pages_method(): void
    {
        $this->assertTrue(method_exists($this->service, 'extractPages'));
    }

    public function test_pdf_service_has_add_page_numbers_method(): void
    {
        $this->assertTrue(method_exists($this->service, 'addPageNumbers'));
    }

    public function test_pdf_service_has_organize_method(): void
    {
        $this->assertTrue(method_exists($this->service, 'organize'));
    }
}
