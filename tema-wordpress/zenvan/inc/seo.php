<?php
/**
 * Google y redes: título, descripción, vista previa al compartir y datos estructurados (schema.org).
 * Si se instala un plugin de SEO (Yoast, Rank Math, All in One SEO), el tema le deja el título y las etiquetas
 * y solo agrega lo que esos plugins no generan: preguntas frecuentes, catálogo de productos y datos del negocio.
 */

defined( 'ABSPATH' ) || exit;

function zv_hay_plugin_seo() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

/** Título y descripción de la página actual. */
function zv_seo_titulo() {
	return zv_plantilla_actual() ? zv_f( 'seo_titulo' ) : '';
}
function zv_seo_descripcion() {
	if ( zv_plantilla_actual() ) {
		return zv_f( 'seo_descripcion' );
	}
	if ( is_singular() ) {
		$post = get_queried_object();
		return wp_trim_words( wp_strip_all_tags( has_excerpt( $post ) ? $post->post_excerpt : $post->post_content ), 28, '…' );
	}
	return get_bloginfo( 'description' );
}

function zv_url_actual() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	return is_singular() ? get_permalink() : home_url( add_query_arg( array() ) );
}

add_filter( 'pre_get_document_title', function ( $titulo ) {
	if ( zv_hay_plugin_seo() ) {
		return $titulo;
	}
	$propio = zv_seo_titulo();
	return '' !== $propio ? $propio : $titulo;
}, 20 );

/*
 * Con Yoast SEO o Rank Math: si en el plugin no se escribió un título o descripción propios para la página,
 * se usan los del tema (así no se pierden los textos para Google que ya están escritos).
 */
function zv_plugin_tiene_propio( $campo = 'title' ) {
	$id = get_queried_object_id();
	if ( ! $id ) {
		return false;
	}
	$claves = 'title' === $campo ? array( '_yoast_wpseo_title', 'rank_math_title' ) : array( '_yoast_wpseo_metadesc', 'rank_math_description' );
	foreach ( $claves as $k ) {
		if ( '' !== trim( (string) get_post_meta( $id, $k, true ) ) ) {
			return true;
		}
	}
	return false;
}
foreach ( array( 'wpseo_title', 'wpseo_opengraph_title', 'wpseo_twitter_title', 'rank_math/frontend/title' ) as $zv_filtro ) {
	add_filter( $zv_filtro, function ( $v ) {
		return zv_plantilla_actual() && ! zv_plugin_tiene_propio( 'title' ) && '' !== zv_seo_titulo() ? zv_seo_titulo() : $v;
	}, 20 );
}
foreach ( array( 'wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description', 'rank_math/frontend/description' ) as $zv_filtro ) {
	add_filter( $zv_filtro, function ( $v ) {
		return zv_plantilla_actual() && ! zv_plugin_tiene_propio( 'desc' ) && '' !== zv_seo_descripcion() ? zv_seo_descripcion() : $v;
	}, 20 );
}
add_filter( 'document_title_separator', function () {
	return '|';
} );

/* ---------- <head>: lo que va primero (precargas e íconos) ---------- */
add_action( 'wp_head', function () {
	$cielo = zv_asset( 'img/cielo-atardecer-obra.webp' );
	if ( is_front_page() ) {
		$cuerpo = zv_asset( 'img/excavadora-zenvan-ze360c-cuerpo-960.webp' ) . ' 960w, ' . zv_asset( 'img/excavadora-zenvan-ze360c-cuerpo.webp' ) . ' 1205w';
		$brazo  = zv_asset( 'img/excavadora-zenvan-ze360c-brazo-960.webp' ) . ' 960w, ' . zv_asset( 'img/excavadora-zenvan-ze360c-brazo.webp' ) . ' 1205w';
		$tam    = '(max-width: 900px) min(94vw, 560px), min(96vh, 60vw)';
		echo '<link rel="preload" as="image" href="' . esc_url( $cielo ) . '" type="image/webp" fetchpriority="high">' . "\n";
		echo '<link rel="preload" as="image" imagesrcset="' . esc_attr( $cuerpo ) . '" imagesizes="' . esc_attr( $tam ) . '" type="image/webp">' . "\n";
		echo '<link rel="preload" as="image" imagesrcset="' . esc_attr( $brazo ) . '" imagesizes="' . esc_attr( $tam ) . '" type="image/webp">' . "\n";
	} else {
		echo '<link rel="preload" as="image" href="' . esc_url( $cielo ) . '" type="image/webp" fetchpriority="high">' . "\n";
	}
	echo '<meta name="theme-color" content="#121110">' . "\n";
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( zv_asset( 'img/favicon.svg' ) ) . '" type="image/svg+xml">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . esc_url( zv_asset( 'img/apple-touch-icon.png' ) ) . '">' . "\n";
	}
}, 2 );

