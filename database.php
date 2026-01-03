<?php
// 1. Connect to MySQL
$conn = mysqli_connect('localhost', 'root', '', 'tasty_bites');

// 2. Check if connection failed
if (!$conn) {
    die('Connection error: ' . mysqli_connect_error());
}



?>