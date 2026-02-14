/**
 * Checkout Page Module - Only for checkout page
 */

const Checkout = (function ($) {
  "use strict";

  // Private methods
  const handlePaymentMethods = () => {
    $('input[name="payment_method"]').on("change", function () {
      $(".payment_box").hide();
      $(this).closest("li").find(".payment_box").slideDown();
    });
  };

  const handleShippingToggle = () => {
    $("#ship-to-different-address-checkbox").on("change", function () {
      if ($(this).is(":checked")) {
        $(".shipping_address").slideDown();
      } else {
        $(".shipping_address").slideUp();
      }
    });
  };

  const validateForm = () => {
    $("form.checkout").on("submit", function (e) {
      // Add custom validation if needed
      const email = $("#billing_email").val();

      if (email && !isValidEmail(email)) {
        e.preventDefault();
        alert("Please enter a valid email address");
        return false;
      }
    });
  };

  const isValidEmail = (email) => {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
  };

  // Public methods
  const init = () => {
    handlePaymentMethods();
    handleShippingToggle();
    validateForm();
  };

  // Public API
  return {
    init: init,
  };
})(jQuery);

export default Checkout;
