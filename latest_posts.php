<?php
require __DIR__ . '/db.php';
header('Content-Type: text/plain; charset=utf-8');

$sql = "
SELECT
  u.id   AS user_id,
  u.name AS user_name,
  p.id   AS post_id,
  p.title,
  p.body,
  p.created_at
FROM users u
LEFT JOIN (
  SELECT p1.*
  FROM posts p1
  JOIN (
    SELECT user_id, MAX(created_at) AS latest_at
    FROM posts
    GROUP BY user_id
  ) t
    ON t.user_id = p1.user_id AND t.latest_at = p1.created_at
) p
  ON p.user_id = u.id
ORDER BY (p.created_at IS NULL) ASC, p.created_at DESC";
$rows = ORM::for_table('users')->raw_query($sql)->find_array();

foreach ($rows as $r) {
  $ts    = $r['created_at'] ?: '-';
  $title = $r['title'] ?: '(投稿なし)';
  echo "user#{$r['user_id']} {$r['user_name']} | {$title} | {$ts}\n";
}