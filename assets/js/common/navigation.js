/**
 * Navigation Module - Common navigation features
 */

const Navigation = (function ($) {
  "use strict";

  // Private methods
  const toggleMobileMenu = () => {
    $(".mobile-menu-toggle").on("click", function () {
      $(this).toggleClass("active");
      $(".mobile-menu").toggleClass("hidden");
    });

    // Close menu when clicking outside
    $(document).on("click", function (e) {
      if (
        !$(e.target).closest(".mobile-menu, .mobile-menu-toggle").length &&
        !$(".mobile-menu").hasClass("hidden")
      ) {
        $(".mobile-menu").addClass("hidden");
        $(".mobile-menu-toggle").removeClass("active");
      }
    });
  };

  const smoothScroll = () => {
    $('a[href^="#"]').on("click", function (e) {
      const target = $(this.getAttribute("href"));

      if (target.length) {
        e.preventDefault();
        $("html, body")
          .stop()
          .animate(
            {
              scrollTop: target.offset().top - 100,
            },
            1000,
          );
      }
    });
  };

  const stickyHeader = () => {
    const header = $("header");
    const headerHeight = header.outerHeight();

    $(window).on("scroll", function () {
      if ($(window).scrollTop() > headerHeight) {
        header.addClass("sticky");
      } else {
        header.removeClass("sticky");
      }
    });
  };

  // Public methods
  const init = () => {
    toggleMobileMenu();
    smoothScroll();
    stickyHeader();
  };

  // Public API
  return {
    init: init,
  };
})(jQuery);

export default Navigation;
