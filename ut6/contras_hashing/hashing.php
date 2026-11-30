<?php

$clave = '1234';
$hash = password_hash($clave, PASSWORD_DEFAULT);
echo $hash ."<br>";

echo password_verify('1235', $hash) ? 'TRUE' : 'FALSE';
echo "<br>";