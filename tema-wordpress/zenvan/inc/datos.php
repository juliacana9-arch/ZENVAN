<?php
/**
 * ZENVAN → Datos de la empresa: los datos que se repiten en todo el sitio (se cambian una sola vez aquí).
 */

defined( 'ABSPATH' ) || exit;

/** Campos de "Datos de la empresa": clave => [etiqueta, tipo, valor inicial, ayuda]. */
function zv_datos_campos() {
	return array(
		'contacto' => array(
			'titulo' => 'Contacto',
			'campos' => array(
				'telefono'  => array( 'Teléfono (como se muestra)', 'text', '+502 3008 8925', 'Se usa también para el botón "Llamar".' ),
				'whatsapp'  => array( 'Número de WhatsApp', 'text', '50230088925', 'Con código de país y sin espacios ni signos. Ejemplo: 50230088925' ),
				'correo'    => array( 'Correo electrónico', 'email', '', 'Opcional. Si lo dejas vacío, el correo no aparece en la página.' ),
				'mensaje'   => array( 'Mensaje inicial de WhatsApp', 'text', 'Hola, quiero cotizar maquinaria pesada', 'Lo que ya aparece escrito al tocar el botón verde flotante o los botones de WhatsApp de la cabecera y el pie. Déjalo vacío para que no aparezca nada escrito.' ),
			),
		),
		'ubicacion' => array(
			'titulo' => 'Ubicación',
			'campos' => array(
				'direccion' => array( 'Dirección', 'text', 'Km 15.5 Vía Sur, Carretera al Atlántico, Aldea El Chato, Zona 18', '' ),
				'ciudad'    => array( 'Ciudad', 'text', 'Ciudad de Guatemala', '' ),
				'mapa'      => array( 'Búsqueda para el mapa', 'text', 'Km 15.5 Carretera al Atlántico, Aldea El Chato, Zona 18, Guatemala', 'Lo que se busca en Google Maps para mostrar el mapa de la página de Contacto.' ),
				'como_llegar' => array( 'Enlace "Cómo llegar"', 'url', '', 'Opcional: pega aquí el enlace de Google Maps de la sede. Si lo dejas vacío se usa la búsqueda de arriba.' ),
			),
		),
		'redes' => array(
			'titulo' => 'Redes sociales',
			'campos' => array(
				'instagram' => array( 'Instagram', 'url', 'https://www.instagram.com/zenvancentroamerica', 'Deja vacía una red para que no aparezca.' ),
				'facebook'  => array( 'Facebook', 'url', 'https://www.facebook.com/zenvancentroamerica', '' ),
				'tiktok'    => array( 'TikTok', 'url', 'https://www.tiktok.com/@zenvanca', '' ),
			),
		),
		'textos' => array(
			'titulo' => 'Textos generales',
			'campos' => array(
				'pie'      => array( 'Frase del pie de página', 'textarea', 'Maquinaria pesada con tecnología alemana para construcción e industria en Guatemala.', '' ),
				'garantia' => array( 'Texto de garantía', 'textarea', 'Garantía estándar de 24 meses o de 3000 a 4000 horas de trabajo (lo que suceda primero), siguiendo el plan de mantenimiento ZENVAN y usando repuestos originales. Consulta las condiciones con tu asesor.', 'Aparece en la ficha de los equipos que tienen marcada la casilla "Tiene garantía".' ),
				'nota_equipo' => array( 'Nota bajo cada ficha', 'text', 'Imágenes y especificaciones referenciales; pueden variar según el modelo y la configuración.', 'Se muestra cuando el equipo no tiene una nota propia.' ),
			),
		),
	);
}

/** Valor de un dato de la empresa (o su valor inicial). */
function zv_dato( $clave ) {
	static $guardados = null;
	if ( null === $guardados ) {
		$guardados = (array) get_option( 'zv_datos', array() );
	}
	if ( array_key_exists( $clave, $guardados ) ) {
		return $guardados[ $clave ];
	}
	foreach ( zv_datos_campos() as $grupo ) {
		if ( isset( $grupo['campos'][ $clave ] ) ) {
			return $grupo['campos'][ $clave ][2];
		}
	}
	return '';
}

