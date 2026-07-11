<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('db_connect.php');

if (!isset($_SESSION['user_id'])) {
    echo "<script>
        alert('Please log in first to post a blood request!');
        window.location.href='login.html';
    </script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_name   = mysqli_real_escape_string($conn, trim($_POST['patient_name']));
    $blood_group    = mysqli_real_escape_string($conn, trim($_POST['blood_group']));
    $hospital_name  = mysqli_real_escape_string($conn, trim($_POST['hospital_name']));
    $city           = mysqli_real_escape_string($conn, trim($_POST['city']));
    $needed_date    = mysqli_real_escape_string($conn, trim($_POST['needed_date']));
    $additional_msg = mysqli_real_escape_string($conn, trim($_POST['additional_msg']));

   
    $user_email = mysqli_real_escape_string($conn, $_SESSION['user_id']);
    $donor_phone_query = "SELECT phone_number FROM donors WHERE email = '$user_email' LIMIT 1";
    $donor_phone_result = mysqli_query($conn, $donor_phone_query);
    
    $final_tracking_phone = '';
    if ($donor_phone_result && mysqli_num_rows($donor_phone_result) > 0) {
        $donor_phone_row = mysqli_fetch_assoc($donor_phone_result);
        $final_tracking_phone = trim($donor_phone_row['phone_number']);
    }

    
    if (empty($final_tracking_phone)) {
        $final_tracking_phone = mysqli_real_escape_string($conn, trim($_POST['contact_number']));
    }

    
    $query = "INSERT INTO blood_requests (patient_name, blood_group, hospital_name, city, contact_number, needed_date, additional_msg) 
              VALUES ('$patient_name', '$blood_group', '$hospital_name', '$city', '$final_tracking_phone', '$needed_date', '$additional_msg')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('Blood request posted successfully!');
            window.location.href='blood_requests.php';
        </script>";
        exit();
    } else {
        echo "<script>alert('Something went wrong. Please try again!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RarePulse - Post Blood Request</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
    body { background: radial-gradient(circle at 50% 50%, #fef2f2 0%, #f8fafc 100%); min-height: 100vh; display: flex; flex-direction: column; color: #0f172a; }
    nav { display: flex; justify-content: space-between; align-items: center; padding: 18px 50px; background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(16px); border-bottom: 2px solid #ef4444; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15); position: sticky; top: 0; z-index: 1000; }
    .logo { font-size: 26px; font-weight: 800; color: #fff; }
    .logo span { color: #ef4444; }
    .back-btn { padding: 10px 24px; text-decoration: none; color: #fff; font-weight: 700; font-size: 14px; background: rgba(255, 255, 255, 0.1); border-radius: 50px; border: 1px solid rgba(255, 255, 255, 0.1); transition: all 0.3s ease; }
    .back-btn:hover { background: #ef4444; border-color: #ef4444; }
    .form-container { max-width: 600px; width: 100%; margin: 40px auto; padding: 0 20px; }
    .glass-form-card { background: rgba(255, 255, 255, 0.75); border-radius: 24px; border: 1px solid rgba(255, 255, 255, 0.85); backdrop-filter: blur(20px); padding: 40px; box-shadow: 0 20px 45px rgba(15, 23, 42, 0.03); }
    .form-h1 { font-size: 28px; font-weight: 800; color: #1e293b; margin-bottom: 8px; text-align: center; }
    .form-sub { font-size: 14px; color: #64748b; font-weight: 500; text-align: center; margin-bottom: 30px; }
    .input-group { margin-bottom: 20px; width: 100%; text-align: left; }
    .input-group label { display: block; font-size: 13px; font-weight: 700; color: #06b6d4; margin-bottom: 8px; text-transform: uppercase; }
    .form-control { width: 100%; padding: 14px 20px; background: rgba(255, 255, 255, 0.85); border: 1px solid rgba(15, 23, 42, 0.08); border-radius: 14px; font-size: 15px; font-weight: 600; color: #1e293b; outline: none; transition: all 0.3s ease; }
    .form-control:focus { border-color: #ef4444; box-shadow: 0 8px 20px rgba(239, 68, 68, 0.05); background: #fff; }
    .submit-btn { width: 100%; padding: 16px; margin-top: 10px; font-size: 15px; font-weight: 700; color: #fff; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none; border-radius: 14px; cursor: pointer; box-shadow: 0 8px 20px rgba(239, 68, 68, 0.2); transition: all 0.3s ease; }
    .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 12px 25px rgba(239, 68, 68, 0.3); }
  </style>
</head>
<body>
  <nav>
    <div class="logo">Rare<span>Pulse</span></div>
    <a href="blood_requests.php" class="back-btn">← Cancel</a>
  </nav>
  <main class="form-container">
    <div class="glass-form-card">
      <h1 class="form-h1">Post Blood Request</h1>
      <p class="form-sub">Enter the emergency patient details below to find a donor swiftly.</p>
      <form action="post_request.php" method="POST">
        <div class="input-group">
          <label>Patient Name</label>
          <input type="text" name="patient_name" class="form-control" placeholder="e.g. Rahim Uddin" required>
        </div>
        <div class="input-group">
          <label>Required Blood Group</label>
          <select name="blood_group" class="form-control" required>
            <option value="" disabled selected>Select Blood Group</option>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
          </select>
        </div>
        <div class="input-group">
          <label>Hospital Name / Location</label>
          <input type="text" name="hospital_name" class="form-control" placeholder="e.g. Chittagong Medical College" required>
        </div>
        <div class="input-group">
          <label>City</label>
          <input type="text" name="city" class="form-control" placeholder="e.g. Chittagong" required>
        </div>
        <div class="input-group">
          <label>Emergency Contact Number</label>
          <input type="tel" name="contact_number" class="form-control" placeholder="e.g. 018XXXXXXXX" required>
        </div>
        <div class="input-group">
          <label>Date Needed</label>
          <input type="date" name="needed_date" class="form-control" required>
        </div>
        <div class="input-group">
          <label>Additional Message (Optional)</label>
          <textarea name="additional_msg" class="form-control" rows="3" placeholder="e.g. Need 2 bags, Please contact as soon as possible..."></textarea>
        </div>
        <button type="submit" class="submit-btn">Submit Live Request</button>
      </form>
    </div>
  </main>
</body>
</html>