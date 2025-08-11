<?php
include("db.php");
session_start();
// الحصول على اللغة من الرابط، الافتراضي "ar"
$lang = isset($_GET['lang']) && $_GET['lang'] == 'en' ? 'en_name' : 'name';

// جلب الأصناف بناءً على اللغة المختارة
$query = "SELECT id, $lang AS name FROM categories";
$result = $connection->query($query);

$categories = [];
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

// إرجاع البيانات بصيغة JSON
echo json_encode($categories);

$connection->close();
?>
