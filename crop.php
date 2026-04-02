<?php
session_start();
require_once 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$farmer_id = $_SESSION['user_id'];
$message = '';
$error = '';


try {
    $stmt = $pdo->prepare("SELECT id, farm_name FROM farms WHERE farmer_id = :farmer_id ORDER BY farm_name");
    $stmt->execute([':farmer_id' => $farmer_id]);
    $farms = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $farms = [];
}


if (isset($_POST['submit'])) {
    $farm_id = $_POST['farm_id'];
    $crop_name = trim($_POST['crop_name']);
    $crop_type = $_POST['crop_type'];
    $planting_date = $_POST['planting_date'];
    $expected_harvest = $_POST['expected_harvest'];
    $area_planted = $_POST['area_planted'];
    
    if (empty($farm_id) || empty($crop_name) || empty($crop_type) || empty($planting_date) || empty($expected_harvest) || empty($area_planted)) {
        $error = 'All fields are required!';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO crops (farm_id, crop_name, crop_type, planting_date, expected_harvest, area_planted) VALUES (:farm_id, :crop_name, :crop_type, :planting_date, :expected_harvest, :area_planted)");
            $stmt->execute([
                ':farm_id' => $farm_id,
                ':crop_name' => $crop_name,
                ':crop_type' => $crop_type,
                ':planting_date' => $planting_date,
                ':expected_harvest' => $expected_harvest,
                ':area_planted' => $area_planted
            ]);
            
            $_SESSION['flash_success'] = 'Crop recorded successfully!';
            header('Location: crop.php');
            exit();
        } catch (PDOException $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}

try {
    $stmt = $pdo->prepare("
        SELECT c.*, f.farm_name 
        FROM crops c 
        JOIN farms f ON c.farm_id = f.id 
        WHERE f.farmer_id = :farmer_id 
        ORDER BY c.created_at DESC
    ");
    $stmt->execute([':farmer_id' => $farmer_id]);
    $crops = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $crops = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crop Records - Farmers Insurance System</title>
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
        <a href="farm.php">Farm</a>
        <a href="crop.php" style="background: rgba(255,255,255,0.2);">Crop</a>
        <a href="policy.php">Policy</a>
        <a href="payment.php">Payment</a>
        <a href="claim.php">Claim</a>
        <a href="logout.php" style="color: red;">Logout</a>
    </nav>

    <div class="dashboard-container">
        <h2>Record Your Crops</h2>
        
        <?php if (isset($_SESSION['flash_success'])): ?>
            <p style="color: green; font-weight: bold;"><?php echo htmlspecialchars($_SESSION['flash_success']); ?></p>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <p style="color: red; font-weight: bold;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        
        <div class="ins-card" style="margin-bottom: 30px;">
            <h3>Add New Crop Record</h3>
            <form method="POST" style="display: grid; gap: 15px;">
                <div>
                    <label>Select Farm:</label>
                    <select name="farm_id" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                        <option value="">Choose your farm</option>
                        <?php foreach ($farms as $farm): ?>
                            <option value="<?php echo $farm['id']; ?>"><?php echo htmlspecialchars($farm['farm_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div>
                    <label>Crop Name:</label>
                    <input type="text" name="crop_name" placeholder="e.g., Rice Variety NSIC Rc222" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <label>Crop Type:</label>
                        <select name="crop_type" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                            <option value="">Select type</option>
                            <option value="Rice">Rice</option>
                            <option value="Corn">Corn</option>
                            <option value="Vegetables">Vegetables</option>
                            <option value="Fruits">Fruits</option>
                            <option value="Root Crops">Root Crops</option>
                            <option value="Legumes">Legumes</option>
                        </select>
                    </div>
                    
                    <div>
                        <label>Area Planted (hectares):</label>
                        <input type="number" step="0.01" name="area_planted" placeholder="0.00" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <label>Planting Date:</label>
                        <input type="date" name="planting_date" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                    </div>
                    
                    <div>
                        <label>Expected Harvest Date:</label>
                        <input type="date" name="expected_harvest" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                    </div>
                </div>
                
                <button type="submit" name="submit" style="padding: 12px; background: #0aa64f; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">Record Crop</button>
            </form>
        </div>

        <div class="cards-grid">
            <?php if (count($crops) > 0): ?>
                <?php foreach ($crops as $crop): ?>
                    <div class="ins-card">
                        <h3><?php echo htmlspecialchars($crop['crop_name']); ?></h3>
                        <p><strong>Type:</strong> <?php echo htmlspecialchars($crop['crop_type']); ?></p>
                        <p><strong>Farm:</strong> <?php echo htmlspecialchars($crop['farm_name']); ?></p>
                        <p><strong>Planted:</strong> <?php echo date('M d, Y', strtotime($crop['planting_date'])); ?></p>
                        <p><strong>Expected Harvest:</strong> <?php echo date('M d, Y', strtotime($crop['expected_harvest'])); ?></p>
                        <p><strong>Area:</strong> <?php echo number_format($crop['area_planted'], 2); ?> hectares</p>
                        <p><strong>Status:</strong> 
                            <span style="padding: 4px 8px; background: #4CAF50; color: white; border-radius: 3px; font-size: 12px;">
                                <?php echo strtoupper($crop['status']); ?>
                            </span>
                        </p>
                        <p><small>Recorded: <?php echo date('M d, Y', strtotime($crop['created_at'])); ?></small></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No crops recorded yet. Add your first crop above!</p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
