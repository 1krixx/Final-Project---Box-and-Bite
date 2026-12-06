<?php
/*
   

   - When you open it, it shows an empty sign-up form.
   - When you submit the form, it checks the details and, if they are fine, and then saves the new customer in the users table.

   The PHP code comes before the header is included, because later pages will need to send the visitor to another page, and that only works before any HTML has been sent.
*/


$page_title = "Sign Up";
$hide_nav = true;            // hide the menu links on this page

// Connect to the database (this creates the $conn variable)
include "includes/db.php";

// Variables for the messages that would show, and for the form boxes. They start empty. We set them here so the page never complains about a variable that does not exist yet.

$error = "";
$success = "";
$full_name = "";
$email = "";

// $_SERVER["REQUEST_METHOD"] is "POST" only when the form was submitted.
// When someone just opens the page, it is "GET", so this block is skipped.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Read what the person typed. $_POST holds the form data.
    // The names in the brackets match the name="..." of each form box.
    // trim() removes spaces from the start and end.
    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // checking the details that the visitor entered, one rule at a time.
    // "||" means or.  "!" means not.  "!=" means "is not equal to".
    if ($full_name == "" || $email == "" || $password == "") {
        $error = "Please fill in all the boxes.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // filter_var checks that the email looks like a real email address
        $error = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {
        // strlen counts the characters in the password
        $error = "Your password must be at least 8 characters long.";

    } elseif ($password != $confirm_password) {
        $error = "The two passwords do not match.";

    } else {
        // if the details look fine, a  check will be conducted to see if this email is already registered.

        // The "?" is a placeholder. The email is sent separately, so what the person typed can never be treated as database commands. (This is what protects the site from "SQL injection".)
        $check = mysqli_prepare($conn, "SELECT UserID FROM users WHERE Email = ?");
        mysqli_stmt_bind_param($check, "s", $email);   // "s" means the value is a string (text)
        mysqli_stmt_execute($check);                   // run the command
        mysqli_stmt_store_result($check);              // keep the results so we can count them

        if (mysqli_stmt_num_rows($check) > 0) {
            // We found at least one user with this email
            $error = "That email is already registered. Please log in instead.";

        } else {
            // The email is new. Scramble the password so the real one is never saved.
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Save the new user. Three "?" for three values.
            // We do not give a role, so the database uses its default: customer.
            $insert = mysqli_prepare($conn, "INSERT INTO users (FullName, Email, PasswordHash) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($insert, "sss", $full_name, $email, $password_hash);
            mysqli_stmt_execute($insert);

            $success = "Your account as been created.";
        }
    }
}

// Now start the page. Everything below is the visible part.
include "includes/header.php";
?>

    <!-- sign up section-->
    <!-- The class "contact" is from the template. it is utilized  so the form gets the
         same look as the Contact page. -->
    <section id="register" class="contact section">

      <div class="container section-title" data-aos="fade-up">
        <h2>Sign Up</h2>
        <p><span>Create Your</span> <span class="description-title">Account</span></p>
      </div>

      <div class="container">
        <!-- justify-content-center puts the form in the middle of the page.
             col-lg-6 makes it half the width on large screens. -->
        <div class="row justify-content-center">
          <div class="col-lg-6">

            <?php if ($error != "") { ?>
              <!-- A red Bootstrap box. It only appears when $error is not empty. -->
              <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php } ?>

            <?php if ($success != "") { ?>
              <!-- A green Bootstrap box. It only appears after a successful sign up. -->
              <div class="alert alert-success">
                <?php echo $success; ?> <a href="index.php">Go to the login page</a>
              </div>
            <?php } ?>

            <?php if ($success == "") { ?>
            <!-- The form is hidden after a successful sign up -->
            <form action="register.php" method="post" class="php-email-form">

              <div class="mb-3">
                <label for="full_name" class="visually-hidden">Full name</label>
                <!-- value="..." puts back what the person typed if there was an error.
                     htmlspecialchars() makes sure special characters cannot break the page. -->
                <input type="text" name="full_name" id="full_name" class="form-control"
                       placeholder="Full Name" value="<?php echo htmlspecialchars($full_name); ?>" required>
              </div>

              <div class="mb-3">
                <label for="email" class="visually-hidden">Email</label>
                <input type="email" name="email" id="email" class="form-control"
                       placeholder="Email" value="<?php echo htmlspecialchars($email); ?>" required>
              </div>

              <div class="mb-3">
                <label for="password" class="visually-hidden">Password</label>
                <!-- type="password" shows dots instead of letters.
                     the password is not put back in the box after an error. -->
                <input type="password" name="password" id="password" class="form-control"
                       placeholder="Password (at least 8 characters)" minlength="8" required>
              </div>

              <div class="mb-3">
                <label for="confirm_password" class="visually-hidden">Confirm password</label>
                <input type="password" name="confirm_password" id="confirm_password" class="form-control"
                       placeholder="Confirm Password" minlength="8" required>
              </div>

              <div class="text-center">
                <button type="submit">Create Account</button>
              </div>

            </form>
            <?php } ?>

            <p class="text-center mt-3">Already have an account? <a href="index.php">Log in</a></p>

          </div>
        </div>
      </div>

    </section>
    <!-- End Sign Up Section -->

<?php
include "includes/footer.php";
?>