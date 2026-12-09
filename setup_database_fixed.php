<?php
/**
 * Database Setup Script - Fixed Version
 * Tries multiple common password configurations
 */

ini_set('display_errors', '1');
error_reporting(E_ALL);

echo "<!DOCTYPE html><html><head><title>Database Setup</title><style>
body{font-family:Arial,sans-serif;max-width:800px;margin:50px auto;padding:20px;}
.success{background:#d4edda;border:1px solid #c3e6cb;padding:15px;border-radius:5px;color:#155724;margin:10px 0;}
.error{background:#f8d7da;border:1px solid #f5c6cb;padding:15px;border-radius:5px;color:#721c24;margin:10px 0;}
.info{background:#d1ecf1;border:1px solid #bee5eb;padding:15px;border-radius:5px;color:#0c5460;margin:10px 0;}
.warning{background:#fff3cd;border:1px solid #ffeaa7;padding:15px;border-radius:5px;color:#856404;margin:10px 0;}
pre{background:#f5f5f5;padding:10px;border-radius:3px;overflow:auto;font-size:12px;}
.btn{display:inline-block;padding:10px 20px;background:#007bff;color:white;text-decoration:none;border-radius:5px;margin:10px 5px 0 0;}
.btn:hover{background:#0056b3;}
input[type=password]{padding:8px;border:1px solid #ddd;border-radius:4px;width:300px;}
</style></head><body>";

echo "<h1>🚀 Capstone System - Database Setup</h1>";

$host = '127.0.0.1';
$port = 3306;
$dbname = 'capstone_system';
$user = 'root';

// Common passwords to try
$passwordsToTry = [
    '',  // No password (default XAMPP)
    'USLTCapstoneSystem2026!',  // Your custom password
    'root',  // Common default
    'password',  // Another common one
];

// Check if password was submitted via form
if (isset($_POST['custom_password'])) {
    $passwordsToTry = [$_POST['custom_password']];
}

$pdo = null;
$workingPassword = null;

echo "<div class='info'>🔐 <strong>Step 1:</strong> Finding MySQL password...</div>";

foreach ($passwordsToTry as $pass) {
    try {
        $testPdo = new PDO("mysql:host={$host};port={$port}", $user, $pass);
        $testPdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo = $testPdo;
        $workingPassword = $pass;
        $passDisplay = $pass === '' ? '(no password)' : '***';
        echo "<div class='success'>✅ Connected successfully with password: {$passDisplay}</div>";
        break;
    } catch (PDOException $e) {
        // Try next password
        continue;
    }
}

if ($pdo === null) {
    echo "<div class='error'><h3>❌ Could not connect to MySQL</h3>";
    echo "<p>None of the default passwords worked. Please enter your MySQL root password:</p>";
    echo "<form method='post'>";
    echo "<input type='password' name='custom_password' placeholder='Enter MySQL root password' required>";
    echo "<button type='submit' class='btn'>Try Connection</button>";
    echo "</form>";
    echo "<div class='warning'><strong>How to find your password:</strong><ul>";
    echo "<li>Open XAMPP Control Panel → Click 'Shell'</li>";
    echo "<li>Type: <code>mysql -u root -p</code></li>";
    echo "<li>It will ask for password - try what you remember</li>";
    echo "<li>Or check your notes/config files</li>";
    echo "</ul></div>";
    echo "</div></body></html>";
    exit;
}

try {
    // Step 2: Create database
    echo "<div class='info'>📦 <strong>Step 2:</strong> Creating database '{$dbname}'...</div>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS {$dbname} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<div class='success'>✅ Database created!</div>";

    // Step 3: Connect to database
    echo "<div class='info'>🔌 <strong>Step 3:</strong> Connecting to database...</div>";
    $pdo = new PDO("mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4", $user, $workingPassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<div class='success'>✅ Connected to '{$dbname}'!</div>";

    // Step 4: Check existing tables
    echo "<div class='info'>🔍 <strong>Step 4:</strong> Checking tables...</div>";
    $result = $pdo->query("SHOW TABLES");
    $tables = $result->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($tables) > 0) {
        echo "<div class='success'>✅ Found " . count($tables) . " tables</div>";
        echo "<div class='warning'>⚠️ Database already set up!</div>";
    } else {
        // Step 5: Load schema
        $schemaFile = __DIR__ . '/sql/schema.sql';
        if (!file_exists($schemaFile)) {
            throw new Exception("Schema file not found at: {$schemaFile}");
        }
        
        echo "<div class='info'>📋 <strong>Step 5:</strong> Creating tables from schema.sql...</div>";
        
        $schema = file_get_contents($schemaFile);
        $schema = preg_replace('/--.*$/m', '', $schema);
        $schema = preg_replace('#/\*.*?\*/#s', '', $schema);
        $statements = array_filter(array_map('trim', explode(';', $schema)));
        
        $executed = 0;
        foreach ($statements as $stmt) {
            if (!empty($stmt) && !preg_match('/^(USE |CREATE DATABASE)/i', $stmt)) {
                try {
                    $pdo->exec($stmt);
                    $executed++;
                } catch (PDOException $e) {
                    if (strpos($e->getMessage(), 'already exists') === false) {
                        echo "<div class='error'>Error on statement: " . substr($stmt, 0, 100) . "...<br>" . $e->getMessage() . "</div>";
                    }
                }
            }
        }
        
        echo "<div class='success'>✅ Executed {$executed} SQL statements!</div>";
        
        $result = $pdo->query("SHOW TABLES");
        $tables = $result->fetchAll(PDO::FETCH_COLUMN);
        echo "<div class='success'>✅ Created " . count($tables) . " tables!</div>";
    }

    // Step 6: Create admin user
    echo "<div class='info'>👤 <strong>Step 6:</strong> Checking admin account...</div>";
    $adminCheck = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
    
    if ($adminCheck > 0) {
        echo "<div class='success'>✅ Admin account exists!</div>";
    } else {
        $pdo->exec("
            INSERT INTO users (role, first_name, last_name, email, password_hash, status) 
            VALUES ('admin', 'System', 'Administrator', 'admin@usl.edu.ph', 
                    '" . password_hash('admin123', PASSWORD_DEFAULT) . "', 'active')
        ");
        echo "<div class='success'>✅ Admin account created!<br>
        <strong>Email:</strong> admin@usl.edu.ph<br>
        <strong>Password:</strong> admin123</div>";
    }

    // Step 7: Update config file
    echo "<div class='info'>⚙️ <strong>Step 7:</strong> Updating config.php with working credentials...</div>";
    
    $configPath = __DIR__ . '/config/config.php';
    $configContent = file_get_contents($configPath);
    
    // Update port and password
    $configContent = preg_replace(
        "/'port' => \(int\) \(\\\$_ENV\['DB_PORT'\] \?\? \d+\)/",
        "'port' => (int) (\$_ENV['DB_PORT'] ?? {$port})",
        $configContent
    );
    
    $passValue = $workingPassword === '' ? '' : $workingPassword;
    $configContent = preg_replace(
        "/'pass' => \\\$_ENV\['DB_PASS'\] \?\? '[^']*'/",
        "'pass' => \$_ENV['DB_PASS'] ?? '{$passValue}'",
        $configContent
    );
    
    file_put_contents($configPath, $configContent);
    echo "<div class='success'>✅ Config updated with working credentials!</div>";

    echo "<h2>🎉 Setup Complete!</h2>";
    echo "<div class='success'>";
    echo "<p><strong>Your system is ready!</strong></p>";
    echo "<a href='/capstone-system' class='btn'>🚀 Open Capstone System</a>";
    echo "<p style='margin-top:20px;'><strong>Login credentials:</strong><br>";
    echo "Email: <code>admin@usl.edu.ph</code><br>";
    echo "Password: <code>admin123</code></p>";
    echo "<p class='warning' style='margin-top:10px;'><strong>⚠️ Important:</strong> Change the admin password after first login!</p>";
    echo "</div>";

} catch (Exception $e) {
    echo "<div class='error'><h3>❌ Error</h3><p>" . htmlspecialchars($e->getMessage()) . "</p></div>";
}

echo "</body></html>";
