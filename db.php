<?php
$host = "localhost";
$user = "root"; // غيره حسب إعداداتك
$pass = "";     // باسورد MySQL لو موجود
$db   = "crm_system";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}
?>
