<?php

//Removendo barra administrativa quando logado, no front-end
function my_function_admin_bar()
{
	return false;
}
add_filter('show_admin_bar', 'my_function_admin_bar');

/**
 * Atratis functions and definitions
 */

if (!function_exists('atratis_setup')):
	function atratis_setup()
	{
		// Adiciona suporte a títulos de página automáticos
		add_theme_support('title-tag');

		// Adiciona suporte a imagens destacadas
		add_theme_support('post-thumbnails');

		// Adiciona suporte a menus
		register_nav_menus(array(
			'menu_principal' => 'Menu Principal',
			'footer_sobre' => 'Footer - Sobre a Victa',
			'footer_conteudo' => 'Footer - Conteúdo',
			'footer_contatos' => 'Footer - Contatos',
			'footer_cliente' => 'Footer - Cliente',
			'footer_transparencia' => 'Footer - Transparência',
			'footer_encontre' => 'Footer - Encontre seu apê',
		));

		// Suporte a HTML5
		add_theme_support('html5', array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		));

		// Tamanhos de imagem customizados
		add_image_size('card-thumb', 400, 300, true);
		add_image_size('banner-desktop', 1920, 800, true);
		add_image_size('banner-mobile', 768, 9999, false);
	}
endif;
add_action('after_setup_theme', 'atratis_setup');

/**
 * ============================================================
 * LIMPEZA DO <head> - Remove bloat do WordPress (Performance)
 * ============================================================
 */
function atratis_cleanup_head()
{
	// Remove emoji scripts/styles
	remove_action('wp_head', 'print_emoji_detection_script', 7);
	remove_action('wp_print_styles', 'print_emoji_styles');
	remove_action('admin_print_scripts', 'print_emoji_detection_script');
	remove_action('admin_print_styles', 'print_emoji_styles');

	// Remove wp-embed
	remove_action('wp_head', 'wp_oembed_add_discovery_links');
	remove_action('wp_head', 'wp_oembed_add_host_js');

	// Remove RSD link
	remove_action('wp_head', 'rsd_link');

	// Remove wlwmanifest
	remove_action('wp_head', 'wlwmanifest_link');

	// Remove WP version (segurança)
	remove_action('wp_head', 'wp_generator');

	// Remove REST API link
	remove_action('wp_head', 'rest_output_link_wp_head', 10);

	// Remove shortlink
	remove_action('wp_head', 'wp_shortlink_wp_head', 10, 0);

	// Remove feed links (não usamos RSS)
	remove_action('wp_head', 'feed_links', 2);
	remove_action('wp_head', 'feed_links_extra', 3);
}
add_action('after_setup_theme', 'atratis_cleanup_head');

/**
 * Remove Gutenberg Block CSS nas páginas que não usam editor de blocos.
 * Mantém os estilos em posts do blog (single) que utilizam Gutenberg.
 */
function atratis_remove_block_css()
{
	// Preserva estilos do Gutenberg em posts do blog
	if (is_singular('post')) {
		return;
	}

	wp_dequeue_style('wp-block-library');
	wp_dequeue_style('wp-block-library-theme');
	wp_dequeue_style('wc-blocks-style');
	wp_dequeue_style('global-styles');
	wp_dequeue_style('classic-theme-styles');
}
add_action('wp_enqueue_scripts', 'atratis_remove_block_css', 100);

/**
 * Remove jQuery no frontend (não utilizamos)
 */
function atratis_remove_jquery()
{
	if (!is_admin()) {
		wp_deregister_script('jquery');
	}
}
add_action('wp_enqueue_scripts', 'atratis_remove_jquery');

/**
 * ============================================================
 * HELPERS DE IMAGEM - Performance & Core Web Vitals
 * ============================================================
 */

/**
 * Renderiza uma imagem ACF otimizada com lazy loading, width/height e srcset.
 */
