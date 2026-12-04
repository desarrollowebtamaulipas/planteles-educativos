<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>

	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php // Librerías y fuentes dentro del tema, con versión fija (assets/vendor y assets/fonts). Font Awesome lo carga el plugin Font Awesome. ?>
	<link rel="stylesheet" href="<?php echo planteles_asset( 'vendor/bootstrap-5.3.9/bootstrap.min.css' ); ?>">
	<link rel="preload" href="<?php echo planteles_asset( 'fonts/encode-sans-latin.woff2', false ); ?>" as="font" type="font/woff2" crossorigin>
	<link rel="preload" href="<?php echo planteles_asset( 'fonts/open-sans-latin.woff2', false ); ?>" as="font" type="font/woff2" crossorigin>
	<link rel="stylesheet" href="<?php echo planteles_asset( 'fonts/fuentes.css' ); ?>">
	<link rel="stylesheet" href="<?php echo planteles_asset( 'vendor/swiper-11.2.10/swiper-bundle.min.css' ); ?>">
	<link rel="stylesheet" href="<?php echo planteles_asset( 'vendor/fancybox-5.0.36/fancybox.css' ); ?>">
	<link rel="stylesheet" href="<?php echo planteles_asset( 'css/estilos.css' ); ?>" type="text/css">
	
	<?php wp_head(); ?>
	
	<style>
		:root {
			--primario: <?php echo esc_attr( get_field( 'identidad_color_primario', 'options' ) ); ?> !important;
			--secundario: <?php echo esc_attr( get_field( 'identidad_color_secundario', 'options' ) ); ?> !important;
			--primario-o: <?php echo esc_attr( get_field( 'identidad_color_primario_oscuro', 'options' ) ); ?> !important;
			--primario-a: <?php echo esc_attr( get_field( 'identidad_color_primario', 'options' ) ); ?>1A !important;
			--negro: #1D1D1B !important;
			--body: #54565B !important;
			--font: 'Encode Sans', sans-serif;
			--font-open: 'Open Sans', sans-serif;
		}
		.btn-primary {
			--bs-btn-color: #fff;
			--bs-btn-bg: <?php echo esc_attr( get_field( 'identidad_color_primario', 'options' ) ); ?> !important;
			--bs-btn-border-color: <?php echo esc_attr( get_field( 'identidad_color_primario', 'options' ) ); ?> !important;
			--bs-btn-hover-color: #fff;
			--bs-btn-hover-bg: <?php echo esc_attr( get_field( 'identidad_color_primario_oscuro', 'options' ) ); ?> !important;
			--bs-btn-hover-border-color: <?php echo esc_attr( get_field( 'identidad_color_primario_oscuro', 'options' ) ); ?> !important;
			--bs-btn-focus-shadow-rgb: 49, 132, 253;
			--bs-btn-active-color: #fff;
			--bs-btn-active-bg: <?php echo esc_attr( get_field( 'identidad_color_primario_oscuro', 'options' ) ); ?> !important;
			--bs-btn-active-border-color: <?php echo esc_attr( get_field( 'identidad_color_primario_oscuro', 'options' ) ); ?> !important;
			--bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
			--bs-btn-disabled-color: #fff;
			--bs-btn-disabled-bg: <?php echo esc_attr( get_field( 'identidad_color_primario', 'options' ) ); ?>1A !important;
			--bs-btn-disabled-border-color: <?php echo esc_attr( get_field( 'identidad_color_primario', 'options' ) ); ?>1A !important;
		}
		.alert-primary {
			--bs-alert-color: <?php echo esc_attr( get_field( 'identidad_color_primario_oscuro', 'options' ) ); ?> !important;
			--bs-alert-bg: <?php echo esc_attr( get_field( 'identidad_color_primario', 'options' ) ); ?>1A !important;
			--bs-alert-border-color: <?php echo esc_attr( get_field( 'identidad_color_primario_oscuro', 'options' ) ); ?> !important;
			--bs-alert-link-color: <?php echo esc_attr( get_field( 'identidad_color_primario_oscuro', 'options' ) ); ?> !important;
		}
	</style>

