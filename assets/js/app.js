/**
 * Main Application Entry Point
 */

// Core modules
import API from "./core/api.js";
import Utils from "./core/utils.js";

// Common modules (load on all pages)
import Navigation from "./common/navigation.js";
import Cart from "./common/cart.js";

(function ($) {
  "use strict";

  // App initialization
  const App = {
    init: function () {
      this.initCommon();
      this.loadPageScripts();
      this.bindGlobalEvents();
    },

    // Initialize common modules (run on all pages)
    initCommon: function () {
      Navigation.init();
      Cart.init();
    },

    // Dynamically load page-specific scripts
    loadPageScripts: function () {
      const body = $("body");

      // Shop/Archive pages
      if (
        body.hasClass("woocommerce-shop") ||
        body.hasClass("post-type-archive-product") ||
        body.hasClass("tax-product_cat")
      ) {
        import("./pages/shop.js").then((module) => {
          module.default.init();
        });
      }

      // Single Product page
      if (body.hasClass("single-product")) {
        import("./pages/product.js").then((module) => {
          module.default.init();
        });
      }

      // Cart page
      if (body.hasClass("woocommerce-cart")) {
        import("./pages/cart-page.js").then((module) => {
          module.default.init();
        });
      }

      // Checkout page
      if (body.hasClass("woocommerce-checkout")) {
        import("./pages/checkout.js").then((module) => {
          module.default.init();
        });
      }
    },

    // Global event bindings
    bindGlobalEvents: function () {
      // Throttled scroll event
      $(window).on(
        "scroll",
        Utils.throttle(() => {
          // Handle global scroll events
        }, 100),
      );

      // Debounced resize event
      $(window).on(
        "resize",
        Utils.debounce(() => {
          // Handle global resize events
        }, 250),
      );
    },
  };

  // Initialize app when DOM is ready
  $(document).ready(function () {
    App.init();
  });

  // Expose API globally for inline scripts if needed
  window.MVC = window.MVC || {};
  window.MVC.API = API;
  window.MVC.Utils = Utils;
})(jQuery);
