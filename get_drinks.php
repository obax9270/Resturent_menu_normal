<?php
include("db.php");
session_start();
// استقبال التصنيف واللغة من الرابط
$category_id = intval($_GET['category_id']);
$lang = isset($_GET['lang']) && $_GET['lang'] == 'en' ? 'en_name' : 'name';

// جلب المشروبات بناءً على اللغة المختارة
$query = "SELECT id, $lang AS name, image, price FROM drinks WHERE category_id = $category_id";
$result = $connection->query($query);

$drinks = [];
while ($row = $result->fetch_assoc()) {
    $drinks[] = $row;
}

echo json_encode($drinks);
$connection->close();
?>
