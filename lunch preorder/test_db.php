<?php
/*
   test_db.php  (TEMPORARY. Put it in the main project folder, next to home.php.
   Delete it when the connection works.)

   This version is written for a db.php that uses define(...) constants
   (DB_SERVER, DB_NAME, DB_PORT). It never prints the password.
*/
include "includes/db.php";

echo "Connected to database: " . DB_NAME . "<br>";
echo "Server: " . DB_SERVER . " (port " . DB_PORT . ")<br>";

// Ask the database whether the connection is encrypted. An empty answer means it is NOT.
$result = mysqli_query($conn, "SHOW STATUS LIKE 'Ssl_cipher'");
$row = mysqli_fetch_assoc($result);
if ($row["Value"] != "") {
    echo "Encrypted (SSL): yes<br>";
} else {
    echo "Encrypted (SSL): no<br>";
}

// Count the rows in two tables, to prove the tables are there
$meals = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM menu_items"));
$days = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM menu_schedule"));
echo "Meals in menu_items: " . $meals["total"] . "<br>";
echo "Rows in menu_schedule: " . $days["total"] . "<br>";

// Show what time the database and PHP think it is. Both should match the clock here.
$time = mysqli_fetch_assoc(mysqli_query($conn, "SELECT NOW() AS db_now"));
echo "Database time now: " . $time["db_now"] . "<br>";
echo "PHP time now: " . date("Y-m-d H:i:s") . "<br>";