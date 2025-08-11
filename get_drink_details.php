<?php
include("db.php");

$drink_id = intval($_GET['id']);
$language = $_GET['lang'];

// تحديد العمود المناسب للاسم بناءً على اللغة المختارة
$name_column = ($language === 'ar') ? 'name' : 'en_name';

// جلب بيانات المشروب مع الاسم بناءً على اللغة
$sql = "SELECT id, $name_column AS name, price, image, category_id FROM drinks WHERE id = $drink_id";
$result = $connection->query($sql);
$drink = $result->fetch_assoc();

// جلب الأحجام والقطع من `drink_sizes` بناءً على اللغة
$sizes_sql = "SELECT size_name, price FROM drink_sizes WHERE drink_id = $drink_id ORDER BY price ASC";
$sizes_result = $connection->query($sizes_sql);

$drink['sizes'] = [];
while ($row = $sizes_result->fetch_assoc()) {
    $drink['sizes'][] = $row;
}

// إرجاع البيانات بصيغة JSON
echo json_encode($drink, JSON_UNESCAPED_UNICODE);
?>
