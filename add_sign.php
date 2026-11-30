<?php
require_once 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sign_code = trim($_POST["sign_code"] ?? "");
    $arabic_word = trim($_POST["arabic_word"] ?? "");
    $category = $_POST["category"] ?? "word";
    $media_path = trim($_POST["media_path"] ?? "");

    if ($sign_code !== "" && $arabic_word !== "") {
        $sql = "INSERT INTO signs (sign_code, arabic_word, category, media_path) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("ssss", $sign_code, $arabic_word, $category, $media_path);
            if ($stmt->execute()) {
                $message = "تمت إضافة الإشارة بنجاح! رقم السجل: " . $stmt->insert_id;
            } else {
                $message = "تعذر الإضافة: " . $stmt->error;
            }
            $stmt->close();
        }
    } else {
        $message = "من فضلك أدخل كود الإشارة والكلمة العربية.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة إشارة جديدة</title>
</head>
<body>
    <h2>إضافة إشارة إلى قاموس الإشارات</h2>

    <?php if ($message !== ""): ?>
        <p><strong><?php echo htmlspecialchars($message); ?></strong></p>
    <?php endif; ?>

    <form method="POST" action="add_sign.php">
        <label>كود الإشارة:</label><br>
        <input type="text" name="sign_code" required><br><br>

        <label>الكلمة أو الجملة العربية:</label><br>
        <input type="text" name="arabic_word" required><br><br>

        <label>التصنيف:</label><br>
        <select name="category">
            <option value="alphabet">alphabet</option>
            <option value="word" selected>word</option>
            <option value="sentence">sentence</option>
        </select><br><br>

        <label>مسار الملف (اختياري):</label><br>
        <input type="text" name="media_path" placeholder="assets/signs/thanks.png"><br><br>

        <button type="submit">حفظ الإشارة</button>
    </form>

    <br>
    <a href="show_signs.php">عرض كل الإشارات</a>
</body>
</html>
<?php
$conn->close();