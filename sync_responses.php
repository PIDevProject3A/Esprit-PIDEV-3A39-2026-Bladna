<?php
$c = mysqli_connect('127.0.0.1', 'root', '', 'bladna');
if (!$c) die("Connection failed");

$queries = [
    "ALTER TABLE forum_responses ADD COLUMN like_count INT DEFAULT 0",
    "ALTER TABLE forum_responses ADD COLUMN dislike_count INT DEFAULT 0"
];

foreach ($queries as $q) {
    try {
        mysqli_query($c, $q);
        echo "SUCCESS: $q\n";
    } catch (Exception $e) {
        echo "INFO: " . $e->getMessage() . "\n";
    }
}
mysqli_close($c);
