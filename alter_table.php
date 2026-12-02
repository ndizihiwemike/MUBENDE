<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=mubende_school_db', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if category column exists
    $stmt = $pdo->query('DESCRIBE tbl_grade_system');
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (!in_array('category', $columns)) {
        echo 'Category column does not exist. Adding it...' . PHP_EOL;
        $pdo->exec('ALTER TABLE tbl_grade_system ADD COLUMN category VARCHAR(20) DEFAULT NULL');
        echo 'Category column added successfully.' . PHP_EOL;
    } else {
        echo 'Category column already exists.' . PHP_EOL;
    }
    
    // Show current structure
    echo 'Current table structure:' . PHP_EOL;
    $stmt = $pdo->query('DESCRIBE tbl_grade_system');
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo $row['Field'] . ' - ' . $row['Type'] . ' - ' . ($row['Null'] == 'YES' ? 'NULL' : 'NOT NULL') . ' - ' . ($row['Default'] ?? 'NO DEFAULT') . PHP_EOL;
    }
    
} catch(PDOException $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}
?>