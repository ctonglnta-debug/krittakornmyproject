<?php
include 'config.php';

$email = $_POST['email'];
$password = $_POST['pswd'];

$sql = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($sql);

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {

        header("Location: smartfile.html");
        exit();
    } else {
        echo "รหัสผ่านไม่ถูกต้อง";
    }
} else {
    echo "ไม่พบบัญชีผู้ใช้นี้";
}

$conn->close();
?>