function atratis_image($image, $size = 'full', $lazy = true, $class = '', $alt_fallback = '')
{
	if (empty($image) || empty($image['ID']))
		return;

	$attrs = array(
		'class' => $class,
		'loading' => $lazy ? 'lazy' : 'eager',
		'alt' => !empty($image['alt']) ? $image['alt'] : $alt_fallback,
	);

	if (!$lazy) {
		$attrs['fetchpriority'] = 'high';
	}

	echo wp_get_attachment_image($image['ID'], $size, false, $attrs);
}

/**
 * Renderiza imagem responsiva com <picture> (desktop + mobile).
 */
function atratis_picture($desktop, $mobile = null, $size = 'full', $lazy = true, $class = '')
{
	if (empty($desktop) || empty($desktop['ID']))
		return;

	$attrs = array(
		'class' => $class,
		'loading' => $lazy ? 'lazy' : 'eager',
		'alt' => !empty($desktop['alt']) ? $desktop['alt'] : '',
	);

	if (!$lazy) {
		$attrs['fetchpriority'] = 'high';
	}

	if ($mobile && !empty($mobile['url'])) {
		echo '<picture>';
		echo '<source media="(max-width: 991px)" srcset="' . esc_url($mobile['url']) . '">';
		echo wp_get_attachment_image($desktop['ID'], $size, false, $attrs);
		echo '</picture>';
	}
	else {
		echo wp_get_attachment_image($desktop['ID'], $size, false, $attrs);
	}
}

/**
 * Retorna URL de imagem ACF com fallback.
 */
function atratis_image_url($image, $fallback = '')
{
	if (!empty($image) && !empty($image['url'])) {
		return esc_url($image['url']);
	}
	return $fallback ? esc_url($fallback) : '';
}

/**
 * ============================================================
 * SCHEMA.ORG JSON-LD - Dados Estruturados para SEO
 * ============================================================
 */
function atratis_schema_organization()
{
	$logo = get_field('logo_image', 'option');
	$email = get_field('email', 'option');
	$redes = get_field('lista_de_redes', 'option');

	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'Organization',
		'name' => get_bloginfo('name'),
		'description' => get_bloginfo('description'),
		'url' => home_url('/'),
	);

	if ($logo && !empty($logo['url'])) {
		$schema['logo'] = esc_url($logo['url']);
	}

	if ($email) {
		$schema['email'] = sanitize_email($email);
	}

	if ($redes && is_array($redes)) {
		$social_urls = array();
		foreach ($redes as $rede) {
			if (!empty($rede['link'])) {
				$social_urls[] = esc_url($rede['link']);
			}
		}
		if (!empty($social_urls)) {
			$schema['sameAs'] = $social_urls;
		}
	}

	echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}
add_action('wp_footer', 'atratis_schema_organization', 99);

/**
 * Adiciona resource hints (preconnect) para Google Fonts - Melhora LCP
 */
function atratis_resource_hints()
{
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";

	// Preload da fonte local principal (Articulat CF Demi Bold) para evitar FOIT/FOUT em títulos
	echo '<link rel="preload" href="' . get_template_directory_uri() . '/public/fonts/fonnts.com-Articulat_CF_Demi_Bold.otf" as="font" type="font/otf" crossorigin>' . "\n";
}
add_action('wp_head', 'atratis_resource_hints', 1);

/**
 * Enqueue scripts and styles.
 */
