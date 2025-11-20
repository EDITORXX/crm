<?php
/**
 * Install Composer Dependencies (Vendor Folder)
 * 
 * यह file server पर upload करें और browser में open करें
 * Composer dependencies install करने के instructions दिखेंगे
 * 
 * Usage: https://dev.baseinfrasolutions.com/install-vendor.php
 */

// Prevent caching
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');

// Enable error display
error_reporting(E_ALL);
ini_set('display_errors', 1);

$basePath = __DIR__;
$vendorPath = $basePath . '/vendor';
$autoloadPath = $vendorPath . '/autoload.php';
$composerJsonPath = $basePath . '/composer.json';

$vendorExists = is_dir($vendorPath);
$autoloadExists = file_exists($autoloadPath);
$composerJsonExists = file_exists($composerJsonPath);

// Try to detect composer path
$composerPaths = [
    'composer',
    '/usr/local/bin/composer',
    '/usr/bin/composer',
    'php /usr/local/bin/composer.phar',
    'php composer.phar'
];

$composerCommand = null;

// Check if exec() is available
$execAvailable = function_exists('exec');
if ($execAvailable) {
    // Check if exec is not in disabled_functions
    $disabledFunctions = ini_get('disable_functions');
    if ($disabledFunctions) {
        $disabledFunctions = explode(',', $disabledFunctions);
        $disabledFunctions = array_map('trim', $disabledFunctions);
        $execAvailable = !in_array('exec', $disabledFunctions);
    }
}

if ($execAvailable) {
    // Try to detect composer using exec
    foreach ($composerPaths as $path) {
        $testCommand = $path . ' --version 2>&1';
        $output = [];
        $returnVar = 0;
        @exec($testCommand, $output, $returnVar);
        if ($returnVar === 0) {
            $composerCommand = $path;
            break;
        }
    }
}

