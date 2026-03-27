<?php
/**
 * Archive: Nossas Lojas
 * Descrição: Listagem de lojas em grid 3 colunas com filtros client-side e paginação.
 */
get_header();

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
                <h1><?php echo post_type_archive_title( '', false ); ?></h1>
            </div>
        </div>
    </div>
</div>


<section class="secao-nossas-lojas secao-nossas-lojas__archive">
    <div class="container secao-nossas-lojas__container">
        <div class="row">
            <div class="col-lg-12">
                <?php if (have_posts()): ?>
                  <div class="row">
                    <?php while (have_posts()): the_post(); ?>
                      <div class="col-md-4">
                        <?php get_template_part('template-parts/content-card-nossas-lojas'); ?>
                      </div>
                    <?php endwhile; ?>
                  </div>
                <?php endif; ?>
            </div>
            
        </div>
    </div>
</section>


<?php get_footer(); ?>