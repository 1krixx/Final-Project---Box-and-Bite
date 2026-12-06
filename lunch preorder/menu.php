<?php
/*
  

   PHP finds out what day it is, and  asks the database which meals are
   scheduled for that day, and prints one box for each meal.
   
*/

// Only logged-in customers may see this page
include "includes/auth_check.php";

// Connect to the database (creates $conn)
include "includes/db.php";

// Page title
$page_title = "Menu";

// date("N") gives a number: 1 = Monday, 2 = Tuesday ... 5 = Friday, 6 = Saturday, 7 = Sunday.
// date("l") gives the day's name, for example "Monday".

$today = date("N");
$day_name = date("l");

// Shared header
include "includes/header.php";
?>

    
    <div class="page-title" data-aos="fade">
      <div class="container">
        <h1>Menu</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="home.php">Home</a></li>
            <li class="current">Menu</li>
          </ol>
        </nav>
      </div>
    </div>

    <!-- actual menu section -->
    <section id="menu" class="menu section">

      <div class="container section-title" data-aos="fade-up">
        <h2>Today's Menu</h2>
        <!-- Prints the day's name -->
        <p><span>Lunch for</span> <span class="description-title"><?php echo $day_name; ?></span></p>
      </div>

      <div class="container">

        <?php
        // Saturday (6) and Sunday (7) are bigger than 5, so lunch is not served.
        if ($today > 5) {
        ?>

          <p class="text-center">Lunch is served Monday to Friday. Please come back on Monday to see the menu.</p>

        <?php
        } else {

          // ASK THE DATABASE: which meals are scheduled for today?
          //
          // menu_items holds the meals. menu_schedule says which meal is served on which day.
          // JOIN ... ON links the two tables using the item_id that they both have.
          // WHERE keeps only today's meals that are also marked available.
          // (int) makes sure $today is a whole number before we put it into the command.
          $sql = "SELECT menu_items.*
                  FROM menu_items
                  JOIN menu_schedule ON menu_items.ItemID = menu_schedule.ItemID
                  WHERE menu_schedule.DayNumber = " . (int)$today . "
                  AND menu_items.IsAvailable = 1
                  ORDER BY menu_items.ItemID";
          $result = mysqli_query($conn, $sql);

          // If the query found no meals, say so
          if (mysqli_num_rows($result) == 0) {
        ?>

          <p class="text-center">There are no meals on the menu right now. Please check back later.</p>

        <?php
          }
        ?>

        <div class="tab-content" data-aos="fade-up" data-aos-delay="100">
          <div class="row gy-5">

            <?php
            // LOOP: one box for every meal that came back from the database
            while ($item = mysqli_fetch_assoc($result)) {
            ?>
              <div class="col-lg-4 col-md-6 menu-item">
                <img src="assets/img/menu/<?php echo htmlspecialchars($item["ImageFile"]); ?>" class="menu-img img-fluid" alt="<?php echo htmlspecialchars($item["ItemName"]); ?>">
                <h4><?php echo htmlspecialchars($item["ItemName"]); ?></h4>

                <?php if ($item["IsSpecial"] == 1) { ?>
                  <span class="badge bg-danger">Daily Special</span>
                <?php } ?>

                <p class="price">
                  $<?php echo number_format($item["Price"], 2); ?>
                </p>

                <!-- Shows what one extra costs, for example: Extra scoop: +$2.00 -->
                <p class="ingredients">
                  <?php echo htmlspecialchars($item["ExtraLabel"]); ?>: +$<?php echo number_format($item["ExtraPrice"], 2); ?>
                </p>
              </div>
            <?php
            }
            ?>

          </div>
        </div>

        <p class="text-center mt-5">Ready to order? <a href="order.php">Go to the order page</a></p>

        <?php
        } // end of: if ($today > 5) ... else
        ?>

      </div>

    </section>
    <!-- End Menu Section -->

<?php
include "includes/footer.php";
?>