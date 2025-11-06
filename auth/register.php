<?php
include '../includes/config.php';
include '../includes/functions.php';

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role']; // Customer or Delivery Staff
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $address = $_POST['address'];
    $contact = $_POST['contact'];

    // Prevent registering as admin
    if($role === 'admin'){
        $error = "You cannot register as Admin!";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->execute([$email]);
        if($stmt->rowCount() > 0){
            $error = "Email already exists!";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (name,email,password,role,address,contact) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$name,$email,$password,$role,$address,$contact]);
            $success = ucfirst($role) . " registered successfully!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:0;}
        .container {max-width:400px; margin:50px auto; background:white; padding:40px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.2);}
        h2 {text-align:center; color:#333;}
        form {display:flex; flex-direction:column;}
        input, select, button {padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc; font-size:16px;}
        button {background:#007bff; color:white; border:none; cursor:pointer;}
        button:hover {background:#0056b3;}
        a.back-btn {text-decoration:none; padding:10px 15px; background:#6c757d; color:white; border-radius:5px; display:inline-block; margin-top:10px;}
        a.back-btn:hover {background:#5a6268;}
        p.success {color:green;}
        p.error {color:red;}
    </style>
</head>
<body>
    <div class="container">
        <h2>User Registration</h2>

        <?php 
        if(isset($error)) echo "<p class='error'>$error</p>";
        if(isset($success)) echo "<p class='success'>$success</p>";
        ?>

        <form method="POST" action="">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="text" name="address" placeholder="Address" required>
            <input type="text" name="contact" placeholder="Contact Number" required>
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="customer">Customer</option>
                <option value="delivery">Delivery Staff</option>
            </select>
            <button type="submit" name="register">Register</button>
        </form>

        <!-- Back to Login Button -->
        <div style="text-align:center;">
            <a class="back-btn" href="login.php">← Back to Login</a>
        </div>

        <p style="text-align:center; margin-top:10px;">Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>
</html>
