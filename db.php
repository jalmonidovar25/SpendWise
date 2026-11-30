<?php

require_once __DIR__ . "/config.php";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed.");
}

?>