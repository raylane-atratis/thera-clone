/**
 * Canal de Vendas — Exibe a barra lateral fixa somente após o banner.
 * Usa IntersectionObserver para performance máxima (sem scroll listener).
 */
export function initCanalVendas() {
  const sidebar = document.querySelector(".canal-vendas");
  if (!sidebar) return;

  // Lógica para minimizar/maximizar no mobile
  // Fica aqui no topo para garantir que funcione em todas as páginas (mesmo as sem banner)
  const toggleBtn = sidebar.querySelector(".canal-vendas__toggle");
  if (toggleBtn) {
    toggleBtn.addEventListener("click", () => {
      sidebar.classList.toggle("is-minimized");
    });
  }

  // Detecta o banner (pode ser .banner-section ou .page-banner)
  const banner =
    document.querySelector(".banner-section") ||
    document.querySelector(".page-banner");

  // Se não existir banner na página, exibe a barra imediatamente
  if (!banner) {
    sidebar.classList.add("is-visible");
    return;
  }

  // IntersectionObserver: quando o banner sai da viewport, mostra a barra
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) {
          // Banner saiu da viewport → mostra a barra
          sidebar.classList.add("is-visible");
        } else {
          // Banner voltou à viewport → esconde a barra
          sidebar.classList.remove("is-visible");
        }
      });
    },
    {
      threshold: 0, // Dispara assim que o banner sai/entra completamente
    },
  );

  observer.observe(banner);
}
