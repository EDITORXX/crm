<?php
/**
 * Generate APP_KEY for Laravel Application
 * 
 * यह file server पर upload करें और browser में open करें
 * APP_KEY automatically generate हो जाएगा
 * 
 * Usage: https://dev.baseinfrasolutions.com/generate-app-key.php
 */

// Prevent caching
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');

// Enable error display
error_reporting(E_ALL);
ini_set('display_errors', 1);

$basePath = __DIR__;
$envPath = $basePath . '/.env';
$success = false;
$error = null;
$method = '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate APP_KEY - Laravel CRM</title>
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
            max-width: 700px;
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
        
        .status-box {
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .status-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        
        .status-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        .status-info {
            background: #d1ecf1;
            color: #0c5460;
            border-left: 4px solid #17a2b8;
        }
        
        .code-block {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            overflow-x: auto;
            margin: 15px 0;
            word-break: break-all;
        }
        
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        
        .step {
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .step-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔑 Generate APP_KEY</h1>
        <p class="subtitle">Laravel Application Key Generator</p>
        
        <?php
        // Check if .env file exists
        if (!file_exists($envPath)) {
            echo '<div class="status-box status-error">';
            echo '❌ <strong>Error:</strong> .env file not found!<br>';
            echo 'Please create .env file first or run install.php';
            echo '</div>';
        } else {
            // Read .env file
            $envContent = file_get_contents($envPath);
            
            // Check if APP_KEY already exists
            if (preg_match('/APP_KEY=base64:.+/', $envContent, $matches)) {
                $existingKey = trim($matches[0]);
                echo '<div class="status-box status-info">';
                echo 'ℹ️ <strong>APP_KEY already exists:</strong><br>';
                echo '<div class="code-block" style="margin-top: 10px;">' . htmlspecialchars($existingKey) . '</div>';
                echo '</div>';
                
                // Check if user wants to regenerate
                if (isset($_GET['regenerate']) && $_GET['regenerate'] === '1') {
                    // Regenerate key
                    $newKey = 'base64:' . base64_encode(random_bytes(32));
                    $envContent = preg_replace('/APP_KEY=base64:.+/', 'APP_KEY=' . $newKey, $envContent);
                    
                    if (file_put_contents($envPath, $envContent)) {
                        echo '<div class="status-box status-success">';
                        echo '✅ <strong>APP_KEY regenerated successfully!</strong><br>';
                        echo '<div class="code-block" style="margin-top: 10px;">APP_KEY=' . htmlspecialchars($newKey) . '</div>';
                        echo '</div>';
                        $success = true;
                        $method = 'Manual Generation (Regenerated)';
                    } else {
                        echo '<div class="status-box status-error">';
                        echo '❌ Failed to update .env file. Check file permissions.';
                        echo '</div>';
                    }
                } else {
                    echo '<div class="status-box status-info">';
                    echo 'If you want to regenerate the key, <a href="?regenerate=1" style="color: #667eea;">click here</a>';
                    echo '</div>';
                }
            } else {
                // Try Method 1: Using artisan command (if vendor exists)
                $vendorPath = $basePath . '/vendor/autoload.php';
                $artisanPath = $basePath . '/artisan';
                
                if (file_exists($vendorPath) && file_exists($artisanPath)) {
                    // Check if exec() is available
                    $execAvailable = function_exists('exec');
                    if ($execAvailable) {
                        $disabledFunctions = ini_get('disable_functions');
                        if ($disabledFunctions) {
                            $disabledFunctions = explode(',', $disabledFunctions);
                            $disabledFunctions = array_map('trim', $disabledFunctions);
                            $execAvailable = !in_array('exec', $disabledFunctions);
                        }
                    }
                    
                    if ($execAvailable) {
                        echo '<div class="status-box status-info">';
                        echo '🔄 <strong>Method 1:</strong> Trying to generate using artisan command...<br>';
                        echo '</div>';
                        
                        // Try to run artisan key:generate
                        $command = "cd " . escapeshellarg($basePath) . " && php artisan key:generate --force 2>&1";
                        $output = [];
                        $returnVar = 0;
                        
                        @exec($command, $output, $returnVar);
                        
                        if ($returnVar === 0) {
                            // Success - read the updated .env
                            $envContent = file_get_contents($envPath);
                            if (preg_match('/APP_KEY=base64:.+/', $envContent, $matches)) {
                                $generatedKey = trim($matches[0]);
                                echo '<div class="status-box status-success">';
                                echo '✅ <strong>APP_KEY generated successfully using artisan!</strong><br>';
                                echo '<div class="code-block" style="margin-top: 10px;">' . htmlspecialchars($generatedKey) . '</div>';
                                echo '</div>';
                                $success = true;
                                $method = 'Artisan Command';
                            }
                        } else {
                            echo '<div class="status-box status-info">';
                            echo '⚠️ Artisan command failed. Trying manual method...<br>';
                            echo '</div>';
                        }
                    } else {
                        // exec() is disabled, skip artisan method
                        echo '<div class="status-box status-info">';
                        echo 'ℹ️ <strong>Note:</strong> exec() is disabled. Using manual generation method...<br>';
                        echo '</div>';
                    }
                }
                
                // Method 2: Manual generation (fallback or if vendor doesn't exist)
                if (!$success) {
                    echo '<div class="status-box status-info">';
                    echo '🔄 <strong>Method 2:</strong> Generating key manually...<br>';
                    echo '</div>';
                    
                    // Generate secure random key
                    $key = 'base64:' . base64_encode(random_bytes(32));
                    
                    // Update .env file
                    if (preg_match('/APP_KEY=.*/', $envContent)) {
                        // Replace existing empty APP_KEY
                        $envContent = preg_replace('/APP_KEY=.*/', 'APP_KEY=' . $key, $envContent);
                    } else {
                        // Add APP_KEY after APP_ENV
                        $envContent = preg_replace('/(APP_ENV=production)/', "$1\nAPP_KEY=" . $key, $envContent);
                    }
                    
                    // Save .env file
                    if (file_put_contents($envPath, $envContent)) {
                        chmod($envPath, 0644);
                        echo '<div class="status-box status-success">';
                        echo '✅ <strong>APP_KEY generated successfully!</strong><br>';
                        echo '<div class="code-block" style="margin-top: 10px;">APP_KEY=' . htmlspecialchars($key) . '</div>';
                        echo '</div>';
                        $success = true;
                        $method = 'Manual Generation';
                    } else {
                        echo '<div class="status-box status-error">';
                        echo '❌ <strong>Error:</strong> Failed to write to .env file.<br>';
                        echo 'Please check file permissions. .env file should be writable (644 or 666).';
                        echo '</div>';
                        $error = 'File write permission denied';
                    }
                }
            }
        }
        
        // Show information
        if ($success) {
            echo '<div class="step">';
            echo '<div class="step-title">✅ What happened:</div>';
            echo '<ul style="margin-left: 20px; margin-top: 10px; line-height: 1.8;">';
            echo '<li>APP_KEY generated using: <strong>' . htmlspecialchars($method) . '</strong></li>';
            echo '<li>Key saved to: <code>.env</code> file</li>';
            echo '<li>File permissions set to: <code>644</code></li>';
            echo '<li>Key format: <code>base64:...</code> (Laravel standard)</li>';
            echo '</ul>';
            echo '</div>';
            
            echo '<div class="status-box status-info">';
            echo '💡 <strong>Next Steps:</strong><br>';
            echo '<ul style="margin-left: 20px; margin-top: 10px; line-height: 1.8;">';
            echo '<li>Your APP_KEY is now set and ready to use</li>';
            echo '<li>You can now proceed with composer install</li>';
            echo '<li>Test your application: <a href="../" target="_blank">Go to Application</a></li>';
            echo '</ul>';
            echo '</div>';
        }
        ?>
        
        <!-- Manual Instructions -->
        <div class="step">
            <div class="step-title">📝 Alternative: Manual Method via Terminal</div>
            <p style="margin-top: 10px; color: #666;">If the above methods don't work, you can generate APP_KEY manually:</p>
            <div class="code-block">
cd laravel-crm<br>
php artisan key:generate
            </div>
        </div>
        
        <!-- Footer -->
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e0e0e0; text-align: center;">
            <a href="?regenerate=1" class="btn">🔄 Regenerate Key</a>
            <a href="install.php" class="btn" style="background: #6c757d;">← Back to Installer</a>
        </div>
        
        <div style="margin-top: 20px; text-align: center; color: #666; font-size: 12px;">
            <p>Base Path: <?php echo htmlspecialchars($basePath); ?></p>
            <p style="margin-top: 5px;">Generated at: <?php echo date('Y-m-d H:i:s'); ?></p>
        </div>
    </div>
</body>
</html>

