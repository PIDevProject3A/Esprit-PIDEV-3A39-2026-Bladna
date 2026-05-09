<?php
$c = mysqli_connect('127.0.0.1', 'root', '', 'bladna');
if (!$c) die("Connection failed");
$r = mysqli_query($c, "DESCRIBE forum_responses");
while ($f = mysqli_fetch_assoc($r)) {
    echo $f['Field'] . "\n";
}
mysqli_close($c);
