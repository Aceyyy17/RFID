```php
<?php
$servername = "localhost"; 
$username   = "root";       
$password   = "";           
$dbname     = "rfid_lms";


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name  = $conn->real_escape_string($_POST['first_name']);
    $middle_name = $conn->real_escape_string($_POST['middle_name']);
    $last_name   = $conn->real_escape_string($_POST['last_name']);
    $program     = $conn->real_escape_string($_POST['program']);
    $id_number   = $conn->real_escape_string($_POST['id_number']);
    $password    = $conn->real_escape_string($_POST['password']);

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO students (first_name, middle_name, last_name, program, id_number, password) 
            VALUES ('$first_name', '$middle_name', '$last_name', '$program', '$id_number', '$hashed_password')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Registration successful!'); window.location.href='login.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
```
