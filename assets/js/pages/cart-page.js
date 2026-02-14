/**
 * Cart Page Module - Only for cart page specific features
 */

import API from "../core/api.js";

const CartPage = (function ($) {
  "use strict";

  // Private methods
  const handleQuantityUpdate = () => {
    $(".cart-quantity-input").on("change", function () {
      const $input = $(this);
      const cartItemKey = $input.data("cart-item-key");
      const quantity = parseInt($input.val());

      if (quantity > 0) {
        API.updateCart(cartItemKey, quantity)
          .done(function (response) {
            // Reload cart or update fragments
            location.reload();
          })
          .fail(function () {
            alert("Failed to update cart");
          });
      }
    });
  };

  const handleRemoveItem = () => {
    $(".remove-cart-item").on("click", function (e) {
      e.preventDefault();

      const $button = $(this);
      const cartItemKey = $button.data("cart-item-key");

      if (confirm("Remove this item from cart?")) {
        API.removeFromCart(cartItemKey)
          .done(function () {
            location.reload();
          })
          .fail(function () {
            alert("Failed to remove item");
          });
      }
    });
  };

  const handleCoupon = () => {
    $(".apply-coupon").on("click", function (e) {
      e.preventDefault();

      const couponCode = $('input[name="coupon_code"]').val();

      if (couponCode) {
        // WooCommerce handles this via form submit
        $(this).closest("form").submit();
      }
    });
  };

  // Public methods
  const init = () => {
    handleQuantityUpdate();
    handleRemoveItem();
    handleCoupon();
  };

  // Public API
  return {
    init: init,
  };
})(jQuery);

export default CartPage;
