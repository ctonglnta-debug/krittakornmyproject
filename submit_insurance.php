<?php
$room_number = $_POST['room_number'] ?? '';

$conn = new mysqli("localhost", "root", "", "smartniti");
$conn->set_charset("utf8");

if (!$conn || $conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว");
}

// อัปเดตเฉพาะรายการล่าสุดของห้องนั้น
$sql = "UPDATE room_info 
SET insurance_submitted = 1 
WHERE room_number = ? 
AND timestamp = (SELECT MAX(timestamp) FROM room_info WHERE room_number = ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $room_number, $room_number);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "success";
} else {
    echo "fail";
}
$conn->close();
?>
