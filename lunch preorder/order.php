<?php
/*
   
   1) checks and setup
   2) if a form was submitted: place an order, or cancel an order
   3) ask the database for today's meals
   4) the visible page

   The PHP that handles forms comes before the header is included,
   because after saving we send the visitor to another page with header(),
   and that only works before any HTML has been sent.
*/

// Only logged-in customers may see this page
include "includes/auth_check.php";

// Connect to the database (creates $conn)
include "includes/db.php";

$page_title = "Order";

// WHAT DAY IS IT?  (1 = Monday ... 7 = Sunday)
$today = date("N");
$today_text = date("l, j F Y");     // for example: Monday, 16 November 2026

//pickup times (24-hour).
$slots = array("11:30", "11:45", "12:00", "12:15", "12:30", "12:45",
               "13:00", "13:15", "13:30", "13:45", "14:00");

// The time right now, written the same way"
$now = date("H:i");

// Messages shown at the top of the page
$error = "";
$success = "";

// After an order is placed or cancelled, we send the visitor back to this page

if (isset($_GET["placed"])) {
    $success = "Your order #" . (int)$_GET["placed"] . " has been placed. You can see it under My Orders below.";
}
if (isset($_GET["cancelled"])) {
    $success = "Your order has been cancelled.";
}



// submiting a form sends the visitor back to this page, so we can check for the post data here

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    
    // place an order. The form has name="place_order" on the submit button, so we know it was that form.
    // The Place Order button has name="place_order", so it only exists in $_POST when that button was used.
    
    if (isset($_POST["place_order"])) {

        // Read the form. We use isset() first, so a missing box does not cause an error.
        $pickup_time = "";
        if (isset($_POST["pickup_time"])) {
            $pickup_time = $_POST["pickup_time"];
        }

        $notes = "";
        if (isset($_POST["notes"])) {
            $notes = trim($_POST["notes"]);
            $notes = substr($notes, 0, 255);      // keep only the first 255 characters
        }

        // The meals arrive as an array of item_id numbers
        $ticked = array();
        if (isset($_POST["items"])) {
            $ticked = array_unique($_POST["items"]);   // array_unique removes any repeats
        }

        //incase the browser sends invalid data, everything is checked again here.
        if ($today > 5) {
            $error = "Lunch is only served Monday to Friday.";

        } elseif (!in_array($pickup_time, $slots) || $pickup_time <= $now) {
            // in_array checks the time is one of our authorized times, and  the second part checks it has not passed
            $error = "Please choose a pickup time that has not passed.";

//this part checks if any meals were ticked.
        } elseif (count($ticked) == 0) {
            $error = "Please tick at least one meal.";

        } else {
            // working out the actual price based on what is in the database.
            // Although the prices on the page are accurate compared to the database value, these are only for show purposes. Here we look up each meal again.
            $total = 0;
            $order_rows = array();      // a list of the meals to save

            foreach ($ticked as $item_id) {
                $item_id = (int)$item_id;    // make sure it is a whole number

                // database check to see if this meal is on today's menu and is available. If not, we stop checking and show an error.
                $check = mysqli_prepare($conn, "SELECT menu_items.Price, menu_items.ExtraPrice
                                                FROM menu_items
                                                JOIN menu_schedule ON menu_items.ItemID = menu_schedule.ItemID
                                                WHERE menu_items.ItemID = ?
                                                AND menu_schedule.DayNumber = ?
                                                AND menu_items.IsAvailable = 1");
                mysqli_stmt_bind_param($check, "ii", $item_id, $today);   // "ii" = two whole numbers
                mysqli_stmt_execute($check);
                $found = mysqli_stmt_get_result($check);
                $meal = mysqli_fetch_assoc($found);      // the meal's prices, or nothing if not found

                if (!$meal) {
                    $error = "One of the meals you chose is not on today's menu.";
                    break;                               // stop checking
                }

                // How many extras? (default 0). Keep it between 0 and 10.
                $extras = 0;
                if (isset($_POST["extras_" . $item_id])) {
                    $extras = (int)$_POST["extras_" . $item_id];
                }
                if ($extras < 0) {
                    $extras = 0;
                }
                if ($extras > 10) {
                    $extras = 10;
                }

                // Price = one portion + (extras x extra price)
                $line_price = $meal["Price"] + ($extras * $meal["ExtraPrice"]);
                $total = $total + $line_price;

                // Add this meal to the list to save: item id, total portions, extras, price
                $order_rows[] = array($item_id, 1 + $extras, $extras, $line_price);
            }

            // If every meal passed the checks, SAVE THE ORDER
            if ($error == "") {

                $user_id = $_SESSION["user_id"];
                $pickup_date = date("Y-m-d");     // orders are always for today

                // Save the order itself. The status is 'Pending' by default (set in the database).
                // "isssd" = whole number, text, text, text, decimal number
                $save_order = mysqli_prepare($conn, "INSERT INTO orders (UserID, PickupDate, PickupTime, Notes, TotalPrice) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($save_order, "isssd", $user_id, $pickup_date, $pickup_time, $notes, $total);
                mysqli_stmt_execute($save_order);

                // The database gave the new order its number. Ask for it.
                $order_id = mysqli_insert_id($conn);

                // Save each meal of the order
                foreach ($order_rows as $row) {
                    $save_meal = mysqli_prepare($conn, "INSERT INTO order_items (OrderID, ItemID, Quantity, Extras, LinePrice) VALUES (?, ?, ?, ?, ?)");
                    mysqli_stmt_bind_param($save_meal, "iiiid", $order_id, $row[0], $row[1], $row[2], $row[3]);
                    mysqli_stmt_execute($save_meal);
                }

                // Send the visitor back to this page. This stops the order being saved TWICE
                // if they refresh the page.
                header("Location: order.php?placed=" . $order_id);
                exit;
            }
        }
    }

    // ------------------------------------------------------------------
    // B) CANCEL AN ORDER
    // ------------------------------------------------------------------
    if (isset($_POST["cancel_order_id"])) {

        $cancel_id = (int)$_POST["cancel_order_id"];
        $user_id = $_SESSION["user_id"];

        // Only cancel if the order belongs to THIS customer AND is still Pending.
        // Without "user_id = ?", a customer could cancel someone else's order.
        $cancel = mysqli_prepare($conn, "UPDATE orders SET Status = 'Cancelled' WHERE OrderID = ? AND UserID = ? AND Status = 'Pending'");
        mysqli_stmt_bind_param($cancel, "ii", $cancel_id, $user_id);
        mysqli_stmt_execute($cancel);

        header("Location: order.php?cancelled=1");
        exit;
    }
}


// =====================================================================
// 3) ASK THE DATABASE FOR TODAY'S MEALS (to show on the page)
// =====================================================================
$show_form = false;
$closed_message = "";

if ($today > 5) {
    $closed_message = "Lunch is served Monday to Friday. Please come back on Monday to place an order.";

} else {
    $sql = "SELECT menu_items.*
            FROM menu_items
            JOIN menu_schedule ON menu_items.ItemID = menu_schedule.ItemID
            WHERE menu_schedule.DayNumber = " . (int)$today . "
            AND menu_items.IsAvailable = 1
            ORDER BY menu_items.ItemID";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 0) {
        $closed_message = "There are no meals on the menu right now. Please check back later.";
    } else {
        $show_form = true;
    }
}

