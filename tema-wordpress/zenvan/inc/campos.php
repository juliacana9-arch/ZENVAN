<?php
/**
 * Textos e imágenes de cada página, editables desde Páginas → (Inicio, Catálogo, Conócenos, Contacto).
 * Cada sección es una caja en la pantalla de edición. Los valores iniciales son los del diseño.
 *
 * Tipos: text, textarea, lineas (título animado: un renglón por línea), galeria, pagina (a dónde lleva un enlace).
 */

defined( 'ABSPATH' ) || exit;

function zv_campos_ayuda_formato() {
	return 'Usa **dos asteriscos** para negrita.';
}

/** Definición de secciones y campos por plantilla. */
function zv_campos( $plantilla = null ) {
	$f = function ( $etiqueta, $tipo, $inicial = '', $ayuda = '' ) {
		return array( 'etiqueta' => $etiqueta, 'tipo' => $tipo, 'inicial' => $inicial, 'ayuda' => $ayuda );
	};
	$sub = function ( $texto ) {
		return array( 'tipo' => 'subtitulo', 'etiqueta' => $texto );
	};
	$lineas_ayuda = 'Cada renglón es una línea del título (así entra en la animación). Pon entre *un asterisco* la palabra que va en amarillo.';
	$fotos_ayuda  = 'Fotos de la pila (al tocar una, pasa a la siguiente). Arrástralas para cambiar el orden. El pie de cada foto es su «Leyenda» y el texto para Google es su «Texto alternativo» (se editan en la biblioteca de medios).';
	$seo          = array(
		'titulo' => 'Google y redes sociales',
		'campos' => array(),
	);
	$cierre = function ( $titulo, $texto, $boton, $mensaje, $enlace = null ) use ( $f ) {
		$campos = array(
			'cta_titulo'  => $f( 'Título', 'text', $titulo ),
			'cta_texto'   => $f( 'Texto', 'textarea', $texto ),
			'cta_boton'   => $f( 'Texto del botón', 'text', $boton ),
			'cta_mensaje' => $f( 'Mensaje de WhatsApp del botón', 'text', $mensaje ),
		);
		if ( null !== $enlace ) {
			$campos['cta_enlace'] = $f( 'Texto del enlace a Contacto', 'text', $enlace );
		}
		return array( 'titulo' => 'Bloque final', 'campos' => $campos );
	};
	$seo_de = function ( $titulo, $descripcion ) use ( $f, $seo ) {
		$seo['campos'] = array(
			'seo_titulo'      => $f( 'Título en Google', 'text', $titulo, 'Aparece en la pestaña del navegador y en los resultados de Google. Ideal: menos de 60 caracteres.' ),
			'seo_descripcion' => $f( 'Descripción en Google', 'textarea', $descripcion, 'El texto bajo el título en Google y al compartir el enlace. Ideal: entre 120 y 160 caracteres.' ),
		);
		return $seo;
	};
	$cabecera = function ( $titulo, $texto ) use ( $f, $lineas_ayuda ) {
		return array(
			'titulo' => 'Cabecera',
			'campos' => array(
				'hero_titulo' => $f( 'Título', 'lineas', $titulo, $lineas_ayuda ),
				'hero_texto'  => $f( 'Texto', 'textarea', $texto ),
			),
		);
	};

	$todas = array();

	/* ---------------- INICIO ---------------- */
	$slides = array(
		array( "Maquinaria pesada\npara cada obra", 'Venta y renta de excavadoras, retroexcavadoras, cargadores y camiones de volteo con tecnología alemana. Cobertura en todo Guatemala y Centroamérica.', 'Cotizar por WhatsApp', 'Hola, quiero cotizar maquinaria pesada', 'Ver catálogo', 'catalogo' ),
		array( "Excavadoras y\nretroexcavadoras", 'Mayor autonomía, productividad y potencia hidráulica para movimiento de tierras, zanjas y trabajos exigentes.', 'Cotizar excavadoras', 'Hola, quiero cotizar excavadoras y retroexcavadoras', 'Ver catálogo', 'catalogo' ),
		array( "Tecnología alemana,\nrespaldo real", 'Equipos nuevos con garantía, disponibilidad inmediata en varios modelos y la asesoría cercana de un equipo guatemalteco.', 'Hablar con un asesor', 'Hola, quiero asesoría para elegir maquinaria', 'Conócenos', 'nosotros' ),
		array( "Camiones de volteo\ny generadores", 'Camiones de volteo de 14 m³ y equipos livianos GRIPT —generadores, compresores y bombas de agua— para tu operación.', 'Cotizar ahora', 'Hola, quiero cotizar camiones de volteo o generadores', 'Ver catálogo', 'catalogo' ),
	);
	$portada = array();
	foreach ( $slides as $i => $s ) {
		$n                              = $i + 1;
		$portada[ "sub_$n" ]            = $sub( "Diapositiva $n" . ( 1 === $n ? ' (la primera que se ve)' : '' ) );
		$portada[ "hero_{$n}_titulo" ]  = $f( 'Título', 'lineas', $s[0], 1 === $n ? $lineas_ayuda : 'Deja el título vacío para ocultar esta diapositiva.' );
		$portada[ "hero_{$n}_texto" ]   = $f( 'Texto', 'textarea', $s[1] );
		$portada[ "hero_{$n}_boton" ]   = $f( 'Texto del botón de WhatsApp', 'text', $s[2] );
		$portada[ "hero_{$n}_mensaje" ] = $f( 'Mensaje de WhatsApp', 'text', $s[3] );
		$portada[ "hero_{$n}_enlace" ]  = $f( 'Texto del enlace', 'text', $s[4] );
		$portada[ "hero_{$n}_destino" ] = $f( 'El enlace lleva a', 'pagina', $s[5] );
	}

	$todas['inicio'] = array(
		'portada'    => array( 'titulo' => 'Portada (carrusel con la excavadora)', 'campos' => $portada ),
		'somos'      => array(
			'titulo' => 'Quiénes somos',
			'campos' => array(
				'about_titulo'  => $f( 'Título', 'text', 'Maquinaria alemana, equipo guatemalteco.' ),
				'about_texto'   => $f( 'Texto', 'textarea', 'Somos **ZENVAN Centroamérica**: desde hace 3 años llevamos maquinaria pesada ZENVAN y equipos livianos GRIPT a constructoras, fincas y particulares en todo Guatemala y Centroamérica. Vendemos y rentamos equipos nuevos, con asesoría cercana y respaldo técnico en cada proyecto.', zv_campos_ayuda_formato() ),
				'about_1_num'   => $f( 'Dato 1 (grande)', 'text', '3 años' ),
				'about_1_texto' => $f( 'Dato 1 (texto)', 'text', 'de operación en Guatemala y Centroamérica' ),
				'about_2_num'   => $f( 'Dato 2 (grande)', 'text', 'Todo el país' ),
				'about_2_texto' => $f( 'Dato 2 (texto)', 'text', 'cobertura nacional y regional' ),
				'about_3_num'   => $f( 'Dato 3 (grande)', 'text', 'Venta y renta' ),
				'about_3_texto' => $f( 'Dato 3 (texto)', 'text', 'de equipos nuevos' ),
				'about_enlace'  => $f( 'Texto del enlace a Conócenos', 'text', 'Conoce a ZENVAN Centroamérica' ),
				'about_fotos'   => $f( 'Fotos de maquinaria', 'galeria', '', $fotos_ayuda ),
			),
		),
		'razones'    => array(
			'titulo' => '¿Por qué elegir ZENVAN?',
			'campos' => array(
				'why_titulo'   => $f( 'Título', 'lineas', "¿Por qué elegir\n*ZENVAN*?", $lineas_ayuda ),
				'why_texto'    => $f( 'Texto', 'text', 'Lo que respalda cada equipo que entregamos en Guatemala.' ),
				'why_1_titulo' => $f( 'Razón 1', 'text', 'Tecnología alemana' ),
				'why_1_texto'  => $f( 'Razón 1 (texto)', 'textarea', 'Equipos robustos, diseñados para trabajo continuo y exigente: excavadoras, retroexcavadoras, camiones de volteo y generadores.' ),
				'why_2_titulo' => $f( 'Razón 2', 'text', 'Disponibilidad inmediata' ),
				'why_2_texto'  => $f( 'Razón 2 (texto)', 'textarea', 'Varios equipos disponibles para entrega inmediata en nuestra sede, para que tu obra no tenga que esperar.' ),
				'why_3_titulo' => $f( 'Razón 3', 'text', 'Asesoría personalizada' ),
				'why_3_texto'  => $f( 'Razón 3 (texto)', 'textarea', 'Personal capacitado que te guía según tu proyecto, antes y después de la compra.' ),
				'why_4_titulo' => $f( 'Razón 4', 'text', 'Garantía y respaldo' ),
				'why_4_texto'  => $f( 'Razón 4 (texto)', 'textarea', 'Respaldo real detrás de cada equipo que vendemos.' ),
				'why_boton'    => $f( 'Texto del enlace de WhatsApp', 'text', 'Hablar con un asesor' ),
				'why_mensaje'  => $f( 'Mensaje de WhatsApp', 'text', 'Hola, quiero hablar con un asesor' ),
			),
		),
		'destacados' => array(
			'titulo' => 'Equipos destacados',
			'nota'   => 'Los equipos que aparecen aquí son los que tienen marcada la casilla «Mostrar en el Inicio» (menú Equipos).',
			'campos' => array(
				'cat_titulo' => $f( 'Título', 'text', 'Maquinaria pesada para cada frente de trabajo' ),
				'cat_texto'  => $f( 'Texto', 'textarea', 'Equipos con tecnología alemana para construcción, movimiento de tierras e industria en Guatemala. Cotiza el que necesitas por WhatsApp.' ),
				'cat_enlace' => $f( 'Texto del enlace al catálogo', 'text', 'Ver catálogo completo de maquinaria' ),
			),
		),
		'preguntas'  => array(
			'titulo' => 'Preguntas frecuentes',
			'nota'   => 'Las preguntas se agregan y editan en el menú Preguntas frecuentes.',
			'campos' => array(
				'faq_titulo' => $f( 'Título', 'text', 'Preguntas frecuentes sobre maquinaria pesada en Guatemala' ),
				'faq_texto'  => $f( 'Texto', 'text', '¿Tienes otra duda? [Contáctanos] y te respondemos.', 'Lo que va entre [corchetes] se convierte en un enlace a la página de Contacto.' ),
			),
		),
		'cierre'     => $cierre( 'Cotiza tu maquinaria hoy. Sin vueltas.', 'Cuéntanos qué necesitas para tu obra y te asesoramos por WhatsApp.', 'Escríbenos por WhatsApp', 'Hola, quiero cotizar maquinaria pesada' ),
		'seo'        => $seo_de( 'Venta y renta de maquinaria pesada en Guatemala | ZENVAN', 'Maquinaria pesada ZENVAN y equipos livianos GRIPT en Guatemala: excavadoras, retroexcavadoras, cargadores y camiones de volteo. Venta y renta. ¡Cotiza hoy!' ),
	);

	/* ---------------- CONÓCENOS ---------------- */
	$todas['nosotros'] = array(
		'cabecera' => $cabecera( "Maquinaria alemana,\nequipo guatemalteco.", 'Tres años llevando maquinaria pesada ZENVAN y equipos livianos GRIPT a constructoras, fincas y particulares en todo Guatemala y Centroamérica.' ),
		'historia' => array(
			'titulo' => 'Historia',
			'campos' => array(
				'about_titulo'  => $f( 'Título', 'text', 'Tecnología alemana, cerca de tu obra.' ),
				'about_texto'   => $f( 'Texto', 'textarea', 'Somos **ZENVAN Centroamérica**. Desde hace 3 años brindamos soluciones integrales en maquinaria: venta, renta y respaldo técnico de equipos nuevos para los sectores de construcción, industria y agricultura, con cobertura en todo el país y la región centroamericana.', zv_campos_ayuda_formato() ),
				'about_1_num'   => $f( 'Dato 1 (grande)', 'text', '3 años' ),
				'about_1_texto' => $f( 'Dato 1 (texto)', 'text', 'de operación en Guatemala y Centroamérica' ),
				'about_2_num'   => $f( 'Dato 2 (grande)', 'text', 'Todo el país' ),
				'about_2_texto' => $f( 'Dato 2 (texto)', 'text', 'cobertura nacional y regional' ),
				'about_3_num'   => $f( 'Dato 3 (grande)', 'text', '2 marcas' ),
				'about_3_texto' => $f( 'Dato 3 (texto)', 'text', 'ZENVAN y GRIPT' ),
				'about_fotos'   => $f( 'Fotos de maquinaria en obra', 'galeria', '', $fotos_ayuda ),
			),
		),
		'mision'   => array(
			'titulo' => 'Misión y visión',
			'campos' => array(
				'mv_titulo'      => $f( 'Título', 'text', 'Misión y visión' ),
				'mision_titulo'  => $f( 'Título de la misión', 'text', 'Misión' ),
				'mision'         => $f( 'Misión', 'textarea', 'Brindar soluciones integrales en maquinaria mediante la venta, alquiler y mantenimiento de equipos de alta calidad, garantizando eficiencia, seguridad y respaldo técnico a nuestros clientes en cada proyecto. Nos comprometemos a ofrecer un servicio confiable, oportuno y orientado a maximizar la productividad en los sectores de construcción, industria y agricultura.' ),
				'vision_titulo'  => $f( 'Título de la visión', 'text', 'Visión' ),
				'vision'         => $f( 'Visión', 'textarea', 'Ser una empresa líder en el mercado de maquinaria a nivel nacional, reconocida por nuestra innovación, excelencia en el servicio y compromiso con el desarrollo de nuestros clientes, contribuyendo al crecimiento sostenible del país.' ),
			),
		),
		'valores'  => array(
			'titulo' => 'Nuestros valores',
			'campos' => array(
				'val_titulo'   => $f( 'Título', 'text', 'Nuestros valores' ),
				'val_texto'    => $f( 'Texto', 'text', 'Lo que guía cada venta, cada renta y cada asesoría.' ),
				'val_1_titulo' => $f( 'Valor 1', 'text', 'Confianza' ),
				'val_1_texto'  => $f( 'Valor 1 (texto)', 'textarea', 'Relaciones claras y cumplimiento en cada acuerdo con nuestros clientes.' ),
				'val_2_titulo' => $f( 'Valor 2', 'text', 'Responsabilidad' ),
				'val_2_texto'  => $f( 'Valor 2 (texto)', 'textarea', 'Respondemos por cada equipo que vendemos o rentamos.' ),
				'val_3_titulo' => $f( 'Valor 3', 'text', 'Honradez' ),
				'val_3_texto'  => $f( 'Valor 3 (texto)', 'textarea', 'Información transparente: te decimos qué equipo te conviene y por qué.' ),
				'val_4_titulo' => $f( 'Valor 4', 'text', 'Eficiencia' ),
				'val_4_texto'  => $f( 'Valor 4 (texto)', 'textarea', 'Soluciones oportunas para que tu proyecto avance sin demoras.' ),
			),
		),
		'clientes' => array(
			'titulo' => 'A quién servimos y marcas',
			'campos' => array(
				'cli_titulo'   => $f( 'Título', 'text', 'A quién servimos' ),
				'cli_1_titulo' => $f( 'Cliente 1', 'text', 'Constructoras' ),
				'cli_1_texto'  => $f( 'Cliente 1 (texto)', 'text', 'Equipos para movimiento de tierras, cimentaciones y obra civil.' ),
				'cli_2_titulo' => $f( 'Cliente 2', 'text', 'Fincas' ),
				'cli_2_texto'  => $f( 'Cliente 2 (texto)', 'text', 'Maquinaria y equipos para trabajo agrícola y mantenimiento de terrenos.' ),
				'cli_3_titulo' => $f( 'Cliente 3', 'text', 'Particulares' ),
				'cli_3_texto'  => $f( 'Cliente 3 (texto)', 'text', 'Asesoría para elegir el equipo justo para tu proyecto.' ),
				'sub_marcas'   => $sub( 'Nuestras marcas' ),
				'mar_titulo'   => $f( 'Título', 'text', 'Nuestras marcas' ),
				'mar_zenvan'   => $f( 'ZENVAN', 'textarea', '**Maquinaria pesada.** Excavadoras, miniexcavadoras, retroexcavadoras, cargadores, montacargas, camiones de volteo, motoniveladoras y rodillos.', zv_campos_ayuda_formato() ),
				'mar_gript'    => $f( 'GRIPT', 'textarea', '**Equipos livianos.** Generadores, compresores, bombas de agua y apisonadoras para tu operación diaria.' ),
				'mar_enlace'   => $f( 'Texto del enlace al catálogo', 'text', 'Ver el catálogo completo' ),
			),
		),
		'cierre'   => $cierre( 'Hablemos de tu proyecto', 'Cuéntanos qué necesitas para tu obra y te asesoramos por WhatsApp.', 'Escríbenos por WhatsApp', 'Hola, quiero hablar de mi proyecto', 'Ver datos de contacto' ),
		'seo'      => $seo_de( 'Quiénes somos | Maquinaria alemana en Guatemala | ZENVAN', 'Conoce a ZENVAN Centroamérica: historia, misión, visión y valores de la marca que representa maquinaria pesada con tecnología alemana en Guatemala.' ),
	);

	/* ---------------- CATÁLOGO ---------------- */
	$todas['catalogo'] = array(
		'cabecera' => $cabecera( "Catálogo de\nmaquinaria pesada", 'Maquinaria pesada ZENVAN y equipos livianos GRIPT, nuevos y listos para tu obra. Abre cualquier equipo para ver sus fotos, especificaciones y ficha técnica.' ),
		'listado'  => array(
			'titulo' => 'Listado de equipos',
			'nota'   => 'Los equipos se agregan y editan en el menú Equipos. Las categorías (los botones de filtro) en Equipos → Categorías.',
			'campos' => array(
				'nota'          => $f( 'Nota al final del listado', 'textarea', 'Equipos nuevos. Las imágenes y especificaciones son referenciales y pueden variar según el modelo. Algunos equipos también están disponibles en renta, según disponibilidad.' ),
				'vacio_titulo'  => $f( 'Sin resultados: título', 'text', 'No encontramos equipos con esos filtros' ),
				'vacio_texto'   => $f( 'Sin resultados: texto', 'text', 'Prueba con otra palabra o escríbenos: te ayudamos a encontrar el equipo que necesitas.' ),
				'vacio_mensaje' => $f( 'Sin resultados: mensaje de WhatsApp', 'text', 'Hola, busco un equipo que no encuentro en el catálogo' ),
			),
		),
		'cierre'   => $cierre( '¿No encuentras lo que buscas?', 'Cuéntanos qué necesitas para tu obra y te asesoramos por WhatsApp.', 'Escríbenos por WhatsApp', 'Hola, busco una máquina que no veo en el catálogo' ),
		'seo'      => $seo_de( 'Catálogo de maquinaria pesada y equipos GRIPT | ZENVAN', 'Excavadoras, retroexcavadoras, cargadores, montacargas y camiones de volteo ZENVAN, y generadores, compresores y bombas GRIPT en Guatemala. ¡Cotiza hoy!' ),
	);

	/* ---------------- CONTACTO ---------------- */
	$todas['contacto'] = array(
		'cabecera'   => $cabecera( "Hablemos de\ntu proyecto", 'Escríbenos por WhatsApp para respuesta inmediata, o déjanos tus datos y un asesor te contacta.' ),
		'info'       => array(
			'titulo' => 'Datos de contacto',
			'nota'   => 'La dirección, el teléfono, el correo, el mapa y las redes se cambian en ZENVAN → Datos de la empresa.',
			'campos' => array(
				'info_titulo' => $f( 'Título', 'text', 'Visítanos o escríbenos' ),
				'info_texto'  => $f( 'Texto', 'textarea', 'Estamos en Ciudad de Guatemala. Te atendemos por WhatsApp o por teléfono.' ),
			),
		),
		'formulario' => array(
			'titulo' => 'Formulario',
			'nota'   => 'El formulario no envía correos: abre WhatsApp con el mensaje ya escrito para que la persona solo presione enviar.',
			'campos' => array(
				'form_titulo'   => $f( 'Título', 'text', 'Envíanos un mensaje' ),
				'form_texto'    => $f( 'Texto', 'text', 'Completa tus datos y se abrirá WhatsApp con tu mensaje listo para enviar.' ),
				'form_opciones' => $f( 'Opciones de «¿Qué máquina te interesa?»', 'textarea', "Excavadoras\nRetroexcavadoras\nCamiones de volteo\nGeneradores\nBombas de agua\nCompresores\nApisonadoras\nOtro / No estoy seguro", 'Una opción por renglón.' ),
				'form_saludo'   => $f( 'Primera línea del mensaje de WhatsApp', 'text', 'Hola, quiero información de ZENVAN.' ),
				'form_nota'     => $f( 'Nota bajo el botón', 'text', 'Tus datos solo se usan para responder tu consulta.' ),
			),
		),
		'seo'        => $seo_de( 'Contacto | Cotiza maquinaria pesada en Guatemala | ZENVAN', 'Contacta a ZENVAN Centroamérica: Km 15.5 Carretera al Atlántico, Zona 18, Ciudad de Guatemala. Cotiza maquinaria pesada por WhatsApp o teléfono.' ),
	);

	if ( null === $plantilla ) {
		return $todas;
	}
	return isset( $todas[ $plantilla ] ) ? $todas[ $plantilla ] : array();
}

