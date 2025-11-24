<?php
require_once '../../config/constants.php';
require_once '../../includes/header.php';
?>

<h1><?php echo EVENT_NAME; ?></h1>
<h2>Exit Feedback</h2>

<div id="step1" class="step active">
    <h3>Enter Your QR Code</h3>
    <input type="text" id="qrCode" placeholder="Enter your QR code">
    <button onclick="validateQR()">Validate QR Code</button>
    <div id="qrMessage"></div>
</div>

<div id="step2" class="step">
    <h3>Share Your Experience</h3>
    <form id="feedbackForm">
        <input type="hidden" id="attendeeId" name="attendee_id">

        <div class="form-group">
            <label>NPS Score (0-10):</label>
            <div class="rating" id="npsRating">
                <?php for($i=0; $i<=10; $i++): ?>
                    <div class="rating-item" data-value="<?= $i ?>"><?= $i ?></div>
                <?php endfor; ?>
            </div>
        </div>

        <div class="form-group">
            <label>Comments:</label>
            <textarea name="comments"></textarea>
        </div>

        <button type="submit">Submit Feedback</button>
    </form>
</div>

<div id="step3" class="step">
    <h3>Thank You!</h3>
    <p>Your feedback has been submitted.</p>
</div>

<script src="../../assets/js/feedback.js"></script>
<?php require_once '../../includes/footer.php'; ?>
