<!--footer-->
<footer id="footer">
	
	<div class="container-lg" id="content-footer">
	
		<div class="row">
		
			<div class="col-lg-6">
			
				<div class="row-titulo">
					<h2 class="titulo-row"><?php the_field('identidad_nombre', 'options'); ?></h2>
					<div class="borde-hr"></div>
				</div>
			
				<div class="row">
					<div class="col informacion-logo d-flex">
			
						<img class="logo" src="<?php echo esc_url( get_field( 'identidad_logo_blanco', 'options' ) ); ?>" alt="<?php echo esc_attr( get_field( 'identidad_nombre', 'options' ) ); ?>">
						
						<div class="px-5">
							<p><?php the_field('contacto_direccion', 'options'); ?></p>
							<p>Tel: <?php the_field('contacto_telefono', 'options'); ?></p>
						</div> 
					</div>
				</div>
			
			</div>
			
			<div class="col-lg-3 col-6">
			
				<div class="row-titulo">
					<h2 class="titulo-row">Más información</h2>
					<div class="borde-hr"></div>
				</div>
				
				<?php 
					planteles_menu( 'menu-inferior', 'informacion-links clean-list' );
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
			
			<div class="col-lg-3 col-6">
						
				<div class="row-titulo">
					<h2 class="titulo-row">Síguenos en</h2>
					<div class="borde-hr"></div>
				</div>
							
				<ul class="clean-list informacion-links">
				
					<?php if (!$facebook) {} else { ?><li><a href="<?php echo esc_url( $facebook ); ?>" target="_blank"><i class="fa-brands fa-square-facebook"></i> Facebook</a></li><?php } ?>
					<?php if (!$x) {} else { ?><li><a href="<?php echo esc_url( $x ); ?>" target="_blank"><i class="fa-brands fa-x-twitter"></i> X</a></li><?php } ?>
					<?php if (!$youtube) {} else { ?><li><a href="<?php echo esc_url( $youtube ); ?>" target="_blank"><i class="fa-brands fa-youtube"></i> Youtube</a></li><?php } ?>
					<?php if (!$instagram) {} else { ?><li><a href="<?php echo esc_url( $instagram ); ?>" target="_blank"><i class="fa-brands fa-instagram"></i> Instagram</a></li><?php } ?>
					<?php if (!$linkedin) {} else { ?><li><a href="<?php echo esc_url( $linkedin ); ?>" target="_blank"><i class="fa-brands fa-linkedin"></i> LinkedIn</a></li><?php } ?>
					<?php if (!$tiktok) {} else { ?><li><a href="<?php echo esc_url( $tiktok ); ?>" target="_blank"><i class="fa-brands fa-tiktok"></i> Tiktok</a></li><?php } ?>
				
				</ul>
			
			</div>
			
			<?php } ?>
		
		</div>
	
	</div>
	
	<div id="terminos-y-condiciones">
	
		<div class="container-xxl container-lg">
		
			<div class="row d-flex justify-content-center">
				<div class="col-lg-7 text-center mt-2 mb-2 contenido-text">
					Todos los derechos reservados © <?php echo date('Y'); ?> | Gobierno del Estado de Tamaulipas 2022 - 2028 <br>
					<?php echo wp_kses_post( (string) get_field( 'copyright_links', 'options', false ) ); ?>
				</div>
			</div>
		
		</div>
	
	</div>

</footer>
<!--/footer-->
	
<?php // jQuery es el de WordPress (se carga en el <head>, ver functions.php). Las librerías van dentro del tema con versión fija. ?>
<script src="<?php echo planteles_asset( 'vendor/bootstrap-5.3.9/bootstrap.bundle.min.js' ); ?>"></script>
<script src="<?php echo planteles_asset( 'vendor/counterup-2.1.0/jquery.counterup.min.js' ); ?>"></script>
<script src="<?php echo planteles_asset( 'vendor/waypoints-4.0.1/jquery.waypoints.min.js' ); ?>"></script>
<script src="<?php echo planteles_asset( 'vendor/swiper-11.2.10/swiper-bundle.min.js' ); ?>"></script>
<script src="<?php echo planteles_asset( 'vendor/fancybox-5.0.36/fancybox.umd.js' ); ?>"></script>
<script src="<?php echo planteles_asset( 'vendor/sticksy-0.2.0/sticksy.min.js' ); ?>"></script>
<script src="<?php echo planteles_asset( 'js/funciones.js' ); ?>"></script>

<?php wp_footer(); ?>