function atratis_scripts()
{
	// Google Fonts (Sora) - com preconnect prévio para melhor performance
	wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Sora:wght@100..800&display=swap', array(), null);

	// Configuração do Vite
	$vite_server = 'http://localhost:5173';
	$vite_dev = false;

	// Verifica se o servidor Vite está rodando (apenas em ambiente local)
	if (in_array($_SERVER['REMOTE_ADDR'], array('127.0.0.1', '::1'))) {
		$connection = @fsockopen('localhost', 5173, $errno, $errstr, 0.1);
		if ($connection) {
			$vite_dev = true;
			fclose($connection);
		}
	}

	if ($vite_dev) {
		// MODO DESENVOLVIMENTO (HMR Ativo)
		wp_enqueue_script('vite-client', $vite_server . '/@vite/client', array(), null, true);
		wp_enqueue_script('atratis-main', $vite_server . '/src/js/main.js', array(), null, true);
		
		wp_localize_script('atratis-main', 'atratisData', array(
			'themeUrl' => get_template_directory_uri()
		));

		// Injeta type="module" para os scripts do Vite
		add_filter('script_loader_tag', function ($tag, $handle, $src) {
			if (in_array($handle, array('vite-client', 'atratis-main'))) {
				return '<script type="module" src="' . esc_url($src) . '"></script>';
			}
			return $tag;
		}, 10, 3);

	}
	else {
		// MODO PRODUÇÃO (Arquivos Compilados)
		$css_file_path = get_template_directory() . '/assets/css/all.css';

		if (file_exists($css_file_path)) {
			wp_enqueue_style('atratis-main', get_template_directory_uri() . '/assets/css/all.css', array(), filemtime($css_file_path) . '-v2');
			wp_enqueue_script('atratis-script', get_template_directory_uri() . '/assets/js/script.min.js', array(), filemtime(get_template_directory() . '/assets/js/script.min.js') . '-v2', true);
			
			wp_localize_script('atratis-script', 'atratisData', array(
				'themeUrl' => get_template_directory_uri()
			));
		}
		else {
			wp_enqueue_style('atratis-style', get_stylesheet_uri());
		}
	}
}
add_action('wp_enqueue_scripts', 'atratis_scripts');

/**
 * Adiciona atributo 'defer' aos scripts para melhor performance (PageSpeed).
 */
function atratis_defer_scripts($tag, $handle)
{
	// Lista de scripts que devem receber o defer (adicione outros se necessário)
	$defer_scripts = array('atratis-script');

	if (in_array($handle, $defer_scripts)) {
		return str_replace(' src', ' defer src', $tag);
	}

	return $tag;
}
add_filter('script_loader_tag', 'atratis_defer_scripts', 10, 2);

/**
 * Adiciona Página de Opções (ACF)
 */
if (function_exists('acf_add_options_page')) {

	acf_add_options_page(array(
		'page_title' => 'Opções do Tema',
		'menu_title' => 'Opções do Tema',
		'menu_slug' => 'tema',
		'capability' => 'edit_posts',
		'icon_url' => 'dashicons-layout',
		'position' => 2,
	));

	acf_add_options_sub_page(array(
		'page_title' => 'Opções Gerais',
		'menu_title' => 'Opções Gerais',
		'menu_slug' => 'configuracoes-do-tema',
		'capability' => 'edit_posts',
		'parent_slug' => 'tema',
	));

	acf_add_options_sub_page(array(
		'page_title' => 'Página Inicial',
		'menu_title' => 'Página Inicial',
		'menu_slug' => 'pagina-inicial',
		'capability' => 'edit_posts',
		'parent_slug' => 'tema',
	));

}

/**
 * Register Custom Post Type: Banners
 */
function atratis_register_banner_cpt()
{
	$labels = array(
		'name' => 'Banners',
		'singular_name' => 'Banner',
		'menu_name' => 'Banners',
		'name_admin_bar' => 'Banner',
		'add_new' => 'Adicionar Novo',
		'add_new_item' => 'Adicionar Novo Banner',
		'new_item' => 'Novo Banner',
		'edit_item' => 'Editar Banner',
		'view_item' => 'Ver Banner',
		'all_items' => 'Todos os Banners',
		'search_items' => 'Pesquisar Banners',
		'not_found' => 'Nenhum banner encontrado.',
		'not_found_in_trash' => 'Nenhum banner encontrado na lixeira.',
	);

	$args = array(
		'labels' => $labels,
		'public' => false, // Não precisa ser público no front (acesso direto URL)
		'publicly_queryable' => true, // Mas precisa ser consultável via WP_Query
		'show_ui' => true,
		'show_in_menu' => true,
		'query_var' => true,
		'rewrite' => array('slug' => 'banner'),
		'capability_type' => 'post',
		'has_archive' => false,
		'hierarchical' => false,
		'menu_position' => 5,
		'menu_icon' => 'dashicons-images-alt2',
		'supports' => array('title', 'thumbnail'), // 'editor' removido pois usa ACF
	);

	register_post_type('banners', $args);
}
add_action('init', 'atratis_register_banner_cpt');

