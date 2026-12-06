<?php
/*
   

   This is the first page that every person accessing the site sees.
   It checks the email and password against the users table.
   If they match, PHP remembers the person using a "session".

   A session is a small amount of information PHP keeps about one visitor
   while they use the site. Once we save "user_id = 3" in the session,
   every page can tell who is logged in.
*/

// session_start() must be the very first thing, before any HTML is sent.
// It opens the visitor's session so we can read and write to it.
session_start();

// Page settings (header.php reads these)
$page_title = "Log In";
$hide_nav = true;            // hide the menu links on this page

// Connect to the database 
include "includes/db.php";

// If the visitor is already logged in, do not show the login page again.
// isset() checks whether something has been saved in the session.
if (isset($_SESSION["user_id"])) {
    if ($_SESSION["role"] == "staff") {
        header("Location: admin/dashboard.php");   // staff go to the staff area 
    } else {
        header("Location: home.php");              // customers go to the home page
    }
    exit;   // stop running this file after sending the visitor away
}

// Variables for the error message and for the email box
$error = "";
$email = "";

// This block only runs when the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($email == "" || $password == "") {
        $error = "Please enter your email and password.";

    } else {
        // Look for a user with this email. The "?" is a placeholder (same as on the sign-up page).
        $stmt = mysqli_prepare($conn, "SELECT UserID, FullName, PasswordHash, Role FROM users WHERE Email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        // Get the result and take out the first (and only) row.
        // $user will hold that row, or nothing if the email was not found.
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        // password_verify() checks the typed password against the scrambled one in the database.
        // "&&" means AND: we need a user and a matching password.
        if ($user && password_verify($password, $user["PasswordHash"])) {

            // LOGIN SUCCESSFUL. Give the visitor a fresh session id (a safety step),
            // then save who they are in the session.
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user["UserID"];
            $_SESSION["full_name"] = $user["FullName"];
            $_SESSION["role"] = $user["Role"];

            // Send them to the right place
            if ($user["Role"] == "staff") {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: home.php");
            }
            exit;

        } else {
            // We give the same message whether the email or the password was wrong.That way nobody can use this page to find out which emails have accounts.
     
            $error = "Incorrect email or password.";
        }
    }
}

// Now start the page
include "includes/header.php";
?>

    <!--  login section  -->
    <section id="login" class="contact section">

      <div class="container section-title" data-aos="fade-up">
        <h2>Log In</h2>
        <p><span>Welcome to</span> <span class="description-title">Box & Bite</span></p>
      </div>

      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-6">

            <?php if ($error != "") { ?>
              <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php } ?>

            <form action="index.php" method="post" class="php-email-form">

              <div class="mb-3">
                <label for="email" class="visually-hidden">Email</label>
                <input type="email" name="email" id="email" class="form-control"
                       placeholder="Email" value="<?php echo htmlspecialchars($email); ?>" required>
              </div>

              <div class="mb-3">
                <label for="password" class="visually-hidden">Password</label>
                <input type="password" name="password" id="password" class="form-control"
                       placeholder="Password" required>
              </div>

              <div class="text-center">
                <button type="submit">Log In</button>
              </div>

            </form>

            <p class="text-center mt-3">New here? <a href="register.php">Create an account</a></p>

          </div>
        </div>
      </div>

    </section>
    <!-- End Login Section -->

<?php
include "includes/footer.php";
?>