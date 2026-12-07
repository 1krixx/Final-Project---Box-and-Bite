<?php
/*
     the staff Messages page

   Shows the messages customers sent from the Contact page, newest first.
   This page only reads from the messages table. It changes nothing.
*/

// Only staff may see this page
include "../includes/admin_check.php";

// Connect to the database (creates $conn)
include "../includes/db.php";

$page_title = "Messages";

// Get the 100 newest messages. DESC means "newest first" (biggest id first).
// LIMIT 100 stops the page from getting too long.
$messages = mysqli_query($conn, "SELECT MessageID, SenderName, Email, MessageText, SentAt FROM messages ORDER BY MessageID DESC LIMIT 100");

// Staff header
include "../includes/admin_header.php";
?>

    <!--  page title  -->
    <div class="page-title" data-aos="fade">
      <div class="container">
        <h1>Messages</h1>
        <nav class="breadcrumbs">
          <ol>
            <li>Staff</li>
            <li class="current">Messages</li>
          </ol>
        </nav>
      </div>
    </div>

    <!--  messages  -->
    <section id="messages" class="section">

      <div class="container section-title" data-aos="fade-up">
        <h2>Messages</h2>
        <p><span>Messages from</span> <span class="description-title">Customers</span></p>
      </div>

      <div class="container">

        <?php if (mysqli_num_rows($messages) == 0) { ?>

          <p class="text-center">No messages yet.</p>

        <?php } else { ?>

        <!-- mysqli_num_rows() counts how many messages came back -->
        <p><?php echo mysqli_num_rows($messages); ?> message(s), newest first.</p>

        <div class="table-responsive">
          <table class="table table-striped align-top">
            <thead>
              <tr>
                <th>Received</th>
                <th>From</th>
                <th>Message</th>
                <th>Reply</th>
              </tr>
            </thead>
            <tbody>

              <?php
              // LOOP: one table row for each message
              while ($msg = mysqli_fetch_assoc($messages)) {
              ?>
                <tr>
                  <td><?php echo date("D j M Y, g:i A", strtotime($msg["SentAt"])); ?></td>
                  <td>
                    <?php echo htmlspecialchars($msg["SenderName"]); ?><br>
                    <small class="text-muted"><?php echo htmlspecialchars($msg["Email"]); ?></small>
                  </td>
                  <td>
                    <!-- htmlspecialchars() makes any HTML typed by the customer show as plain text.
                         nl2br() then turns the customer's line breaks into <br> so paragraphs still show. -->
                    <?php echo nl2br(htmlspecialchars($msg["MessageText"])); ?>
                  </td>
                  <td>
                    <!-- mailto: opens the staff member's email program with this address filled in -->
                    <a href="mailto:<?php echo htmlspecialchars($msg["Email"]); ?>" class="btn btn-sm btn-outline-danger">Reply</a>
                  </td>
                </tr>
              <?php
              }
              ?>

            </tbody>
          </table>
        </div>

        <?php } // end of: if (mysqli_num_rows($messages) == 0) ... else ?>

      </div>

    </section>
    <!-- End Messages Section -->

<?php
include "../includes/admin_footer.php";
?>