/**
 * Register Taxonomy: Posições do Banner
 */
function atratis_register_banner_taxonomy()
{
	$labels = array(
		'name' => 'Posições',
		'singular_name' => 'Posição',
		'search_items' => 'Pesquisar Posições',
		'all_items' => 'Todas as Posições',
		'edit_item' => 'Editar Posição',
		'update_item' => 'Atualizar Posição',
		'add_new_item' => 'Adicionar Nova Posição',
		'new_item_name' => 'Nova Posição',
		'menu_name' => 'Posições',
	);

	$args = array(
		'hierarchical' => true, // Tipo Categoria (checkbox)
		'labels' => $labels,
		'show_ui' => true,
		'show_admin_column' => true,
		'query_var' => true,
		'rewrite' => array('slug' => 'posicoes_banner'),
	);

	register_taxonomy('posicoes_banner', array('banners'), $args);
}
add_action('init', 'atratis_register_banner_taxonomy');

/**
 * Função de Breadcrumb Limpa e Genérica
 */
function get_breadcrumb()
{
	echo '<a href="' . home_url() . '" rel="nofollow">Inicial</a>';

	if (is_tax() || is_category() || is_tag()) {
		$current_term = get_queried_object();
		$ancestors = get_ancestors($current_term->term_id, $current_term->taxonomy);
		$ancestors = array_reverse($ancestors); // Inverte a ordem dos ancestrais

		foreach ($ancestors as $ancestor) {
			$ancestor_term = get_term($ancestor, $current_term->taxonomy);
			echo " &nbsp;&nbsp;&raquo;&nbsp;&nbsp; ";
			echo '<a href="' . esc_url(get_term_link($ancestor_term->term_id, $current_term->taxonomy)) . '">' . esc_html($ancestor_term->name) . '</a>';
		}
		echo " &nbsp;&nbsp;&raquo;&nbsp;&nbsp; ";
		echo esc_html($current_term->name);

	}
	elseif (is_single()) {
		$post_type = get_post_type();

		if ($post_type != 'post') { // CPT Genérico
			$post_type_obj = get_post_type_object($post_type);
			$label = ($post_type === 'empreendimentos') ? 'Imóveis' : $post_type_obj->labels->name;
			echo " &nbsp;&nbsp;&raquo;&nbsp;&nbsp; ";
			echo '<a href="' . esc_url(get_post_type_archive_link($post_type)) . '">' . esc_html($label) . '</a>';
		}
		else { // Posts normais (verificando categorias)
			$categories = get_the_category();
			if ($categories) {
				$category = $categories[0]; // Pega a primeira
				$parent = $category->category_parent;

				if ($parent) {
					$parent_category = get_category($parent);
					echo " &nbsp;&nbsp;&raquo;&nbsp;&nbsp; ";
					echo '<a href="' . esc_url(get_category_link($parent_category->term_id)) . '">' . esc_html($parent_category->name) . '</a>';
				}

				echo " &nbsp;&nbsp;&raquo;&nbsp;&nbsp; ";
				echo '<a href="' . esc_url(get_category_link($category->term_id)) . '">' . esc_html($category->name) . '</a>';
			}
		}

		echo " &nbsp;&nbsp;&raquo;&nbsp;&nbsp; ";
		the_title();

	}
	elseif (is_page()) {
		echo " &nbsp;&nbsp;&raquo;&nbsp;&nbsp; ";
		echo get_the_title();

	}
	elseif (is_search()) {
		echo " &nbsp;&nbsp;&raquo;&nbsp;&nbsp; Resultados da Pesquisa para... ";
		echo '"<em>' . get_search_query() . '</em>"';

	}
	elseif (is_post_type_archive()) {
		$post_type = get_post_type();
		$post_type_obj = get_post_type_object($post_type);
		$label = ($post_type === 'empreendimentos') ? 'Imóveis' : $post_type_obj->labels->name;
		echo " &nbsp;&nbsp;&raquo;&nbsp;&nbsp; ";
		echo esc_html($label);

	}
	elseif (is_archive()) {
		echo " &nbsp;&nbsp;&raquo;&nbsp;&nbsp; ";
		the_archive_title();
	}
}

