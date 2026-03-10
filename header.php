<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background:#f4f6f9;
        }

        .sidebar {
            width:250px;
            height:100vh;
            position:fixed;
            background:#111827;
            padding-top:20px;
        }

        .sidebar a {
            display:block;
            padding:12px 20px;
            color:#cbd5e1;
            text-decoration:none;
        }

        .sidebar a:hover {
            background:#1f2937;
            color:white;
        }

        .content {
            margin-left:250px;
            padding:30px;
        }

        .topbar {
            height:60px;
            background:white;
            box-shadow:0 2px 5px rgba(0,0,0,0.1);
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:0 20px;
        }

        .card-dashboard {
            border:none;
            border-radius:12px;
            transition:0.3s;
            cursor:pointer;
        }

        .card-dashboard:hover {
            transform:translateY(-5px);
        }
    </style>
</head>

<body>

<?php include("sidebar.php"); ?>

<div class="content">

    <div class="topbar mb-4">
        <h5 class="mb-0">Welcome Admin</h5>
        <a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
    </div>
