<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
include '../includes/config.php';
include '../includes/functions.php';

$error = '';
$success = '';

if(isset($_POST['reset_password'])){
    $email = trim($_POST['email']);
    $role = $_POST['role']; // customer or delivery
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if(empty($email) || empty($role) || empty($password) || empty($confirm_password)){
        $error = "All fields are required!";
    } elseif($password !== $confirm_password){
        $error = "Passwords do not match!";
    } elseif($role === 'admin'){
        $error = "Admin password reset is not allowed here!";
    } else {
        // Check if user exists
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND role=?");
        $stmt->execute([$email, $role]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user){
            // Update password
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password=? WHERE email=? AND role=?");
            $stmt->execute([$hashed, $email, $role]);
            $success = "Password has been reset successfully! <a href='login.php'>Login now</a>.";
        } else {
            $error = "No user found with this email and role!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password - Online Store</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:0;}
        .container {max-width:400px; margin:100px auto; background:white; padding:40px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.2);}
        h2 {text-align:center; color:#333;}
        form {display:flex; flex-direction:column;}
        input, select, button {padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc; font-size:16px;}
        button {background:#007bff; color:white; border:none; cursor:pointer;}
        button:hover {background:#0056b3;}
        p.error {color:red; text-align:center;}
        p.success {color:green; text-align:center;}
    </style>
</head>
<body>
    <div class="container">
        <h2>Forgot Password</h2>

        <?php
        if($error) echo "<p class='error'>$error</p>";
        if($success) echo "<p class='success'>$success</p>";
        ?>

        <form method="POST" action="">
            <input type="email" name="email" placeholder="Your registered email" required>
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="customer">Customer</option>
                <option value="delivery">Delivery Staff</option>
            </select>
            <input type="password" name="password" placeholder="New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <button type="submit" name="reset_password">Reset Password</button>
        </form>

        <p style="text-align:center;"><a href="login.php">Back to Login</a></p>
    </div>
</body>
</html>
