<?php

// Test compress-image endpoint
$tmpName = tempnam(sys_get_temp_dir(), 'test_img');
copy('C:\Windows\Web\Wallpaper\Windows\img0.jpg', $tmpName);

$_FILES['files'] = [
    'name'     => 'img0.jpg',
    'type'     => 'image/jpeg',
    'tmp_name' => $tmpName,
    'error'    => UPLOAD_ERR_OK,
    'size'     => filesize($tmpName),
];

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::create('/process/image/compress-image', 'POST', [], [], $_FILES, [
    'HTTP_ACCEPT' => 'application/json',
    'HTTP_X-REQUESTED-WITH' => 'XMLHttpRequest',
]);

$response = $kernel->handle($request);
echo "STATUS: " . $response->getStatusCode() . "\n";
echo "BODY:\n";
echo $response->getContent() . "\n";

unlink($tmpName);
