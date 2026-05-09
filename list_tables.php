<?php
$c = mysqli_connect('127.0.0.1', 'root', '', 'bladna');
if (!$c) die("Connection failed");
$r = mysqli_query($c, "SHOW TABLES");
while ($f = mysqli_fetch_array($r)) {
    echo $f[0] . "\n";
}
mysqli_close($c);
