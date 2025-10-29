<!DOCTYPE html>
<html>
<head>
    <title>QR Code Generated</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="generate.css">
</head>
<body>
    <div class="page-wrap">
        <div class="box">
            <?php
            require 'phpqrcode/qrlib.php';

            $username = $_POST['username'];
            $email = $_POST['email'];

            $data = "Username: $username\r\nEmail: $email";

            QRcode::png($data, "qrcode.png");

            echo "<h3>Scan the QR Code</h3>";
            echo "<img src='qrcode.png' alt='QR Code'>";
            ?>
            <a class="btn" href="index.html">Go Back</a>
        </div>
    </div>
</body>
</html>
