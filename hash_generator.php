<?php
// GANTI DENGAN PASSWORD BARU YANG AMAN
$new_password_plaintext = '123456'; 

$hashed_password = password_hash($new_password_plaintext, PASSWORD_DEFAULT);

echo "<h2>Password Baru Anda: " . $new_password_plaintext . "</h2>";
echo "<p>SALIN hash di bawah ini:</p>";
echo "<pre>" . $hashed_password . "</pre>";
?>