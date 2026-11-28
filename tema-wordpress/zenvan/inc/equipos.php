<?php
/**
 * Equipos del catálogo: tipo de contenido «Equipos», categorías (los botones de filtro) y su ficha.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'zv_equipo', array(
		'labels'              => array(
			'name'                  => 'Equipos',
			'singular_name'         => 'Equipo',
			'menu_name'             => 'Equipos',
			'all_items'             => 'Todos los equipos',
			'add_new'               => 'Agregar equipo',
			'add_new_item'          => 'Agregar equipo',
			'edit_item'             => 'Editar equipo',
			'new_item'              => 'Nuevo equipo',
			'search_items'          => 'Buscar equipos',
			'not_found'             => 'No hay equipos',
			'not_found_in_trash'    => 'No hay equipos en la papelera',
			'featured_image'        => 'Foto de la tarjeta',
			'set_featured_image'    => 'Elegir foto de la tarjeta',
			'remove_featured_image' => 'Quitar foto de la tarjeta',
			'use_featured_image'    => 'Usar como foto de la tarjeta',
			'item_updated'          => 'Equipo actualizado.',
			'item_published'        => 'Equipo publicado.',
		),
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_rest'        => false,
		'menu_position'       => 4,
		'menu_icon'           => 'dashicons-car',
		'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
		'hierarchical'        => false,
		'has_archive'         => false,
		'rewrite'             => false,
		'exclude_from_search' => true,
	) );

	register_taxonomy( 'zv_categoria', 'zv_equipo', array(
		'labels'            => array(
			'name'          => 'Categorías',
			'singular_name' => 'Categoría',
			'menu_name'     => 'Categorías',
			'all_items'     => 'Todas las categorías',
			'edit_item'     => 'Editar categoría',
			'add_new_item'  => 'Agregar categoría',
			'new_item_name' => 'Nombre de la categoría',
			'search_items'  => 'Buscar categorías',
			'not_found'     => 'No hay categorías',
			'back_to_items' => '← Volver a las categorías',
		),
		'public'            => false,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_rest'      => false,
		'hierarchical'      => true, // así se elige con casillas en la ficha del equipo
		'rewrite'           => false,
	) );
} );

/** Marcas disponibles. */
function zv_marcas() {
	return array( 'zenvan' => 'ZENVAN', 'gript' => 'GRIPT' );
}

/* ---------- Ficha del equipo en el panel ---------- */

function zv_equipo_campos() {
	return array(
		'marca'      => array( 'Marca', 'marca', '' ),
		'descripcion' => array( 'Descripción', 'textarea', 'Unas 2 o 3 líneas: para qué sirve el equipo. Aparece en la ficha y en Google.' ),
		'datos'      => array( 'Datos clave de la tarjeta', 'textarea', 'Hasta 3, uno por renglón (ej.: Motor Cummins). Son las etiquetas pequeñas de la tarjeta.' ),
		'specs'      => array( 'Especificaciones', 'textarea', 'Una por renglón, con dos puntos entre el nombre y el valor. Ejemplo:  Potencia: 133 kW' ),
		'caract'     => array( 'Características', 'textarea', 'Una por renglón. Aparecen con una palomita en la ficha.' ),
		'galeria'    => array( 'Galería de fotos', 'galeria', 'Las fotos que se ven al abrir el equipo (pasan solas y se pueden acercar con la lupa). Arrástralas para cambiar el orden. Ideal: horizontales 4:3, de 1080 × 810 px.' ),
		'pdf'        => array( 'Ficha técnica (PDF)', 'pdf', 'Opcional. Aparece como «Documentos» en la ficha.' ),
		'nota'       => array( 'Nota', 'text', 'Opcional. Ej.: Imagen referencial. Si la dejas vacía se usa la nota general.' ),
		'renta'      => array( 'Disponible también en renta', 'check', 'Muestra la etiqueta «Venta y renta».' ),
		'garantia'   => array( 'Tiene garantía', 'check', 'Muestra el texto de garantía (se edita en ZENVAN → Datos de la empresa).' ),
		'destacado'  => array( 'Mostrar en el Inicio', 'check', 'Aparece en «Equipos destacados» de la página de Inicio (se recomiendan 4).' ),
	);
}

add_action( 'add_meta_boxes_zv_equipo', function () {
	add_meta_box( 'zv_ficha', 'Ficha del equipo', 'zv_ficha_html', 'zv_equipo', 'normal', 'high' );
	add_meta_box( 'zv_ayuda_equipo', 'Consejos', function () {
		echo '<ul class="zv-tips"><li><strong>Foto de la tarjeta:</strong> horizontal 4:3 (ideal 800 × 600 px), con la máquina centrada.</li>';
		echo '<li><strong>Orden:</strong> en «Atributos», el número menor aparece primero en el catálogo.</li>';
		echo '<li>Para ocultar un equipo sin borrarlo, cámbialo a <strong>Borrador</strong>.</li></ul>';
	}, 'zv_equipo', 'side', 'low' );
} );