/* ---------- <head>: descripción y vista previa al compartir ---------- */
add_action( 'wp_head', function () {
	if ( zv_hay_plugin_seo() ) {
		return;
	}
	$titulo = wp_get_document_title();
	$desc   = zv_seo_descripcion();
	$url    = zv_url_actual();
	$imagen = zv_asset( 'img/og-zenvan-maquinaria-pesada-guatemala.jpg' );
	$meta   = array(
		array( 'name', 'description', $desc ),
		array( 'name', 'geo.region', 'GT-GU' ),
		array( 'name', 'geo.placename', zv_dato( 'ciudad' ) ),
		array( 'property', 'og:type', 'website' ),
		array( 'property', 'og:site_name', 'ZENVAN Centroamérica' ),
		array( 'property', 'og:locale', 'es_GT' ),
		array( 'property', 'og:url', $url ),
		array( 'property', 'og:title', $titulo ),
		array( 'property', 'og:description', $desc ),
		array( 'property', 'og:image', $imagen ),
		array( 'property', 'og:image:width', '1200' ),
		array( 'property', 'og:image:height', '630' ),
		array( 'property', 'og:image:alt', 'Logo de ZENVAN sobre una obra con maquinaria pesada' ),
		array( 'name', 'twitter:card', 'summary_large_image' ),
		array( 'name', 'twitter:title', $titulo ),
		array( 'name', 'twitter:description', $desc ),
		array( 'name', 'twitter:image', $imagen ),
	);
	foreach ( $meta as $m ) {
		if ( '' !== trim( (string) $m[2] ) ) {
			printf( '<meta %s="%s" content="%s">' . "\n", $m[0], esc_attr( $m[1] ), esc_attr( $m[2] ) ); // phpcs:ignore -- $m[0] es fijo
		}
	}
}, 3 );

/* ---------- Datos estructurados (schema.org) ---------- */

function zv_schema_negocio() {
	$h    = home_url( '/' );
	$tel  = '+' . preg_replace( '/\D/', '', zv_dato( 'telefono' ) );
	$data = array(
		'@type'              => 'LocalBusiness',
		'@id'                => $h . '#negocio',
		'name'               => 'ZENVAN Centroamérica',
		'description'        => 'Venta y renta de maquinaria pesada ZENVAN y equipos livianos GRIPT en Guatemala y Centroamérica: excavadoras, retroexcavadoras, cargadores, camiones de volteo, motoniveladoras, rodillos, generadores, compresores y bombas de agua.',
		'url'                => $h,
		'image'              => zv_asset( 'img/og-zenvan-maquinaria-pesada-guatemala.jpg' ),
		'logo'               => zv_asset( 'img/logo-zenvan.png' ),
		'telephone'          => $tel,
		'address'            => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => zv_dato( 'direccion' ),
			'addressLocality' => zv_dato( 'ciudad' ),
			'addressRegion'   => 'Guatemala',
			'addressCountry'  => 'GT',
		),
		'areaServed'         => array(
			array( '@type' => 'Country', 'name' => 'Guatemala' ),
			array( '@type' => 'Place', 'name' => 'Centroamérica' ),
		),
		'brand'              => array(
			array( '@type' => 'Brand', 'name' => 'ZENVAN' ),
			array( '@type' => 'Brand', 'name' => 'GRIPT' ),
		),
	);
	if ( zv_dato( 'correo' ) ) {
		$data['email'] = zv_dato( 'correo' );
	}
	$servicios = array();
	foreach ( zv_categorias() as $t ) {
		$servicios[] = array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => 'Venta de ' . mb_strtolower( $t->name ) ) );
	}
	$servicios[] = array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => 'Renta de maquinaria pesada' ) );
	$servicios[] = array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => 'Mantenimiento de maquinaria' ) );
	$data['hasOfferCatalog'] = array( '@type' => 'OfferCatalog', 'name' => 'Maquinaria pesada', 'itemListElement' => $servicios );
	if ( ! zv_hay_plugin_seo() ) {
		$data['parentOrganization'] = array( '@id' => $h . '#organizacion' );
	}
	return $data;
}

function zv_schema_migas( $nombre ) {
	return array(
		'@type'           => 'BreadcrumbList',
		'itemListElement' => array(
			array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => home_url( '/' ) ),
			array( '@type' => 'ListItem', 'position' => 2, 'name' => $nombre, 'item' => zv_url_actual() ),
		),
	);
}

