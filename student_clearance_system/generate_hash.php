<?php
$password = 'akshay21';
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "Password: " . $password . "<br>";
echo "Generated Hash:<br>" . $hash;
?>
