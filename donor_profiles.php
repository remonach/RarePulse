<?php
include 'db_connect.php';
$sql = "SELECT * FROM donors ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RarePulse - Donor Profiles</title>
    <link rel="stylesheet" href="style_donor_list.css">
</head>
<body>

    <div class="header-section">
        <div class="logo">RarePulse</div>
        <div class="title">Donor Profiles</div>
    </div>

    <div class="profiles-container">
        <?php 
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
        ?>
                <div class="profile-card">
                    <img src="https://via.placeholder.com/120" alt="Donor Profile">
                    <div class="info-content">
                        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                        <ul>
                            <li>Blood Group : (<?php echo htmlspecialchars($row['blood_group']); ?>)</li>
                            <li>Age : <?php echo isset($row['age']) ? htmlspecialchars($row['age']) : 'N/A'; ?></li>
                            <li>Location : <?php echo htmlspecialchars($row['city']); ?></li>
                            <li>Number : <?php echo isset($row['phone_number']) ? htmlspecialchars($row['phone_number']) : htmlspecialchars($row['number']); ?></li>
                            <li>Last Donate : <?php echo isset($row['last_donate']) ? htmlspecialchars($row['last_donate']) : 'N/A'; ?></li>
                            <li>Total Donation : <?php echo isset($row['total_donate']) ? htmlspecialchars($row['total_donate']) : '0'; ?></li>
                        </ul>
                    </div>
                </div>
        <?php 
            }
        } else {
            echo "<p>No donors found.</p>";
        }
        ?>
    </div>

    <button class="see-more-btn">see more</button>

    <div class="footer-info">
        www.rarepulse.com<br>
        rarepulse@gmail.com
    </div>

</body>
</html>