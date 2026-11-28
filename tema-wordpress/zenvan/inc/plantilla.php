<?php
/**
 * Ayudas para las plantillas: rutas, íconos, enlaces de WhatsApp, títulos por líneas.
 */

defined( 'ABSPATH' ) || exit;

/** URL de un archivo dentro de assets/ del tema. */
function zv_asset( $path ) {
	return get_theme_file_uri( 'assets/' . ltrim( $path, '/' ) );
}

/** Plantillas del tema: clave => archivo. */
function zv_plantillas() {
	return array(
		'catalogo' => 'templates/plantilla-catalogo.php',
		'nosotros' => 'templates/plantilla-nosotros.php',
		'contacto' => 'templates/plantilla-contacto.php',
	);
}

/** Clave de la plantilla de una página ('inicio', 'catalogo', 'nosotros', 'contacto' o ''). */
function zv_plantilla_de( $post_id ) {
	$post_id = (int) $post_id;
	if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
		return '';
	}
	if ( 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) === $post_id ) {
		return 'inicio';
	}
	$file = get_page_template_slug( $post_id );
	$key  = array_search( $file, zv_plantillas(), true );
	return $key ? $key : '';
}

/** Plantilla de la página que se está mostrando. */
function zv_plantilla_actual() {
	if ( is_front_page() && 'page' === get_option( 'show_on_front' ) ) {
		return 'inicio';
	}
	return is_page() ? zv_plantilla_de( get_queried_object_id() ) : '';
}

function zv_es_plantilla( $key ) {
	return zv_plantilla_actual() === $key;
}

/** ID de la página que usa una plantilla (la más antigua publicada). */
function zv_pagina_id( $key ) {
	static $cache = array();
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	if ( 'inicio' === $key ) {
		$id = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;
	} else {
		$plantillas = zv_plantillas();
		$ids        = empty( $plantillas[ $key ] ) ? array() : get_posts( array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'orderby'        => 'ID',
			'order'          => 'ASC',
			'fields'         => 'ids',
			'meta_key'       => '_wp_page_template',
			'meta_value'     => $plantillas[ $key ],
		) );
		$id = $ids ? (int) $ids[0] : 0;
	}
	return $cache[ $key ] = $id;
}

/** URL de una página del tema; si aún no existe, una ruta razonable. */
function zv_url( $key ) {
	if ( 'inicio' === $key ) {
		return home_url( '/' );
	}
	$id = zv_pagina_id( $key );
	return $id ? get_permalink( $id ) : home_url( '/' . $key . '/' );
}

/** Enlace de WhatsApp con mensaje opcional. */
function zv_wa( $mensaje = '' ) {
	$numero = preg_replace( '/\D/', '', zv_dato( 'whatsapp' ) );
	return 'https://wa.me/' . $numero . ( '' !== trim( (string) $mensaje ) ? '?text=' . rawurlencode( $mensaje ) : '' );
}

/** Enlace tel: a partir del teléfono visible. */
function zv_tel() {
	return 'tel:+' . preg_replace( '/\D/', '', zv_dato( 'telefono' ) );
}

/**
 * Texto con formato sencillo: **negrita** y *resaltado* (amarillo en los títulos).
 * Todo lo demás se escapa, así que no se puede romper la página escribiendo HTML.
 */
