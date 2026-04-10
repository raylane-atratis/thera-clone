<?php
/**
 * Block: Evolução da Obra
 * Descrição: Mostra a porcentagem geral da obra e de cada etapa.
 */

// 1. Configurações Gerais (espaçamentos e backgrounds do ACF)

include 'conf_gerais.php';


// 2. Campos Específicos do Bloco
$subtitulo = get_sub_field('subtitulo');
$titulo = get_sub_field('titulo');
$porcentagem_total = get_sub_field('porcentagem_concluida') ?: '32';
$texto_entrega = get_sub_field('texto_entrega');
$previsao = get_sub_field('previsao_de_entrega');

$classe_extra = get_sub_field('classe');

// Textos fallback se vazio
if(!$subtitulo) $subtitulo = "ETAPAS DA OBRA";
if(!$titulo) $titulo = "Evolução da construção";
if(!$texto_entrega) $texto_entrega = "Entrega total";
if(!$previsao) $previsao = "Previsão de entrega: 2027";
?>

<section class="secao-evolucao-obra <?php echo esc_attr(trim($classe_extra)); ?>" style="<?php echo esc_attr($geraisCSS); ?>">
    <div class="container">
        
        <div class="secao-evolucao-obra__header text-center">
            <?php if ($subtitulo) : ?>
                <span class="secao-evolucao-obra__subtitulo"><?php echo esc_html($subtitulo); ?></span>
            <?php endif; ?>
            <?php if ($titulo) : ?>
                <h2 class="secao-evolucao-obra__titulo"><?php echo esc_html($titulo); ?></h2>
            <?php endif; ?>
        </div>

        <div class="row align-items-center">
            
            <!-- Coluna Esquerda: Entrega Total -->
            <div class="col-lg-4 col-12 mb-4 mb-lg-0">
                <div class="secao-evolucao-obra__total-card">
                    <div class="secao-evolucao-obra__circle-container">
                        <svg viewBox="0 0 36 36" class="secao-evolucao-obra__circular-chart">
                            <path class="circle-bg"
                                d="M18 2.0845
                                a 15.9155 15.9155 0 0 1 0 31.831
                                a 15.9155 15.9155 0 0 1 0 -31.831"
                            />
                            <path class="circle"
                                stroke-dasharray="<?php echo esc_attr($porcentagem_total); ?>, 100"
                                d="M18 2.0845
                                a 15.9155 15.9155 0 0 1 0 31.831
                                a 15.9155 15.9155 0 0 1 0 -31.831"
                            />
                        </svg>
                        <div class="secao-evolucao-obra__circle-inner">
                            <span class="secao-evolucao-obra__circle-value"><?php echo esc_html($porcentagem_total); ?>%</span>
                        </div>
                    </div>
                    <?php if ($texto_entrega) : ?>
                        <h3 class="secao-evolucao-obra__total-title"><?php echo esc_html($texto_entrega); ?></h3>
                    <?php endif; ?>
                    <?php if ($previsao) : ?>
                        <p class="secao-evolucao-obra__total-date"><?php echo esc_html($previsao); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Coluna Direita: Etapas -->
            <div class="col-lg-8 col-12">
                <div class="row" style="row-gap: 25px;">
                    <?php 
                    if (have_rows('etapas')) :
                        $index = 0;
                        while (have_rows('etapas')) : the_row();
                            $index++;
                            $nome_etapa = get_sub_field('nome');
                            $porcentagem_etapa = get_sub_field('porcentagem') ?: '0';
                            
                            // Pode ser um único link ou uma galeria (repeater/gallery)
                            $galeria_videos = get_sub_field('galeria_videos'); 
                            $link_video = get_sub_field('link_video');
                            
                            $galeria_imagens = get_sub_field('galeria_imagens');
                            $link_galeria = get_sub_field('link_galeria');
                            
                            // Normalização
                            $videos = [];
                            if ($galeria_videos && is_array($galeria_videos)) {
                                foreach ($galeria_videos as $item) {
                                    if (!empty($item['url'])) $videos[] = $item['url'];
                                }
                            } elseif ($link_video) {
                                $videos[] = $link_video;
                            }
                            
                            $imagens = [];
                            if ($galeria_imagens && is_array($galeria_imagens)) {
                                foreach ($galeria_imagens as $img) {
                                    $imagens[] = is_array($img) ? $img['url'] : $img;
                                }
                            } elseif ($link_galeria) {
                                $imagens[] = $link_galeria;
                            }

                            $has_videos = count($videos) > 0;
                            $has_imagens = count($imagens) > 0;
                    ?>
                        <div class="col-md-6 col-12" >
                            <div class="secao-evolucao-obra__etapa-card">
                                <div class="secao-evolucao-obra__etapa-header">
                                    <h4 class="secao-evolucao-obra__etapa-nome"><?php echo esc_html($nome_etapa); ?></h4>
                                    <div class="secao-evolucao-obra__etapa-actions">
                                        <?php if ($has_videos) : ?>
                                            <?php foreach ($videos as $i => $url_v) : ?>
                                                <a href="<?php echo esc_url($url_v); ?>" 
                                                   data-fancybox="video-<?php echo $index; ?>" 
                                                   class="secao-evolucao-obra__icon-link" 
                                                   aria-label="Vídeo da etapa"
                                                   <?php if ($i > 0) echo 'style="display:none;"'; ?>>
                                                    <?php if ($i === 0) : ?>
                                                        <svg width="27" height="18" viewBox="0 0 27 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.625 18H14.625C17.7266 18 20.25 15.4766 20.25 12.375V5.625C20.25 2.52338 17.7266 0 14.625 0H5.625C2.52338 0 0 2.52338 0 5.625V12.375C0 15.4766 2.52338 18 5.625 18ZM27 4.85212V13.086C27 13.9376 26.5275 14.7026 25.7659 15.0829C25.4475 15.2415 25.1055 15.3202 24.7658 15.3202C24.2921 15.3202 23.8241 15.1684 23.4281 14.8714C23.3865 14.8399 22.5 13.9601 22.5 13.9601V3.987C22.5 3.987 23.3843 3.09937 23.4281 3.06675C24.1076 2.556 25.002 2.47388 25.7659 2.85525C26.5298 3.23663 27 4.0005 27 4.85212Z" fill="#0B7C35"/></svg>
                                                    <?php endif; ?>
                                                </a>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                        
                                        <?php if ($has_videos && $has_imagens) : ?>
                                            <span class="secao-evolucao-obra__etapa-separator">|</span>
                                        <?php endif; ?>
                                        
                                        <?php if ($has_imagens) : ?>
                                            <?php foreach ($imagens as $i => $url_i) : ?>
                                                <a href="<?php echo esc_url($url_i); ?>" 
                                                   data-fancybox="imagem-<?php echo $index; ?>" 
                                                   class="secao-evolucao-obra__icon-link" 
                                                   aria-label="Galeria da etapa"
                                                   <?php if ($i > 0) echo 'style="display:none;"'; ?>>
                                                    <?php if ($i === 0) : ?>
                                                        <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.5105 6.79481C11.3941 5.91158 12.8376 5.90283 13.7299 6.79481L14.6398 7.70429C14.841 7.90542 15.1822 7.90542 15.3834 7.70429L20.5888 2.50105C19.8889 1.02316 18.3754 0 16.6345 0H8.75199C6.33739 0 4.3777 1.95887 4.3777 4.37247V9.61943C4.3777 10.5551 4.67516 11.4209 5.17382 12.1292L10.5105 6.79481ZM8.31456 2.62348C9.0407 2.62348 9.62685 3.20939 9.62685 3.93522C9.62685 4.66105 9.0407 5.24696 8.31456 5.24696C7.58843 5.24696 7.00228 4.66105 7.00228 3.93522C7.00228 3.20939 7.58843 2.62348 8.31456 2.62348ZM10.7904 20.8304L3.2054 18.7229C0.878274 18.0758 -0.486504 15.6622 0.16089 13.336L1.56941 8.28145C1.77063 7.56437 2.13807 6.93473 2.62799 6.42753V9.62817C2.62799 13.0125 5.36629 15.7496 8.75199 15.7496H16.7482L16.1795 17.7959C15.5321 20.1221 13.1175 21.4863 10.7904 20.8392V20.8304ZM21 4.55611V9.61943C21 12.033 19.0403 13.9919 16.6257 13.9919H8.75199C7.90338 13.9919 7.11601 13.747 6.44237 13.336L11.744 8.03659C11.9452 7.83546 12.2864 7.83546 12.4876 8.03659L13.3975 8.94607C14.2548 9.80307 15.7509 9.80307 16.6082 8.94607L21 4.55611Z" fill="#0B7C35"/></svg>
                                                    <?php endif; ?>
                                                </a>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                        
                                        <span class="secao-evolucao-obra__etapa-separator">|</span>
                                        <span class="secao-evolucao-obra__etapa-percentual"><?php echo esc_html($porcentagem_etapa); ?>%</span>
                                    </div>
                                </div>
                                <div class="secao-evolucao-obra__progress-bar">
                                    <div class="secao-evolucao-obra__progress-fill" style="width: <?php echo esc_attr($porcentagem_etapa); ?>%;"></div>
                                </div>
                            </div>
                        </div>
                    <?php 
                        endwhile; 
                    else: 
                        // Mock fallback data para preview
                        $mock_etapas = [
                            ['nome' => 'Serviços Iniciais', 'por' => '12', 'video' => '#', 'galeria' => '#'],
                            ['nome' => 'Estrutura/Alvenaria', 'por' => '50', 'video' => '#', 'galeria' => '#'],
                            ['nome' => 'Instações', 'por' => '12', 'video' => false, 'galeria' => false],
                            ['nome' => 'Revestimento e pintura', 'por' => '12', 'video' => false, 'galeria' => false],
                            ['nome' => 'Acabamento', 'por' => '40', 'video' => '#', 'galeria' => '#'],
                            ['nome' => 'Área comum', 'por' => '13', 'video' => false, 'galeria' => false]
                        ];
                        foreach($mock_etapas as $j => $etapa) :
                    ?>
                        <div class="col-md-6 col-12 mb-3" >
                            <div class="secao-evolucao-obra__etapa-card">
                                <div class="secao-evolucao-obra__etapa-header">
                                    <h4 class="secao-evolucao-obra__etapa-nome"><?php echo esc_html($etapa['nome']); ?></h4>
                                    <div class="secao-evolucao-obra__etapa-actions">
                                        <?php if ($etapa['video']) : ?>
                                            <a href="<?php echo esc_url($etapa['video']); ?>" data-fancybox="video-mock-<?php echo $j; ?>" class="secao-evolucao-obra__icon-link" aria-label="Vídeo da etapa">
                                                <svg width="27" height="18" viewBox="0 0 27 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.625 18H14.625C17.7266 18 20.25 15.4766 20.25 12.375V5.625C20.25 2.52338 17.7266 0 14.625 0H5.625C2.52338 0 0 2.52338 0 5.625V12.375C0 15.4766 2.52338 18 5.625 18ZM27 4.85212V13.086C27 13.9376 26.5275 14.7026 25.7659 15.0829C25.4475 15.2415 25.1055 15.3202 24.7658 15.3202C24.2921 15.3202 23.8241 15.1684 23.4281 14.8714C23.3865 14.8399 22.5 13.9601 22.5 13.9601V3.987C22.5 3.987 23.3843 3.09937 23.4281 3.06675C24.1076 2.556 25.002 2.47388 25.7659 2.85525C26.5298 3.23663 27 4.0005 27 4.85212Z" fill="#0B7C35"/></svg>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($etapa['video'] && $etapa['galeria']) : ?>
                                            <span class="secao-evolucao-obra__etapa-separator">|</span>
                                        <?php endif; ?>
                                        <?php if ($etapa['galeria']) : ?>
                                            <a href="<?php echo esc_url($etapa['galeria']); ?>" data-fancybox="imagem-mock-<?php echo $j; ?>" class="secao-evolucao-obra__icon-link" aria-label="Galeria da etapa">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.5105 6.79481C11.3941 5.91158 12.8376 5.90283 13.7299 6.79481L14.6398 7.70429C14.841 7.90542 15.1822 7.90542 15.3834 7.70429L20.5888 2.50105C19.8889 1.02316 18.3754 0 16.6345 0H8.75199C6.33739 0 4.3777 1.95887 4.3777 4.37247V9.61943C4.3777 10.5551 4.67516 11.4209 5.17382 12.1292L10.5105 6.79481ZM8.31456 2.62348C9.0407 2.62348 9.62685 3.20939 9.62685 3.93522C9.62685 4.66105 9.0407 5.24696 8.31456 5.24696C7.58843 5.24696 7.00228 4.66105 7.00228 3.93522C7.00228 3.20939 7.58843 2.62348 8.31456 2.62348ZM10.7904 20.8304L3.2054 18.7229C0.878274 18.0758 -0.486504 15.6622 0.16089 13.336L1.56941 8.28145C1.77063 7.56437 2.13807 6.93473 2.62799 6.42753V9.62817C2.62799 13.0125 5.36629 15.7496 8.75199 15.7496H16.7482L16.1795 17.7959C15.5321 20.1221 13.1175 21.4863 10.7904 20.8392V20.8304ZM21 4.55611V9.61943C21 12.033 19.0403 13.9919 16.6257 13.9919H8.75199C7.90338 13.9919 7.11601 13.747 6.44237 13.336L11.744 8.03659C11.9452 7.83546 12.2864 7.83546 12.4876 8.03659L13.3975 8.94607C14.2548 9.80307 15.7509 9.80307 16.6082 8.94607L21 4.55611Z" fill="#0B7C35"/></svg>
                                            </a>
                                        <?php endif; ?>
                                        <span class="secao-evolucao-obra__etapa-separator">|</span>
                                        <span class="secao-evolucao-obra__etapa-percentual"><?php echo esc_html($etapa['por']); ?>%</span>
                                    </div>
                                </div>
                                <div class="secao-evolucao-obra__progress-bar">
                                    <div class="secao-evolucao-obra__progress-fill" style="width: <?php echo esc_attr($etapa['por']); ?>%;"></div>
                                </div>
                            </div>
                        </div>
                    <?php 
                        endforeach;
                    endif; 
                    ?>
                </div>
            </div>

        </div>
    </div>
</section>
