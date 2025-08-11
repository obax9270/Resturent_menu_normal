<?php 


$connection = new mysqli('localhost', 'u117609952_tokyo', 'Amman9270.com', 'u117609952_tokyo');

if ($connection->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $connection->connect_error);
}



?>