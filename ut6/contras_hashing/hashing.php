<?php

$clave = '1234';
$hash = password_hash($clave, PASSWORD_DEFAULT);
echo $hash ."<br>";

echo password_verify('1234', $hash) ? 'TRUE' : 'FALSE';
echo "<br>";