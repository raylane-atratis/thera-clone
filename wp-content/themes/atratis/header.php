<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

	<!-- Skip Link para Acessibilidade -->
	<a class="skip-link sr-only" href="#main-content">Pular para o conteúdo</a>

	<?php
	$logo_image = get_field('logo_image', 'option');
	$logo_svg = get_field('logo_svg', 'option');
	$lista_de_redes = get_field('lista_de_redes', 'option');
	$lista_atendimento = get_field('lista_atendimento', 'option');
	$contato_ouvidoria = get_field('contato_ouvidoria', 'option');
	$home_url = esc_url(home_url('/'));
	$site_title = get_bloginfo('name');
	?>

	<header id="masthead" class="site-header" role="banner">
		<div class="container">
			<div class="header-inner">

				<!-- Coluna Esquerda: Logo -->
				<div class="site-branding">
					<?php if ($logo_svg): ?>
						<a href="<?php echo $home_url; ?>" rel="home" class="logo-link" title="<?php echo esc_attr($site_title); ?>">
							<?php echo $logo_svg; ?>
						</a>
					<?php elseif ($logo_image): ?>
						<a href="<?php echo $home_url; ?>" rel="home" class="logo-link" title="<?php echo esc_attr($site_title); ?>">
							<img src="<?php echo esc_url($logo_image['url']); ?>"
								alt="<?php echo esc_attr($logo_image['alt'] ?: $site_title); ?>" width="150" height="auto" loading="eager"
								fetchpriority="high">
						</a>
					<?php else: ?>
						<a href="<?php echo $home_url; ?>" rel="home" class="logo-link" title="<?php echo esc_attr($site_title); ?>">
							<img src="<?php echo get_template_directory_uri(); ?>/public/images/Logo-Full.svg"
								alt="<?php echo esc_attr($site_title); ?>" width="150" height="auto" loading="eager" fetchpriority="high">
						</a>
					<?php endif; ?>
				</div><!-- .site-branding -->

				<!-- Coluna Direita: duas linhas -->
				<div class="header-right">

					<!-- Linha 1: Redes | Separador | Contato | Botão Atendimento -->
					<div class="header-top-row">

						<!-- Redes Sociais -->
						<?php if ($lista_de_redes): ?>
							<ul class="header-social" aria-label="Redes sociais">
								<?php foreach ($lista_de_redes as $rede): ?>
									<li>
										<a href="<?php echo esc_url($rede['link']); ?>" target="_blank" rel="noopener noreferrer"
											aria-label="<?php echo esc_attr($rede['titulo'] ?? ''); ?>" class="header-social__link">
											<?php echo $rede['svg']; ?>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>

						<!-- Separador Visual -->
						<span class="header-separator" aria-hidden="true"></span>

						<!-- Ícone Telefone + Informações de Contato -->
						<div class="header-contact">
							<span class="header-contact__icon" aria-hidden="true">
								<svg width="22" height="23" viewBox="0 0 22 23" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path
										d="M21.082 10.5411C20.8385 10.5411 20.605 10.4401 20.4329 10.2604C20.2607 10.0807 20.164 9.83704 20.164 9.58293C20.1621 7.55067 19.3877 5.60223 18.0108 4.1652C16.634 2.72818 14.7672 1.91996 12.82 1.91794C12.5765 1.91794 12.343 1.81699 12.1709 1.63731C11.9987 1.45762 11.902 1.21392 11.902 0.95981C11.902 0.7057 11.9987 0.461997 12.1709 0.282314C12.343 0.102631 12.5765 0.00168598 12.82 0.00168598C15.2539 0.00447565 17.5873 1.01482 19.3083 2.81105C21.0293 4.60728 21.9973 7.04268 22 9.58293C22 9.83704 21.9033 10.0807 21.7311 10.2604C21.559 10.4401 21.3255 10.5411 21.082 10.5411ZM18.328 9.58293C18.328 8.05827 17.7477 6.59605 16.7147 5.51795C15.6818 4.43985 14.2808 3.83418 12.82 3.83418C12.5765 3.83418 12.343 3.93513 12.1709 4.11481C11.9987 4.2945 11.902 4.5382 11.902 4.79231C11.902 5.04642 11.9987 5.29012 12.1709 5.4698C12.343 5.64949 12.5765 5.75043 12.82 5.75043C13.7939 5.75043 14.7279 6.15421 15.4165 6.87294C16.1051 7.59168 16.492 8.56649 16.492 9.58293C16.492 9.83704 16.5887 10.0807 16.7609 10.2604C16.933 10.4401 17.1665 10.5411 17.41 10.5411C17.6535 10.5411 17.887 10.4401 18.0591 10.2604C18.2313 10.0807 18.328 9.83704 18.328 9.58293ZM20.332 21.2376L21.1674 20.2325C21.6991 19.6757 21.9977 18.9217 21.9977 18.1356C21.9977 17.3495 21.6991 16.5955 21.1674 16.0388C21.1389 16.0091 18.9302 14.2356 18.9302 14.2356C18.4001 13.7089 17.696 13.4157 16.9641 13.4167C16.2323 13.4178 15.5289 13.7131 15.0002 14.2413L13.2505 15.7801C11.8223 15.1631 10.5249 14.2578 9.43284 13.116C8.34079 11.9743 7.4756 10.6186 6.88696 9.12686L8.35577 7.30643C8.86224 6.75471 9.14552 6.02051 9.14671 5.25643C9.14791 4.49235 8.86693 3.75718 8.36219 3.20374C8.36219 3.20374 6.66114 0.901365 6.63268 0.871663C6.10892 0.321458 5.39878 0.00841394 4.6557 0.000167144C3.91262 -0.00807966 3.19626 0.289133 2.66141 0.827589L1.60571 1.78571C-4.63118 9.33765 8.79916 23.2467 16.2735 22.9967C17.0283 23.0012 17.7763 22.8479 18.4733 22.5458C19.1704 22.2437 19.8024 21.7988 20.332 21.2376Z"
										fill="#B6E2BE" />
								</svg>
							</span>

							<div class="header-contact__texts">

								<?php if ($contato_ouvidoria):
									foreach ($contato_ouvidoria as $item):
										$texto = $item['titulo'] ?? '';
										$link = $item['link'] ?? ''; ?>
										<p class="header-contact__line">
											<?php if ($link): ?>
												<a href="<?php echo esc_url($link); ?>"><?php echo wp_kses_post($texto); ?></a>
											<?php else: ?>
												<?php echo wp_kses_post($texto); ?>
											<?php endif; ?>
										</p>
									<?php endforeach;
								endif; ?>
							</div>
						</div><!-- .header-contact -->

						<!-- Botão Atendimento com dropdown -->
						<?php if ($lista_atendimento): ?>
							<div class="header-cta">
								<button class="btn-atendimento js-atendimento-toggle" aria-expanded="false"
									aria-controls="atendimento-dropdown">
									Atendimento
									<svg class="btn-atendimento__chevron" width="12" height="8" viewBox="0 0 12 8" fill="none"
										xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
										<path d="M1 1L6 6L11 1" stroke="currentColor" stroke-width="2" stroke-linecap="round"
											stroke-linejoin="round" />
									</svg>
								</button>
								<ul class="atendimento-dropdown" id="atendimento-dropdown" role="list">
									<?php foreach ($lista_atendimento as $item):
										$texto = $item['texto'] ?? '';
										$link = $item['link'] ?? '';
										if ($link): ?>
											<li>
												<a href="<?php echo esc_url($link); ?>"><?php echo wp_kses_post($texto); ?></a>
											</li>
										<?php endif; ?>
									<?php endforeach; ?>
								</ul>
							</div><!-- .header-cta -->
						<?php endif; ?>

					</div><!-- .header-top-row -->

					<!-- Linha 2: Navegação + Busca -->
					<div class="header-nav-row">
						<nav id="site-navigation" class="main-navigation" role="navigation" aria-label="Menu principal">

							<?php
							wp_nav_menu(
								array(
									'theme_location' => 'menu_principal',
									'menu_id' => 'primary-menu',
									'container' => false,
									'menu_class' => 'menu-list',
									'fallback_cb' => false,
								)
							);
							?>

							<!-- Botão Busca -->
							<button class="search-toggle-btn" aria-label="Abrir pesquisa">
								<svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path
										d="M12.0833 12.0833L9.4665 9.46183L12.0833 12.0833ZM10.9167 5.95833C10.9167 7.27337 10.3943 8.53454 9.4644 9.46441C8.53454 10.3943 7.27336 10.9167 5.95833 10.9167C4.6433 10.9167 3.38213 10.3943 2.45226 9.46441C1.52239 8.53454 1 7.27337 1 5.95833C1 4.6433 1.52239 3.38213 2.45226 2.45226C3.38213 1.52239 4.6433 1 5.95833 1C7.27336 1 8.53454 1.52239 9.4644 2.45226C10.3943 3.38213 10.9167 4.6433 10.9167 5.95833V5.95833Z"
										stroke="white" stroke-width="2" stroke-linecap="round" />
								</svg>

							</button>

							<!-- Menu Mobile: Footer com redes sociais -->
							<?php if ($lista_de_redes): ?>
								<div class="mobile-menu-footer">
									<ul class="mobile-social">
										<?php foreach ($lista_de_redes as $rede): ?>
											<li>
												<a href="<?php echo esc_url($rede['link']); ?>" target="_blank" rel="noopener noreferrer"
													aria-label="<?php echo esc_attr($rede['titulo'] ?? ''); ?>">
													<?php echo $rede['svg']; ?>
												</a>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endif; ?>

						</nav><!-- #site-navigation -->
					</div><!-- .header-nav-row -->

				</div><!-- .header-right -->

				<!-- Hamburger Mobile -->
				<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="Abrir menu">
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</button>

			</div><!-- .header-inner -->
		</div><!-- .container -->
	</header><!-- #masthead -->

	<!-- Modal de Pesquisa -->
	<div id="search-modal" class="search-modal" role="dialog" aria-modal="true" aria-label="Pesquisar no site">
		<div class="search-modal__backdrop"></div>
		<div class="search-modal__container">
			<button class="search-modal__close" aria-label="Fechar pesquisa">
				<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
					stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<line x1="18" y1="6" x2="6" y2="18"></line>
					<line x1="6" y1="6" x2="18" y2="18"></line>
				</svg>
			</button>

			<span class="search-modal__label">O que você procura?</span>

			<form class="search-modal__form" role="search" action="<?php echo esc_url(home_url('/')); ?>" method="get">
				<div class="search-modal__icon" aria-hidden="true">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
						<path fill-rule="evenodd" clip-rule="evenodd"
							d="M8.5 0C6.51 0 4.6 0.79 3.17 2.17C1.79 3.6 1 5.51 1 7.5C1 11.09 3.91 14 7.5 14C9.11 14 10.59 13.42 11.76 12.47L16.41 17.12C16.79 17.5 17.42 17.5 17.8 17.12C18.18 16.74 18.18 16.11 17.8 15.73L13.15 11.08C14.1 9.91 14.68 8.43 14.68 6.82C14.68 3.05 11.63 0 7.86 0H8.5ZM3 7.5C3 5.01 5.01 3 7.5 3C9.99 3 12 5.01 12 7.5C12 9.99 9.99 12 7.5 12C5.01 12 3 9.99 3 7.5Z" />
					</svg>
				</div>
				<input type="search" class="search-modal__input" name="s" placeholder="Digite sua busca..." autocomplete="off"
					required>
				<button type="submit" class="search-modal__submit">Buscar</button>
			</form>
		</div>
	</div>

	<main id="main-content" role="main">