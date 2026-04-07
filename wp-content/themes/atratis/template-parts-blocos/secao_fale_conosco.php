<?php
/**
 * Template Part: Seção Fale Conosco
 * Contexto: Flexible blocks runner
 */

// 1. Configurações Gerais
include 'conf_gerais.php';

// 2. Campos Específicos
$titulo = get_sub_field('titulo');
$descricao = get_sub_field('descricao');
$link_btn = get_sub_field('link_btn');
$texto_btn = get_sub_field('texto_btn');

// Ajustes estéticos opcionais caso existam ACF pra eles no flexível
$classe = get_sub_field('classe');

?>

<section class="secao-fale-conosco <?php echo $classe; ?>" style="<?php echo esc_attr($geraisCSS); ?>">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Share Template -->
                <?php get_template_part('template-parts/share'); ?>
            </div>
        </div>
    </div>
</section>
