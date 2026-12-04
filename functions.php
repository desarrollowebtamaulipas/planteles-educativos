<?php

// Deshabilitar XML-RPC
	add_filter('xmlrpc_enabled', '__return_false');

// Agregar los Menus Personalizados de WordPress 3.0
	add_theme_support('menus');
	
// Agregar Fotos Destacadas al Post
	add_theme_support('post-thumbnails');
	
// Agregar Tamaños de Imagenes
	add_image_size('prensa', 850, 500, true);
	
// Agregarle la capacidad al Editor de manejar los menús
	function agregar_capacidad_editor_menus() {
		$role = get_role('editor');
		if ($role && !$role->has_cap('edit_theme_options')) {
			$role->add_cap('edit_theme_options');
		}
	}
	add_action('init', 'agregar_capacidad_editor_menus');

	
// Darle formato de cientos a los datos duros
	add_filter('acf/format_value/name=datos_1_dato', 'fix_number', 20, 3);
	add_filter('acf/format_value/name=datos_2_dato', 'fix_number', 20, 3);
	add_filter('acf/format_value/name=datos_3_dato', 'fix_number', 20, 3);
	function fix_number($value, $post_id, $field) {
  		$value = number_format($value);
  		return $value;
	}

// Eliminando CSS adicional del personalizador
	add_action( 'customize_register', 'ft_customize_register' );
	function ft_customize_register( $wp_customize ) {
		$wp_customize->remove_control( 'custom_css' );
	}
	
// Eliminar metatag de Author de Yoast SEO
	add_filter( 'wpseo_meta_author', '__return_false' );
	
// Filtrar resultados por páginas o entrada
	function filter_search_with_get( $query ) {
		if ( !is_admin() && $query->is_main_query() ) {
		if(isset($_GET['buscar']) && $_GET['buscar'] == "pages"){
			$query->set( 'post_type', array('page') );
			$query->set( 'posts_per_page', '20' );
		} elseif(isset($_GET['buscar']) && $_GET['buscar'] == "posts"){
			$query->set( 'post_type', array('post') );
		}
	}
	return $query;
	}
	add_action( 'pre_get_posts', 'filter_search_with_get' );

// Paginación con Bootstrap
	function paginacion_bootstrap($pages = '', $range = 2) {  
		$showitems = ($range * 2) + 1;  
		global $paged;
		if(empty($paged)) $paged = 1;
		if($pages == '') {
			global $wp_query; 
			$pages = $wp_query->max_num_pages;
			if(!$pages) {
				$pages = 1;
			}
		}   
		if(1 != $pages) {
			echo '<nav id="navegation" aria-label="navigation">'; 
			echo '<ul class="pagination justify-content-center">';
			if($paged > 2 && $paged > $range+1 && $showitems < $pages) echo '<li class="page-item"><a class="page-link" href="'.get_pagenum_link(1).'">&laquo; <span class="d-none d-md-inline">Primera</span></a></li>';
			if($paged > 1 && $showitems < $pages) echo '<li><a class="page-link" href="'.get_pagenum_link($paged - 1).'" aria-label="Anterior">&lsaquo;  <span class="d-none d-md-inline">Anterior</span></a></li>';
			for ($i=1; $i <= $pages; $i++) {
				if (1 != $pages &&( !($i >= $paged+$range+1 || $i <= $paged-$range-1) || $pages <= $showitems )) {
					echo ($paged == $i)? '<li class="page-item active" aria-current="page"><span class="page-link">'.$i.'</span></li>':'<li class="page-item"><a class="page-link" href="'.get_pagenum_link($i).'">'.$i.'</a></li>';
				}
			}
			if ($paged < $pages && $showitems < $pages) echo '<li><a class="page-link" href="'.get_pagenum_link($paged + 1).'" aria-label="Siguiente"><span class="d-none d-md-inline">Siguiente</span> &rsaquo;</a></li>';
			if ($paged < $pages-1 &&  $paged+$range-1 < $pages && $showitems < $pages) echo '<li class="page-item"><a class="page-link" href="'.get_pagenum_link($pages).'"><span class="d-none d-md-inline">Última</span> &raquo;</a></li>';
			echo "</ul>";
			echo "</nav>";
		}
	}


