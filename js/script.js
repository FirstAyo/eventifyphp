$(document).ready(function () {
  // Hamburger Menu Toggle
  const hamburgerMenu = $(".hamburger-menu");
  const mobileNav = $(".mobile-nav");

  hamburgerMenu.on("click", function () {
    $(this).toggleClass("active");
    mobileNav.toggleClass("active");
  });

  // Close mobile nav when a link is clicked
  mobileNav.find("a").on("click", function () {
    hamburgerMenu.removeClass("active");
    mobileNav.removeClass("active");
  });

  // Close mobile nav if clicked outside
  $(document).on("click", function (event) {
    if (!$(event.target).closest(".main-header").length) {
      if (mobileNav.hasClass("active")) {
        hamburgerMenu.removeClass("active");
        mobileNav.removeClass("active");
      }
    }
  });

  if ($(".datepicker").length) {
    $(".datepicker").datepicker({
      dateFormat: "yy-mm-dd",
      changeMonth: true,
      changeYear: true,
      showButtonPanel: true,
    });
  }

  // Event Details Page: Calculate Total Price
  if (
    $("#num-tickets").length &&
    $("#event-price").length &&
    $("#total-price").length
  ) {
    function calculateTotalPrice() {
      const numTickets = parseInt($("#num-tickets").val());
      const eventPriceText = $("#event-price").text();
      let eventPrice = 0;

      if (eventPriceText.toLowerCase() === "free") {
        eventPrice = 0;
      } else {
        eventPrice = parseFloat(eventPriceText.replace("$", ""));
      }

      const totalPrice = numTickets * eventPrice;
      $("#total-price").text(totalPrice.toFixed(2));
    }

    $("#num-tickets").on("change keyup", calculateTotalPrice);
    calculateTotalPrice(); // Calculate on page load
  }
});
