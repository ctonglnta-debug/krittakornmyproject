<?php
include 'config.php';

if (isset($_POST['room_number'])) {
    $roomNumber = $_POST['room_number'];

    $sql = "UPDATE room_info SET insurance_submitted = 1 WHERE room_number = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $roomNumber);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'เกิดข้อผิดพลาดในการอัปเดต: ' . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'ข้อมูลไม่ครบ']);
}
?>