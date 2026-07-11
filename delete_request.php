<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('db_connect.php');

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $request_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    
    $sql = "DELETE FROM blood_requests WHERE id = '$request_id'";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>
            alert('Your blood request post has been removed successfully!');
            window.location.href='blood_requests.php';
        </script>";
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    header("Location: blood_requests.php");
    exit();
}
?>