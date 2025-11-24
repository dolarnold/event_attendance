<?php
require_once '../../config/database.php';

if ($_POST['action'] == 'checkin') {
    $db = new Database();
    $pdo = $db->getConnection();

    // Generate unique QR code
    $qr_code = uniqid('GATUNDU_');

    $stmt = $pdo->prepare("
        INSERT INTO attendees (event_id, name, email, phone, category, qr_code, check_in_time)
        VALUES (?, ?, ?, ?, ?, ?, NOW())
    ");

    $stmt->execute([
        1, // Default event ID
        $_POST['name'],
        $_POST['email'] ?? '',
        $_POST['phone'] ?? '',
        $_POST['category'],
        $qr_code
    ]);

    $attendee_id = $pdo->lastInsertId();

    // Generate QR code image
    $qrImageData = generateQRCodeImage($qr_code);

    echo json_encode([
        'success' => true,
        'qr_code' => $qr_code,
        'qr_image' => $qrImageData,
        'attendee_id' => $attendee_id
    ]);
}

function generateQRCodeImage($data) {
    // Method 1: Using Endroid QR Code (if installed via composer)
    if (file_exists('../../vendor/autoload.php')) {
        require_once '../../vendor/autoload.php';

        $qrCode = \Endroid\QrCode\Builder\Builder::create()
            ->data($data)
            ->size(200)
            ->margin(10)
            ->build();

        return $qrCode->getDataUri();
    }

    // Method 2: Using Google Charts API (no installation required)
    $url = "https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl=" . urlencode($data) . "&choe=UTF-8";
    return $url;
}
?>
