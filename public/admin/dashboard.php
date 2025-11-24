<?php
require_once '../../includes/auth.php';
require_once '../../config/database.php';
require_once '../../config/constants.php';
require_once '../../includes/header.php';

$db = new Database();
$pdo = $db->getConnection();

// Get statistics
$stats = $pdo->query("
    SELECT
        COUNT(*) as total_attendees,
        SUM(CASE WHEN check_in_time IS NOT NULL THEN 1 ELSE 0 END) as checked_in,
        SUM(CASE WHEN check_out_time IS NOT NULL THEN 1 ELSE 0 END) as checked_out,
        AVG(f.satisfaction) as avg_satisfaction,
        AVG(f.nps_score) as avg_nps
    FROM attendees a
    LEFT JOIN feedback f ON a.id = f.attendee_id
")->fetch(PDO::FETCH_ASSOC);
?>

<h1>Admin Dashboard - <?php echo EVENT_NAME; ?></h1>

<div class="dashboard">
    <div class="stat-card">
        <h3>Total Attendees</h3>
        <div class="stat-number"><?= $stats['total_attendees'] ?></div>
    </div>
    <div class="stat-card">
        <h3>Checked In</h3>
        <div class="stat-number"><?= $stats['checked_in'] ?></div>
    </div>
    <div class="stat-card">
        <h3>Completed Feedback</h3>
        <div class="stat-number"><?= $stats['checked_out'] ?></div>
    </div>
    <div class="stat-card">
        <h3>Avg Satisfaction</h3>
        <div class="stat-number"><?= round($stats['avg_satisfaction'], 1) ?>/5</div>
    </div>
</div>

<button class="export-btn" onclick="exportCSV()">Export to CSV</button>

<script src="../../assets/js/admin.js"></script>
<?php require_once '../../includes/footer.php'; ?>
