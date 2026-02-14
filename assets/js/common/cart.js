/**
 * Cart Module - WooCommerce cart functionality (runs on all pages)
 */

const Cart = (function ($) {
  "use strict";
  // Private methods
  const updateButton = ($button, state) => {
    const states = {
      loading: { class: "loading", text: "Adding..." },
      added: { class: "added", text: "Added!" },
      error: { class: "error", text: "Error" },
      default: { class: "", text: "Add to Cart" },
    };

    const currentState = states[state] || states.default;

    $button
      .removeClass("loading added error")
      .addClass(currentState.class)
      .text(currentState.text);
  };

  const updateFragments = (fragments) => {
    if (!fragments) return;

    $.each(fragments, function (key, value) {
      $(key).replaceWith(value);
    });
  };

  const resetButton = ($button, delay = 2000) => {
    setTimeout(() => {
      updateButton($button, "default");
    }, delay);
  };

  const handleAddToCart = () => {
    // WooCommerce AJAX Add to Cart
    $(document.body).on("adding_to_cart", function (e, $button) {
      updateButton($button, "loading");
    });

    $(document.body).on(
      "added_to_cart",
      function (e, fragments, cart_hash, $button) {
        updateButton($button, "added");
        updateFragments(fragments);
        resetButton($button);
      },
    );

    // Handle errors
    $(document.body).on("wc_cart_button_error", function (e, $button) {
      updateButton($button, "error");
      resetButton($button);
    });
  };

  // Public methods
  const init = () => {
    handleAddToCart();
  };

  // Public API
  return {
    init: init,
  };
})(jQuery);

export default Cart;
