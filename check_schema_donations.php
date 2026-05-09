<?php
$c = mysqli_connect('127.0.0.1', 'root', '', 'bladna');
$r = mysqli_query($c, 'DESCRIBE donations');
while($f = mysqli_fetch_assoc($r)) {
    echo $f['Field'] . "\n";
}
