
const menuBtn = document.getElementById("menu-btn");
const navLinks = document.getElementById("nav-links");
const menuBtnIcon = menuBtn.querySelector("i");

/**manu */
menuBtn.addEventListener("click", (e) => {
  navLinks.classList.toggle("open");

  const isOpen = navLinks.classList.contains("open");
  menuBtnIcon.setAttribute("class", isOpen ? "ri-close-line" : "ri-menu-line");
});

/*navbar*/
navLinks.addEventListener("click", (e) => {
  navLinks.classList.remove("open");
  menuBtnIcon.setAttribute("class", "ri-menu-line");
});

/**scroll bar */
const scrollRevealOption = {
  distance: "50px",
  origin: "bottom",
  duration: 1000,
};

ScrollReveal().reveal(".header__image img", {
  ...scrollRevealOption,
  origin: "right",
});
ScrollReveal().reveal(".header__content h2", {
  ...scrollRevealOption,
  delay: 500,
});
ScrollReveal().reveal(".header__content h1", {
  ...scrollRevealOption,
  delay: 1000,
});

ScrollReveal().reveal(".order__card", {
  ...scrollRevealOption,
  interval: 500,
});

ScrollReveal().reveal(".event__content", {
  duration: 1000,
});



/**search box toggle */

const searchBtn = document.querySelector("[data-search-btn]");
const searchContainer = document.querySelector("[data-search-container]");
const searchSubmitBtn = document.querySelector("[data-search-submit-btn]");
const searchCloseBtn = document.querySelector("[data-search-close-btn]");

const searchBoxElems = [searchBtn, searchSubmitBtn, searchCloseBtn];

for (let i = 0; i < searchBoxElems.length; i++) {
  searchBoxElems[i].addEventListener("click", function () {
    searchContainer.classList.toggle("active");
    document.body.classList.toggle("active");
  });
}


/**menu */

function sinhala(){
  document.querySelector(".sinhalaf").style.display = "block";
  document.querySelector(".englishf").style.display = "none";
  document.querySelector(".dishesf").style.display = "none";
  document.querySelector(".beveragesf").style.display = "none";
  document.querySelector(".packagesf").style.display = "none";
}
function english(){
  document.querySelector(".sinhalaf").style.display = "none";
  document.querySelector(".englishf").style.display = "block";
  document.querySelector(".dishesf").style.display = "none";
  document.querySelector(".beveragesf").style.display = "none";
  document.querySelector(".packagesf").style.display = "none";
}
function drink(){
  document.querySelector(".sinhalaf").style.display = "none";
  document.querySelector(".englishf").style.display = "none";
  document.querySelector(".dishesf").style.display = "none";
  document.querySelector(".beveragesf").style.display = "none";
  document.querySelector(".packagesf").style.display = "none";
}

function dishes(){
  document.querySelector(".sinhalaf").style.display = "none";
  document.querySelector(".englishf").style.display = "none";
  document.querySelector(".dishesf").style.display = "block";
  document.querySelector(".beveragesf").style.display = "none";
  document.querySelector(".packagesf").style.display = "none";
}

function beverages(){
  document.querySelector(".sinhalaf").style.display = "none";
  document.querySelector(".englishf").style.display = "none";
  document.querySelector(".dishesf").style.display = "none";
  document.querySelector(".beveragesf").style.display = "block";
  document.querySelector(".packagesf").style.display = "none";
}

function packges(){
  document.querySelector(".sinhalaf").style.display = "none";
  document.querySelector(".englishf").style.display = "none";
  document.querySelector(".dishesf").style.display = "none";
  document.querySelector(".beveragesf").style.display = "none";
  document.querySelector(".packagesf").style.display = "block";
}

function allsh(){
  document.querySelector(".sinhalaf").style.display = "block";
  document.querySelector(".englishf").style.display = "block";
  document.querySelector(".dishesf").style.display = "block";
  document.querySelector(".beveragesf").style.display = "block";
  document.querySelector(".packagesf").style.display = "block";
}
