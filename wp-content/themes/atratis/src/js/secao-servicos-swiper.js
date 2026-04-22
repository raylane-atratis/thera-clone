import Swiper from "swiper";
import { Pagination, Navigation } from "swiper/modules";

export function initSecaoServicosSwiper() {
  const container = document.querySelector(".swiper-servicos");
  if (!container) return;

  new Swiper(container, {
    modules: [Pagination, Navigation],
    slidesPerView: 1.15,
    spaceBetween: 16,
    centeredSlides: false,
    navigation: {
      nextEl: ".secao-servicos__nav-btn--next",
      prevEl: ".secao-servicos__nav-btn--prev",
    },
    pagination: {
      el: ".swiper-servicos-pagination",
      clickable: true,
    },
    breakpoints: {
      768: {
        slidesPerView: 2.25,
        spaceBetween: 20,
      },
      1024: {
        slidesPerView: "auto",
        spaceBetween: 24,
        centeredSlides: false,
      },
    },
  });
}
