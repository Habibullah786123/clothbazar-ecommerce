let sidebar = document.querySelector(".sidebar");
let homeSection = document.querySelector(".home-section");
let sidebarBtn = document.querySelector(".bx-menu");

sidebarBtn.addEventListener("click", () => {
  sidebar.classList.toggle("open");
  homeSection.classList.toggle("sidebar-open");
});

function toggleSubMenu(element) {
  let parentLi = element.parentElement.parentElement;
  parentLi.classList.toggle('showMenu');
}