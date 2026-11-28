<?php
/**
 * Inicio. Los textos se editan en Páginas → Inicio.
 */

defined( 'ABSPATH' ) || exit;

get_header();

// Diapositivas con título (las vacías se ocultan)
$zv_slides = array();
for ( $i = 1; $i <= 4; $i++ ) {
	if ( '' !== trim( zv_f( "hero_{$i}_titulo" ) ) ) {
		$zv_slides[] = $i;
	}
}
if ( ! $zv_slides ) {
	$zv_slides = array( 1 ); // siempre queda al menos una diapositiva
}
$zv_total = count( $zv_slides );
$zv_iconos_razones = array(
	'<circle cx="12" cy="12" r="8" pathLength="1"/><circle cx="12" cy="12" r="2" pathLength="1"/><path d="M12 2v2M12 22v-2M17 20.66l-1-1.73M11 10.27 7 3.34M20.66 17l-1.73-1M3.34 7l1.73 1M14 12h8M2 12h2M20.66 7l-1.73 1M3.34 17l1.73-1M17 3.34l-1 1.73M11 13.73l-4 6.93" pathLength="1"/>',
	'<path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2" pathLength="1"/><path d="M15 18H9" pathLength="1"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14" pathLength="1"/><circle cx="17" cy="18" r="2" pathLength="1"/><circle cx="7" cy="18" r="2" pathLength="1"/>',
	'<path d="M3 11h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-5Zm0 0a9 9 0 1 1 18 0m0 0v5a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3Z" pathLength="1"/><path d="M21 16v2a4 4 0 0 1-4 4h-5" pathLength="1"/>',
	'<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" pathLength="1"/><path d="m9 12 2 2 4-4" pathLength="1"/>',
);
?>

