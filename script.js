console.log("JS LOADED");
document.addEventListener("DOMContentLoaded", () => { 
  let sections = document.querySelectorAll('section');
  let navLinks = document.querySelectorAll('header nav a');
  const indicator = document.querySelector('.indicator');
  const items = document.querySelectorAll('.carousel .item');
  const projectContain = document.querySelector('.project-contain');
  const popup = document.getElementById("popup");
  const popupTitle = document.getElementById("popup-title");
  const popupDesc = document.getElementById("popup-desc");
  const closeBtn = document.getElementById("close");
  const infoBox = document.getElementById("skill-info");
  const images = document.querySelectorAll(".logo img");
  const title = document.getElementById("info-title");
  const desc = document.getElementById("info-desc");
  let index = 0;


let currentImg = null;

images.forEach(img => {
  img.addEventListener("click", (e) => {

    if (currentImg === img) {
      infoBox.classList.remove("show");
      currentImg = null;
      return;
    }

    currentImg = img;

    title.textContent = img.dataset.title || "No title";
    desc.textContent = img.dataset.desc || "No description";

    const rect = img.getBoundingClientRect();

    let top = window.scrollY + rect.bottom + 10;
    let left = window.scrollX + rect.left;

    infoBox.style.top = top + "px";
    infoBox.style.left = left + "px";

    infoBox.classList.remove("show");
    setTimeout(() => {
      infoBox.classList.add("show");
    }, 50);
  });
});

document.addEventListener("click", (e) => {
  if (!infoBox.contains(e.target) && !e.target.matches(".logo img")) {
    infoBox.classList.remove("show");
    currentImg = null;
  }
}); 
document.getElementById('nextBtn').onclick = () => {
  index++;
  if (index >= items.length) index = 0;
  updateCarousel();
};

document.getElementById('prevBtn').onclick = () => {
  index--;
  if (index < 0) index = items.length - 1;
  updateCarousel();
};

  function updateCarousel() {
  items.forEach((item, i) => {
    item.classList.remove('active', 'prev', 'next', 'hidden');
    const title = item.querySelector('.title')?.outerHTML || '';
    const year = item.querySelector('.year')?.outerHTML || '';
    const desc = item.querySelector('.desc')?.outerHTML || '';

    if (i === index) {
      item.classList.add('active');
    
    projectContain.style.maxHeight = projectContain.scrollHeight + "px";

    projectContain.offsetHeight;

    projectContain.style.maxHeight = "0px";

    setTimeout(() => {
      projectContain.innerHTML = `
        ${title}
        ${year}
        ${desc}
      `;

      projectContain.style.maxHeight = projectContain.scrollHeight + "px";
    }, 550);

    } 
    else if (i === (index - 1 + items.length) % items.length) {
      item.classList.add('prev');
    } 
    else if (i === (index + 1) % items.length) {
      item.classList.add('next');
    } 
    else {
      item.classList.add('hidden');
    }
  });

  }

  items.forEach((item, i) => {
  item.addEventListener('click', () => {
    if (item.classList.contains('next')) {
      index++;
    } else if (item.classList.contains('prev')) {
      index--;
    }

    if (index < 0) index = items.length - 1;
    if (index >= items.length) index = 0;

    updateCarousel();
  });
});
console.log("Updating carousel", index);
updateCarousel();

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