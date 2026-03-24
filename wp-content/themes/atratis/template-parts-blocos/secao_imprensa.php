<?php
/**
 * Bloco: Seção Imprensa
 * Descrição: Seção de imprensa/mídia.
 */

// Configurações Gerais (espaçamentos e backgrounds do ACF)
include 'conf_gerais.php';

// Campos Específicos do Bloco
$subtitulo = get_sub_field('subtitulo');
$titulo = get_sub_field('titulo');
$conteudo = get_sub_field('conteudo');
$link = get_sub_field('link');

$classe_extra = get_sub_field('classe');

?>

<section class="secao-imprensa <?php echo esc_attr($classe_extra); ?>" style="<?php echo esc_attr($geraisCSS); ?>">
    <div class="container">
        <div class="row secao-imprensa__grid" id="imprensa-grid-container">
            <?php
            // Extract current page from query var (either 'paged' or 'page')
            $paged = (get_query_var('paged')) ? get_query_var('paged') : ((get_query_var('page')) ? get_query_var('page') : 1);

            $args = array(
                'post_type'      => 'imprensa',
                'posts_per_page' => 6, // Change this to your desired number of posts per page
                'paged'          => $paged,
            );
            $query = new WP_Query($args);
            
            if ($query->have_posts()) {
                while ($query->have_posts()) {
                    $query->the_post();
                    echo '<div class="col-lg-4">';
                    get_template_part('template-parts/content-card-imprensa');
                    echo '</div>';
                }
            } else {
                echo '<div class="col-12"><p>Nenhum conteúdo encontrado.</p></div>';
            }
            ?>
        </div>

        <?php if ($query->max_num_pages > 1): ?>
            <div class="secao-imprensa__pagination">
                <?php
                echo paginate_links(array(
                    'base'      => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                    'format'    => '?paged=%#%',
                    'current'   => max(1, $paged),
                    'total'     => $query->max_num_pages,
                    'prev_text' => '&laquo; Anterior',
                    'next_text' => 'Próxima &raquo;',
                    'type'      => 'list',
                ));
                ?>
            </div>
            <?php
            // Carrega o script apenas quando a paginação é necessária e o bloco existe
            wp_enqueue_script('imprensa-pagination', get_template_directory_uri() . '/public/js/imprensa-pagination.js', array(), time(), true);
            wp_localize_script('imprensa-pagination', 'atratis_ajax', array('ajax_url' => admin_url('admin-ajax.php')));
            ?>
        <?php endif; wp_reset_postdata(); ?>

    </div>
</section>
