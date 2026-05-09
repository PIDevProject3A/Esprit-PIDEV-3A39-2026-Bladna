<?php
$c = new mysqli('127.0.0.1', 'root', '', 'bladna');
if ($c->connect_error) {
    die("Connection failed: " . $c->connect_error);
}
foreach(['events', 'registrations'] as $t) {
    echo "Table: $t\n";
    $r = $c->query("DESCRIBE $t");
    if($r) {
        while($f = $r->fetch_assoc()) {
            echo $f['Field'].' - '.$f['Type']."\n";
        }
    } else {
        echo "Error: ".$c->error."\n";
    }
    echo "\n";
}
