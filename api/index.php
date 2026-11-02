<?php

// 1. Buat struktur direktori sementara di /tmp (satu-satunya folder writable di Vercel)
$storagePath = '/tmp/storage';
$dirs = [
    "$storagePath/app/public",
    "$storagePath/framework/cache/data",
    "$storagePath/framework/sessions",
    "$storagePath/framework/testing",
    "$storagePath/framework/views",
    "$storagePath/logs",
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

// 2. Paksa variabel environment penting agar tidak menulis ke disk read-only
$_ENV['VIEW_COMPILED_PATH'] = "$storagePath/framework/views";
$_SERVER['VIEW_COMPILED_PATH'] = "$storagePath/framework/views";
putenv("VIEW_COMPILED_PATH=$storagePath/framework/views");

$_ENV['LOG_CHANNEL'] = 'stderr';
$_SERVER['LOG_CHANNEL'] = 'stderr';
putenv('LOG_CHANNEL=stderr');

// 3. Jalankan entry point Laravel
require __DIR__ . '/../public/index.php';