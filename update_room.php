<?php
include('config.php');

header('Content-Type: application/json');

// ตรวจสอบว่าได้รับข้อมูลจากฟอร์มหรือไม่
if (isset($_POST['room_number']) && isset($_POST['room_name']) && isset($_POST['status_room'])) {
    $room_number = $_POST['room_number'];
    $room_name = $_POST['room_name'];
    $status_room = $_POST['status_room'];

    // เตรียมคำสั่ง SQL สำหรับการอัพเดตข้อมูลห้อง
    $stmt = $conn->prepare("UPDATE snroom SET room_name = ?, status_room = ? WHERE room_number = ?");
    
    // ผูกตัวแปรกับคำสั่ง SQL
    $stmt->bind_param("sss", $room_name, $status_room, $room_number); // "sss" หมายถึง string 3 ตัว

    // ทำการ execute คำสั่ง SQL
    if ($stmt->execute()) {
        // ส่งผลลัพธ์เป็น JSON เมื่ออัพเดตสำเร็จ
        echo json_encode(['success' => true, 'message' => 'อัพเดตข้อมูลห้องสำเร็จ']);
    } else {
        // ส่งผลลัพธ์เป็น JSON เมื่อเกิดข้อผิดพลาด
        echo json_encode(['success' => false, 'message' => 'เกิดข้อผิดพลาดในการอัพเดตข้อมูล']);
    }

    // ปิดการเชื่อมต่อ statement
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'ข้อมูลไม่ครบถ้วน']);
}

$conn->close();
?>
