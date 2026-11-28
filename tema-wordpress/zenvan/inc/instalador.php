<?php
/**
 * ZENVAN → Instalar contenido: crea las páginas, sube las fotos a la biblioteca de medios y carga los equipos
 * y las preguntas del diseño. Se hace por partes pequeñas (con barra de progreso) para que funcione en cualquier
 * hosting. Se puede repetir sin duplicar nada: lo que ya existe se salta.
 */

defined( 'ABSPATH' ) || exit;

const ZV_LOTE = 3; // archivos por paso

function zv_seed() {
	static $data = null;
	if ( null === $data ) {
		$file = ZV_DIR . '/seed/datos.json';
		$data = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array();
		$data = is_array( $data ) ? $data : array();
	}
	return $data;
}

/** Todos los archivos a subir: [ruta relativa => [título, texto alternativo, leyenda]]. */
function zv_seed_medios() {
	$s     = zv_seed();
	$out   = array();
	$marca = zv_marcas();
	foreach ( (array) ( $s['equipos'] ?? array() ) as $e ) {
		$nombre = $e['name'];
		$con    = false === stripos( $nombre, $marca[ $e['brand'] ] ?? '' ) ? $nombre . ' ' . ( $marca[ $e['brand'] ] ?? '' ) : $nombre;
		if ( ! empty( $e['card'] ) ) {
			$out[ $e['card'] ] = array( $nombre, $con, '' );
		}
		$n = count( (array) $e['gallery'] );
		foreach ( (array) $e['gallery'] as $i => $g ) {
			$out[ $g ] = array( $nombre . ' — foto ' . ( $i + 1 ), $con . ' — foto ' . ( $i + 1 ) . ' de ' . $n, '' );
		}
		if ( ! empty( $e['pdf'] ) ) {
			$out[ $e['pdf'] ] = array( 'Ficha técnica ' . $nombre, '', '' );
		}
	}
	foreach ( (array) ( $s['pilas'] ?? array() ) as $fotos ) {
		foreach ( $fotos as $f ) {
			$out[ $f['file'] ] = array( $f['caption'], $f['alt'], $f['caption'] );
		}
	}
	return $out;
}

/** Sube un archivo de seed/ a la biblioteca (o devuelve el que ya se subió). */
function zv_importar_archivo( $rel, $titulo, $alt = '', $leyenda = '' ) {
	$mapa = (array) get_option( 'zv_medios', array() );
	if ( ! empty( $mapa[ $rel ] ) && get_post( $mapa[ $rel ] ) ) {
		return (int) $mapa[ $rel ];
	}
	$origen = ZV_DIR . '/seed/' . $rel;
	if ( ! file_exists( $origen ) ) {
		return new WP_Error( 'zv_falta', 'No se encontró ' . $rel );
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = wp_tempnam( basename( $rel ) );
	if ( ! $tmp || ! copy( $origen, $tmp ) ) {
		return new WP_Error( 'zv_copia', 'No se pudo preparar ' . $rel );
	}
	$id = media_handle_sideload( array( 'name' => basename( $rel ), 'tmp_name' => $tmp ), 0, $titulo, array( 'post_excerpt' => $leyenda ) );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		return $id;
	}
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	update_post_meta( $id, '_zv_seed', $rel );
	$mapa[ $rel ] = $id;
	update_option( 'zv_medios', $mapa, false );
	return (int) $id;
}

function zv_medio_id( $rel ) {
	$mapa = (array) get_option( 'zv_medios', array() );
	return empty( $mapa[ $rel ] ) ? 0 : (int) $mapa[ $rel ];
}

/** Busca un contenido creado por el instalador. */
function zv_seed_post( $tipo, $clave ) {
	$ids = get_posts( array(
		'post_type'      => $tipo,
		'post_status'    => 'any',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'meta_key'       => '_zv_seed',
		'meta_value'     => $clave,
	) );
	return $ids ? (int) $ids[0] : 0;
}

/* ---------- Pasos ---------- */

