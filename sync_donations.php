<?php
$c = mysqli_connect('127.0.0.1', 'root', '', 'bladna');
if (!$c) die("Connection failed");

// Ensure donations table is aligned
$q = "ALTER TABLE donations MODIFY COLUMN donation_date DATETIME NOT NULL";
mysqli_query($c, $q);

// Ensure foreign key for user_id
$q = "ALTER TABLE donations ADD CONSTRAINT FK_DONATION_USER FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE";
try {
    mysqli_query($c, $q);
} catch (Exception $e) {}

echo "DONATION_SYNC_COMPLETED\n";
