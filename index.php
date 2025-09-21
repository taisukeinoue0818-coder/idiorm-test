<?php
require __DIR__ . '/db.php';

try {
    $pdo = ORM::get_db();
    // ✅ シンプルで確実な形
    $stmt = $pdo->query("SELECT CURRENT_TIMESTAMP() AS ts");
    $row = $stmt->fetch();

    header('Content-Type: text/plain; charset=utf-8');
    echo "✅ DB接続成功！ 現在時刻: " . $row['ts'];
} catch (Throwable $e) {
    echo "❌ DB接続エラー: " . $e->getMessage();
}