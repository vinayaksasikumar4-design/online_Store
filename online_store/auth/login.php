<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
include '../includes/config.php';
include '../includes/functions.php';

$error = '';

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    //$role = $_POST['role'];

    if(empty($email) || empty($password)){
        $error = "All fields are required!";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user){
            if(password_verify($password, $user['password'])){
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['name'] = $user['name'];

                if($user['role'] === 'admin') redirect('/online_store/admin/dashboard.php');
                elseif($user['role'] === 'delivery') redirect('/online_store/delivery/dashboard.php');
                else redirect('/online_store/customer/dashboard.php');

            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "Invalid email or role!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Online Store</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body, html {
            margin:0;
            padding:0;
            height:100%;
            font-family: Arial, sans-serif;
            overflow: hidden;
        }

        /* Fullscreen slideshow background */
        .slideshow {
            position: fixed;
            top:0;
            left:0;
            width:100%;
            height:100%;
            z-index:-1;
        }

        .slideshow img {
            width:100%;
            height:100%;
            object-fit: cover;
            position: absolute;
            top:0;
            left:0;
            opacity:0;
            transition: opacity 1s ease-in-out;
        }

        .slideshow img.active {
            opacity:1;
        }

        .container {
            max-width: 400px; 
            margin:100px auto; 
            background: rgba(255,255,255,0.5); /* semi-transparent, more transparent */
            padding:40px; 
            border-radius:10px; 
            box-shadow:0 0 10px rgba(0,0,0,0.2);
            text-align:center;
            position: relative;
            z-index: 1;
        }

        h2 {
            text-align:center; 
            color:#333;
        }

        form {
            display:flex; 
            flex-direction:column;
        }

        input, select, button {
            padding:10px; 
            margin:10px 0; 
            border-radius:5px; 
            border:1px solid #ccc; 
            font-size:16px;
        }

        button {
            background:#007bff; 
            color:white; 
            border:none; 
            cursor:pointer;
        }

        button:hover {
            background:#0056b3;
        }

        p.error {
            color:red; 
            text-align:center;
        }

        .forgot {
            text-align:right; 
            margin-top:-10px;
        }

        .forgot a {
            color:#007bff; 
            text-decoration:none;
        }

        .forgot a:hover {
            text-decoration:underline;
        }
    </style>
</head>
<body>

<!-- Slideshow images -->
<div class="slideshow">
    <img src="../assets/images/bgpic1.jpg" class="active" alt="Slide 1">
    <img src="../assets/images/bgpic2.jpg" alt="Slide 2">
    <img src="../assets/images/bgpic3.jpg" alt="Slide 3">
</div>

<div class="container">
    <h2>Login</h2>

    <?php if($error) echo "<p class='error'>$error</p>"; ?>

    <form method="POST" action="">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <div class="forgot">
        <a href="forgot_password.php">Forgot Password?</a>
    </div>

    <p style="text-align:center;">Don't have an account? <a href="register.php">Register here</a></p>
</div>

<script>
    const slides = document.querySelectorAll('.slideshow img');
    let current = 0;

    setInterval(() => {
        slides[current].classList.remove('active');
        current = (current + 1) % slides.length;
        slides[current].classList.add('active');
    }, 3000);
</script>

</body>
</html>
