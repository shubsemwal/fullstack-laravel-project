// Crads section slider js testomonial

document.addEventListener('DOMContentLoaded', function () {
    const slider = document.querySelector('.fs-testimonial-slider');
    const nextBtn = document.querySelector('.fs-arrow-right');

    let cards = document.querySelectorAll('.fs-testimonial-card');
    const visibleCards = 2;
    let index = 0;

    // Clone first two cards and append (for smooth looping)
    for (let i = 0; i < visibleCards; i++) {
        slider.appendChild(cards[i].cloneNode(true));
    }

    cards = document.querySelectorAll('.fs-testimonial-card');
    const cardWidth = cards[0].offsetWidth + 24; // width + gap

    function slideNext() {
        index++;
        slider.style.transform = `translateX(-${index * cardWidth}px)`;

        // When reaching cloned cards, reset invisibly
        if (index === cards.length - visibleCards) {
            setTimeout(() => {
                slider.style.transition = 'none';
                index = 0;
                slider.style.transform = `translateX(0px)`;
                slider.offsetHeight; // force reflow
                slider.style.transition = 'transform 0.6s ease';
            }, 600);
        }
    }

    nextBtn.addEventListener('click', slideNext);
    setInterval(slideNext, 4000);
});

 // accordian section js

document.addEventListener('DOMContentLoaded', function () {
    const items = document.querySelectorAll('.fs-team-item');

    items.forEach(item => {
        item.addEventListener('click', () => {
            items.forEach(i => i.classList.remove('active'));
            item.classList.add('active');
        });
    });
});

//  Technology stack js for tabs
document.addEventListener("DOMContentLoaded", function () {
  const tabs = document.querySelectorAll(".tabs ul li a");
  const contents = document.querySelectorAll(".item");

  tabs.forEach(tab => {
    tab.addEventListener("click", function (e) {
      e.preventDefault();

      tabs.forEach(t => t.classList.remove("active"));
      contents.forEach(c => c.classList.remove("active"));

      this.classList.add("active");
      document.querySelector(this.getAttribute("href")).classList.add("active");
    });
  });
});
// Created by Our Seasoned Full Stack Developers

const sliderWrapper = document.getElementById("fsSliderWrapper");
const slides = document.querySelectorAll(".fs-slide");
const dotsContainer = document.getElementById("fsDots");

let currentIndex = 0;
let autoSlide;

/* Create dots */
slides.forEach((_, index) => {
    const dot = document.createElement("div");
    dot.classList.add("fs-dot");
    if (index === 0) dot.classList.add("active");

    dot.addEventListener("click", () => {
        goToSlide(index);
        resetAutoSlide();
    });

    dotsContainer.appendChild(dot);
});

const dots = document.querySelectorAll(".fs-dot");

/* Go to slide */
function goToSlide(index) {
    currentIndex = index;
    sliderWrapper.style.transform = `translateX(-${index * 100}%)`;

    dots.forEach(dot => dot.classList.remove("active"));
    dots[index].classList.add("active");
}

/* Next slide */
function nextSlide() {
    currentIndex = (currentIndex + 1) % slides.length;
    goToSlide(currentIndex);
}

/* Auto slide */
function startAutoSlide() {
    autoSlide = setInterval(nextSlide, 3000);
}

function stopAutoSlide() {
    clearInterval(autoSlide);
}

function resetAutoSlide() {
    stopAutoSlide();
    startAutoSlide();
}

/* Pause on hover */
sliderWrapper.addEventListener("mouseenter", stopAutoSlide);
sliderWrapper.addEventListener("mouseleave", startAutoSlide);

/* Init */
startAutoSlide();

// FAQ section js

function toggleFAQ(element) {
    const item = element.parentElement;
    const allItems = document.querySelectorAll('.clx-faq-item');

    allItems.forEach(i => {
        if (i !== item) i.classList.remove('active');
    });

    item.classList.toggle('active');
}

function handleSubmit(e) {
    e.preventDefault();
    alert("Form submitted successfully!");
}
