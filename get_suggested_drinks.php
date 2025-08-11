<?php
include("db.php");

// استقبال اللغة وتحديد العمود المناسب
$lang = isset($_GET['lang']) && $_GET['lang'] == 'en' ? 'en_name' : 'name';

// استقبال معرف الصنف ومعرف المشروب المستبعد
$category_id = intval($_GET['category_id']);
$exclude_id = intval($_GET['exclude_id']); // استبعاد المشروب الحالي

// ✅ جلب المشروبات المقترحة بشكل عشوائي من نفس الفئة، مع استبعاد المشروب الحالي
$sql = "SELECT id, $lang AS name, price, image 
        FROM drinks 
        WHERE  id != $exclude_id 
        ORDER BY RAND()"; // ✅ ترتيب عشوائي

$result = $connection->query($sql);

$suggested_drinks = [];

while ($row = $result->fetch_assoc()) {
    $suggested_drinks[] = $row;
}

// إرجاع البيانات بصيغة JSON مع دعم اللغة العربية
echo json_encode($suggested_drinks, JSON_UNESCAPED_UNICODE);

$connection->close();
?>
