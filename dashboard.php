<?php
session_start();
require_once 'db_config.php';

if (!isset($_SESSION['user_name']) && !isset($_GET['name'])) {
    header('Location: index.html');
    exit();
}
$name = isset($_GET['name']) ? htmlspecialchars($_GET['name'], ENT_QUOTES, 'UTF-8') : ($_SESSION['user_name'] ?? "Farmer");
$_SESSION['user_name'] = $name;


$stats = ['farms' => 0, 'crops' => 0, 'policies' => 0, 'claims' => 0];
if (isset($_SESSION['user_id'])) {
    try {

        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM farms WHERE farmer_id = :farmer_id");
        $stmt->execute([':farmer_id' => $_SESSION['user_id']]);
        $stats['farms'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count FROM crops c 
            JOIN farms f ON c.farm_id = f.id 
            WHERE f.farmer_id = :farmer_id
        ");
        $stmt->execute([':farmer_id' => $_SESSION['user_id']]);
        $stats['crops'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
       
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM policies WHERE farmer_id = :farmer_id");
        $stmt->execute([':farmer_id' => $_SESSION['user_id']]);
        $stats['policies'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
  
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count FROM claims c 
            JOIN policies p ON c.policy_id = p.id 
            WHERE p.farmer_id = :farmer_id
        ");
        $stmt->execute([':farmer_id' => $_SESSION['user_id']]);
        $stats['claims'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    } catch (PDOException $e) {
        
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'list_farmers') {
    header('Content-Type: application/json');
    try {
        $stmt = $pdo->query("SELECT id, fname, lname, contact FROM farmers ORDER BY created_at DESC LIMIT 5");
        $farmers = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'farmers' => $farmers]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'farmers' => [], 'error' => 'DB error']);
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmers Insurance System - Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header id="dashboard-header">
        <img src="img/logo.jpg" alt="Logo" id="dash-logo">
        <h1>FARMERS INSURANCE SYSTEM</h1>
        <div class="user-welcome">Welcome, <?php echo htmlspecialchars($name); ?>!</div>
    </header>

    <nav class="dashboard-nav">
        <a href="dashboard.php">Dashboard</a>
        <a href="farm.php">Farm</a>
        <a href="policy.php">Policy</a>
        <a href="claim.php">Claim</a>
        <a href="payment.php">Payment</a>
        <a href="crop.php">Crop</a>
        <a href="agent.php">Insurance Agent</a>
        <a href="logout.php" style="color: red;">Logout</a>
    </nav>

    <div class="dashboard-container">
        <h2>Your Insurance Dashboard</h2>
        
        <?php if (isset($_SESSION['flash_success'])): ?>
            <p style="color: green; font-weight: bold; background: #e8f5e9; padding: 15px; border-radius: 5px;"><?php echo htmlspecialchars($_SESSION['flash_success']); ?></p>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>
        
        <div class="cards-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom: 30px;">
            <div class="ins-card" style="text-align: center; padding: 20px;">
                <h3 style="font-size: 36px; color: #4CAF50;"><?php echo $stats['farms']; ?></h3>
                <p>Farms Registered</p>
            </div>
            <div class="ins-card" style="text-align: center; padding: 20px;">
                <h3 style="font-size: 36px; color: #2196F3;"><?php echo $stats['crops']; ?></h3>
                <p>Crops Recorded</p>
            </div>
            <div class="ins-card" style="text-align: center; padding: 20px;">
                <h3 style="font-size: 36px; color: #FF9800;"><?php echo $stats['policies']; ?></h3>
                <p>Active Policies</p>
            </div>
            <div class="ins-card" style="text-align: center; padding: 20px;">
                <h3 style="font-size: 36px; color: #f44336;"><?php echo $stats['claims']; ?></h3>
                <p>Claims Filed</p>
            </div>
        </div>
        
        <h3>Quick Access</h3>
        <div class="cards-grid">
            <a href="farm.php" class="ins-card">
                <h3>Farm</h3>
                <p>Add and manage your farm details</p>
            </a>
            <a href="crop.php" class="ins-card">
                <h3>Crop</h3>
                <p>Record your rice crops and other produce</p>
            </a>
            <a href="policy.php" class="ins-card">
                <h3>Policy</h3>
                <p>Get insurance from an agent</p>
            </a>
            <a href="payment.php" class="ins-card">
                <h3>Payment</h3>
                <p>Pay monthly premiums</p>
            </a>
            <a href="claim.php" class="ins-card">
                <h3>Claim</h3>
                <p>File a crop damage claim</p>
            </a>
            <a href="agent.php" class="ins-card">
                <h3>Insurance Agent</h3>
                <p>Contact your agent</p>
            </a>
        </div>
    </div>

</body>
</html>
