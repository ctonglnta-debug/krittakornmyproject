<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "smartniti";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("INSERT INTO snroom (room_number) VALUES (?)");

$stmt->bind_param("s", $room_number);

for ($i = 1; $i <= 1344; $i++) {
    $room_number = "221/" . $i;
    
    if ($stmt->execute()) {
        echo "ห้อง $room_number เพิ่มเรียบร้อย<br>";
    } else {
        echo "ไม่สามารถเพิ่มห้อง $room_number: " . $stmt->error . "<br>";
    }
}

$stmt->close();
$conn->close();

echo "เพิ่มข้อมูลห้องทั้งหมดเรียบร้อยแล้ว";
?>
