<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db_connect.php';
$query = "SELECT * FROM blood_requests WHERE status = 'Pending' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
$requests = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $requests[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RarePulse - Live Blood Requests</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
    body { background: radial-gradient(circle at 50% 50%, #fef2f2 0%, #f8fafc 100%); min-height: 100vh; display: flex; flex-direction: column; color: #0f172a; }
    
    nav { 
      display: flex !important; 
      justify-content: space-between !important; 
      align-items: center !important; 
      padding: 18px 50px; 
      background: rgba(15, 23, 42, 0.95); 
      backdrop-filter: blur(16px); 
      -webkit-backdrop-filter: blur(16px); 
      border-bottom: 2px solid #ef4444; 
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15); 
      position: sticky; 
      top: 0; 
      z-index: 1000; 
    }

    nav::after {
      content: "";
      width: 140px; 
      display: block;
    }

    .logo { 
      font-size: 26px; 
      font-weight: 800; 
      color: #fff; 
      width: 140px; 
      text-align: left !important;
    }
    .logo span { color: #ef4444; }
    
    .nav-links { display: flex; gap: 10px; background: rgba(255, 255, 255, 0.03); padding: 6px 14px; border-radius: 50px; border: 1px solid rgba(255, 255, 255, 0.05); }
    .nav-links a { padding: 10px 24px; text-decoration: none; font-size: 14px; border-radius: 50px; transition: all 0.3s ease; }
    .nav-links a.inactive { color: rgba(255, 255, 255, 0.7); font-weight: 600; }
    .nav-links a.inactive:hover { background: rgba(255, 255, 255, 0.07); color: #fff; }
    .nav-links a.active { color: #fff; background: rgba(255, 255, 255, 0.1); font-weight: 700; border: 1px solid rgba(255, 255, 255, 0.1); }
    
    @media (max-width: 768px) {
      nav { flex-direction: column !important; gap: 15px !important; padding: 15px !important; }
      nav::after { display: none; }
      .logo { width: auto; text-align: center; }
    }

    .req-container { max-width: 1200px; width: 100%; margin: 40px auto; padding: 0 30px; }
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
    .page-title { font-size: 32px; font-weight: 800; color: #1e293b; }
    .page-title span { color: #ef4444; }
    .create-req-btn { padding: 14px 28px; background: #ef4444; color: #fff; font-size: 15px; font-weight: 700; text-decoration: none; border-radius: 16px; box-shadow: 0 10px 25px rgba(239, 68, 68, 0.3); transition: all 0.3s ease; }
    .create-req-btn:hover { transform: translateY(-2px); box-shadow: 0 15px 30px rgba(239, 68, 68, 0.4); }

    .req-grid { display: grid; grid-template-columns: 1fr; gap: 25px; width: 100%; }
    @media (min-width: 768px) { .req-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (min-width: 1024px) { .req-grid { grid-template-columns: repeat(3, 1fr); } }

    .req-card { background: rgba(255, 255, 255, 0.8); border-radius: 24px; border: 1px solid rgba(255, 255, 255, 0.9); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); padding: 25px; position: relative; box-shadow: 0 20px 45px rgba(15, 23, 42, 0.03); transition: all 0.3s ease; display: flex; flex-direction: column; justify-content: space-between; }
    .req-card:hover { transform: translateY(-5px); border-color: rgba(239, 68, 68, 0.3); box-shadow: 0 25px 50px rgba(239, 68, 68, 0.06); }
    
    .blood-drop-badge { position: absolute; top: 20px; right: 20px; background: #fef2f2; border: 1px solid rgba(239, 68, 68, 0.2); width: 55px; height: 55px; border-radius: 16px; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #ef4444; font-size: 18px; font-weight: 800; box-shadow: 0 8px 20px rgba(239, 68, 68, 0.05); }

    .patient-tag { font-size: 13px; font-weight: 700; color: #06b6d4; text-transform: uppercase; margin-bottom: 4px; letter-spacing: 0.5px; }
    .patient-name { font-size: 22px; font-weight: 800; color: #1e293b; margin-bottom: 20px; max-width: 70%; }

    .req-info-row { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; font-size: 14.5px; font-weight: 600; color: #475569; }
    .req-info-row svg { width: 18px; height: 18px; fill: #64748b; flex-shrink: 0; }
    .req-info-row strong { color: #1e293b; font-weight: 700; }

    .msg-box { margin-top: 15px; padding: 12px 16px; background: rgba(15, 23, 42, 0.03); border-radius: 12px; font-size: 13.5px; font-weight: 500; color: #64748b; font-style: italic; border-left: 3px solid #cbd5e1; }

    .call-now-btn { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; margin-top: 25px; padding: 14px; background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #fff; text-decoration: none; font-size: 14.5px; font-weight: 700; border-radius: 14px; transition: all 0.3s ease; box-shadow: 0 8px 20px rgba(0,0,0,0.05); }
    .call-now-btn:hover { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); box-shadow: 0 8px 20px rgba(239, 68, 68, 0.2); transform: scale(1.02); }
    .call-now-btn svg { width: 16px; height: 16px; fill: #fff; }

    .delete-req-btn { display: flex; align-items: center; justify-content: center; gap: 6px; width: 100%; margin-top: 10px; padding: 12px; background: #fef2f2; color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2); text-decoration: none; font-size: 13.5px; font-weight: 700; border-radius: 14px; transition: all 0.3s ease; }
    .delete-req-btn:hover { background: #ef4444; color: #fff; box-shadow: 0 8px 20px rgba(239, 68, 68, 0.15); }
    .delete-req-btn svg { width: 14px; height: 14px; fill: currentColor; }

    .no-req { width: 100%; padding: 60px; background: rgba(255, 255, 255, 0.5); border-radius: 24px; text-align: center; font-weight: 700; color: #64748b; font-size: 16px; border: 1px dashed rgba(0,0,0,0.05); }
  </style>
</head>
<body>

  <nav>
    <div class="logo">Rare<span>Pulse</span></div>
    <div class="nav-links">
      <a href="index.html" class="inactive">Home</a>
      <a href="blood_requests.php" class="active">Blood Requests</a>
      <a href="contact.php" class="inactive">Contact Support</a>
      <a href="receiver_info.php" class="inactive">Search Blood</a>
      <a href="profile.php" class="inactive">Profile</a>
      <a href="admin_dashboard.php" class="inactive">Admin</a>
    </div>
  </nav>

  <main class="req-container">
    <div class="page-header">
      <h1 class="page-title">Live <span>Blood Requests</span></h1>
      <a href="post_request.php" class="create-req-btn">+ Post Request</a>
    </div>

    <section class="req-grid">
      <?php if (!empty($requests)): ?>
        <?php foreach ($requests as $req): ?>
          <div class="req-card">
            <div>
              <div class="blood-drop-badge"><?php echo htmlspecialchars($req['blood_group']); ?></div>
              
              <div class="patient-tag">Patient</div>
              <h2 class="patient-name"><?php echo htmlspecialchars($req['patient_name']); ?></h2>
              
              <div class="req-info-row">
                <svg viewBox="0 0 24 24"><path d="M19 10.5c0 4.14-3.5 8.5-7 11.5-3.5-3-7-7.36-7-11.5a7 7 0 1 1 14 0zM12 2a5 5 0 0 0-5 5c0 2.27 1.94 5.37 5 8.12 3.06-2.75 5-5.85 5-8.12a5 5 0 0 0-5-5z"/></svg>
                <span>Hospital: <strong><?php echo htmlspecialchars($req['hospital_name'] . ', ' . $req['city']); ?></strong></span>
              </div>

              <div class="req-info-row">
                <svg viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20a2 2 0 0 0 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2z"/></svg>
                <span>Date Needed: <strong style="color: #ef4444;"><?php echo htmlspecialchars(date('d M, Y', strtotime($req['needed_date']))); ?></strong></span>
              </div>

              <?php if (!empty($req['additional_msg'])): ?>
                <div class="msg-box">"<?php echo htmlspecialchars($req['additional_msg']); ?>"</div>
              <?php endif; ?>
            </div>

            <div>
              <a href="tel:<?php echo $req['contact_number']; ?>" class="call-now-btn">
                <svg viewBox="0 0 24 24"><path d="M6.62 10.79a15.15 15.15 0 0 0 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
                Call Now
              </a>

              <?php 
              $is_owner = isset($_SESSION['user_id']) && isset($req['email']) && ($_SESSION['user_id'] === $req['email']);
              $is_admin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
              
              
              if ($is_owner || $is_admin || !isset($_SESSION['user_id'])): 
              ?>
                <a href="delete_request.php?id=<?php echo $req['id']; ?>" class="delete-req-btn" onclick="return confirm('আপনার রক্তের ব্যবস্থা কি হয়েছে? হ্যাঁ হলে পোস্টটি লাইভ পেজ থেকে চিরতরে রিমুভ করা হবে।')">
                  <svg viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                  Delete Request
                </a>
              <?php endif; ?>
            </div>

          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="no-req"> Great news! No active blood emergencies at the moment.</div>
      <?php endif; ?>
    </section>
  </main>

</body>
</html>