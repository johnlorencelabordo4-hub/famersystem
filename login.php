<?php
session_start();
require_once 'db_config.php';

$error = '';

if (isset($_POST['login'])) {
    $contact = trim($_POST['contact']);
    
    if (empty($contact)) {
        $error = 'Contact number is required!';
    } else {
        try {
          
            $stmt = $pdo->prepare("SELECT * FROM farmers WHERE contact = :contact");
            $stmt->execute([':contact' => $contact]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user) {
            
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['fname'] . ' ' . $user['lname'];
                $_SESSION['user_contact'] = $user['contact'];
        
                header('Location: dashboard.php');
                exit();
            } else {
                $error = 'No account found with this contact number!';
            }
        } catch (PDOException $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Farmer Login</title>
</head>

<style>
body{
    font-family: Arial;
    background:#f0f8ff;
}
body {
    margin: 0;
    min-height: 100vh;
    background: #e6f4ea;
    position: relative;
}

.container {
    width: 500px;             
    max-width: 90%;          
    padding: 25px 20px;      
    margin: 50px auto;        
    background-color: white;  
    border-radius: 20px;     
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
    text-align: center;      
}


.container input {
    width: 90%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
    outline: none;
}


.container button {
    width: 95%;
    padding: 12px;
    background: lightblue;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    transition: background 0.3s;
}

.container button:hover {
    background: deepskyblue; 
}

.img {
    width: 100px;      
    height: auto;      
    margin-bottom: 20px;
    border-radius: 50%; 
}


.input-group {
    position: relative;
    margin-bottom: 20px;
}

.input-group input {
    width: 100%;
    padding: 12px 10px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 5px;
    outline: none;
}


.input-group label {
    position: absolute;
    top: 12px;
    left: 12px;
    color: #888;
    font-size: 16px;
    pointer-events: none;
    transition: 0.3s ease all;
    background: white;
    padding: 0 4px;
}


.input-group input:focus + label,
.input-group input:not(:placeholder-shown) + label {
    top: -10px;
    left: 10px;
    font-size: 12px;
    color: black;
}
</style>

<body style="text-align:center; font-family:Arial;">

<div class="container">
    <img src="img/logo.jpg" alt="Logo" class="img">
    
    <h2>Farmer Login</h2>

    <?php if (isset($_SESSION['flash_success'])): ?>
        <p style="color: green; font-weight: bold;"><?php echo htmlspecialchars($_SESSION['flash_success']); ?></p>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if ($error): ?>
        <p style="color: red; font-weight: bold;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group">
            <input type="text" id="contact" name="contact" autocomplete="tel-national" placeholder=" " required>
            <label for="contact">Contact Number</label>
        </div>

        <button type="submit" name="login">Login</button>
    </form>

    <p>Don't have an account? <a href="farmers_singup.php">Sign Up</a></p>
    <p><a href="index.html">Back to Home</a></p>
</div>

</body>
</html>
