<?php
/**
 * Sidebar: Podcast
 * Descrição: Sidebar da listagem de podcasts com navegação por categorias
 *            e cards de CTA para Spotify e YouTube.
 */

// Busca categorias do CPT podcast (ajuste 'category' para a taxonomy real se for diferente)
$podcast_category = get_term_by('name', 'Podcast', 'category');
$subcategories    = [];

if ($podcast_category) {
    $subcategories = get_categories(array(
        'child_of'   => $podcast_category->term_id,
        'hide_empty' => true,
    ));
}
?>

<aside class="sidebar sidebar--podcast">

    <!-- 1. Navegação por Categorias -->
    <?php if (!empty($subcategories)): ?>
        <div class="sidebar__section sidebar__nav">
            <h3 class="sidebar__title"><?php esc_html_e('Navegue por:', 'atratis'); ?></h3>
            <ul class="sidebar__list">
                <?php foreach ($subcategories as $subcategory):
                    $is_current = is_category($subcategory->term_id);
                    $item_class = 'sidebar__item' . ($is_current ? ' sidebar__item--active' : '');
                ?>
                    <li class="<?php echo esc_attr($item_class); ?>">
                        <a href="<?php echo esc_url(get_category_link($subcategory->term_id)); ?>" class="sidebar__link">
                            <?php echo esc_html($subcategory->name); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- 2. Card Spotify -->
    <div class="sidebar__section sidebar__cta-card">
        <a href="https://open.spotify.com/show/3kookX7AMNlzRPeAUWTfNO?si=b46e37b1300f496a" target="_blank" rel="noopener noreferrer" aria-label="Conheça nosso perfil no Spotify">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/public/images/Card-spotify.png'); ?>"
                 alt="Conheça o nosso perfil no Spotify"
                 class="sidebar__cta-image"
                 loading="lazy">
        </a>
    </div>

    <!-- 3. Card YouTube -->
    <div class="sidebar__section sidebar__cta-card">
        <a href="https://www.youtube.com/@victaengenharia" target="_blank" rel="noopener noreferrer" aria-label="Conheça nosso canal no YouTube">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/public/images/Card-youtube.png'); ?>"
                 alt="Conheça o nosso canal no YouTube"
                 class="sidebar__cta-image"
                 loading="lazy">
        </a>
    </div>

</aside>
