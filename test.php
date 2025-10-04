<?php
require __DIR__ . '/config/bootstrap.php';

echo "Host: " . $_ENV['DB_HOST'] . "<br>";
echo "User: " . $_ENV['DB_USER'] . "<br>";
echo "DB: " . $_ENV['DB_NAME'] . "<br>";
?>