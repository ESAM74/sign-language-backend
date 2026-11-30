<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "eh_db";

$CONN = new  mysqli($host , $user , $password , $dbname);

$CONN->set_charset("utf8mb4");

if ($CONN->connect_error) {
    die(":فشل الاتصال بقاعدة البيانات" . $CONN->connect_error);
}
echo ("تم الاتصال بقاعدة البيانات بنجاح !" ) ;