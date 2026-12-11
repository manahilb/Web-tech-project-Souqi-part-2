<?php
/*
filename: settings.php
author:  Manahil Baig
created: 06/12/2026
last modified: 11/12/2026
description: Database connection details. Every page that uses the database
             includes this file.
*/
/*
Acknowledgement
Claude (Anthropic) and ChatGPT (OpenAI) were used for coding help, debugging
and testing of this file. The code was checked and tested by Manahil.
*/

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