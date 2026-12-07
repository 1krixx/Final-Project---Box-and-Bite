 
 <?php
/*
    the staff Daily Menu page

   What staff can do here:
   - tick or untick "Available" for a meal (untick = sold out, it disappears from the
     Menu and Order pages straight away)
   - mark a meal as a "Special" (shows a red label on the Menu page)
   - change a meal's price and the price of one extra portion
   - press one button to make every meal available again
   - ADD A new meal and choose the days it is served 

   - change the days that a meal is served (additional features)
   - DELETE a meal that has never been ordered (also additional features)

   Which meals are served on which day comes from the menu_schedule table.
*/

// Only staff may see this page
include "../includes/admin_check.php";

// Connect to the database (creates $conn)
include "../includes/db.php";

$page_title = "Daily Menu";

// Today's number (1 = Monday ... 7 = Sunday) and a list of short day names
$today = date("N");
$day_names = array(1 => "Mon", 2 => "Tue", 3 => "Wed", 4 => "Thu", 5 => "Fri");

$error = "";
$success = "";

// The boxes of the "Add a new meal" form. They start empty. If the form has a mistake,
// we fill them with what the staff typed, so they do not have to type it all again.
$new_name = "";
$new_category = "Mains";
$new_price = "";
$new_extra_label = "Extra serving";
$new_extra_price = "";
$new_image = "";
$new_days = array();
$add_failed = false;      // becomes true if adding the meal fails, so the form stays open

// Messages after a save (we come back here with ?saved=1 or ?reset=1 in the address)
if (isset($_GET["saved"])) {
    $success = "The changes have been saved.";
}
if (isset($_GET["reset"])) {
    $success = "Every meal is available again.";
}
if (isset($_GET["added"])) {
    $success = "The new meal has been added.";
}
if (isset($_GET["deleted"])) {
    $success = "The meal has been deleted.";
}



