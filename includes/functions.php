<?php
function generateQRCode() {
    return uniqid('GATUNDU_');
}

function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
?>
