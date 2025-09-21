<?php
require __DIR__ . '/db.php';
header('Content-Type: text/plain; charset=utf-8');

$id   = (int)($_GET['id'] ?? 0);
$name = $_GET['name'] ?? '';

if (!$id || $name==='') { echo "❌ id と name を指定してください\n"; exit; }

$u = ORM::for_table('users')->find_one($id);
if (!$u) { echo "❌ id={$id} は存在しません\n"; exit; }

$u->name = $name;
$u->save();
echo "✅ 更新: id={$id} → name={$name}\n";