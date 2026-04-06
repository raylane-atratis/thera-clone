<?php
/**
 * Componente: Card Nossas Lojas
 * Descrição: Card reutilizável de post do nossas lojas com imagem, badge de categoria,
 *            data, título e botão CTA. Usado no archive-nossas-lojas.php.
 *
 * Requer estar dentro de um loop WP (the_post() já chamado).
 */

$post_id = get_the_ID();
$categories = get_the_category();
$cat_name = !empty($categories) ? $categories[0]->name : '';
$title = get_the_title();
$horario = get_field('horario', $post_id);
$endereco = get_field('endereco', $post_id);
$link_botao = get_field('link_botao', $post_id);
$thumb_id = get_post_thumbnail_id($post_id);

$link_url = isset($link_botao['url']) ? $link_botao['url'] : (is_string($link_botao) ? $link_botao : '#');
$link_target = isset($link_botao['target']) && $link_botao['target'] ? $link_botao['target'] : '_blank';
$link_title = isset($link_botao['title']) && $link_botao['title'] ? $link_botao['title'] : 'Ver no mapa';
?>

<article <?php post_class('card-nossas-lojas'); ?>>
    <div class="card-nossas-lojas__imagem">
        <?php if ($cat_name): ?>
            <span class="card-nossas-lojas__categoria"><?php echo esc_html($cat_name); ?></span>
        <?php endif; ?>

        <?php if ($thumb_id): ?>
            <?php if ($link_url !== '#'): ?>
                <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>" aria-label="<?php echo esc_attr(sprintf('Ver mapa: %s', $title)); ?>">
            <?php endif; ?>
            
            <?php echo wp_get_attachment_image($thumb_id, 'medium_large', false, [
                'class' => 'card-nossas-lojas__img',
                'loading' => 'lazy',
            ]); ?>
            
            <?php if ($link_url !== '#'): ?>
                </a>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="card-nossas-lojas__conteudo">
        <h3 class="card-nossas-lojas__titulo"><?php echo esc_html($title); ?></h3>

        <?php if ($horario): ?>
            <div class="card-nossas-lojas__meta card-nossas-lojas__horario">
                <svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M11.5 23C5.15871 23 0 17.8413 0 11.5C0 5.15871 5.15871 0 11.5 0C17.8413 0 23 5.15871 23 11.5C23 17.8413 17.8413 23 11.5 23ZM11.5 1.91667C6.21575 1.91667 1.91667 6.21575 1.91667 11.5C1.91667 16.7843 6.21575 21.0833 11.5 21.0833C16.7843 21.0833 21.0833 16.7843 21.0833 11.5C21.0833 6.21575 16.7843 1.91667 11.5 1.91667ZM16.2917 11.5C16.2917 10.97 15.8633 10.5417 15.3333 10.5417H12.4583V5.75C12.4583 5.22004 12.029 4.79167 11.5 4.79167C10.971 4.79167 10.5417 5.22004 10.5417 5.75V11.5C10.5417 12.03 10.971 12.4583 11.5 12.4583H15.3333C15.8633 12.4583 16.2917 12.03 16.2917 11.5Z" fill="#00512A"/>
                </svg>
                <span><?php echo esc_html($horario); ?></span>
            </div>
        <?php endif; ?>

        <?php if ($endereco): ?>
            <div class="card-nossas-lojas__meta card-nossas-lojas__endereco">
                <?php echo wp_kses_post($endereco); ?>
            </div>
        <?php endif; ?>

        <?php if ($link_botao): ?>
            <a href="<?php echo esc_url($link_url); ?>" class="btn card-nossas-lojas__btn" target="<?php echo esc_attr($link_target); ?>">
                <svg width="26" height="31" viewBox="0 0 26 31" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M13 0C9.55357 0.00376015 6.24937 1.36306 3.81226 3.77971C1.37515 6.19635 0.00413694 9.47299 0 12.8908C0 16.2104 2.59192 21.4055 7.70414 28.3314C8.31273 29.1582 9.10958 29.8309 10.0298 30.2946C10.9501 30.7583 11.9678 31 13 31C14.0322 31 15.0499 30.7583 15.9702 30.2946C16.8904 29.8309 17.6873 29.1582 18.2959 28.3314C23.4081 21.4055 26 16.2104 26 12.8908C25.9959 9.47299 24.6249 6.19635 22.1877 3.77971C19.7506 1.36306 16.4464 0.00376015 13 0ZM13 18.0291C11.9696 18.0291 10.9623 17.726 10.1055 17.1583C9.24877 16.5906 8.58101 15.7837 8.18668 14.8396C7.79236 13.8955 7.68918 12.8567 7.89021 11.8544C8.09123 10.8522 8.58743 9.93159 9.31604 9.20902C10.0447 8.48645 10.973 7.99437 11.9836 7.79501C12.9942 7.59566 14.0418 7.69797 14.9937 8.08903C15.9457 8.48008 16.7594 9.1423 17.3319 9.99195C17.9043 10.8416 18.2099 11.8405 18.2099 12.8624C18.2099 14.2327 17.661 15.5468 16.684 16.5158C15.7069 17.4847 14.3818 18.0291 13 18.0291Z" fill="#00512A"/>
                </svg>
                <?php echo esc_html($link_title); ?>
            </a>
        <?php endif; ?>
    </div>
</article>
