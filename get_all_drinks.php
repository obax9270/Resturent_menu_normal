<?php
include("db.php");

// استقبال اللغة من الطلب، الافتراضي "ar"
$lang = isset($_GET['lang']) && $_GET['lang'] == 'en' ? 'en_name' : 'name';

// ✅ الترتيب حسب category_id المخصص
$query = "SELECT id, $lang AS name, price, image, category_id 
          FROM drinks 
          ORDER BY FIELD(category_id, 3, 13, 2, 12, 5, 4, 11, 1), id DESC"; // ترتيب مخصص ثم ترتيب داخلي تنازلي حسب id

$result = $connection->query($query);

// تحويل النتائج إلى مصفوفة
$drinks = [];

while ($row = $result->fetch_assoc()) {
    $drinks[] = $row;
}

// إرجاع النتائج بصيغة JSON
echo json_encode($drinks, JSON_UNESCAPED_UNICODE);

// إغلاق الاتصال
$connection->close();
?>
