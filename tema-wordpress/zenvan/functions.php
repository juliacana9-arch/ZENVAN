<?php
/**
 * ZENVAN Centroamérica — tema a la medida.
 *
 * Todo lo editable vive en el panel:
 *  - ZENVAN → Datos de la empresa: teléfono, WhatsApp, dirección, correo, redes y textos generales.
 *  - Equipos: el catálogo (fotos, galería, especificaciones, PDF).
 *  - Preguntas frecuentes.
 *  - Páginas → (Inicio, Catálogo, Conócenos, Contacto): los textos de cada sección.
 */

defined( 'ABSPATH' ) || exit;

define( 'ZV_VERSION', '1.0.0' );
define( 'ZV_DIR', get_template_directory() );

require ZV_DIR . '/inc/plantilla.php';
require ZV_DIR . '/inc/partes.php';
require ZV_DIR . '/inc/generica.php';
require ZV_DIR . '/inc/datos.php';
require ZV_DIR . '/inc/campos.php';
require ZV_DIR . '/inc/equipos.php';
require ZV_DIR . '/inc/preguntas.php';
require ZV_DIR . '/inc/seo.php';
require ZV_DIR . '/inc/admin.php';
require ZV_DIR . '/inc/instalador.php';

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'zenvan', ZV_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'script', 'style', 'gallery', 'caption', 'search-form' ) );
	add_theme_support( 'responsive-embeds' );
} );

/* ---------- Estilos y scripts ---------- */
add_action( 'wp_enqueue_scripts', function () {
	$ver = function ( $file ) {
		$path = ZV_DIR . '/assets/' . $file;
		return file_exists( $path ) ? (string) filemtime( $path ) : ZV_VERSION;
	};
	$defer = array( 'strategy' => 'defer', 'in_footer' => false );

	wp_enqueue_style( 'zv-fuente', 'https://fonts.googleapis.com/css2?family=Manrope:wght@300..800&display=swap', array(), null );
	wp_enqueue_style( 'zv-estilos', zv_asset( 'css/zenvan.css' ), array(), $ver( 'css/zenvan.css' ) );

	wp_enqueue_script( 'gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', array(), null, $defer );
	wp_enqueue_script( 'gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', array( 'gsap' ), null, $defer );
	$deps = array( 'gsap', 'gsap-scrolltrigger' );
	if ( zv_es_plantilla( 'catalogo' ) ) {
		wp_enqueue_script( 'gsap-flip', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/Flip.min.js', array( 'gsap' ), null, $defer );
		$deps[] = 'gsap-flip';
	}
	wp_enqueue_script( 'zv-comun', zv_asset( 'js/zenvan.js' ), $deps, $ver( 'js/zenvan.js' ), $defer );

	if ( is_front_page() ) {
		wp_enqueue_script( 'zv-inicio', zv_asset( 'js/inicio.js' ), array( 'zv-comun' ), $ver( 'js/inicio.js' ), $defer );
	}
	if ( zv_es_plantilla( 'catalogo' ) ) {
		wp_enqueue_script( 'zv-catalogo', zv_asset( 'js/catalogo.js' ), array( 'zv-comun' ), $ver( 'js/catalogo.js' ), $defer );
	}
	if ( zv_es_plantilla( 'contacto' ) ) {
		wp_enqueue_script( 'zv-contacto', zv_asset( 'js/contacto.js' ), array(), $ver( 'js/contacto.js' ), $defer );
	}

	// El tema no usa bloques: no se cargan sus estilos (página más liviana)
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}, 20 );

// Las páginas genéricas (p. ej. Política de privacidad) sí pueden traer bloques: ahí se devuelven sus estilos
add_action( 'wp_enqueue_scripts', function () {
	if ( is_singular() && ! zv_plantilla_actual() && has_blocks( get_queried_object() ) ) {
		wp_enqueue_style( 'wp-block-library' );
	}
}, 30 );

add_filter( 'wp_resource_hints', function ( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

/* ---------- Limpieza: menos cosas que cargar en cada página ---------- */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
add_filter( 'emoji_svg_url', '__return_false' );

// Español de Guatemala (para Google), sin importar el idioma con que se instaló WordPress
add_filter( 'language_attributes', function ( $attrs, $doctype ) {
	return 'html' === $doctype && ! is_admin() ? 'lang="es-GT"' : $attrs;
}, 10, 2 );

// El mapa del sitio de WordPress no lista autores (no hay blog)
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );
