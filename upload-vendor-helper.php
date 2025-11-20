<?php
/**
 * Vendor Upload Helper - Verify and Guide
 * 
 * यह file vendor folder upload करने के बाद verify करने के लिए है
 * 
 * Usage: https://dev.baseinfrasolutions.com/upload-vendor-helper.php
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

// Count files in vendor (if exists)
$vendorFileCount = 0;
$vendorSize = 0;
if ($vendorExists) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($vendorPath, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($iterator as $file) {
        if ($file->isFile()) {
            $vendorFileCount++;
            $vendorSize += $file->getSize();
        }
    }
}

$vendorSizeMB = round($vendorSize / 1024 / 1024, 2);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Upload Helper - Laravel CRM</title>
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
        
        .code-block {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            overflow-x: auto;
            margin: 15px 0;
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
        
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin: 20px 0;
        }
        
        .stat-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        
        .stat-value {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            color: #666;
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
        
        .checklist li.error::before {
            content: '✗';
            color: #dc3545;
        }
        
        .checklist li.pending::before {
            content: '○';
            color: #999;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📦 Vendor Upload Helper</h1>
        <p class="subtitle">Verify and guide for vendor folder upload</p>
        
        <!-- Status Check -->
        <?php if ($vendorExists && $autoloadExists): ?>
            <div class="status-box status-success">
                ✅ <strong>Vendor folder successfully uploaded!</strong><br>
                <div style="margin-top: 15px;">
                    <div class="stats">
                        <div class="stat-box">
                            <div class="stat-value"><?php echo number_format($vendorFileCount); ?></div>
                            <div class="stat-label">Files</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-value"><?php echo $vendorSizeMB; ?> MB</div>
                            <div class="stat-label">Total Size</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-value">✅</div>
                            <div class="stat-label">Status</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="step">
                <div class="step-title">✅ Verification Checklist</div>
                <ul class="checklist">
                    <li>vendor/ directory exists</li>
                    <li>vendor/autoload.php exists</li>
                    <li><?php echo number_format($vendorFileCount); ?> files uploaded</li>
                    <li>Total size: <?php echo $vendorSizeMB; ?> MB (expected: 50-100 MB)</li>
                </ul>
            </div>
            
            <div class="status-box status-success" style="margin-top: 20px; font-size: 18px; padding: 20px;">
                🎉 <strong>Everything looks good!</strong><br><br>
                Your vendor folder is properly installed and ready to use.
            </div>
            
        <?php elseif ($vendorExists && !$autoloadExists): ?>
            <div class="status-box status-warning">
                ⚠️ <strong>Vendor folder exists but autoload.php is missing</strong><br>
                This usually means the upload was incomplete.
            </div>
            
            <div class="step">
                <div class="step-title">🔧 Solutions:</div>
                <ol style="margin-left: 20px; line-height: 1.8; color: #666;">
                    <li><strong>Re-upload vendor folder</strong> - Make sure all files are uploaded</li>
                    <li><strong>Use ZIP method</strong> - Compress vendor locally, upload ZIP, extract on server</li>
                    <li><strong>Check file permissions</strong> - vendor/ folder should be 755</li>
                    <li><strong>Run composer dump-autoload</strong> on server (if composer available)</li>
                </ol>
            </div>
            
        <?php else: ?>
            <div class="status-box status-error">
                ❌ <strong>Vendor folder not found</strong><br>
                You need to upload the vendor folder to continue.
            </div>
            
            <!-- Upload Instructions -->
            <div class="step">
                <div class="step-title">📋 How to Create and Upload Vendor Folder</div>
                
                <h3 style="margin-top: 20px; margin-bottom: 10px;">Step 1: Create Vendor Locally</h3>
                <div class="code-block">
cd "C:\Users\vivek\OneDrive\Documents\Akasha CRM For Devlopments\laravel-crm"<br>
composer install --no-dev --optimize-autoloader
                </div>
                
                <h3 style="margin-top: 20px; margin-bottom: 10px;">Step 2: Compress Vendor (Recommended)</h3>
                <div class="code-block">
# Windows PowerShell:<br>
Compress-Archive -Path "vendor" -DestinationPath "vendor.zip" -Force
                </div>
                
                <h3 style="margin-top: 20px; margin-bottom: 10px;">Step 3: Upload to Server</h3>
                <div class="status-box status-info">
                    <strong>Option A: Upload ZIP (Recommended)</strong><br>
                    <ul style="margin-left: 20px; margin-top: 10px; line-height: 1.8;">
                        <li>Upload vendor.zip to laravel-crm/ folder</li>
                        <li>Via cPanel File Manager: Right-click → Extract</li>
                        <li>Extract to laravel-crm/ folder</li>
                        <li>Delete vendor.zip after extraction</li>
                    </ul>
                </div>
                
                <div class="status-box status-warning" style="margin-top: 15px;">
                    <strong>Option B: Upload Folder Directly</strong><br>
                    <ul style="margin-left: 20px; margin-top: 10px; line-height: 1.8;">
                        <li>Use FTP client (FileZilla)</li>
                        <li>Upload entire vendor/ folder</li>
                        <li>⚠️ This will take 30-60 minutes (folder is large)</li>
                    </ul>
                </div>
                
                <h3 style="margin-top: 20px; margin-bottom: 10px;">Step 4: Verify</h3>
                <p style="color: #666;">Refresh this page after upload to verify installation.</p>
            </div>
            
            <!-- Alternative: Server Installation -->
            <div class="step">
                <div class="step-title">💡 Alternative: Install on Server (Faster)</div>
                <p style="color: #666; margin-bottom: 15px;">
                    If your server has Composer, this is much faster (2-5 minutes):
                </p>
                <div class="code-block">
# Via cPanel Terminal:<br>
cd laravel-crm<br>
composer install --no-dev --optimize-autoloader
                </div>
                <a href="install-vendor.php" class="btn" style="margin-top: 15px;">📦 Go to Installation Guide</a>
            </div>
        <?php endif; ?>
        
        <!-- File Structure Check -->
        <?php if ($vendorExists): ?>
            <div class="step">
                <div class="step-title">📁 Important Files Check</div>
                <ul class="checklist">
                    <li class="<?php echo file_exists($vendorPath . '/autoload.php') ? '' : 'error'; ?>">vendor/autoload.php</li>
                    <li class="<?php echo is_dir($vendorPath . '/laravel') ? '' : 'pending'; ?>">vendor/laravel/ (Laravel framework)</li>
                    <li class="<?php echo is_dir($vendorPath . '/guzzlehttp') ? '' : 'pending'; ?>">vendor/guzzlehttp/ (HTTP client)</li>
                    <li class="<?php echo is_dir($vendorPath . '/symfony') ? '' : 'pending'; ?>">vendor/symfony/ (Symfony components)</li>
                </ul>
            </div>
        <?php endif; ?>
        
        <!-- Action Buttons -->
        <div style="margin-top: 30px; text-align: center;">
            <a href="?refresh=1" class="btn">🔄 Refresh & Check Again</a>
            <a href="install-vendor.php" class="btn btn-secondary">📦 Installation Guide</a>
            <a href="server-error-checker.php" class="btn btn-secondary">🔍 Error Checker</a>
        </div>
        
        <!-- Footer -->
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e0e0e0; text-align: center; color: #666; font-size: 12px;">
            <p><strong>Current Status:</strong></p>
            <ul style="list-style: none; margin-top: 10px;">
                <li>vendor/ directory: <?php echo $vendorExists ? '✅ Exists' : '❌ Missing'; ?></li>
                <li>vendor/autoload.php: <?php echo $autoloadExists ? '✅ Exists' : '❌ Missing'; ?></li>
                <?php if ($vendorExists): ?>
                    <li>Files count: <?php echo number_format($vendorFileCount); ?> files</li>
                    <li>Total size: <?php echo $vendorSizeMB; ?> MB</li>
                <?php endif; ?>
            </ul>
            <p style="margin-top: 15px;">Base Path: <?php echo htmlspecialchars($basePath); ?></p>
            <p style="margin-top: 5px;">Checked at: <?php echo date('Y-m-d H:i:s'); ?></p>
        </div>
    </div>
</body>
</html>

