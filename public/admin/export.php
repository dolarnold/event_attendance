<?php
require_once '../../includes/auth.php';
require_once '../../config/database.php';

$db = new Database();
$pdo = $db->getConnection();

$stmt = $pdo->query("
    SELECT a.name, a.email, a.category, a.check_in_time, a.check_out_time,
           f.nps_score, f.satisfaction, f.comments
    FROM attendees a
    LEFT JOIN feedback f ON a.id = f.attendee_id
");

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="event_data.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['Name', 'Email', 'Category', 'Check-in', 'Check-out', 'NPS', 'Satisfaction', 'Comments']);

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, $row);
}

fclose($output);
?>
