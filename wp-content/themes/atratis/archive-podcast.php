<?php
/**
 * Archive: Podcast
 * Descrição: Listagem de episódios do podcast com player Spotify embutido.
 *            Layout col-lg-8 (listagem) + col-lg-4 (sidebar).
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

<section class="secao-podcast secao-podcast--archive">
    <div class="container">
        <div class="row">

            <!-- ========== LISTAGEM ========== -->
            <div class="col-lg-8">
                <?php if (have_posts()): ?>
                    <div class="podcast-list row">
                        <?php while (have_posts()): the_post();
                            $spotify_raw = get_field('url_do_spotify');
                        ?>
                            <div class="col-md-6">
                                <article class="podcast-card">
                                    <?php echo $spotify_raw; ?>
                                </article>
                            </div>
                        <?php endwhile; ?>
                    </div>

                    <!-- Paginação -->
                    <div class="podcast-pagination">
                        <?php the_posts_pagination(array(
                            'prev_text' => '&laquo; Anterior',
                            'next_text' => 'Próximo &raquo;',
                        )); ?>
                    </div>

                <?php else: ?>
                    <p>Nenhum episódio publicado ainda.</p>
                <?php endif; ?>
            </div>

            <!-- ========== SIDEBAR ========== -->
            <div class="col-lg-4">
                <?php get_sidebar('podcast'); ?>
            </div>

        </div>
    </div>
</section>

<?php get_footer(); ?>
