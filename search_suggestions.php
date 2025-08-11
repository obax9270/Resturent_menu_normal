<?php
include("db.php");

// استقبال النص المدخل في البحث
$query = isset($_GET['query']) ? trim($_GET['query']) : '';
$lang = isset($_GET['lang']) && $_GET['lang'] == 'en' ? 'en_name' : 'name'; // تحديد اللغة

// التأكد من أن البحث ليس فارغًا
if ($query == '') {
    echo json_encode([]);
    exit;
}

// استخدام `Prepared Statements` لحماية البيانات
$sql = "SELECT id, $lang AS name FROM drinks WHERE $lang LIKE ? LIMIT 5";
$stmt = $connection->prepare($sql);
$searchQuery = "%" . $query . "%";
$stmt->bind_param("s", $searchQuery);
$stmt->execute();
$result = $stmt->get_result();

$suggestions = [];

while ($row = $result->fetch_assoc()) {
    $suggestions[] = $row;
}

// إرسال النتائج بصيغة JSON مع دعم اللغة العربية
echo json_encode($suggestions, JSON_UNESCAPED_UNICODE);

$stmt->close();
$connection->close();
?>
