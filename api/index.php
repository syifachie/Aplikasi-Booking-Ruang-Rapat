<?php

// Ensure writable directories exist in /tmp on Vercel's read-only filesystem
foreach ([
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

$tmpOverrides = [
    'APP_CONFIG_CACHE' => '/tmp/config.php',
    'APP_EVENTS_CACHE' => '/tmp/events.php',
    'APP_PACKAGES_CACHE' => '/tmp/packages.php',
    'APP_ROUTES_CACHE' => '/tmp/routes.php',
    'APP_SERVICES_CACHE' => '/tmp/services.php',
    'VIEW_COMPILED_PATH' => '/tmp/storage/framework/views',
];

foreach ($tmpOverrides as $key => $value) {
    if (! isset($_ENV[$key]) && ! isset($_SERVER[$key])) {
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
        @putenv("{$key}={$value}");
    }
}

require __DIR__ . '/../public/index.php';
