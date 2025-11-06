<?php
if(session_status() == PHP_SESSION_NONE){
    session_start(); // Start session only if not already started
}

function is_logged_in(){
    return isset($_SESSION['user_id']);
}

function is_admin(){
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function is_customer(){
    return isset($_SESSION['role']) && $_SESSION['role'] === 'customer';
}

function is_delivery(){
    return isset($_SESSION['role']) && $_SESSION['role'] === 'delivery';
}

// Use absolute paths from the site root
function redirect($url) {
    // If URL already starts with http://, https://, or /, use it directly
    if (preg_match('/^(https?:\/\/|\/)/', $url)) {
        header("Location: $url");
    } else {
        // otherwise, add the project base
        header("Location: /online_store/$url");
    }
    exit;
}
?>
