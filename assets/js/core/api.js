/**
 * API Module - Common API calls
 */

const API = (function ($) {
  "use strict";

  // Private config
  const config = {
    ajaxUrl: window.mvcTheme?.ajaxUrl || "/wp-admin/admin-ajax.php",
    nonce: window.mvcTheme?.nonce || "",
  };

  // Private methods
  const request = (options) => {
    const defaults = {
      url: config.ajaxUrl,
      type: "POST",
      dataType: "json",
      data: {
        nonce: config.nonce,
      },
    };

    return $.ajax($.extend(true, {}, defaults, options));
  };

  // Public API methods
  const get = (action, data = {}) => {
    return request({
      type: "GET",
      data: { action, ...data },
    });
  };

  const post = (action, data = {}) => {
    return request({
      type: "POST",
      data: { action, ...data },
    });
  };

  const addToCart = (productId, quantity = 1) => {
    return post("woocommerce_add_to_cart", {
      product_id: productId,
      quantity: quantity,
    });
  };

  const updateCart = (cartItemKey, quantity) => {
    return post("woocommerce_update_cart", {
      cart_item_key: cartItemKey,
      quantity: quantity,
    });
  };

  const removeFromCart = (cartItemKey) => {
    return post("woocommerce_remove_from_cart", {
      cart_item_key: cartItemKey,
    });
  };

  // Public API
  return {
    get: get,
    post: post,
    addToCart: addToCart,
    updateCart: updateCart,
    removeFromCart: removeFromCart,
  };
})(jQuery);

export default API;
