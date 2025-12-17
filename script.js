

let search = document.querySelector('.search-box');

document.querySelector('#search-icon').onclick = () =>{
  search.classList.toggle('active'); 
}


var game_images = new Swiper(".game-img-slider", { 
  slidesPerView: 1,
  spaceBetween: 0,
  loop: true,
  autoplay: {
    delay: 3000,
    disableOnInteraction: false,
  },

  speed: 2000,
  effect: "coverflow",
  // coverflowEffect: {
  //   rotate: 0,
  //   stretch: 0,
  //   depth: 100,
  //   modifier: 1,
  //   slideShadows: false,
  // },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
});

