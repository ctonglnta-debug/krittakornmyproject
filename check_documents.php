<?php
// เปิด error log สำหรับ debug (แนะนำเปิดเฉพาะในเครื่องพัฒนา)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// การเชื่อมต่อฐานข้อมูล
$conn = new mysqli("localhost", "root", "", "smartniti");
if ($conn->connect_error) {
    die("เชื่อมต่อล้มเหลว: " . $conn->connect_error);
}

// ตรวจสอบว่ามีการส่ง room_number มาหรือไม่
if (!isset($_GET['room_number']) || empty($_GET['room_number'])) {
    echo json_encode(['status' => 'error', 'message' => 'ไม่มีหมายเลขห้อง']);
    exit;
}

$room_number = $_GET['room_number'];

// เตรียมคำสั่ง SQL
$sql = "SELECT * FROM room_info WHERE room_number = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $room_number);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        'status' => 'found',
        'documents' => [
            'ใบเคลม' => (bool)$row['claim_document'],
            'สำเนาบัตรประชาชน' => (bool)$row['id_card_copy'],
            'หน้าสมุดบัญชี' => (bool)$row['bank_book_copy'],
            'โฉนด' => (bool)$row['land_title_deed'],
            'รูปภาพความเสียหาย' => (bool)$row['damage_picture'],
            'ใบเสนอราคา' => (bool)$row['quotation']
        ]
    ]);
} else {
    echo json_encode(['status' => 'not_found']);
}

$stmt->close();
$conn->close();
?>
