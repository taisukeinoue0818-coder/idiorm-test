<?php
require __DIR__ . '/db.php';
header('Content-Type: text/plain; charset=utf-8');

$name  = $_GET['name']  ?? 'Taro';
$email = $_GET['email'] ?? 'taro@example.com';

$u = ORM::for_table('users')->create();
$u->name = $name;
$u->email = $email;
$u->save();

echo "✅ 追加: id={$u->id} name={$u->name} email={$u->email}\n";