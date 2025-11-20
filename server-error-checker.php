<?php
/**
 * Server Error Checker - Laravel CRM
 * 
 * यह file server पर upload करें और browser में open करें
 * सभी errors और issues directly दिखेंगे
 * 
 * Usage: https://dev.baseinfrasolutions.com/server-error-checker.php
 */

// Prevent caching
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');

// Enable error display
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Error Checker - Laravel CRM</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px;
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .section {
            margin-bottom: 30px;
            padding: 20px;
            border-radius: 10px;
            background: #f8f9fa;
        }
        
        .section-title {
            font-size: 20px;
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .error-box {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            border-left: 4px solid #dc3545;
        }
        
        .success-box {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            border-left: 4px solid #28a745;
        }
        
        .warning-box {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            border-left: 4px solid #ffc107;
        }
        
        .info-box {
            background: #d1ecf1;
            color: #0c5460;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            border-left: 4px solid #17a2b8;
        }
        
        .code {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            overflow-x: auto;
            margin: 10px 0;
        }
        
        .file-list {
            list-style: none;
            padding-left: 0;
        }
        
        .file-list li {
            padding: 8px;
            margin: 5px 0;
            background: white;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 10px;
        }
        
        .status-error {
            background: #dc3545;
            color: white;
        }
        
        .status-success {
            background: #28a745;
            color: white;
        }
        
        .status-warning {
            background: #ffc107;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Server Error Checker - Laravel CRM</h1>
        <p class="subtitle">Complete diagnostic tool for server issues</p>
        
        <?php
        $basePath = __DIR__;
        $errors = [];
        $warnings = [];
        $success = [];
        $info = [];
        
        // 1. Check PHP Version
        echo '<div class="section">';
        echo '<h2 class="section-title">1. PHP Version Check</h2>';
        $phpVersion = phpversion();
        $phpMajor = (int)explode('.', $phpVersion)[0];
        $phpMinor = (int)explode('.', $phpVersion)[1];
        
        if ($phpMajor >= 8 && $phpMinor >= 1) {
            echo '<div class="success-box">';
            echo '✅ PHP Version: ' . $phpVersion . ' (Compatible)';
            echo '</div>';
            $success[] = 'PHP version is compatible';
        } else {
            echo '<div class="error-box">';
            echo '❌ PHP Version: ' . $phpVersion . ' (Required: PHP 8.1+)';
            echo '</div>';
            $errors[] = 'PHP version is too old. Required: PHP 8.1 or higher';
        }
        echo '</div>';
        
        // 2. Check Required PHP Extensions
        echo '<div class="section">';
        echo '<h2 class="section-title">2. PHP Extensions Check</h2>';
        $requiredExtensions = ['pdo', 'pdo_mysql', 'mbstring', 'openssl', 'fileinfo', 'tokenizer', 'json', 'ctype', 'xml'];
        $missingExtensions = [];
        
        foreach ($requiredExtensions as $ext) {
            if (extension_loaded($ext)) {
                echo '<div class="success-box">✅ ' . $ext . ' - Installed</div>';
            } else {
                echo '<div class="error-box">❌ ' . $ext . ' - Missing</div>';
                $missingExtensions[] = $ext;
                $errors[] = "PHP extension '{$ext}' is missing";
            }
        }
        
        if (empty($missingExtensions)) {
            $success[] = 'All required PHP extensions are installed';
        }
        echo '</div>';
        
        // 3. Check File Permissions
        echo '<div class="section">';
        echo '<h2 class="section-title">3. File Permissions Check</h2>';
        
        $directoriesToCheck = [
            'storage' => 'Storage directory',
            'storage/logs' => 'Logs directory',
            'storage/framework' => 'Framework storage',
            'storage/app' => 'App storage',
            'bootstrap/cache' => 'Bootstrap cache'
        ];
        
        foreach ($directoriesToCheck as $dir => $name) {
            $fullPath = $basePath . '/' . $dir;
            if (is_dir($fullPath)) {
                $perms = substr(sprintf('%o', fileperms($fullPath)), -4);
                $writable = is_writable($fullPath);
                
                if ($writable) {
                    echo '<div class="success-box">✅ ' . $name . ' (' . $dir . ') - Writable (Permissions: ' . $perms . ')</div>';
                } else {
                    echo '<div class="error-box">❌ ' . $name . ' (' . $dir . ') - NOT Writable (Permissions: ' . $perms . ')</div>';
                    $errors[] = "Directory '{$dir}' is not writable. Required: 755 or 775";
                }
            } else {
                echo '<div class="error-box">❌ ' . $name . ' (' . $dir . ') - Directory does not exist</div>';
                $errors[] = "Directory '{$dir}' does not exist";
            }
        }
        echo '</div>';
        
        // 4. Check Required Files
        echo '<div class="section">';
        echo '<h2 class="section-title">4. Required Files Check</h2>';
        
        $requiredFiles = [
            'artisan' => 'Laravel artisan file',
            'composer.json' => 'Composer configuration',
            'bootstrap/app.php' => 'Bootstrap file',
            'public/index.php' => 'Public entry point',
            'public/.htaccess' => 'Apache configuration',
            '.env' => 'Environment file'
        ];
        
        foreach ($requiredFiles as $file => $name) {
            $fullPath = $basePath . '/' . $file;
            if (file_exists($fullPath)) {
                echo '<div class="success-box">✅ ' . $name . ' (' . $file . ') - Exists</div>';
            } else {
                echo '<div class="error-box">❌ ' . $name . ' (' . $file . ') - Missing</div>';
                $errors[] = "Required file '{$file}' is missing";
            }
        }
        echo '</div>';
        
        // 5. Check Vendor Directory
        echo '<div class="section">';
        echo '<h2 class="section-title">5. Composer Dependencies Check</h2>';
        
        $vendorPath = $basePath . '/vendor';
        $autoloadPath = $vendorPath . '/autoload.php';
        
        if (is_dir($vendorPath)) {
            if (file_exists($autoloadPath)) {
                echo '<div class="success-box">✅ Vendor directory exists with autoload.php</div>';
                $success[] = 'Composer dependencies are installed';
            } else {
                echo '<div class="warning-box">⚠️ Vendor directory exists but autoload.php is missing</div>';
                $warnings[] = 'Vendor directory exists but autoload.php is missing. Run: composer dump-autoload';
            }
        } else {
            echo '<div class="error-box">❌ Vendor directory does not exist</div>';
            echo '<div class="info-box">💡 Solution: Run <code>composer install</code> on the server</div>';
            $errors[] = 'Vendor directory is missing. Run: composer install';
        }
        echo '</div>';
        
        // 6. Check .env Configuration
        echo '<div class="section">';
        echo '<h2 class="section-title">6. Environment Configuration Check</h2>';
        
        $envPath = $basePath . '/.env';
        if (file_exists($envPath)) {
            $envContent = file_get_contents($envPath);
            
            // Check for APP_KEY
            if (preg_match('/APP_KEY=(.+)/', $envContent, $matches)) {
                $appKey = trim($matches[1]);
                if (empty($appKey) || $appKey === '') {
                    echo '<div class="error-box">❌ APP_KEY is empty or not set</div>';
                    echo '<div class="info-box">💡 Solution: Run <code>php artisan key:generate</code> on the server</div>';
                    $errors[] = 'APP_KEY is not set. Run: php artisan key:generate';
                } else {
                    echo '<div class="success-box">✅ APP_KEY is set</div>';
                }
            } else {
                echo '<div class="error-box">❌ APP_KEY not found in .env file</div>';
                $errors[] = 'APP_KEY not found in .env file';
            }
            
            // Check for database configuration
            $dbChecks = ['DB_CONNECTION', 'DB_HOST', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD'];
            $dbMissing = [];
            foreach ($dbChecks as $key) {
                if (!preg_match('/' . $key . '=(.+)/', $envContent)) {
                    $dbMissing[] = $key;
                }
            }
            
            if (empty($dbMissing)) {
                echo '<div class="success-box">✅ Database configuration found in .env</div>';
            } else {
                echo '<div class="error-box">❌ Missing database configuration: ' . implode(', ', $dbMissing) . '</div>';
                $errors[] = 'Database configuration is incomplete in .env file';
            }
            
            // Check APP_DEBUG
            if (preg_match('/APP_DEBUG=(.+)/', $envContent, $matches)) {
                $appDebug = strtolower(trim($matches[1]));
                if ($appDebug === 'true') {
                    echo '<div class="warning-box">⚠️ APP_DEBUG is set to true (should be false in production)</div>';
                    $warnings[] = 'APP_DEBUG is enabled. Disable for production';
                } else {
                    echo '<div class="success-box">✅ APP_DEBUG is set to false (production mode)</div>';
                }
            }
        } else {
            echo '<div class="error-box">❌ .env file does not exist</div>';
            $errors[] = '.env file is missing';
        }
        echo '</div>';
        
        // 7. Check Directory Structure
        echo '<div class="section">';
        echo '<h2 class="section-title">7. Directory Structure Check</h2>';
        
        $requiredDirs = [
            'app' => 'Application directory',
            'app/Http/Controllers' => 'Controllers directory',
            'app/Models' => 'Models directory',
            'app/Http/Middleware' => 'Middleware directory',
            'bootstrap' => 'Bootstrap directory',
            'config' => 'Config directory',
            'public' => 'Public directory',
            'resources' => 'Resources directory',
            'resources/views' => 'Views directory',
            'routes' => 'Routes directory',
            'storage' => 'Storage directory'
        ];
        
        foreach ($requiredDirs as $dir => $name) {
            $fullPath = $basePath . '/' . $dir;
            if (is_dir($fullPath)) {
                echo '<div class="success-box">✅ ' . $name . ' (' . $dir . ') - Exists</div>';
            } else {
                echo '<div class="error-box">❌ ' . $name . ' (' . $dir . ') - Missing</div>';
                $errors[] = "Required directory '{$dir}' is missing";
            }
        }
        echo '</div>';
        
        // 8. Try to Load Laravel
        echo '<div class="section">';
        echo '<h2 class="section-title">8. Laravel Application Load Test</h2>';
        
        $vendorAutoload = $basePath . '/vendor/autoload.php';
        $bootstrapApp = $basePath . '/bootstrap/app.php';
        
        if (file_exists($vendorAutoload)) {
            try {
                require_once $vendorAutoload;
                echo '<div class="success-box">✅ Vendor autoload.php loaded successfully</div>';
                
                if (file_exists($bootstrapApp)) {
                    try {
                        $app = require_once $bootstrapApp;
                        echo '<div class="success-box">✅ Laravel application bootstrapped successfully</div>';
                        $success[] = 'Laravel application can be loaded';
                    } catch (Exception $e) {
                        echo '<div class="error-box">❌ Failed to bootstrap Laravel application</div>';
                        echo '<div class="code">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
                        $errors[] = 'Laravel bootstrap failed: ' . $e->getMessage();
                    }
                } else {
                    echo '<div class="error-box">❌ bootstrap/app.php not found</div>';
                    $errors[] = 'bootstrap/app.php is missing';
                }
            } catch (Exception $e) {
                echo '<div class="error-box">❌ Failed to load vendor/autoload.php</div>';
                echo '<div class="code">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
                $errors[] = 'Failed to load Composer autoload: ' . $e->getMessage();
            }
        } else {
            echo '<div class="error-box">❌ vendor/autoload.php not found - Cannot test Laravel loading</div>';
            $warnings[] = 'Cannot test Laravel loading without vendor directory';
        }
        echo '</div>';
        
        // 9. Check .htaccess in public
        echo '<div class="section">';
        echo '<h2 class="section-title">9. Apache/.htaccess Configuration</h2>';
        
        $htaccessPath = $basePath . '/public/.htaccess';
        if (file_exists($htaccessPath)) {
            echo '<div class="success-box">✅ .htaccess file exists in public directory</div>';
            
            // Check if mod_rewrite is mentioned
            $htaccessContent = file_get_contents($htaccessPath);
            if (strpos($htaccessContent, 'RewriteEngine') !== false) {
                echo '<div class="success-box">✅ RewriteEngine configuration found</div>';
            } else {
                echo '<div class="warning-box">⚠️ RewriteEngine configuration not found in .htaccess</div>';
                $warnings[] = 'RewriteEngine not configured in .htaccess';
            }
        } else {
            echo '<div class="error-box">❌ .htaccess file missing in public directory</div>';
            $errors[] = '.htaccess file is missing in public directory';
        }
        echo '</div>';
        
        // 10. Server Information
        echo '<div class="section">';
        echo '<h2 class="section-title">10. Server Information</h2>';
        
        echo '<div class="info-box">';
        echo '<strong>Server Software:</strong> ' . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . '<br>';
        echo '<strong>Document Root:</strong> ' . ($_SERVER['DOCUMENT_ROOT'] ?? 'Unknown') . '<br>';
        echo '<strong>Script Path:</strong> ' . __FILE__ . '<br>';
        echo '<strong>Base Path:</strong> ' . $basePath . '<br>';
        echo '<strong>Current User:</strong> ' . get_current_user() . '<br>';
        echo '<strong>PHP SAPI:</strong> ' . php_sapi_name() . '<br>';
        echo '</div>';
        echo '</div>';
        
        // Summary
        echo '<div class="section">';
        echo '<h2 class="section-title">📊 Summary</h2>';
        
        $totalIssues = count($errors) + count($warnings);
        
        if (empty($errors) && empty($warnings)) {
            echo '<div class="success-box" style="font-size: 18px; padding: 20px;">';
            echo '✅ <strong>All checks passed! Your server is configured correctly.</strong>';
            echo '</div>';
        } else {
            if (!empty($errors)) {
                echo '<div class="error-box" style="font-size: 18px; padding: 20px; margin-bottom: 15px;">';
                echo '❌ <strong>Found ' . count($errors) . ' Error(s) that need to be fixed:</strong>';
                echo '<ul style="margin-top: 10px; margin-left: 20px;">';
                foreach ($errors as $error) {
                    echo '<li>' . htmlspecialchars($error) . '</li>';
                }
                echo '</ul>';
                echo '</div>';
            }
            
            if (!empty($warnings)) {
                echo '<div class="warning-box" style="font-size: 18px; padding: 20px;">';
                echo '⚠️ <strong>Found ' . count($warnings) . ' Warning(s):</strong>';
                echo '<ul style="margin-top: 10px; margin-left: 20px;">';
                foreach ($warnings as $warning) {
                    echo '<li>' . htmlspecialchars($warning) . '</li>';
                }
                echo '</ul>';
                echo '</div>';
            }
        }
        
        if (!empty($success)) {
            echo '<div class="info-box" style="margin-top: 15px;">';
            echo '<strong>✅ Successful Checks:</strong> ' . count($success);
            echo '</div>';
        }
        
        echo '</div>';
        
        // Quick Fixes Section
        if (!empty($errors) || !empty($warnings)) {
            echo '<div class="section">';
            echo '<h2 class="section-title">🔧 Quick Fix Commands</h2>';
            echo '<div class="code">';
            
            if (in_array('Vendor directory is missing', $errors)) {
                echo '# Install Composer dependencies<br>';
                echo 'composer install --no-dev --optimize-autoloader<br><br>';
            }
            
            if (in_array('APP_KEY is not set', $errors)) {
                echo '# Generate application key<br>';
                echo 'php artisan key:generate<br><br>';
            }
            
            $hasPermissionErrors = false;
            foreach ($errors as $error) {
                if (strpos($error, 'not writable') !== false || strpos($error, 'Permissions') !== false) {
                    $hasPermissionErrors = true;
                    break;
                }
            }
            
            if ($hasPermissionErrors) {
                echo '# Fix directory permissions<br>';
                echo 'chmod -R 755 storage<br>';
                echo 'chmod -R 755 bootstrap/cache<br><br>';
            }
            
            echo '# Clear cache (if needed)<br>';
            echo 'php artisan config:clear<br>';
            echo 'php artisan cache:clear<br>';
            echo 'php artisan route:clear<br>';
            echo 'php artisan view:clear<br>';
            
            echo '</div>';
            echo '</div>';
        }
        
        ?>
        
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e0e0e0; text-align: center; color: #666; font-size: 12px;">
            <p>Check completed at: <?php echo date('Y-m-d H:i:s'); ?></p>
            <p style="margin-top: 5px;">Base Path: <?php echo htmlspecialchars($basePath); ?></p>
        </div>
    </div>
</body>
</html>