function zv_inline( $text ) {
	$html = esc_html( (string) $text );
	$html = preg_replace( '/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $html );
	$html = preg_replace( '/\*(.+?)\*/u', '<em>$1</em>', $html );
	return $html;
}

/** Título animado: cada renglón del campo es una línea que sube al aparecer. */
function zv_lineas( $text ) {
	$lineas = array_filter( array_map( 'trim', preg_split( '/\R/u', (string) $text ) ), 'strlen' );
	$out    = array();
	foreach ( $lineas as $linea ) {
		$out[] = '<span class="line"><span>' . zv_inline( $linea ) . '</span></span>';
	}
	return implode( ' ', $out );
}

/** Texto de varios párrafos (una línea en blanco separa párrafos). */
function zv_parrafos( $text, $class = '' ) {
	$bloques = array_filter( array_map( 'trim', preg_split( '/\R{2,}/u', (string) $text ) ), 'strlen' );
	$attr    = $class ? ' class="' . esc_attr( $class ) . '"' : '';
	$out     = '';
	foreach ( $bloques as $b ) {
		$out .= '<p' . $attr . '>' . nl2br( zv_inline( $b ) ) . '</p>';
	}
	return $out;
}

/** Lista de renglones no vacíos. */
function zv_renglones( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/u', (string) $text ) ), 'strlen' ) );
}

/** Íconos SVG del diseño. */
function zv_icono( $nombre, $class = 'icon' ) {
	$paths = array(
		'whatsapp'  => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
		'flecha'    => '<path d="M5 12h14M12 5l7 7-7 7"/>',
		'telefono'  => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
		'ubicacion' => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
		'correo'    => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
		'instagram' => '<rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37zM17.5 6.5h.01"/>',
		'facebook'  => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
		'mas'       => '<path d="M12 5v14M5 12h14"/>',
		'camara'    => '<path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3z"/><circle cx="12" cy="13" r="3"/>',
		'buscar'    => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
	);
	if ( 'tiktok' === $nombre ) {
		return '<svg class="' . esc_attr( $class ) . ' icon-fill" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.53.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>';
	}
	return isset( $paths[ $nombre ] ) ? '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 24 24" aria-hidden="true">' . $paths[ $nombre ] . '</svg>' : '';
}

/** Redes sociales configuradas: [clave => [url, nombre]]. */
function zv_redes() {
	$redes = array();
	foreach ( array( 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok' ) as $k => $nombre ) {
		$url = zv_dato( $k );
		if ( $url ) {
			$redes[ $k ] = array( $url, $nombre );
		}
	}
	return $redes;
}

/** Atributos de un enlace externo. */
function zv_ext() {
	return 'target="_blank" rel="noopener noreferrer"';
}

/**
 * Lista de imágenes de un campo de galería: [ ['id'=>..,'src'=>..,'alt'=>..,'caption'=>..,'w'=>..,'h'=>..], ... ].
 * Si el campo está vacío usa las fotos que trae el tema (carpeta seed/).
 */
function zv_imagenes( $ids, $respaldo = array() ) {
	$out = array();
	foreach ( array_filter( array_map( 'absint', explode( ',', (string) $ids ) ) ) as $id ) {
		$src = wp_get_attachment_image_src( $id, 'full' );
		if ( ! $src ) {
			continue;
		}
		$out[] = array(
			'id'      => $id,
			'src'     => $src[0],
			'w'       => $src[1],
			'h'       => $src[2],
			'alt'     => trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ),
			'caption' => trim( (string) wp_get_attachment_caption( $id ) ),
		);
	}
	if ( ! $out ) {
		foreach ( $respaldo as $r ) {
			$out[] = array_merge( array( 'id' => 0, 'w' => 1080, 'h' => 1350, 'alt' => '', 'caption' => '' ), $r );
		}
	}
	return $out;
}

/** <img> de una imagen de zv_imagenes() con srcset automático cuando viene de la biblioteca. */
function zv_img( $img, $attrs = array() ) {
	$attrs = array_merge( array( 'loading' => 'lazy', 'decoding' => 'async' ), $attrs );
	if ( ! isset( $attrs['alt'] ) ) {
		$attrs['alt'] = $img['alt'] ? $img['alt'] : $img['caption'];
	}
	if ( ! empty( $img['id'] ) ) {
		return wp_get_attachment_image( $img['id'], 'full', false, $attrs );
	}
	$html = '<img src="' . esc_url( $img['src'] ) . '" width="' . (int) $img['w'] . '" height="' . (int) $img['h'] . '"';
	foreach ( $attrs as $k => $v ) {
		$html .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
	}
	return $html . '>';
}
