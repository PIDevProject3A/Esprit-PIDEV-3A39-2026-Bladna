<?php
$c = mysqli_connect('127.0.0.1', 'root', '', 'bladna');
if (!$c) die("Connection failed");
$email = 'azmighabi21112@gmail.com';
$r = mysqli_query($c, "SELECT id, first_name, user_type FROM users WHERE email = '$email'");
$u = mysqli_fetch_assoc($r);
if ($u) {
    echo "USER_FOUND:" . json_encode($u);
} else {
    echo "USER_NOT_FOUND";
}
mysqli_close($c);