<section class="hero" id="inicio" aria-roledescription="carrusel" aria-label="Maquinaria ZENVAN destacada">
  <div class="hero-scene" aria-hidden="true">
    <img class="hero-sky" src="<?php echo esc_url( zv_asset( 'img/cielo-atardecer-obra.webp' ) ); ?>" alt="" width="1440" height="825" fetchpriority="high" decoding="async">
  </div>

  <div class="hero-machine">
    <div class="excavator-rig">
      <div class="ground-shadow"></div>
      <?php
      $zv_tam = '(max-width: 900px) min(94vw, 560px), min(96vh, 60vw)';
      foreach ( array( 'brazo' => array( 'exc-arm', '' ), 'cuerpo' => array( 'exc-body', 'Excavadora ZENVAN ZE360C LC-9 de tecnología alemana' ) ) as $zv_parte => $zv_d ) :
          $zv_960 = zv_asset( "img/excavadora-zenvan-ze360c-{$zv_parte}-960.webp" );
          $zv_xl  = zv_asset( "img/excavadora-zenvan-ze360c-{$zv_parte}.webp" );
          ?>
      <img class="<?php echo esc_attr( $zv_d[0] ); ?>" src="<?php echo esc_url( $zv_960 ); ?>" srcset="<?php echo esc_url( $zv_960 ); ?> 960w, <?php echo esc_url( $zv_xl ); ?> 1205w" sizes="<?php echo esc_attr( $zv_tam ); ?>" alt="<?php echo esc_attr( $zv_d[1] ); ?>" width="1205" height="1259" decoding="async">
      <?php endforeach; ?>
      <span class="dust-trail t1"></span>
      <span class="dust-trail t2"></span>
      <span class="dust-trail t3"></span>
    </div>
  </div>

  <div class="hero-content">
    <div class="hero-slides" aria-live="off">
      <?php foreach ( $zv_slides as $zv_k => $zv_i ) :
          $zv_tag = 0 === $zv_k ? 'h1' : 'h2';
          ?>
      <article class="hero-slide<?php echo 0 === $zv_k ? ' is-active' : ''; ?>" role="group" aria-roledescription="diapositiva" aria-label="<?php echo esc_attr( ( $zv_k + 1 ) . ' de ' . $zv_total ); ?>"<?php echo 0 === $zv_k ? '' : ' aria-hidden="true" inert'; ?>>
        <<?php echo $zv_tag; ?> class="hero-title"><?php echo zv_lineas( zv_f( "hero_{$zv_i}_titulo" ) ); // phpcs:ignore ?></<?php echo $zv_tag; ?>>
        <?php if ( zv_f( "hero_{$zv_i}_texto" ) ) : ?><p class="hero-text"><?php echo zv_inline( zv_f( "hero_{$zv_i}_texto" ) ); // phpcs:ignore ?></p><?php endif; ?>
        <div class="hero-actions">
          <a class="btn btn-primary" href="<?php echo esc_url( zv_wa( zv_f( "hero_{$zv_i}_mensaje" ) ) ); ?>" <?php echo zv_ext(); // phpcs:ignore ?>>
            <?php echo zv_icono( 'whatsapp' ); // phpcs:ignore ?><?php echo esc_html( zv_f( "hero_{$zv_i}_boton" ) ); ?>
          </a>
          <?php if ( zv_f( "hero_{$zv_i}_enlace" ) ) : ?>
          <a class="link-arrow" href="<?php echo esc_url( zv_url( zv_f( "hero_{$zv_i}_destino" ) ) ); ?>"><?php echo esc_html( zv_f( "hero_{$zv_i}_enlace" ) ); ?> <?php echo zv_icono( 'flecha' ); // phpcs:ignore ?></a>
          <?php endif; ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="hero-controls"<?php echo $zv_total < 2 ? ' hidden' : ''; ?>>
    <button class="hero-arrow hero-prev" type="button" aria-label="Diapositiva anterior">
      <svg viewBox="0 0 40 16" aria-hidden="true"><path d="M39 8H2M9 1 2 8l7 7"/></svg>
    </button>
    <div class="hero-status">
      <div class="hero-counter" aria-hidden="true"><span class="counter-now"><span class="counter-num">01</span></span><span class="counter-total">/<?php echo esc_html( sprintf( '%02d', $zv_total ) ); ?></span></div>
      <div class="hero-progress" aria-hidden="true"><span></span></div>
      <button class="hero-pause" type="button" aria-label="Pausar presentación" aria-pressed="false">
        <svg class="i-pause" viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="4" width="5" height="16" rx="1"/><rect x="14" y="4" width="5" height="16" rx="1"/></svg>
        <svg class="i-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4.5v15l12.5-7.5z"/></svg>
      </button>
    </div>
    <button class="hero-arrow hero-next" type="button" aria-label="Diapositiva siguiente">
      <svg viewBox="0 0 40 16" aria-hidden="true"><path d="M1 8h37M31 1l7 7-7 7"/></svg>
    </button>
  </div>
</section>

<div class="hazard" aria-hidden="true"></div>

