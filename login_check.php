<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $phone_or_email = mysqli_real_escape_string($conn, trim($_POST['phone_or_email']));
    $login_password = mysqli_real_escape_string($conn, trim($_POST['login_password']));

    if (empty($phone_or_email) || empty($login_password)) {
        echo "<script>
            alert('Please fill up all fields!');
            window.history.back();
        </script>";
        exit();
    }

    $query = "SELECT * FROM donors WHERE email = '$phone_or_email' OR phone_number = '$phone_or_email'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        if ($login_password === $row['password']) {
             
            $_SESSION['user_id'] = $row['email']; 
            $_SESSION['user_name'] = $row['name'];

            echo "<script>
                alert('Login Successful!');
                window.location.href = 'profile.php';
            </script>";
            exit();
        } else {
            echo "<script>
                alert('Invalid Password!');
                window.history.back();
            </script>";
            exit();
        }
    } else {
        echo "<script>
            alert('No account found with this Email/Phone!');
            window.history.back();
        </script>";
        exit();
    }
} else {
    header("Location: login.html");
    exit();
}
?>