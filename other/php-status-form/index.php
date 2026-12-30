<?php
require_once "db_connect.php";

$error_message = "";
$success_message = "";

// معالجة إرسال الفورم (إضافة اسم وعمر جديد)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit_form"])) {
    $name = trim($_POST["name"] ?? "");
    $age  = trim($_POST["age"] ?? "");

    if ($name === "" || $age === "") {
        $error_message = "الرجاء تعبئة الاسم والعمر.";
    } elseif (!is_numeric($age) || $age < 0) {
        $error_message = "الرجاء إدخال عمر صحيح.";
    } else {
        // استخدام Prepared Statement لمنع SQL Injection
        $stmt = $conn->prepare("INSERT INTO users (name, age, status) VALUES (?, ?, 0)");
        $stmt->bind_param("si", $name, $age);

        if ($stmt->execute()) {
            $success_message = "تمت إضافة البيانات بنجاح.";
        } else {
            $error_message = "حدث خطأ أثناء الحفظ: " . $conn->error;
        }
        $stmt->close();
    }
}

// جلب جميع البيانات من قاعدة البيانات لعرضها في الجدول
$result = $conn->query("SELECT id, name, age, status FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>نموذج بيانات المستخدمين</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
    <h1>نموذج تسجيل البيانات</h1>
    <p class="subtitle">أدخل الاسم والعمر، وسيتم حفظهما في قاعدة البيانات وعرضهما في الجدول أدناه</p>

    <?php if ($error_message): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error_message) ?></div>
    <?php endif; ?>

    <?php if ($success_message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success_message) ?></div>
    <?php endif; ?>

    <!-- الفورم -->
    <form method="POST" action="index.php" class="data-form">
        <div class="form-group">
            <label for="name">الاسم</label>
            <input type="text" id="name" name="name" placeholder="اكتب الاسم" required>
        </div>

        <div class="form-group">
            <label for="age">العمر</label>
            <input type="number" id="age" name="age" placeholder="اكتب العمر" min="0" required>
        </div>

        <button type="submit" name="submit_form" class="btn-submit">إرسال</button>
    </form>

    <!-- جدول عرض البيانات -->
    <h2>البيانات المحفوظة</h2>
    <table class="data-table" id="dataTable">
        <thead>
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>العمر</th>
                <th>الحالة</th>
                <th>تبديل</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr data-id="<?= (int)$row['id'] ?>">
                        <td><?= (int)$row['id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= (int)$row['age'] ?></td>
                        <td>
                            <span class="status-badge <?= $row['status'] == 1 ? 'status-active' : 'status-inactive' ?>">
                                <?= $row['status'] == 1 ? 'مفعل (1)' : 'غير مفعل (0)' ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn-toggle" data-id="<?= (int)$row['id'] ?>">Toggle</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" class="empty-row">لا توجد بيانات بعد</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script src="assets/script.js"></script>
</body>
</html>
<?php $conn->close(); ?>
