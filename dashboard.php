<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin-login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6fa;
        }
        .header {
            background: #2c3e50;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 22px;
        }
        .sidebar {
            height: 100%;
            width: 220px;
            position: fixed;
            top: 0;
            left: 0;
            background: #34495e;
            padding-top: 20px;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 12px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background: #1abc9c;
        }
        .content {
            margin-left: 240px;
            padding: 20px;
        }
        .logout {
            float: right;
            background: #e74c3c;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 4px;
        }
        .logout:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>

    <div class="header">
        Admin Dashboard
        <a href="logout.php" class="logout">Logout</a>
    </div>

    <div class="sidebar">
        <a href="#">🏠 Home</a>
        <a href="#">📋 Reports</a>
        <a href="#">👤 Manage Users</a>
        <a href="#">⚙️ Settings</a>
    </div>

    <div class="content">
        <h2>Welcome, <?php echo $_SESSION['admin']; ?>!</h2>
        <p>This is your admin dashboard. HUHUHUHUHU TABANG!</p>
    </div>

</body>
</html>
