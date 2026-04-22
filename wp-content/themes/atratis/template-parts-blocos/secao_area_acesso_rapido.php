<?php
/**
 * Bloco: Seção Área de Acesso Rápido
 * Campos ACF: subtitulo, titulo, cards (repeater: titulo, descricao, imagem, texto_botao, link_botao)
 */

include 'conf_gerais.php';

$subtitulo = get_sub_field('subtitulo');
$titulo    = get_sub_field('titulo');
$cards     = get_sub_field('cards');
$classe_extra = get_sub_field('classe');
?>

<section class="secao-acesso-rapido <?php echo esc_attr($classe_extra); ?>" style="<?php echo esc_attr($geraisCSS); ?>">
    <div class="container">

        <?php if ($subtitulo || $titulo) : ?>
            <header class="secao-acesso-rapido__header">
                <?php if ($subtitulo) : ?>
                    <span class="secao-acesso-rapido__subtitulo">
                        <?php echo esc_html($subtitulo); ?>
                    </span>
                <?php endif; ?>

                <?php if ($titulo) : ?>
                    <h2 class="secao-acesso-rapido__titulo">
                        <?php echo wp_kses_post($titulo); ?>
                    </h2>
                <?php endif; ?>
            </header>
        <?php endif; ?>

        <?php if ($cards) : ?>
            <div class="secao-acesso-rapido__grid">
                <?php foreach ($cards as $card) :
                    $card_titulo   = $card['titulo']      ?? '';
                    $card_descricao = $card['descricao']  ?? '';
                    $card_imagem   = $card['imagem']      ?? '';
                    $card_btn_texto = $card['texto_botao'] ?? '';
                    $card_link     = $card['link_botao']  ?? '';

                    $img_url = is_array($card_imagem) ? ($card_imagem['url'] ?? '') : $card_imagem;
                    $img_alt = is_array($card_imagem) ? ($card_imagem['alt'] ?? '') : '';
                ?>
                    <article class="acesso-card">
                        <div class="acesso-card__content">
                            <?php if ($card_titulo) : ?>
                                <h3 class="acesso-card__titulo">
                                    <?php echo wp_kses_post($card_titulo); ?>
                                </h3>
                            <?php endif; ?>

                            <?php if ($card_descricao) : ?>
                                <p class="acesso-card__descricao">
                                    <?php echo wp_kses_post($card_descricao); ?>
                                </p>
                            <?php endif; ?>

                            <?php if ($card_link) :
                                $link_url    = is_array($card_link) ? ($card_link['url']    ?? '#') : $card_link;
                                $link_target = is_array($card_link) ? ($card_link['target'] ?? '')  : '';
                            ?>
                                <a href="<?php echo esc_url($link_url); ?>"
                                   class="btn btn--outline-dark acesso-card__btn"
                                   <?php echo $link_target ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                                    <?php echo esc_html($card_link['title'] ?? ''); ?>
                                </a>
                            <?php endif; ?>
                        </div>

                        <?php if ($img_url) : ?>
                            <div class="acesso-card__imagem" aria-hidden="true">
                                <img src="<?php echo esc_url($img_url); ?>"
                                     alt="<?php echo esc_attr($img_alt); ?>"
                                     class="acesso-card__img"
                                     loading="lazy">
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>
