<?php
declare(strict_types=1);

/**
 * Teacher Account Creation Utility
 * 
 * Creates the first teacher account for the USLT Capstone System.
 * Run once via browser: http://localhost/capstone-system/create_teacher_account.php
 * 
 * SECURITY: Delete this file after creating your teacher account!
 */

require_once __DIR__ . '/includes/db.php';

header('Content-Type: text/html; charset=utf-8');

// Configuration - Modify these values before running
$teacherData = [
    'first_name' => 'Research',
    'last_name' => 'Coordinator',
    'email' => 'teacher@usl.edu.ph',
    'password' => 'teacher123',  // CHANGE THIS!
    'id_number' => 'TCH-2024-001',
    'contact_number' => '+63 917 123 4567',
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Teacher Account</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; margin-bottom: 20px; }
        .success { color: #27ae60; background: #d5f4e6; padding: 15px; border-radius: 4px; margin: 10px 0; border-left: 4px solid #27ae60; }
        .error { color: #c0392b; background: #fadbd8; padding: 15px; border-radius: 4px; margin: 10px 0; border-left: 4px solid #c0392b; }
        .warning { color: #e67e22; background: #fef5e7; padding: 15px; border-radius: 4px; margin: 10px 0; border-left: 4px solid #e67e22; }
        .info { color: #2980b9; background: #d6eaf8; padding: 15px; border-radius: 4px; margin: 10px 0; border-left: 4px solid #2980b9; }
        .credentials { background: #2c3e50; color: white; padding: 20px; border-radius: 4px; margin: 20px 0; font-family: monospace; }
        .credentials strong { color: #3498db; }
        code { background: #f8f9fa; padding: 2px 6px; border-radius: 3px; font-size: 0.9em; color: #e74c3c; }
        .btn { display: inline-block; padding: 10px 20px; background: #3498db; color: white; text-decoration: none; border-radius: 4px; margin-top: 20px; }
        .btn:hover { background: #2980b9; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ecf0f1; }
        th { background: #34495e; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1>👨‍🏫 Create Teacher Account</h1>
        
<?php

$mysqli = get_db_connection();
$messages = [];
$errors = [];
$created = false;

try {
    // Check if teacher role exists
    $roleCheck = $mysqli->query("SHOW COLUMNS FROM users LIKE 'role'");
    if ($roleCheck && $roleCheck->num_rows > 0) {
        $roleInfo = $roleCheck->fetch_assoc();
        if (strpos($roleInfo['Type'], 'teacher') === false) {
            throw new Exception("The 'teacher' role has not been added to the database yet. Please run sql/add_teacher_role.php first.");
        }
    }
    
    // Check if email already exists
    $stmt = $mysqli->prepare("SELECT id, role, CONCAT(first_name, ' ', last_name) as full_name FROM users WHERE email = ?");
    $stmt->bind_param('s', $teacherData['email']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $existing = $result->fetch_assoc();
        throw new Exception("An account with email '{$teacherData['email']}' already exists (User ID: {$existing['id']}, Role: {$existing['role']}, Name: {$existing['full_name']})");
    }
    $stmt->close();
    
    // Hash the password
    $passwordHash = password_hash($teacherData['password'], PASSWORD_DEFAULT);
    
    // Insert teacher account
    $stmt = $mysqli->prepare(
        "INSERT INTO users (role, first_name, last_name, email, password_hash, id_number, contact_number, status) 
         VALUES ('teacher', ?, ?, ?, ?, ?, ?, 'active')"
    );
    
    $stmt->bind_param(
        'ssssss',
        $teacherData['first_name'],
        $teacherData['last_name'],
        $teacherData['email'],
        $passwordHash,
        $teacherData['id_number'],
        $teacherData['contact_number']
    );
    
    if ($stmt->execute()) {
        $teacherId = $mysqli->insert_id;
        $created = true;
        
        $messages[] = "✓ Teacher account created successfully!";
        $messages[] = "✓ User ID: " . $teacherId;
        $messages[] = "✓ Role: teacher";
        $messages[] = "✓ Status: active";
        
        // Log the creation in system_logs if table exists
        $logCheck = $mysqli->query("SHOW TABLES LIKE 'system_logs'");
        if ($logCheck && $logCheck->num_rows > 0) {
            $logStmt = $mysqli->prepare(
                "INSERT INTO system_logs (user_id, action, details, ip_address) 
                 VALUES (?, 'teacher_account_created', ?, ?)"
            );
            $details = "Created teacher account: {$teacherData['first_name']} {$teacherData['last_name']} ({$teacherData['email']})";
            $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
            $logStmt->bind_param('iss', $teacherId, $details, $ipAddress);
            $logStmt->execute();
            $logStmt->close();
        }
        
    } else {
        throw new Exception("Failed to create teacher account: " . $stmt->error);
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    $errors[] = "❌ Error: " . $e->getMessage();
}

$mysqli->close();

// Display results
if (!empty($errors)) {
    echo '<div class="error">';
    foreach ($errors as $error) {
        echo htmlspecialchars($error) . "<br>";
    }
    echo '</div>';
    
    echo '<div class="info">';
    echo '<strong>Troubleshooting:</strong><br>';
    echo '• Make sure you ran <code>sql/add_teacher_role.php</code> first<br>';
    echo '• Check if the email address is already in use<br>';
    echo '• Verify your database connection settings';
    echo '</div>';
}

if ($created) {
    echo '<div class="success">';
    foreach ($messages as $message) {
        echo htmlspecialchars($message) . "<br>";
    }
    echo '</div>';
    
    echo '<div class="credentials">';
    echo '<strong>📋 Login Credentials</strong><br><br>';
    echo '<table>';
    echo '<tr><th>Field</th><th>Value</th></tr>';
    echo '<tr><td>Email</td><td>' . htmlspecialchars($teacherData['email']) . '</td></tr>';
    echo '<tr><td>Password</td><td>' . htmlspecialchars($teacherData['password']) . '</td></tr>';
    echo '<tr><td>Role</td><td>teacher</td></tr>';
    echo '<tr><td>Name</td><td>' . htmlspecialchars($teacherData['first_name'] . ' ' . $teacherData['last_name']) . '</td></tr>';
    echo '</table>';
    echo '</div>';
    
    echo '<div class="warning">';
    echo '<strong>⚠️ IMPORTANT SECURITY STEPS:</strong><br>';
    echo '1. Save these credentials in a secure location<br>';
    echo '2. <strong>DELETE THIS FILE IMMEDIATELY</strong> (<code>create_teacher_account.php</code>)<br>';
    echo '3. Change the password after first login<br>';
    echo '4. The password is stored securely (hashed) in the database';
    echo '</div>';
    
    echo '<div class="info">';
    echo '<strong>Next Steps:</strong><br>';
    echo '1. Log in at: <a href="auth/login.php">auth/login.php</a><br>';
    echo '2. You will be redirected to: <code>teacher/dashboard.php</code><br>';
    echo '3. Access features: Assignments, Deadlines, Defense Approvals, Projects';
    echo '</div>';
    
    echo '<a href="auth/login.php" class="btn">Go to Login →</a>';
}
?>

    </div>
</body>
</html>
