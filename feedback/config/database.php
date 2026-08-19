<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'brad');
define('DB_PASS', '123456');
define('DB_NAME', 'php_dev');


//create connection
$connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

//check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}


