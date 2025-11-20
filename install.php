<?php
/**
 * Laravel CRM - Installation Wizard
 * 
 * यह page server पर upload करें और browser में open करें
 * सभी details fill करें और automatic installation हो जाएगी
 * 
 * Usage: https://dev.baseinfrasolutions.com/install.php
 */

// Prevent caching
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');

// Enable error display
error_reporting(E_ALL);
ini_set('display_errors', 1);

$basePath = __DIR__;
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
$errors = [];
$success = [];
$warnings = [];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $step = isset($_POST['step']) ? (int)$_POST['step'] : 1;
    
    if ($step === 1) {
        // Step 1: Create .env file
        $envContent = generateEnvFile($_POST);
        $envPath = $basePath . '/.env';
        
        if (file_put_contents($envPath, $envContent)) {
            chmod($envPath, 0644);
            $success[] = '.env file created successfully';
            $step = 2;
        } else {
            $errors[] = 'Failed to create .env file. Check file permissions.';
        }
    } elseif ($step === 2) {
        // Step 2: Set permissions
        $permsSet = setPermissions($basePath);
        if ($permsSet) {
            $success[] = 'File permissions set successfully';
            $step = 3;
        } else {
            $warnings[] = 'Some permissions could not be set. You may need to set them manually via cPanel.';
            $step = 3;
        }
    } elseif ($step === 3) {
        // Step 3: Generate APP_KEY
        $keyGenerated = generateAppKey($basePath);
        if ($keyGenerated) {
            $success[] = 'APP_KEY generated successfully';
            $step = 4;
        } else {
            $errors[] = 'Failed to generate APP_KEY. You may need to run: php artisan key:generate';
            $step = 4;
        }
    }
}

function generateEnvFile($data) {
    $env = <<<ENV
APP_NAME="{$data['app_name']}"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_TIMEZONE={$data['timezone']}
APP_URL={$data['app_url']}

APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US

APP_MAINTENANCE_DRIVER=file
APP_MAINTENANCE_STORE=database

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST={$data['db_host']}
DB_PORT={$data['db_port']}
DB_DATABASE={$data['db_database']}
DB_USERNAME={$data['db_username']}
DB_PASSWORD={$data['db_password']}

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database

CACHE_STORE=database
CACHE_PREFIX=

MEMCACHED_HOST=127.0.0.1

REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER={$data['mail_mailer']}
MAIL_HOST={$data['mail_host']}
MAIL_PORT={$data['mail_port']}
MAIL_USERNAME={$data['mail_username']}
MAIL_PASSWORD={$data['mail_password']}
MAIL_ENCRYPTION={$data['mail_encryption']}
MAIL_FROM_ADDRESS={$data['mail_from_address']}
MAIL_FROM_NAME="{$data['app_name']}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

VITE_APP_NAME="{$data['app_name']}"
ENV;
    return $env;
}

function setPermissions($basePath) {
    $dirs = [
        'storage',
        'storage/logs',
        'storage/framework',
        'storage/app',
        'bootstrap/cache'
    ];
    
    $success = true;
    foreach ($dirs as $dir) {
        $path = $basePath . '/' . $dir;
        if (is_dir($path)) {
            if (!@chmod($path, 0755)) {
                $success = false;
            }
        }
    }
    
    $envPath = $basePath . '/.env';
    if (file_exists($envPath)) {
        @chmod($envPath, 0644);
    }
    
    return $success;
}

function generateAppKey($basePath) {
    // Try to generate key using artisan
    $artisanPath = $basePath . '/artisan';
    $vendorPath = $basePath . '/vendor/autoload.php';
    
    if (file_exists($artisanPath) && file_exists($vendorPath)) {
        // Try to run artisan key:generate
        $command = "cd " . escapeshellarg($basePath) . " && php artisan key:generate --force 2>&1";
        $output = [];
        $returnVar = 0;
        @exec($command, $output, $returnVar);
        
        if ($returnVar === 0) {
            return true;
        }
    }
    
    // Fallback: Generate key manually
    $key = 'base64:' . base64_encode(random_bytes(32));
    $envPath = $basePath . '/.env';
    
    if (file_exists($envPath)) {
        $envContent = file_get_contents($envPath);
        $envContent = preg_replace('/APP_KEY=.*/', 'APP_KEY=' . $key, $envContent);
        return file_put_contents($envPath, $envContent) !== false;
    }
    
    return false;
}