// Función para reemplazar la salida de la galería nativa de WordPress con Swiper
	function replace_gallery_with_swiper($output, $attr) {
		// Verificar si la galería está presente en la página
		if (isset($attr['ids'])) {
			// Obtener las imágenes adjuntas a la galería
			$attachment_ids = explode(',', $attr['ids']);
			
			// Iniciar la salida de la galería Swiper
			$gallery_output = '<div class="row-titulo"><h3 class="titulo-row">Galería</h3><div class="borde-hr"><hr></div></div>';
			$gallery_output .= '<div class="swiper swiper-gallery">';
			$gallery_output .= '<div class="swiper-wrapper">';
			
			// Iterar sobre cada imagen adjunta
			foreach ($attachment_ids as $attachment_id) {
				// Obtener la URL y el título de la imagen
				$image_url = wp_get_attachment_image_url($attachment_id, 'prensa');
				$image_full = wp_get_attachment_image_url($attachment_id, 'full');
				$image_title = get_the_title($attachment_id);
				
				// Agregar la imagen a la salida de la galería Swiper
				$gallery_output .= '<div class="swiper-slide">';
				$gallery_output .= '<a href="'. esc_url( $image_full ) .'" data-fancybox="galeria"><img class="img-galeria" src="' . esc_url( $image_url ) . '" alt="' . esc_attr( $image_title ) . '"></a>';
				$gallery_output .= '</div>';
			}
			
			// Cerrar la salida de la galería Swiper
			$gallery_output .= '</div>';
			$gallery_output .= '<div class="swiper-pagination galeria"></div>';
			$gallery_output .= '</div>';
			
			// Devolver la salida de la galería Swiper en lugar de la salida de la galería nativa
			return $gallery_output;
		} else {
			// Si no hay galería, devolver la salida original
			return $output;
		}
	}

// Reemplazar la salida de la galería nativa con Swiper
	add_filter('post_gallery', 'replace_gallery_with_swiper', 10, 2);
	
// Peticiones desde otros dominios (CORS): sólo se aceptan las del propio sitio. Antes se revisaba si el dominio del
// sitio aparecía en cualquier parte del origen, así que «https://plantel.edu.mx.otro-sitio.com» también pasaba, con
// permiso para usar la sesión de quien visitara ese otro sitio. Ahora el dominio tiene que ser exactamente el mismo.
	function planteles_origen_propio( $origen ) {
		$host = wp_parse_url( (string) $origen, PHP_URL_HOST );
		$propio = wp_parse_url( home_url(), PHP_URL_HOST );
		return $host && $propio && strtolower( $host ) === strtolower( $propio );
	}

	add_filter('allowed_http_origins', function($origins) {
		$origin = isset( $_SERVER['HTTP_ORIGIN'] ) ? (string) $_SERVER['HTTP_ORIGIN'] : '';
		return planteles_origen_propio( $origin ) ? array( $origin ) : array();
	}, 10);
	
	add_action('rest_api_init', function() {
		remove_filter('rest_pre_serve_request', 'rest_send_cors_headers');
		
		add_filter('rest_pre_serve_request', function($value) {
			$origin = isset( $_SERVER['HTTP_ORIGIN'] ) ? (string) $_SERVER['HTTP_ORIGIN'] : '';
			if ( planteles_origen_propio( $origin ) ) {
				header( 'Access-Control-Allow-Origin: ' . esc_url_raw( $origin ) );
				header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
				header("Access-Control-Allow-Credentials: true");
				header("Vary: Origin");
			}
			return $value;
		}, 0);
	}, 10);
	
