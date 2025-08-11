<?php
include("db.php");

// استقبال اللغة وتحديد العمود المناسب
$lang = isset($_GET['lang']) && $_GET['lang'] == 'en' ? 'en_name' : 'name';

// استعلام لجلب جميع الأصناف مع تحديد العمود الصحيح حسب اللغة
$query = "SELECT id, $lang AS name FROM categories";
$result = $connection->query($query);

// تحويل النتائج إلى مصفوفة
$categories = [];

while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

// إرجاع النتائج بصيغة JSON
echo json_encode($categories, JSON_UNESCAPED_UNICODE);

// إغلاق الاتصال
$connection->close();
?>
