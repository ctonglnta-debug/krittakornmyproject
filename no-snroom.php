<?php
include 'config.php';

// 1. สร้าง array ห้องทั้งหมดตั้งแต่ 221/1 ถึง 221/1344
$all_rooms = [];
for ($i = 1; $i <= 1344; $i++) {
    $all_rooms[] = "221/" . $i;
}

// 2. ดึงห้องที่มีอยู่ในฐานข้อมูล
$existing_rooms = [];
$sql = "SELECT room_number FROM room_info";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $existing_rooms[] = $row['room_number'];
}

// 3. หาเลขห้องที่ยังไม่มีในฐานข้อมูล
$missing_rooms = array_diff($all_rooms, $existing_rooms);
?>

<!-- HTML สำหรับแสดงหมวดหมู่ต่าง ๆ -->

<!-- ... หมวดหมู่อื่น ๆ ... -->

<div class="category" id="no-snroom">
    <h3>ห้องที่ไม่มีข้อมูลผู้อยู่ (<?php echo count($missing_rooms); ?> ห้อง):</h3>
    <ul>
        <?php foreach ($missing_rooms as $room): ?>
            <li><?php echo $room; ?></li>
        <?php endforeach; ?>
    </ul>
</div>
