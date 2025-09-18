<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ประวัติการส่งข้อมูล</title>
    <link rel="icon" href="smart-logo.png" type="image/png" />
</head>
<body>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "smartniti";

$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
}

// ถ้ามี action=download จะดาวน์โหลดไฟล์ CSV
if (isset($_GET['action']) && $_GET['action'] === 'download') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="export_data.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['ห้อง', 'ชื่อผู้อยู่', 'สถานะ', 'ใบเคลม', 'บัตรประชาชน', 'สมุดบัญชี', 'โฉนด', 'รูปความเสียหาย', 'ใบเสนอราคา', 'เวลาส่ง', 'สถานะ','หมายเหตุ']);

    $sql = "
    SELECT ri.room_number, ri.claim_document, ri.id_card_copy, ri.bank_book_copy, ri.land_title_deed, ri.damage_picture, ri.quotation, ri.timestamp, ri.insurance_submitted, sn.room_name, sn.status_room
    FROM room_info AS ri
    LEFT JOIN snroom AS sn ON ri.room_number = sn.room_number
    INNER JOIN (
        SELECT room_number, MAX(timestamp) AS latest
        FROM room_info
        GROUP BY room_number
    ) AS recent ON ri.room_number = recent.room_number AND ri.timestamp = recent.latest
    ORDER BY CAST(SUBSTRING_INDEX(ri.room_number, '/', -1) AS UNSIGNED) ASC
    ";

    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
        $documents_complete = (
            !empty($row['claim_document']) &&
            !empty($row['id_card_copy']) &&
            !empty($row['bank_book_copy']) &&
            !empty($row['land_title_deed']) &&
            !empty($row['damage_picture']) &&
            !empty($row['quotation'])
        );

        $insurance_status = '';
        if ($documents_complete) {
            $insurance_status = $row['insurance_submitted'] ? 'ส่งแล้ว' : 'รอส่ง';
        }

        fputcsv($output, [
            $row['room_number'],
            $row['room_name'] ?? '',
            $row['status_room'] ?? '',
            $row['claim_document'] ? '✅' : '',
            $row['id_card_copy'] ? '✅' : '',
            $row['bank_book_copy'] ? '✅' : '',
            $row['land_title_deed'] ? '✅' : '',
            $row['damage_picture'] ? '✅' : '',
            $row['quotation'] ? '✅' : '',
            $row['timestamp'],
            $insurance_status
        ]);
    }

    fclose($output);
    exit();
}

// แสดงหน้าเว็บ
$room_number_search = $_GET['room_number'] ?? '';
$filter = $_GET['filter'] ?? 'all';

// ฟอร์มค้นหา
echo "<form method='get' style='margin-bottom: 20px;'>
        <label for='room_number'>ค้นหาหมายเลขห้อง:</label>
        <input type='text' name='room_number' id='room_number' value='" . htmlspecialchars($room_number_search) . "'>
        <button type='submit'>ค้นหา</button>
        <a href='" . $_SERVER['PHP_SELF'] . "'><button type='button'>แสดงทั้งหมด</button></a>
        <a href='?action=download' style='margin-left: 10px;'><button type='button'>ดาวน์โหลดข้อมูลทั้งหมด</button></a>
      </form>";

// ฟิลเตอร์
$filters = [
    'all' => 'ทั้งหมด',
    'complete' => 'เอกสารครบถ้วน',
    'missing_quotation' => 'ขาดใบเสนอราคา',
    'missing_damage' => 'ขาดรูปภาพความเสียหาย',
    'missing_both' => 'ขาดรูปภาพความเสียหาย & ใบเสนอราคา',
    'others' => 'อื่นๆ',
    'no-snroom' => 'ห้องที่ไม่มีข้อมูลผู้อยู่'
];


echo "<div style='margin-bottom: 15px;'>";
foreach ($filters as $key => $label) {
    $active = ($filter == $key) ? "style='font-weight: bold; color: blue;'" : "";

    // ถ้าเป็น no-snroom ให้ลิงก์ไปหน้าอื่น
    if ($key === 'no-snroom') {
        echo "<a href='no-snroom.php' $active>$label</a> &nbsp; ";
    } else {
        echo "<a href='?filter=$key' $active>$label</a> &nbsp; ";
    }
}
echo "</div>";


