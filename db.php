<?php
// XAMPP MySQL connection settings.
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'student_freelancing_hub';

// Create a connection using MySQLi.
$connection = mysqli_connect($host, $username, $password, $database);

// Stop the page and show the error if the connection fails.
if (!$connection) {
    die('Database connection failed: ' . mysqli_connect_error());
}

// Use UTF-8 so names, messages, and other text are stored correctly.
mysqli_set_charset($connection, 'utf8mb4');
