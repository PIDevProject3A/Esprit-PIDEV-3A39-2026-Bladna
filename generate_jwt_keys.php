<?php

$passphrase = 'b8312bddf31b7fc84bd38871f293d845dcc099031daab3b32f8ebc4b808a47de';
$config = [
    'private_key_bits' => 4096,
    'private_key_type' => OPENSSL_KEYTYPE_RSA
];

$key = openssl_pkey_new($config);
if (!$key) {
    die('Error creating key: ' . openssl_error_string());
}

openssl_pkey_export($key, $privateKey, $passphrase);
$details = openssl_pkey_get_details($key);
$publicKey = $details['key'];

file_put_contents(__DIR__ . '/config/jwt/private.pem', $privateKey);
file_put_contents(__DIR__ . '/config/jwt/public.pem', $publicKey);

echo "JWT keys generated successfully!\n";
echo "Private key: config/jwt/private.pem\n";
echo "Public key: config/jwt/public.pem\n";
