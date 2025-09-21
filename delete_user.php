<?php
require __DIR__ . '/db.php';
header('Content-Type: text/plain; charset=utf-8');

$id = (int)($_GET['id'] ?? 0);
if (!$id) { echo "❌ id を指定してください\n"; exit; }

$u = ORM::for_table('users')->find_one($id);
if (!$u) { echo "❌ id={$id} は存在しません\n"; exit; }

$u->delete();
echo "✅ 削除: id={$id}\n";