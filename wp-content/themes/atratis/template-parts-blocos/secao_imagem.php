<?php
/**
 * Bloco: Banner Principal LP
 */

include 'conf_gerais.php';

// Campos ACF
$imagem = get_sub_field('imagem');

$classe_extra = get_sub_field('classe');

?>

<section class="secao-imagem <?php echo $classe_extra; ?>" style="<?php echo $geraisCSS; ?>">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <img src="<?php echo $imagem['url']; ?>" alt="<?php echo $imagem['alt']; ?>" class="img-fluid">
            </div>
        </div>
    </div>
</section>