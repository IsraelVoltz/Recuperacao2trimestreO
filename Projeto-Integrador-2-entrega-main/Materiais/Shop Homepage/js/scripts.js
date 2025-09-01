/*!
* Start Bootstrap - Shop Homepage v5.0.6 (https://startbootstrap.com/template/shop-homepage)
* Copyright 2013-2023 Start Bootstrap
* Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-shop-homepage/blob/master/LICENSE)
*/
// Gradiente do body segue o mouse
document.body.addEventListener('mousemove', function(e) {
  const x = (e.clientX / window.innerWidth) * 100;
  const y = (e.clientY / window.innerHeight) * 100;
  document.body.style.setProperty('--x', x + '%');
  document.body.style.setProperty('--y', y + '%');
  document.body.classList.add('gradient-move');
});
document.body.addEventListener('mouseleave', function() {
  document.body.classList.remove('gradient-move');
});

// Carrossel de imagens dos jogos
const carouselImgs = document.querySelectorAll('.carousel-img');
let carouselIndex = 0;
let carouselInterval;

function updateCarousel() {
  const total = carouselImgs.length;
  carouselImgs.forEach((img, i) => {
    img.classList.remove('center', 'left', 'right', 'entering');
    img.style.opacity = 0;
    img.style.zIndex = 1;
  });
  // Central
  const prevIndex = (carouselIndex - 1 + total) % total;
  const nextIndex = (carouselIndex + 1) % total;
  const enteringIndex = carouselIndex;
  carouselImgs[enteringIndex].classList.add('center', 'entering');
  setTimeout(() => {
    carouselImgs[enteringIndex].classList.remove('entering');
  }, 700);
  // Esquerda
  carouselImgs[prevIndex].classList.add('left');
  // Direita
  carouselImgs[nextIndex].classList.add('right');
}

function nextCarousel() {
  carouselIndex = (carouselIndex + 1) % carouselImgs.length;
  updateCarousel();
}

function startCarousel() {
  carouselInterval = setInterval(nextCarousel, 2000);
}

updateCarousel();
startCarousel();