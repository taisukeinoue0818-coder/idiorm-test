<?php
require __DIR__ . '/db.php';
header('Content-Type: text/plain; charset=utf-8');

echo "== name=Yamada ==\n";
$r = ORM::for_table('users')->where('name','Yamada')->find_many();
foreach ($r as $u) echo "{$u->id}: {$u->name} ({$u->email})\n";

echo "\n== email LIKE %example.com ==\n";
$r = ORM::for_table('users')->where_like('email','%example.com')->find_many();
foreach ($r as $u) echo "{$u->id}: {$u->name} ({$u->email})\n";

echo "\n== id IN (2,3,5) ==\n";
$r = ORM::for_table('users')->where_in('id',[2,3,5])->find_many();
foreach ($r as $u) echo "{$u->id}: {$u->name}\n";