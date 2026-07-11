<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('db_connect.php');


if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$session_user = $_SESSION['user_id'];

$query = "SELECT role FROM donors WHERE phone_number = '$session_user' OR email = '$session_user'";
$check_admin = mysqli_query($conn, $query);

$is_admin = false;

if ($check_admin && mysqli_num_rows($check_admin) > 0) {
    $user_data = mysqli_fetch_assoc($check_admin);
    if (trim(strtolower($user_data['role'])) === 'admin') {
        $is_admin = true;
    }
}

if (!$is_admin) {
    echo "<script>
        alert('Access Denied! Only admins can view this page.');
        window.location.href='profile.php';
    </script>";
    exit();
}

if (isset($_GET['delete_req'])) {
    $req_id = mysqli_real_escape_string($conn, $_GET['delete_req']);
    mysqli_query($conn, "DELETE FROM blood_requests WHERE id = '$req_id'");
    header("Location: admin_dashboard.php?msg=Request Deleted");
    exit();
}

if (isset($_GET['delete_donor'])) {
    $donor_id = mysqli_real_escape_string($conn, $_GET['delete_donor']);
    mysqli_query($conn, "DELETE FROM donors WHERE id = '$donor_id'");
    header("Location: admin_dashboard.php?msg=Donor Removed");
    exit();
}

if (isset($_GET['delete_msg'])) {
    $msg_id = mysqli_real_escape_string($conn, $_GET['delete_msg']);
    mysqli_query($conn, "DELETE FROM contact_messages WHERE id = '$msg_id'");
    header("Location: admin_dashboard.php?msg=Message Deleted");
    exit();
}

$total_donors = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM donors"))['total'];
$active_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM blood_requests WHERE status='Pending'"))['total'];
$total_messages = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM contact_messages"))['total'];

$donors_list = mysqli_query($conn, "SELECT * FROM donors ORDER BY id DESC");
$requests_list = mysqli_query($conn, "SELECT * FROM blood_requests ORDER BY id DESC");
$messages_list = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RarePulse - Admin Dashboard</title>
  
  <link rel="stylesheet" href="style_admin.css">
  
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

  <nav>
    <div class="logo">Rare<span>Pulse</span> Admin</div>
    <div class="nav-links">
      <a href="index.html">View Site Home</a>
      <a href="blood_requests.php">Blood Requests</a>
    </div>
    <a href="profile.php" class="exit-btn">Exit Admin Dashboard</a>
  </nav>

  <main class="admin-container">
    <h1 class="admin-h1">System Overview</h1>

    <section class="stats-grid">
      <div class="stat-card">
        <h3>Total Registered Donors</h3>
        <p><?php echo $total_donors; ?></p>
      </div>
      <div class="stat-card">
        <h3>Active Blood Requests</h3>
        <p><?php echo $active_requests; ?></p>
      </div>
      <div class="stat-card">
        <h3>Support Messages</h3>
        <p><?php echo $total_messages; ?></p>
      </div>
    </section>

    <section class="section-card">
      <div class="section-title">Manage Live Blood Requests <span style="font-size: 14px; color: #64748b;">Total: <?php echo mysqli_num_rows($requests_list); ?></span></div>
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>Patient</th>
              <th>Blood Group</th>
              <th>Hospital & City</th>
              <th>Required Date</th>
              <th>Contact</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if(mysqli_num_rows($requests_list) > 0): ?>
              <?php while($req = mysqli_fetch_assoc($requests_list)): ?>
                <tr>
                  <td><?php echo htmlspecialchars($req['patient_name']); ?></td>
                  <td><span class="badge badge-blood"><?php echo htmlspecialchars($req['blood_group']); ?></span></td>
                  <td><?php echo htmlspecialchars($req['hospital_name'] . ', ' . $req['city']); ?></td>
                  <td style="color: #ef4444; font-weight: 700;"><?php echo htmlspecialchars($req['needed_date']); ?></td>
                  <td><?php echo htmlspecialchars($req['contact_number']); ?></td>
                  <td>
                    <a href="admin_dashboard.php?delete_req=<?php echo $req['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this emergency request?')">Delete</a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="6" style="text-align: center; color: #64748b;">No blood requests posted yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>

    <section class="section-card">
      <div class="section-title">Manage Registered Users <span style="font-size: 14px; color: #64748b;">Total: <?php echo $total_donors; ?></span></div>
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>Donor Name</th>
              <th>Blood Group</th>
              <th>Phone Number</th>
              <th>Location</th>
              <th>Role</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php while($donor = mysqli_fetch_assoc($donors_list)): ?>
              <tr>
                <td><?php echo htmlspecialchars($donor['name']); ?></td>
                <td><span class="badge badge-blood"><?php echo htmlspecialchars($donor['blood_group']); ?></span></td>
                <td><?php echo htmlspecialchars($donor['phone_number']); ?></td>
                <td><?php echo htmlspecialchars($donor['location']); ?></td>
                <td><span class="badge badge-role"><?php echo htmlspecialchars($donor['role']); ?></span></td>
                <td>
                  <?php if($donor['phone_number'] !== $_SESSION['user_id']): ?>
                    <a href="admin_dashboard.php?delete_donor=<?php echo $donor['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to remove this user from system?')">Remove User</a>
                  <?php else: ?>
                    <span style="color: #64748b; font-size: 13px;">You (Active)</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </section>

    <section class="section-card">
      <div class="section-title">User Messages & Complaints <span style="font-size: 14px; color: #64748b;">Total: <?php echo mysqli_num_rows($messages_list); ?></span></div>
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>User Name</th>
              <th>Contact Info</th>
              <th>Message / Complaint</th>
              <th>Received At</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if(mysqli_num_rows($messages_list) > 0): ?>
              <?php while($msg = mysqli_fetch_assoc($messages_list)): ?>
                <tr>
                  <td><?php echo htmlspecialchars($msg['name']); ?></td>
                  <td style="color: #06b6d4;"><?php echo htmlspecialchars($msg['email_or_phone']); ?></td>
                  <td style="max-width: 400px; font-style: italic; color: #475569;">"<?php echo htmlspecialchars($msg['message']); ?>"</td>
                  <td><?php echo htmlspecialchars($msg['created_at']); ?></td>
                  <td>
                    <a href="admin_dashboard.php?delete_msg=<?php echo $msg['id']; ?>" class="delete-btn" onclick="return confirm('Delete this message?')">Mark Solved</a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="5" style="text-align: center; color: #64748b;"> Inbox clean! No complaints or messages from users.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>

  </main>
</body> 
</html>