/** Definición de un campo de una plantilla. */
function zv_campo_def( $plantilla, $clave ) {
	foreach ( zv_campos( $plantilla ) as $seccion ) {
		if ( isset( $seccion['campos'][ $clave ] ) ) {
			return $seccion['campos'][ $clave ];
		}
	}
	return null;
}

/**
 * Valor de un campo de la página actual (o de $post_id). Si nunca se guardó, el texto inicial del diseño.
 */
function zv_f( $clave, $post_id = null ) {
	$post_id   = $post_id ? (int) $post_id : (int) get_queried_object_id();
	$plantilla = zv_plantilla_de( $post_id );
	if ( $post_id && metadata_exists( 'post', $post_id, '_zv_' . $clave ) ) {
		return (string) get_post_meta( $post_id, '_zv_' . $clave, true );
	}
	$def = $plantilla ? zv_campo_def( $plantilla, $clave ) : null;
	return $def ? (string) $def['inicial'] : '';
}

/* ---------- Pantalla de edición de las páginas del tema ---------- */

/** Plantilla de la página que se está editando en el panel. */
function zv_plantilla_en_edicion() {
	$id = 0;
	if ( isset( $_GET['post'] ) ) {
		$id = absint( $_GET['post'] );
	} elseif ( isset( $_POST['post_ID'] ) ) {
		$id = absint( $_POST['post_ID'] );
	}
	return $id ? zv_plantilla_de( $id ) : '';
}

