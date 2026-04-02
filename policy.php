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


if (isset($_POST['submit'])) {
    $insurance_type = $_POST['insurance_type'];
    $coverage_amount = $_POST['coverage_amount'];
    $premium_amount = $_POST['premium_amount'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $agent_name = trim($_POST['agent_name']);
    
   
    $policy_number = 'POL-' . date('Y') . '-' . strtoupper(substr($_SESSION['user_name'], 0, 3)) . '-' . rand(1000, 9999);
    
    if (empty($insurance_type) || empty($coverage_amount) || empty($premium_amount) || empty($start_date) || empty($end_date) || empty($agent_name)) {
        $error = 'All fields are required!';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO policies (farmer_id, policy_number, insurance_type, coverage_amount, premium_amount, start_date, end_date, agent_name) VALUES (:farmer_id, :policy_number, :insurance_type, :coverage_amount, :premium_amount, :start_date, :end_date, :agent_name)");
            $stmt->execute([
                ':farmer_id' => $farmer_id,
                ':policy_number' => $policy_number,
                ':insurance_type' => $insurance_type,
                ':coverage_amount' => $coverage_amount,
                ':premium_amount' => $premium_amount,
                ':start_date' => $start_date,
                ':end_date' => $end_date,
                ':agent_name' => $agent_name
            ]);
            
            $_SESSION['flash_success'] = 'Insurance policy acquired successfully! Policy Number: ' . $policy_number;
            header('Location: policy.php');
            exit();
        } catch (PDOException $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}


try {
    $stmt = $pdo->prepare("SELECT * FROM policies WHERE farmer_id = :farmer_id ORDER BY created_at DESC");
    $stmt->execute([':farmer_id' => $farmer_id]);
    $policies = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $policies = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insurance Policies - Farmers Insurance System</title>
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
        <a href="crop.php">Crop</a>
        <a href="policy.php" style="background: rgba(255,255,255,0.2);">Policy</a>
        <a href="payment.php">Payment</a>
        <a href="claim.php">Claim</a>
        <a href="logout.php" style="color: red;">Logout</a>
    </nav>

    <div class="dashboard-container">
        <h2>Get Crop Insurance</h2>
        
        <?php if (isset($_SESSION['flash_success'])): ?>
            <p style="color: green; font-weight: bold;"><?php echo htmlspecialchars($_SESSION['flash_success']); ?></p>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <p style="color: red; font-weight: bold;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

       
        <div class="ins-card" style="margin-bottom: 30px;">
            <h3>Apply for Insurance Coverage</h3>
            <form method="POST" style="display: grid; gap: 15px;">
                <div>
                    <label>Insurance Type:</label>
                    <select name="insurance_type" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                        <option value="">Select insurance type</option>
                        <option value="Crop Insurance - Rice">Crop Insurance - Rice</option>
                        <option value="Crop Insurance - Corn">Crop Insurance - Corn</option>
                        <option value="Livestock Insurance">Livestock Insurance</option>
                        <option value="Property Insurance">Property Insurance</option>
                        <option value="Comprehensive Farm Insurance">Comprehensive Farm Insurance</option>
                    </select>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <label>Coverage Amount (₱):</label>
                        <input type="number" step="0.01" name="coverage_amount" placeholder="e.g., 100000" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                    </div>
                    
                    <div>
                        <label>Monthly Premium (₱):</label>
                        <input type="number" step="0.01" name="premium_amount" placeholder="e.g., 2500" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <label>Start Date:</label>
                        <input type="date" name="start_date" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                    </div>
                    
                    <div>
                        <label>End Date:</label>
                        <input type="date" name="end_date" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                    </div>
                </div>
                
                <div>
                    <label>Insurance Agent Name:</label>
                    <input type="text" name="agent_name" placeholder="Enter agent's full name" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                </div>
                
                <button type="submit" name="submit" style="padding: 12px; background: #0aa64f; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">Get Insurance Policy</button>
            </form>
        </div>

        <div class="cards-grid">
            <?php if (count($policies) > 0): ?>
                <?php foreach ($policies as $policy): ?>
                    <div class="ins-card">
                        <h3><?php echo htmlspecialchars($policy['insurance_type']); ?></h3>
                        <p><strong>Policy No:</strong> <span style="color: #2196F3;"><?php echo htmlspecialchars($policy['policy_number']); ?></span></p>
                        <p><strong>Agent:</strong> <?php echo htmlspecialchars($policy['agent_name']); ?></p>
                        <p><strong>Coverage:</strong> ₱<?php echo number_format($policy['coverage_amount'], 2); ?></p>
                        <p><strong>Premium:</strong> ₱<?php echo number_format($policy['premium_amount'], 2); ?>/month</p>
                        <p><strong>Period:</strong> <?php echo date('M d, Y', strtotime($policy['start_date'])); ?> - <?php echo date('M d, Y', strtotime($policy['end_date'])); ?></p>
                        <p><strong>Status:</strong> 
                            <span style="padding: 4px 8px; background: <?php echo ($policy['status'] == 'active') ? '#4CAF50' : '#FF9800'; ?>; color: white; border-radius: 3px; font-size: 12px;">
                                <?php echo strtoupper($policy['status']); ?>
                            </span>
                        </p>
                        <div style="margin-top: 15px;">
                            <a href="payment.php?policy_id=<?php echo $policy['id']; ?>" style="display: inline-block; padding: 8px 15px; background: #2196F3; color: white; text-decoration: none; border-radius: 5px;">Make Payment</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No insurance policies yet. Apply for insurance above to protect your crops!</p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