<section class="about" id="nosotros" aria-labelledby="about-title">
  <div class="about-grid">
    <?php echo zv_pila( 'inicio', 'Fotos de maquinaria ZENVAN' ); // phpcs:ignore -- escapado dentro ?>
    <div class="about-text">
      <h2 id="about-title"><?php echo zv_inline( zv_f( 'about_titulo' ) ); // phpcs:ignore ?></h2>
      <?php echo zv_parrafos( zv_f( 'about_texto' ) ); // phpcs:ignore ?>
      <?php echo zv_datos_destacados(); // phpcs:ignore ?>
      <?php if ( zv_f( 'about_enlace' ) ) : ?>
      <a class="link-arrow" href="<?php echo esc_url( zv_url( 'nosotros' ) ); ?>"><?php echo esc_html( zv_f( 'about_enlace' ) ); ?> <?php echo zv_icono( 'flecha' ); // phpcs:ignore ?></a>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="why" id="por-que-zenvan" aria-labelledby="why-title">
  <div class="why-grid">
    <div class="why-aside">
      <div class="why-sticky">
        <h2 class="why-title" id="why-title"><?php echo zv_lineas( zv_f( 'why_titulo' ) ); // phpcs:ignore ?></h2>
        <?php if ( zv_f( 'why_texto' ) ) : ?><p class="why-lead"><?php echo zv_inline( zv_f( 'why_texto' ) ); // phpcs:ignore ?></p><?php endif; ?>
        <nav class="why-nav" aria-label="Razones para elegir ZENVAN">
          <span class="why-rail" aria-hidden="true"><span class="why-rail-fill"></span></span>
          <ul>
            <?php for ( $zv_i = 1; $zv_i <= 4; $zv_i++ ) : ?>
              <li><a href="#razon-<?php echo (int) $zv_i; ?>"><?php echo esc_html( zv_f( "why_{$zv_i}_titulo" ) ); ?></a></li>
            <?php endfor; ?>
          </ul>
        </nav>
        <a class="link-arrow" href="<?php echo esc_url( zv_wa( zv_f( 'why_mensaje' ) ) ); ?>" <?php echo zv_ext(); // phpcs:ignore ?>><?php echo esc_html( zv_f( 'why_boton' ) ); ?> <?php echo zv_icono( 'flecha' ); // phpcs:ignore ?></a>
      </div>
    </div>
    <ul class="why-list">
      <?php for ( $zv_i = 1; $zv_i <= 4; $zv_i++ ) : ?>
      <li class="why-item" id="razon-<?php echo (int) $zv_i; ?>">
        <span class="why-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><?php echo $zv_iconos_razones[ $zv_i - 1 ]; // phpcs:ignore -- SVG fijo ?></svg></span>
        <h3><?php echo esc_html( zv_f( "why_{$zv_i}_titulo" ) ); ?></h3>
        <p><?php echo zv_inline( zv_f( "why_{$zv_i}_texto" ) ); // phpcs:ignore ?></p>
      </li>
      <?php endfor; ?>
    </ul>
  </div>
</section>

<?php $zv_destacados = array_slice( zv_equipos( true ), 0, 8 ); ?>
<?php if ( $zv_destacados ) : ?>
<section class="catalog" id="catalogo" aria-labelledby="catalog-title">
  <div class="wrap">
    <div class="section-head">
      <h2 id="catalog-title"><?php echo zv_inline( zv_f( 'cat_titulo' ) ); // phpcs:ignore ?></h2>
      <?php if ( zv_f( 'cat_texto' ) ) : ?><p><?php echo zv_inline( zv_f( 'cat_texto' ) ); // phpcs:ignore ?></p><?php endif; ?>
    </div>
    <ul class="pc-grid pc-grid--home">
      <?php foreach ( $zv_destacados as $zv_e ) : ?>
        <?php echo zv_tarjeta( $zv_e, true ); // phpcs:ignore -- escapado dentro ?>
      <?php endforeach; ?>
    </ul>
    <?php if ( zv_f( 'cat_enlace' ) ) : ?>
    <a class="link-arrow catalog-more" href="<?php echo esc_url( zv_url( 'catalogo' ) ); ?>"><?php echo esc_html( zv_f( 'cat_enlace' ) ); ?> <?php echo zv_icono( 'flecha' ); // phpcs:ignore ?></a>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php $zv_preguntas = zv_preguntas(); ?>
<?php if ( $zv_preguntas ) : ?>
<section class="faq" id="preguntas" aria-labelledby="faq-title">
  <div class="faq-grid">
    <div class="faq-intro">
      <h2 id="faq-title"><?php echo zv_inline( zv_f( 'faq_titulo' ) ); // phpcs:ignore ?></h2>
      <?php
      $zv_faq = zv_inline( zv_f( 'faq_texto' ) );
      $zv_faq = preg_replace( '/\[(.+?)\]/u', '<a href="' . esc_url( zv_url( 'contacto' ) ) . '">$1</a>', $zv_faq );
      if ( $zv_faq ) {
          echo '<p>' . $zv_faq . '</p>'; // phpcs:ignore -- escapado por zv_inline
      }
      ?>
    </div>
    <div class="faq-list">
      <?php foreach ( $zv_preguntas as $zv_q ) : ?>
      <details>
        <summary><?php echo esc_html( $zv_q['pregunta'] ); ?><?php echo zv_icono( 'mas' ); // phpcs:ignore ?></summary>
        <?php echo $zv_q['respuesta']; // phpcs:ignore -- wp_kses_post ?>
      </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php zv_cierre(); ?>

<?php
get_footer();