// Las páginas del tema no usan el editor de bloques: se editan por secciones
add_filter( 'use_block_editor_for_post', function ( $usar, $post ) {
	return zv_plantilla_de( $post->ID ) ? false : $usar;
}, 10, 2 );

add_action( 'load-post.php', function () {
	if ( zv_plantilla_en_edicion() ) {
		remove_post_type_support( 'page', 'editor' );
		remove_post_type_support( 'page', 'comments' );
		remove_post_type_support( 'page', 'thumbnail' );
	}
} );

add_action( 'add_meta_boxes_page', function ( $post ) {
	$plantilla = zv_plantilla_de( $post->ID );
	if ( ! $plantilla ) {
		return;
	}
	$nombres = array( 'inicio' => 'Inicio', 'catalogo' => 'Catálogo', 'nosotros' => 'Conócenos', 'contacto' => 'Contacto' );
	add_meta_box( 'zv_guia', 'Cómo editar esta página', function () use ( $plantilla, $nombres ) {
		echo '<p>Esta es la página <strong>' . esc_html( $nombres[ $plantilla ] ) . '</strong>. Cambia los textos de cada sección y presiona <strong>Actualizar</strong>. Si dejas un campo como está, se usa el texto del diseño.</p>';
		echo '<p><a class="button" href="' . esc_url( get_permalink() ) . '" target="_blank" rel="noopener">Ver la página</a></p>';
	}, 'page', 'side', 'high' );

	foreach ( zv_campos( $plantilla ) as $id => $seccion ) {
		add_meta_box( 'zv_sec_' . $id, $seccion['titulo'], 'zv_caja_seccion', 'page', 'normal', 'high', array( 'plantilla' => $plantilla, 'seccion' => $id ) );
	}
	remove_meta_box( 'postcustom', 'page', 'normal' );
	remove_meta_box( 'commentstatusdiv', 'page', 'normal' );
	remove_meta_box( 'commentsdiv', 'page', 'normal' );
} );