// Função para carregar os dados dos imóveis no rodapé da página
add_action('wp_footer', 'injetar_dados_empreendimentos_json');

function injetar_dados_empreendimentos_json()
{

	$args = array(
		'post_type' => 'empreendimentos',
		'posts_per_page' => -1, // Pega todos os ativos
		'post_status' => 'publish',
	);

	$query = new WP_Query($args);
	$imoveis = array();

	if ($query->have_posts()) {
		while ($query->have_posts()) {
			$query->the_post();

			// Pega as taxonomias (Filtros)
			$estado = wp_get_post_terms(get_the_ID(), 'estado', array('fields' => 'slugs'));
			$cidade = wp_get_post_terms(get_the_ID(), 'cidade', array('fields' => 'slugs'));
			$bairro = wp_get_post_terms(get_the_ID(), 'bairro', array('fields' => 'slugs'));
			$estagio_terms = wp_get_post_terms(get_the_ID(), 'estagio_obra');
			$estagio_slug = !empty($estagio_terms) ? $estagio_terms[0]->slug : '';
			$estagio_nome = !empty($estagio_terms) ? $estagio_terms[0]->name : '';
			$estagio_svg = '';
			if (!empty($estagio_terms)) {
				$estagio_svg = get_field('svg', $estagio_terms[0]);
			}

			// Monta o Array Limpo
			$imoveis[] = array(
				'id' => get_the_ID(),
				'titulo' => get_the_title(),
				'link' => get_permalink(),
				// Use a URL da imagem otimizada (ex: tamanho 'medium_large')
				'imagem' => get_the_post_thumbnail_url(get_the_ID(), 'medium_large'),
				'local' => get_field('local_texto'), // Ex: "Praia do Futuro | Fortaleza-CE"
				'area' => get_field('area_texto'), // Ex: "49,65m² a 100,02m²"
				'quartos' => get_field('quartos'), // Ex: "2 Quartos"
				'badge' => get_field('badge_texto'), // Ex: "100% vendido" (vazio se não tiver)

				// Filtros (Slugs para comparação no JS)
				'estado' => !empty($estado) ? $estado[0] : '',
				'cidade' => !empty($cidade) ? $cidade[0] : '',
				'bairro' => !empty($bairro) ? $bairro[0] : '',
				'estagio' => $estagio_slug,
				'estagio_nome' => $estagio_nome,
				'estagio_svg' => $estagio_svg ?: '',
			);
		}
		wp_reset_postdata();
	}

	// A MÁGICA: Converte o PHP em um JSON nativo no JavaScript
	echo '<script type="text/javascript">';
	echo 'const imoveisData = ' . json_encode($imoveis) . ';';
	echo '</script>';
}

/**
 * Bloqueia o acesso à página individual (Single) do CPT Materiais Gratuitos
 * Redirecionando o usuário de volta para a página de listagem (Archive)
 */
add_action( 'template_redirect', 'bloquear_single_materias_gratuitos' );

function bloquear_single_materias_gratuitos() {
    // Confirme se o slug do seu post type é exatamente 'materias-gratuitos'
    if ( is_singular( 'materiais-gratuitos' ) ) {
        
        // Pega o link automático da sua página de listagem
        $link_da_listagem = get_post_type_archive_link( 'materiais-gratuitos' );
        
        // Redireciona o usuário para a listagem (301 indica que a página individual não existe mais)
        wp_safe_redirect( $link_da_listagem, 301 );
        exit;
    }
}

/**
 * Bloqueia o acesso à página individual (Single) do CPT Imprensa
 * Redirecionando o usuário de volta para a página de listagem (Archive)
 */
add_action( 'template_redirect', 'bloquear_single_imprensa' );

