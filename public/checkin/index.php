<?php
require_once '../../config/database.php';
require_once '../../config/constants.php';
require_once '../../includes/header.php';
?>

<h1><?php echo EVENT_NAME; ?></h1>
<h2>Entry Check-In</h2>

<form id="checkinForm">
    <div class="form-group">
        <label>Full Name:</label>
        <input type="text" name="name" required>
    </div>

    <div class="form-group">
        <label>Email:</label>
        <input type="email" name="email">
    </div>

    <div class="form-group">
        <label>Phone:</label>
        <input type="tel" name="phone">
    </div>

    <div class="form-group">
        <label>Category:</label>
        <select name="category" required>
            <?php foreach($CATEGORIES as $value => $label): ?>
                <option value="<?php echo $value; ?>"><?php echo $label; ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit">Check In & Generate QR Code</button>
</form>

<div id="qrResult" style="display: none;">
    <div class="qr-code">
        <h3>Your Attendance QR Code</h3>
        <div id="qrDisplay">
            <!-- QR Image will appear here -->
        </div>
        <div id="qrText" style="margin-top: 10px; font-family: monospace;"></div>
        <p>Show this QR code when leaving the event to provide feedback</p>

        <div style="margin-top: 20px;">
            <button onclick="printQRCode()">Print QR Code</button>
            <button onclick="downloadQRCode()">Download QR Code</button>
        </div>
    </div>
</div>

<style>
.qr-code {
    text-align: center;
    margin: 20px 0;
    padding: 20px;
    border: 2px dashed #007cba;
    border-radius: 10px;
    background: #f9f9f9;
}

.qr-image {
    max-width: 200px;
    height: auto;
    border: 1px solid #ddd;
    padding: 10px;
    background: white;
}
</style>

<script src="../../assets/js/checkin.js"></script>
<?php require_once '../../includes/footer.php'; ?>
