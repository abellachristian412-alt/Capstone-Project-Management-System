<?php
/**
 * Create Test Accounts
 * Run this once to create admin, adviser, panelist, and student accounts
 * Access at: http://localhost/capstone-system/create_test_accounts.php
 */

ini_set('display_errors', '1');
error_reporting(E_ALL);

echo "<!DOCTYPE html><html><head><title>Create Test Accounts</title><style>
body{font-family:Arial,sans-serif;max-width:900px;margin:50px auto;padding:20px;}
.success{background:#d4edda;border:1px solid #c3e6cb;padding:15px;border-radius:5px;color:#155724;margin:10px 0;}
.error{background:#f8d7da;border:1px solid #f5c6cb;padding:15px;border-radius:5px;color:#721c24;margin:10px 0;}
.info{background:#d1ecf1;border:1px solid #bee5eb;padding:15px;border-radius:5px;color:#0c5460;margin:10px 0;}
table{width:100%;border-collapse:collapse;margin:20px 0;background:white;}
th,td{padding:12px;text-align:left;border:1px solid #ddd;}
th{background:#007bff;color:white;}
code{background:#f5f5f5;padding:2px 6px;border-radius:3px;font-family:monospace;}
.btn{display:inline-block;padding:10px 20px;background:#007bff;color:white;text-decoration:none;border-radius:5px;margin:10px 5px 0 0;}
.btn:hover{background:#0056b3;}
</style></head><body>";

echo "<h1>👥 Create Test Accounts</h1>";

try {
    // Connect to database
    require_once __DIR__ . '/config/config.php';
    $config = require __DIR__ . '/config/config.php';
    $db = $config['db'];
    
    $pdo = new PDO(
        "mysql:host={$db['host']};port={$db['port']};dbname={$db['name']};charset=utf8mb4",
        $db['user'],
        $db['pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
    
    echo "<div class='success'>✅ Connected to database successfully!</div>";
    
    // Accounts to create
    $accounts = [
        [
            'role' => 'admin',
            'id_number' => null,
            'first_name' => 'System',
            'last_name' => 'Administrator',
            'email' => 'admin@usl.edu.ph',
            'password' => 'admin123',
            'program' => null,
            'contact_number' => '09123456789',
        ],
        [
            'role' => 'adviser',
            'id_number' => 'ADV-001',
            'first_name' => 'Maria',
            'last_name' => 'Santos',
            'email' => 'adviser@usl.edu.ph',
            'password' => 'adviser123',
            'program' => null,
            'contact_number' => '09123456780',
        ],
        [
            'role' => 'adviser',
            'id_number' => 'ADV-002',
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
            'email' => 'juan.delacruz@usl.edu.ph',
            'password' => 'adviser123',
            'program' => null,
            'contact_number' => '09123456781',
        ],
        [
            'role' => 'panelist',
            'id_number' => 'PAN-001',
            'first_name' => 'Roberto',
            'last_name' => 'Garcia',
            'email' => 'panelist@usl.edu.ph',
            'password' => 'panelist123',
            'program' => null,
            'contact_number' => '09123456782',
        ],
        [
            'role' => 'panelist',
            'id_number' => 'PAN-002',
            'first_name' => 'Ana',
            'last_name' => 'Reyes',
            'email' => 'ana.reyes@usl.edu.ph',
            'password' => 'panelist123',
            'program' => null,
            'contact_number' => '09123456783',
        ],
        [
            'role' => 'student',
            'id_number' => '2023-00001',
            'first_name' => 'Pedro',
            'last_name' => 'Mendoza',
            'email' => 'student@usl.edu.ph',
            'password' => 'student123',
            'program' => 'BSIT',
            'contact_number' => '09123456784',
        ],
        [
            'role' => 'student',
            'id_number' => '2023-00002',
            'first_name' => 'Rosa',
            'last_name' => 'Cruz',
            'email' => 'rosa.cruz@usl.edu.ph',
            'password' => 'student123',
            'program' => 'BSCS',
            'contact_number' => '09123456785',
        ],
    ];
    
    echo "<div class='info'>👤 Creating " . count($accounts) . " test accounts...</div>";
    
    $created = 0;
    $skipped = 0;
    
    foreach ($accounts as $account) {
        // Check if email already exists
        $check = $pdo->prepare("SELECT id FROM users WHERE email = :email");
        $check->execute(['email' => $account['email']]);
        
        if ($check->fetch()) {
            $skipped++;
            continue;
        }
        
        // Insert user
        $stmt = $pdo->prepare("
            INSERT INTO users (
                role, id_number, first_name, last_name, email, 
                password_hash, program, contact_number, status
            ) VALUES (
                :role, :id_number, :first_name, :last_name, :email,
                :password_hash, :program, :contact_number, 'active'
            )
        ");
        
        $stmt->execute([
            'role' => $account['role'],
            'id_number' => $account['id_number'],
            'first_name' => $account['first_name'],
            'last_name' => $account['last_name'],
            'email' => $account['email'],
            'password_hash' => password_hash($account['password'], PASSWORD_DEFAULT),
            'program' => $account['program'],
            'contact_number' => $account['contact_number'],
        ]);
        
        $created++;
    }
    
    echo "<div class='success'>✅ Created {$created} new accounts! ({$skipped} already existed)</div>";
    
    // Display all accounts
    echo "<h2>📋 Test Account Credentials</h2>";
    echo "<p>Use these credentials to login and test different user roles:</p>";
    
    echo "<table>";
    echo "<thead><tr><th>Role</th><th>Name</th><th>Email</th><th>Password</th><th>ID Number</th></tr></thead>";
    echo "<tbody>";
    
    foreach ($accounts as $account) {
        echo "<tr>";
        echo "<td><strong>" . ucfirst($account['role']) . "</strong></td>";
        echo "<td>{$account['first_name']} {$account['last_name']}</td>";
        echo "<td><code>{$account['email']}</code></td>";
        echo "<td><code>{$account['password']}</code></td>";
        echo "<td>" . ($account['id_number'] ?? '—') . "</td>";
        echo "</tr>";
    }
    
    echo "</tbody></table>";
    
    echo "<h2>🎯 Quick Start Guide</h2>";
    echo "<div class='info'>";
    echo "<p><strong>1. Login as Admin:</strong></p>";
    echo "<ul>";
    echo "<li>Go to: <a href='/capstone-system' class='btn'>Login Page</a></li>";
    echo "<li>Email: <code>admin@usl.edu.ph</code> / Password: <code>admin123</code></li>";
    echo "<li>Admin can: Manage users, assign advisers, schedule defenses, create rubrics</li>";
    echo "</ul>";
    
    echo "<p><strong>2. Test as Adviser:</strong></p>";
    echo "<ul>";
    echo "<li>Email: <code>adviser@usl.edu.ph</code> / Password: <code>adviser123</code></li>";
    echo "<li>Adviser can: Review proposals, approve/reject, mark ready for defense</li>";
    echo "<li><em>Note: Admin must assign students to this adviser first</em></li>";
    echo "</ul>";
    
    echo "<p><strong>3. Test as Panelist:</strong></p>";
    echo "<ul>";
    echo "<li>Email: <code>panelist@usl.edu.ph</code> / Password: <code>panelist123</code></li>";
    echo "<li>Panelist can: Evaluate defenses using rubrics, view past evaluations</li>";
    echo "<li><em>Note: Admin must assign them to a defense panel first</em></li>";
    echo "</ul>";
    
    echo "<p><strong>4. Test as Student:</strong></p>";
    echo "<ul>";
    echo "<li>Email: <code>student@usl.edu.ph</code> / Password: <code>student123</code></li>";
    echo "<li>Student can: Submit proposals, upload documents, view feedback</li>";
    echo "<li><em>Note: Admin must assign an adviser first</em></li>";
    echo "</ul>";
    echo "</div>";
    
    echo "<h2>⚙️ Setup Workflow</h2>";
    echo "<div class='info'>";
    echo "<ol>";
    echo "<li><strong>Admin assigns adviser to student:</strong> Admin → Assignments → Select student + adviser</li>";
    echo "<li><strong>Student submits proposal:</strong> Student → My Submissions → Submit new proposal</li>";
    echo "<li><strong>Adviser reviews:</strong> Adviser → Proposals → Open proposal → Approve/Reject</li>";
    echo "<li><strong>Admin schedules defense:</strong> Admin → Defenses → New Defense → Assign panelists</li>";
    echo "<li><strong>Panelist evaluates:</strong> Panelist → Dashboard → Evaluate</li>";
    echo "</ol>";
    echo "</div>";
    
    echo "<div class='success'>";
    echo "<h3>✅ All Set!</h3>";
    echo "<p>You can now test all features of the system with these accounts.</p>";
    echo "<a href='/capstone-system' class='btn'>🚀 Go to Login Page</a>";
    echo "</div>";
    
    echo "<hr style='margin-top:40px;'>";
    echo "<p style='color:#666;font-size:14px;'><strong>Security Note:</strong> These are test accounts with simple passwords. ";
    echo "In production, use strong passwords and change them immediately after first login.</p>";
    
} catch (PDOException $e) {
    echo "<div class='error'>";
    echo "<h3>❌ Database Error</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>Make sure:</strong></p>";
    echo "<ul>";
    echo "<li>You ran the database setup script first</li>";
    echo "<li>MySQL is running in XAMPP</li>";
    echo "<li>Database 'capstone_system' exists</li>";
    echo "</ul>";
    echo "</div>";
} catch (Exception $e) {
    echo "<div class='error'>";
    echo "<h3>❌ Error</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}

echo "</body></html>";
