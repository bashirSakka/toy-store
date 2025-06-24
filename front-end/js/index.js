document.addEventListener("DOMContentLoaded", function () {
  window.addEventListener("scroll", function () {
    const element = document.getElementById("fixed");
    const scrollPosition = window.scrollY;

    if (scrollPosition > 156) {
      element.classList.add("fixed-header");
      document.getElementById("main").style.marginTop = "60px";
    } else {
      element.classList.remove("fixed-header");
      document.getElementById("main").style.marginTop = "0px";
    }
  });
});

document.getElementById("buy").addEventListener("click", function () {
  const elem = document.getElementById("add-cart");
  let pos = 0; // Start position
  let id = null; // Variable to hold interval ID

  // Clear any existing interval
  clearInterval(id);

  // Start a new interval for the animation
  id = setInterval(frame, 5);

  function frame() {
    if (pos >= 350) {
      clearInterval(id); // Stop the animation when pos reaches 350
    } else {
      pos++; // Increment position
      elem.style.bottom = pos + "px"; // Move down
      elem.style.left = pos + "px"; // Move right
    }
  }
});

//when pressed on the menu button , show the options
function showItems() {
  document.getElementById("myDropdown").classList.toggle("show");
}

// Close the dropdown menu if the user clicks outside of it
window.onclick = function (event) {
  if (!event.target.matches(".dropbtn")) {
    var dropdowns = document.getElementsByClassName("dropdown-content");
    var i;
    for (i = 0; i < dropdowns.length; i++) {
      var openDropdown = dropdowns[i];
      if (openDropdown.classList.contains("show")) {
        openDropdown.classList.remove("show");
      }
    }
  }
};

document.addEventListener("DOMContentLoaded", function () {
  window.addEventListener("scroll", function () {
    const element = document.getElementById("fixed");
    const scrollPosition = window.scrollY;

    if (scrollPosition >= 200) {
      element.classList.add("fixed-header");
      document.getElementById("main").style.marginTop = "60px";
    } else {
      element.classList.remove("fixed-header");
      document.getElementById("main").style.marginTop = "0px";
    }
  });
});