function zv_paso_ajustes() {
	update_option( 'blogname', 'ZENVAN Centroamérica' );
	update_option( 'blogdescription', 'Venta y renta de maquinaria pesada en Guatemala' );
	update_option( 'timezone_string', 'America/Guatemala' );
	update_option( 'default_comment_status', 'closed' );
	update_option( 'default_ping_status', 'closed' );

	// Páginas del sitio
	$paginas = array(
		'inicio'   => array( 'Inicio', 'inicio', '' ),
		'catalogo' => array( 'Catálogo', 'catalogo', 'templates/plantilla-catalogo.php' ),
		'nosotros' => array( 'Conócenos', 'nosotros', 'templates/plantilla-nosotros.php' ),
		'contacto' => array( 'Contacto', 'contacto', 'templates/plantilla-contacto.php' ),
	);
	$orden = 0;
	foreach ( $paginas as $clave => $p ) {
		$id = zv_seed_post( 'page', $clave );
		if ( ! $id ) {
			$id = wp_insert_post( array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $p[0],
				'post_name'    => $p[1],
				'post_content' => '',
				'menu_order'   => $orden,
				'meta_input'   => array( '_zv_seed' => $clave ),
			) );
		}
		if ( $p[2] && $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_wp_page_template', $p[2] );
		}
		if ( 'inicio' === $clave && $id && ! is_wp_error( $id ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $id );
		}
		$orden++;
	}

	// Contenido de ejemplo de WordPress a la papelera (se puede recuperar)
	foreach ( array( 'post' => array( 'hola-mundo', 'hello-world' ), 'page' => array( 'pagina-ejemplo', 'sample-page' ) ) as $tipo => $slugs ) {
		foreach ( $slugs as $slug ) {
			$p = get_page_by_path( $slug, OBJECT, $tipo );
			if ( $p && 'trash' !== $p->post_status ) {
				wp_trash_post( $p->ID );
			}
		}
	}

	// Categorías del catálogo
	foreach ( (array) ( zv_seed()['categorias'] ?? array() ) as $c ) {
		$t = term_exists( $c['slug'], 'zv_categoria' );
		if ( ! $t ) {
			$t = wp_insert_term( $c['nombre'], 'zv_categoria', array( 'slug' => $c['slug'] ) );
		}
		if ( $t && ! is_wp_error( $t ) ) {
			update_term_meta( (int) $t['term_id'], 'zv_orden', (int) $c['orden'] );
		}
	}

	update_option( 'permalink_structure', '/%postname%/' );
	flush_rewrite_rules( false );
	return 'Páginas y ajustes listos.';
}

function zv_paso_medios( $desde ) {
	$todos = zv_seed_medios();
	$lote  = array_slice( $todos, $desde, ZV_LOTE, true );
	// Solo se generan los tamaños que usa el sitio: la subida es más rápida
	$tamanos = function ( $sizes ) {
		return array_intersect_key( $sizes, array_flip( array( 'thumbnail', 'medium', 'medium_large' ) ) );
	};
	add_filter( 'intermediate_image_sizes_advanced', $tamanos );
	$errores = array();
	foreach ( $lote as $rel => $m ) {
		$r = zv_importar_archivo( $rel, $m[0], $m[1], $m[2] );
		if ( is_wp_error( $r ) ) {
			$errores[] = $r->get_error_message();
		}
	}
	remove_filter( 'intermediate_image_sizes_advanced', $tamanos );
	$hecho = min( count( $todos ), $desde + count( $lote ) );
	return array( $hecho, sprintf( 'Fotos y documentos: %d de %d', $hecho, count( $todos ) ) . ( $errores ? ' (' . implode( '; ', $errores ) . ')' : '' ) );
}

