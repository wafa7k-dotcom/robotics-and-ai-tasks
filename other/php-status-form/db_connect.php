<?php
/**
 * db_connect.php
 * ملف الاتصال بقاعدة البيانات
 *
 * عدّل القيم الأربعة التالية بمعلومات قاعدة البيانات الخاصة بك
 * الموجودة في لوحة تحكم InfinityFree (Vista Panel -> MySQL Databases)
 */

$db_host = "sqlXXX.infinityfree.com";   // اسم السيرفر (Hostname)
$db_user = "if0_XXXXXXXX";              // اسم المستخدم (Username)
$db_pass = "your_password_here";        // كلمة المرور (Password)
$db_name = "if0_XXXXXXXX_formdb";       // اسم قاعدة البيانات (Database Name)

// إنشاء الاتصال باستخدام mysqli
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// التأكد من نجاح الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// ضبط الترميز حتى تظهر الأحرف العربية بشكل صحيح
$conn->set_charset("utf8mb4");
?>
