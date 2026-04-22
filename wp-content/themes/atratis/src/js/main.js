// Importa o SCSS principal (Subimos um nível com ../)
import "../scss/style.scss";

// Importar apenas o necessário
import Swiper from "swiper";
import { Fancybox } from "@fancyapps/ui";

// Importar CSS das libs (O Vite vai juntar no seu style.css final!)
import "swiper/css";
import "@fancyapps/ui/dist/fancybox/fancybox.css";

import "./menu.js";
import "./banner.js";
import { initPhoneMasks, initCpfMasks, initMoneyMasks } from "./masks.js";
import { initAnimations } from "./animations.js";
import { initSearch } from "./search.js";
import { initSecaoDepoimentoSwiper } from "./secao-depoimento-swiper.js";
import { initSecaoServicosSwiper } from "./secao-servicos-swiper.js";
import { initEmpreendimentos } from "./empreendimentos.js";
import "./forms-select-estados-municipios.js";
import { initCustomSelects } from "./custom-select.js";

// Inicializa os componentes
document.addEventListener("DOMContentLoaded", () => {
  initPhoneMasks();
  initCpfMasks();
  initMoneyMasks();
  initAnimations();
  initSearch();
  initSecaoDepoimentoSwiper();
  initSecaoServicosSwiper();
  initEmpreendimentos();
  initCustomSelects();
  // Binding global do Fancybox
  Fancybox.bind("[data-fancybox]", {});
});
