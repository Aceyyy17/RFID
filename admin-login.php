<?php
session_start();
include("db_connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT user_id, username, password FROM tbl_user WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();  

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
  
        if (password_verify($password, $row['password'])) {
         
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['admin'] = $row['username'];

            echo "<script>
                alert('Login successful!');
                window.location.href='dashboard.php';
            </script>";
            exit();
        } else {
            echo "<script>
                alert('Invalid username or password!');
                window.location.href='admin-login.html';
            </script>";
            exit();
        }
    } else {
        echo "<script>
            alert('Invalid username or password!');
            window.location.href='admin-login.html';
        </script>";
        exit();
    }
}
?>
