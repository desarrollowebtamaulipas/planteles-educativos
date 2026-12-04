<?php defined( 'ABSPATH' ) || exit; ?>
<!-- Ubicación -->
<section id="ubicacion" class="seccion">
	<div class="container-lg ubicacion">
	
		<div class="row">
		
			<div class="col-lg-12 row-titulo">
				<h2 class="titulo-row">Ubicación</h2>
				<div class="borde-hr"><hr></div>
			</div>
			
		</div>
			
		<div class="row">
			<div class="col-lg-12">
			
				<div class="google_map">
					<?php echo planteles_html_seguro( get_field( 'contacto_mapa', 'options' ) ); ?>
				</div>
			
			</div>
			
		</div>
	
	</div>
</section>    
<!-- /Ubicación -->