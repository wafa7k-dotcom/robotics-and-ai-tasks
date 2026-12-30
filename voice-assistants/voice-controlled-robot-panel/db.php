<?php
// بيانات الاتصال بقاعدة البيانات - غيّريها ببياناتك
$host = "sqlXXX.infinityfree.com";
$user = "if0_XXXXXXXX";
$pass = "your_password_here";
$dbname = "if0_XXXXXXXX_dbname";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "فشل الاتصال: " . $conn->connect_error]));
}
?>
