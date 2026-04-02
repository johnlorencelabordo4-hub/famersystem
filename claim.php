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
    $stmt = $pdo->prepare("SELECT id, policy_number, insurance_type FROM policies WHERE farmer_id = :farmer_id AND status = 'active' ORDER BY created_at DESC");
    $stmt->execute([':farmer_id' => $farmer_id]);
    $policies = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $policies = [];
}

try {
    $stmt = $pdo->prepare("SELECT id, crop_name, farm_id FROM crops WHERE farm_id IN (SELECT id FROM farms WHERE farmer_id = :farmer_id) ORDER BY crop_name");
    $stmt->execute([':farmer_id' => $farmer_id]);
    $crops = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $crops = [];
}


if (isset($_POST['submit'])) {
    $policy_id = $_POST['policy_id'];
    $crop_id = !empty($_POST['crop_id']) ? $_POST['crop_id'] : null;
    $damage_type = trim($_POST['damage_type']);
    $damage_description = trim($_POST['damage_description']);
    $estimated_loss = $_POST['estimated_loss'];
    
    if (empty($policy_id) || empty($damage_type) || empty($damage_description) || empty($estimated_loss)) {
        $error = 'All required fields are required!';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO claims (policy_id, crop_id, claim_date, damage_type, damage_description, estimated_loss) VALUES (:policy_id, :crop_id, :claim_date, :damage_type, :damage_description, :estimated_loss)");
            $stmt->execute([
                ':policy_id' => $policy_id,
                ':crop_id' => $crop_id,
                ':claim_date' => date('Y-m-d'),
                ':damage_type' => $damage_type,
                ':damage_description' => $damage_description,
                ':estimated_loss' => $estimated_loss
            ]);
            
            $_SESSION['flash_success'] = 'Claim filed successfully! Your claim is under review.';
            header('Location: claim.php');
            exit();
        } catch (PDOException $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}


try {
    $stmt = $pdo->prepare("
        SELECT c.*, p.policy_number, cr.crop_name 
        FROM claims c 
        JOIN policies p ON c.policy_id = p.id 
        LEFT JOIN crops cr ON c.crop_id = cr.id 
        WHERE p.farmer_id = :farmer_id 
        ORDER BY c.created_at DESC
    ");
    $stmt->execute([':farmer_id' => $farmer_id]);
    $claims = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $claims = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File a Claim - Farmers Insurance System</title>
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
        <a href="payment.php">Payment</a>
        <a href="claim.php" style="background: rgba(255,255,255,0.2);">Claim</a>
        <a href="logout.php" style="color: red;">Logout</a>
    </nav>

    <div class="dashboard-container">
        <h2>File Crop Damage Claim</h2>
        
        <?php if (isset($_SESSION['flash_success'])): ?>
            <p style="color: green; font-weight: bold;"><?php echo htmlspecialchars($_SESSION['flash_success']); ?></p>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <p style="color: red; font-weight: bold;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <!-- Claim Form -->
        <div class="ins-card" style="margin-bottom: 30px;">
            <h3>File Insurance Claim</h3>
            <form method="POST" style="display: grid; gap: 15px;">
                <div>
                    <label>Select Policy:</label>
                    <select name="policy_id" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                        <option value="">Choose your active policy</option>
                        <?php foreach ($policies as $policy): ?>
                            <option value="<?php echo $policy['id']; ?>">
                                <?php echo htmlspecialchars($policy['policy_number']); ?> - <?php echo htmlspecialchars($policy['insurance_type']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (count($policies) == 0): ?>
                        <small style="color: orange;">You need an active insurance policy to file a claim. <a href="policy.php">Get insurance first</a></small>
                    <?php endif; ?>
                </div>
                
                <div>
                    <label>Affected Crop (Optional):</label>
                    <select name="crop_id" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" <?php echo (count($policies) == 0) ? 'disabled' : ''; ?>>
                        <option value="">Select crop (if applicable)</option>
                        <?php foreach ($crops as $crop): ?>
                            <option value="<?php echo $crop['id']; ?>"><?php echo htmlspecialchars($crop['crop_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div>
                    <label>Type of Damage:</label>
                    <select name="damage_type" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" <?php echo (count($policies) == 0) ? 'disabled' : ''; ?>>
                        <option value="">Select damage type</option>
                        <option value="Typhoon/Hurricane">Typhoon/Hurricane</option>
                        <option value="Flood">Flood</option>
                        <option value="Drought">Drought</option>
                        <option value="Pest Infestation">Pest Infestation</option>
                        <option value="Disease Outbreak">Disease Outbreak</option>
                        <option value="Fire">Fire</option>
                        <option value="Landslide">Landslide</option>
                        <option value="Earthquake">Earthquake</option>
                        <option value="Volcanic Eruption">Volcanic Eruption</option>
                        <option value="Other Natural Disaster">Other Natural Disaster</option>
                    </select>
                </div>
                
                <div>
                    <label>Description of Damage:</label>
                    <textarea name="damage_description" placeholder="Describe what happened, extent of damage, affected area, etc." rows="5" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" <?php echo (count($policies) == 0) ? 'disabled' : ''; ?>></textarea>
                </div>
                
                <div>
                    <label>Estimated Loss (₱):</label>
                    <input type="number" step="0.01" name="estimated_loss" placeholder="Enter estimated monetary loss" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" <?php echo (count($policies) == 0) ? 'disabled' : ''; ?>>
                </div>
                
                <button type="submit" name="submit" style="padding: 12px; background: #f44336; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;" <?php echo (count($policies) == 0) ? 'disabled' : ''; ?>>File Claim</button>
            </form>
        </div>

        <!-- Claims History -->
        <div class="cards-grid">
            <?php if (count($claims) > 0): ?>
                <h3 style="grid-column: 1/-1;">Your Claims History</h3>
                <?php foreach ($claims as $claim): ?>
                    <div class="ins-card">
                        <h4>Claim Details</h4>
                        <p><strong>Policy:</strong> <?php echo htmlspecialchars($claim['policy_number']); ?></p>
                        <?php if ($claim['crop_name']): ?>
                            <p><strong>Crop:</strong> <?php echo htmlspecialchars($claim['crop_name']); ?></p>
                        <?php endif; ?>
                        <p><strong>Damage Type:</strong> <?php echo htmlspecialchars($claim['damage_type']); ?></p>
                        <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($claim['damage_description'])); ?></p>
                        <p><strong>Estimated Loss:</strong> ₱<?php echo number_format($claim['estimated_loss'], 2); ?></p>
                        <p><strong>Filed:</strong> <?php echo date('M d, Y', strtotime($claim['claim_date'])); ?></p>
                        <p><strong>Status:</strong> 
                            <span style="padding: 4px 8px; background: <?php 
                                switch($claim['claim_status']) {
                                    case 'approved': echo '#4CAF50'; break;
                                    case 'rejected': echo '#f44336'; break;
                                    case 'paid': echo '#2196F3'; break;
                                    case 'under_review': echo '#FF9800'; break;
                                    default: echo '#FFC107';
                                }
                            ?>; color: white; border-radius: 3px; font-size: 12px;">
                                <?php echo strtoupper(str_replace('_', ' ', $claim['claim_status'])); ?>
                            </span>
                        </p>
                        <?php if ($claim['adjuster_notes']): ?>
                            <p><strong>Adjuster Notes:</strong> <?php echo nl2br(htmlspecialchars($claim['adjuster_notes'])); ?></p>
                        <?php endif; ?>
                        <?php if ($claim['approved_amount']): ?>
                            <p><strong>Approved Amount:</strong> ₱<?php echo number_format($claim['approved_amount'], 2); ?></p>
                        <?php endif; ?>
                        <?php if ($claim['processed_date']): ?>
                            <p><small>Processed: <?php echo date('M d, Y', strtotime($claim['processed_date'])); ?></small></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No claims filed yet. If you've experienced crop damage, file a claim above.</p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