// Shared header
include "includes/header.php";
?>

    <!-- ===================== PAGE TITLE BANNER ===================== -->
    <div class="page-title" data-aos="fade">
      <div class="container">
        <h1>Order</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="home.php">Home</a></li>
            <li class="current">Order</li>
          </ol>
        </nav>
      </div>
    </div>

    <?php if ($error != "" || $success != "") { ?>
      <!-- Messages: red for an error, green for success -->
      <div class="container mt-4">
        <?php if ($error != "") { ?>
          <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php } ?>
        <?php if ($success != "") { ?>
          <div class="alert alert-success"><?php echo $success; ?></div>
        <?php } ?>
      </div>
    <?php } ?>

    <?php if (!$show_form) { ?>

      <section id="closed" class="section">
        <div class="container text-center">
          <p><?php echo $closed_message; ?></p>
        </div>
      </section>

    <?php } else { ?>

    <form action="order.php" method="post" id="order-form">

      <!-- ===================== STEP 1: CHOOSE MEALS ===================== -->
      <section id="choose-meals" class="section">

        <div class="container section-title" data-aos="fade-up">
          <h2>Place Your Order</h2>
          <p><span>1. Choose Your</span> <span class="description-title">Meals</span></p>
        </div>

        <div class="container">
          <p class="text-center">Tick the meals you want. Each comes with one portion. Use + and - to add or remove extra portions.</p>

          <div class="row gy-4">

            <?php
            while ($item = mysqli_fetch_assoc($result)) {
            ?>
              <div class="col-lg-4 col-md-6">

                <div class="card h-100 order-item"
                     data-price="<?php echo $item["Price"]; ?>"
                     data-extra="<?php echo $item["ExtraPrice"]; ?>">

                  <img src="assets/img/menu/<?php echo htmlspecialchars($item["ImageFile"]); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($item["ItemName"]); ?>">

                  <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($item["ItemName"]); ?></h5>
                    <p class="mb-2"><strong>$<?php echo number_format($item["Price"], 2); ?></strong> for one portion</p>

                    <div class="form-check mb-3">
                      <input class="form-check-input item-check" type="checkbox"
                             name="items[]" value="<?php echo $item["ItemID"]; ?>"
                             id="item_<?php echo $item["ItemID"]; ?>">
                      <label class="form-check-label" for="item_<?php echo $item["ItemID"]; ?>">Add to my order</label>
                    </div>

                    <p class="mb-1 small">
                      <?php echo htmlspecialchars($item["ExtraLabel"]); ?>
                      (+$<?php echo number_format($item["ExtraPrice"], 2); ?> each)
                    </p>
                    <div class="input-group input-group-sm mb-3 extras-box">
                      <button type="button" class="btn btn-outline-secondary minus-btn" data-bs-toggle="tooltip" title="Remove one extra portion" aria-label="Remove one extra portion">-</button>
                      <input type="text" class="form-control text-center extras-count"
                             name="extras_<?php echo $item["ItemID"]; ?>" value="0" readonly>
                      <button type="button" class="btn btn-outline-secondary plus-btn" data-bs-toggle="tooltip" title="Add one extra portion" aria-label="Add one extra portion">+</button>
                    </div>

                    <p class="mb-0">Your price: <strong class="line-total">$0.00</strong></p>
                  </div>

                </div>
              </div>
            <?php
            }
            ?>

          </div>
        </div>

      </section>
      <!-- End Choose Meals -->


      <!-- ===================== STEP 2: PICKUP DETAILS ===================== -->
      <section id="pickup-details" class="book-a-table section">

        <div class="container section-title" data-aos="fade-up">
          <h2>Pickup</h2>
          <p><span>2. Choose Your</span> <span class="description-title">Pickup Time</span></p>
        </div>

        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-6 php-email-form">

              <p><strong>Pickup date:</strong> <?php echo $today_text; ?> (pickup only, we do not deliver)</p>

              <div class="mb-3">
                <label for="pickup_time" class="form-label" data-bs-toggle="tooltip" title="Only times that have not passed yet are shown">Pickup time</label>
                <select class="form-select" name="pickup_time" id="pickup_time" required>
                  <option value="" selected disabled>Choose a time</option>

                  <?php
                  $slots_left = 0;

                  foreach ($slots as $slot) {
                      if ($slot > $now) {
                          $slots_left = $slots_left + 1;
                          $label = date("g:i A", strtotime($slot));
                  ?>
                          <option value="<?php echo $slot; ?>"><?php echo $label; ?></option>
                  <?php
                      }
                  }
                  ?>
                </select>

                <?php if ($slots_left == 0) { ?>
                  <p class="text-danger mt-2">There are no pickup times left today.</p>
                <?php } ?>
              </div>

              <div class="mb-3">
                <label for="notes" class="form-label">Notes (optional)</label>
                <textarea class="form-control" name="notes" id="notes" rows="3" placeholder="Anything we should know? For example: no onions."></textarea>
              </div>

              <div class="text-center">
                <p><strong>Total: <span id="order-total">$0.00</span></strong></p>
                <!-- name="place_order" is how PHP knows THIS button was used -->
                <button type="submit" name="place_order" <?php if ($slots_left == 0) { echo "disabled"; } ?>>Place Order</button>
              </div>

            </div>
          </div>
        </div>

      </section>
      <!-- End Pickup Details -->

    </form>

    <?php } // end of: if (!$show_form) ... else ?>


    <!-- ===================== MY ORDERS SECTION ===================== -->
    <section id="my-orders" class="section">

      <div class="container section-title" data-aos="fade-up">
        <h2>My Orders</h2>
        <p><span>Your</span> <span class="description-title">Order History</span></p>
      </div>

      <div class="container" data-aos="fade-up">

        <?php
        // Get this customer's 10 newest orders.
        // "WHERE user_id = ?" means we only get THEIR orders, never anyone else's.
        $my_user_id = $_SESSION["user_id"];
        $my_stmt = mysqli_prepare($conn, "SELECT OrderID, PickupDate, PickupTime, TotalPrice, Status
                                          FROM orders
                                          WHERE UserID = ?
                                          ORDER BY OrderID DESC
                                          LIMIT 10");
        mysqli_stmt_bind_param($my_stmt, "i", $my_user_id);
        mysqli_stmt_execute($my_stmt);
        $my_orders = mysqli_stmt_get_result($my_stmt);

        if (mysqli_num_rows($my_orders) == 0) {
        ?>
          <p class="text-center">You have not placed any orders yet.</p>
        <?php
        } else {
        ?>

        <div class="table-responsive">
          <table class="table table-striped align-middle">
            <thead>
              <tr>
                <th>Order #</th>
                <th>Meals</th>
                <th>Pickup</th>
                <th>Total</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>

              <?php
              // LOOP: one table row for each order
              while ($order = mysqli_fetch_assoc($my_orders)) {

                  // Get the meals in this order and join their names into one line of text
                  $meal_result = mysqli_query($conn, "SELECT menu_items.ItemName, order_items.Quantity
                                                      FROM order_items
                                                      JOIN menu_items ON order_items.ItemID = menu_items.ItemID
                                                      WHERE order_items.OrderID = " . (int)$order["OrderID"]);
                  $meals = "";
                  while ($meal_row = mysqli_fetch_assoc($meal_result)) {
                      if ($meals != "") {
                          $meals = $meals . ", ";          // put a comma between meals
                      }
                      $meals = $meals . $meal_row["ItemName"];
                      if ($meal_row["Quantity"] > 1) {
                          $meals = $meals . " (x" . $meal_row["Quantity"] . ")";
                      }
                  }

                  // Pick a colour for the status label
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
                <tr>
                  <td><?php echo $order["OrderID"]; ?></td>
                  <td><?php echo htmlspecialchars($meals); ?></td>
                  <td><?php echo date("D j M", strtotime($order["PickupDate"])) . ", " . date("g:i A", strtotime($order["PickupTime"])); ?></td>
                  <td>$<?php echo number_format($order["TotalPrice"], 2); ?></td>
                  <td><span class="badge <?php echo $badge; ?>"><?php echo $order["Status"]; ?></span></td>
                  <td>
                    <?php if ($order["Status"] == "Pending") { ?>
                      <!-- A small form with one hidden value: which order to cancel.
                           onsubmit shows a "Are you sure?" box first. -->
                      <form action="order.php" method="post" onsubmit="return confirm('Cancel this order?');">
                        <input type="hidden" name="cancel_order_id" value="<?php echo $order["OrderID"]; ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                      </form>
                    <?php } else { ?>
                      -
                    <?php } ?>
                  </td>
                </tr>
              <?php
              }
              ?>

            </tbody>
          </table>
        </div>

        <?php
        } // end of: if (mysqli_num_rows($my_orders) == 0) ... else
        ?>

      </div>

    </section>
    <!-- End My Orders Section -->

<?php
include "includes/footer.php";
?>