// SQL query
if (!empty($room_number_search)) {
    $sql = "
        SELECT ri.room_number, ri.claim_document, ri.id_card_copy, ri.bank_book_copy, ri.land_title_deed, ri.damage_picture, ri.quotation, ri.timestamp, sn.room_name, sn.status_room, ri.insurance_submitted
        FROM room_info AS ri
        LEFT JOIN snroom AS sn ON ri.room_number = sn.room_number
        WHERE ri.room_number = ?
        ORDER BY ri.timestamp DESC
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $room_number_search);
} else {
    $sql = "
        SELECT ri.room_number, ri.claim_document, ri.id_card_copy, ri.bank_book_copy, ri.land_title_deed, ri.damage_picture, ri.quotation, ri.timestamp, ri.insurance_submitted, sn.room_name, sn.status_room
        FROM room_info AS ri
        LEFT JOIN snroom AS sn ON ri.room_number = sn.room_number
        INNER JOIN (
            SELECT room_number, MAX(timestamp) AS latest
            FROM room_info
            GROUP BY room_number
        ) AS recent ON ri.room_number = recent.room_number AND ri.timestamp = recent.latest
        ORDER BY CAST(SUBSTRING_INDEX(ri.room_number, '/', -1) AS UNSIGNED) ASC
    ";
    $stmt = $conn->prepare($sql);
}

$stmt->execute();
$result = $stmt->get_result();

$count = 0;

if ($result->num_rows > 0) {
    echo "<h2>ประวัติการส่งข้อมูล</h2>";
    echo "<table border='1' cellpadding='8' cellspacing='0'>";
    echo "<tr>
            <th>ห้อง</th>
            <th>ชื่อผู้อยู่</th>
            <th>สถานะ</th>
            <th>ใบเคลม</th>
            <th>บัตรประชาชน</th>
            <th>สมุดบัญชี</th>
            <th>โฉนด</th>
            <th>รูปความเสียหาย</th>
            <th>ใบเสนอราคา</th>
            <th>เวลาส่ง</th>
            <th>สถานะ</th>
            <th>หมายเหตุ</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        $documents_complete = (
            !empty($row['claim_document']) &&
            !empty($row['id_card_copy']) &&
            !empty($row['bank_book_copy']) &&
            !empty($row['land_title_deed']) &&
            !empty($row['damage_picture']) &&
            !empty($row['quotation'])
        );

        $missing = [];
        if (!$row['claim_document']) $missing[] = 'ใบเคลม';
        if (!$row['id_card_copy']) $missing[] = 'บัตรประชาชน';
        if (!$row['bank_book_copy']) $missing[] = 'สมุดบัญชี';
        if (!$row['land_title_deed']) $missing[] = 'โฉนด';
        if (!$row['damage_picture']) $missing[] = 'รูปความเสียหาย';
        if (!$row['quotation']) $missing[] = 'ใบเสนอราคา';

        $missing_count = count($missing);
        $show = false;

        switch ($filter) {
            case 'complete':
                $show = ($missing_count === 0);
                break;
            case 'missing_quotation':
                $show = ($missing_count === 1 && in_array('ใบเสนอราคา', $missing));
                break;
            case 'missing_damage':
                $show = ($missing_count === 1 && in_array('รูปความเสียหาย', $missing));
                break;
            case 'missing_both':
                $show = ($missing_count === 2 && in_array('รูปความเสียหาย', $missing) && in_array('ใบเสนอราคา', $missing));
                break;
            case 'others':
                $has_other = array_intersect($missing, ['ใบเคลม', 'บัตรประชาชน', 'สมุดบัญชี', 'โฉนด']);
                $show = (!empty($has_other) || $missing_count > 3);
                break;
            case 'all':
            default:
                $show = true;
        }

        if ($show) {
            $count++;
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['room_number']) . "</td>";
            echo "<td>" . htmlspecialchars($row['room_name'] ?? '-') . "</td>";
            echo "<td>" . htmlspecialchars($row['status_room'] ?? '-') . "</td>";
            echo "<td>" . ($row['claim_document'] ? '✅' : '') . "</td>";
            echo "<td>" . ($row['id_card_copy'] ? '✅' : '') . "</td>";
            echo "<td>" . ($row['bank_book_copy'] ? '✅' : '') . "</td>";
            echo "<td>" . ($row['land_title_deed'] ? '✅' : '') . "</td>";
            echo "<td>" . ($row['damage_picture'] ? '✅' : '') . "</td>";
            echo "<td>" . ($row['quotation'] ? '✅' : '') . "</td>";
            echo "<td>" . htmlspecialchars($row['timestamp']) . "</td>";
            echo "<td>" . ($documents_complete ? ($row['insurance_submitted'] ? '🟩' : '🟨') : '🟥') . "</td>";
            echo "<td>";
            if (!$documents_complete) {
                echo "<span style='color: red;'>ขาดเอกสาร: " . implode(", ", $missing) . "</span>";
            } else {
                echo "ดำเนินการส่งแล้ว";
            }
            echo "</td>";
            echo "</tr>";
        }
    }
    echo "</table>";
    echo "<p>แสดงทั้งหมด $count รายการ</p>";
} else {
    echo "<p>ไม่พบข้อมูล</p>";
}

$conn->close();
?>

</body>
</html>
