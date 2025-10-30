```php
<?php
session_start();

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "rfid_lms";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_number = $conn->real_escape_string($_POST['id_number']);
    $password  = $conn->real_escape_string($_POST['password']);

    $sql = "SELECT * FROM users WHERE id_number='$id_number' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['id_number'] = $user['id_number'];
            $_SESSION['name'] = $user['first_name'] . " " . $user['last_name'];
            
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "No user found with that ID number!";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Student Login</title>
  <link rel="stylesheet" href="login.css">
</head>
<body>
  <div class="login-container">
    <h2>Student Login</h2>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST" action="">
      <input type="text" name="id_number" placeholder="ID Number" required><br>
      <input type="password" name="password" placeholder="Password" required><br>
      <button type="submit">Login</button>
    </form>
    <?php if (isset($_GET['registered'])) echo "<p style='color:green;'>Registration successful! Please log in.</p>"; ?>
  </div>
</body>
</html>
```
