<?php
/**
 * Laravel Diagnostic Page (shell_exec-safe)
 *
 * Upload this file to your server (e.g. public_html/dev/diagnose.php)
 * and open it in the browser: https://your-domain/diagnose.php
 */

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');

error_reporting(E_ALL);
ini_set('display_errors', 1);

$basePath = __DIR__;

$pathsToCheck = [
    'artisan'             => 'Artisan file',
    'composer.json'       => 'Composer config',
    '.env'                => '.env file',
    'vendor/autoload.php' => 'Composer autoload file',
    'storage'             => 'Storage directory',
    'storage/logs'        => 'Logs directory',
    'bootstrap/cache'     => 'Bootstrap cache directory',
    'public/index.php'    => 'Public index file',
];

function box($title, $status, $message, $extra = '')
{
    $colors = [
        'ok'    => '#d4edda',
        'warn'  => '#fff3cd',
        'error' => '#f8d7da',
        'info'  => '#d1ecf1',
    ];

    $color = $colors[$status] ?? '#f8f9fa';

    echo "<div style='margin-bottom:15px;padding:15px;border-radius:8px;background:$color;'>";
    echo "<strong>$title</strong><br>$message";
    if ($extra) {
        echo "<pre style='margin-top:10px;background:#2d2d2d;color:#f1f1f1;padding:10px;border-radius:6px;overflow:auto;'>";
        echo htmlspecialchars($extra);
        echo '</pre>';
    }
    echo '</div>';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laravel Diagnostic</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background:#f4f6fb; margin:0; padding:20px; }
        .container { max-width: 900px; margin:auto; background:white; padding:30px; border-radius:12px;
                     box-shadow:0 10px 30px rgba(0,0,0,0.1); }
        h1 { margin-bottom:10px; }
        .section { margin-top:30px; border-top:1px solid #eee; padding-top:20px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Laravel Diagnostic</h1>
    <p>Base Path: <?php echo htmlspecialchars($basePath); ?></p>

    <div class="section">
        <h2>1. PHP Environment</h2>
        <?php
        box(
            'PHP Version',
            version_compare(PHP_VERSION, '8.1.0', '>=') ? 'ok' : 'error',
            'Current: ' . PHP_VERSION . ' (Laravel 10 requires >= 8.1)'
        );

        $extensions = ['pdo_mysql', 'mbstring', 'openssl', 'fileinfo', 'zip'];
        foreach ($extensions as $ext) {
            box(
                'Extension: ' . $ext,
                extension_loaded($ext) ? 'ok' : 'error',
                extension_loaded($ext) ? 'Loaded' : 'Missing'
            );
        }
        ?>
    </div>

    <div class="section">
        <h2>2. Required Files & Directories</h2>
        <?php
        foreach ($pathsToCheck as $relative => $label) {
            $fullPath = $basePath . '/' . $relative;

            if (is_dir($fullPath)) {
                $perm = substr(sprintf('%o', fileperms($fullPath)), -4);
                box($label, 'ok', "Directory exists ($relative) — Perm: $perm");
            } elseif (is_file($fullPath)) {
                $perm = substr(sprintf('%o', fileperms($fullPath)), -4);
                box($label, 'ok', "File exists ($relative) — Perm: $perm");
            } else {
                box($label, 'error', "Missing: $relative");
            }
        }
        ?>
    </div>

    <div class="section">
        <h2>3. .env & APP_KEY</h2>
        <?php
        $envPath = $basePath . '/.env';
        if (file_exists($envPath)) {
            $envContent = file_get_contents($envPath);
            $appKeySet  = preg_match('/APP_KEY=.+/', $envContent);

            box('.env file', 'ok', '.env exists');
            box('APP_KEY', $appKeySet ? 'ok' : 'error', $appKeySet ? 'APP_KEY is set' : 'APP_KEY missing — run php artisan key:generate');
        } else {
            box('.env file', 'error', '.env file not found');
        }
        ?>
    </div>

    <div class="section">
        <h2>4. Writable Directories</h2>
        <?php
        $writableDirs = ['storage', 'storage/logs', 'bootstrap/cache'];
        foreach ($writableDirs as $dir) {
            $full = $basePath . '/' . $dir;
            if (is_dir($full)) {
                box($dir, is_writable($full) ? 'ok' : 'error', is_writable($full) ? 'Writable' : 'Not writable — set permission 755');
            } else {
                box($dir, 'error', 'Directory not found');
            }
        }
        ?>
    </div>

    <div class="section">
        <h2>5. Artisan Health Check</h2>
        <?php
        $artisan = $basePath . '/artisan';
        $configCacheFile = $basePath . '/bootstrap/cache/config.php';

        if (file_exists($artisan)) {
            if (function_exists('shell_exec')) {
                $phpPath = trim(shell_exec('which php')) ?: 'php';
                $output  = shell_exec('cd ' . escapeshellarg($basePath) . ' && ' . $phpPath . ' artisan config:cache 2>&1');
                box('php artisan config:cache', $output ? 'warn' : 'ok', $output ? 'Command output:' : 'Success', $output);
            } else {
                if (file_exists($configCacheFile)) {
                    $diff = time() - filemtime($configCacheFile);
                    $status = $diff < 600 ? 'ok' : 'warn';
                    $message = 'shell_exec() disabled; last config:cache generated '
                        . date('Y-m-d H:i:s', filemtime($configCacheFile))
                        . '. Run manually via SSH if you need to refresh: php artisan config:cache';
                    box('php artisan config:cache', $status, $message);
                } else {
                    box('php artisan config:cache', 'warn', 'shell_exec() disabled and config cache file not found. Run via SSH: php artisan config:cache');
                }
            }
        } else {
            box('Artisan', 'error', 'artisan file missing');
        }
        ?>
    </div>

    <div class="section">
        <h2>6. Log Summary</h2>
        <?php
        $logs = glob($basePath . '/storage/logs/laravel*.log');
        if ($logs) {
            $latest = end($logs);
            if (is_readable($latest)) {
                $lines = @file($latest);
                $tail  = $lines ? implode('', array_slice($lines, -50)) : '';
                box('Latest log: ' . basename($latest), $tail ? 'warn' : 'ok', $tail ? 'Last 50 lines:' : 'Log empty', $tail);
            } else {
                box('Logs', 'warn', 'Latest log not readable');
            }
        } else {
            box('Logs', 'info', 'No log files found');
        }
        ?>
    </div>
</div>
</body>
</html>