function zv_ficha_html( $post ) {
	wp_nonce_field( 'zv_guardar_equipo', 'zv_equipo_nonce' );
	echo '<div class="zv-fields">';
	foreach ( zv_equipo_campos() as $clave => $c ) {
		$valor = (string) get_post_meta( $post->ID, '_zv_' . $clave, true );
		$id    = 'zv-eq-' . $clave;
		$name  = 'zv_eq[' . $clave . ']';
		echo '<div class="zv-field zv-field--' . esc_attr( $c[1] ) . '">';
		if ( 'check' === $c[1] ) {
			echo '<label class="zv-check"><input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="1"' . checked( $valor, '1', false ) . '> ' . esc_html( $c[0] ) . '</label>';
			echo '<p class="zv-help">' . esc_html( $c[2] ) . '</p></div>';
			continue;
		}
		echo '<label for="' . esc_attr( $id ) . '">' . esc_html( $c[0] ) . '</label>';
		switch ( $c[1] ) {
			case 'marca':
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
				foreach ( zv_marcas() as $k => $t ) {
					echo '<option value="' . esc_attr( $k ) . '"' . selected( $valor ? $valor : 'zenvan', $k, false ) . '>' . esc_html( $t ) . '</option>';
				}
				echo '</select>';
				break;
			case 'textarea':
				$filas = 'specs' === $clave || 'caract' === $clave ? 8 : ( 'datos' === $clave ? 3 : 4 );
				echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="' . (int) $filas . '">' . esc_textarea( $valor ) . '</textarea>';
				break;
			case 'galeria':
				zv_galeria_html( $name, $id, $valor );
				break;
			case 'pdf':
				$archivo = $valor ? get_attached_file( (int) $valor ) : '';
				echo '<div class="zv-file">';
				echo '<input type="hidden" class="zv-file-input" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $valor ) . '">';
				echo '<span class="zv-file-name">' . esc_html( $archivo ? basename( $archivo ) : 'Sin PDF' ) . '</span> ';
				echo '<button type="button" class="button zv-file-pick">Elegir PDF</button> ';
				echo '<button type="button" class="button-link zv-file-clear"' . ( $valor ? '' : ' hidden' ) . '>Quitar</button>';
				echo '</div>';
				break;
			default:
				echo '<input type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $valor ) . '">';
		}
		echo '<p class="zv-help">' . esc_html( $c[2] ) . '</p></div>';
	}
	echo '</div>';
}

add_action( 'save_post_zv_equipo', function ( $post_id ) {
	if ( ! isset( $_POST['zv_equipo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zv_equipo_nonce'] ) ), 'zv_guardar_equipo' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$entrada = isset( $_POST['zv_eq'] ) && is_array( $_POST['zv_eq'] ) ? wp_unslash( $_POST['zv_eq'] ) : array(); // phpcs:ignore -- se limpia abajo
	foreach ( zv_equipo_campos() as $clave => $c ) {
		$v = isset( $entrada[ $clave ] ) && is_string( $entrada[ $clave ] ) ? $entrada[ $clave ] : '';
		switch ( $c[1] ) {
			case 'marca':
				$v = array_key_exists( $v, zv_marcas() ) ? $v : 'zenvan';
				break;
			case 'textarea':
				$v = sanitize_textarea_field( $v );
				break;
			case 'galeria':
				$v = implode( ',', array_filter( array_map( 'absint', explode( ',', $v ) ) ) );
				break;
			case 'pdf':
				$v = absint( $v ) ? (string) absint( $v ) : '';
				break;
			case 'check':
				$v = '1' === $v ? '1' : '';
				break;
			default:
				$v = sanitize_text_field( $v );
		}
		update_post_meta( $post_id, '_zv_' . $clave, $v );
	}
} );

/* ---------- Columnas de la lista de equipos ---------- */
add_filter( 'manage_zv_equipo_posts_columns', function ( $cols ) {
	$nuevas = array( 'cb' => $cols['cb'], 'zv_foto' => 'Foto', 'title' => 'Equipo', 'zv_marca' => 'Marca' );
	foreach ( $cols as $k => $v ) {
		if ( ! isset( $nuevas[ $k ] ) && 'date' !== $k ) {
			$nuevas[ $k ] = $v;
		}
	}
	$nuevas['zv_inicio'] = 'En el Inicio';
	$nuevas['zv_orden']  = 'Orden';
	return $nuevas;
} );

