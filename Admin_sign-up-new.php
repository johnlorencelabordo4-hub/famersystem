<?php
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
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO admins (fname, lname, address, bday, contact) VALUES (:fname, :lname, :address, :bday, :contact)");
            $stmt->execute([
                ':fname' => $fname,
                ':lname' => $lname,
                ':address' => $address,
                ':bday' => $bday,
                ':contact' => $contact
            ]);
            $message = 'Admin registration successful!';
        } catch (PDOException $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Sign-up</title>
<style>
body {
    margin: 0;
    min-height: 100vh;
    background: #e6f4ea;
    position: relative;
    font-family: Arial;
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

.input-group input {
    width: 100%;
    padding: 12px 10px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 5px;
    outline: none;
    background: none;
}

.input-group input:focus + label,
.input-group input:not(:placeholder-shown) + label {
    top: -10px;
    left: 10px;
    font-size: 12px;
    color: #0aa64f;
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

.error { color: red; font-weight: bold; margin: 10px 0; }
.success { color: green; font-weight: bold; margin: 10px 0; }
</style>
</head>
<body>

<div class="container">
    <img src="img/logo.jpg" alt="Logo" class="img">
    <h2>Admin Sign-up</h2>

    <?php if ($message): ?><p class="success"><?php echo htmlspecialchars($message); ?></p><?php endif; ?>
    <?php if ($error): ?><p class="error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>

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
            <label for="bday">Birth Date</label>
        </div>
        <div class="input-group">
            <input type="text" id="contact" name="contact" autocomplete="tel-national" placeholder=" " required>
            <label for="contact">Contact</label>
        </div>
        <button type="submit" name="submit">Register</button>
    </form>
    <p><a href="index.html">Back to Home</a></p>
</div>

</body>
</html>
