<?php

$conn = new mysqli("localhost", "root", "", "DB1");

// Check connection
if ($conn->connect_error) {
    echo "Connection failed: " . $conn->connect_error;
    exit();
}

?>
