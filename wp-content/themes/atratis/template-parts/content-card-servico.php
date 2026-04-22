<?php
/**
 * Componente: Card Serviço
 * Requer estar dentro de um loop WP (the_post() já chamado).
 */

$post_id   = get_the_ID();
$title     = get_the_title();
$excerpt   = get_the_excerpt();
$permalink = get_permalink();
$thumb_id  = get_post_thumbnail_id($post_id);
?>

<article class="card-servico">
    <a href="<?php echo esc_url($permalink); ?>"
       class="card-servico__link"
       aria-label="<?php echo esc_attr(sprintf('Ver serviço: %s', $title)); ?>">

        <div class="card-servico__imagem">
            <?php if ($thumb_id): ?>
                <?php echo wp_get_attachment_image($thumb_id, 'medium_large', false, [
                    'class'   => 'card-servico__img',
                    'loading' => 'lazy',
                ]); ?>
            <?php endif; ?>
        </div>

        <div class="card-servico__body">
            <strong class="card-servico__titulo"><?php echo esc_html($title); ?></strong>

            <?php if ($excerpt): ?>
                <p class="card-servico__descricao"><?php echo esc_html($excerpt); ?></p>
            <?php endif; ?>
        </div>

    </a>
</article>
