<?php
/*
   the contact form.   (saves messages in the database)

   The staff will read these messages later, on their Messages page. (admin/messages.php)
*/

// Only logged-in customers may see this page
include "includes/auth_check.php";

// Connect to the database (creates $conn)
include "includes/db.php";

$page_title = "Contact";

// Messages shown at the top of the form
$error = "";
$success = "";

// After a message is sent, we come back to this page with ?sent=1 in the address
if (isset($_GET["sent"])) {
    $success = "Thank you! Your message has been sent. We will get back to you soon.";
}

// The form boxes start with the customer's name filled in (it was saved when they logged in).
// The other boxes start empty.
$name = $_SESSION["full_name"];
$email = "";
$message = "";

// This block only runs when the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Read what the customer typed. trim() removes spaces from the start and end.
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $message = trim($_POST["message"]);

    // CHECK THE DETAILS (the same style of checks as the sign-up page)
    if ($name == "" || $email == "" || $message == "") {
        $error = "Please fill in all the boxes.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";

    } elseif (strlen($message) > 1000) {
        $error = "Your message is too long. Please keep it under 1000 characters.";

    } else {
        // SAVE THE MESSAGE. The three "?" are filled in separately (this keeps the database safe).
        // "sss" = three pieces of text. sent_at fills itself in (the database sets the date and time).
        $save = mysqli_prepare($conn, "INSERT INTO messages (SenderName, Email, MessageText) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($save, "sss", $name, $email, $message);
        mysqli_stmt_execute($save);

        // Go back to this page so a refresh does not send the message twice
        header("Location: contact.php?sent=1");
        exit;
    }
}

// Shared header
include "includes/header.php";
?>

    <!-- page title -->
    <div class="page-title" data-aos="fade">
      <div class="container">
        <h1>Contact</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="home.php">Home</a></li>
            <li class="current">Contact</li>
          </ol>
        </nav>
      </div>
    </div>

    <!-- contact  -->
    <section id="contact" class="contact section">

      <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
        <p><span>Any Questions/Queries?</span> <span class="description-title">Get in Touch with Us!</span></p>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <!--  info boxes -->
        <div class="row gy-4">

          <div class="col-md-6">
            <div class="info-item d-flex align-items-center" data-aos="fade-up" data-aos-delay="200">
              <i class="icon bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Pickup Address</h3>
                <p>Grenville Street, St. George</p>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="info-item d-flex align-items-center" data-aos="fade-up" data-aos-delay="300">
              <i class="icon bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>Call Us</h3>
                <p>(473) 425-9747</p>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="info-item d-flex align-items-center" data-aos="fade-up" data-aos-delay="400">
              <i class="icon bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Email Us</h3>
                <p>info@boxandbite.com</p>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="info-item d-flex align-items-center" data-aos="fade-up" data-aos-delay="500">
              <i class="icon bi bi-clock flex-shrink-0"></i>
              <div>
                <h3>Lunch Hours</h3>
                <p><strong>Mon-Fri:</strong> 11:30AM - 2:00PM; <strong>Sat-Sun:</strong> Closed</p>
              </div>
            </div>
          </div>

        </div>

        <!-- google map -->
        <p class="text-center mt-4">
          <i class="bi bi-map"></i>
          <a href="https://www.google.com/maps/search/?api=1&query=Grenada" target="_blank">View our pickup location on Google Maps</a>
        </p>

        <!-- ---------- MESSAGES (red for an error, green after sending) ---------- -->
        <?php if ($error != "") { ?>
          <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php } ?>

        <?php if ($success != "") { ?>
          <div class="alert alert-success"><?php echo $success; ?></div>
        <?php } ?>

        <!-- contact form -->
        <form action="contact.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="600">
          <div class="row gy-4">

            <div class="col-md-6">
              <label for="name" class="visually-hidden">Your name</label>
              <!-- value="..." puts back what is in $name. htmlspecialchars() keeps special characters from breaking the page. -->
              <input type="text" name="name" id="name" class="form-control" placeholder="Your Name"
                     value="<?php echo htmlspecialchars($name); ?>" required>
            </div>

            <div class="col-md-6">
              <label for="email" class="visually-hidden">Your email</label>
              <input type="email" name="email" id="email" class="form-control" placeholder="Your Email"
                     value="<?php echo htmlspecialchars($email); ?>" required>
            </div>

            <div class="col-md-12">
              <label for="message" class="visually-hidden">Your message</label>
              <!-- A textarea has no value="...". Its text goes between the tags. -->
              <textarea name="message" id="message" class="form-control" rows="6" placeholder="Message" required><?php echo htmlspecialchars($message); ?></textarea>
            </div>

            <div class="col-md-12 text-center">
              <button type="submit">Send Message</button>
            </div>

          </div>
        </form>

      </div>

    </section>
    <!-- End Contact Section -->

<?php
include "includes/footer.php";
?>