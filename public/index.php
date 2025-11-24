<?php
require_once '../config/constants.php';
require_once '../includes/header.php';
?>

<div class="hero">
    <h1><?php echo EVENT_NAME; ?></h1>
    <p>Modern event attendance and feedback management made simple.</p>
</div>

<div class="features">
    <div class="feature-card">
        <h3>Entry Check-In</h3>
        <p>Register your attendance and get your QR code</p>
        <a href="checkin/index.php" class="btn">Check In</a>
    </div>

    <div class="feature-card">
        <h3>Exit Feedback</h3>
        <p>Share your experience and complete your attendance</p>
        <a href="feedback/index.php" class="btn">Give Feedback</a>
    </div>

    <div class="feature-card">
        <h3>Admin Dashboard</h3>
        <p>View real-time statistics and manage your event</p>
        <a href="admin/index.php" class="btn">Admin Login</a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
