<?php
/**
 * Create Default Rubrics
 * Creates standard proposal and final defense rubrics
 */

ini_set('display_errors', '1');
error_reporting(E_ALL);

echo "<!DOCTYPE html><html><head><title>Create Default Rubrics</title><style>
body{font-family:Arial,sans-serif;max-width:900px;margin:50px auto;padding:20px;}
.success{background:#d4edda;border:1px solid #c3e6cb;padding:15px;border-radius:5px;color:#155724;margin:10px 0;}
.error{background:#f8d7da;border:1px solid #f5c6cb;padding:15px;border-radius:5px;color:#721c24;margin:10px 0;}
.info{background:#d1ecf1;border:1px solid #bee5eb;padding:15px;border-radius:5px;color:#0c5460;margin:10px 0;}
table{width:100%;border-collapse:collapse;margin:20px 0;background:white;}
th,td{padding:12px;text-align:left;border:1px solid #ddd;}
th{background:#007bff;color:white;}
.btn{display:inline-block;padding:10px 20px;background:#007bff;color:white;text-decoration:none;border-radius:5px;margin:10px 5px 0 0;}
</style></head><body>";

echo "<h1>📋 Create Default Rubrics</h1>";

try {
    require_once __DIR__ . '/config/config.php';
    $config = require __DIR__ . '/config/config.php';
    $db = $config['db'];
    
    $pdo = new PDO(
        "mysql:host={$db['host']};port={$db['port']};dbname={$db['name']};charset=utf8mb4",
        $db['user'],
        $db['pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    echo "<div class='success'>✅ Connected to database</div>";
    
    // Default rubrics configuration
    $rubrics = [
        [
            'name' => 'Proposal Defense Evaluation Rubric',
            'defense_type' => 'proposal',
            'description' => 'Standard evaluation criteria for capstone proposal defense',
            'criteria' => [
                ['name' => 'Research Problem Clarity', 'description' => 'Clear statement of problem, objectives, and significance', 'max_score' => 20, 'weight' => 20],
                ['name' => 'Literature Review', 'description' => 'Adequate review of related literature and theoretical framework', 'max_score' => 15, 'weight' => 15],
                ['name' => 'Research Methodology', 'description' => 'Appropriate research design, methods, and procedures', 'max_score' => 25, 'weight' => 25],
                ['name' => 'Presentation Quality', 'description' => 'Organization, clarity, and delivery of presentation', 'max_score' => 20, 'weight' => 20],
                ['name' => 'Q&A / Defense', 'description' => 'Ability to answer questions and defend research proposal', 'max_score' => 20, 'weight' => 20],
            ],
        ],
        [
            'name' => 'Final Defense Evaluation Rubric',
            'defense_type' => 'final',
            'description' => 'Standard evaluation criteria for final capstone defense',
            'criteria' => [
                ['name' => 'Research Content', 'description' => 'Quality and depth of research conducted', 'max_score' => 25, 'weight' => 25],
                ['name' => 'Results and Analysis', 'description' => 'Proper presentation and analysis of findings', 'max_score' => 20, 'weight' => 20],
                ['name' => 'Conclusions and Recommendations', 'description' => 'Sound conclusions based on findings', 'max_score' => 15, 'weight' => 15],
                ['name' => 'Written Paper Quality', 'description' => 'Organization, grammar, citations, and format', 'max_score' => 15, 'weight' => 15],
                ['name' => 'Presentation Skills', 'description' => 'Delivery, visual aids, and time management', 'max_score' => 15, 'weight' => 15],
                ['name' => 'Q&A / Defense', 'description' => 'Mastery of subject and ability to defend work', 'max_score' => 10, 'weight' => 10],
            ],
        ],
    ];
    
    $created = 0;
    $skipped = 0;
    
    foreach ($rubrics as $rubricData) {
        // Check if rubric exists
        $check = $pdo->prepare("SELECT id FROM rubrics WHERE name = :name AND defense_type = :type");
        $check->execute(['name' => $rubricData['name'], 'type' => $rubricData['defense_type']]);
        
        if ($check->fetch()) {
            echo "<div class='info'>⏭️ Skipped: {$rubricData['name']} (already exists)</div>";
            $skipped++;
            continue;
        }
        
        // Create rubric
        $pdo->beginTransaction();
        try {
            $insertRubric = $pdo->prepare("
                INSERT INTO rubrics (name, defense_type, description, is_active, created_by) 
                VALUES (:name, :type, :desc, 1, NULL)
            ");
            $insertRubric->execute([
                'name' => $rubricData['name'],
                'type' => $rubricData['defense_type'],
                'desc' => $rubricData['description'],
            ]);
            
            $rubricId = $pdo->lastInsertId();
            
            // Add criteria
            $insertCriteria = $pdo->prepare("
                INSERT INTO rubric_criteria (rubric_id, criterion_name, description, max_score, weight_percent, display_order)
                VALUES (:rubric_id, :name, :desc, :max_score, :weight, :order)
            ");
            
            $order = 0;
            foreach ($rubricData['criteria'] as $criterion) {
                $insertCriteria->execute([
                    'rubric_id' => $rubricId,
                    'name' => $criterion['name'],
                    'desc' => $criterion['description'],
                    'max_score' => $criterion['max_score'],
                    'weight' => $criterion['weight'],
                    'order' => ++$order,
                ]);
            }
            
            $pdo->commit();
            echo "<div class='success'>✅ Created: {$rubricData['name']} with " . count($rubricData['criteria']) . " criteria</div>";
            $created++;
            
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
    
    echo "<h2>📊 Summary</h2>";
    echo "<div class='success'>";
    echo "<p><strong>✅ Rubrics created:</strong> {$created}</p>";
    echo "<p><strong>⏭️ Already existed:</strong> {$skipped}</p>";
    echo "</div>";
    
    // Display all rubrics
    $allRubrics = $pdo->query("
        SELECT r.*, COUNT(rc.id) as criteria_count 
        FROM rubrics r 
        LEFT JOIN rubric_criteria rc ON rc.rubric_id = r.id 
        GROUP BY r.id 
        ORDER BY r.defense_type, r.name
    ")->fetchAll();
    
    echo "<h2>📋 All Rubrics in System</h2>";
    echo "<table>";
    echo "<thead><tr><th>Name</th><th>Defense Type</th><th>Criteria</th><th>Active</th></tr></thead>";
    echo "<tbody>";
    foreach ($allRubrics as $r) {
        $activeText = $r['is_active'] ? '<span style="color:green">✓ Active</span>' : '<span style="color:red">✗ Inactive</span>';
        echo "<tr>";
        echo "<td>" . htmlspecialchars($r['name']) . "</td>";
        echo "<td><strong>" . ucfirst($r['defense_type']) . "</strong></td>";
        echo "<td>" . $r['criteria_count'] . " criteria</td>";
        echo "<td>{$activeText}</td>";
        echo "</tr>";
    }
    echo "</tbody></table>";
    
    echo "<div class='success'>";
    echo "<h3>🎉 All Done!</h3>";
    echo "<p>You can now schedule defenses. The system has rubrics for both proposal and final defenses.</p>";
    echo "<a href='/capstone-system/admin/rubrics.php' class='btn'>View All Rubrics</a>";
    echo "<a href='/capstone-system/admin/defense_new.php' class='btn'>Schedule Defense</a>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='error'><h3>❌ Error</h3><p>" . htmlspecialchars($e->getMessage()) . "</p></div>";
}

echo "</body></html>";
