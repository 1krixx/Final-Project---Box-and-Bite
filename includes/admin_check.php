<?php
/*
   admin_check.php  (goes in the includes folder)

   The "bouncer" for the staff pages. Put it at the top of every page in the admin folder.

   It checks two things:
   1) is the visitor logged in at all?
   2) is their role "staff"?
   If either answer is no, they are sent to the login page.
   This is what stops a customer typing /admin/dashboard.php into the address bar.
*/

session_start();   // open the visitor's session

// "||" means OR:  not logged in  OR  role is not "staff"
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "staff") {

    // "../" means "go up one folder", because the staff pages are inside the admin folder
    header("Location: ../index.php");
    exit;
}