// Actualización por Github
	class PlantelesEducativosThemeUpdater {
		private $theme_slug = 'planteles-educativos-main';
		private $update_url = 'https://raw.githubusercontent.com/desarrollowebtamaulipas/planteles-educativos/refs/heads/main/update.json';
	
		public function __construct() {
			add_filter('site_transient_update_themes', [$this, 'check_for_updates']);
			add_action('upgrader_process_complete', [$this, 'clear_cache'], 10, 2);
		}
	
		public function check_for_updates($transient) {
			if (empty($transient->checked)) {
				return $transient;
			}
	
			$remote = $this->get_remote_info();
			if (!$remote || version_compare($remote['version'], $transient->checked[$this->theme_slug], '<=')) {
				return $transient;
			}
	
			$transient->response[$this->theme_slug] = [
				'theme'       => $this->theme_slug,
				'new_version' => $remote['version'],
				'url'         => $remote['download_url'],
				'package'     => $remote['download_url'],
			];
	
			return $transient;
		}
	
		public function clear_cache($upgrader, $options) {
			if ($options['action'] === 'update' && $options['type'] === 'theme') {
				delete_transient($this->theme_slug . '_update_info');
			}
		}
	
		private function get_remote_info() {
			$remote = get_transient($this->theme_slug . '_update_info');
			if ($remote === false) {
				$response = wp_remote_get($this->update_url, ['timeout' => 10]);
				if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
					return false;
				}
	
				$remote = json_decode(wp_remote_retrieve_body($response), true);
				set_transient($this->theme_slug . '_update_info', $remote, 12 * HOUR_IN_SECONDS);
			}
	
			return $remote;
		}
	}
	
	new PlantelesEducativosThemeUpdater();

// Ubicaciones de los menús: en Apariencia → Menús → Gestionar ubicaciones se elige qué menú va en cada lugar.
	function planteles_ubicaciones_de_menu() {
		register_nav_menus( array(
			'menu-principal'  => 'Menú Principal (barra de color del encabezado y menú del celular)',
			'menu-secundario' => 'Menú Secundario (barra oscura: Gobierno de Tamaulipas, Servicios en línea)',
			'menu-inferior'   => 'Menú Inferior (pie de página, «Más información»)',
		) );
	}
	add_action( 'after_setup_theme', 'planteles_ubicaciones_de_menu' );

// Pinta el menú asignado a una ubicación (Apariencia → Menús → Gestionar ubicaciones), sin importar cómo se llame.
// Antes el tema buscaba el menú por nombre («menu-principal», etc.) y la ubicación no contaba. Mientras una ubicación
// no tenga menú asignado, se sigue usando el menú con ese nombre, para que ningún sitio cambie al actualizar.
	function planteles_menu( $ubicacion, $clase ) {
		$args = array( 'theme_location' => $ubicacion, 'menu_class' => $clase );
		if ( ! has_nav_menu( $ubicacion ) && wp_get_nav_menu_object( $ubicacion ) ) $args['menu'] = $ubicacion;
		wp_nav_menu( $args );
	}

// HTML de campos que llenan los usuarios (mapa, convocatorias, CTA): se deja el HTML de una
// entrada normal más el iframe del mapa o del PDF, y se quitan scripts y atributos de eventos.
	function planteles_html_seguro( $html ) {
		$permitido = wp_kses_allowed_html( 'post' );
		$permitido['iframe'] = array(
			'src' => true, 'width' => true, 'height' => true, 'style' => true, 'title' => true, 'class' => true,
			'loading' => true, 'allowfullscreen' => true, 'referrerpolicy' => true, 'frameborder' => true, 'allow' => true,
		);
		return wp_kses( (string) $html, $permitido );
	}

// ── Carga de archivos ────────────────────────────────────────────────

// Dirección de un archivo de assets/ con la versión del tema, para que el navegador tome el nuevo al actualizar.
	function planteles_asset( $ruta, $version = true ) {
		$url = get_template_directory_uri() . '/assets/' . $ruta;
		if ( $version ) $url = add_query_arg( 'ver', wp_get_theme( get_template() )->get( 'Version' ), $url );
		return esc_url( $url );
	}

