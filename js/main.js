"use strict";

document.addEventListener("DOMContentLoaded", () => {
  const nav = document.querySelector("#navmain");
  const menuOpen = document.querySelector("#menuopen");
  const menuClose = document.querySelector("#menuclose");

  if (window.innerWidth < 1024) {
    nav.setAttribute("inert", "");
  } else {
    nav.removeAttribute("inert");
  }

  menuOpen.addEventListener("click", () => {
    nav.classList.add("show");
    menuOpen.setAttribute("aria-expanded", "true");
    nav.removeAttribute("inert");
  });
  menuClose.addEventListener("click", () => {
    nav.classList.remove("show");
    menuOpen.setAttribute("aria-expanded", "false");
    nav.setAttribute("inert", "");
  });
});
