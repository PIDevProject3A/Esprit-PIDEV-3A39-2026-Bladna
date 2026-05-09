<?php
$c = mysqli_connect('127.0.0.1', 'root', '', 'bladna');
if (!$c) die("Connection failed");

$tables = [
    'transactions' => [
        'amount' => "DECIMAL(10, 2) NOT NULL",
        'transaction_type' => "VARCHAR(50) NOT NULL",
        'transaction_date' => "DATETIME NOT NULL",
        'payment_status' => "VARCHAR(50) NOT NULL DEFAULT 'pending'",
        'source_user_id' => "INT NULL",
        'target_user_id' => "INT NULL"
    ],
    'recycling_buyers' => [
        'user_id' => "INT NULL",
        'buyer_type' => "VARCHAR(50) NOT NULL",
        'gps_location' => "VARCHAR(255) NULL",
        'conditions' => "VARCHAR(255) NULL",
        'contact_phone' => "VARCHAR(255) NULL",
        'contact_email' => "VARCHAR(255) NULL",
        'website' => "VARCHAR(255) NULL"
    ]
];

foreach ($tables as $table => $columns) {
    // 1. Ensure columns exist
    foreach ($columns as $col => $definition) {
        $check = mysqli_query($c, "SHOW COLUMNS FROM `$table` LIKE '$col'");
        if (mysqli_num_rows($check) == 0) {
            $q = "ALTER TABLE `$table` ADD COLUMN `$col` $definition";
            if (mysqli_query($c, $q)) {
                echo "SUCCESS: Added $col to $table\n";
            } else {
                echo "ERROR adding $col to $table: " . mysqli_error($c) . "\n";
            }
        } else {
            echo "INFO: Column $col already exists in $table\n";
        }
    }
}

// 2. Add Foreign Keys if possible (optional but good for consistency)
$fks = [
    "ALTER TABLE transactions ADD CONSTRAINT FK_TRANS_SOURCE FOREIGN KEY (source_user_id) REFERENCES users(id) ON DELETE SET NULL",
    "ALTER TABLE transactions ADD CONSTRAINT FK_TRANS_TARGET FOREIGN KEY (target_user_id) REFERENCES users(id) ON DELETE SET NULL",
    "ALTER TABLE recycling_buyers ADD CONSTRAINT FK_BUYER_USER FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE"
];

foreach ($fks as $fk) {
    try {
        if (mysqli_query($c, $fk)) {
            echo "SUCCESS: Applied constraint\n";
        }
    } catch (Exception $e) {
        echo "INFO: Constraint might already exist or users table missing: " . $e->getMessage() . "\n";
    }
}

mysqli_close($c);
echo "\nSYNC_COMPLETED\n";
