<?php
/**
 * Template Part: Seção Formulário de Contato
 * Contexto: Flexible blocks runner
 */

// 1. Configurações Gerais (caso tenha no seu tema, como foi visto antes)

include 'conf_gerais.php';


// 2. Campos Específicos do Bloco
$titulo    = get_sub_field('titulo');
$descricao = get_sub_field('descricao');
$shortcode = get_sub_field('shortcode');

// 3. Campos Globais de Contato (Seguindo o SKILL.md: opt_contato_*)
$lista_contatos = get_field('lista_contatos', 'option');
$telefone_texto = $lista_contatos[0]['titulo'];
$telefone_link = $lista_contatos[0]['link'];

$endereco = get_field('enderecos', 'option');
$link_mapa = get_field('link_endereco', 'option');
$classe = get_sub_field('classe');

$adc_imagem = get_sub_field('adc_imagem');
$imagem_formulario = get_sub_field('imagem_formulario');
$add_form_full = get_sub_field('add_form_full');

$subtitulo = get_sub_field('subtitulo');

if (empty($titulo) && empty($shortcode)) {
    return;
}
?>

<section class="secao-formulario-contato <?php echo $classe; ?>" style="<?php echo $geraisCSS; ?>">
    <div class="container">
        <div class="row align-items-center">
            
            <?php if (!$add_form_full) : ?>
            <!-- Coluna Esquerda: Textos e Infos -->
            <div class="col-lg-5 mb-5 mb-lg-0">

                <?php if ($adc_imagem) : ?>
                    <div class="secao-formulario-contato__imagem">
                        <img src="<?php echo esc_url($imagem_formulario['url']); ?>" alt="<?php echo esc_attr($imagem_formulario['alt']); ?>">
                    </div>
                <?php else: ?>
                    <div class="secao-formulario-contato__conteudo">
                        <?php if($subtitulo): ?>
                            <span class="secao-formulario-contato__subtitulo">
                                <?php echo wp_kses_post($subtitulo); ?>
                            </span>
                        <?php endif; ?>

                        <?php if ($titulo) : ?>
                            <h2 class="secao-formulario-contato__titulo">
                                <?php echo wp_kses_post($titulo); ?>
                            </h2>
                        <?php endif; ?>

                        <?php if ($descricao) : ?>
                            <div class="secao-formulario-contato__descricao">
                                <?php echo wp_kses_post($descricao); ?>
                            </div>
                        <?php endif; ?>

                        <div class="secao-formulario-contato__infos">
                            
                            <?php if ($telefone_texto) : 
                                // Usa o link limpo do ACF caso exista, se não, faz fallback extraindo digitos do título
                                $tel_href = $telefone_link ? $telefone_link : 'tel:' . preg_replace('/[^0-9]/', '', $telefone_texto);
                            ?>
                                
                                <a href="<?php echo esc_url($tel_href); ?>" class="btn" aria-label="Ligar para <?php echo esc_attr($telefone_texto); ?>">
                                    <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M21.3568 3.63756C20.205 2.47997 18.8331 1.56215 17.3212 0.937635C15.8092 0.313116 14.1873 -0.00560013 12.5502 7.44618e-05C5.69095 7.44618e-05 0.100503 5.56256 0.100503 12.3875C0.100503 14.575 0.678392 16.7 1.75879 18.575L0 25L6.59548 23.275C8.41708 24.2625 10.4648 24.7875 12.5502 24.7875C19.4095 24.7875 25 19.225 25 12.4C25 9.08755 23.706 5.97506 21.3568 3.63756ZM12.5502 22.6875C10.691 22.6875 8.86935 22.1875 7.27387 21.25L6.89698 21.025L2.97739 22.05L4.0201 18.25L3.76884 17.8625C2.73586 16.2212 2.18736 14.3241 2.18593 12.3875C2.18593 6.71255 6.83417 2.08757 12.5377 2.08757C15.3015 2.08757 17.902 3.16257 19.8492 5.11256C20.8134 6.06751 21.5775 7.20338 22.0972 8.45433C22.6169 9.70528 22.8819 11.0464 22.8769 12.4C22.902 18.075 18.2538 22.6875 12.5502 22.6875ZM18.2286 14.9875C17.9146 14.8375 16.3819 14.0875 16.1055 13.975C15.8166 13.875 15.6156 13.825 15.402 14.125C15.1884 14.4375 14.598 15.1375 14.4221 15.3375C14.2462 15.55 14.0578 15.575 13.7437 15.4125C13.4296 15.2625 12.4246 14.925 11.2437 13.875C10.3141 13.05 9.69849 12.0375 9.51005 11.725C9.33417 11.4125 9.48492 11.25 9.64824 11.0875C9.78643 10.95 9.96231 10.725 10.1131 10.55C10.2638 10.375 10.3266 10.2375 10.4271 10.0375C10.5276 9.82504 10.4774 9.65005 10.402 9.50005C10.3266 9.35005 9.69849 7.82505 9.44723 7.20005C9.19598 6.60006 8.93216 6.67505 8.74372 6.66255H8.1407C7.92713 6.66255 7.6005 6.73755 7.31156 7.05005C7.03517 7.36255 6.23115 8.11255 6.23115 9.63755C6.23115 11.1625 7.34925 12.6375 7.5 12.8375C7.65075 13.05 9.69849 16.175 12.8141 17.5125C13.5553 17.8375 14.1332 18.025 14.5854 18.1625C15.3266 18.4 16.005 18.3625 16.5452 18.2875C17.1482 18.2 18.392 17.5375 18.6432 16.8125C18.907 16.0875 18.907 15.475 18.8191 15.3375C18.7312 15.2 18.5427 15.1375 18.2286 14.9875Z" fill="#00512A"/>
                                    </svg>
                                    <?php echo wp_kses_post($telefone_texto); ?>
                                </a>
                                
                            <?php endif; ?>

                            <?php if ($endereco) : ?>
                                <div class="info-item">
                                    <div class="info-item__icone" aria-hidden="true">
                                        <svg width="23" height="29" viewBox="0 0 23 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M21.9166 11.4583C21.9166 19.302 11.4583 27.1457 11.4583 27.1457C11.4583 27.1457 1 19.302 1 11.4583C1 8.68459 2.10185 6.02448 4.06316 4.06316C6.02448 2.10185 8.68459 1 11.4583 1C14.232 1 16.8921 2.10185 18.8534 4.06316C20.8147 6.02448 21.9166 8.68459 21.9166 11.4583Z" stroke="#42CE02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M11.457 15.3802C13.623 15.3802 15.3789 13.6243 15.3789 11.4583C15.3789 9.29232 13.623 7.53644 11.457 7.53644C9.29103 7.53644 7.53516 9.29232 7.53516 11.4583C7.53516 13.6243 9.29103 15.3802 11.457 15.3802Z" stroke="#42CE02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                    <span class="info-item__texto">
                                        <?php echo wp_kses_post($endereco); ?>
                                        <a href="<?php echo esc_url($link_mapa); ?>" target="_blank" class="info-item__link-mapa">[ver no mapa]</a>
                                    </span>
                                </div>
                            <?php endif; ?>

                        </div>

                    </div>
                <?php endif; ?>

            </div>
            <?php endif; ?>

            <!-- Coluna Direita: Formulário -->
            <div class="<?php echo $add_form_full ? 'col-12' : 'col-lg-7'; ?>">
                <div class="secao-formulario-contato__form-wrapper">
                    <?php 
                    if ($shortcode) {
                        echo do_shortcode($shortcode);
                    }
                    ?>
                </div>
            </div>

        </div>
    </div>
</section>
