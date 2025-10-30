```php
<?php
session_start();

if (!isset($_SESSION['id_number'])) {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "rfid_lms";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id_number = $_SESSION['id_number'];
$sql = "SELECT first_name, middle_name, last_name, program, id_number FROM users WHERE id_number='$id_number'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Dashboard</title>
  <style>
    body {
      margin: 0;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f7f9;
      color: #333;
    }
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 230px;
      height: 100%;
      background: #1a73e8;
      padding: 20px;
      box-sizing: border-box;
      color: #fff;
    }
    .sidebar h2 {
      text-align: center;
      margin-bottom: 30px;
    }
    .sidebar a {
      display: block;
      padding: 12px 15px;
      color: #fff;
      text-decoration: none;
      border-radius: 6px;
      margin-bottom: 10px;
      transition: background 0.3s;
    }
    .sidebar a:hover {
      background: rgba(255, 255, 255, 0.2);
    }
    .main-content {
      margin-left: 250px;
      padding: 20px;
    }
    .card {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      margin-bottom: 20px;
    }
    .card h3 {
      margin-top: 0;
    }
    .profile {
      display: flex;
      align-items: center;
      gap: 15px;
    }
    .profile img {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      border: 3px solid #1a73e8;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <h2>📚 Library</h2>
    <a href="#">Dashboard</a>
    <a href="#">My Books</a>
    <a href="#">Borrowed</a>
    <a href="#">History</a>
    <a href="#">Account</a>
    <a href="logout.php">Logout</a>
  </div>

  <div class="main-content">
    <div class="card profile">
      <img src="SCClogo.png" alt="Profile">
      <div>
        <h3><?php echo $user['first_name']." ".$user['last_name']; ?></h3>
        <p><b>Program:</b> <?php echo $user['program']; ?></p>
        <p><b>ID:</b> <?php echo $user['id_number']; ?></p>
      </div>
    </div>

    <div class="card">
      <h3>Welcome to the Library Dashboard!</h3>
      <p>Here you can browse available books, check your borrowed history, and manage your student account.</p>
    </div>

    <div class="card">
      <h3>📖 Latest Announcements</h3>
      <ul>
        <li>New books have been added this week!</li>
        <li>Return deadline reminder: October 15, 2025</li>
        <li>Library will be closed on holidays.</li>
      </ul>
    </div>
  </div>
</body>
</html>
```
