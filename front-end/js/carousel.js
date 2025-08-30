const carousel = document.querySelector(".carousel");
const nextBtn = document.querySelector(".next-carousel");
const prevBtn = document.querySelector(".prev-carousel");

carousel.addEventListener("mouseenter", () => {
  nextBtn.style.transform = "translateX(0)";
  nextBtn.style.opacity = "1";

  prevBtn.style.transform = "translateX(0)";
  prevBtn.style.opacity = "1";
});

carousel.addEventListener("mouseleave", () => {
  nextBtn.style.transform = "translateX(25px)";
  nextBtn.style.opacity = "0";

  prevBtn.style.transform = "translateX(-25px)";
  prevBtn.style.opacity = "0";
});

let slideIndex = 1;
showSlides(slideIndex);

// Next/previous controls
function plusSlides(n) {
  showSlides((slideIndex += n));
}

// Thumbnail image controls
function currentSlide(n) {
  showSlides((slideIndex = n));
}

function showSlides(n) {
  let i;
  let slides = document.getElementsByClassName("mySlides");
  let dots = document.getElementsByClassName("dot");
  if (n > slides.length) {
    slideIndex = 1;
  }
  if (n < 1) {
    slideIndex = slides.length;
  }
  for (i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";
  }
  for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace(" active", "");
  }
  slides[slideIndex - 1].style.display = "block";
  dots[slideIndex - 1].className += " active";
}

// .carousel:hover .next-carousel {
//     transform: translate(25px);
//     opacity: 1;

// }

// .carousel:hover .prev-carousel {
//     transform: translate(-25px);
//     opacity: 1;

// }
