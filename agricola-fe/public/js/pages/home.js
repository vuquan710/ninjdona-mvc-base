document.addEventListener("DOMContentLoaded", () => {
  const countElements = document.querySelectorAll(".js-count-up");

  const startCountUp = (el) => {
    const countTo = parseFloat(el.getAttribute("data-value")) || 0;
    const dataString = el.getAttribute("data-string") || countTo;
    const duration = 5000;
    const startTime = performance.now();

    const animate = (currentTime) => {
      const elapsed = currentTime - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const easeOutQuad = progress * (2 - progress);
      const currentValue = countTo * easeOutQuad;

      el.innerText = Math.floor(currentValue);

      if (progress < 1) {
        requestAnimationFrame(animate);
      } else {
        el.innerText = dataString;
      }
    };

    requestAnimationFrame(animate);
  };

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting && !entry.target.classList.contains("is-counted")) {
          entry.target.classList.add("is-counted");
          startCountUp(entry.target);
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.2 }
  );

  countElements.forEach((el) => observer.observe(el));

  const initSkillProgress = () => {
    const skillItems = document.querySelectorAll(".skill-item");
    if (skillItems.length === 0) return;

    const skillObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;

          const item = entry.target;
          const bar = item.querySelector(".progress-line span");
          const valueDisplay = item.querySelector(".skill-value");
          const progressLine = item.querySelector(".progress-line");
          const targetPercent = parseInt(progressLine.getAttribute("data-progress"), 10);

          requestAnimationFrame(() => {
            bar.style.width = `${targetPercent}%`;
          });

          const animateValue = (obj, start, end, duration) => {
            let startTimestamp = null;

            const step = (timestamp) => {
              if (!startTimestamp) startTimestamp = timestamp;
              const progress = Math.min((timestamp - startTimestamp) / duration, 1);
              obj.innerHTML = `${Math.floor(progress * (end - start) + start)}%`;
              if (progress < 1) window.requestAnimationFrame(step);
            };

            window.requestAnimationFrame(step);
          };

          animateValue(valueDisplay, 0, targetPercent, 2000);
          skillObserver.unobserve(item);
        });
      },
      { threshold: 0.2 }
    );

    skillItems.forEach((item) => skillObserver.observe(item));
  };

  initSkillProgress();

  const partnerNews = document.querySelector(".customer-section");

  if (partnerNews) {
    new Swiper(".customer-section .swiper", {
      slidesPerView: 1,
      spaceBetween: 24,
      loop: true,
      navigation: {
        nextEl: ".customer-section .sl-next",
        prevEl: ".customer-section .sl-prev",
      },
      pagination: {
        el: ".customer-section .swiper-pagination",
        clickable: true,
      },
      breakpoints: {
        0: {},
        767: {},
        1024: {},
        1280: {},
        1599: {},
        1920: {},
      },
    });
  }
});
