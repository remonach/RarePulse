<?php

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $user_otp = '';
    for ($i = 1; $i <= 6; $i++) {
        if (isset($_POST["otp$i"])) {
            $user_otp .= trim($_POST["otp$i"]);
        }
    }

    if (!isset($_SESSION['reset_otp'])) {
        echo "<script>
            alert('Session expired! Please send OTP again.');
            window.location.href='forgot.html';
        </script>";
        exit();
    }

    $actual_otp = trim($_SESSION['reset_otp']);

    if ($user_otp === $actual_otp) {
        
        $_SESSION['otp_verified'] = true; 

        
        header("Location: reset_password.html");
        exit();

    } else {
        
        echo "<script>
            alert('Invalid OTP Code! Please check your email and try again.');
            window.location.href='verify_otp.html';
        </script>";
        exit();
    }
} else {
    header("Location: forgot.html");
    exit();
}
?>