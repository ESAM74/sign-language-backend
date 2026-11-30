<?php
require_once 'db.php';

$result = $conn->query("SELECT id, sign_code, arabic_word, category, media_path, created_at FROM signs ORDER BY id DESC");

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<p>";
        echo "<strong>" . htmlspecialchars($row['sign_code']) . "</strong> - ";
        echo htmlspecialchars($row['arabic_word']) . " ";
        echo "(" . htmlspecialchars($row['category']) . ")";
        echo "</p>";
    }
} else {
    echo "لا توجد إشارات مسجلة حالياً.";
}

$conn->close();