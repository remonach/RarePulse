<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email_or_phone = mysqli_real_escape_string($conn, trim($_POST['email_or_phone']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));

    $query = "INSERT INTO contact_messages (name, email_or_phone, message) VALUES ('$name', '$email_or_phone', '$message')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('Your message has been sent to the Admin! We will contact you soon.');
            window.location.href='index.html';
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
  <title>RarePulse - Contact Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
    body { background: radial-gradient(circle at 50% 50%, #fef2f2 0%, #f8fafc 100%); min-height: 100vh; display: flex; flex-direction: column; }
    
    nav { display: flex; justify-content: space-between; align-items: center; padding: 18px 50px; background: #0f172a; border-bottom: 2px solid #ef4444; }
    .logo { font-size: 26px; font-weight: 800; color: #fff; }
    .logo span { color: #ef4444; }
    .back-btn { padding: 10px 24px; text-decoration: none; color: #fff; font-weight: 700; background: rgba(255, 255, 255, 0.1); border-radius: 50px; }

    .form-container { max-width: 550px; width: 100%; margin: 50px auto; padding: 0 20px; }
    .glass-card { background: rgba(255, 255, 255, 0.75); border-radius: 24px; border: 1px solid rgba(255, 255, 255, 0.85); backdrop-filter: blur(20px); padding: 40px; box-shadow: 0 20px 45px rgba(0,0,0,0.03); text-align: center; }
    .title { font-size: 28px; font-weight: 800; color: #1e293b; margin-bottom: 10px; }
    .sub { font-size: 14px; color: #64748b; margin-bottom: 30px; }
    
    .input-group { margin-bottom: 20px; text-align: left; }
    .input-group label { display: block; font-size: 13px; font-weight: 700; color: #06b6d4; margin-bottom: 8px; }
    .form-control { width: 100%; padding: 14px 20px; background: rgba(255, 255, 255, 0.85); border: 1px solid rgba(15, 23, 42, 0.08); border-radius: 14px; font-size: 15px; color: #1e293b; outline: none; }
    .form-control:focus { border-color: #ef4444; }
    
    .submit-btn { width: 100%; padding: 16px; font-size: 15px; font-weight: 700; color: #fff; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none; border-radius: 14px; cursor: pointer; box-shadow: 0 8px 20px rgba(239, 68, 68, 0.2); }
  </style>
</head>
<body>
  <nav>
    <div class="logo">Rare<span>Pulse</span></div>
    <a href="index.html" class="back-btn">← Back</a>
  </nav>

  <main class="form-container">
    <div class="glass-card">
      <h1 class="title">Contact Support</h1>
      <p class="sub">Facing any issues? Send a message directly to the Admin panel.</p>
      
      <form action="contact.php" method="POST">
        <div class="input-group">
          <label>Your Name</label>
          <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
        </div>
        <div class="input-group">
          <label>Email or Phone Number</label>
          <input type="text" name="email_or_phone" class="form-control" placeholder="How can admin reach you?" required>
        </div>
        <div class="input-group">
          <label>Your Message / Complaint</label>
          <textarea name="message" class="form-control" rows="4" placeholder="Describe your problem in detail..." required></textarea>
        </div>
        <button type="submit" class="submit-btn">Send Message</button>
      </form>
    </div>
  </main>
</body>
</html>