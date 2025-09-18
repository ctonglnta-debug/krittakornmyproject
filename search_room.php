<?php
include('config.php');

header('Content-Type: application/json');

if (isset($_POST['room_number'])) {
    $room_number = $_POST['room_number'];

    $stmt = $conn->prepare("SELECT room_number, room_name, status_room FROM snroom WHERE room_number = ?");
    $stmt->bind_param("s", $room_number);
    $stmt->execute();

    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $room = $result->fetch_assoc();
        echo json_encode(['success' => true, 'room' => $room]);
    } else {
        echo json_encode(['success' => false, 'message' => 'ไม่พบข้อมูลห้อง']);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'ไม่ได้ระบุหมายเลขห้อง']);
}

$conn->close();
?>
