<?php
$c = mysqli_connect('127.0.0.1', 'root', '', 'bladna');
if (!$c) die("Connection failed");

$tables = [
    'events' => [
        'payment_type' => "VARCHAR(50) NULL",
        'event_type' => "VARCHAR(50) NULL"
    ],
    'registrations' => [
        'first_name' => "VARCHAR(80) NOT NULL DEFAULT ''",
        'last_name' => "VARCHAR(80) NOT NULL DEFAULT ''",
        'email' => "VARCHAR(180) NULL",
        'checked_in' => "TINYINT(1) NOT NULL DEFAULT 0",
        'check_in_time' => "DATETIME NULL",
        'status' => "VARCHAR(50) DEFAULT 'REGISTERED'",
        'is_paid' => "TINYINT(1) NOT NULL DEFAULT 0",
        'budget' => "DOUBLE DEFAULT 0",
        'payment_date' => "DATETIME NULL"
    ]
];

foreach ($tables as $table => $columns) {
    foreach ($columns as $col => $definition) {
        $check = mysqli_query($c, "SHOW COLUMNS FROM `$table` LIKE '$col'");
        if (mysqli_num_rows($check) == 0) {
            $q = "ALTER TABLE `$table` ADD COLUMN `$col` $definition";
            if (mysqli_query($c, $q)) {
                echo "SUCCESS: Added $col to $table\n";
            } else {
                echo "ERROR: " . mysqli_error($c) . "\n";
            }
        } else {
            echo "INFO: Column $col already exists in $table\n";
        }
    }
}

mysqli_close($c);
echo "\nSYNC_COMPLETED\n";
