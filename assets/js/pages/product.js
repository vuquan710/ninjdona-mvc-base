/**
 * Single Product Page Module - Only for single product page
 */

const Product = (function ($) {
  "use strict";

  // Private methods
  const handleQuantity = () => {
    // Quantity increment/decrement
    $(".quantity").on("click", ".plus, .minus", function (e) {
      e.preventDefault();

      const $input = $(this).siblings('input[type="number"]');
      const currentVal = parseInt($input.val()) || 0;
      const max = parseInt($input.attr("max")) || 999;
      const min = parseInt($input.attr("min")) || 1;

      if ($(this).hasClass("plus")) {
        if (currentVal < max) {
          $input.val(currentVal + 1).trigger("change");
        }
      } else {
        if (currentVal > min) {
          $input.val(currentVal - 1).trigger("change");
        }
      }
    });
  };

  const handleImageGallery = () => {
    // Custom gallery behavior if needed
    $(".product-gallery-thumbnail").on("click", function (e) {
      e.preventDefault();
      const imageUrl = $(this).data("image");
      $(".product-main-image").attr("src", imageUrl);
    });
  };

  const handleTabs = () => {
    $(".woocommerce-tabs .tabs a").on("click", function (e) {
      e.preventDefault();

      const $tab = $(this);
      const tabId = $tab.attr("href");

      // Update active tab
      $(".woocommerce-tabs .tabs li").removeClass("active");
      $tab.parent().addClass("active");

      // Show tab content
      $(".woocommerce-tabs .panel").hide();
      $(tabId).show();
    });
  };

  // Public methods
  const init = () => {
    handleQuantity();
    handleImageGallery();
    handleTabs();
  };

  // Public API
  return {
    init: init,
  };
})(jQuery);

export default Product;
