<?php
session_start();
session_unset();
session_destroy();

// also clear cookies (optional but safe)
setcookie(session_name(), '', time() - 3600, '/');

header("Location: ../auth/login.php");
exit;
?>
