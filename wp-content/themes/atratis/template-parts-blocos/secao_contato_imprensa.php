<?php
/**
 * Bloco: Seção Contato Imprensa
 * Descrição: Seção de contato para assessoria de imprensa.
 */

// Configurações Gerais
include 'conf_gerais.php';

// Campos Específicos
$titulo = get_sub_field('titulo') ?: 'Fale com nossa assessoria de imprensa';
$subtitulo = get_sub_field('subtitulo') ?: 'IMPRENSA';
$texto = get_sub_field('texto');
$imagem = get_sub_field('imagem_secao');
$posicaoImagem = get_sub_field('posicao_imagem');
$tamanhoColunas = get_sub_field('tamanho_colunas');
$classe = get_sub_field('classe');
$imagem_conteudo = get_sub_field('imagem_conteudo');
$telefone = get_sub_field('telefone');

// Lógica de Classes (Mesma da seção texto e imagem)
$rowClass = 'align-items-center';

// Definir colunas com base na escolha (Imagem _ Texto)
switch ($tamanhoColunas) {
    case '4_8':
        $colImgClass = 'col-lg-4';
        $colTextClass = 'col-lg-8';
        break;
    case '5_7':
        $colImgClass = 'col-lg-5';
        $colTextClass = 'col-lg-7';
        break;
    case '7_5':
        $colImgClass = 'col-lg-7';
        $colTextClass = 'col-lg-5';
        break;
    case '8_4':
        $colImgClass = 'col-lg-8';
        $colTextClass = 'col-lg-4';
        break;
    default:
        $colImgClass = 'col-lg-6';
        $colTextClass = 'col-lg-6';
}

$posicao = strtolower((string) $posicaoImagem);
$sectionClasses = 'secao-contato-imprensa';

if ($posicao == 'direita') {
    $sectionClasses .= ' imagem-direita';
}

?>

<section class="<?php echo esc_attr($sectionClasses); ?> <?php echo esc_attr($classe); ?>"
    style="<?php echo esc_attr($geraisCSS); ?>">
    <div class="container">
        <div class="row <?php echo esc_attr($rowClass); ?>">

            <!-- Coluna Imagem -->
            <div class="<?php echo esc_attr($colImgClass); ?> mb-4 mb-lg-0 col-imagem">
                <?php if ($imagem): ?>
                    <div class="wrapper-imagem" data-aos="fade-up">
                        <img src="<?php echo esc_url($imagem['url']); ?>" alt="<?php echo esc_attr($imagem['alt']); ?>"
                            class="img-fluid" loading="lazy">
                    </div>
                <?php endif; ?>
            </div>

            <!-- Coluna Conteúdo -->
            <div class="<?php echo esc_attr($colTextClass); ?> col-conteudo" data-aos="fade-up" data-aos-delay="200">
                <div class="wrapper-conteudo">

                    <?php if ($subtitulo): ?>
                        <span class="subtitulo-tag"><?php echo esc_html($subtitulo); ?></span>
                    <?php endif; ?>

                    <?php if ($titulo): ?>
                        <h2 class="titulo-bloco"><?php echo wp_kses_post($titulo); ?></h2>
                    <?php endif; ?>

                    <?php if ($texto): ?>
                        <div class="texto-editor mb-4">
                            <?php echo wp_kses_post($texto); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($imagem_conteudo): ?>
                        <div class="wrapper-logo mb-4">
                            <img src="<?php echo esc_url($imagem_conteudo['url']); ?>"
                                alt="<?php echo esc_attr($imagem_conteudo['alt']); ?>" class="img-fluid" loading="lazy">
                        </div>
                    <?php endif; ?>

                    <?php if ($telefone): ?>
                        <div class="wrapper-telefone">
                            <a href="https://wa.me/<?php echo esc_attr(preg_replace('/\D/', '', $telefone)); ?>"
                                target="_blank" rel="noopener noreferrer"
                                class="link-whatsapp d-inline-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewBox="0 0 24 24">
                                    <path fill="#42CE02"
                                        d="M19.95 21q-3.125 0-6.175-1.362t-5.55-3.863t-3.862-5.55T3 4.05q0-.45.3-.75t.75-.3H8.1q.35 0 .625.238t.325.562l.65 3.5q.05.4-.025.675T9.4 8.45L6.975 10.9q.5.925 1.187 1.787t1.513 1.663q.775.775 1.625 1.438T13.1 17l2.35-2.35q.225-.225.588-.337t.712-.063l3.45.7q.35.1.575.363T21 15.9v4.05q0 .45-.3.75t-.75.3M6.025 9l1.65-1.65L7.25 5H5.025q.125 1.025.35 2.025T6.025 9m8.95 8.95q.975.425 1.988.675T19 18.95v-2.2l-2.35-.475zm0 0" />
                                </svg>
                                <?php echo esc_html($telefone); ?>
                            </a>
                        </div>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
</section>