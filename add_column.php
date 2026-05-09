<?php
$c = mysqli_connect('127.0.0.1', 'root', '', 'bladna');
if (!$c) die("Connection failed");
$sql = "ALTER TABLE forum_topics ADD COLUMN image_path VARCHAR(255) NULL";
if (mysqli_query($c, $sql)) {
    echo "COLUMN_ADDED_SUCCESSFULLY";
} else {
    echo "ERROR:" . mysqli_error($c);
}
mysqli_close($c);
