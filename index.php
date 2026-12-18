<?php

// Vercel filesystem is read-only except /tmp. Laravel needs writable storage.
foreach (['framework/views', 'framework/cache/data', 'framework/sessions', 'logs'] as $dir) {
    $path = '/tmp/storage/' . $dir;
    if (!is_dir($path)) {
        mkdir($path, 0777, true);
    }
}

require __DIR__ . '/../public/index.php';
