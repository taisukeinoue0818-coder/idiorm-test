<?php
require __DIR__ . '/db.php';
header('Content-Type: text/plain; charset=utf-8');

$users = ORM::for_table('users')->find_many();
$count = 0;

foreach ($users as $u) {
  for ($i=0; $i<2; $i++) {
    $p = ORM::for_table('posts')->create();
    $p->user_id = $u->id;
    $p->title   = ($i===0 ? 'PHPメモ #0' : 'PHPメモ #1');
    $p->body    = "memo by {$u->name}";
    $p->save();
    $count++;
  }
}
echo "✅ posts 挿入件数: {$count}\n";