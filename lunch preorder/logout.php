<?php
/*
   logout.php

   This page shows nothing. It ends the visitor's session
   and sends them back to the login page.
*/

session_start();       // open the session so we can end it

session_unset();       // remove everything saved in the session (user_id, role, ...)
session_destroy();     // end the session completely

header("Location: index.php");   // go back to the login page
exit;
