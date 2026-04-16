<?php
/**
 * Archive: Empreendimentos
 * Descrição: Listagem de imóveis em grid 3 colunas com filtros client-side e paginação.
 *            Reutiliza o mesmo JSON (imoveisData) e cards da seção ACF.
 */
get_header();

// Busca termos para preencher os selects dinamicamente
$estados = get_terms(array('taxonomy' => 'estado', 'hide_empty' => true));
$cidades = get_terms(array('taxonomy' => 'cidade', 'hide_empty' => true));
$bairros = get_terms(array('taxonomy' => 'bairro', 'hide_empty' => true));
$estagios = get_terms(array('taxonomy' => 'estagio_obra', 'hide_empty' => true));
?>

<div class="breadcrumb">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <?php get_breadcrumb(); ?>
            </div>
        </div>
    </div>
</div>

<div class="titulo-page">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h1>Imóveis</h1>
            </div>
        </div>
    </div>
</div>


<section class="secao-empreendimentos secao-empreendimentos--archive">
    <div class="container secao-empreendimentos__container">

        <div class="secao-empreendimentos__filtros">
            <span class="secao-empreendimentos__filtros-label">Filtro:</span>

            <div class="secao-empreendimentos__filtros-grupo">

                <!-- Select: Cidade -->
                <div class="at-select" id="filtro-cidade" aria-label="Filtrar por Cidade">
                    <div class="at-select__trigger">
                        <span>Cidade</span>
                        <div class="at-select__arrow">
                            <svg width="14" height="8" viewBox="0 0 14 8" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 1L7 7L13 1" stroke="#00512A" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>
                    <div class="at-select__options">
                        <div class="at-select__option selected" data-value="todos">Cidade</div>
                        <?php foreach ($cidades as $term): ?>
                            <div class="at-select__option" data-value="<?php echo esc_attr($term->slug); ?>">
                                <?php echo esc_html($term->name); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Select: Bairro -->
                <div class="at-select" id="filtro-bairro" aria-label="Filtrar por Bairro">
                    <div class="at-select__trigger">
                        <span>Bairro</span>
                        <div class="at-select__arrow">
                            <svg width="14" height="8" viewBox="0 0 14 8" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 1L7 7L13 1" stroke="#00512A" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>
                    <div class="at-select__options">
                        <div class="at-select__option selected" data-value="todos">Bairro</div>
                        <?php foreach ($bairros as $term): ?>
                            <div class="at-select__option" data-value="<?php echo esc_attr($term->slug); ?>">
                                <?php echo esc_html($term->name); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Select: Estágio da Obra -->
                <div class="at-select" id="filtro-estagio" aria-label="Filtrar por Estágio da obra">
                    <div class="at-select__trigger">
                        <span>Estágio da obra</span>
                        <div class="at-select__arrow">
                            <svg width="14" height="8" viewBox="0 0 14 8" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 1L7 7L13 1" stroke="#00512A" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>
                    <div class="at-select__options">
                        <div class="at-select__option selected" data-value="todos">Estágio da obra</div>
                        <?php foreach ($estagios as $term): ?>
                            <div class="at-select__option" data-value="<?php echo esc_attr($term->slug); ?>">
                                <?php echo esc_html($term->name); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <button id="btn-filtrar" class="btn">Filtrar</button>

            </div>
        </div>

        <!-- Grid de Cards (sem Swiper — populada via JS) -->
        <div id="grid-imoveis" class="secao-empreendimentos__grid-archive">
            <!-- Cards gerados pelo empreendimentos.js entram aqui (sem .swiper-slide) -->
            <div class="secao-empreendimentos__loading">
                <p>Carregando empreendimentos...</p>
            </div>
        </div>

        <!-- Paginação JS -->
        <nav class="secao-empreendimentos__paginacao" id="paginacao-empreendimentos"
            aria-label="Paginação de empreendimentos"></nav>

    </div>
</section>


<?php get_footer(); ?>