function checkStatus($basePath) {
    $status = [
        'env_exists' => file_exists($basePath . '/.env'),
        'vendor_exists' => is_dir($basePath . '/vendor'),
        'autoload_exists' => file_exists($basePath . '/vendor/autoload.php'),
        'storage_writable' => is_writable($basePath . '/storage'),
        'cache_writable' => is_writable($basePath . '/bootstrap/cache'),
        'app_key_set' => false
    ];
    
    if ($status['env_exists']) {
        $envContent = file_get_contents($basePath . '/.env');
        $status['app_key_set'] = preg_match('/APP_KEY=base64:.+/', $envContent);
    }
    
    return $status;
}

$status = checkStatus($basePath);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel CRM - Installation Wizard</title>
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
        
        .progress-bar {
            background: #e0e0e0;
            border-radius: 10px;
            height: 30px;
            margin-bottom: 30px;
            overflow: hidden;
            position: relative;
        }
        
        .progress-fill {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            height: 100%;
            transition: width 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }
        
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        
        .step {
            flex: 1;
            text-align: center;
            padding: 10px;
            position: relative;
        }
        
        .step::after {
            content: '';
            position: absolute;
            top: 20px;
            left: 50%;
            width: 100%;
            height: 2px;
            background: #e0e0e0;
            z-index: 0;
        }
        
        .step:last-child::after {
            display: none;
        }
        
        .step.active .step-number {
            background: #667eea;
            color: white;
        }
        
        .step.completed .step-number {
            background: #28a745;
            color: white;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e0e0e0;
            color: #999;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: 600;
            position: relative;
            z-index: 1;
        }
        
        .step-title {
            font-size: 12px;
            color: #666;
        }
        
        .form-section {
            margin-bottom: 30px;
        }
        
        .section-title {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        
        input[type="text"],
        input[type="password"],
        input[type="email"],
        input[type="number"],
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        input:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .help-text {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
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
            transition: transform 0.2s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        
        .status-box {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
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
        
        .checklist {
            list-style: none;
            padding: 0;
        }
        
        .checklist li {
            padding: 10px;
            margin: 5px 0;
            background: #f8f9fa;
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
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Laravel CRM - Installation Wizard</h1>
        <p class="subtitle">Complete setup in just a few steps</p>
        
        <!-- Progress Bar -->
        <div class="progress-bar">
            <div class="progress-fill" style="width: <?php echo ($step / 4) * 100; ?>%">
                Step <?php echo $step; ?> of 4
            </div>
        </div>
        
        <!-- Step Indicator -->
        <div class="step-indicator">
            <div class="step <?php echo $step >= 1 ? 'active' : ''; ?> <?php echo $status['env_exists'] ? 'completed' : ''; ?>">
                <div class="step-number">1</div>
                <div class="step-title">Configuration</div>
            </div>
            <div class="step <?php echo $step >= 2 ? 'active' : ''; ?> <?php echo $status['storage_writable'] ? 'completed' : ''; ?>">
                <div class="step-number">2</div>
                <div class="step-title">Permissions</div>
            </div>
            <div class="step <?php echo $step >= 3 ? 'active' : ''; ?> <?php echo $status['app_key_set'] ? 'completed' : ''; ?>">
                <div class="step-number">3</div>
                <div class="step-title">Security</div>
            </div>
            <div class="step <?php echo $step >= 4 ? 'active' : ''; ?> <?php echo $status['vendor_exists'] ? 'completed' : ''; ?>">
                <div class="step-number">4</div>
                <div class="step-title">Dependencies</div>
            </div>
        </div>
        
        <!-- Messages -->
        <?php if (!empty($success)): ?>
            <?php foreach ($success as $msg): ?>
                <div class="status-box status-success">✅ <?php echo htmlspecialchars($msg); ?></div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
            <?php foreach ($errors as $msg): ?>
                <div class="status-box status-error">❌ <?php echo htmlspecialchars($msg); ?></div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <?php if (!empty($warnings)): ?>
            <?php foreach ($warnings as $msg): ?>
                <div class="status-box status-warning">⚠️ <?php echo htmlspecialchars($msg); ?></div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <!-- Step 1: Configuration Form -->
        <?php if ($step === 1): ?>
            <form method="POST" action="?step=1">
                <input type="hidden" name="step" value="1">
                
                <div class="form-section">
                    <h2 class="section-title">📋 Application Configuration</h2>
                    
                    <div class="form-group">
                        <label>Application Name *</label>
                        <input type="text" name="app_name" value="Akasha CRM" required>
                        <div class="help-text">Name of your CRM application</div>
                    </div>
                    
                    <div class="form-group">
                        <label>Application URL *</label>
                        <input type="text" name="app_url" value="https://dev.baseinfrasolutions.com" required>
                        <div class="help-text">Your website URL (with https://)</div>
                    </div>
                    
                    <div class="form-group">
                        <label>Timezone</label>
                        <select name="timezone">
                            <option value="UTC" selected>UTC</option>
                            <option value="Asia/Kolkata">Asia/Kolkata (IST)</option>
                            <option value="America/New_York">America/New_York (EST)</option>
                            <option value="Europe/London">Europe/London (GMT)</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-section">
                    <h2 class="section-title">🗄️ Database Configuration</h2>
                    
                    <div class="form-group">
                        <label>Database Host *</label>
                        <input type="text" name="db_host" value="localhost" required>
                        <div class="help-text">Usually 'localhost' for shared hosting</div>
                    </div>
                    
                    <div class="form-group">
                        <label>Database Port</label>
                        <input type="number" name="db_port" value="3306">
                    </div>
                    
                    <div class="form-group">
                        <label>Database Name *</label>
                        <input type="text" name="db_database" value="u188221078_dev" required>
                        <div class="help-text">Your MySQL database name</div>
                    </div>
                    
                    <div class="form-group">
                        <label>Database Username *</label>
                        <input type="text" name="db_username" value="u188221078_dev" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Database Password *</label>
                        <input type="password" name="db_password" value="GoldBoy9369" required>
                    </div>
                </div>
                
                <div class="form-section">
                    <h2 class="section-title">📧 Mail Configuration</h2>
                    
                    <div class="form-group">
                        <label>Mail Driver</label>
                        <select name="mail_mailer">
                            <option value="smtp" selected>SMTP</option>
                            <option value="sendmail">Sendmail</option>
                            <option value="mail">PHP Mail</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>SMTP Host</label>
                        <input type="text" name="mail_host" value="smtp.hostinger.com">
                        <div class="help-text">Your SMTP server address</div>
                    </div>
                    
                    <div class="form-group">
                        <label>SMTP Port</label>
                        <input type="number" name="mail_port" value="465">
                        <div class="help-text">Usually 465 for SSL, 587 for TLS</div>
                    </div>
                    
                    <div class="form-group">
                        <label>SMTP Username</label>
                        <input type="email" name="mail_username" value="aakashatest@baseinfrasolutions.com">
                    </div>
                    
                    <div class="form-group">
                        <label>SMTP Password</label>
                        <input type="password" name="mail_password" value="Base@9098">
                    </div>
                    
                    <div class="form-group">
                        <label>Mail Encryption</label>
                        <select name="mail_encryption">
                            <option value="ssl" selected>SSL</option>
                            <option value="tls">TLS</option>
                            <option value="">None</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>From Email Address</label>
                        <input type="email" name="mail_from_address" value="aakashatest@baseinfrasolutions.com">
                    </div>
                </div>
                
                <button type="submit" class="btn">Continue to Step 2 →</button>
            </form>
        
        <!-- Step 2: Permissions -->
        <?php elseif ($step === 2): ?>
            <form method="POST" action="?step=2">
                <input type="hidden" name="step" value="2">
                
                <div class="form-section">
                    <h2 class="section-title">🔐 Setting File Permissions</h2>
                    
                    <div class="status-box status-info">
                        <strong>What's happening:</strong> Setting correct permissions for storage and cache directories...
                    </div>
                    
                    <ul class="checklist">
                        <li class="<?php echo $status['storage_writable'] ? '' : 'pending'; ?>">Storage directory (755)</li>
                        <li class="<?php echo $status['cache_writable'] ? '' : 'pending'; ?>">Bootstrap cache directory (755)</li>
                        <li class="<?php echo $status['env_exists'] ? '' : 'pending'; ?>">.env file (644)</li>
                    </ul>
                    
                    <button type="submit" class="btn">Set Permissions & Continue →</button>
                </div>
            </form>
        
        <!-- Step 3: Generate APP_KEY -->
        <?php elseif ($step === 3): ?>
            <form method="POST" action="?step=3">
                <input type="hidden" name="step" value="3">
                
                <div class="form-section">
                    <h2 class="section-title">🔑 Generating Application Key</h2>
                    
                    <div class="status-box status-info">
                        <strong>What's happening:</strong> Generating secure encryption key for your application...
                    </div>
                    
                    <?php if ($status['app_key_set']): ?>
                        <div class="status-box status-success">
                            ✅ APP_KEY is already set in .env file
                        </div>
                    <?php else: ?>
                        <div class="status-box status-warning">
                            ⚠️ APP_KEY needs to be generated
                        </div>
                    <?php endif; ?>
                    
                    <button type="submit" class="btn">Generate APP_KEY & Continue →</button>
                </div>
            </form>
        
        <!-- Step 4: Dependencies -->
        <?php elseif ($step === 4): ?>
            <div class="form-section">
                <h2 class="section-title">📦 Composer Dependencies</h2>
                
                <?php if ($status['vendor_exists'] && $status['autoload_exists']): ?>
                    <div class="status-box status-success">
                        ✅ Vendor directory exists with autoload.php
                    </div>
                    <div class="status-box status-success" style="margin-top: 20px; font-size: 18px; padding: 20px;">
                        🎉 <strong>Installation Complete!</strong><br><br>
                        Your Laravel CRM is ready to use!
                    </div>
                <?php else: ?>
                    <div class="status-box status-error">
                        ❌ Vendor directory is missing
                    </div>
                    
                    <div class="status-box status-info">
                        <strong>Next Step Required:</strong> Install Composer dependencies
                    </div>
                    
                    <h3 style="margin-top: 20px; margin-bottom: 10px;">Option 1: Via cPanel Terminal (Recommended)</h3>
                    <div class="code-block">
cd laravel-crm<br>
composer install --no-dev --optimize-autoloader
                    </div>
                    
                    <h3 style="margin-top: 20px; margin-bottom: 10px;">Option 2: Via SSH</h3>
                    <div class="code-block">
ssh your-server<br>
cd /path/to/laravel-crm<br>
composer install --no-dev --optimize-autoloader
                    </div>
                    
                    <div class="status-box status-warning" style="margin-top: 20px;">
                        ⚠️ <strong>Important:</strong> After running composer install, refresh this page to verify installation.
                    </div>
                    
                    <a href="?step=4" class="btn" style="text-decoration: none; display: inline-block; margin-top: 20px;">
                        🔄 Refresh & Check Again
                    </a>
                <?php endif; ?>
                
                <!-- Final Status -->
                <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 10px;">
                    <h3 style="margin-bottom: 15px;">📊 Installation Status</h3>
                    <ul class="checklist">
                        <li class="<?php echo $status['env_exists'] ? '' : 'pending'; ?>">.env file created</li>
                        <li class="<?php echo $status['storage_writable'] ? '' : 'pending'; ?>">Storage permissions set</li>
                        <li class="<?php echo $status['cache_writable'] ? '' : 'pending'; ?>">Cache permissions set</li>
                        <li class="<?php echo $status['app_key_set'] ? '' : 'pending'; ?>">APP_KEY generated</li>
                        <li class="<?php echo $status['vendor_exists'] ? '' : 'pending'; ?>">Vendor directory exists</li>
                        <li class="<?php echo $status['autoload_exists'] ? '' : 'pending'; ?>">Autoload file exists</li>
                    </ul>
                </div>
                
                <?php if ($status['vendor_exists'] && $status['autoload_exists']): ?>
                    <div style="margin-top: 30px; text-align: center;">
                        <a href="../" class="btn" style="text-decoration: none; display: inline-block;">
                            🚀 Go to Application
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <!-- Footer -->
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e0e0e0; text-align: center; color: #666; font-size: 12px;">
            <p>Installation Wizard - Laravel CRM</p>
            <p style="margin-top: 5px;">Base Path: <?php echo htmlspecialchars($basePath); ?></p>
        </div>
    </div>
</body>
</html>

