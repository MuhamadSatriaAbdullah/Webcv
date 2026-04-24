let sections = document.querySelectorAll('section');
let navLinks = document.querySelectorAll('header nav a');
const indicator = document.querySelector('.indicator');
const textarea = document.querySelector("textarea");

textarea.addEventListener("input", () => {
    textarea.style.height = "auto";
    textarea.style.height = textarea.scrollHeight + "px";
});

function previewFile(event, previewId) {
    const file = event.target.files[0];
    if (!file) return;
    const preview = document.getElementById(previewId);
    const url = URL.createObjectURL(file);

    if (preview.tagName === "IMG") {
        preview.src = url;
    } else if (preview.tagName === "IFRAME") {
        preview.src = url;
    }

    preview.style.display = "block";
}

function moveIndicator(element) {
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
      indicator.style.opacity = "0";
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
        indicator.style.opacity = "1";
      }

      foundActive = true;
    }
  });

  if (!foundActive) {
    indicator.style.opacity = "0";
  }
});

// function toggleMenu(e, el) {
//     e.preventDefault();

//     const parent = el.parentElement;
//     const submenu = parent.querySelector('div');

//     document.querySelectorAll('.menu div').forEach(m => {
//         if (m !== submenu) m.classList.remove('active');
//     });

//     document.querySelectorAll('.menu > ul > li > a').forEach(a => {
//         if (a !== el) a.classList.remove('active');
//     });

//     submenu.classList.toggle('active');
//     el.classList.toggle('active');
// }