// El título de cada página lo pone WordPress (y Yoast SEO), en lugar de repetir el nombre del sitio en todas.
	add_theme_support( 'title-tag' );

	add_action( 'wp_enqueue_scripts', function () {
		// jQuery: el de WordPress, en el <head>. Antes el tema cargaba además jQuery 1.11.3 (2015) desde un CDN.
		wp_enqueue_script( 'jquery' );

		// Contact Form 7 y el captcha de Cloudflare (Turnstile) sólo en las páginas que tienen un formulario.
		$post = get_post();
		$con_formulario = is_singular() && $post && has_shortcode( $post->post_content, 'contact-form-7' );
		if ( ! $con_formulario ) {
			wp_dequeue_script( 'contact-form-7' );
			wp_dequeue_script( 'swv' );
			wp_dequeue_style( 'contact-form-7' );
			wp_dequeue_script( 'cloudflare-turnstile' );
			wp_dequeue_script( 'wpcf7-recaptcha' );
			wp_dequeue_script( 'google-recaptcha' );
		}

		// Font Awesome lo carga el plugin Font Awesome (activo en la red). Si algún día se desactiva, el tema carga
		// su versión de respaldo desde cdnjs, con verificación de integridad.
		if ( ! wp_style_is( 'font-awesome-official', 'enqueued' ) && ! wp_script_is( 'font-awesome-official', 'enqueued' ) ) {
			wp_enqueue_style( 'planteles-font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css', array(), null );
		}
	}, 100 );

	add_filter( 'style_loader_tag', function ( $tag, $handle ) {
		if ( $handle === 'planteles-font-awesome' ) {
			$tag = str_replace( ' href=', ' integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" href=', $tag );
		}
		return $tag;
	}, 10, 2 );

