<?php
// ตั้งค่าการเชื่อมต่อฐานข้อมูล
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "smartniti";

// เชื่อมต่อกับฐานข้อมูล
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("การเชื่อมต่อล้มเหลว: " . $conn->connect_error);
}

// ตรวจสอบว่ามีข้อมูลจากฟอร์มส่งมาหรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // รับข้อมูลจากฟอร์ม
    $room_number = $_POST['room_number'];
    $claim_document = isset($_POST['claim_document']) ? 1 : 0;
    $id_card_copy = isset($_POST['id_card_copy']) ? 1 : 0;
    $bank_book_copy = isset($_POST['bank_book_copy']) ? 1 : 0;
    $land_title_deed = isset($_POST['land_title_deed']) ? 1 : 0;
    $damage_picture = isset($_POST['damage_picture']) ? 1 : 0;
    $quotation = isset($_POST['quotation']) ? 1 : 0;

    // ตรวจสอบข้อมูลที่รับมาจากฟอร์ม
    if (empty($room_number)) {
        die("กรุณากรอกหมายเลขห้อง");
    }

    // สร้างคำสั่ง SQL สำหรับการเพิ่มข้อมูล
    $sql = "INSERT INTO room_info (room_number, claim_document, id_card_copy, bank_book_copy, land_title_deed, damage_picture, quotation)
            VALUES ('$room_number', $claim_document, $id_card_copy, $bank_book_copy, $land_title_deed, $damage_picture, $quotation)";

    // บันทึกข้อมูลลงในฐานข้อมูล
    if ($conn->query($sql) === TRUE) {
        // เปลี่ยนเส้นทางไปที่ smartfile.html พร้อมกับ query string
        header("Location: smartfile.html?room_number=$room_number&status=success");
        exit(); // หยุดการทำงานของสคริปต์ที่เหลือ
    } else {
        echo "เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . $conn->error;
    }
}

// ปิดการเชื่อมต่อฐานข้อมูล
$conn->close();
?>