add_action( 'manage_zv_equipo_posts_custom_column', function ( $col, $post_id ) {
	switch ( $col ) {
		case 'zv_foto':
			echo get_the_post_thumbnail( $post_id, array( 72, 54 ), array( 'style' => 'width:72px;height:54px;object-fit:cover;border-radius:6px' ) );
			break;
		case 'zv_marca':
			$m = get_post_meta( $post_id, '_zv_marca', true );
			echo esc_html( zv_marcas()[ $m ] ?? '' );
			break;
		case 'zv_inicio':
			echo get_post_meta( $post_id, '_zv_destacado', true ) ? '✓' : '—';
			break;
		case 'zv_orden':
			echo (int) get_post_field( 'menu_order', $post_id );
			break;
	}
}, 10, 2 );

add_filter( 'manage_edit-zv_equipo_sortable_columns', function ( $cols ) {
	$cols['zv_orden'] = 'menu_order';
	return $cols;
} );

// Todos los equipos en una sola página de la lista
add_filter( 'edit_zv_equipo_per_page', function ( $n ) {
	return max( (int) $n, 100 );
} );

// La lista del panel sigue el mismo orden que el catálogo
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && 'zv_equipo' === $q->get( 'post_type' ) && ! $q->get( 'orderby' ) ) {
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
	}
} );

