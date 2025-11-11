<?php
// Test database connection
$host = '127.0.0.1';
$dbname = 'myapp_db';
$username = 'root';
$password = 'password123';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✓ Database connection successful!\n";
    echo "Connected to database: $dbname\n";
    
    // Test query
    $stmt = $pdo->query("SELECT VERSION() as version");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "MySQL Version: " . $result['version'] . "\n";
    
} catch(PDOException $e) {
    echo "✗ Connection failed: " . $e->getMessage() . "\n";
}
?>
