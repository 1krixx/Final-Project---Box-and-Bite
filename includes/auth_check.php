<?php
/*


   This file is the "bouncer". It will be at the top of every page that only
   logged-in customers should see (Home, Menu, Order, Contact).

   It opens the session and checks whether a user_id was saved there
   when the person logged in. If not, it sends them to the login page.
*/

session_start();   // open the visitor's session

// isset() asks: "has a user_id been saved in the session?"
// The "!" in front means not, so the line would read: "if there is NO user_id..."
if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");   // send them to the login page
    exit;                            // stop: do not show the rest of this page
}
