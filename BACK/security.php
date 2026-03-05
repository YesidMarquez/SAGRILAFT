<?php
$key_length = 256; // This is the number of bits for the key. 256 is generally considered secure.
$key = openssl_random_pseudo_bytes($key_length / 8, true);
echo "Generated Key: " . bin2hex($key); // bin2hex is used to convert the binary key to a hexadecimal string for display.

?>