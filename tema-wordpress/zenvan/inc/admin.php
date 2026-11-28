<?php
/**
 * Panel de WordPress más simple: selector de fotos, accesos directos y sin las secciones que el sitio no usa.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	$pantalla = get_current_screen();
	$nuestra  = $pantalla && (
		in_array( $pantalla->post_type, array( 'zv_equipo', 'zv_pregunta' ), true ) ||
		( 'page' === $pantalla->post_type && zv_plantilla_en_edicion() ) ||
		false !== strpos( $hook, 'zenvan' ) ||
		'dashboard' === $pantalla->id
	);
	if ( ! $nuestra ) {
		return;
	}
	$ver = function ( $file ) {
		return (string) filemtime( ZV_DIR . '/assets/' . $file );
	};
	wp_enqueue_style( 'zv-admin', zv_asset( 'css/admin.css' ), array(), $ver( 'css/admin.css' ) );
	if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		wp_enqueue_media();
		wp_enqueue_script( 'zv-admin', zv_asset( 'js/admin.js' ), array( 'jquery', 'jquery-ui-sortable' ), $ver( 'js/admin.js' ), true );
	}
} );

/* ---------- El sitio no tiene blog ni comentarios: se ocultan para no confundir ---------- */
add_action( 'admin_menu', function () {
	remove_menu_page( 'edit.php' );
	remove_menu_page( 'edit-comments.php' );
}, 99 );

add_action( 'admin_bar_menu', function ( $bar ) {
	$bar->remove_node( 'comments' );
	$bar->remove_node( 'new-post' );
}, 99 );

add_action( 'init', function () {
	remove_post_type_support( 'post', 'comments' );
	remove_post_type_support( 'page', 'comments' );
}, 100 );
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );

/* ---------- Escritorio: accesos directos ---------- */
remove_action( 'welcome_panel', 'wp_welcome_panel' ); // la bienvenida de WordPress habla de bloques y temas que este sitio no usa

add_action( 'wp_dashboard_setup', function () {
	wp_add_dashboard_widget( 'zv_inicio', 'Tu página ZENVAN', function () {
		$enlaces = array(
			array( admin_url( 'edit.php?post_type=zv_equipo' ), 'Equipos del catálogo', 'Agregar, editar o quitar máquinas, fotos y fichas PDF.' ),
			array( admin_url( 'admin.php?page=zenvan' ), 'Datos de la empresa', 'Teléfono, WhatsApp, dirección, correo y redes.' ),
			array( admin_url( 'edit.php?post_type=page' ), 'Textos de las páginas', 'Inicio, Catálogo, Conócenos y Contacto, por secciones.' ),
			array( admin_url( 'edit.php?post_type=zv_pregunta' ), 'Preguntas frecuentes', 'Las preguntas del Inicio.' ),
		);
		echo '<ul class="zv-dash">';
		foreach ( $enlaces as $e ) {
			echo '<li><a href="' . esc_url( $e[0] ) . '"><strong>' . esc_html( $e[1] ) . '</strong><span>' . esc_html( $e[2] ) . '</span></a></li>';
		}
		echo '</ul>';
		echo '<p><a class="button button-primary" href="' . esc_url( home_url( '/' ) ) . '" target="_blank" rel="noopener">Ver la página</a></p>';
	} );
	// Lo coloca primero
	global $wp_meta_boxes;
	$normal = $wp_meta_boxes['dashboard']['normal']['core'] ?? array();
	if ( isset( $normal['zv_inicio'] ) ) {
		$wp_meta_boxes['dashboard']['normal']['core'] = array( 'zv_inicio' => $normal['zv_inicio'] ) + $normal;
	}
	remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );
	remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
} );

/* ---------- Lista de páginas: indica cuál es cada una ---------- */
add_filter( 'display_post_states', function ( $estados, $post ) {
	$nombres = array( 'catalogo' => 'Página del catálogo', 'nosotros' => 'Página Conócenos', 'contacto' => 'Página de contacto' );
	$k       = zv_plantilla_de( $post->ID );
	if ( isset( $nombres[ $k ] ) ) {
		$estados[ 'zv_' . $k ] = $nombres[ $k ];
	}
	return $estados;
}, 10, 2 );