function zv_paso_equipos() {
	foreach ( (array) ( zv_seed()['equipos'] ?? array() ) as $e ) {
		if ( zv_seed_post( 'zv_equipo', $e['id'] ) ) {
			continue;
		}
		$specs = array();
		foreach ( (array) $e['specs'] as $s ) {
			$specs[] = $s[0] . ': ' . $s[1];
		}
		$galeria = array_filter( array_map( 'zv_medio_id', (array) $e['gallery'] ) );
		$id      = wp_insert_post( array(
			'post_type'   => 'zv_equipo',
			'post_status' => 'publish',
			'post_title'  => $e['name'],
			'post_name'   => $e['id'],
			'menu_order'  => (int) $e['orden'],
			'meta_input'  => array(
				'_zv_seed'        => $e['id'],
				'_zv_marca'       => $e['brand'],
				'_zv_descripcion' => $e['desc'],
				'_zv_datos'       => implode( "\n", (array) $e['datos'] ),
				'_zv_specs'       => implode( "\n", $specs ),
				'_zv_caract'      => implode( "\n", (array) $e['features'] ),
				'_zv_galeria'     => implode( ',', $galeria ),
				'_zv_pdf'         => $e['pdf'] ? (string) zv_medio_id( $e['pdf'] ) : '',
				'_zv_nota'        => (string) $e['note'],
				'_zv_renta'       => $e['rent'] ? '1' : '',
				'_zv_garantia'    => $e['warranty'] ? '1' : '',
				'_zv_destacado'   => $e['destacado'] ? '1' : '',
			),
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			if ( $e['card'] && zv_medio_id( $e['card'] ) ) {
				set_post_thumbnail( $id, zv_medio_id( $e['card'] ) );
			}
			wp_set_object_terms( $id, $e['cat'], 'zv_categoria' );
		}
	}
	return 'Equipos del catálogo listos.';
}

function zv_paso_preguntas() {
	foreach ( (array) ( zv_seed()['preguntas'] ?? array() ) as $i => $q ) {
		$clave = 'pregunta-' . ( $i + 1 );
		if ( zv_seed_post( 'zv_pregunta', $clave ) ) {
			continue;
		}
		wp_insert_post( array(
			'post_type'    => 'zv_pregunta',
			'post_status'  => 'publish',
			'post_title'   => $q['q'],
			'post_content' => $q['a'],
			'menu_order'   => $i + 1,
			'meta_input'   => array( '_zv_seed' => $clave ),
		) );
	}
	return 'Preguntas frecuentes listas.';
}

function zv_paso_pilas() {
	foreach ( (array) ( zv_seed()['pilas'] ?? array() ) as $pagina => $fotos ) {
		$id = zv_seed_post( 'page', $pagina );
		if ( ! $id || metadata_exists( 'post', $id, '_zv_about_fotos' ) ) {
			continue;
		}
		$ids = array_filter( array_map( function ( $f ) {
			return zv_medio_id( $f['file'] );
		}, $fotos ) );
		update_post_meta( $id, '_zv_about_fotos', implode( ',', $ids ) );
	}
	update_option( 'zv_instalado', time() );
	flush_rewrite_rules( false );
	return '¡Listo! Tu página ya tiene todo el contenido.';
}

/* ---------- Petición de cada paso (AJAX) ---------- */
add_action( 'wp_ajax_zv_instalar', function () {
	check_ajax_referer( 'zv_instalar' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'mensaje' => 'Tu usuario no tiene permiso para instalar el contenido.' ), 403 );
	}
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 120 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	$paso  = isset( $_POST['paso'] ) ? sanitize_key( wp_unslash( $_POST['paso'] ) ) : 'ajustes';
	$desde = isset( $_POST['desde'] ) ? absint( $_POST['desde'] ) : 0;
	$total = count( zv_seed_medios() );
	// Progreso: ajustes 5 %, fotos hasta 90 %, el resto hasta 100 %
	switch ( $paso ) {
		case 'ajustes':
			$msg = zv_paso_ajustes();
			wp_send_json_success( array( 'paso' => 'medios', 'desde' => 0, 'progreso' => 5, 'mensaje' => $msg ) );
			break;
		case 'medios':
			list( $hecho, $msg ) = zv_paso_medios( $desde );
			$fin = $hecho >= $total;
			wp_send_json_success( array(
				'paso'     => $fin ? 'equipos' : 'medios',
				'desde'    => $hecho,
				'progreso' => 5 + (int) round( 85 * ( $total ? $hecho / $total : 1 ) ),
				'mensaje'  => $msg,
			) );
			break;
		case 'equipos':
			wp_send_json_success( array( 'paso' => 'preguntas', 'progreso' => 94, 'mensaje' => zv_paso_equipos() ) );
			break;
		case 'preguntas':
			wp_send_json_success( array( 'paso' => 'pilas', 'progreso' => 97, 'mensaje' => zv_paso_preguntas() ) );
			break;
		case 'pilas':
			wp_send_json_success( array( 'paso' => 'fin', 'progreso' => 100, 'mensaje' => zv_paso_pilas() ) );
			break;
	}
	wp_send_json_error( array( 'mensaje' => 'Paso desconocido.' ) );
} );

/* ---------- Pantalla del instalador ---------- */
add_action( 'admin_menu', function () {
	add_submenu_page( 'zenvan', 'Instalar contenido', 'Instalar contenido', 'manage_options', 'zenvan-instalar', 'zv_instalador_pagina' );
} );

