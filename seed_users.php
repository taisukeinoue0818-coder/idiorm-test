<?php
require __DIR__ . '/db.php';
header('Content-Type: text/plain; charset=utf-8');

$rows = [
  ['name'=>'Taro','email'=>'taro@example.com'],
  ['name'=>'Jiro','email'=>'jiro@example.com'],
  ['name'=>'Hanako','email'=>'hanako@example.com'],
  ['name'=>'Yamada','email'=>'yamada@example.com'],
  ['name'=>'Tanaka','email'=>'tanaka@example.com'],
];

foreach ($rows as $r) {
  $u = ORM::for_table('users')->create();
  $u->name = $r['name'];
  $u->email = $r['email'];
  $u->save();
}
echo "✅ users ダミーデータ投入完了\n";