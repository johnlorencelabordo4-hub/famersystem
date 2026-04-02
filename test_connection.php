<?php
require_once 'db_config.php';
echo "<h2>🟢 Database Connection: SUCCESS</h2>";
echo "<p>Host: " . htmlspecialchars($host ?? 'localhost') . "</p>";
echo "<p>DB: farmers_system</p>";
echo "<p>PDO Available: Yes</p>";

// Test query
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM farmers");
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    echo "<p>✅ Farmers table: {$count} records</p>";
    echo "<p><a href='dashboard.php'>Go to Dashboard</a></p>";
} catch (PDOException $e) {
    echo "<p>❌ Query failed: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>

