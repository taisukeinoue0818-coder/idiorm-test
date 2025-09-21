<?php
require __DIR__ . '/db.php';
header('Content-Type: text/plain; charset=utf-8');

echo "== AND 条件 ==\n";
$r = ORM::for_table('users')
  ->where('name','Taro')
  ->where_like('email','%@example.com')
  ->find_many();
foreach ($r as $u) echo "{$u->id}: {$u->name}\n";

echo "\n== OR 条件 ==\n";
$r = ORM::for_table('users')
  ->where_any_is([ ['name'=>'Taro'], ['name'=>'Hanako'] ])
  ->find_many();
foreach ($r as $u) echo "{$u->id}: {$u->name}\n";

echo "\n== NULL 判定（email IS NULL）==\n";
$r = ORM::for_table('users')->where_null('email')->find_many();
foreach ($r as $u) echo "{$u->id}: {$u->name}\n";