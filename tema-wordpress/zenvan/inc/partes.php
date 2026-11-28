<?php
/**
 * Piezas que se repiten en varias páginas.
 */

defined( 'ABSPATH' ) || exit;

/** Fotos de respaldo de una pila (las que trae el tema), por si el campo está vacío. */
function zv_pila_respaldo( $pagina ) {
	$out = array();
	foreach ( (array) ( zv_seed()['pilas'][ $pagina ] ?? array() ) as $f ) {
		if ( file_exists( ZV_DIR . '/seed/' . $f['file'] ) ) {
			$out[] = array( 'src' => get_theme_file_uri( 'seed/' . $f['file'] ), 'alt' => $f['alt'], 'caption' => $f['caption'], 'w' => 1080, 'h' => 1350 );
		}
	}
	return $out;
}

/** Pila de fotos: al tocar, la de arriba se va al fondo y aparece la siguiente. */
function zv_pila( $pagina, $etiqueta ) {
	$fotos = zv_imagenes( zv_f( 'about_fotos' ), zv_pila_respaldo( $pagina ) );
	if ( ! $fotos ) {
		return '';
	}
	$pie = function ( $f ) {
		return $f['caption'] ? $f['caption'] : $f['alt'];
	};
	if ( 1 === count( $fotos ) ) {
		return '<figure class="about-media">' . zv_img( $fotos[0] ) . ( $pie( $fotos[0] ) ? '<figcaption>' . esc_html( $pie( $fotos[0] ) ) . '</figcaption>' : '' ) . '</figure>';
	}
	$total = count( $fotos );
	$html  = '<figure class="about-media about-media--portrait">';
	$html .= '<div class="stack stack--portrait" data-stack role="group" aria-label="' . esc_attr( $etiqueta ) . '">';
	$html .= '<button class="stack-hit" type="button" aria-label="Ver la siguiente foto"></button>';
	foreach ( $fotos as $i => $f ) {
		$html .= '<div class="stack-card" data-depth="' . min( $i, 4 ) . '" data-caption="' . esc_attr( $pie( $f ) ) . '">';
		$html .= zv_img( $f, array( 'sizes' => '(max-width: 900px) 80vw, 390px', 'draggable' => 'false' ) );
		$html .= '</div>';
	}
	$html .= '</div>';
	$html .= '<figcaption class="stack-caption"><span class="stack-name" aria-live="polite">' . esc_html( $pie( $fotos[0] ) ) . '</span>';
	$html .= '<span class="stack-meta" aria-hidden="true"><span class="stack-count">01 / ' . sprintf( '%02d', $total ) . '</span>';
	$html .= '<span class="stack-hint"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="7" width="13" height="13" rx="2.5"/><path d="M8 4h10a3 3 0 0 1 3 3v10"/></svg><span class="hint-mouse">Haz clic en la foto</span><span class="hint-touch">Toca la foto</span></span></span></figcaption>';
	return $html . '</figure>';
}

/** Tres datos destacados (3 años, Todo el país…). */
function zv_datos_destacados() {
	$html = '';
	for ( $i = 1; $i <= 3; $i++ ) {
		$num = zv_f( "about_{$i}_num" );
		if ( '' === trim( $num ) ) {
			continue;
		}
		$html .= '<li><strong>' . esc_html( $num ) . '</strong><span>' . esc_html( zv_f( "about_{$i}_texto" ) ) . '</span></li>';
	}
	return $html ? '<ul class="facts">' . $html . '</ul>' : '';
}

/** Cabecera de las páginas interiores (atardecer, migas y título). */
function zv_cabecera( $nombre ) {
	?>
	<section class="page-hero" aria-labelledby="page-title">
	  <div class="page-hero-scene" aria-hidden="true">
	    <img src="<?php echo esc_url( zv_asset( 'img/cielo-atardecer-obra.webp' ) ); ?>" alt="" width="1440" height="825" fetchpriority="high" decoding="async">
	  </div>
	  <div class="page-hero-inner">
	    <nav class="breadcrumb" aria-label="Ruta de navegación">
	      <ol><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a></li><li aria-current="page"><?php echo esc_html( $nombre ); ?></li></ol>
	    </nav>
	    <h1 class="page-title" id="page-title"><?php echo zv_lineas( zv_f( 'hero_titulo' ) ); // phpcs:ignore -- zv_lineas escapa ?></h1>
	    <?php if ( zv_f( 'hero_texto' ) ) : ?><p class="page-lead"><?php echo zv_inline( zv_f( 'hero_texto' ) ); // phpcs:ignore ?></p><?php endif; ?>
	  </div>
	</section>
	<?php
}

/** Bloque final con el logo y el botón de WhatsApp. */
function zv_cierre() {
	$enlace = zv_f( 'cta_enlace' );
	?>
	<section class="cta" aria-labelledby="cta-title">
	  <img class="cta-bg" src="<?php echo esc_url( zv_asset( 'img/obra-maquinaria-pesada-guatemala-fondo.webp' ) ); ?>" alt="" width="720" height="480" loading="lazy" decoding="async">
	  <div class="cta-inner">
	    <img class="cta-logo" src="<?php echo esc_url( zv_asset( 'img/logo-zenvan.png' ) ); ?>" alt="ZENVAN" width="640" height="113" loading="lazy" decoding="async">
	    <h2 id="cta-title"><?php echo zv_inline( zv_f( 'cta_titulo' ) ); // phpcs:ignore ?></h2>
	    <?php if ( zv_f( 'cta_texto' ) ) : ?><p><?php echo zv_inline( zv_f( 'cta_texto' ) ); // phpcs:ignore ?></p><?php endif; ?>
	    <?php if ( $enlace ) : ?><div class="cta-actions"><?php endif; ?>
	    <a class="btn btn-primary" href="<?php echo esc_url( zv_wa( zv_f( 'cta_mensaje' ) ) ); ?>" <?php echo zv_ext(); // phpcs:ignore ?>>
	      <?php echo zv_icono( 'whatsapp' ); // phpcs:ignore ?><?php echo esc_html( zv_f( 'cta_boton' ) ); ?>
	    </a>
	    <?php if ( $enlace ) : ?>
	      <a class="link-arrow" href="<?php echo esc_url( zv_url( 'contacto' ) ); ?>"><?php echo esc_html( $enlace ); ?> <?php echo zv_icono( 'flecha' ); // phpcs:ignore ?></a>
	    </div>
	    <?php endif; ?>
	  </div>
	</section>
	<?php
}
