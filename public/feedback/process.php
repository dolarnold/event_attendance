<?php
require_once '../../config/database.php';

if ($_POST['action'] == 'validate_qr') {
    $db = new Database();
    $pdo = $db->getConnection();

    $stmt = $pdo->prepare("SELECT * FROM attendees WHERE qr_code = ? AND check_out_time IS NULL");
    $stmt->execute([$_POST['qr_code']]);
    $attendee = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($attendee) {
        echo json_encode(['valid' => true, 'attendee' => $attendee]);
    } else {
        echo json_encode(['valid' => false, 'message' => 'Invalid QR code']);
    }
    exit;
}

if ($_POST['action'] == 'submit_feedback') {
    $db = new Database();
    $pdo = $db->getConnection();

    $stmt = $pdo->prepare("
        INSERT INTO feedback (attendee_id, nps_score, satisfaction, comments)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([
        $_POST['attendee_id'],
        $_POST['nps_score'],
        $_POST['satisfaction'],
        $_POST['comments']
    ]);

    $stmt = $pdo->prepare("UPDATE attendees SET check_out_time = NOW() WHERE id = ?");
    $stmt->execute([$_POST['attendee_id']]);

    echo json_encode(['success' => true]);
    exit;
}
?>