/** Caja de una sección: dibuja sus campos. */
function zv_caja_seccion( $post, $box ) {
	$plantilla = $box['args']['plantilla'];
	$secciones = zv_campos( $plantilla );
	$seccion   = $secciones[ $box['args']['seccion'] ];
	static $nonce = false;
	if ( ! $nonce ) {
		wp_nonce_field( 'zv_guardar_campos', 'zv_campos_nonce' );
		$nonce = true;
	}
	if ( ! empty( $seccion['nota'] ) ) {
		echo '<p class="zv-note">' . esc_html( $seccion['nota'] ) . '</p>';
	}
	echo '<div class="zv-fields">';
	foreach ( $seccion['campos'] as $clave => $c ) {
		if ( 'subtitulo' === $c['tipo'] ) {
			echo '<h4 class="zv-sub">' . esc_html( $c['etiqueta'] ) . '</h4>';
			continue;
		}
		zv_campo_html( 'zv[' . $clave . ']', 'zv-' . $clave, $c, zv_f( $clave, $post->ID ) );
	}
	echo '</div>';
}

/** Dibuja un campo del panel. */
function zv_campo_html( $name, $id, $c, $valor ) {
	echo '<div class="zv-field zv-field--' . esc_attr( $c['tipo'] ) . '">';
	echo '<label for="' . esc_attr( $id ) . '">' . esc_html( $c['etiqueta'] ) . '</label>';
	switch ( $c['tipo'] ) {
		case 'textarea':
		case 'lineas':
			$filas = 'lineas' === $c['tipo'] ? 2 : max( 3, min( 8, (int) ceil( mb_strlen( $valor ) / 90 ) + 1 ) );
			echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="' . (int) $filas . '">' . esc_textarea( $valor ) . '</textarea>';
			break;
		case 'galeria':
			zv_galeria_html( $name, $id, $valor );
			break;
		case 'pagina':
			$opciones = array( 'catalogo' => 'Catálogo', 'nosotros' => 'Conócenos', 'contacto' => 'Contacto', 'inicio' => 'Inicio' );
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
			foreach ( $opciones as $k => $t ) {
				echo '<option value="' . esc_attr( $k ) . '"' . selected( $valor, $k, false ) . '>' . esc_html( $t ) . '</option>';
			}
			echo '</select>';
			break;
		default:
			echo '<input type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $valor ) . '">';
	}
	if ( ! empty( $c['ayuda'] ) ) {
		echo '<p class="zv-help">' . esc_html( $c['ayuda'] ) . '</p>';
	}
	echo '</div>';
}

