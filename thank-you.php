<?php
$name     = $_GET['name'] ?? '';
$email    = $_GET['email'] ?? '';
$mobile   = $_GET['mobile'] ?? '';
$product  = $_GET['product'] ?? '';
$quantity = $_GET['quantity'] ?? '';
$message  = $_GET['message'] ?? '';

// OWNER EMAILS
$owner_cc  = "nidhibhavsar248@gmail.com";
$owner_bcc = "tm.adplusweb@gmail.com";

// Subject
$subject = rawurlencode("Thank you for your inquiry");

// Email body
$body = rawurlencode(
"Hello $name,

Thank you for contacting Kabra Electricals.
We have received your inquiry.

----------------------------
INQUIRY DETAILS
----------------------------
Name: $name
Email: $email
Mobile: $mobile
Product: $product
Quantity: $quantity
Message: $message

Regards,
Kabra Electricals"
);

// mailto link
$mailToLink = "mailto:$email?subject=$subject&cc=$owner_cc&bcc=$owner_bcc&body=$body";
?>


<!DOCTYPE html>
<html>
<head>
  <title>Thank You</title>

  <!-- Auto redirect after 5 seconds -->
  <meta http-equiv="refresh" content="5;url=index.html">

  <style>
    body {
      font-family: Arial, sans-serif;
      text-align: center;
      padding: 60px;
    }
    .btn {
      padding: 12px 25px;
      background: #d62828;
      color: #fff;
      text-decoration: none;
      border-radius: 4px;
      display: inline-block;
      margin-top: 20px;
    }
  </style>
</head>
<body>

  <h2>Thank you for your inquiry</h2>
  <p>Click below to send confirmation email.</p>

  <!-- Manual mailto -->
  <a class="btn" href="<?= $mailToLink ?>">Send Confirmation Email</a>

  <br>
  
  <br>
  <a href="index.php">Back to Home</a>

</body>
</html>
