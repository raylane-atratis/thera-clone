<?php

/**
 * Block: Seção Perguntas Frequentes
 */

// 1. Configurações Gerais
include 'conf_gerais.php';

$titulo = get_sub_field('titulo');
$texto_fim = get_sub_field('texto-fim') ? get_sub_field('texto-fim') : "Dúvidas? Fale conosco";
$link_fale_conosco = get_sub_field('link-fale-conosco');

// Query para buscar as perguntas do post type 'faq'
$args = array(
    'post_type'      => 'faq',
    'posts_per_page' => -1,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
);

$query_faq = new WP_Query($args);
$current_page_url = get_permalink();
$faq_categorias = get_terms(array(
    'taxonomy'   => 'categoria-faq',
    'hide_empty' => false,
));

wp_enqueue_script(
    'faq-ajax',
    get_template_directory_uri() . '/public/js/faq-ajax.js',
    array(),
    filemtime(get_template_directory() . '/public/js/faq-ajax.js'),
    true
);

wp_localize_script('faq-ajax', 'atratisFaqAjax', array(
    'ajax_url'         => admin_url('admin-ajax.php'),
    'nonce'            => wp_create_nonce('atratis_faq_filter'),
    'current_page_url' => $current_page_url,
));

?>

<section class="secao-faq <?php echo esc_attr($classe); ?>" style="<?php echo esc_attr($geraisCSS); ?>">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12">

                <?php if ($titulo) : ?>
                    <div class="faq__header">
                        <h2><?php echo esc_html($titulo); ?></h2>
                    </div>
                <?php endif; ?>

                <div class="faq__filter">
                    <span class="faq__filter-label">Filtro:</span>
                    <div class="at-select" id="faq-filter">
                        <div class="at-select__trigger">
                            <span>Todos</span>
                            <div class="at-select__arrow">
                                <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 1L7 7L13 1" stroke="#00512A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>
                        <div class="at-select__options">
                            <div class="at-select__option selected" data-value="all">Todos</div>
                            <?php if (!is_wp_error($faq_categorias) && !empty($faq_categorias)) : ?>
                                <?php foreach ($faq_categorias as $categoria) : ?>
                                    <div class="at-select__option" data-value="<?php echo esc_attr($categoria->slug); ?>">
                                        <?php echo esc_html($categoria->name); ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="faq__wrapper" id="faq-wrapper">
                    <?php if ($query_faq->have_posts()) : ?>
                        <?php while ($query_faq->have_posts()) : $query_faq->the_post();
                            $pergunta = get_the_title();
                            $resposta = apply_filters('the_content', get_the_content());
                            atratis_render_faq_item($pergunta, $resposta, $current_page_url);
                        endwhile; ?>
                    <?php else : ?>
                        <p class="faq__empty">Nenhuma pergunta encontrada.</p>
                    <?php endif; ?>
                    <?php wp_reset_postdata(); ?>
                </div>

                <div class="faq__divider-container">
                    <div class="faq__divider-line"></div>
                    <a href="<?php echo $link_fale_conosco; ?>" class="faq__btn-fale-conosco">
                        <svg width="27" height="32" viewBox="0 0 27 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M25.9995 0.503418C24.8915 3.09123 23.787 5.67903 22.6789 8.27038C22.3674 9.00318 22.0559 9.73952 21.7443 10.4723C21.6346 10.7414 21.4753 11.1343 21.2771 11.6052C21.0292 12.1999 20.9797 12.3061 20.9124 12.43C20.9124 12.43 20.5974 13.0849 19.8964 13.5734C18.8344 14.3098 17.5847 14.2921 16.1758 14.3027C16.5156 13.4672 21.5709 0.95655 21.7585 0.503418H25.996H25.9995Z" stroke="#42CE02" stroke-miterlimit="10" />
                            <path d="M16.5316 8.95728H13.1331L9.16824 1.15846C9.01248 0.857549 9.23196 0.5 9.57181 0.5H12.2127C12.7367 0.5 13.2146 0.797368 13.4518 1.26466L16.9352 8.30237C17.0874 8.60327 16.8679 8.95728 16.5316 8.95728Z" stroke="#42CE02" stroke-miterlimit="10" />
                            <path d="M9.12109 30.789C10.2291 28.2012 11.3337 25.6134 12.4417 23.0221C12.7532 22.2893 13.0648 21.5529 13.3763 20.8201C13.486 20.5511 13.6453 20.1581 13.8436 19.6873C14.0914 19.0926 14.1409 18.9828 14.2082 18.8625C14.2082 18.8625 14.5233 18.2075 15.2242 17.719C16.2862 16.9827 17.5359 17.0004 18.9449 16.9897C18.605 17.8252 13.5498 30.3359 13.3621 30.789H9.12463H9.12109Z" stroke="#42CE02" stroke-miterlimit="10" />
                            <path d="M18.5856 22.3352H21.984L25.949 30.134C26.1047 30.4349 25.8852 30.7925 25.5454 30.7925H22.9045C22.3805 30.7925 21.9026 30.4951 21.6654 30.0278L18.182 22.9901C18.0298 22.6892 18.2492 22.3352 18.5891 22.3352H18.5856Z" stroke="#42CE02" stroke-miterlimit="10" />
                            <path d="M0.0078125 6.5321C2.59562 7.64015 5.18343 8.74466 7.77478 9.85271C8.50758 10.1642 9.24392 10.4758 9.97672 10.7873C10.2458 10.897 10.6387 11.0563 11.1095 11.2546C11.7043 11.5024 11.8105 11.552 11.9344 11.6192C11.9344 11.6192 12.5893 11.9343 13.0778 12.6352C13.8142 13.6973 13.7965 14.9469 13.8071 16.3559C12.9681 16.016 0.457404 10.9608 0.0078125 10.7696V6.5321Z" fill="#42CE02" />
                            <path d="M8.45728 16.002V19.4005L0.658457 23.3654C0.357549 23.5211 0 23.3016 0 22.9618V20.3209C0 19.797 0.297368 19.319 0.76466 19.0819L7.80237 15.5984C8.10327 15.4462 8.45728 15.6657 8.45728 16.002Z" fill="#42CE02" />
                        </svg>
                        <span class="faq__fale-conosco-text"><?php echo esc_html($texto_fim); ?></span>
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>
