<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RarePulse - Account Information</title>
  
  <link rel="stylesheet" href="style_account.css">
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

  <nav>
    <div class="logo">Rare<span>Pulse</span></div>
    <div class="nav-links">
      <a href="index.html" class="inactive">Home</a>
      <a href="blood_requests.php" class="inactive">Blood Requests</a>
      <a href="contact.php" class="inactive">Contact Support</a>
      <a href="receiver_info.php" class="inactive">Search Blood</a>
      <a href="profile.php" class="inactive">Profile</a>
      <a href="admin_dashboard.php" class="inactive">Admin</a>
    </div>
    <a href="login.html" class="log-in-btn">Log in</a>
  </nav>

  <main>
    <div class="content-wrapper">
      <div class="info-card">
        <h1 class="info-h1">Account Information</h1>
        <div class="info-sub">Add Details</div>
        
        <form action="save_donor.php" method="POST">
          <div class="form-grid">
            
            <div class="input-group">
              <input type="text" name="name" placeholder="Full Name" required>
            </div>
            
            <div class="input-group">
              <label>Date of Birth</label>
              <input type="date" name="dob" value="2026-05-23" required>
            </div>
            
            <div class="input-group">
              <select name="blood_group" required>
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
              <input type="tel" name="number" placeholder="Phone Number" required>
            </div>

            <div class="input-group">
              <select name="rh_factor" required>
                <option value="" disabled selected>Select Rh Factor</option>
                <option value="Positive">Positive (+)</option>
                <option value="Negative">Negative (-)</option>
              </select>
            </div>
            
            <div class="input-group">
              <label>Last Donation Date</label>
              <input type="date" name="last_donate" value="2026-05-23">
            </div>

            <div class="input-group">
              <select name="total_donate" required>
                <option value="" disabled selected>Total Donations</option>
                <option value="0">0</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3+</option>
              </select>
            </div>
            
            <div class="input-group">
              <input type="text" name="location" placeholder="Area Location" required>
            </div>
            
            <div class="input-group">
              <input type="text" name="city" placeholder="City" required>
            </div>
            
            <div class="input-group">
              <input type="text" name="nid_number" placeholder="NID Number (Optional)">
            </div>

            <div class="input-group">
              <input type="email" name="signup_email_phone" placeholder="Enter Email Address" required>
            </div>
            
            <div class="input-group">
              <input type="password" name="signup_password" placeholder="Create Password" required>
            </div>

            <div class="input-group">
              <input type="number" name="weight" placeholder="Donor Weight (kg)" min="30" max="150">
            </div>

            <div class="input-group">
              <select name="plasma_status">
                <option value="" disabled selected>Plasma Status (Optional)</option>
                <option value="Normal">Normal</option>
                <option value="High">High</option>
                <option value="Low">Low</option>
              </select>
            </div>

            <div class="input-group">
              <input type="text" name="rbc_count" placeholder="RBC Count (e.g. 4.8 M/µL)">
            </div>

            <div class="input-group">
              <input type="text" name="wbc_count" placeholder="WBC Count (e.g. 7,500 /µL)">
            </div>

            <div class="input-group full-width">
              <input type="text" name="platelets_count" placeholder="Platelets Count (e.g. 250,000 /µL)">
            </div>

          </div>
          
          <div class="btn-container">
            <button type="submit" class="submit-btn">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </main>

  <footer>
    <div>www.rarepulse.com</div>
    <div>rarepulse@gmail.com</div>
  </footer>

</body>
</html>