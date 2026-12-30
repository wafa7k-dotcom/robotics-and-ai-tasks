<?php
/**
 * toggle.php
 * يستقبل id عن طريق POST (Ajax)، يقلب قيمة status بين 0 و 1
 * ويرجّع النتيجة بصيغة JSON بدون إعادة تحميل الصفحة
 */
require_once "db_connect.php";
header("Content-Type: application/json; charset=utf-8");

$id = $_POST["id"] ?? null;

if (!$id || !is_numeric($id)) {
    echo json_encode(["success" => false, "message" => "معرّف غير صالح"]);
    exit;
}

// جلب الحالة الحالية
$stmt = $conn->prepare("SELECT status FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($current_status);

if (!$stmt->fetch()) {
    $stmt->close();
    echo json_encode(["success" => false, "message" => "لم يتم العثور على السجل"]);
    exit;
}
$stmt->close();

// عكس القيمة: 0 تصبح 1 والعكس
$new_status = $current_status == 1 ? 0 : 1;

// تحديث القيمة الجديدة في قاعدة البيانات
$update = $conn->prepare("UPDATE users SET status = ? WHERE id = ?");
$update->bind_param("ii", $new_status, $id);

if ($update->execute()) {
    echo json_encode(["success" => true, "new_status" => $new_status]);
} else {
    echo json_encode(["success" => false, "message" => "فشل التحديث"]);
}
$update->close();
$conn->close();
?>