/** Selector de fotos (biblioteca de medios), con miniaturas que se pueden ordenar. */
function zv_galeria_html( $name, $id, $valor ) {
	$ids = array_filter( array_map( 'absint', explode( ',', (string) $valor ) ) );
	echo '<div class="zv-gal" data-multiple="1">';
	echo '<input type="hidden" class="zv-gal-input" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( implode( ',', $ids ) ) . '">';
	echo '<ul class="zv-gal-list">';
	foreach ( $ids as $aid ) {
		$thumb = wp_get_attachment_image_src( $aid, 'thumbnail' );
		if ( $thumb ) {
			echo '<li data-id="' . (int) $aid . '"><img src="' . esc_url( $thumb[0] ) . '" alt=""><button type="button" class="zv-gal-remove" aria-label="Quitar foto">×</button></li>';
		}
	}
	echo '</ul>';
	echo '<p><button type="button" class="button zv-gal-add">Agregar o cambiar fotos</button></p>';
	echo '</div>';
}

add_action( 'save_post_page', function ( $post_id ) {
	if ( ! isset( $_POST['zv_campos_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zv_campos_nonce'] ) ), 'zv_guardar_campos' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}
	$plantilla = zv_plantilla_de( $post_id );
	if ( ! $plantilla || empty( $_POST['zv'] ) || ! is_array( $_POST['zv'] ) ) {
		return;
	}
	$entrada = wp_unslash( $_POST['zv'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- se limpia campo por campo abajo
	foreach ( zv_campos( $plantilla ) as $seccion ) {
		foreach ( $seccion['campos'] as $clave => $c ) {
			if ( 'subtitulo' === $c['tipo'] || ! array_key_exists( $clave, $entrada ) ) {
				continue;
			}
			update_post_meta( $post_id, '_zv_' . $clave, zv_limpiar_campo( $c['tipo'], $entrada[ $clave ] ) );
		}
	}
} );

function zv_limpiar_campo( $tipo, $v ) {
	$v = is_string( $v ) ? $v : '';
	switch ( $tipo ) {
		case 'textarea':
		case 'lineas':
			return sanitize_textarea_field( $v );
		case 'galeria':
			return implode( ',', array_filter( array_map( 'absint', explode( ',', $v ) ) ) );
		case 'pagina':
			return in_array( $v, array( 'catalogo', 'nosotros', 'contacto', 'inicio' ), true ) ? $v : 'catalogo';
		default:
			return sanitize_text_field( $v );
	}
}