// button was clicked

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["action"])) {

    
    // 1) SAVE ONE MEAL
    
    if ($_POST["action"] == "save_item") {

        $item_id = (int)$_POST["item_id"];
        $price = $_POST["price"];
        $extra_price = $_POST["extra_price"];

        // A tick box is only sent when it is ticked. isset() tells us if it was.
        // If it was ticked we save 1, if not we save 0.
        $is_available = 0;
        if (isset($_POST["is_available"])) {
            $is_available = 1;
        }
        $is_special = 0;
        if (isset($_POST["is_special"])) {
            $is_special = 1;
        }

        // The ticked days arrive as a list. Keep only the numbers 1 to 5 (Monday to Friday).
        $save_days = array();
        if (isset($_POST["days"]) && is_array($_POST["days"])) {
            foreach ($_POST["days"] as $day) {
                $day = (int)$day;
                if ($day >= 1 && $day <= 5) {
                    $save_days[] = $day;
                }
            }
            $save_days = array_unique($save_days);
        }

        // CHECK THE PRICES: they must be numbers between 0 and 999.99
        // is_numeric() checks that the text is a number.
        if (!is_numeric($price) || !is_numeric($extra_price)) {
            $error = "Prices must be numbers, for example 12.50.";

        } elseif ($price < 0 || $price > 999.99 || $extra_price < 0 || $extra_price > 999.99) {
            $error = "Prices must be between 0 and 999.99.";

        } elseif (count($save_days) == 0) {
            $error = "Please tick at least one day for this meal.";

        } else {
            // Save. "ddiii" = two decimal numbers, then three whole numbers (one letter for each "?").
            $update = mysqli_prepare($conn, "UPDATE menu_items
                                             SET Price = ?, ExtraPrice = ?, IsAvailable = ?, IsSpecial = ?
                                             WHERE ItemID = ?");
            mysqli_stmt_bind_param($update, "ddiii", $price, $extra_price, $is_available, $is_special, $item_id);
            mysqli_stmt_execute($update);

            // CHANGE THE DAYS: the simplest way is to delete this meal's old schedule rows
            // and then add one new row for each ticked day.
            $clear_days = mysqli_prepare($conn, "DELETE FROM menu_schedule WHERE ItemID = ?");
            mysqli_stmt_bind_param($clear_days, "i", $item_id);
            mysqli_stmt_execute($clear_days);

            foreach ($save_days as $day) {
                $add_day = mysqli_prepare($conn, "INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (?, ?)");
                mysqli_stmt_bind_param($add_day, "ii", $item_id, $day);
                mysqli_stmt_execute($add_day);
            }

            // Reload the page so a refresh does not save twice
            header("Location: menu_manage.php?saved=1");
            exit;
        }
    }

    // ---------------------------------------------------------------
    // ADD A NEW MEAL
    // ---------------------------------------------------------------
    if ($_POST["action"] == "add_item") {

        // Read the form
        $new_name = trim($_POST["new_name"]);
        $new_category = $_POST["new_category"];
        $new_price = $_POST["new_price"];
        $new_extra_label = trim($_POST["new_extra_label"]);
        $new_extra_price = $_POST["new_extra_price"];
        $new_image = trim($_POST["new_image"]);

        // The ticked days arrive as a list. We keep only the numbers 1 to 5 (Monday to Friday).
        // is_array() checks it really is a list.
        $new_days = array();
        if (isset($_POST["days"]) && is_array($_POST["days"])) {
            foreach ($_POST["days"] as $day) {
                $day = (int)$day;
                if ($day >= 1 && $day <= 5) {
                    $new_days[] = $day;     // add the day to the list
                }
            }
            $new_days = array_unique($new_days);   // remove repeats
        }

        // CHECK EVERYTHING, one rule at a time
        if ($new_name == "" || strlen($new_name) > 100) {
            $error = "Please enter a meal name (up to 100 characters).";

        } elseif (!in_array($new_category, array("Mains", "Sides"))) {
            $error = "Please choose a category.";

        } elseif (!is_numeric($new_price) || $new_price < 0 || $new_price > 999.99) {
            $error = "The price must be a number between 0 and 999.99.";

        } elseif ($new_extra_label == "" || strlen($new_extra_label) > 50) {
            $error = "Please enter a name for the extra portion, for example Extra scoop (up to 50 characters).";

        } elseif (!is_numeric($new_extra_price) || $new_extra_price < 0 || $new_extra_price > 999.99) {
            $error = "The extra price must be a number between 0 and 999.99.";

        } elseif (!preg_match('/^[A-Za-z0-9_-]+\.(jpg|jpeg|png|webp)$/', $new_image)) {
            // preg_match checks the picture name has a safe shape: only letters, numbers, - or _,
            // then a dot, then jpg, jpeg, png or webp. This stops names like "../../secret.php".
            $error = "The picture file name must look like stew-pork.jpg (letters, numbers, - or _, then .jpg, .jpeg, .png or .webp).";

        } elseif (count($new_days) == 0) {
            $error = "Please tick at least one day.";

        } else {
            // ALL GOOD. Save the meal. "sdsdss" = text, decimal, text, decimal, text, text.
            // The meal is available by default, and not a special (the database sets those).
            $add = mysqli_prepare($conn, "INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile)
                                          VALUES (?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($add, "sdsdss", $new_name, $new_price, $new_extra_label, $new_extra_price, $new_category, $new_image);
            mysqli_stmt_execute($add);

            // The database gave the new meal its number. Ask for it.
            $new_item_id = mysqli_insert_id($conn);

            // Add one row to menu_schedule for each ticked day
            foreach ($new_days as $day) {
                $add_day = mysqli_prepare($conn, "INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (?, ?)");
                mysqli_stmt_bind_param($add_day, "ii", $new_item_id, $day);
                mysqli_stmt_execute($add_day);
            }

            header("Location: menu_manage.php?added=1");
            exit;
        }

        // If we get here, there was a mistake. Keep the form open.
        $add_failed = true;
    }

    // ---------------------------------------------------------------
    // DELETE A MEAL
    // ---------------------------------------------------------------
    if ($_POST["action"] == "delete_item") {

        $item_id = (int)$_POST["item_id"];

        // Has this meal ever been ordered? Count the order rows that use it.
        // (A meal that is part of an old order must NOT be deleted, or that old order
        // would lose its meal. The database also refuses it, because of the FOREIGN KEY.)
        $used = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM order_items WHERE ItemID = ?");
        mysqli_stmt_bind_param($used, "i", $item_id);
        mysqli_stmt_execute($used);
        $used_result = mysqli_stmt_get_result($used);
        $used_row = mysqli_fetch_assoc($used_result);

        if ($used_row["total"] > 0) {
            $error = "This meal is part of past orders, so it cannot be deleted. Untick Available instead.";

        } else {
            // Remove the meal's schedule rows first (they point to the meal), then the meal itself
            $del_days = mysqli_prepare($conn, "DELETE FROM menu_schedule WHERE ItemID = ?");
            mysqli_stmt_bind_param($del_days, "i", $item_id);
            mysqli_stmt_execute($del_days);

            $del_item = mysqli_prepare($conn, "DELETE FROM menu_items WHERE ItemID = ?");
            mysqli_stmt_bind_param($del_item, "i", $item_id);
            mysqli_stmt_execute($del_item);

            header("Location: menu_manage.php?deleted=1");
            exit;
        }
    }

    // ---------------------------------------------------------------
    // 2) MAKE EVERY MEAL AVAILABLE AGAIN
    // ---------------------------------------------------------------
    if ($_POST["action"] == "reset_availability") {
        mysqli_query($conn, "UPDATE menu_items SET IsAvailable = 1");

        header("Location: menu_manage.php?reset=1");
        exit;
    }
}


// GET ALL THE MEALS (to show on the page)
$meals = mysqli_query($conn, "SELECT * FROM menu_items ORDER BY ItemID");

// Staff header
include "../includes/admin_header.php";
?>

    <!--  page title  -->
    <div class="page-title" data-aos="fade">
      <div class="container">
        <h1>Daily Menu</h1>
        <nav class="breadcrumbs">
          <ol>
            <li>Staff</li>
            <li class="current">Daily Menu</li>
          </ol>
        </nav>
      </div>
    </div>

    <!--  manage menu  -->
    <section id="manage-menu" class="section">

      <div class="container section-title" data-aos="fade-up">
        <h2>Daily Menu</h2>
        <p><span>Manage</span> <span class="description-title">Your Meals</span></p>
      </div>

      <div class="container">

        <?php if ($error != "") { ?>
          <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php } ?>

        <?php if ($success != "") { ?>
          <div class="alert alert-success"><?php echo $success; ?></div>
        <?php } ?>

        <p>
          Untick <strong>Available</strong> when a meal is sold out. It disappears from the customers' Menu and Order
          pages straight away. Click <strong>Save</strong> on a meal to keep your changes to it.
        </p>

        <!-- ADD A NEW MEAL. <details> is a built-in HTML box that opens and closes when you click the
             title ("summary"). It is open already if the last attempt had a mistake. -->
        <details class="mb-4 border rounded p-3" <?php if ($add_failed) { echo "open"; } ?>>
          <summary><strong>Add a new meal</strong></summary>

          <form action="menu_manage.php" method="post" class="row gy-3 mt-1">
            <input type="hidden" name="action" value="add_item">

            <div class="col-md-6">
              <label for="new_name" class="form-label">Meal name</label>
              <input type="text" class="form-control" name="new_name" id="new_name" maxlength="100"
                     value="<?php echo htmlspecialchars($new_name); ?>" required>
            </div>

            <div class="col-md-3">
              <label for="new_category" class="form-label">Category</label>
              <select class="form-select" name="new_category" id="new_category">
                <option value="Mains" <?php if ($new_category == "Mains") { echo "selected"; } ?>>Mains</option>
                <option value="Sides" <?php if ($new_category == "Sides") { echo "selected"; } ?>>Sides</option>
              </select>
            </div>

            <div class="col-md-3">
              <label for="new_price" class="form-label">Price ($)</label>
              <input type="number" step="0.01" min="0" max="999.99" class="form-control" name="new_price" id="new_price"
                     value="<?php echo htmlspecialchars($new_price); ?>" required>
            </div>

            <div class="col-md-4">
              <label for="new_extra_label" class="form-label">Extra portion is called</label>
              <input type="text" class="form-control" name="new_extra_label" id="new_extra_label" maxlength="50"
                     value="<?php echo htmlspecialchars($new_extra_label); ?>" required>
            </div>

            <div class="col-md-4">
              <label for="new_extra_price" class="form-label">Extra price ($)</label>
              <input type="number" step="0.01" min="0" max="999.99" class="form-control" name="new_extra_price" id="new_extra_price"
                     value="<?php echo htmlspecialchars($new_extra_price); ?>" required>
            </div>

            <div class="col-md-4">
              <label for="new_image" class="form-label">Picture file name</label>
              <!-- The picture itself must be copied into assets/img/menu by hand. Only its name goes here. -->
              <input type="text" class="form-control" name="new_image" id="new_image" placeholder="stew-pork.jpg"
                     value="<?php echo htmlspecialchars($new_image); ?>" required>
            </div>

            <div class="col-12">
              <p class="mb-1">Served on:</p>
              <?php
              // Print one tick box for each day. name="days[]" sends all ticked days as a list.
              // in_array() checks if the day was ticked before a mistake, so we can tick it again.
              foreach ($day_names as $number => $short_name) {
              ?>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="checkbox" name="days[]" value="<?php echo $number; ?>"
                         id="new_day_<?php echo $number; ?>" <?php if (in_array($number, $new_days)) { echo "checked"; } ?>>
                  <label class="form-check-label" for="new_day_<?php echo $number; ?>"><?php echo $short_name; ?></label>
                </div>
              <?php
              }
              ?>
            </div>

            <div class="col-12">
              <button type="submit" class="btn btn-danger">Add Meal</button>
            </div>
          </form>
        </details>

        <!-- RESET BUTTON: makes every meal available again. Use it at the start of each day,
             because a meal you marked as sold out stays hidden until you tick it again. -->
        <form action="menu_manage.php" method="post" class="mb-4" onsubmit="return confirm('Make every meal available again?');">
          <input type="hidden" name="action" value="reset_availability">
          <button type="submit" class="btn btn-outline-secondary btn-sm">Make every meal available again</button>
        </form>

        <!-- COLUMN TITLES (only shown on wide screens, "d-none d-lg-flex") -->
        <div class="row fw-bold border-bottom pb-2 d-none d-lg-flex">
          <div class="col-lg-4">Meal</div>
          <div class="col-lg-2">Price ($)</div>
          <div class="col-lg-2">Extra price ($)</div>
          <div class="col-lg-1" data-bs-toggle="tooltip" title="Untick when the meal is sold out">Available</div>
          <div class="col-lg-1" data-bs-toggle="tooltip" title="Shows a red Daily Special label on the Menu page">Special</div>
          <div class="col-lg-2"></div>
        </div>

        <?php
        // LOOP: one form (one row) for every meal
        while ($item = mysqli_fetch_assoc($meals)) {

            // Find which days this meal is served and keep them in a list, for example (1, 4).
            $days_result = mysqli_query($conn, "SELECT DayNumber FROM menu_schedule WHERE ItemID = " . (int)$item["ItemID"] . " ORDER BY DayNumber");
            $item_days = array();
            $on_today = false;
            while ($day_row = mysqli_fetch_assoc($days_result)) {
                $item_days[] = $day_row["DayNumber"];

                // Is today one of this meal's days?
                if ($day_row["DayNumber"] == $today) {
                    $on_today = true;
                }
            }
        ?>

          <!-- ONE FORM PER MEAL. The hidden boxes say which meal this is and what to do. -->
          <form action="menu_manage.php" method="post" class="row align-items-center border-bottom py-2 gy-2">
            <input type="hidden" name="action" value="save_item">
            <input type="hidden" name="item_id" value="<?php echo $item["ItemID"]; ?>">

            <div class="col-lg-4">
              <strong><?php echo htmlspecialchars($item["ItemName"]); ?></strong>
              <?php if ($on_today) { ?>
                <span class="badge bg-success">On today's menu</span>
              <?php } ?>
              <small class="text-muted">(<?php echo htmlspecialchars($item["Category"]); ?>)</small>
              <br>

              <!-- DAYS: one tick box per day. A box is ticked when the meal is served that day.
                   name="days[]" sends all the ticked days together as a list. -->
              <?php foreach ($day_names as $number => $short_name) { ?>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="checkbox" name="days[]" value="<?php echo $number; ?>"
                         id="day_<?php echo $item["ItemID"]; ?>_<?php echo $number; ?>" <?php if (in_array($number, $item_days)) { echo "checked"; } ?>>
                  <label class="form-check-label small" for="day_<?php echo $item["ItemID"]; ?>_<?php echo $number; ?>"><?php echo $short_name; ?></label>
                </div>
              <?php } ?>
            </div>

            <div class="col-6 col-lg-2">
              <label for="price_<?php echo $item["ItemID"]; ?>" class="visually-hidden">Price</label>
              <!-- number_format(..., 2, '.', '') writes 12.00 with no thousands comma, which a number box needs -->
              <input type="number" step="0.01" min="0" max="999.99" class="form-control form-control-sm"
                     name="price" id="price_<?php echo $item["ItemID"]; ?>"
                     value="<?php echo number_format($item["Price"], 2, '.', ''); ?>" required>
            </div>

            <div class="col-6 col-lg-2">
              <label for="extra_<?php echo $item["ItemID"]; ?>" class="visually-hidden">Extra price</label>
              <input type="number" step="0.01" min="0" max="999.99" class="form-control form-control-sm"
                     name="extra_price" id="extra_<?php echo $item["ItemID"]; ?>"
                     value="<?php echo number_format($item["ExtraPrice"], 2, '.', ''); ?>" required>
            </div>

            <div class="col-4 col-lg-1">
              <div class="form-check">
                <!-- "checked" is only printed when the database says the meal is available -->
                <input class="form-check-input" type="checkbox" name="is_available" value="1"
                       id="avail_<?php echo $item["ItemID"]; ?>" <?php if ($item["IsAvailable"] == 1) { echo "checked"; } ?>>
                <label class="form-check-label d-lg-none" for="avail_<?php echo $item["ItemID"]; ?>">Available</label>
              </div>
            </div>

            <div class="col-4 col-lg-1">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_special" value="1"
                       id="special_<?php echo $item["ItemID"]; ?>" <?php if ($item["IsSpecial"] == 1) { echo "checked"; } ?>>
                <label class="form-check-label d-lg-none" for="special_<?php echo $item["ItemID"]; ?>">Special</label>
              </div>
            </div>

            <div class="col-4 col-lg-2">
              <div class="d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-danger">Save</button>
                <!-- The form="..." part connects this button to the SEPARATE delete form below.
                     (A form cannot be placed inside another form, so the delete form sits outside this row.) -->
                <button type="submit" class="btn btn-sm btn-outline-secondary" form="delete_form_<?php echo $item["ItemID"]; ?>" data-bs-toggle="tooltip" title="Only meals that have never been ordered can be deleted">Delete</button>
              </div>
            </div>

          </form>

          <!-- The delete form: no visible boxes, only the two hidden values. onsubmit asks "Are you sure?" -->
          <form id="delete_form_<?php echo $item["ItemID"]; ?>" action="menu_manage.php" method="post"
                onsubmit="return confirm('Delete this meal for good?');">
            <input type="hidden" name="action" value="delete_item">
            <input type="hidden" name="item_id" value="<?php echo $item["ItemID"]; ?>">
          </form>

        <?php
        }
        ?>

      </div>

    </section>
    <!-- End Menu Section -->

<?php
include "../includes/admin_footer.php";
?>