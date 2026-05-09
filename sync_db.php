<?php
$c = mysqli_connect('127.0.0.1', 'root', '', 'bladna');
if (!$c) die("Connection failed");
$sql1 = "ALTER TABLE forum_topics ADD COLUMN IF NOT EXISTS like_count INT DEFAULT 0";
$sql2 = "ALTER TABLE forum_topics ADD COLUMN IF NOT EXISTS dislike_count INT DEFAULT 0";
mysqli_query($c, $sql1);
mysqli_query($c, $sql2);
echo "LIKES_COLUMNS_ADDED";
mysqli_close($c);
