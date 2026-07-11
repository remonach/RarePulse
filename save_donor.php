<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $dob = mysqli_real_escape_string($conn, trim($_POST['dob']));
    $blood_group = mysqli_real_escape_string($conn, trim($_POST['blood_group']));
    
     
    $rh_factor = (strpos($blood_group, '+') !== false) ? 'Positive' : 'Negative';
    $phone_number = mysqli_real_escape_string($conn, trim($_POST['number']));
    $last_donate = mysqli_real_escape_string($conn, trim($_POST['last_donate']));
    $location = mysqli_real_escape_string($conn, trim($_POST['location']));
    $city = mysqli_real_escape_string($conn, trim($_POST['city']));
    $nid_number = mysqli_real_escape_string($conn, trim($_POST['nid_number']));
    $email = mysqli_real_escape_string($conn, trim($_POST['signup_email_phone']));
    $password = mysqli_real_escape_string($conn, trim($_POST['signup_password']));
    $total_donate = mysqli_real_escape_string($conn, trim($_POST['total_donate']));
    $weight = !empty($_POST['weight']) ? mysqli_real_escape_string($conn, trim($_POST['weight'])) : NULL;
    $plasma_status = !empty($_POST['plasma_status']) ? mysqli_real_escape_string($conn, trim($_POST['plasma_status'])) : 'Normal';
    $rbc_count = !empty($_POST['rbc_count']) ? mysqli_real_escape_string($conn, trim($_POST['rbc_count'])) : 'Normal';
    $wbc_count = !empty($_POST['wbc_count']) ? mysqli_real_escape_string($conn, trim($_POST['wbc_count'])) : 'Normal';
    $platelets_count = !empty($_POST['platelets_count']) ? mysqli_real_escape_string($conn, trim($_POST['platelets_count'])) : 'Normal';
    $check_duplicate = mysqli_query($conn, "SELECT * FROM donors WHERE email = '$email' OR phone_number = '$phone_number'");
    
    if (mysqli_num_rows($check_duplicate) > 0) {
        echo "<script>
            alert('Error: Email or Phone Number already registered!');
            window.history.back();
        </script>";
        exit();
    }

    $sql = "INSERT INTO donors (
                name, dob, blood_group, rh_factor, phone_number, last_donate, 
                location, city, nid_number, email, password, 
                total_donate, weight, plasma_status, rbc_count, wbc_count, platelets_count
            ) VALUES (
                '$name', '$dob', '$blood_group', '$rh_factor', '$phone_number', '$last_donate', 
                '$location', '$city', '$nid_number', '$email', '$password', 
                '$total_donate', " . ($weight !== NULL ? "'$weight'" : "NULL") . ", '$plasma_status', '$rbc_count', '$wbc_count', '$platelets_count'
            )";

    if (mysqli_query($conn, $sql)) {
        
        
        $_SESSION['user_id'] = $email;
        $_SESSION['user_name'] = $name;

        echo "<script>
            alert('Registration Successful! Welcome to RarePulse.');
            window.location.href='profile.php';
        </script>";
        exit();
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
} else {
    header("Location: account_info.php");
    exit();
}
?>