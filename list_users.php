<?php
require __DIR__ . '/db.php';
header('Content-Type: text/plain; charset=utf-8');

$users = ORM::for_table('users')->order_by_asc('id')->find_many();
foreach ($users as $u) {
  echo "{$u->id}\t{$u->name}\t{$u->email}\t{$u->created_at}\n";
}