/* ---------- Orden de las categorías (botones de filtro) ---------- */
add_action( 'zv_categoria_add_form_fields', function () {
	echo '<div class="form-field"><label for="zv-orden">Orden</label><input type="number" id="zv-orden" name="zv_orden" value="0"><p>El número menor aparece primero en los botones del catálogo.</p></div>';
} );
add_action( 'zv_categoria_edit_form_fields', function ( $term ) {
	$orden = (int) get_term_meta( $term->term_id, 'zv_orden', true );
	echo '<tr class="form-field"><th scope="row"><label for="zv-orden">Orden</label></th><td><input type="number" id="zv-orden" name="zv_orden" value="' . (int) $orden . '"><p class="description">El número menor aparece primero en los botones del catálogo.</p></td></tr>';
} );
$zv_guardar_orden = function ( $term_id ) {
	if ( isset( $_POST['zv_orden'] ) && current_user_can( 'manage_categories' ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- WordPress ya verificó el formulario de categorías
		update_term_meta( $term_id, 'zv_orden', (int) $_POST['zv_orden'] );
	}
};
add_action( 'created_zv_categoria', $zv_guardar_orden );
add_action( 'edited_zv_categoria', $zv_guardar_orden );

/** Categorías con equipos publicados, en su orden. */
function zv_categorias() {
	$terms = get_terms( array( 'taxonomy' => 'zv_categoria', 'hide_empty' => true ) );
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	usort( $terms, function ( $a, $b ) {
		$oa = (int) get_term_meta( $a->term_id, 'zv_orden', true );
		$ob = (int) get_term_meta( $b->term_id, 'zv_orden', true );
		return $oa === $ob ? strcasecmp( $a->name, $b->name ) : $oa - $ob;
	} );
	return $terms;
}

/* ---------- Datos de los equipos para las plantillas ---------- */

/** Equipos publicados en orden. $solo_destacados para el Inicio. */
function zv_equipos( $solo_destacados = false ) {
	$args = array(
		'post_type'      => 'zv_equipo',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'no_found_rows'  => true,
	);
	if ( $solo_destacados ) {
		$args['meta_key']   = '_zv_destacado';
		$args['meta_value'] = '1';
	}
	return array_map( 'zv_equipo', get_posts( $args ) );
}

/** Todo lo de un equipo en un arreglo listo para usar. */
function zv_equipo( $post ) {
	$post   = get_post( $post );
	$m      = function ( $k ) use ( $post ) {
		return (string) get_post_meta( $post->ID, '_zv_' . $k, true );
	};
	$marca  = $m( 'marca' ) ? $m( 'marca' ) : 'zenvan';
	$terms  = get_the_terms( $post, 'zv_categoria' );
	$cat    = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
	$specs  = array();
	foreach ( zv_renglones( $m( 'specs' ) ) as $linea ) {
		$partes  = array_map( 'trim', explode( ':', $linea, 2 ) );
		$specs[] = array( $partes[0], isset( $partes[1] ) ? $partes[1] : '' );
	}
	$galeria = array();
	foreach ( zv_imagenes( $m( 'galeria' ) ) as $img ) {
		$galeria[] = $img['src'];
	}
	$foto_id = (int) get_post_thumbnail_id( $post );
	if ( ! $galeria && $foto_id ) {
		$galeria[] = wp_get_attachment_image_url( $foto_id, 'full' );
	}
	$pdf_id = absint( $m( 'pdf' ) );
	$pdf    = $pdf_id ? wp_get_attachment_url( $pdf_id ) : '';
	$peso   = '';
	if ( $pdf_id ) {
		$archivo = get_attached_file( $pdf_id );
		$peso    = $archivo && file_exists( $archivo ) ? size_format( filesize( $archivo ), 0 ) : '';
	}
	return array(
		'post'     => $post,
		'id'       => $post->post_name ? $post->post_name : 'equipo-' . $post->ID,
		'name'     => $post->post_title, // sin los cambios tipográficos de WordPress (6x4 no se vuelve 6×4)
		'brand'    => zv_marcas()[ $marca ] ?? 'ZENVAN',
		'brandKey' => $marca,
		'cat'      => $cat ? $cat->name : '',
		'catSlug'  => $cat ? $cat->slug : '',
		'desc'     => $m( 'descripcion' ),
		'datos'    => array_slice( zv_renglones( $m( 'datos' ) ), 0, 3 ),
		'specs'    => $specs,
		'features' => zv_renglones( $m( 'caract' ) ),
		'rent'     => '1' === $m( 'renta' ),
		'warranty' => '1' === $m( 'garantia' ),
		'note'     => $m( 'nota' ),
		'pdf'      => $pdf,
		'pdfSize'  => $peso,
		'gallery'  => $galeria,
		'foto'     => $foto_id,
	);
}

/** Texto en minúsculas y sin acentos para el buscador del catálogo. */
function zv_busqueda( $e ) {
	$partes = array_merge(
		array( $e['name'], $e['brand'], $e['cat'], $e['desc'] ),
		$e['datos'],
		wp_list_pluck( $e['specs'], 1 )
	);
	return mb_strtolower( remove_accents( implode( ' ', array_filter( $partes ) ) ) );
}

/** Tarjeta de un equipo (catálogo e Inicio). */
function zv_tarjeta( $e, $en_inicio = false ) {
	$n       = count( $e['gallery'] );
	$titulo  = $en_inicio ? 'h3' : 'h2';
	$meta    = esc_html( $e['cat'] ) . ( $e['pdf'] ? ' · Ficha PDF' : '' );
	$foto    = $e['foto']
		? wp_get_attachment_image( $e['foto'], 'full', false, array(
			'alt'      => $e['name'] . ' ' . $e['brand'],
			'loading'  => 'lazy',
			'decoding' => 'async',
			'sizes'    => '(max-width: 640px) 92vw, (max-width: 1100px) 46vw, 400px',
		) )
		: '<img src="' . esc_url( zv_asset( 'img/logo-zenvan.png' ) ) . '" alt="" width="640" height="113" loading="lazy" style="object-fit:contain;padding:18%">';
	$abrir   = $en_inicio
		? '<a class="pc-open" href="' . esc_url( zv_url( 'catalogo' ) . '#' . $e['id'] ) . '">Ver detalles ' . zv_icono( 'flecha' ) . '</a>'
		: '<button class="pc-open" type="button" data-open="' . esc_attr( $e['id'] ) . '" aria-haspopup="dialog">Ver detalles ' . zv_icono( 'flecha' ) . '</button>';
	$attrs   = $en_inicio ? '' : ' id="' . esc_attr( $e['id'] ) . '" data-brand="' . esc_attr( $e['brandKey'] ) . '" data-cat="' . esc_attr( $e['catSlug'] ) . '" data-search="' . esc_attr( zv_busqueda( $e ) ) . '"';
	ob_start();
	?>
	<li class="pc reveal"<?php echo $attrs; // phpcs:ignore -- ya escapado ?>>
		<div class="pc-in">
			<div class="pc-media">
				<?php echo $foto; // phpcs:ignore -- generado por WordPress ?>
				<span class="pc-brand pc-brand--<?php echo esc_attr( $e['brandKey'] ); ?>"><?php echo esc_html( $e['brand'] ); ?></span><?php if ( $e['rent'] ) : ?><span class="pc-badge">Venta y renta</span><?php endif; ?><?php if ( $n > 1 ) : ?><span class="pc-photos" aria-label="<?php echo (int) $n; ?> fotos"><?php echo zv_icono( 'camara' ); // phpcs:ignore ?><?php echo (int) $n; ?></span><?php endif; ?>
			</div>
			<div class="pc-body">
				<<?php echo $titulo; ?> class="pc-name"><?php echo esc_html( $e['name'] ); ?></<?php echo $titulo; ?>>
				<p class="pc-cat"><?php echo $meta; // phpcs:ignore -- ya escapado ?></p>
				<?php if ( $e['datos'] ) : ?>
					<ul class="pc-chips" aria-label="Datos clave"><?php foreach ( $e['datos'] as $d ) : ?><li><?php echo esc_html( $d ); ?></li><?php endforeach; ?></ul>
				<?php endif; ?>
				<div class="pc-foot"><?php echo $abrir; // phpcs:ignore -- ya escapado ?></div>
			</div>
		</div>
	</li>
	<?php
	return ob_get_clean();
}
