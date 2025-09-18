<?php
include 'config.php';

$room = $_GET['room'];

$sql = "SELECT r.*, s.room_name, s.status_room
        FROM room_info r
        LEFT JOIN snroom s ON r.room_number = s.room_number
        WHERE r.room_number = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $room);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>รายละเอียดห้อง <?php echo $data['room_number']; ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body { font-family: sans-serif; padding: 20px; }
    .info-box { border: 1px solid #ccc; padding: 20px; max-width: 500px; margin: auto; }
    h2 { text-align: center; }
  </style>
</head>
<body>
  <div class="info-box">
    <h2>รายละเอียดห้อง <?php echo $data['room_number']; ?></h2>
    <p><strong>ชื่อผู้อยู่:</strong> <?php echo $data['room_name']; ?></p>
    <p><strong>สถานะ:</strong> <?php echo $data['status_room']; ?></p>
    <p><strong>ใบเคลม:</strong> <?php echo $data['claim_document'] ? '✓' : '✗'; ?></p>
    <p><strong>สำเนาบัตรประชาชน:</strong> <?php echo $data['id_card_copy'] ? '✓' : '✗'; ?></p>
    <p><strong>หน้าสมุดบัญชี:</strong> <?php echo $data['bank_book_copy'] ? '✓' : '✗'; ?></p>
    <p><strong>โฉนด:</strong> <?php echo $data['land_title_deed'] ? '✓' : '✗'; ?></p>
    <p><strong>รูปภาพความเสียหาย:</strong> <?php echo $data['damage_picture'] ? '✓' : '✗'; ?></p>
    <p><strong>ใบเสนอราคา:</strong> <?php echo $data['quotation'] ? '✓' : '✗'; ?></p>
    <p><strong>เวลาที่เพิ่ม:</strong> <?php echo $data['timestamp']; ?></p>
    <br>
    <a href="allsmartfile.html">← กลับหน้าหลัก</a>
  </div>
</body>
</html>
