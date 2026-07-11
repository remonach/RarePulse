<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db_connect.php';

$search_blood = '';
$results = [];


$current_user_city = isset($_SESSION['user_city']) ? mysqli_real_escape_string($conn, $_SESSION['user_city']) : '';

if (isset($_GET['blood_group']) && !empty(trim($_GET['blood_group']))) {
    $search_blood = mysqli_real_escape_string($conn, trim($_GET['blood_group']));
   
    if (!empty($current_user_city)) {
        
        $query = "SELECT * FROM donors WHERE blood_group LIKE '%$search_blood%' 
                  ORDER BY CASE WHEN city LIKE '%$current_user_city%' THEN 0 ELSE 1 END, name ASC";
    } else {
        $query = "SELECT * FROM donors WHERE blood_group LIKE '%$search_blood%' ORDER BY name ASC";
    }
    
    $result = mysqli_query($conn, $query);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $results[] = $row;
        }
    }
} else {
    
    if (!empty($current_user_city)) {
       
        $query = "SELECT * FROM donors ORDER BY CASE WHEN city LIKE '%$current_user_city%' THEN 0 ELSE 1 END, id DESC LIMIT 6";
    } else {
        $query = "SELECT * FROM donors LIMIT 6";
    }
    
    $result = mysqli_query($conn, $query);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $results[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RarePulse - Search Blood</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  
  <style>
    * { 
      margin: 0; 
      padding: 0; 
      box-sizing: border-box; 
      font-family: 'Plus Jakarta Sans', sans-serif; 
    }
    
    body {
      background: radial-gradient(circle at 50% 50%, #fef2f2 0%, #f8fafc 100%);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      overflow-x: hidden;
      color: #0f172a;
    }

    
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
      content: "" !important;
      width: 140px !important;
      display: block !important;
    }
    
    .logo { 
      font-size: 26px; 
      font-weight: 800; 
      color: #fff; 
      letter-spacing: -0.5px; 
      width: 140px !important;  
      text-align: left !important;
    }
    .logo span { color: #ef4444; }
    
    .nav-links {
      display: flex; gap: 10px;
      background: rgba(255, 255, 255, 0.03);
      padding: 6px 14px;
      border-radius: 50px;
      border: 1px solid rgba(255, 255, 255, 0.05);
    }
    
    .nav-links a {
      padding: 10px 24px; text-decoration: none; font-size: 14px;
      transition: all 0.3s ease;
      border-radius: 50px;
    }
    .nav-links a.inactive { color: rgba(255, 255, 255, 0.7); font-weight: 600; }
    .nav-links a.inactive:hover { background: rgba(255, 255, 255, 0.07); color: #fff; }
    .nav-links a.active { color: #fff; background: rgba(255, 255, 255, 0.1); font-weight: 700; border: 1px solid rgba(255, 255, 255, 0.1); }
    
    -
    @media (max-width: 900px) {
      nav { flex-direction: column !important; gap: 15px !important; padding: 15px !important; }
      nav::after { display: none !important; }
      .logo { width: auto !important; text-align: center !important; }
    }

    .search-container {
      max-width: 1200px;
      width: 100%;
      margin: 40px auto;
      padding: 0 30px;
      text-align: center;
    }

    .search-h1 {
      font-size: 36px;
      font-weight: 800;
      color: #1e293b;
      margin-bottom: 25px;
    }
    .search-h1 span { color: #ef4444; }

    .search-form {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 15px;
      max-width: 600px;
      margin: 0 auto 50px auto;
    }

    .search-input {
      flex: 1;
      padding: 16px 25px;
      font-size: 16px;
      font-weight: 600;
      border: 1px solid rgba(15, 23, 42, 0.1);
      border-radius: 16px;
      background: rgba(255, 255, 255, 0.9);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.02);
      outline: none;
      transition: all 0.3s ease;
    }
    .search-input:focus {
      border-color: #ef4444;
      box-shadow: 0 10px 25px rgba(239, 68, 68, 0.08);
      background: #fff;
    }

    .search-btn {
      padding: 16px 35px;
      font-size: 15px;
      font-weight: 700;
      color: #fff;
      background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
      border: none;
      border-radius: 16px;
      cursor: pointer;
      box-shadow: 0 8px 20px rgba(239, 68, 68, 0.2);
      transition: all 0.3s ease;
    }
    .search-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 25px rgba(239, 68, 68, 0.3);
    }

    .donor-grid {
      display: grid;
      grid-template-columns: 1fr; 
      gap: 30px;
      justify-content: center;
      align-items: start;
      max-width: 1200px;
      margin: 0 auto;
      width: 100%;
    }
    
    @media (min-width: 768px) { .donor-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (min-width: 1024px) { .donor-grid { grid-template-columns: repeat(3, 1fr); } }
   
    .donor-card {
      background: rgba(255, 255, 255, 0.75);
      border-radius: 24px;
      border: 1px solid rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      padding: 25px;
      text-align: left;
      box-shadow: 0 20px 45px rgba(15, 23, 42, 0.03);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
      display: flex; 
      gap: 20px;
      align-items: center;
    }
    .donor-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 25px 55px rgba(239, 68, 68, 0.08);
      border-color: rgba(239, 68, 68, 0.2);
    }

    .card-avatar {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background: #e2e8f0;
      border: 2px solid #fff;
      box-shadow: 0 8px 16px rgba(0,0,0,0.05);
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .card-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .donor-info-body { flex: 1; }

    .blood-badge {
      position: absolute;
      top: 25px;
      right: 25px;
      background: #fef2f2;
      color: #ef4444;
      font-size: 22px;
      font-weight: 800;
      padding: 8px 16px;
      border-radius: 14px;
      border: 1px solid rgba(239, 68, 68, 0.15);
    }

    .donor-name {
      font-size: 22px;
      font-weight: 800;
      color: #1e293b;
      margin-bottom: 20px;
      max-width: 70%;
    }

    .info-item {
      display: flex;
      justify-content: space-between;
      margin-bottom: 12px;
      padding-bottom: 8px;
      border-bottom: 1px solid rgba(15, 23, 42, 0.03);
      font-size: 14.5px;
      font-weight: 600;
      color: #475569;
    }
    .info-item span:first-child { color: #06b6d4; font-weight: 700; }
    .info-item span:last-child { color: #1e293b; }

    .no-results { grid-column: 1 / -1; padding: 50px; background: rgba(255, 255, 255, 0.5); border-radius: 24px; text-align: center; font-weight: 700; color: #64748b; }
  </style>
</head>
<body>

  <nav>
    <div class="logo">Rare<span>Pulse</span></div>
    <div class="nav-links">
      <a href="index.html" class="inactive">Home</a>
      <a href="blood_requests.php" class="inactive">Blood Requests</a>
      <a href="contact.php" class="inactive">Contact Support</a>
      <a href="receiver_info.php" class="active">Search Blood</a>
      <a href="profile.php" class="inactive">Profile</a>
      <a href="admin_dashboard.php" class="inactive">Admin</a>
    </div>
  </nav>

  <main class="search-container">
    <h1 class="search-h1">Search <span>Blood Group</span></h1>
    
    <form action="receiver_info.php" method="GET" class="search-form">
      <input type="text" name="blood_group" class="search-input" placeholder="e.g. A+, B+, O-" value="<?php echo htmlspecialchars($search_blood); ?>" required>
      <button type="submit" class="search-btn">Search</button>
    </form>

    <section class="donor-grid">
      <?php if (!empty($results)): ?>
        <?php foreach ($results as $donor): ?>
          
           <a href="./profile.php?id=<?php echo $donor['id']; ?>" style="text-decoration: none; color: inherit; display: block;">
            <div class="donor-card">
              <div class="blood-badge"><?php echo htmlspecialchars($donor['blood_group']); ?></div>
              
              <div class="card-avatar">
                <?php if (!empty($donor['profile_pic']) && $donor['profile_pic'] !== 'default_avatar.svg'): ?>
                  <img src="uploads/<?php echo htmlspecialchars($donor['profile_pic']); ?>" alt="Donor Pic">
                <?php else: ?>
                  <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 80%; height: 80%;">
                    <rect x="20" y="35" width="60" height="45" rx="12" fill="#22c55e"/>
                    <rect x="32" y="20" width="36" height="15" rx="6" fill="#16a34a"/>
                    <circle cx="40" cy="50" r="6" fill="#0f172a"/>
                    <circle cx="60" cy="50" r="6" fill="#0f172a"/>
                    <rect x="35" y="65" width="30" height="6" rx="3" fill="#0f172a"/>
                    <path d="M50 10V20" stroke="#16a34a" stroke-width="4" stroke-linecap="round"/>
                  </svg>
                <?php endif; ?>
              </div>
              
              <div class="donor-info-body">
                <h2 class="donor-name"><?php echo htmlspecialchars($donor['name']); ?></h2>
                
                <div class="info-item">
                  <span>Location:</span>
                  <span><?php echo htmlspecialchars($donor['location'] . ($donor['city'] ? ', ' . $donor['city'] : '')); ?></span>
                </div>
                
                <div class="info-item">
                  <span>Contact:</span>
                  <span><?php echo htmlspecialchars($donor['phone_number']); ?></span>
                </div>
                
                <div class="info-item">
                  <span>Last Donate:</span>
                  <span><?php echo htmlspecialchars($donor['last_donate']); ?></span>
                </div>
                
                <div class="info-item">
                  <span>Total Donate:</span>
                  <span><?php echo htmlspecialchars($donor['total_donate']); ?> times</span>
                </div>
              </div>
            </div>
          </a>

        <?php endforeach; ?>
      <?php else: ?>
        <div class="no-results">No donors found for this blood group.</div>
      <?php endif; ?>
    </section>
  </main>

</body>
</html>