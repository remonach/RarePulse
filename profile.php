<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('db_connect.php');

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $donor_id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = "SELECT * FROM donors WHERE id = '$donor_id'"; 
} 
else if (isset($_SESSION['user_id'])) {
    $user_email = $_SESSION['user_id']; 
    $query = "SELECT * FROM donors WHERE email = '$user_email'"; 
}
else {
    header("Location: login.html");
    exit();
}

$result = mysqli_query($conn, $query);

$full_name = "Not Available";
$username = "user_unknown";
$email = "Not Available";
$location = "Not Available";
$blood_group = "N/A";
$rh_factor = "N/A"; 
$profile_pic = ""; 

$weight = 'N/A';
$plasma = 'Normal';
$rbc = 'Normal';
$wbc = 'Normal';
$platelets = 'Normal';
$user_phone = '';

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    
    $full_name   = isset($row['name']) ? $row['name'] : 'Not Available';
    $blood_group = isset($row['blood_group']) ? $row['blood_group'] : 'N/A';
    $rh_factor   = isset($row['rh_factor']) ? $row['rh_factor'] : 'N/A'; 
    $user_phone  = isset($row['phone_number']) ? trim($row['phone_number']) : '';
    $username    = "user_" . ($user_phone ? $user_phone : 'unknown');
    
    $loc = isset($row['location']) ? $row['location'] : '';
    $cit = isset($row['city']) ? $row['city'] : '';
    if (!empty($loc) || !empty($cit)) {
        $location = trim($loc . ($cit ? ", " . $cit : ""));
    } else {
        $location = "Not Set";
    }
    
    $email = (!empty($row['email'])) ? $row['email'] : ($user_phone ? $user_phone : 'Not Available');
    
    if (isset($row['profile_pic']) && !empty($row['profile_pic'])) {
        $profile_pic = trim($row['profile_pic']);
    }

    $weight = !empty($row['weight']) ? $row['weight'] : 'N/A';
    $plasma = !empty($row['plasma_status']) ? $row['plasma_status'] : 'Normal';
    $rbc = !empty($row['rbc_count']) ? $row['rbc_count'] : 'Normal';
    $wbc = !empty($row['wbc_count']) ? $row['wbc_count'] : 'Normal';
    $platelets = !empty($row['platelets_count']) ? $row['platelets_count'] : 'Normal';
}


