<?php
session_start();
include("../config/db.php");

// If admin is already logged in, redirect to dashboard
if(isset($_SESSION['admin'])){
    header("Location: dashboard.php");
    exit();
}

$error = "";

if(isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Use hashed password if applicable
    $query = mysqli_query($conn, 
        "SELECT * FROM admins 
         WHERE username='$username' 
         AND password='$password'");

    if(mysqli_num_rows($query) > 0) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #eef2f7;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin:0;
        }

        .login-container {
            background: #ffffff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 400px;
            max-width: 90%;
            box-sizing: border-box;
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #111827;
        }

        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: #fff;
            font-weight: 600;
            border-radius: 8px;
            border: none;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #1e40af;
        }

        .error-message {
            color: #dc3545;
            text-align: center;
            margin-bottom: 15px;
        }

        .footer-text {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #6b7280;
        }

        /* Responsive for Mobile */
        @media(max-width:576px){
            .login-container {
                padding: 30px 20px;
            }

            .login-container h2 {
                font-size: 22px;
            }

            .form-control {
                font-size: 13px;
                padding: 10px 12px;
            }

            .btn-login {
                padding: 10px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Admin Login</h2>

    <?php if($error != ""): ?>
        <div class="error-message"><?= $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" class="form-control" placeholder="Username" required>
        <input type="password" name="password" class="form-control" placeholder="Password" required>
        <button type="submit" name="login" class="btn-login">Login</button>
    </form>

    <div class="footer-text">
        &copy; <?= date('Y'); ?> Your Website. All rights reserved.
    </div>
</div>

</body>
</html>