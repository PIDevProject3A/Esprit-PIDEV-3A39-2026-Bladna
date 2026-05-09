<?php
$c = mysqli_connect('127.0.0.1', 'root', '', 'bladna');
$r = mysqli_query($c, 'DESCRIBE recycling_buyers');
while($f = mysqli_fetch_assoc($r)) {
    echo $f['Field'] . "\n";
}
echo "---\n";
$r = mysqli_query($c, 'DESCRIBE transactions');
while($f = mysqli_fetch_assoc($r)) {
    echo $f['Field'] . "\n";
}
