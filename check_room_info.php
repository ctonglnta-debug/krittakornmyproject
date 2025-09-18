<?php
include 'config.php';

$room_number = $_POST['room_number'];

$sql = "SELECT * FROM room_info WHERE room_number = ? ORDER BY id DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $room_number);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode([
        'success' => true,
        'data' => [
            'id' => intval($row['id']),
            'room_number' => $row['room_number'],
            'claim_document' => intval($row['claim_document']),
            'id_card_copy' => intval($row['id_card_copy']),
            'bank_book_copy' => intval($row['bank_book_copy']),
            'land_title_deed' => intval($row['land_title_deed']),
            'damage_picture' => intval($row['damage_picture']),
            'quotation' => intval($row['quotation']),
        ]
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'ไม่พบข้อมูล'
    ]);
}

$conn->close();
?>
