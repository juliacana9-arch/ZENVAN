<?php
/**
 * Template Name: Conócenos (ZENVAN)
 *
 * Los textos se editan en Páginas → Conócenos.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$zv_iconos_valores = array(
	'<path d="m11 17 2 2a1 1 0 1 0 3-3" pathLength="1"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4" pathLength="1"/><path d="m21 3 1 11h-2" pathLength="1"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3" pathLength="1"/><path d="M3 4h8" pathLength="1"/>',
	'<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" pathLength="1"/><path d="m9 12 2 2 4-4" pathLength="1"/>',
	'<path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z" pathLength="1"/><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z" pathLength="1"/><path d="M7 21h10" pathLength="1"/><path d="M12 3v18" pathLength="1"/><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2" pathLength="1"/>',
	'<path d="m12 14 4-4" pathLength="1"/><path d="M3.34 19a10 10 0 1 1 17.32 0" pathLength="1"/>',
);

zv_cabecera( get_the_title() );
?>

<section class="about" aria-labelledby="historia-title">
  <div class="about-grid">
    <?php echo zv_pila( 'nosotros', 'Fotos de maquinaria ZENVAN trabajando en obra' ); // phpcs:ignore -- escapado dentro ?>
    <div class="about-text">
      <h2 id="historia-title"><?php echo zv_inline( zv_f( 'about_titulo' ) ); // phpcs:ignore ?></h2>
      <?php echo zv_parrafos( zv_f( 'about_texto' ) ); // phpcs:ignore ?>
      <?php echo zv_datos_destacados(); // phpcs:ignore ?>
    </div>
  </div>
</section>

<section class="mv" aria-labelledby="mv-title">
  <div class="wrap">
    <h2 class="mv-title" id="mv-title"><?php echo zv_inline( zv_f( 'mv_titulo' ) ); // phpcs:ignore ?></h2>
    <div class="mv-grid">
      <div class="mv-block reveal">
        <h3><?php echo esc_html( zv_f( 'mision_titulo' ) ); ?></h3>
        <?php echo zv_parrafos( zv_f( 'mision' ) ); // phpcs:ignore ?>
      </div>
      <div class="mv-block reveal">
        <h3><?php echo esc_html( zv_f( 'vision_titulo' ) ); ?></h3>
        <?php echo zv_parrafos( zv_f( 'vision' ) ); // phpcs:ignore ?>
      </div>
    </div>
  </div>
</section>

<section class="values" aria-labelledby="valores-title">
  <div class="wrap">
    <div class="section-head">
      <h2 class="values-title" id="valores-title"><span class="line"><span><?php echo zv_inline( zv_f( 'val_titulo' ) ); // phpcs:ignore ?></span></span></h2>
      <?php if ( zv_f( 'val_texto' ) ) : ?><p class="values-lead"><?php echo zv_inline( zv_f( 'val_texto' ) ); // phpcs:ignore ?></p><?php endif; ?>
    </div>
    <ul class="value-list">
      <?php for ( $zv_i = 1; $zv_i <= 4; $zv_i++ ) : ?>
      <li class="value">
        <span class="value-line" aria-hidden="true"><span></span></span>
        <span class="value-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><?php echo $zv_iconos_valores[ $zv_i - 1 ]; // phpcs:ignore -- SVG fijo ?></svg></span>
        <h3><?php echo esc_html( zv_f( "val_{$zv_i}_titulo" ) ); ?></h3><p><?php echo zv_inline( zv_f( "val_{$zv_i}_texto" ) ); // phpcs:ignore ?></p>
      </li>
      <?php endfor; ?>
    </ul>
  </div>
</section>

<section class="audience" aria-labelledby="clientes-title">
  <div class="wrap audience-grid">
    <div>
      <h2 id="clientes-title"><?php echo zv_inline( zv_f( 'cli_titulo' ) ); // phpcs:ignore ?></h2>
      <ul class="audience-list">
        <?php for ( $zv_i = 1; $zv_i <= 3; $zv_i++ ) : ?>
          <?php if ( '' !== trim( zv_f( "cli_{$zv_i}_titulo" ) ) ) : ?>
          <li><h3><?php echo esc_html( zv_f( "cli_{$zv_i}_titulo" ) ); ?></h3><p><?php echo zv_inline( zv_f( "cli_{$zv_i}_texto" ) ); // phpcs:ignore ?></p></li>
          <?php endif; ?>
        <?php endfor; ?>
      </ul>
    </div>
    <div>
      <h2><?php echo zv_inline( zv_f( 'mar_titulo' ) ); // phpcs:ignore ?></h2>
      <div class="brand-list">
        <div class="brand-item reveal">
          <img src="<?php echo esc_url( zv_asset( 'img/logo-zenvan.png' ) ); ?>" alt="ZENVAN" width="640" height="113" loading="lazy" decoding="async">
          <p><?php echo zv_inline( zv_f( 'mar_zenvan' ) ); // phpcs:ignore ?></p>
        </div>
        <div class="brand-item reveal">
          <span class="brand-word">GRIPT</span>
          <p><?php echo zv_inline( zv_f( 'mar_gript' ) ); // phpcs:ignore ?></p>
        </div>
      </div>
      <?php if ( zv_f( 'mar_enlace' ) ) : ?>
      <a class="link-arrow" href="<?php echo esc_url( zv_url( 'catalogo' ) ); ?>"><?php echo esc_html( zv_f( 'mar_enlace' ) ); ?> <?php echo zv_icono( 'flecha' ); // phpcs:ignore ?></a>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php zv_cierre(); ?>

<?php
get_footer();
