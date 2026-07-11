<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if (!isset($_SESSION['reset_email'])) {
        echo "<script>
            alert('Session expired. Please try again.');
            window.location.href='forgot.html';
        </script>";
        exit();
    }
    
    $email = $_SESSION['reset_email'];
    $new_password = mysqli_real_escape_string($conn, trim($_POST['new_password']));
    $confirm_password = mysqli_real_escape_string($conn, trim($_POST['confirm_password']));

    if ($new_password !== $confirm_password) {
        echo "<script>
            alert('Passwords do not match!');
            window.history.back();
        </script>";
        exit();
    }

    
    $sql = "UPDATE donors SET password = '$new_password' WHERE email = '$email'";

    if (mysqli_query($conn, $sql)) {
        
        unset($_SESSION['otp_verified']); 
        unset($_SESSION['reset_email']);  

        echo "<script>
            alert('Password Changed Successfully! Please Log In.');
            window.location.href='login.html';
        </script>";
        exit();
    } else {
        echo "Error updating password: " . mysqli_error($conn);
    }
} else {
    header("Location: forgot.html");
    exit();
}
?>