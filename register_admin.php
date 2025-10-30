<?php
include("db_connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $username   = trim($_POST['username']);
    $email      = trim($_POST['email']);
    $password   = $_POST['password'];
    $role_id    = isset($_POST['role_id']) ? intval($_POST['role_id']) : 1;
    $status     = isset($_POST['status']) ? $_POST['status'] : 'active';

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT user_id FROM tbl_user WHERE username=? LIMIT 1");
    $check->bind_param("s", $username);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "<script>
            alert('Username already exists!');
            window.location.href='register_admin.html';
        </script>";
        exit();
    }

    $check->close();

    $stmt = $conn->prepare("INSERT INTO tbl_user (role_id, first_name, last_name, username, password, email, status)
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $role_id, $first_name, $last_name, $username, $hashedPassword, $email, $status);

    if ($stmt->execute()) {
        echo "<script>
            alert('Admin registered successfully!');
            window.location.href='admin-login.html';
        </script>";
        exit();
    } else {
        echo "<script>
            alert('Error registering admin: " . $conn->error . "');
            window.location.href='register_admin.html';
        </script>";
        exit();
    }

    $stmt->close();
}
?>