// Botones de «Compartir». Antes los ponía el plugin AddToAny, que cargaba un script de static.addtoany.com
// en cada página y tomaba los iconos de tamaulipas.gob.mx. Ahora son enlaces directos a cada red, con los mismos
// iconos guardados en el tema (assets/img/icons) y sin ningún script externo. Messenger sólo se ofrece en celulares,
// porque en computadora Facebook pide una aplicación registrada para compartir por Messenger.
	function planteles_compartir() {
		$url   = rawurlencode( get_permalink() );
		$texto = rawurlencode( html_entity_decode( get_the_title(), ENT_QUOTES, 'UTF-8' ) );
		$redes = array(
			'facebook'           => array( 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $url ),
			'whatsapp'           => array( 'WhatsApp', 'https://api.whatsapp.com/send?text=' . $texto . '%20' . $url ),
			'x'                  => array( 'X', 'https://x.com/intent/tweet?url=' . $url . '&text=' . $texto ),
			'linkedin'           => array( 'LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url ),
			'facebook_messenger' => array( 'Messenger', 'fb-messenger://share/?link=' . $url ),
			'telegram'           => array( 'Telegram', 'https://t.me/share/url?url=' . $url . '&text=' . $texto ),
		);
		echo '<div class="compartir-redes">';
		foreach ( $redes as $red => $datos ) {
			$clase = 'compartir-' . $red . ( $red === 'facebook_messenger' ? ' d-lg-none' : '' );
			$href  = esc_url( $datos[1], array( 'https', 'fb-messenger' ) );
			echo '<a class="' . esc_attr( $clase ) . '" href="' . $href . '" title="' . esc_attr( $datos[0] ) . '" target="_blank" rel="nofollow noopener noreferrer">'
				. '<img src="' . planteles_asset( 'img/icons/' . $red . '.svg', false ) . '" width="20" height="20" alt="' . esc_attr( $datos[0] ) . '"></a>';
		}
		echo '</div>';
	}

// ── Seguridad ───────────────────────────────────────────────────────

// Cabeceras de seguridad en las páginas públicas (el escritorio ya tiene las suyas):
// - nosniff: el navegador no interpreta un archivo como otro tipo (por ejemplo, una imagen como script);
// - SAMEORIGIN: otros sitios no pueden mostrar éste dentro de un marco para engañar a quien lo visita;
// - Referrer-Policy: a otros sitios sólo se les dice de qué dominio viene la visita, no la dirección completa;
// - Permissions-Policy: la página no puede pedir cámara, micrófono, ubicación, pagos ni USB (no los usa).
	add_filter( 'wp_headers', function ( $cabeceras ) {
		$cabeceras['X-Content-Type-Options'] = 'nosniff';
		$cabeceras['X-Frame-Options']        = 'SAMEORIGIN';
		$cabeceras['Referrer-Policy']        = 'strict-origin-when-cross-origin';
		$cabeceras['Permissions-Policy']     = 'camera=(), microphone=(), geolocation=(), payment=(), usb=()';
		return $cabeceras;
	} );

// Nombres de usuario: no se publican para quien no ha iniciado sesión. Con el usuario, adivinar una contraseña es
// la mitad del trabajo.
// - La lista de usuarios de la API (/wp-json/wp/v2/users) sólo responde con sesión iniciada.
	add_filter( 'rest_endpoints', function ( $rutas ) {
		if ( ! is_user_logged_in() ) {
			foreach ( array_keys( $rutas ) as $ruta ) {
				if ( strpos( $ruta, '/wp/v2/users' ) === 0 ) unset( $rutas[ $ruta ] );
			}
		}
		return $rutas;
	} );
// - Las páginas de autor (/author/usuario/ y ?author=1) dan «Página no encontrada».
	add_filter( 'redirect_canonical', function ( $destino ) {
		return ( isset( $_GET['author'] ) && ! is_user_logged_in() ) ? false : $destino;
	} );
	add_action( 'template_redirect', function () {
		if ( is_author() && ! is_user_logged_in() ) {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
			nocache_headers();
		}
	}, 1 );
// - Los mapas del sitio no listan autores (el de WordPress y el de Yoast).
	add_filter( 'wp_sitemaps_add_provider', function ( $proveedor, $nombre ) {
		return $nombre === 'users' ? false : $proveedor;
	}, 10, 2 );
	add_filter( 'wpseo_sitemap_exclude_author', '__return_empty_array' );
// - Las notas ya no publican el nombre de quien las capturó: ni en los datos para Google (Yoast), ni en «Escrito
//   por» al compartir en Slack/Teams, ni en la ficha que usan otros sitios para incrustarlas (oEmbed).
	add_filter( 'wpseo_schema_needs_author', '__return_false' );
	add_filter( 'wpseo_schema_article', function ( $datos ) {
		unset( $datos['author'] );
		return $datos;
	} );
	add_filter( 'wpseo_enhanced_slack_data', function ( $datos ) {
		unset( $datos[ __( 'Written by', 'wordpress-seo' ) ] );
		return $datos;
	} );
	add_filter( 'oembed_response_data', function ( $datos ) {
		unset( $datos['author_name'], $datos['author_url'] );
		return $datos;
	} );

// Google Analytics (Site Kit): su script pesa unos 180 KB y se descargaba al mismo tiempo que la página. Ahora se
// pide 1.5 segundos después de que la página terminó de cargar. No se pierden datos: Site Kit deja anotada la visita
// en una fila (dataLayer) y el script la envía en cuanto llega.
	add_filter( 'script_loader_tag', function ( $etiqueta, $handle, $src ) {
		if ( $handle !== 'google_gtagjs' || ! $src ) return $etiqueta;
		$cargador = '<script id="google_gtagjs-js">(function(){var c=function(){var s=document.createElement("script");s.async=true;s.src='
			. wp_json_encode( $src ) . ';document.head.appendChild(s);};var l=function(){setTimeout(c,1500);};'
			. 'if(document.readyState==="complete"){l();}else{window.addEventListener("load",l);}})();</script>';
		return preg_replace( '#<script[^>]*\bid=[\'"]google_gtagjs-js[\'"][^>]*></script>#', $cargador, $etiqueta, 1 );
	}, 30, 3 );

// Emojis: los navegadores actuales ya los muestran; WordPress agregaba un script y estilos en cada página.
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );

// Imágenes de la portada (imagen de portada, avisos, sitios de interés): atributos para que el navegador baje el
// tamaño que necesita (srcset/sizes), reserve el espacio (width/height) y deje para después las que no se ven
// al abrir la página (loading="lazy"). $primera: la imagen principal, que se pide con prioridad.
	function planteles_img_attrs( $post_id, $sizes, $primera = false ) {
		$id = get_post_thumbnail_id( $post_id );
		$attrs = '';
		if ( $id ) {
			$meta = wp_get_attachment_metadata( $id );
			if ( ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ) {
				$attrs .= ' width="' . (int) $meta['width'] . '" height="' . (int) $meta['height'] . '"';
			}
			$srcset = wp_get_attachment_image_srcset( $id, 'full' );
			if ( $srcset ) $attrs .= ' srcset="' . esc_attr( $srcset ) . '" sizes="' . esc_attr( $sizes ) . '"';
		}
		$attrs .= $primera ? ' fetchpriority="high"' : ' loading="lazy"';
		return $attrs . ' decoding="async"';
	}

?>