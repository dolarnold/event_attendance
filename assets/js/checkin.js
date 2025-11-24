document.getElementById('checkinForm').addEventListener('submit', function(e) {
    e.preventDefault();

    // Show loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.textContent = 'Generating QR Code...';
    submitBtn.disabled = true;

    fetch('process.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'action=checkin&' + new URLSearchParams(new FormData(this))
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Display QR code image
            if (data.qr_image) {
                document.getElementById('qrDisplay').innerHTML =
                    `<img src="${data.qr_image}" alt="QR Code" class="qr-image">`;
            } else {
                // Fallback to text if image generation fails
                document.getElementById('qrDisplay').innerHTML =
                    `<div style="font-family: monospace; font-size: 16px; padding: 20px; background: white; border: 1px solid #ddd;">${data.qr_code}</div>`;
            }

            // Display QR code text
            document.getElementById('qrText').textContent = `Code: ${data.qr_code}`;

            // Show QR result section
            document.getElementById('qrResult').style.display = 'block';

            // Scroll to QR code
            document.getElementById('qrResult').scrollIntoView({ behavior: 'smooth' });

            // Reset form
            document.getElementById('checkinForm').reset();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error generating QR code. Please try again.');
    })
    .finally(() => {
        submitBtn.textContent = 'Check In & Generate QR Code';
        submitBtn.disabled = false;
    });
});

function printQRCode() {
    const qrContent = document.getElementById('qrResult').innerHTML;
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
            <head>
                <title>Print QR Code</title>
                <style>
                    body { font-family: Arial, sans-serif; text-align: center; padding: 20px; }
                    .qr-image { max-width: 300px; height: auto; }
                </style>
            </head>
            <body>
                <h2>${document.title}</h2>
                ${qrContent}
            </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
}

function downloadQRCode() {
    const qrImage = document.querySelector('.qr-image');
    if (qrImage) {
        const link = document.createElement('a');
        link.download = 'gatundu-qr-code.png';
        link.href = qrImage.src;
        link.click();
    }
}