/** Dirección completa para mostrar. */
function zv_direccion() {
	return trim( zv_dato( 'direccion' ) . ( zv_dato( 'ciudad' ) ? ', ' . zv_dato( 'ciudad' ) : '' ), ', ' );
}

function zv_mapa_embed() {
	return 'https://www.google.com/maps?q=' . rawurlencode( zv_dato( 'mapa' ) ) . '&z=15&output=embed';
}

function zv_como_llegar() {
	$url = zv_dato( 'como_llegar' );
	return $url ? $url : 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( zv_dato( 'mapa' ) );
}

add_action( 'admin_menu', function () {
	add_menu_page( 'ZENVAN', 'ZENVAN', 'edit_pages', 'zenvan', 'zv_datos_pagina', 'dashicons-building', 3 );
	add_submenu_page( 'zenvan', 'Datos de la empresa', 'Datos de la empresa', 'edit_pages', 'zenvan', 'zv_datos_pagina' );
} );

add_action( 'admin_init', function () {
	register_setting( 'zv_datos', 'zv_datos', array(
		'type'              => 'array',
		'sanitize_callback' => 'zv_datos_limpiar',
		'default'           => array(),
	) );
} );

// Quien edita páginas puede guardar estos datos (no hace falta ser administrador)
add_filter( 'option_page_capability_zv_datos', function () {
	return 'edit_pages';
} );

function zv_datos_limpiar( $entrada ) {
	$limpio = array();
	foreach ( zv_datos_campos() as $grupo ) {
		foreach ( $grupo['campos'] as $clave => $c ) {
			$v = isset( $entrada[ $clave ] ) ? wp_unslash( $entrada[ $clave ] ) : '';
			switch ( $c[1] ) {
				case 'url':
					$v = esc_url_raw( trim( $v ) );
					break;
				case 'email':
					$v = sanitize_email( $v );
					break;
				case 'textarea':
					$v = sanitize_textarea_field( $v );
					break;
				default:
					$v = sanitize_text_field( $v );
			}
			if ( 'whatsapp' === $clave ) {
				$v = preg_replace( '/\D/', '', $v );
			}
			$limpio[ $clave ] = $v;
		}
	}
	return $limpio;
}

function zv_datos_pagina() {
	?>
	<div class="wrap zv-admin">
		<h1>Datos de la empresa</h1>
		<p class="zv-lead">Estos datos se usan en todo el sitio: cabecera, pie de página, botones de WhatsApp, página de Contacto y la información que lee Google. Cámbialos aquí una sola vez.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'zv_datos' ); ?>
			<?php foreach ( zv_datos_campos() as $grupo ) : ?>
				<div class="zv-card">
					<h2><?php echo esc_html( $grupo['titulo'] ); ?></h2>
					<?php foreach ( $grupo['campos'] as $clave => $c ) :
						$id    = 'zv-dato-' . $clave;
						$name  = 'zv_datos[' . $clave . ']';
						$valor = zv_dato( $clave );
						?>
						<div class="zv-field">
							<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $c[0] ); ?></label>
							<?php if ( 'textarea' === $c[1] ) : ?>
								<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="3"><?php echo esc_textarea( $valor ); ?></textarea>
							<?php else : ?>
								<input id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" type="<?php echo esc_attr( 'email' === $c[1] ? 'email' : ( 'url' === $c[1] ? 'url' : 'text' ) ); ?>" value="<?php echo esc_attr( $valor ); ?>">
							<?php endif; ?>
							<?php if ( $c[3] ) : ?><p class="zv-help"><?php echo esc_html( $c[3] ); ?></p><?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
			<?php submit_button( 'Guardar cambios' ); ?>
		</form>
	</div>
	<?php
}
