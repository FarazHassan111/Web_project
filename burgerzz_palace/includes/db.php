<?php
/**
 * Burgerzz Palace - Database Connection Script
 * Hosting: AwardSpace
 */

$db_host = "fdb1032.awardspace.net";
$db_user = "4765471_burgerzzadmin";
$db_pass = "Faraz@12345";
$db_name = "4765471_burgerzzadmin";
$db_port = 3306;

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name, $db_port);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>