<?php

/**
 * Block: Seção Perguntas Frequentes
 */

// 1. Configurações Gerais
include 'conf_gerais.php';

$titulo = get_sub_field('titulo');
$perguntas_selecionadas = get_sub_field('lista_de_perguntas_e_respostas');
$texto_fim = get_sub_field('texto-fim') ? get_sub_field('texto-fim') : "Dúvidas? Fale conosco";
$link_fale_conosco = get_sub_field('link-fale-conosco');

?>

<section class="secao-faq <?php echo esc_attr($classe); ?>" style="<?php echo esc_attr($geraisCSS); ?>">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12">

                <?php if ($titulo) : ?>
                    <div class="faq__header">
                        <h2><?php echo esc_html($titulo); ?></h2>
                    </div>
                <?php endif; ?>

                <?php if ($perguntas_selecionadas) : ?>
                    <div class="faq__wrapper">
                        <?php foreach ($perguntas_selecionadas as $item) :
                            $pergunta = $item['pergunta'];
                            $resposta = $item['resposta'];
                        ?>
                            <div class="faq__item">
                                <button class="faq__question" type="button" aria-expanded="false">
                                    <span class="faq__question-text"><?php echo esc_html($pergunta); ?></span>
                                    <div class="faq__question-action">
                                        <span class="faq__question-icon faq__question-icon--plus" aria-hidden="true">
                                            <svg width="31" height="31" viewBox="0 0 31 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M29.0625 17H1.9375C0.865417 17 0 16.33 0 15.5C0 14.67 0.865417 14 1.9375 14H29.0625C30.1346 14 31 14.67 31 15.5C31 16.33 30.1346 17 29.0625 17Z" fill="#42CE02" />
                                                <path d="M17 1.9375V29.0625C17 30.1346 16.33 31 15.5 31C14.67 31 14 30.1346 14 29.0625L14 1.9375C14 0.865417 14.67 0 15.5 0C16.33 0 17 0.865417 17 1.9375Z" fill="#42CE02" />
                                            </svg>
                                        </span>
                                        <span class="faq__question-icon faq__question-icon--minus" aria-hidden="true">
                                            <svg width="31" height="3" viewBox="0 0 31 3" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M29.0625 3H1.9375C0.865417 3 0 2.33 0 1.5C0 0.67 0.865417 0 1.9375 0H29.0625C30.1346 0 31 0.67 31 1.5C31 2.33 30.1346 3 29.0625 3Z" fill="#42CE02" />
                                            </svg>
                                        </span>
                                    </div>
                                </button>
                                <div class="resposta" aria-hidden="true">
                                    <div class="resposta__inner">
                                        <?php echo wp_kses_post($resposta); ?>

                                        <a href="https://api.whatsapp.com/send?text=<?php echo urlencode('Tenho uma dúvida sobre: ' . $pergunta . ' - ' . get_permalink()); ?>" target="_blank" class="faq__btn-whats">
                                            <p>
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M20.52 3.44C18.24 1.15 15.2 0 11.95 0C5.35 0 0 5.4 0 12C0 14.12 0.55 16.18 1.6 18L0 24L6.14 22.38C7.9 23.36 9.88 23.9 11.94 23.9h0.01C18.55 23.9 23.9 18.5 23.9 11.9C23.9 8.7 22.65 5.65 20.52 3.44ZM11.95 21.9C10.13 21.9 8.35 21.41 6.8 20.5L6.44 20.28L2.83 21.23L3.79 17.72L3.57 17.36C2.55 15.75 2 13.92 2 12C2 6.5 6.47 2 11.95 2C14.62 2 17.15 3.03 19.03 4.93C20.9 6.8 21.9 9.3 21.9 11.95C21.9 17.43 17.45 21.9 11.95 21.9ZM17.43 14.33C17.12 14.18 15.65 13.45 15.38 13.35C15.1 13.25 14.9 13.2 14.7 13.5C14.5 13.8 13.95 14.47 13.75 14.68C13.55 14.88 13.35 14.9 13.05 14.75C12.75 14.6 11.75 14.28 10.55 13.2C9.6 12.25 8.95 11.23 8.75 10.93C8.55 10.63 8.7 10.45 8.85 10.3C9 10.15 9.15 9.95 9.3 9.77C9.45 9.6 9.5 9.5 9.6 9.3C9.7 9.1 9.65 8.9 9.55 8.75C9.45 8.6 8.85 7.15 8.6 6.53C8.35 5.92 8.1 6.01 7.9 6.01C7.7 6.01 7.5 6.01 7.3 6.01C7.1 6.01 6.75 6.09 6.45 6.4C6.15 6.7 5.35 7.45 5.35 8.95C5.35 10.45 6.55 11.88 6.7 12.08C6.9 12.33 8.85 15.33 11.85 16.63C12.55 16.93 13.15 17.11 13.6 17.26C14.35 17.5 15.05 17.45 15.6 17.37C16.2 17.27 17.45 16.6 17.7 15.85C17.95 15.1 17.95 14.48 17.85 14.33C17.75 14.18 17.55 14.1 17.25 13.95" fill="#42CE02" />
                                                </svg>
                                                Compartilhe por <strong>Whatsapp</strong>
                                            </p>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="faq__divider-container">
                    <div class="faq__divider-line"></div>
                    <a href="<?php echo $link_fale_conosco; ?>" class="faq__btn-fale-conosco">
                        <svg width="27" height="32" viewBox="0 0 27 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M25.9995 0.503418C24.8915 3.09123 23.787 5.67903 22.6789 8.27038C22.3674 9.00318 22.0559 9.73952 21.7443 10.4723C21.6346 10.7414 21.4753 11.1343 21.2771 11.6052C21.0292 12.1999 20.9797 12.3061 20.9124 12.43C20.9124 12.43 20.5974 13.0849 19.8964 13.5734C18.8344 14.3098 17.5847 14.2921 16.1758 14.3027C16.5156 13.4672 21.5709 0.95655 21.7585 0.503418H25.996H25.9995Z" stroke="#42CE02" stroke-miterlimit="10" />
                            <path d="M16.5316 8.95728H13.1331L9.16824 1.15846C9.01248 0.857549 9.23196 0.5 9.57181 0.5H12.2127C12.7367 0.5 13.2146 0.797368 13.4518 1.26466L16.9352 8.30237C17.0874 8.60327 16.8679 8.95728 16.5316 8.95728Z" stroke="#42CE02" stroke-miterlimit="10" />
                            <path d="M9.12109 30.789C10.2291 28.2012 11.3337 25.6134 12.4417 23.0221C12.7532 22.2893 13.0648 21.5529 13.3763 20.8201C13.486 20.5511 13.6453 20.1581 13.8436 19.6873C14.0914 19.0926 14.1409 18.9828 14.2082 18.8625C14.2082 18.8625 14.5233 18.2075 15.2242 17.719C16.2862 16.9827 17.5359 17.0004 18.9449 16.9897C18.605 17.8252 13.5498 30.3359 13.3621 30.789H9.12463H9.12109Z" stroke="#42CE02" stroke-miterlimit="10" />
                            <path d="M18.5856 22.3352H21.984L25.949 30.134C26.1047 30.4349 25.8852 30.7925 25.5454 30.7925H22.9045C22.3805 30.7925 21.9026 30.4951 21.6654 30.0278L18.182 22.9901C18.0298 22.6892 18.2492 22.3352 18.5891 22.3352H18.5856Z" stroke="#42CE02" stroke-miterlimit="10" />
                            <path d="M0.0078125 6.5321C2.59562 7.64015 5.18343 8.74466 7.77478 9.85271C8.50758 10.1642 9.24392 10.4758 9.97672 10.7873C10.2458 10.897 10.6387 11.0563 11.1095 11.2546C11.7043 11.5024 11.8105 11.552 11.9344 11.6192C11.9344 11.6192 12.5893 11.9343 13.0778 12.6352C13.8142 13.6973 13.7965 14.9469 13.8071 16.3559C12.9681 16.016 0.457404 10.9608 0.0078125 10.7696V6.5321Z" fill="#42CE02" />
                            <path d="M8.45728 16.002V19.4005L0.658457 23.3654C0.357549 23.5211 0 23.3016 0 22.9618V20.3209C0 19.797 0.297368 19.319 0.76466 19.0819L7.80237 15.5984C8.10327 15.4462 8.45728 15.6657 8.45728 16.002Z" fill="#42CE02" />
                        </svg>
                        <span class="faq__fale-conosco-text"><?php echo esc_html($texto_fim); ?></span>
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>