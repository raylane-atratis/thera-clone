<?php // Chamadas dos blocos 
?>

<?php
if (is_front_page()): // Se for chamado pela HOME ou INTERNA 
    $lugar = "option";
else:
    $lugar = "";
endif;
?>

<?php if (have_rows('campos_flexiveis', $lugar)): ?>
    <?php while (have_rows('campos_flexiveis', $lugar)):
        the_row(); ?>
        <?php

        if (get_row_layout() == 'secao_texto_imagem' && get_sub_field('exibir')):
            get_template_part('template-parts-blocos/secao_texto_imagem');

        elseif (get_row_layout() == 'secao_texto' && get_sub_field('exibir')):
            get_template_part('template-parts-blocos/secao_texto');

        elseif (get_row_layout() == 'secao_fale_conosco' && get_sub_field('exibir')):
            get_template_part('template-parts-blocos/secao_fale_conosco');

        elseif (get_row_layout() == 'secao_formulario_contato' && get_sub_field('exibir')):
            get_template_part('template-parts-blocos/secao_formulario_contato');

        elseif (get_row_layout() == 'secao_depoimento' && get_sub_field('exibir')):
            get_template_part('template-parts-blocos/secao_depoimento');

        elseif (get_row_layout() == 'secao_blog' && get_sub_field('exibir')):
            get_template_part('template-parts-blocos/secao_blog');

        elseif (get_row_layout() == 'secao_empreendimentos' && get_sub_field('exibir')):
            get_template_part('template-parts-blocos/secao_empreendimentos');

        elseif (get_row_layout() == 'secao_servicos' && get_sub_field('exibir')):
            get_template_part('template-parts-blocos/secao_servicos');

        elseif (get_row_layout() == 'secao_area_acesso_rapido' && get_sub_field('exibir')):
            get_template_part('template-parts-blocos/secao_area_acesso_rapido');

        endif;

    ?>
    <?php
    endwhile; ?>
<?php
endif; // Fim Blocos de Layout 
?>