<?php
/**
 * Cabecera sencilla para páginas sin plantilla del tema (Política de privacidad, 404…).
 */

defined( 'ABSPATH' ) || exit;

function zv_cabecera_simple( $titulo, $texto = '' ) {
	?>
	<section class="page-hero" aria-labelledby="page-title">
	  <div class="page-hero-scene" aria-hidden="true">
	    <img src="<?php echo esc_url( zv_asset( 'img/cielo-atardecer-obra.webp' ) ); ?>" alt="" width="1440" height="825" fetchpriority="high" decoding="async">
	  </div>
	  <div class="page-hero-inner">
	    <nav class="breadcrumb" aria-label="Ruta de navegación">
	      <ol><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a></li><li aria-current="page"><?php echo esc_html( $titulo ); ?></li></ol>
	    </nav>
	    <h1 class="page-title" id="page-title"><span class="line"><span><?php echo esc_html( $titulo ); ?></span></span></h1>
	    <?php if ( $texto ) : ?><p class="page-lead"><?php echo esc_html( $texto ); ?></p><?php endif; ?>
	  </div>
	</section>
	<?php
}
