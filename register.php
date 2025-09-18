<?php
include 'config.php';

$fullname = $_POST['txt'];
$email = $_POST['email'];
$password = password_hash($_POST['pswd'], PASSWORD_DEFAULT);

$sql = "INSERT INTO users (fullname, email, password) VALUES ('$fullname', '$email', '$password')";

if ($conn->query($sql) === TRUE) {

    header("Location: login.html");
    exit();
} else {
    echo "เกิดข้อผิดพลาด: " . $conn->error;
}

$conn->close();
?>