</head>
<body>

	<header id="header" class="w-100 header <?php if ( is_admin_bar_showing() ) { echo 'barra-admin'; } ?>">
		
		<div id="contenido-fix">
	
			<div id="logo-buscador">
				<div class="container-lg">
					<div class="row">
					
						<div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6 logo-home d-flex align-items-center">
							<a href="<?php bloginfo('url') ?>"><img src="<?php echo esc_url( get_field( 'identidad_logo', 'options' ) ); ?>" alt="<?php echo esc_attr( get_field( 'identidad_nombre', 'options' ) ); ?>" class="img-fluid logo"></a>
						</div>
					
						<div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6 logo-home d-flex align-items-center justify-content-end">
					
							<div class="buscador-header w-100 d-none d-sm-none d-md-none d-lg-block">
								<form class="form-buscador form-group" method="get" action="<?php echo esc_url( home_url() ); ?>"> 
									<input type="hidden" name="buscar" value="pages">
									<input class="form-control input-lg" name="s" placeholder="Buscar..." autocomplete="off">
									<div class="buscador-filtro">
										<ul>
											<li><a href="" data-buscar="pages" class="selected">Buscar "<span></span>" en Secciones</a></li>
											<li><a href="" data-buscar="posts">Buscar "<span></span>" en Sala de Prensa</a></li>
										</ul>
									</div>
								</form>
							</div>
							
							<!-- Botón Menú Responsivo -->
							<div id="barras-boton" class="col-4 col-sm-5 col-md-7 d-block d-sm-block d-md-block d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#nav-right" aria-controls="nav-right">
								<form class="menu-btn-container m-0 h-100 d-flex justify-content-end">
									<label for="menu-open" id="menu-btn" class="btn-movil m-0">
										<div class="menu-bars">
											<span></span>
											<span></span>
											<span></span>
										</div>
									</label>
									</form>
							</div>
							<!-- /Botón Menú Responsivo -->
					
						</div>
					
					</div>
				</div> 
			</div>
			
			<!-- Menús -->
			<div class="d-none d-sm-none d-md-none d-lg-block menus">
				
				<div id="menu-principal">
					<div class="container-lg container-xl">
						<div class="row" id="row-cabecera">
							
							<div class="col logo-t-search pe-0">
								<a class="d-flex justify-content-center align-items-center h-100" href="#">
									<img src="<?php echo esc_url( get_field( 'identidad_logo_blanco', 'options' ) ); ?>" alt="<?php echo esc_attr( get_field( 'identidad_nombre', 'options' ) ); ?>" class="img-fluid">
								</a>
							</div>
							
							<div class="menu-container menu-escritorio col-md-11 col-lg-11 col-xl-11">
					
								<?php 
									planteles_menu( 'menu-principal', 'menu clean-list menu-principal' );
								?>
					
							</div>
							
							<div class="col logo-t-search ps-0">
								<div class="accordion d-flex justify-content-end align-items-center h-100">
									<button class="border-0 text-white bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#hd-buscador" aria-expanded="true" aria-controls="hd-buscador">
										<i class="fa-solid fa-magnifying-glass"></i> 
									</button>
								</div>
							</div>
							
						</div>
					</div>
				</div>
	
				<div id="menu-secundario">
				<div class="container-lg container-xl">
					<div class="row" id="row-cabecera-redes">
					
						<div class="menu-container menu-escritorio col-md-10 col-lg-10 col-xl-8">
							
							<?php 
								planteles_menu( 'menu-secundario', 'menu clean-list' );
							?>
							
						</div>
						
						<?php 
						
							$facebook 		= 	get_field( 'redes_sociales_facebook' , 'options' );
							$x 				= 	get_field( 'redes_sociales_x' , 'options' );
							$youtube 		= 	get_field( 'redes_sociales_youtube' , 'options' );
							$instagram 		= 	get_field( 'redes_sociales_instagram' , 'options' );
							$linkedin 		= 	get_field( 'redes_sociales_linkedin' , 'options' );
							$tiktok 		= 	get_field( 'redes_sociales_tiktok' , 'options' );
							if (!$facebook & !$x & !$youtube & !$instagram & !$linkedin & !$tiktok) {} else {
						
						?>
	
						<div class="redes-sociales menu-escritorio col-md-2 col-lg-2 col-xl-4 d-none d-sm-none d-md-none d-lg-block">
						
							<ul class="clean-list d-flex justify-content-end align-items-center" id="redes-sociales">
								
								<span class="me-2 d-none d-sm-none d-md-none d-lg-none d-xl-block">Síguenos en Redes Sociales:</span>
								<?php if (!$facebook) {} else { ?><li><a href="<?php echo esc_url( $facebook ); ?>" target="_blank"><i class="fa-brands fa-square-facebook"></i></a></li><?php } ?>
								<?php if (!$x) {} else { ?><li><a href="<?php echo esc_url( $x ); ?>" target="_blank"><i class="fa-brands fa-x-twitter"></i></a></li><?php } ?>
								<?php if (!$youtube) {} else { ?><li><a href="<?php echo esc_url( $youtube ); ?>" target="_blank"><i class="fa-brands fa-youtube"></i></a></li><?php } ?>
								<?php if (!$instagram) {} else { ?><li><a href="<?php echo esc_url( $instagram ); ?>" target="_blank"><i class="fa-brands fa-instagram"></i></a></li><?php } ?>
								<?php if (!$linkedin) {} else { ?><li><a href="<?php echo esc_url( $linkedin ); ?>" target="_blank"><i class="fa-brands fa-linkedin"></i></a></li><?php } ?>        
								<?php if (!$tiktok) {} else { ?><li><a href="<?php echo esc_url( $tiktok ); ?>" target="_blank"><i class="fa-brands fa-tiktok"></i></a></li><?php } ?>
								
							</ul>
						
						</div>
						
						<?php } ?>
						
					</div>
				</div>
			</div>
				
			</div>
			<!-- /Menús -->
			
			<!-- Buscador -->
			<div id="hd-buscador" class="accordion-collapse collapse shadow" aria-labelledby="buscador-fixed">
				<div class="container">
					<div class="row">
						<div class="col-12">
				
							<form class="form-buscador form-group" method="get" action=""> 
								<input type="hidden" name="buscar" value="pages">
								<input class="form-control input-lg border-0" name="s" placeholder="Buscar..." autocomplete="off">
							</form>
				
						</div>
					</div>
				</div>
			</div>
			<!-- /Buscador -->
			
			<!-- Menú Responsivo -->
			<div class="menu-responsivo">
				<div class="container-lg">
					<div class="row">
						
						<div class="offcanvas offcanvas-end w-100 d-lg-none hidden-lg" tabindex="-1" id="nav-right" aria-labelledby="offcanvasRightLabel">
							
							<div class="offcanvas-header">
								
								<a href="/" class="d-block relative">
									<img class="logo" src="<?php echo esc_url( get_field( 'identidad_logo_blanco', 'options' ) ); ?>" alt="<?php echo esc_attr( get_field( 'identidad_nombre', 'options' ) ); ?>">
								</a>
								
								<button type="button" class="btn-close btn-close-white btn-lg" data-bs-dismiss="offcanvas" aria-label="Close" id="close-nav"></button>
								
							</div>
							
							<div class="offcanvas-body">
				
								<div id="row-menu-movil">
									<div class="hidden-md hidden-lg">
										
										<div class="buscador-header w-100 mb-3">
											<form class="form-buscador form-group" method="get" action=""> 
												<input type="hidden" name="buscar" value="pages">
												<input class="form-control input-lg" name="s" placeholder="Buscar..." autocomplete="off">
											</form>
										</div>
				
										<?php 
											planteles_menu( 'menu-principal', 'nav-menu clean-list menu-principal' );
											planteles_menu( 'menu-secundario', 'nav-menu clean-list' );
										?>
				
									</div>
								</div>
								
							</div>
							
							<?php if (!$facebook & !$x & !$youtube & !$instagram & !$linkedin & !$tiktok) {} else { ?>
							<div class="offcanvas-footer">
								
								<div class="row m-3">
															
									<span class="d-inline-block d-flex justify-content-center siguenos">Síguenos en Redes Sociales:</span>
									<ul class="clean-list d-flex justify-content-center align-items-center" id="redes-sociales">
										
										<?php if (!$facebook) {} else { ?><li><a href="<?php echo esc_url( $facebook ); ?>" target="_blank"><i class="fa-brands fa-square-facebook"></i></a></li><?php } ?>
										<?php if (!$x) {} else { ?><li><a href="<?php echo esc_url( $x ); ?>" target="_blank"><i class="fa-brands fa-x-twitter"></i></a></li><?php } ?>
										<?php if (!$youtube) {} else { ?><li><a href="<?php echo esc_url( $youtube ); ?>" target="_blank"><i class="fa-brands fa-youtube"></i></a></li><?php } ?>
										<?php if (!$instagram) {} else { ?><li><a href="<?php echo esc_url( $instagram ); ?>" target="_blank"><i class="fa-brands fa-instagram"></i></a></li><?php } ?>
										<?php if (!$linkedin) {} else { ?><li><a href="<?php echo esc_url( $linkedin ); ?>" target="_blank"><i class="fa-brands fa-linkedin"></i></a></li><?php } ?>        
										<?php if (!$tiktok) {} else { ?><li><a href="<?php echo esc_url( $tiktok ); ?>" target="_blank"><i class="fa-brands fa-tiktok"></i></a></li><?php } ?>
										
									</ul>
									
								</div>
								
							</div>
							<?php } ?>
							
						</div>
						
					</div>
				</div>
			</div>
			<!-- /Menú Responsivo -->
		
		</div>

	</header>