function zv_instalador_pagina() {
	$listo = (bool) get_option( 'zv_instalado' );
	$total = count( zv_seed_medios() );
	?>
	<div class="wrap zv-admin zv-install">
		<h1>Instalar contenido de ZENVAN</h1>
		<?php if ( $listo ) : ?>
			<div class="notice notice-success inline"><p><strong>El contenido ya está instalado.</strong> Puedes editarlo en Equipos, Páginas, Preguntas frecuentes y ZENVAN → Datos de la empresa.</p></div>
			<p>Si algo quedó a medias, puedes volver a ejecutar la instalación: lo que ya existe se salta y no se duplica nada. Tus cambios no se borran.</p>
		<?php else : ?>
			<p class="zv-lead">Este paso deja tu página igual que el diseño: crea las páginas (Inicio, Catálogo, Conócenos y Contacto), sube <?php echo (int) $total; ?> fotos y fichas PDF a la biblioteca de medios y carga los equipos del catálogo y las preguntas frecuentes.</p>
			<p>Tarda unos minutos (entre 2 y 6, según el hosting). No cierres esta pestaña mientras avanza. Si se detiene, presiona el botón otra vez y continúa donde quedó.</p>
		<?php endif; ?>
		<p><button type="button" class="button button-primary button-hero" id="zvInstalar"><?php echo $listo ? 'Volver a ejecutar' : 'Instalar contenido'; ?></button></p>
		<div class="zv-progress" hidden><span></span></div>
		<p class="zv-log" role="status" aria-live="polite"></p>
		<p class="zv-done" hidden><a class="button button-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener">Ver la página</a> <a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=zv_equipo' ) ); ?>">Ver los equipos</a></p>
	</div>
	<script>
	(function () {
		var btn = document.getElementById('zvInstalar');
		var bar = document.querySelector('.zv-progress');
		var log = document.querySelector('.zv-log');
		var done = document.querySelector('.zv-done');
		var nonce = <?php echo wp_json_encode( wp_create_nonce( 'zv_instalar' ) ); ?>;
		var intentos = 0;
		function paso(nombre, desde) {
			var body = new FormData();
			body.append('action', 'zv_instalar');
			body.append('_ajax_nonce', nonce);
			body.append('paso', nombre);
			body.append('desde', desde || 0);
			fetch(ajaxurl, {method: 'POST', body: body, credentials: 'same-origin'})
				.then(function (r) { return r.json(); })
				.then(function (r) {
					if (!r || !r.success) throw new Error(r && r.data && r.data.mensaje ? r.data.mensaje : 'Error');
					intentos = 0;
					bar.firstElementChild.style.width = r.data.progreso + '%';
					log.textContent = r.data.mensaje;
					if (r.data.paso === 'fin') { done.hidden = false; btn.textContent = 'Volver a ejecutar'; btn.disabled = false; return; }
					paso(r.data.paso, r.data.desde);
				})
				.catch(function (e) {
					// Un fallo de red o un tiempo de espera del hosting: se reintenta el mismo paso
					if (++intentos <= 3) { log.textContent = 'Reintentando… (' + intentos + ')'; setTimeout(function () { paso(nombre, desde); }, 2500); return; }
					log.textContent = 'Se detuvo: ' + e.message + '. Presiona el botón otra vez para continuar donde quedó.';
					btn.disabled = false;
				});
		}
		btn.addEventListener('click', function () {
			btn.disabled = true; bar.hidden = false; done.hidden = true;
			log.textContent = 'Preparando…';
			paso('ajustes', 0);
		});
	})();
	</script>
	<?php
}

/* ---------- Aviso hasta que se instale y llevar al instalador al activar el tema ---------- */
add_action( 'admin_notices', function () {
	if ( get_option( 'zv_instalado' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$pantalla = get_current_screen();
	if ( $pantalla && false !== strpos( $pantalla->id, 'zenvan-instalar' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p><strong>Falta un paso para que tu página se vea como el diseño.</strong> <a class="button button-primary" style="margin-left:8px" href="' . esc_url( admin_url( 'admin.php?page=zenvan-instalar' ) ) . '">Instalar contenido de ZENVAN</a></p></div>';
} );

add_action( 'after_switch_theme', function () {
	if ( ! get_option( 'zv_instalado' ) ) {
		set_transient( 'zv_ir_instalador', 1, 60 );
	}
} );
add_action( 'admin_init', function () {
	if ( get_transient( 'zv_ir_instalador' ) && current_user_can( 'manage_options' ) && ! wp_doing_ajax() ) {
		delete_transient( 'zv_ir_instalador' );
		wp_safe_redirect( admin_url( 'admin.php?page=zenvan-instalar' ) );
		exit;
	}
} );
