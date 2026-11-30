<?php
require_once 'db.php';

$search = trim($_GET['search'] ?? '');
$category = $_GET['category'] ?? 'all';

$allowed_categories = ['alphabet', 'word', 'sentence'];
$sql = "SELECT id, sign_code, arabic_word, category, media_path, created_at FROM signs WHERE 1=1";
$params = [];
$types = "";

if ($search !== "") {
    $sql .= " AND (arabic_word LIKE ? OR sign_code LIKE ?)";
    $like = "%" . $search . "%";
    $params[] = $like;
    $params[] = $like;
    $types .= "ss";
}

if (in_array($category, $allowed_categories, true)) {
    $sql .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

$sql .= " ORDER BY id DESC";

$stmt = $conn->prepare($sql);
if ($types !== "") {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>قاموس الإشارات</title>
</head>
<body>
    <h2>الإشارات المسجلة في النظام</h2>

    <form method="GET" action="show_signs.php">
        <label>بحث (كلمة أو كود):</label>
        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="مثال: مرحباً أو SIGN_001">

        <label>التصنيف:</label>
        <select name="category">
            <option value="all" <?php echo $category === 'all' ? 'selected' : ''; ?>>الكل</option>
            <option value="alphabet" <?php echo $category === 'alphabet' ? 'selected' : ''; ?>>alphabet</option>
            <option value="word" <?php echo $category === 'word' ? 'selected' : ''; ?>>word</option>
            <option value="sentence" <?php echo $category === 'sentence' ? 'selected' : ''; ?>>sentence</option>
        </select>

        <button type="submit">تطبيق</button>
        <a href="show_signs.php">إعادة ضبط</a>
    </form>

    <br>
    <a href="add_sign.php">+ إضافة إشارة جديدة</a>
    <hr>

    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <p>
                <strong><?php echo htmlspecialchars($row['sign_code']); ?></strong> -
                <span><?php echo htmlspecialchars($row['arabic_word']); ?></span>
                (<?php echo htmlspecialchars($row['category']); ?>)
                <?php if (!empty($row['media_path'])): ?>
                    <br><small>المسار: <?php echo htmlspecialchars($row['media_path']); ?></small>
                <?php endif; ?>
            </p>
        <?php endwhile; ?>
    <?php else: ?>
        <p>لا توجد إشارات مطابقة للبحث أو الفلتر الحالي.</p>
    <?php endif; ?>

    <?php
    $stmt->close();
    $conn->close();
    ?>
</body>
</html>