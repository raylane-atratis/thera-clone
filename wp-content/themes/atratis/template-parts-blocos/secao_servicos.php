<?php
/**
 * Bloco: Seção Serviços
 * Descrição: Carrossel de serviços (CPT "servicos") com fundo que ultrapassa o container.
 *            Card reutilizável em template-parts/content-card-servico.php.
 */

include 'conf_gerais.php';

$subtitulo = get_sub_field('subtitulo');
$titulo = get_sub_field('titulo');
$link = get_sub_field('link');
$classe_extra = get_sub_field('classe');

$args = [
    'post_type' => 'servicos',
    'posts_per_page' => -1,
    'post_status' => 'publish',
    'orderby' => 'menu_order',
    'order' => 'ASC',
];

$servicos_query = new WP_Query($args);
?>

<section class="secao-servicos <?php echo esc_attr($classe_extra); ?>" style="<?php echo esc_attr($geraisCSS); ?>">



    <?php if ($servicos_query->have_posts()): ?>

        <div class="secao-servicos__banda">

            <div class="container">
                <?php if ($subtitulo || $titulo): ?>
                    <header class="secao-servicos__header">
                        <?php if ($subtitulo): ?>
                            <span class="secao-servicos__subtitulo">
                                <?php echo esc_html($subtitulo); ?>
                            </span>
                        <?php endif; ?>

                        <?php if ($titulo): ?>
                            <h2 class="secao-servicos__titulo">
                                <?php echo wp_kses_post($titulo); ?>
                            </h2>
                        <?php endif; ?>
                    </header>
                <?php endif; ?>
            </div>

            <img src="<?php echo esc_url(get_template_directory_uri() . '/public/images/img-svg-servicos.webp'); ?>" alt=""
                aria-hidden="true" class="secao-servicos__svg-deco" loading="lazy">

            <div class="container secao-servicos__container">

                <div class="swiper swiper-servicos">
                    <div class="swiper-wrapper">
                        <?php while ($servicos_query->have_posts()):
                            $servicos_query->the_post(); ?>
                            <div class="swiper-slide">
                                <?php get_template_part('template-parts/content-card-servico'); ?>
                            </div>
                        <?php endwhile;
                        wp_reset_postdata(); ?>
                    </div>
                </div>

                <div class="secao-servicos__nav">
                    <div class="swiper-button-prev secao-servicos__nav-btn secao-servicos__nav-btn--prev"
                        aria-label="Anterior">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="18" viewBox="0 0 15 28" fill="none"
                            aria-hidden="true">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M14.4273 15.5127C14.794 15.1183 15 14.5835 15 14.0258C15 13.4682 14.794 12.9334 14.4273 12.539L3.36277 0.642037C3.18234 0.441174 2.96652 0.280959 2.72789 0.17074C2.48926 0.0605213 2.23261 0.00250594 1.9729 7.94035e-05C1.7132 -0.00234713 1.45565 0.0508642 1.21527 0.156607C0.974899 0.262351 0.756516 0.418509 0.572871 0.61597C0.389226 0.813431 0.243994 1.04824 0.145649 1.3067C0.0473042 1.56515 -0.00218296 1.84208 7.34329e-05 2.12132C0.00233078 2.40057 0.0562868 2.67653 0.158793 2.93311C0.261301 3.18969 0.410306 3.42175 0.597115 3.61575L10.2789 14.0258L0.597115 24.4359C0.24083 24.8326 0.0436859 25.3638 0.0481424 25.9152C0.052599 26.4666 0.258299 26.9941 0.62094 27.384C0.983582 27.774 1.47415 27.9951 1.98698 27.9999C2.49981 28.0047 2.99388 27.7927 3.36277 27.4097L14.4273 15.5127Z"
                                fill="currentColor" style="transform: scaleX(-1); transform-origin: center;" />
                        </svg>
                    </div>

                    <div class="swiper-pagination swiper-servicos-pagination"></div>

                    <div class="swiper-button-next secao-servicos__nav-btn secao-servicos__nav-btn--next"
                        aria-label="Próximo">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="18" viewBox="0 0 15 28" fill="none"
                            aria-hidden="true">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M14.4273 15.5127C14.794 15.1183 15 14.5835 15 14.0258C15 13.4682 14.794 12.9334 14.4273 12.539L3.36277 0.642037C3.18234 0.441174 2.96652 0.280959 2.72789 0.17074C2.48926 0.0605213 2.23261 0.00250594 1.9729 7.94035e-05C1.7132 -0.00234713 1.45565 0.0508642 1.21527 0.156607C0.974899 0.262351 0.756516 0.418509 0.572871 0.61597C0.389226 0.813431 0.243994 1.04824 0.145649 1.3067C0.0473042 1.56515 -0.00218296 1.84208 7.34329e-05 2.12132C0.00233078 2.40057 0.0562868 2.67653 0.158793 2.93311C0.261301 3.18969 0.410306 3.42175 0.597115 3.61575L10.2789 14.0258L0.597115 24.4359C0.24083 24.8326 0.0436859 25.3638 0.0481424 25.9152C0.052599 26.4666 0.258299 26.9941 0.62094 27.384C0.983582 27.774 1.47415 27.9951 1.98698 27.9999C2.49981 28.0047 2.99388 27.7927 3.36277 27.4097L14.4273 15.5127Z"
                                fill="currentColor" />
                        </svg>
                    </div>
                </div>

            </div>

            <?php if ($link): ?>
                <div class="container">
                    <div class="secao-servicos__cta">
                        <a href="<?php echo esc_url($link['url']); ?>" class="btn btn--primary" <?php echo !empty($link['target']) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                            Ver todos
                        </a>
                    </div>
                    </div>
            <?php endif; ?>
            </div>

    <?php endif; ?>



</section>