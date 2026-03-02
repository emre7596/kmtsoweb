<?php
// Password hash generator for password
// Run this once to get the correct password hash

$password = 'password';
$hash = password_hash($password, PASSWORD_BCRYPT);

echo "Password: $password\n";
echo "Hash: $hash\n";
echo "\nSQL Update Command:\n";
echo "UPDATE admins SET password = '$hash' WHERE username = 'admin';\n";

// Verify
if (password_verify($password, $hash)) {
    echo "\n✓ Hash verification successful!\n";
} else {
    echo "\n✗ Hash verification failed!\n";
}
?>





