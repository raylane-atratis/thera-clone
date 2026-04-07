import Swiper from "swiper";
import { Pagination } from "swiper/modules";
import "swiper/css";
import "swiper/css/pagination";

export function initFullCarrossel() {
  const el = document.querySelector(".swiper-full-carrossel");
  if (!el) return;

  new Swiper(el, {
    modules: [Pagination],
    slidesPerView: "auto",
    centeredSlides: true,
    spaceBetween: 16,
    loop: true,
    pagination: {
      el: ".swiper-full-carrossel-pagination",
      clickable: true,
      type: "bullets",
    },
    breakpoints: {
      1200: {
        spaceBetween: 24,
      },
      768: {
        spaceBetween: 16,
      },
      450: {
        spaceBetween: 16,
      },
    },
  });
}
