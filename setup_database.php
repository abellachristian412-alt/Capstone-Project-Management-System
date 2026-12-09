<?php
/**
 * Database Setup Script
 * Run this once to create the database and tables
 * Access at: http://localhost/capstone-system/setup_database.php
 */

// Temporarily allow errors to show
ini_set('display_errors', '1');
error_reporting(E_ALL);

echo "<!DOCTYPE html><html><head><title>Database Setup</title><style>
body{font-family:Arial,sans-serif;max-width:800px;margin:50px auto;padding:20px;}
.success{background:#d4edda;border:1px solid #c3e6cb;padding:15px;border-radius:5px;color:#155724;margin:10px 0;}
.error{background:#f8d7da;border:1px solid #f5c6cb;padding:15px;border-radius:5px;color:#721c24;margin:10px 0;}
.info{background:#d1ecf1;border:1px solid #bee5eb;padding:15px;border-radius:5px;color:#0c5460;margin:10px 0;}
pre{background:#f5f5f5;padding:10px;border-radius:3px;overflow:auto;}
.btn{display:inline-block;padding:10px 20px;background:#007bff;color:white;text-decoration:none;border-radius:5px;margin:10px 5px 0 0;}
.btn:hover{background:#0056b3;}
</style></head><body>";

echo "<h1>🚀 Capstone System - Database Setup</h1>";

// Database connection settings (no password for default XAMPP)
$host = '127.0.0.1';
$port = 3306;
$dbname = 'capstone_system';
$user = 'root';
$pass = '';

try {
    // Step 1: Connect to MySQL (without database)
    echo "<div class='info'>📡 <strong>Step 1:</strong> Connecting to MySQL server...</div>";
    $pdo = new PDO("mysql:host={$host};port={$port}", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<div class='success'>✅ Connected to MySQL successfully!</div>";

    // Step 2: Create database
    echo "<div class='info'>📦 <strong>Step 2:</strong> Creating database '{$dbname}'...</div>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS {$dbname} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<div class='success'>✅ Database created/verified!</div>";

    // Step 3: Connect to the new database
    echo "<div class='info'>🔌 <strong>Step 3:</strong> Connecting to database...</div>";
    $pdo = new PDO("mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<div class='success'>✅ Connected to database '{$dbname}'!</div>";

    // Step 4: Check if tables exist
    echo "<div class='info'>🔍 <strong>Step 4:</strong> Checking for existing tables...</div>";
    $result = $pdo->query("SHOW TABLES");
    $tables = $result->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($tables) > 0) {
        echo "<div class='success'>✅ Found " . count($tables) . " existing tables: " . implode(', ', $tables) . "</div>";
        echo "<div class='info'>⚠️ Database already set up. If you want to reset it, drop the database in phpMyAdmin first.</div>";
    } else {
        echo "<div class='info'>📋 No tables found. Reading schema file...</div>";
        
        // Step 5: Load and execute schema
        $schemaFile = __DIR__ . '/sql/schema.sql';
        if (!file_exists($schemaFile)) {
            throw new Exception("Schema file not found at: {$schemaFile}");
        }
        
        $schema = file_get_contents($schemaFile);
        
        // Remove comments and split by semicolons
        $schema = preg_replace('/--.*$/m', '', $schema);
        $schema = preg_replace('#/\*.*?\*/#s', '', $schema);
        $statements = array_filter(array_map('trim', explode(';', $schema)));
        
        echo "<div class='info'>⚙️ <strong>Step 5:</strong> Creating tables... (found " . count($statements) . " SQL statements)</div>";
        
        $executed = 0;
        foreach ($statements as $stmt) {
            if (!empty($stmt)) {
                try {
                    $pdo->exec($stmt);
                    $executed++;
                } catch (PDOException $e) {
                    if (strpos($e->getMessage(), 'already exists') === false) {
                        throw $e;
                    }
                }
            }
        }
        
        echo "<div class='success'>✅ Executed {$executed} SQL statements successfully!</div>";
        
        // Step 6: Verify tables were created
        $result = $pdo->query("SHOW TABLES");
        $tables = $result->fetchAll(PDO::FETCH_COLUMN);
        echo "<div class='success'>✅ Created " . count($tables) . " tables!</div>";
    }

    // Step 7: Check for admin user
    echo "<div class='info'>👤 <strong>Step 6:</strong> Checking for admin user...</div>";
    $adminCheck = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
    
    if ($adminCheck > 0) {
        echo "<div class='success'>✅ Found {$adminCheck} admin account(s)!</div>";
    } else {
        echo "<div class='info'>👤 Creating default admin account...</div>";
        
        $pdo->exec("
            INSERT INTO users (role, first_name, last_name, email, password_hash, status) 
            VALUES (
                'admin', 
                'System', 
                'Administrator', 
                'admin@usl.edu.ph', 
                '" . password_hash('admin123', PASSWORD_DEFAULT) . "', 
                'active'
            )
        ");
        
        echo "<div class='success'>✅ Admin account created!
        <br><strong>Email:</strong> admin@usl.edu.ph
        <br><strong>Password:</strong> admin123
        <br>⚠️ <strong>IMPORTANT:</strong> Change this password after first login!</div>";
    }

    echo "<h2>🎉 Setup Complete!</h2>";
    echo "<div class='success'>
        <p>Your database is ready. You can now:</p>
        <ul>
            <li>Access the system at: <a href='/capstone-system' class='btn'>Open Capstone System</a></li>
            <li>Login with: <strong>admin@usl.edu.ph</strong> / <strong>admin123</strong></li>
            <li>Delete this setup file for security: <code>setup_database.php</code></li>
        </ul>
    </div>";

} catch (PDOException $e) {
    echo "<div class='error'>";
    echo "<h3>❌ Database Error</h3>";
    echo "<p><strong>Message:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>Suggestion:</strong> Check your MySQL settings in XAMPP Control Panel.</p>";
    echo "</div>";
} catch (Exception $e) {
    echo "<div class='error'>";
    echo "<h3>❌ Error</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}

echo "<div style='margin-top:30px;padding-top:20px;border-top:1px solid #ddd;color:#666;font-size:14px;'>
<p><strong>Troubleshooting:</strong></p>
<ul>
<li>If MySQL won't connect: Make sure XAMPP MySQL is running (green in Control Panel)</li>
<li>If you see 'access denied': Your MySQL might have a root password set</li>
<li>If tables already exist: The database is already set up - you can just login</li>
</ul>
</div>";

echo "</body></html>";
