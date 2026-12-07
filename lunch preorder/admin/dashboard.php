<?php
/*
   dashboard.php for staff

   Staff can now change an order's status with buttons:
     Pending -> Ready, Hold, Cancel
     Ready   -> Collected, Hold
     Held     -> Collected, Cancel
   Collected and Cancelled orders are finished, so they get no buttons.

   Notice the "../" in the include lines: this file is inside the admin folder,
   so it has to go up one folder to find the includes folder.
*/

// Only staff may see this page
include "../includes/admin_check.php";

// Connect to the database (creates $conn)
include "../includes/db.php";

$page_title = "Orders";

// Today's date in the form the database uses, and in a nicer form to show on the page.
$today_date = date("Y-m-d");
$today_text = date("l, j F Y");

// The time right now, for example "12:07". Used to spot late orders.
$now = date("H:i");



// STATUS BUTTON 
// Each button is a tiny form that sends two hidden values:
//   order_id   = which order
//   new_status = what to change it to


// The only statuses a button is allowed to set
$allowed = array("Ready", "Held", "Collected", "Cancelled");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["order_id"]) && isset($_POST["new_status"])) {

    $order_id = (int)$_POST["order_id"];
    $new_status = $_POST["new_status"];

    // The note is only used by the Hold button
    $staff_note = "";
    if (isset($_POST["staff_note"])) {
        $staff_note = substr(trim($_POST["staff_note"]), 0, 255);
    }

    // Only continue if the new status is one of OUR four (a stranger cannot make up a status)
    if (in_array($new_status, $allowed)) {

        // status in ('Pending','Ready','Held')" means to only change orders that are not finished.
        // A collected or cancelled order can never be changed again.
        if ($new_status == "Collected") {
            // Also save the date and time it was collected. NOW() is the database's clock.
            $update = mysqli_prepare($conn, "UPDATE orders SET Status = ?, CollectedAt = NOW()
                                             WHERE OrderID = ? AND Status IN ('Pending','Ready','Held')");
            mysqli_stmt_bind_param($update, "si", $new_status, $order_id);   

        } elseif ($new_status == "Held") {
            // Also save the staff note
            $update = mysqli_prepare($conn, "UPDATE orders SET Status = ?, StaffNote = ?
                                             WHERE OrderID = ? AND Status IN ('Pending','Ready','Held')");
            mysqli_stmt_bind_param($update, "ssi", $new_status, $staff_note, $order_id);

        } else {
            // Ready or Cancelled
            $update = mysqli_prepare($conn, "UPDATE orders SET Status = ?
                                             WHERE OrderID = ? AND Status IN ('Pending','Ready','Held')");
            mysqli_stmt_bind_param($update, "si", $new_status, $order_id);
        }

        mysqli_stmt_execute($update);
    }

    // Reload the page so a refresh does not repeat the change
    header("Location: dashboard.php?updated=1");
    exit;
}



// COUNT TODAY'S ORDERS BY STATUS
// All the counts start at 0.
$counts = array("Pending" => 0, "Ready" => 0, "Held" => 0, "Collected" => 0, "Cancelled" => 0);

// grouping by status -  make one row for each different status, with COUNT(*) counting its orders.
$count_stmt = mysqli_prepare($conn, "SELECT Status, COUNT(*) AS total FROM orders WHERE PickupDate = ? GROUP BY Status");
mysqli_stmt_bind_param($count_stmt, "s", $today_date);
mysqli_stmt_execute($count_stmt);
$count_result = mysqli_stmt_get_result($count_stmt);

while ($row = mysqli_fetch_assoc($count_result)) {
    // Put each count in its named place, for example $counts["Pending"] = 3
    $counts[$row["Status"]] = $row["total"];
}



// get today's orders (with the customer's name), earliest pickup first

$order_stmt = mysqli_prepare($conn, "SELECT orders.OrderID, orders.PickupTime, orders.TotalPrice, orders.Status,
                                            orders.Notes, orders.StaffNote, users.FullName
                                     FROM orders
                                     JOIN users ON orders.UserID = users.UserID
                                     WHERE orders.PickupDate = ?
                                     ORDER BY orders.PickupTime, orders.OrderID");
mysqli_stmt_bind_param($order_stmt, "s", $today_date);
mysqli_stmt_execute($order_stmt);
$orders = mysqli_stmt_get_result($order_stmt);

// Staff header
include "../includes/admin_header.php";
?>

    <!-- page title -->
    <div class="page-title" data-aos="fade">
      <div class="container">
        <h1>Orders</h1>
        <nav class="breadcrumbs">
          <ol>
            <li>Staff</li>
            <li class="current">Orders</li>
          </ol>
        </nav>
      </div>
    </div>

    <!-- orders= -->
    <section id="orders" class="section">

      <div class="container section-title" data-aos="fade-up">
        <h2>Orders</h2>
        <p><span>Orders for</span> <span class="description-title"><?php echo $today_text; ?></span></p>
      </div>

      <div class="container">

        <?php if (isset($_GET["updated"])) { ?>
          <div class="alert alert-success">The order has been updated.</div>
        <?php } ?>

        <!-- counters -->
        <!-- Four small boxes, one per status. "col-6 col-md-3" = 2 per row on phones, 4 per row on larger screens. -->
        <div class="row gy-3 mb-4 text-center">
          <div class="col-6 col-md-3">
            <div class="border rounded p-3">
              <span class="badge bg-warning text-dark">Pending</span>
              <h3 class="mt-2 mb-0"><?php echo $counts["Pending"]; ?></h3>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="border rounded p-3">
              <span class="badge bg-success">Ready</span>
              <h3 class="mt-2 mb-0"><?php echo $counts["Ready"]; ?></h3>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="border rounded p-3">
              <span class="badge bg-secondary">Held</span>
              <h3 class="mt-2 mb-0"><?php echo $counts["Held"]; ?></h3>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="border rounded p-3">
              <span class="badge bg-dark">Collected</span>
              <h3 class="mt-2 mb-0"><?php echo $counts["Collected"]; ?></h3>
            </div>
          </div>
        </div>

        <?php if (mysqli_num_rows($orders) == 0) { ?>

          <p class="text-center">There are no orders for today yet.</p>

        <?php } else { ?>

        <!-- table of orders -->
        <div class="table-responsive">
          <table class="table table-striped align-middle">
            <thead>
              <tr>
                <th>Pickup</th>
                <th>Order Number</th>
                <th>Customer</th>
                <th>Meals</th>
                <th>Total</th>
                <th>Status</th>
                <th>Notes</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>

              <?php
              // loop: one row for each order
              while ($order = mysqli_fetch_assoc($orders)) {

                  // Build the list of meals for this order,
                  $meal_result = mysqli_query($conn, "SELECT menu_items.ItemName, order_items.Quantity
                                                      FROM order_items
                                                      JOIN menu_items ON order_items.ItemID = menu_items.ItemID
                                                      WHERE order_items.OrderID = " . (int)$order["OrderID"]);
                  $meals = "";
                  while ($meal_row = mysqli_fetch_assoc($meal_result)) {
                      if ($meals != "") {
                          $meals = $meals . ", ";
                      }
                      $meals = $meals . $meal_row["ItemName"];
                      if ($meal_row["Quantity"] > 1) {
                          $meals = $meals . " (x" . $meal_row["Quantity"] . ")";
                      }
                  }

                  
                  //shortened version of time, since in the database it has hours, minutes, and seconds, but we only need hours and minutes.
                  $pickup_short = substr($order["PickupTime"], 0, 5);

                  // late orders
                  // Late = the pickup time has passed and the order is still pending or ready.
                  $is_late = false;
                  if (($order["Status"] == "Pending" || $order["Status"] == "Ready") && $pickup_short < $now) {
                      $is_late = true;
                  }

                  // Colour for the status label
                  $badge = "bg-secondary";
                  if ($order["Status"] == "Pending") {
                      $badge = "bg-warning text-dark";
                  } elseif ($order["Status"] == "Ready") {
                      $badge = "bg-success";
                  } elseif ($order["Status"] == "Collected") {
                      $badge = "bg-dark";
                  } elseif ($order["Status"] == "Cancelled") {
                      $badge = "bg-danger";
                  }
              ?>
                <!-- "table-danger" turns the row light red. It is only added when the order is late. -->
                <tr <?php if ($is_late) { echo 'class="table-danger"'; } ?>>
                  <td>
                    <?php echo date("g:i A", strtotime($order["PickupTime"])); ?>
                    <?php if ($is_late) { ?>
                      <span class="badge bg-danger">Late</span>
                    <?php } ?>
                  </td>
                  <td><?php echo $order["OrderID"]; ?></td>
                  <td><?php echo htmlspecialchars($order["FullName"]); ?></td>
                  <td><?php echo htmlspecialchars($meals); ?></td>
                  <td>$<?php echo number_format($order["TotalPrice"], 2); ?></td>
                  <td><span class="badge <?php echo $badge; ?>"><?php echo $order["Status"]; ?></span></td>
                  <td>
                    <?php
                    // Show the customer's note and the staff note if they exist
                    if (!empty($order["Notes"])) {
                        echo "Customer: " . htmlspecialchars($order["Notes"]) . "<br>";
                    }
                    if (!empty($order["StaffNote"])) {
                        echo "Staff: " . htmlspecialchars($order["StaffNote"]);
                    }
                    ?>
                  </td>

                  <!-- each button is its own small form. Which buttons show depends on the status. -->
                  <td>
                    <div class="d-flex flex-wrap gap-1">

                      <?php if ($order["Status"] == "Pending") { ?>
                        <!-- the food is ready -->
                        <form action="dashboard.php" method="post">
                          <input type="hidden" name="order_id" value="<?php echo $order["OrderID"]; ?>">
                          <input type="hidden" name="new_status" value="Ready">
                          <button type="submit" class="btn btn-sm btn-success" data-bs-toggle="tooltip" title="The food is packed and waiting">Ready</button>
                        </form>
                      <?php } ?>

                      <?php if ($order["Status"] == "Ready" || $order["Status"] == "Held") { ?>
                        <!-- collected -  the customer picked it up.
                             onsubmit shows an "Are you sure?" box. If the staff click Cancel in it, nothing is sent. -->
                        <form action="dashboard.php" method="post" onsubmit="return confirm('Mark order #<?php echo $order["OrderID"]; ?> as collected?');">
                          <input type="hidden" name="order_id" value="<?php echo $order["OrderID"]; ?>">
                          <input type="hidden" name="new_status" value="Collected">
                          <button type="submit" class="btn btn-sm btn-dark" data-bs-toggle="tooltip" title="The customer picked it up">Collected</button>
                        </form>
                      <?php } ?>

                      <?php if ($order["Status"] == "Pending" || $order["Status"] == "Ready") { ?>
                        <!-- hold -  the pickup time passed and the food is being kept aside.
                             This form also has a box for a short note. -->
                        <form action="dashboard.php" method="post" class="d-flex gap-1">
                          <input type="hidden" name="order_id" value="<?php echo $order["OrderID"]; ?>">
                          <input type="hidden" name="new_status" value="Held">
                          <input type="text" name="staff_note" class="form-control form-control-sm" placeholder="Note (optional)" maxlength="255">
                          <button type="submit" class="btn btn-sm btn-secondary" data-bs-toggle="tooltip" title="The pickup time passed and the food is kept aside">Hold</button>
                        </form>
                      <?php } ?>

                      <?php if ($order["Status"] == "Pending" || $order["Status"] == "Held") { ?>
                        <!-- CANCEL -->
                        <form action="dashboard.php" method="post" onsubmit="return confirm('Cancel order #<?php echo $order["OrderID"]; ?>?');">
                          <input type="hidden" name="order_id" value="<?php echo $order["OrderID"]; ?>">
                          <input type="hidden" name="new_status" value="Cancelled">
                          <button type="submit" class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Cancel this order">Cancel</button>
                        </form>
                      <?php } ?>

                      <?php if ($order["Status"] == "Collected" || $order["Status"] == "Cancelled") { ?>
                        -
                      <?php } ?>

                    </div>
                  </td>
                </tr>
              <?php
              }
              ?>

            </tbody>
          </table>
        </div>

        <?php } // end of: if (mysqli_num_rows($orders) == 0) ... else ?>

      </div>

    </section>
    <!-- End Orders Section -->

<?php
include "../includes/admin_footer.php";
?>