<?php
/**
 * ChapterTwo Wedding Planner - Database & App Config
 * Ensure database 'wedding_planner' exists and database.sql has been imported.
 */
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'wedding_planner';

$conn = @mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$conn) {
    die('Database connection failed. Please ensure XAMPP MySQL is running and you have imported database.sql into a database named "wedding_planner". Error: ' . mysqli_connect_error());
}

// (Base path for links is in includes/paths.php so the header works without DB)
