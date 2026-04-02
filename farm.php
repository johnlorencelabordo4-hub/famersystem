<?php
session_start();
require_once 'db_config.php';


if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$farmer_id = (int)$_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("SELECT id FROM farmers WHERE id = :farmer_id");
    $stmt->execute([':farmer_id' => $farmer_id]);
    if (!$stmt->fetch()) {
        session_unset();
        session_destroy();
        header('Location: login.php?error=invalid_session');
        exit();
    }
} catch (PDOException $e) {
    session_unset();
    session_destroy();
    header('Location: login.php?error=session_expired');
    exit();
}
$message = '';
$error = '';


if (isset($_POST['submit'])) {
    $farm_name = trim($_POST['farm_name']);
    $location = trim($_POST['location']);
    $total_area = $_POST['total_area'];
    $farm_type = $_POST['farm_type'];
    
    if (empty($farm_name) || empty($location) || empty($total_area) || empty($farm_type)) {
        $error = 'All fields are required!';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO farms (farmer_id, farm_name, location, total_area, farm_type) VALUES (:farmer_id, :farm_name, :location, :total_area, :farm_type)");
            $stmt->execute([
                ':farmer_id' => $farmer_id,
                ':farm_name' => $farm_name,
                ':location' => $location,
                ':total_area' => $total_area,
                ':farm_type' => $farm_type
            ]);
            
            $_SESSION['flash_success'] = 'Farm added successfully!';
            header('Location: farm.php');
            exit();
        } catch (PDOException $e) {
            $error = 'Failed to add farm. Please try again or contact support.';
        }
    }
}


try {
    $stmt = $pdo->prepare("SELECT * FROM farms WHERE farmer_id = :farmer_id ORDER BY created_at DESC");
    $stmt->execute([':farmer_id' => $farmer_id]);
    $farms = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $farms = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Farms - Farmers Insurance System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header id="dashboard-header">
        <img src="img/logo.jpg" alt="Logo" id="dash-logo">
        <h1>FARMERS INSURANCE SYSTEM</h1>
        <div class="user-welcome">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</div>
    </header>

    <nav class="dashboard-nav">
        <a href="dashboard.php">Dashboard</a>
        <a href="farm.php" style="background: rgba(255,255,255,0.2);">Farm</a>
        <a href="crop.php">Crop</a>
        <a href="policy.php">Policy</a>
        <a href="payment.php">Payment</a>
        <a href="claim.php">Claim</a>
        <a href="logout.php" style="color: red;">Logout</a>
    </nav>

    <div class="dashboard-container">
        <h2>Manage Your Farms</h2>
        
        <?php if (isset($_SESSION['flash_success'])): ?>
            <p style="color: green; font-weight: bold;"><?php echo htmlspecialchars($_SESSION['flash_success']); ?></p>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <p style="color: red; font-weight: bold;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        
        <div class="ins-card" style="margin-bottom: 30px;">
            <h3>Add New Farm</h3>
            <form method="POST" style="display: grid; gap: 15px;">
                <div>
                    <label>Farm Name:</label>
                    <input type="text" name="farm_name" placeholder="Enter farm name" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                </div>
                
                <div>
                    <label>Location:</label>
                    <textarea name="location" placeholder="Enter farm location" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; min-height: 60px;"></textarea>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <label>Total Area (hectares):</label>
                        <input type="number" step="0.01" name="total_area" placeholder="0.00" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                    </div>
                    
                    <div>
                        <label>Farm Type:</label>
                        <select name="farm_type" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                            <option value="">Select type</option>
                            <option value="Rice Farming">Rice Farming</option>
                            <option value="Corn Farming">Corn Farming</option>
                            <option value="Vegetable Farm">Vegetable Farm</option>
                            <option value="Fruit Orchard">Fruit Orchard</option>
                            <option value="Livestock">Livestock</option>
                            <option value="Poultry">Poultry</option>
                            <option value="Mixed Farming">Mixed Farming</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" name="submit" style="padding: 12px; background: #0aa64f; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">Add Farm</button>
            </form>
        </div>


        <div class="cards-grid">
            <?php if (count($farms) > 0): ?>
                <?php foreach ($farms as $farm): ?>
                    <div class="ins-card">
                        <h3><?php echo htmlspecialchars($farm['farm_name']); ?></h3>
                        <p><strong>Location:</strong> <?php echo htmlspecialchars($farm['location']); ?></p>
                        <p><strong>Area:</strong> <?php echo number_format($farm['total_area'], 2); ?> hectares</p>
                        <p><strong>Type:</strong> <?php echo htmlspecialchars($farm['farm_type']); ?></p>
                        <p><small>Added: <?php echo date('M d, Y', strtotime($farm['created_at'])); ?></small></p>
                        <div style="margin-top: 15px;">
                            <a href="crop.php?farm_id=<?php echo $farm['id']; ?>" style="display: inline-block; padding: 8px 15px; background: #2196F3; color: white; text-decoration: none; border-radius: 5px;">Add Crops</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No farms registered yet. Add your first farm above!</p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
