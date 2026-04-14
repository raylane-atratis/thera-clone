(function () {
  if (window.__formObserverLoaded) return;
  window.__formObserverLoaded = true;

  console.log("Observer iniciado");

  let cidadesData = null;

  // URL dinâmica para não quebrar em produção / subdiretórios
  let themeUrl = window.atratisData ? window.atratisData.themeUrl : "";
  if (!themeUrl) {
    const scripts = document.getElementsByTagName("script");
    for (let i = 0; i < scripts.length; i++) {
      if (scripts[i].src && scripts[i].src.indexOf("themes/atratis") !== -1) {
        themeUrl = scripts[i].src.split("/assets/")[0].split("/src/")[0];
        break;
      }
    }
  }

  const jsonUrl = themeUrl
    ? themeUrl + "/assets/json/municipios.json"
    : "/wp-content/themes/atratis/assets/json/municipios.json";

  // 🔥 CARREGA JSON UMA VEZ — Observer só inicia após dados prontos
  fetch(jsonUrl)
    .then((r) => r.json())
    .then((cidades) => {
      cidadesData = cidades;
      console.log("JSON carregado", cidades.length + " cidades listadas.");
      initForms();
      observeForms();
    })
    .catch((err) => {
      console.error("Erro ao carregar JSON:", err);
    });

  // =========================
  // 🔥 OBSERVER
  // =========================
  function observeForms() {
    const observer = new MutationObserver(() => initForms());
    observer.observe(document.body, { childList: true, subtree: true });
  }

  // =========================
  // 🔥 INIT FORM
  // =========================
  function initForms() {
    // Busca todas as DIVS wrapper providas no formulario CF7
    const formContainers = document.querySelectorAll(
      ".formulario-proposta, .formulario-orcamento, .form-dad",
    );

    formContainers.forEach((container) => {
      // Sobe até capturar o elemento <form> de fato onde o submit vai acontecer
      const formEl = container.closest("form");

      // Se por acaso a div estiver solta sem um form em volta (preview html etc), pegamos a div com fallback.
      const targetEventEl = formEl || container;

      if (targetEventEl.dataset.initialized) return;
      targetEventEl.dataset.initialized = "true";

      console.log("Inicializando form", targetEventEl);

      const uf = container.querySelector('#uf, [name="uf"], select[id*="uf"]');
      // Adicionado ID #cidade_proxy que você usa em `.formulario-proposta`
      const cidadeSelect = container.querySelector(
        "#cidade_proxy, #cidade_select",
      );
      const cidadeHidden =
        container.querySelector("#cidade") ||
        container.querySelector('[name="cidade"]');

      if (!uf || !cidadeSelect || !cidadeHidden) {
        console.warn("Faltando inputs principais para estado/municipio", {
          uf,
          cidadeSelect,
          cidadeHidden,
        });
      }

      // =========================
      // 🟢 CIDADES
      // =========================
      if (uf && cidadeSelect && cidadesData) {
        const handleUfChange = function () {
          const estado = this.value.trim();

          cidadeSelect.innerHTML = '<option value="">Cidade:</option>';
          if (cidadeHidden) setFieldValue(cidadeHidden, "");

          if (!estado) return;

          const filtradas = cidadesData.filter((c) => c.Uf === estado);
          filtradas.forEach((cidade) => {
            const option = document.createElement("option");
            // Usamos `.Nome` no value ao invés de `.Ibge` para que o lead receba o nome da cidade por e-mail no CF7,
            // ao invés do código numeral sem sentido - a menos que fosse salvo ativamente como numérico e tratado dps.
            option.value = cidade.Nome;
            option.textContent = cidade.Nome;
            cidadeSelect.appendChild(option);
          });
        };

        uf.addEventListener("change", handleUfChange);
        uf.addEventListener("input", handleUfChange);

        const handleCidadeChange = function () {
          if (!cidadeHidden) return;
          setFieldValue(cidadeHidden, this.value);
        };

        cidadeSelect.addEventListener("change", handleCidadeChange);
        cidadeSelect.addEventListener("input", handleCidadeChange);
      }

      // =========================
      // 🔴 GARANTE VALORES NO SUBMIT
      // CF7 revalida no momento do envio — força os valores novamente
      // =========================
      targetEventEl.addEventListener(
        "submit",
        function () {
          if (cidadeHidden && cidadeSelect && cidadeSelect.value) {
            setFieldValue(cidadeHidden, cidadeSelect.value);
          }
        },
        true,
      ); // true = captura antes do CF7 processar
    });
  }

  // =========================
  // 🛠 HELPERS
  // =========================

  /**
   * Seta o valor no input e dispara os eventos que o CF7 escuta
   * para considerar o campo como preenchido e válido.
   */
  function setFieldValue(el, value) {
    // Seta via descriptor nativo — necessário para frameworks que usam getter/setter
    const nativeInputValueSetter = Object.getOwnPropertyDescriptor(
      window.HTMLInputElement.prototype,
      "value",
    );
    if (nativeInputValueSetter) {
      nativeInputValueSetter.set.call(el, value);
    } else {
      el.value = value;
    }

    el.dispatchEvent(new Event("input", { bubbles: true }));
    el.dispatchEvent(new Event("change", { bubbles: true }));

    // Remove marcação de inválido do CF7
    clearValidation(el);

    console.log("Campo setado:", el.id || el.name, "=", value);
  }

  function clearValidation(el) {
    const wrap = el.closest(".wpcf7-form-control-wrap");
    if (!wrap) return;
    wrap.classList.remove("wpcf7-not-valid");
    const tip = wrap.querySelector(".wpcf7-not-valid-tip");
    if (tip) tip.remove();
  }
})();
