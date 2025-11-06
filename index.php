<?php
session_start();
include 'includes/functions.php';

// Redirect logged-in users to their dashboards
if (is_logged_in()) {
    if (is_admin()) {
        header("Location: admin/dashboard.php");
        exit;
    } elseif (is_delivery()) {
        header("Location: delivery/dashboard.php");
        exit;
    } elseif (is_customer()) {
        header("Location: customer/dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>ONLINE STORE MANAGEMENT SYSTEM</title>
    <link rel="stylesheet" href="assets/css/style.css">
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
            opacity:0.75;
        }

        .container {
            max-width: 800px; 
            margin:100px auto; 
            background: rgba(255,255,255,0.4); /* semi-transparent */
            padding:50px; 
            border-radius:15px; 
            box-shadow:0 0 15px rgba(0,0,0,0.2);
            text-align:center;
            position: relative;
            z-index: 1;
        }

        h1 {
            font-size:50px; 
            color:#333; 
            margin-bottom:20px;
        }

        p.description {
            font-size:18px;
            color:#555;
            margin-bottom:40px;
        }

        .btn {
            padding:15px 40px;
            font-size:20px;
            background:#007bff;
            color:white;
            border:none;
            border-radius:10px;
            text-decoration:none;
            cursor:pointer;
        }

        .btn:hover {
            background:#0056b3;
        }

        hr {
            margin:50px 0;
        }
    </style>
</head>
<body>

<!-- Slideshow images -->
<div class="slideshow">
    <img src="/online_store/assets/images/bgpic1.jpg" class="active" alt="Slide 1">
    <img src="/online_store/assets/images/bgpic2.jpg" alt="Slide 2">
    <img src="/online_store/assets/images/bgpic3.jpg" alt="Slide 3">
</div>

<div class="container">
    <h1>ONLINE STORE</h1>
    <p class="description">Manage products, orders, and deliveries efficiently. Login to continue.</p>

    <a href="/online_store/auth/login.php" class="btn">Login</a>

    <hr>
</div>

<script>
    const slides = document.querySelectorAll('.slideshow img');
    let current = 0;

    setInterval(() => {
        slides[current].classList.remove('active');
        current = (current + 1) % slides.length;
        slides[current].classList.add('active');
    }, 3000); // change every 3 seconds
</script>

</body>
</html>
