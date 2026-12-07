/*
   script.js  (my own JavaScript)

   This file works the plus and minus buttons and the live total
   on the Order page.

   It is loaded on every page, so the first thing it does is check
   whether the current page has meal cards. If not, it does nothing.
*/

// Block: Find all meal cards on the page.
// querySelectorAll returns every element that uses the "order-item" class.
var mealCards = document.querySelectorAll(".order-item");

// Block: Run the order-page code only when meal cards exist.
if (mealCards.length > 0) {

    // Block: Store the element that displays the overall order total.
    var totalSpan = document.getElementById("order-total");   // the "Total: $0.00" number


    // Block: Define the function that calculates every line total and the grand total.
    function updateTotals() {
        // Block: Initialize the combined order total.
        var grandTotal = 0;

        // Block: Inspect each meal card in sequence.
        for (var i = 0; i < mealCards.length; i++) {
            // Block: Select the current card and its controls.
            var card = mealCards[i];

            // Block: Find the checkbox, extras input, and line-total display.
            var checkbox = card.querySelector(".item-check");
            var extrasBox = card.querySelector(".extras-count");
            var lineTotalSpan = card.querySelector(".line-total");

            // Block: Read the base and extra prices from the card attributes.
            // parseFloat converts the attribute text into decimal numbers.
            var price = parseFloat(card.dataset.price);
            var extraPrice = parseFloat(card.dataset.extra);

            // Block: Convert the extras input value into a whole number.
            var extras = parseInt(extrasBox.value);

            // Block: Calculate this meal's total only when it is selected.
            var lineTotal = 0;
            if (checkbox.checked) {
                lineTotal = price + (extras * extraPrice);
            }

            // Block: Display the meal total with two decimal places.
            lineTotalSpan.textContent = "$" + lineTotal.toFixed(2);

            // Block: Add the meal total to the running grand total.
            grandTotal = grandTotal + lineTotal;
        }

        // Block: Display the final grand total with two decimal places.
        totalSpan.textContent = "$" + grandTotal.toFixed(2);
    }


    // Block: Define the function that attaches controls to one meal card.
    function setUpCard(card) {
        // Block: Find all interactive elements belonging to this card.
        var checkbox = card.querySelector(".item-check");
        var extrasBox = card.querySelector(".extras-count");
        var plusButton = card.querySelector(".plus-btn");
        var minusButton = card.querySelector(".minus-btn");

        // Block: Handle clicks on the plus button.
        plusButton.addEventListener("click", function () {
            // Block: Read the current extras count.
            var extras = parseInt(extrasBox.value);
            // Block: Increase extras only when the maximum has not been reached.
            if (extras < 10) {                 // no more than 10 extras
                extrasBox.value = extras + 1;
            }
            // Block: Select the meal and recalculate all totals.
            checkbox.checked = true;           // adding an extra means the customer wants the meal
            updateTotals();
        });

        // Block: Handle clicks on the minus button.
        minusButton.addEventListener("click", function () {
            // Block: Read and decrease the extras count when it is above zero.
            var extras = parseInt(extrasBox.value);
            if (extras > 0) {                  // cannot go below 0
                extrasBox.value = extras - 1;
            }
            // Block: Recalculate all totals after changing extras.
            updateTotals();
        });

        // Block: Handle checkbox selection changes.
        checkbox.addEventListener("change", function () {
            // Block: Clear extras when the customer unchecks the meal.
            if (!checkbox.checked) {
                extrasBox.value = 0;           // unticked: forget the extras
            }
            // Block: Recalculate all totals after changing selection.
            updateTotals();
        });
    }

    // Block: Attach event handlers to every meal card.
    for (var j = 0; j < mealCards.length; j++) {
        setUpCard(mealCards[j]);
    }


    // Block: Find the order form and prepare its submit validation.
    var orderForm = document.getElementById("order-form");

    // Block: Validate the form when the customer submits it.
    orderForm.addEventListener("submit", function (event) {
        // Block: Initialize the count of selected meals.
        var tickedCount = 0;

        // Block: Count all selected meal cards.
        for (var k = 0; k < mealCards.length; k++) {
            if (mealCards[k].querySelector(".item-check").checked) {
                tickedCount = tickedCount + 1;
            }
        }

        // Block: Prevent submission and alert the customer if no meal is selected.
        if (tickedCount == 0) {
            event.preventDefault();            // stop the form from being sent
            alert("Please tick at least one meal.");
        }
    });

    // Block: Show the initial total when the order page opens.
    updateTotals();
}
// TOOLTIPS: find every element marked data-bs-toggle="tooltip" and switch its tooltip on
var tooltipElements = document.querySelectorAll('[data-bs-toggle="tooltip"]');

for (var t = 0; t < tooltipElements.length; t++) {
    new bootstrap.Tooltip(tooltipElements[t]);
}
