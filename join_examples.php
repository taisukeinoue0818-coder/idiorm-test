<?php
require __DIR__ . '/db.php';
header('Content-Type: text/plain; charset=utf-8');

$pdo = ORM::get_db();

echo "-- INNER JOIN: posts × users（各投稿にユーザー名） --\n";
$sql = "SELECT p.id, u.name, u.email, p.title, p.created_at
        FROM posts p
        INNER JOIN users u ON u.id = p.user_id
        ORDER BY p.created_at DESC, p.id DESC
        LIMIT 5";
$rows = $pdo->query($sql)->fetchAll();
foreach ($rows as $r) {
  echo "[#{$r['id']}] {$r['title']} by {$r['name']} ({$r['email']}) {$r['created_at']}\n";
}

echo "\n-- LEFT JOIN: users × posts（件数集計） --\n";
$sql = "SELECT u.id, u.name, COUNT(p.id) AS cnt
        FROM users u
        LEFT JOIN posts p ON p.user_id = u.id
        GROUP BY u.id, u.name
        ORDER BY u.id";
$rows = $pdo->query($sql)->fetchAll();
foreach ($rows as $r) {
  echo "user#{$r['id']} {$r['name']} : posts={$r['cnt']}\n";
}

echo "\n-- 条件付きJOIN: title LIKE '%PHP%' --\n";
$sql = "SELECT p.title, u.name
        FROM posts p
        JOIN users u ON u.id = p.user_id
        WHERE p.title LIKE '%PHP%'";
$rows = $pdo->query($sql)->fetchAll();
foreach ($rows as $r) echo "{$r['title']} by {$r['name']}\n";

echo "\n-- ページング例（page=1/limit=3） --\n";
$page=1; $limit=3; $offset=($page-1)*$limit;
$sql = "SELECT p.title, u.name
        FROM posts p JOIN users u ON u.id=p.user_id
        ORDER BY p.created_at DESC, p.id DESC
        LIMIT {$limit} OFFSET {$offset}";
$rows = $pdo->query($sql)->fetchAll();
foreach ($rows as $r) echo "{$r['title']} by {$r['name']}\n";