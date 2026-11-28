<?php
/**
 * Preguntas frecuentes del Inicio (también se envían a Google como FAQ).
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'zv_pregunta', array(
		'labels'              => array(
			'name'               => 'Preguntas frecuentes',
			'singular_name'      => 'Pregunta',
			'menu_name'          => 'Preguntas frecuentes',
			'all_items'          => 'Todas las preguntas',
			'add_new'            => 'Agregar pregunta',
			'add_new_item'       => 'Agregar pregunta',
			'edit_item'          => 'Editar pregunta',
			'search_items'       => 'Buscar preguntas',
			'not_found'          => 'No hay preguntas',
			'not_found_in_trash' => 'No hay preguntas en la papelera',
			'item_updated'       => 'Pregunta actualizada.',
			'item_published'     => 'Pregunta publicada.',
		),
		'public'              => false,
		'show_ui'             => true,
		'show_in_rest'        => false,
		'menu_position'       => 5,
		'menu_icon'           => 'dashicons-editor-help',
		'supports'            => array( 'title', 'editor', 'page-attributes' ),
		'rewrite'             => false,
		'exclude_from_search' => true,
	) );
} );

add_filter( 'enter_title_here', function ( $texto, $post ) {
	if ( 'zv_pregunta' === $post->post_type ) {
		return 'Escribe la pregunta';
	}
	if ( 'zv_equipo' === $post->post_type ) {
		return 'Nombre del equipo (ej.: Excavadora ZE230C LC-9)';
	}
	return $texto;
}, 10, 2 );

add_action( 'edit_form_after_title', function ( $post ) {
	if ( 'zv_pregunta' === $post->post_type ) {
		echo '<p class="zv-note" style="margin-top:16px">Escribe la respuesta abajo. El número de «Orden» (a la derecha) decide la posición: el menor va primero.</p>';
	}
} );

add_filter( 'manage_zv_pregunta_posts_columns', function ( $cols ) {
	unset( $cols['date'] );
	$cols['title']    = 'Pregunta';
	$cols['zv_orden'] = 'Orden';
	return $cols;
} );
add_action( 'manage_zv_pregunta_posts_custom_column', function ( $col, $post_id ) {
	if ( 'zv_orden' === $col ) {
		echo (int) get_post_field( 'menu_order', $post_id );
	}
}, 10, 2 );
add_filter( 'edit_zv_pregunta_per_page', function ( $n ) {
	return max( (int) $n, 100 );
} );
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && 'zv_pregunta' === $q->get( 'post_type' ) && ! $q->get( 'orderby' ) ) {
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'ID' => 'ASC' ) );
	}
} );

/** Preguntas publicadas: [ ['pregunta' => '', 'respuesta' => html], ... ]. */
function zv_preguntas() {
	$posts = get_posts( array(
		'post_type'      => 'zv_pregunta',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ),
		'no_found_rows'  => true,
	) );
	$out = array();
	foreach ( $posts as $p ) {
		$out[] = array(
			'pregunta'  => $p->post_title,
			'respuesta' => wpautop( wp_kses_post( $p->post_content ) ),
		);
	}
	return $out;
}
