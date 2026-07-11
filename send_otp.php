<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('db_connect.php');

require 'PHPMailer/src/PHPMailerException.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if (isset($_POST['resend']) && $_POST['resend'] == 'true') {
        if (isset($_SESSION['reset_email'])) {
            $user_email = $_SESSION['reset_email'];
        } else {
            echo "session_expired";
            exit();
        }
    } else {
       
        if (empty($_POST['email'])) {
            echo "<h3 style='color:red; padding:20px;'>Error: HTML ফর্ম থেকে 'email' নামের কোনো ডেটা পিএইচপি-তে আসেনি! দয়া করে forgot.html ফাইলে name='email' চেক করুন।</h3>";
            exit();
        }
        $user_email = trim($_POST['email']);
    }

    $user_email = mysqli_real_escape_string($conn, $user_email); 

    $should_send = false;

    if (isset($_POST['resend']) && $_POST['resend'] == 'true') {
        $should_send = true;
    } else {
        
        $user_check = mysqli_query($conn, "SELECT * FROM donors WHERE email = '$user_email'");
        if ($user_check && mysqli_num_rows($user_check) > 0) {
            $should_send = true;
        } else {
            echo "<script>
                alert('This email address is not registered in our system!');
                window.location.href='forgot.html';
            </script>";
            exit();
        }
    }

    if ($should_send) {
        $otp = rand(100000, 999999);   

        $_SESSION['reset_otp'] = $otp;
        $_SESSION['reset_email'] = $user_email;

        $mail = new PHPMailer(true);

        try {
            
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';             
            $mail->SMTPAuth   = true;
            $mail->Username   = 'remonacharjee@gmail.com';       
            $mail->Password   = 'gjyp hwpg pxmm ltcx';           
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
            $mail->Port       = 587;                          

            $mail->setFrom('remonacharjee@gmail.com', 'RarePulse Support');
            $mail->addAddress($user_email);                  

            $mail->isHTML(true);
            $mail->Subject = 'RarePulse - Password Reset OTP';
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #f1f5f9; border-radius: 12px; max-width: 500px; margin: auto;'>
                    <h2 style='color: #ef4444; text-align: center;'>RarePulse</h2>
                    <p>Hello,</p>
                    <p>Use the following verification code to reset your password:</p>
                    <div style='font-size: 26px; font-weight: bold; color: #06b6d4; background: #f8fafc; padding: 15px; text-align: center; border-radius: 10px; letter-spacing: 5px; margin: 20px 0; border: 1px dashed #cbd5e1;'>
                        $otp
                    </div>
                    <p style='color: #64748b; font-size: 13px;'>This code is valid for 5 minutes.</p>
                </div>
            ";

            $mail->send();
            
            if (isset($_POST['resend']) && $_POST['resend'] == 'true') {
                echo "success";
                exit();
            } else {
                echo "<script>
                    alert('Success! A 6-digit OTP has been sent to your email.');
                    window.location.href='verify_otp.html';
                </script>";
                exit();
            }
            
        } catch (Exception $e) {
            if (isset($_POST['resend']) && $_POST['resend'] == 'true') {
                echo "error";
            } else {
                echo "Mail Code Error: " . $mail->ErrorInfo;
            }
            exit();
        }
    }
}
?>