function bloquear_single_imprensa() {
    // Confirme se o slug do seu post type é exatamente 'imprensa'
    if ( is_singular( 'imprensa' ) ) {
        
        // Pega o link automático da sua página de listagem
        $link_da_listagem = get_post_type_archive_link( 'imprensa' );
        
        // Redireciona o usuário para a listagem (301 indica que a página individual não existe mais)
        wp_safe_redirect( $link_da_listagem, 301 );
        exit;
    }
}

/**
 * ============================================================
 * AJAX: Load More Imprensa (Numeric Pagination)
 * ============================================================
 */
function atratis_load_imprensa_page() {
    $paged = isset($_POST['paged']) ? intval($_POST['paged']) : 1;

    $args = array(
        'post_type'      => 'imprensa',
        'posts_per_page' => 6, // Change this to your desired number of posts per page
        'paged'          => $paged,
        'post_status'    => 'publish',
    );

    $query = new WP_Query($args);

    ob_start();

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
						echo '<div class="col-lg-4">';
            get_template_part('template-parts/content-card-imprensa');
						echo '</div>';
        }
    }

    $html = ob_get_clean();

    // Generate numeric pagination
    $pagination_html = paginate_links(array(
        'base'      => '%_%',
        'format'    => '?paged=%#%',
        'current'   => max(1, $paged),
        'total'     => $query->max_num_pages,
        'prev_text' => '&laquo; Anterior',
        'next_text' => 'Próxima &raquo;',
        'type'      => 'list', // Best format for styling
    ));

    wp_reset_postdata();

    if ($html) {
        wp_send_json_success(array(
            'html'            => $html,
            'pagination_html' => $pagination_html,
        ));
    } else {
        wp_send_json_error(array('message' => 'Nenhum conteúdo encontrado.'));
    }
}
add_action('wp_ajax_load_imprensa_page', 'atratis_load_imprensa_page');
add_action('wp_ajax_nopriv_load_imprensa_page', 'atratis_load_imprensa_page');

/**
 * Renderiza um item de FAQ.
 */
function atratis_render_faq_item($pergunta, $resposta, $current_page_url) {
    $whatsapp_url = 'https://api.whatsapp.com/send?text=' . rawurlencode('Tenho uma dúvida sobre: ' . $pergunta . ' - ' . $current_page_url);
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
                <?php echo $resposta; ?>

                <a href="<?php echo esc_url($whatsapp_url); ?>" target="_blank" rel="noopener noreferrer" class="faq__btn-whats">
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
    <?php
}

/**
 * AJAX: Filtrar FAQ por categoria.
 */
function atratis_filter_faq() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'atratis_faq_filter')) {
        wp_send_json_error(array('message' => 'Falha de segurança.'));
    }

    $category = isset($_POST['category']) ? sanitize_title(wp_unslash($_POST['category'])) : 'all';
    $current_page_url = isset($_POST['page_url']) ? esc_url_raw(wp_unslash($_POST['page_url'])) : home_url('/');

    $args = array(
        'post_type'      => 'faq',
        'posts_per_page' => -1,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
        'post_status'    => 'publish',
    );

    if ('all' !== $category && '' !== $category) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'categoria-faq',
                'field'    => 'slug',
                'terms'    => $category,
            ),
        );
    }

    $query_faq = new WP_Query($args);

    ob_start();

    if ($query_faq->have_posts()) {
        while ($query_faq->have_posts()) {
            $query_faq->the_post();

            $pergunta = get_the_title();
            $resposta = apply_filters('the_content', get_the_content());
            atratis_render_faq_item($pergunta, $resposta, $current_page_url);
        }
    } else {
        echo '<p class="faq__empty">Nenhuma pergunta encontrada nesta categoria.</p>';
    }

    $html = ob_get_clean();
    wp_reset_postdata();

    wp_send_json_success(array('html' => $html));
}
add_action('wp_ajax_atratis_filter_faq', 'atratis_filter_faq');
add_action('wp_ajax_nopriv_atratis_filter_faq', 'atratis_filter_faq');
