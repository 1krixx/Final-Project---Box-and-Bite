/*
   script.js  (my own JavaScript)

   This file works the plus and minus buttons and the live total
   on the Order page.

   It is loaded on every page, so the first thing it does is check
   whether the current page has meal cards. If not, it does nothing.
*/

// Find every meal card on the page (the cards have the class "order-item").
// querySelectorAll gives back a list of all the matching elements.
var mealCards = document.querySelectorAll(".order-item");

// Only run the rest if this page actually has meal cards (the Order page).
if (mealCards.length > 0) {

    var totalSpan = document.getElementById("order-total");   // the "Total: $0.00" number


    // FUNCTION 1: work out the price for every card and the grand total.
    // A function is a named set of instructions we can run whenever we want.
    function updateTotals() {
        var grandTotal = 0;

        // Go through the cards one at a time
        for (var i = 0; i < mealCards.length; i++) {
            var card = mealCards[i];

            // Find the parts inside this card
            var checkbox = card.querySelector(".item-check");
            var extrasBox = card.querySelector(".extras-count");
            var lineTotalSpan = card.querySelector(".line-total");

            // Read the prices stored on the card (data-price and data-extra).
            // parseFloat turns text like "18.00" into a number we can do maths with.
            var price = parseFloat(card.dataset.price);
            var extraPrice = parseFloat(card.dataset.extra);

            // parseInt turns the text in the extras box into a whole number
            var extras = parseInt(extrasBox.value);

            // If the meal is ticked: price = one portion + (extras x extra price). If not: 0.
            var lineTotal = 0;
            if (checkbox.checked) {
                lineTotal = price + (extras * extraPrice);
            }

            // Show it on the card. toFixed(2) keeps two decimal places.
            lineTotalSpan.textContent = "$" + lineTotal.toFixed(2);

            grandTotal = grandTotal + lineTotal;
        }

        totalSpan.textContent = "$" + grandTotal.toFixed(2);
    }


    // FUNCTION 2: make ONE card's buttons work.
    // We run this once for each card below.
    function setUpCard(card) {
        var checkbox = card.querySelector(".item-check");
        var extrasBox = card.querySelector(".extras-count");
        var plusButton = card.querySelector(".plus-btn");
        var minusButton = card.querySelector(".minus-btn");

        // When the PLUS button is clicked:
        plusButton.addEventListener("click", function () {
            var extras = parseInt(extrasBox.value);
            if (extras < 10) {                 // no more than 10 extras
                extrasBox.value = extras + 1;
            }
            checkbox.checked = true;           // adding an extra means the customer wants the meal
            updateTotals();
        });

        // When the MINUS button is clicked:
        minusButton.addEventListener("click", function () {
            var extras = parseInt(extrasBox.value);
            if (extras > 0) {                  // cannot go below 0
                extrasBox.value = extras - 1;
            }
            updateTotals();
        });

        // When the tick box is ticked or unticked:
        checkbox.addEventListener("change", function () {
            if (!checkbox.checked) {
                extrasBox.value = 0;           // unticked: forget the extras
            }
            updateTotals();
        });
    }

    // Set up every card
    for (var j = 0; j < mealCards.length; j++) {
        setUpCard(mealCards[j]);
    }


    // CHECK THE FORM BEFORE IT IS SENT:
    // the customer must tick at least one meal.
    var orderForm = document.getElementById("order-form");

    orderForm.addEventListener("submit", function (event) {
        var tickedCount = 0;

        for (var k = 0; k < mealCards.length; k++) {
            if (mealCards[k].querySelector(".item-check").checked) {
                tickedCount = tickedCount + 1;
            }
        }

        if (tickedCount == 0) {
            event.preventDefault();            // stop the form from being sent
            alert("Please tick at least one meal.");
        }
    });

    // Show the starting total ($0.00) when the page opens
    updateTotals();
}