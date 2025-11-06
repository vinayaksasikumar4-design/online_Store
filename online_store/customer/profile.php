<?php
session_start();
include '../includes/config.php';
include '../includes/functions.php';

// Only allow customers
if(!is_logged_in() || !is_customer()){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';
$pass_success = '';
$pass_error = '';

// Fetch current user details
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Update profile
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];

    $stmt = $conn->prepare("UPDATE users SET name=?, address=?, contact=? WHERE id=?");
    if($stmt->execute([$name, $address, $contact, $user_id])){
        $success = "Profile updated successfully!";
        $stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $error = "Failed to update profile. Please try again.";
    }
}

// Reset password
if(isset($_POST['reset_password'])){
    $current = trim($_POST['current_password']);
    $new = trim($_POST['new_password']);
    $confirm = trim($_POST['confirm_password']);

    if(empty($current) || empty($new) || empty($confirm)){
        $pass_error = "All password fields are required!";
    } elseif($new !== $confirm){
        $pass_error = "New passwords do not match!";
    } elseif(!password_verify($current, $user['password'])){
        $pass_error = "Current password is incorrect!";
    } else {
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        if($stmt->execute([$hashed, $user_id])){
            $pass_success = "Password updated successfully!";
        } else {
            $pass_error = "Failed to update password. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Profile</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:0;}
        .container {max-width:500px; margin:50px auto; background:white; padding:40px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.2); position:relative;}
        h2 {text-align:center; color:#333;}
        form {display:flex; flex-direction:column; margin-bottom:30px;}
        input, button {padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc; font-size:16px;}
        button {background:#007bff; color:white; border:none; cursor:pointer;}
        button:hover {background:#0056b3;}
        p.success {color:green; font-weight:bold;}
        p.error {color:red; font-weight:bold;}
        .home-btn {
            position:absolute;
            top:20px;
            left:20px;
            text-decoration:none;
            font-size:20px;
            background:#6c757d;
            color:white;
            padding:8px 12px;
            border-radius:6px;
            transition:0.3s;
        }
        .home-btn:hover { background:#5a6268; }
        hr {margin:30px 0;}
    </style>
</head>
<body>
    <div class="container">
        <!-- Home Button -->
        <a href="dashboard.php" class="home-btn">🏠 Home</a>

        <h2>My Profile</h2>

        <?php 
        if($success) echo "<p class='success'>$success Redirecting in <span id='countdown'>3</span> seconds...</p>";
        if($error) echo "<p class='error'>$error</p>";
        ?>

        <!-- Profile Update Form -->
        <form method="POST" action="">
            <label>Name</label>
            <input type="text" name="name" value="<?=htmlspecialchars($user['name'])?>" required>

            <label>Email (cannot change)</label>
            <input type="email" value="<?=htmlspecialchars($user['email'])?>" disabled>

            <label>Address</label>
            <input type="text" name="address" value="<?=htmlspecialchars($user['address'])?>" required>

            <label>Contact Number</label>
            <input type="text" name="contact" value="<?=htmlspecialchars($user['contact'])?>" required>

            <button type="submit" name="update">Update Profile</button>
        </form>

        <hr>

        <h2>Reset Password</h2>
        <?php 
        if($pass_success) echo "<p class='success'>$pass_success</p>";
        if($pass_error) echo "<p class='error'>$pass_error</p>";
        ?>

        <!-- Reset Password Form -->
        <form method="POST" action="">
            <label>Current Password</label>
            <input type="password" name="current_password" required>

            <label>New Password</label>
            <input type="password" name="new_password" required>

            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" required>

            <button type="submit" name="reset_password">Change Password</button>
        </form>
    </div>

    <?php if($success): ?>
    <script>
        // Countdown for redirect
        let seconds = 3;
        const countdown = document.getElementById('countdown');
        const interval = setInterval(() => {
            seconds--;
            countdown.textContent = seconds;
            if(seconds <= 0){
                clearInterval(interval);
                window.location.href = 'dashboard.php';
            }
        }, 1000);
    </script>
    <?php endif; ?>
</body>
</html>
