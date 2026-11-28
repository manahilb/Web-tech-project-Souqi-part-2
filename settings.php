<?php
// Database details
$host = "localhost";
$user = "root";
$pwd = "";
$sql_db = "souqi_db";

// Connect to the database
mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect($host, $user, $pwd, $sql_db);

// Check the connection
if (!$conn) {
    exit("Database connection failed.");
}

mysqli_set_charset($conn, "utf8mb4");
?>