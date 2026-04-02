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
    $stmt = $pdo->prepare("SELECT id, policy_number, insurance_type, premium_amount FROM policies WHERE farmer_id = :farmer_id AND status = 'active' ORDER BY created_at DESC");
    $stmt->execute([':farmer_id' => $farmer_id]);
    $policies = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $policies = [];
}
if (isset($_POST['submit'])) {
    $policy_id = $_POST['policy_id'];
    $payment_amount = $_POST['payment_amount'];
    $payment_method = $_POST['payment_method'];
    $reference_number = trim($_POST['reference_number']);
    
    if (empty($policy_id) || empty($payment_amount) || empty($payment_method)) {
        $error = 'All required fields are required!';
    } else {
        try {
         
            if (empty($reference_number)) {
                $reference_number = 'REF-' . date('YmdHis') . '-' . rand(1000, 9999);
            }
            
            $stmt = $pdo->prepare("INSERT INTO payments (policy_id, payment_amount, payment_date, payment_method, payment_status, reference_number) VALUES (:policy_id, :payment_amount, :payment_date, :payment_method, 'paid', :reference_number)");
            $stmt->execute([
                ':policy_id' => $policy_id,
                ':payment_amount' => $payment_amount,
                ':payment_date' => date('Y-m-d'),
                ':payment_method' => $payment_method,
                ':reference_number' => $reference_number
            ]);
            
            $_SESSION['flash_success'] = 'Payment of ₱' . number_format($payment_amount, 2) . ' processed successfully! Ref: ' . $reference_number;
            header('Location: payment.php');
            exit();
        } catch (PDOException $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}


try {
    $stmt = $pdo->prepare("
        SELECT p.*, pol.policy_number 
        FROM payments p 
        JOIN policies pol ON p.policy_id = pol.id 
        WHERE pol.farmer_id = :farmer_id 
        ORDER BY p.created_at DESC
    ");
    $stmt->execute([':farmer_id' => $farmer_id]);
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $payments = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments - Farmers Insurance System</title>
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
        <a href="policy.php">Policy</a>
        <a href="payment.php" style="background: rgba(255,255,255,0.2);">Payment</a>
        <a href="claim.php">Claim</a>
        <a href="logout.php" style="color: red;">Logout</a>
    </nav>

    <div class="dashboard-container">
        <h2>Pay Insurance Premiums</h2>
        
        <?php if (isset($_SESSION['flash_success'])): ?>
            <p style="color: green; font-weight: bold;"><?php echo htmlspecialchars($_SESSION['flash_success']); ?></p>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <p style="color: red; font-weight: bold;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <div class="ins-card" style="margin-bottom: 30px;">
            <h3>Make Monthly Payment</h3>
            <form method="POST" style="display: grid; gap: 15px;">
                <div>
                    <label>Select Policy:</label>
                    <select name="policy_id" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                        <option value="">Choose your active policy</option>
                        <?php foreach ($policies as $policy): ?>
                            <option value="<?php echo $policy['id']; ?>">
                                <?php echo htmlspecialchars($policy['policy_number']); ?> - <?php echo htmlspecialchars($policy['insurance_type']); ?> (₱<?php echo number_format($policy['premium_amount'], 2); ?>/month)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (count($policies) == 0): ?>
                        <small style="color: orange;">You need an active insurance policy to make payments. <a href="policy.php">Get insurance first</a></small>
                    <?php endif; ?>
                </div>
                
                <div>
                    <label>Payment Amount (₱):</label>
                    <input type="number" step="0.01" name="payment_amount" placeholder="Enter amount" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" <?php echo (count($policies) == 0) ? 'disabled' : ''; ?>>
                </div>
                
                <div>
                    <label>Payment Method:</label>
                    <select name="payment_method" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" <?php echo (count($policies) == 0) ? 'disabled' : ''; ?>>
                        <option value="">Select payment method</option>
                        <option value="GCash">GCash</option>
                        <option value="PayMaya">PayMaya</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                        <option value="Over the Counter">Over the Counter</option>
                        <option value="Credit/Debit Card">Credit/Debit Card</option>
                    </select>
                </div>
                
                <div>
                    <label>Reference Number (Optional):</label>
                    <input type="text" name="reference_number" placeholder="Auto-generated if left blank" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" <?php echo (count($policies) == 0) ? 'disabled' : ''; ?>>
                </div>
                
                <button type="submit" name="submit" style="padding: 12px; background: #0aa64f; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;" <?php echo (count($policies) == 0) ? 'disabled' : ''; ?>>Pay Now</button>
            </form>
        </div>

        <div class="cards-grid">
            <?php if (count($payments) > 0): ?>
                <h3 style="grid-column: 1/-1;">Payment History</h3>
                <?php foreach ($payments as $payment): ?>
                    <div class="ins-card">
                        <h4>Payment Details</h4>
                        <p><strong>Policy:</strong> <?php echo htmlspecialchars($payment['policy_number']); ?></p>
                        <p><strong>Amount:</strong> <span style="color: #4CAF50; font-weight: bold;">₱<?php echo number_format($payment['payment_amount'], 2); ?></span></p>
                        <p><strong>Date:</strong> <?php echo date('M d, Y', strtotime($payment['payment_date'])); ?></p>
                        <p><strong>Method:</strong> <?php echo htmlspecialchars($payment['payment_method']); ?></p>
                        <p><strong>Reference:</strong> <span style="color: #2196F3;"><?php echo htmlspecialchars($payment['reference_number']); ?></span></p>
                        <p><strong>Status:</strong> 
                            <span style="padding: 4px 8px; background: <?php echo ($payment['payment_status'] == 'paid') ? '#4CAF50' : '#FF9800'; ?>; color: white; border-radius: 3px; font-size: 12px;">
                                <?php echo strtoupper($payment['payment_status']); ?>
                            </span>
                        </p>
                        <p><small>Processed: <?php echo date('M d, Y h:i A', strtotime($payment['created_at'])); ?></small></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No payments made yet. Make your first premium payment above!</p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
