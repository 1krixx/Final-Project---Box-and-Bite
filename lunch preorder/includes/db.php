<?php
/* Database credentials. */
define('DB_SERVER', 'mysql-9624703-philongeorge123.c.aivencloud.com');
define('DB_USERNAME', 'avnadmin');
define('DB_PASSWORD', 'AVNS_2Fx2w-akntF8BtBE4TT');
define('DB_NAME', 'lunch_preorder');
define('DB_PORT', '26859'); 

// Connect to the database. If the connection fails, stop the script and show an error.
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME, DB_PORT);

// Use a character set that handles all letters and symbols properly
mysqli_set_charset($conn, "utf8mb4");

// The online database keeps its clock in UTC, which is 4 hours ahead of here.
// This makes the times it writes itself (like when a message was sent) match our clock.
mysqli_query($conn, "SET time_zone = '-04:00'");

// Use the right time zone in PHP too, so PHP knows what day it is here
date_default_timezone_set("America/Grenada");