$active_requests = [];
if (!isset($_GET['id']) && !empty($user_phone)) {
    $safe_profile_phone = mysqli_real_escape_string($conn, $user_phone);
    
    
    $req_query = "SELECT * FROM blood_requests WHERE status = 'Pending' AND contact_number = '$safe_profile_phone' ORDER BY id DESC";
    $req_result = mysqli_query($conn, $req_query);
    
    if ($req_result) {
        while ($req_row = mysqli_fetch_assoc($req_result)) {
            $active_requests[] = $req_row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RarePulse - Profile</title>
  <link rel="stylesheet" href="style_profile.css">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    nav { display: flex !important; justify-content: space-between !important; align-items: center !important; }
    nav::after { content: "" !important; width: 150px !important; display: block !important; }
    .logo { width: 150px !important; text-align: left !important; }
    @media (max-width: 900px) {
      nav { flex-direction: column !important; gap: 15px !important; padding: 15px !important; }
      nav::after { display: none !important; }
      .logo { width: auto !important; text-align: center !important; }
    }
  </style>
</head>
<body>
  <nav>
    <div class="logo">Rare<span>Pulse</span></div>
    <div class="nav-links">
      <a href="index.html">Home</a>
      <a href="blood_requests.php" class="inactive">Blood Requests</a>
      <a href="contact.php" class="inactive">Contact Support</a>
      <a href="receiver_info.php">Search Blood</a>
      <a href="profile.php" class="inactive">Profile</a>
      <a href="admin_dashboard.php">Admin</a>
    </div>
  </nav>
  <main class="dashboard-container">
    <aside class="sidebar">
      <label for="imageUpload" class="avatar-wrapper">
        <div class="avatar-img" id="avatarContainer">
          <?php if (!empty($profile_pic) && $profile_pic !== 'default_avatar.svg'): ?>
            <img src="uploads/<?php echo htmlspecialchars($profile_pic); ?>?t=<?php echo time(); ?>" id="avatarImage" alt="Profile Picture">
          <?php else: ?>
            <svg id="defaultRobot" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 80%; height: 80%; display: block;">
              <rect x="20" y="35" width="60" height="45" rx="12" fill="#22c55e"/>
              <rect x="32" y="20" width="36" height="15" rx="6" fill="#16a34a"/>
              <circle cx="40" cy="50" r="6" fill="#0f172a"/>
              <circle cx="60" cy="50" r="6" fill="#0f172a"/>
              <rect x="35" y="65" width="30" height="6" rx="3" fill="#0f172a"/>
              <path d="M50 10V20" stroke="#16a34a" stroke-width="4" stroke-linecap="round"/>
            </svg>
          <?php endif; ?>
          <?php if(!isset($_GET['id'])): ?>
          <div class="avatar-overlay">
            <svg viewBox="0 0 24 24">
              <path d="M4 4h3l2-2h6l2 2h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2zm12 10a4 4 0 1 0-8 0 4 4 0 0 0 8 0zm-4 2.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/>
            </svg>
          </div>
          <?php endif; ?>
        </div>
        <div class="status-badge"></div>
      </label>
      <input type="file" id="imageUpload" accept="image/*" style="display: none;" <?php echo isset($_GET['id']) ? 'disabled' : ''; ?>>
      <h2 class="user-title"><?php echo htmlspecialchars($full_name); ?></h2>
      <div class="user-meta">@id : <?php echo htmlspecialchars($username); ?></div>
      <div class="sidebar-menu">
        <a href="#" class="active">Profile</a>
        <?php if(!isset($_GET['id'])): ?>
          <a href="account_info.php">Change Password</a>
          <a href="account_info.php">Change email</a>
          <a href="account_info.php">Change Phone Number</a>
          <a href="account_info.php">Change Location</a>
        <?php else: ?>
          <a href="receiver_info.php" style="background: rgba(15, 23, 42, 0.05); color: #0f172a; text-align: center;">← Back to Search</a>
        <?php endif; ?>
      </div>
    </aside>
    <section class="profile-card">
      <h1 class="profile-h1"><?php echo isset($_GET['id']) ? "Donor Details" : "My Profile"; ?></h1>
      <div class="info-row">
        <label>Name</label>
        <div class="info-value-box"><?php echo htmlspecialchars($full_name); ?></div>
      </div>
      <div class="info-row">
        <label>Contact Info (Email/Phone)</label>
        <div class="info-value-box"><?php echo htmlspecialchars($email); ?></div>
      </div>
      <div class="info-row">
        <label>Location</label>
        <div class="info-value-box"><?php echo htmlspecialchars($location); ?></div>
      </div>
      <div class="info-row">
        <label>Blood Group</label>
        <div class="info-value-box" style="color: #ef4444; font-weight: 800;"><?php echo htmlspecialchars($blood_group); ?></div>
      </div>
      <div class="info-row">
        <label>Rh Factor</label>
        <div class="info-value-box" style="color: #06b6d4; font-weight: 800;"><?php echo htmlspecialchars($rh_factor); ?></div>
      </div>
      <div class="medical-section">
        <h4 class="medical-title">Medical & Blood Component Details</h4>
        <div class="medical-grid">
          <div>
            <label style="color: #06b6d4; font-size: 13px; font-weight: 700; display: block; margin-bottom: 8px;">Donor Weight</label>
            <div class="info-value-box"><?php echo htmlspecialchars($weight); ?> <?php echo ($weight !== 'N/A') ? 'kg' : ''; ?></div>
          </div>
          <div>
            <label style="color: #06b6d4; font-size: 13px; font-weight: 700; display: block; margin-bottom: 8px;">Plasma Status</label>
            <div class="info-value-box"><?php echo htmlspecialchars($plasma); ?></div>
          </div>
          <div>
            <label style="color: #06b6d4; font-size: 13px; font-weight: 700; display: block; margin-bottom: 8px;">Red Blood Cells (RBC)</label>
            <div class="info-value-box"><?php echo htmlspecialchars($rbc); ?></div>
          </div>
          <div>
            <label style="color: #06b6d4; font-size: 13px; font-weight: 700; display: block; margin-bottom: 8px;">White Blood Cells (WBC)</label>
            <div class="info-value-box"><?php echo htmlspecialchars($wbc); ?></div>
          </div>
          <div class="span-two">
            <label style="color: #06b6d4; font-size: 13px; font-weight: 700; display: block; margin-bottom: 8px;">Platelets Count</label>
            <div class="info-value-box"><?php echo htmlspecialchars($platelets); ?></div>
          </div>
        </div>
      </div>

      <?php if (!isset($_GET['id'])): ?>
        <div class="medical-section" style="margin-top: 40px; border-top: 2px dashed #e2e8f0; padding-top: 30px;">
          <h4 class="medical-title" style="color: #ef4444; border-bottom: none; margin-bottom: 15px;">Your Active Blood Requests</h4>
          <?php if (!empty($active_requests)): ?>
            <div style="display: flex; flex-direction: column; gap: 15px;">
              <?php foreach ($active_requests as $single_req): ?>
                <div style="background: #fef2f2; border: 1px solid rgba(239, 68, 68, 0.2); padding: 20px; border-radius: 16px; display: flex; justify-content: space-between; align-items: center; gap: 20px;">
                  <div>
                    <p style="font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 4px;">
                      Patient Name: <span style="color: #ef4444;"><?php echo htmlspecialchars($single_req['patient_name']); ?></span>
                    </p>
                    <p style="font-size: 14px; font-weight: 600; color: #475569;">
                      Hospital: <strong><?php echo htmlspecialchars($single_req['hospital_name']); ?></strong> | Group: <strong style="color: #ef4444;"><?php echo htmlspecialchars($single_req['blood_group']); ?></strong>
                    </p>
                  </div>
                  <a href="delete_request.php?id=<?php echo $single_req['id']; ?>" 
                     onclick="return confirm('আপনার রোগীর কি রক্তের ব্যবস্থা হয়েছে? হ্যাঁ হলে পোস্টটি লাইভ পেজ এবং আপনার প্রোফাইল থেকে চিরতরে ডিলিট করা হবে।')"
                     style="background: #ef4444; color: #fff; text-decoration: none; font-size: 13.5px; font-weight: 700; padding: 12px 22px; border-radius: 12px; box-shadow: 0 5px 15px rgba(239, 68, 68, 0.15); transition: 0.3s; white-space: nowrap;">
                     ✕ Delete Request
                  </a>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div style="background: #f8fafc; border: 1px dashed #cbd5e1; padding: 20px; border-radius: 16px; text-align: center; color: #64748b; font-size: 14px; font-weight: 600;">
              You don't have any active blood requests at the moment.
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>

    </section>
  </main>
  <script>
    const imageUpload = document.getElementById('imageUpload');
    if(imageUpload && !imageUpload.disabled) {
        imageUpload.addEventListener('change', function() {
          const file = this.files[0];
          if (file) {
            const formData = new FormData();
            formData.append('profile_image', file);
            fetch('upload_profile_pic.php', { method: 'POST', body: formData })
            .then(response => response.text())
            .then(text => {
              try {
                const data = JSON.parse(text);
                if (data.success) {
                  alert('Profile picture updated successfully!');
                  window.location.href = window.location.pathname + '?refresh=' + new Date().getTime();
                } else { alert('Upload failed: ' + data.message); }
              } catch(err) { alert('Server Error: ' + text); }
            }).catch(error => { console.error('Error:', error); });
          }
        });
    }
  </script>
</body>
</html>