function zv_schema_pagina( $tipo ) {
	$h = home_url( '/' );
	return array(
		'@type'       => $tipo,
		'@id'         => zv_url_actual() . '#pagina',
		'url'         => zv_url_actual(),
		'name'        => wp_get_document_title(),
		'description' => zv_seo_descripcion(),
		'inLanguage'  => 'es-GT',
		'isPartOf'    => array( '@id' => $h . '#sitio' ),
		'about'       => array( '@id' => $h . ( 'AboutPage' === $tipo ? '#organizacion' : '#negocio' ) ),
	);
}

add_action( 'wp_head', function () {
	$plantilla = zv_plantilla_actual();
	if ( ! $plantilla ) {
		return;
	}
	$h      = home_url( '/' );
	$plugin = zv_hay_plugin_seo();
	$graph  = array();

	if ( ! $plugin ) {
		$graph[] = array(
			'@type'  => 'Organization',
			'@id'    => $h . '#organizacion',
			'name'   => 'ZENVAN Centroamérica',
			'url'    => $h,
			'logo'   => zv_asset( 'img/logo-zenvan.png' ),
			'sameAs' => array_values( wp_list_pluck( zv_redes(), 0 ) ),
		);
		$graph[] = array(
			'@type'     => 'WebSite',
			'@id'       => $h . '#sitio',
			'url'       => $h,
			'name'      => 'ZENVAN Centroamérica',
			'inLanguage' => 'es-GT',
			'publisher' => array( '@id' => $h . '#organizacion' ),
		);
	}

	switch ( $plantilla ) {
		case 'inicio':
			$graph[] = zv_schema_negocio();
			if ( ! $plugin ) {
				$pagina                       = zv_schema_pagina( 'WebPage' );
				$pagina['primaryImageOfPage'] = zv_asset( 'img/og-zenvan-maquinaria-pesada-guatemala.jpg' );
				$graph[]                      = $pagina;
			}
			$preguntas = zv_preguntas();
			if ( $preguntas ) {
				$graph[] = array(
					'@type'      => 'FAQPage',
					'@id'        => $h . '#preguntas',
					'mainEntity' => array_map( function ( $q ) {
						return array(
							'@type'          => 'Question',
							'name'           => $q['pregunta'],
							'acceptedAnswer' => array( '@type' => 'Answer', 'text' => trim( wp_strip_all_tags( $q['respuesta'] ) ) ),
						);
					}, $preguntas ),
				);
			}
			break;

		case 'catalogo':
			$items = array();
			foreach ( zv_equipos() as $i => $e ) {
				$nombre = false === stripos( $e['name'], $e['brand'] ) ? $e['name'] . ' ' . $e['brand'] : $e['name'];
				$prod   = array(
					'@type'         => 'Product',
					'name'          => $nombre,
					'description'   => $e['desc'],
					'category'      => $e['cat'],
					'brand'         => array( '@type' => 'Brand', 'name' => $e['brand'] ),
					'itemCondition' => 'https://schema.org/NewCondition',
					'image'         => $e['gallery'],
					'url'           => zv_url( 'catalogo' ) . '#' . $e['id'],
				);
				if ( $e['specs'] ) {
					$prod['additionalProperty'] = array_map( function ( $s ) {
						return array( '@type' => 'PropertyValue', 'name' => $s[0], 'value' => $s[1] );
					}, $e['specs'] );
				}
				$items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'item' => $prod );
			}
			$coleccion               = zv_schema_pagina( 'CollectionPage' );
			$coleccion['mainEntity'] = array( '@type' => 'ItemList', 'name' => 'Catálogo ZENVAN y GRIPT', 'numberOfItems' => count( $items ), 'itemListElement' => $items );
			if ( ! $plugin ) {
				$graph[] = zv_schema_migas( 'Catálogo' );
			}
			$graph[] = $coleccion;
			break;

		case 'nosotros':
			if ( ! $plugin ) {
				$graph[] = zv_schema_migas( 'Conócenos' );
				$graph[] = zv_schema_pagina( 'AboutPage' );
			}
			break;

		case 'contacto':
			if ( ! $plugin ) {
				$graph[] = zv_schema_migas( 'Contacto' );
				$graph[] = zv_schema_pagina( 'ContactPage' );
			}
			$graph[] = zv_schema_negocio();
			break;
	}

	if ( $graph ) {
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . "</script>\n";
	}
}, 30 );
