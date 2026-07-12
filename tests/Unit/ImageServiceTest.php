<?php

namespace Tests\Unit;

use App\Services\ImageService;
use Tests\TestCase;

class ImageServiceTest extends TestCase
{
    private ImageService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ImageService();
    }

    public function test_image_service_can_be_instantiated(): void
    {
        $this->assertInstanceOf(ImageService::class, $this->service);
    }

    public function test_image_service_has_compress_method(): void
    {
        $this->assertTrue(method_exists($this->service, 'compress'));
    }

    public function test_image_service_has_resize_method(): void
    {
        $this->assertTrue(method_exists($this->service, 'resize'));
    }

    public function test_image_service_has_crop_method(): void
    {
        $this->assertTrue(method_exists($this->service, 'crop'));
    }

    public function test_image_service_has_rotate_method(): void
    {
        $this->assertTrue(method_exists($this->service, 'rotate'));
    }

    public function test_image_service_has_convert_method(): void
    {
        $this->assertTrue(method_exists($this->service, 'convert'));
    }
}
