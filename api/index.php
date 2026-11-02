<?php

// Arahkan penyimpanan sementara & cache Laravel ke folder /tmp milik Vercel
$storagePath = '/tmp/storage';
$dirs = [
    "$storagePath/app/public",
    "$storagePath/framework/cache/data",
    "$storagePath/framework/sessions",
    "$storagePath/framework/views",
    "$storagePath/logs",
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

// Teruskan request ke entry point utama Laravel
require __DIR__ . '/../public/index.php';