// If exec() is disabled or detection failed, use default
if (!$composerCommand) {
    $composerCommand = 'composer';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install Vendor Dependencies - Laravel CRM</title>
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
            max-width: 900px;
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
        
        .status-warning {
            background: #fff3cd;
            color: #856404;
            border-left: 4px solid #ffc107;
        }
        
        .status-info {
            background: #d1ecf1;
            color: #0c5460;
            border-left: 4px solid #17a2b8;
        }
        
        .code-block {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 20px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            overflow-x: auto;
            margin: 15px 0;
            position: relative;
        }
        
        .copy-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #667eea;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
        }
        
        .copy-btn:hover {
            background: #5568d3;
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
            margin: 10px 5px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        
        .btn-secondary {
            background: #6c757d;
        }
        
        .step {
            margin: 25px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .step-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .checklist {
            list-style: none;
            padding: 0;
            margin: 15px 0;
        }
        
        .checklist li {
            padding: 10px;
            margin: 5px 0;
            background: white;
            border-radius: 5px;
            display: flex;
            align-items: center;
        }
        
        .checklist li::before {
            content: '✓';
            color: #28a745;
            font-weight: bold;
            margin-right: 10px;
            font-size: 18px;
        }
        
        .checklist li.pending::before {
            content: '○';
            color: #999;
        }
        
        .checklist li.error::before {
            content: '✗';
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📦 Install Composer Dependencies</h1>
        <p class="subtitle">Install vendor folder for Laravel application</p>
        
        <!-- Status Check -->
        <?php if ($vendorExists && $autoloadExists): ?>
            <div class="status-box status-success">
                ✅ <strong>Vendor directory already installed!</strong><br>
                <div style="margin-top: 10px;">
                    <ul class="checklist">
                        <li>vendor/ directory exists</li>
                        <li>vendor/autoload.php exists</li>
                    </ul>
                </div>
            </div>
            
            <div class="status-box status-info">
                💡 <strong>Everything is ready!</strong> Your Composer dependencies are already installed.
            </div>
            
        <?php elseif (!$composerJsonExists): ?>
            <div class="status-box status-error">
                ❌ <strong>Error:</strong> composer.json file not found!<br>
                Please make sure composer.json exists in the laravel-crm directory.
            </div>
            
        <?php else: ?>
            <div class="status-box status-warning">
                ⚠️ <strong>Vendor directory is missing</strong><br>
                You need to install Composer dependencies to continue.
            </div>
            
            <!-- Method 1: cPanel Terminal -->
            <div class="step">
                <div class="step-title">📋 Method 1: Via cPanel Terminal (Recommended)</div>
                <p style="color: #666; margin-bottom: 15px;">This is the easiest method for shared hosting:</p>
                
                <div style="margin: 15px 0;">
                    <strong>Step 1:</strong> Login to cPanel<br>
                    <strong>Step 2:</strong> Open "Terminal" or "SSH Access"<br>
                    <strong>Step 3:</strong> Run these commands:
                </div>
                
                <div class="code-block" style="position: relative;">
                    <button class="copy-btn" onclick="copyToClipboard(this)">Copy</button>
                    cd <?php echo htmlspecialchars($basePath); ?><br>
                    <?php echo $composerCommand ? htmlspecialchars($composerCommand) : 'composer'; ?> install --no-dev --optimize-autoloader
                </div>
                
                <div class="status-box status-info" style="margin-top: 15px;">
                    ⏱️ <strong>Time:</strong> This will take 2-5 minutes depending on your server speed.
                </div>
            </div>
            
            <!-- Method 2: SSH -->
            <div class="step">
                <div class="step-title">📋 Method 2: Via SSH (If you have SSH access)</div>
                
                <div class="code-block" style="position: relative;">
                    <button class="copy-btn" onclick="copyToClipboard(this)">Copy</button>
                    ssh your-username@your-server<br>
                    cd <?php echo htmlspecialchars($basePath); ?><br>
                    <?php echo $composerCommand ? htmlspecialchars($composerCommand) : 'composer'; ?> install --no-dev --optimize-autoloader
                </div>
            </div>
            
            <!-- Method 3: Manual Upload (Not Recommended) -->
            <div class="step">
                <div class="step-title">📋 Method 3: Manual Upload (Not Recommended)</div>
                <div class="status-box status-warning">
                    ⚠️ <strong>Warning:</strong> This method is NOT recommended because:
                    <ul style="margin-left: 20px; margin-top: 10px; line-height: 1.8;">
                        <li>Vendor folder is very large (50-100 MB)</li>
                        <li>Upload will take very long time</li>
                        <li>May have compatibility issues</li>
                    </ul>
                </div>
                <p style="color: #666; margin-top: 15px;">
                    If you still want to upload manually:
                </p>
                <ol style="margin-left: 20px; line-height: 1.8; color: #666;">
                    <li>Run <code>composer install</code> on your local computer</li>
                    <li>Upload the entire <code>vendor/</code> folder to server</li>
                    <li>Make sure all files are uploaded correctly</li>
                </ol>
            </div>
            
            <!-- Composer Detection -->
            <?php if ($composerCommand): ?>
                <div class="status-box status-success">
                    ✅ <strong>Composer detected:</strong> <?php echo htmlspecialchars($composerCommand); ?><br>
                    You can use this command in Terminal.
                </div>
            <?php else: ?>
                <div class="status-box status-warning">
                    ⚠️ <strong>Composer not detected automatically.</strong><br>
                    Try these commands in order:
                    <div class="code-block" style="margin-top: 10px;">
                        composer install --no-dev --optimize-autoloader<br>
                        /usr/local/bin/composer install --no-dev --optimize-autoloader<br>
                        php /usr/local/bin/composer.phar install --no-dev --optimize-autoloader
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- What Happens -->
            <div class="step">
                <div class="step-title">📊 What Will Happen:</div>
                <ul class="checklist">
                    <li class="pending">Download all Composer packages</li>
                    <li class="pending">Create vendor/ directory</li>
                    <li class="pending">Generate vendor/autoload.php</li>
                    <li class="pending">Optimize autoloader for production</li>
                    <li class="pending">Install all Laravel dependencies</li>
                </ul>
            </div>
            
            <!-- After Installation -->
            <div class="step">
                <div class="step-title">✅ After Installation:</div>
                <ol style="margin-left: 20px; line-height: 1.8; color: #666;">
                    <li>Refresh this page to verify installation</li>
                    <li>Check that vendor/autoload.php exists</li>
                    <li>Test your application</li>
                </ol>
            </div>
        <?php endif; ?>
        
        <!-- Troubleshooting -->
        <div class="step">
            <div class="step-title">🔧 Troubleshooting</div>
            
            <div style="margin: 15px 0;">
                <strong>Issue: "composer: command not found"</strong>
                <div class="code-block" style="margin-top: 10px;">
                    /usr/local/bin/composer install --no-dev --optimize-autoloader
                </div>
            </div>
            
            <div style="margin: 15px 0;">
                <strong>Issue: "Permission denied"</strong>
                <div class="code-block" style="margin-top: 10px;">
                    chmod 755 laravel-crm<br>
                    cd laravel-crm<br>
                    composer install --no-dev --optimize-autoloader
                </div>
            </div>
            
            <div style="margin: 15px 0;">
                <strong>Issue: Composer not available</strong>
                <p style="color: #666; margin-top: 10px;">
                    Contact Hostinger support and ask them to:
                    <ul style="margin-left: 20px; margin-top: 10px; line-height: 1.8;">
                        <li>Enable Composer on your account</li>
                        <li>Or run: <code>composer install</code> in your laravel-crm directory</li>
                    </ul>
                </p>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div style="margin-top: 30px; text-align: center;">
            <a href="?refresh=1" class="btn">🔄 Refresh & Check Status</a>
            <a href="install.php" class="btn btn-secondary">← Back to Installer</a>
        </div>
        
        <!-- Footer -->
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e0e0e0; text-align: center; color: #666; font-size: 12px;">
            <p><strong>Current Status:</strong></p>
            <ul style="list-style: none; margin-top: 10px;">
                <li>composer.json: <?php echo $composerJsonExists ? '✅ Exists' : '❌ Missing'; ?></li>
                <li>vendor/ directory: <?php echo $vendorExists ? '✅ Exists' : '❌ Missing'; ?></li>
                <li>vendor/autoload.php: <?php echo $autoloadExists ? '✅ Exists' : '❌ Missing'; ?></li>
                <li>Composer command: <?php echo $composerCommand ? '✅ ' . htmlspecialchars($composerCommand) : '❌ Not detected'; ?></li>
            </ul>
            <p style="margin-top: 15px;">Base Path: <?php echo htmlspecialchars($basePath); ?></p>
            <p style="margin-top: 5px;">Checked at: <?php echo date('Y-m-d H:i:s'); ?></p>
        </div>
    </div>
    
    <script>
        function copyToClipboard(button) {
            const codeBlock = button.parentElement;
            const text = codeBlock.textContent.replace('Copy', '').trim();
            
            navigator.clipboard.writeText(text).then(function() {
                button.textContent = 'Copied!';
                button.style.background = '#28a745';
                setTimeout(function() {
                    button.textContent = 'Copy';
                    button.style.background = '#667eea';
                }, 2000);
            });
        }
    </script>
</body>
</html>

