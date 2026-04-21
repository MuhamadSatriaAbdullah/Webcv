document.addEventListener("DOMContentLoaded", () => {
  let sections = document.querySelectorAll('section');
  let navLinks = document.querySelectorAll('header nav a');
  const indicator = document.querySelector('.indicator');

  function moveIndicator(element) {
    if (!indicator) return;

    const rect = element.getBoundingClientRect();
    const parentRect = element.parentElement.getBoundingClientRect();

    indicator.style.width = rect.width + "px";
    indicator.style.left = (rect.left - parentRect.left) + "px";
  }

  window.addEventListener('load', () => {
    const activeLink = document.querySelector('nav a.active');
    if (activeLink) moveIndicator(activeLink);
  });

  navLinks.forEach(link => {
    link.addEventListener('mouseenter', () => {
      moveIndicator(link);
    });
  });

  window.addEventListener('scroll', () => {
    let top = window.scrollY;
    let trigger = top + window.innerHeight / 2;

    let foundActive = false;

    sections.forEach(sec => {
      let start = sec.offsetTop;
      let end = start + sec.offsetHeight;
      let id = sec.getAttribute('id');

      if (id === "contact" && trigger >= start && trigger < end) {
        navLinks.forEach(link => link.classList.remove('active'));
        if (indicator) indicator.style.opacity = "0";
        foundActive = true;
        return;
      }

      if (trigger >= start && trigger < end) {
        navLinks.forEach(link => link.classList.remove('active'));

        let activeLink = document.querySelector(
          'header nav a[href*="' + id + '"]'
        );

        if (activeLink) {
          activeLink.classList.add('active');
          moveIndicator(activeLink);
          if (indicator) indicator.style.opacity = "1";
        }

        foundActive = true;
      }
    });

    if (!foundActive && indicator) {
      indicator.style.opacity = "0";
    }
  });
});