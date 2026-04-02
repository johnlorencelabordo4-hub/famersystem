<?php
session_start();
require_once 'db_config.php';

$message = '';
$error = '';

if (isset($_POST['submit'])) {
  
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $address = trim($_POST['address']);
    $bday = $_POST['bday'];
    $contact = trim($_POST['contact']);
    
  
if (empty($fname) || empty($lname) || empty($address) || empty($bday) || empty($contact)) {
        $error = 'All fields are required!';
    } elseif (!preg_match('/^\\d{10,11}$/', $contact)) {
        $error = 'Contact must be 10-11 digits!';
    } elseif (date_diff(new DateTime($bday), new DateTime())->y < 18) {
        $error = 'Must be at least 18 years old!';
    } else {
        // Check duplicate contact
        $check_stmt = $pdo->prepare("SELECT id FROM farmers WHERE contact = :contact");
        $check_stmt->execute([':contact' => $contact]);
        if ($check_stmt->fetch()) {
            $error = 'Contact number already registered! Please use a different one.';
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO farmers (fname, lname, address, bday, contact) VALUES (:fname, :lname, :address, :bday, :contact)");
                $stmt->execute([
                    ':fname' => $fname,
                    ':lname' => $lname,
                    ':address' => $address,
                    ':bday' => $bday,
                    ':contact' => $contact
                ]);
                $_SESSION['flash_success'] = 'Registration successful! Please login to continue.';
                header('Location: login.php');
                exit();
            } catch (PDOException $e) {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Farmer Signup</title>
</head>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    min-height: 100vh;
    background: linear-gradient(to bottom, #f0f8ff, #e6f4ea);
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


.input-group input:focus ~ label,
.input-group input:not(:placeholder-shown) ~ label {
    top: -10px;
    left: 10px;
    font-size: 12px;
    color: black; 
}
</style>

<body style="text-align:center; font-family:Arial;">

<div class="container">
    <img src="img/logo.jpg" alt="Logo" class="img">
    
    <h2>Farmer Signup</h2>

    <?php if ($error): ?>
        <p style="color: red; font-weight: bold;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST">
    <div class="input-group">
            <input type="text" id="fname" name="fname" autocomplete="given-name" placeholder=" " required>
            <label for="fname">First Name</label>
        </div>
        
        <div class="input-group">
            <input type="text" id="lname" name="lname" autocomplete="family-name" placeholder=" " required>
            <label for="lname">Last Name</label>
        </div>
        
        <div class="input-group">
            <input type="text" id="address" name="address" autocomplete="street-address" placeholder=" " required>
            <label for="address">Address</label>
        </div>
        
        <div class="input-group">
            <input type="date" id="bday" name="bday" autocomplete="bday" placeholder=" " required>
            <label for="bday">Birthday</label>
        </div>
        
        <div class="input-group">
            <input type="tel" id="contact" name="contact" autocomplete="tel-national" placeholder=" " required>
            <label for="contact">Contact Number</label>
        </div>

<button type="submit" name="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
    <p><a href="index.html">Back to Home</a></p>
</div>

<script>
document.querySelector('form').addEventListener('submit', function(e) {
    const contact = document.getElementById('contact').value;
    const bday = new Date(document.getElementById('bday').value);
    const age = new Date().getFullYear() - bday.getFullYear();
    
    if (!/^\d{10,11}$/.test(contact)) {
        e.preventDefault();
        alert('Contact must be 10-11 digits!');
        return;
    }
    if (age < 18) {
        e.preventDefault();
        alert('Must be at least 18 years old!');
        return;
    }
});
</script>

</body>
</html>