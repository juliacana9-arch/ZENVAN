<?php
/**
 * Template Name: Catálogo (ZENVAN)
 *
 * Los equipos se editan en el menú Equipos; los textos de esta página en Páginas → Catálogo.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$zv_equipos    = zv_equipos();
$zv_categorias = zv_categorias();
$zv_conteo     = array_count_values( wp_list_pluck( $zv_equipos, 'catSlug' ) );
$zv_marcas_hay = array_unique( wp_list_pluck( $zv_equipos, 'brandKey' ) );
$zv_total      = count( $zv_equipos );

zv_cabecera( get_the_title() );
?>

<section class="catalog-page" aria-label="Equipos disponibles">
  <div class="wrap">
    <div class="cat-toolbar" role="search">
      <div class="tb-row">
        <label class="tb-search"><?php echo zv_icono( 'buscar' ); // phpcs:ignore ?><span class="sr-only">Buscar equipo</span>
          <input id="catSearch" type="search" placeholder="Buscar por equipo, modelo o marca…" autocomplete="off" enterkeyhint="search">
        </label>
        <div class="seg" role="group" aria-label="Filtrar por marca">
          <span class="seg-thumb" aria-hidden="true"></span>
          <button class="seg-btn" type="button" data-brand="todas" aria-pressed="true">Todas</button>
          <?php foreach ( zv_marcas() as $zv_k => $zv_nombre ) : ?>
            <?php if ( in_array( $zv_k, $zv_marcas_hay, true ) ) : ?>
              <button class="seg-btn" type="button" data-brand="<?php echo esc_attr( $zv_k ); ?>" aria-pressed="false"><?php echo esc_html( $zv_nombre ); ?></button>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="tb-chips" role="group" aria-label="Filtrar por categoría">
          <button class="chip" type="button" data-cat="todos" aria-pressed="true">Todos <span class="chip-n"><?php echo (int) $zv_total; ?></span></button>
          <?php foreach ( $zv_categorias as $zv_t ) : ?>
            <?php if ( ! empty( $zv_conteo[ $zv_t->slug ] ) ) : ?>
              <button class="chip" type="button" data-cat="<?php echo esc_attr( $zv_t->slug ); ?>" aria-pressed="false"><?php echo esc_html( $zv_t->name ); ?> <span class="chip-n"><?php echo (int) $zv_conteo[ $zv_t->slug ]; ?></span></button>
            <?php endif; ?>
          <?php endforeach; ?>
      </div>
    </div>
    <div class="tb-status">
      <p id="filterCount" aria-live="polite"><?php echo esc_html( 1 === $zv_total ? '1 equipo' : $zv_total . ' equipos' ); ?></p>
      <button class="tb-reset" type="button" data-reset hidden>Limpiar filtros</button>
    </div>

    <ul class="pc-grid" id="catGrid">
      <?php foreach ( $zv_equipos as $zv_e ) : ?>
        <?php echo zv_tarjeta( $zv_e ); // phpcs:ignore -- escapado dentro ?>
      <?php endforeach; ?>
    </ul>
    <div class="cat-empty" id="catalogEmpty"<?php echo $zv_total ? ' hidden' : ''; ?>>
      <strong><?php echo esc_html( zv_f( 'vacio_titulo' ) ); ?></strong>
      <p><?php echo zv_inline( zv_f( 'vacio_texto' ) ); // phpcs:ignore ?></p>
      <div class="cat-empty-actions">
        <button class="tb-reset" type="button" data-reset>Ver todos los equipos</button>
        <a class="link-arrow" href="<?php echo esc_url( zv_wa( zv_f( 'vacio_mensaje' ) ) ); ?>" <?php echo zv_ext(); // phpcs:ignore ?>>Preguntar por WhatsApp <?php echo zv_icono( 'flecha' ); // phpcs:ignore ?></a>
      </div>
    </div>
    <?php if ( zv_f( 'nota' ) ) : ?><p class="catalog-note"><?php echo zv_inline( zv_f( 'nota' ) ); // phpcs:ignore ?></p><?php endif; ?>
  </div>
</section>

<?php zv_cierre(); ?>

<?php
// Datos para la ficha de cada equipo (los lee catalogo.js)
$zv_datos = array(
	'site'       => untrailingslashit( home_url() ),
	'catalogUrl' => zv_url( 'catalogo' ),
	'whatsapp'   => preg_replace( '/\D/', '', zv_dato( 'whatsapp' ) ),
	'warranty'   => zv_dato( 'garantia' ),
	'note'       => zv_dato( 'nota_equipo' ),
	'products'   => array_map( function ( $e ) {
		return array(
			'id'       => $e['id'],
			'name'     => $e['name'],
			'brand'    => $e['brand'],
			'brandKey' => $e['brandKey'],
			'cat'      => $e['cat'],
			'desc'     => $e['desc'],
			'specs'    => $e['specs'],
			'features' => $e['features'],
			'rent'     => $e['rent'],
			'pdf'      => $e['pdf'] ? $e['pdf'] : null,
			'pdfSize'  => $e['pdfSize'] ? $e['pdfSize'] : null,
			'warranty' => $e['warranty'],
			'note'     => $e['note'] ? $e['note'] : null,
			'gallery'  => $e['gallery'],
		);
	}, $zv_equipos ),
);
?>
<script type="application/json" id="catalogData"><?php echo wp_json_encode( $zv_datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP ); ?></script>

<dialog class="pd" id="productDialog" aria-labelledby="pdTitle">
  <div class="pd-scrim" aria-hidden="true"></div>
  <div class="pd-panel">
    <button class="pd-close" type="button" aria-label="Cerrar ficha del producto" autofocus><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
    <div class="pd-body">
      <div class="pd-gallery" aria-roledescription="carrusel" aria-label="Imágenes del producto">
        <div class="pd-viewer">
          <div class="pd-track" tabindex="0"></div>
          <button class="pd-nav pd-prev" type="button" aria-label="Imagen anterior"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg></button>
          <button class="pd-nav pd-next" type="button" aria-label="Imagen siguiente"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></button>
          <span class="pd-counter" aria-hidden="true"></span>
          <span class="pd-progress" aria-hidden="true"><span></span></span>
          <span class="pd-zoom-hint" aria-hidden="true"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg><span>Clic para acercar</span></span>
        </div>
        <div class="pd-thumbs"></div>
      </div>
      <div class="pd-info">
        <header class="pd-head">
          <h2 class="pd-title" id="pdTitle"></h2>
          <p class="pd-meta"></p>
        </header>
        <p class="pd-desc"></p>
        <div class="pd-actions">
          <a class="btn btn-primary pd-wa" href="<?php echo esc_url( zv_wa() ); ?>" <?php echo zv_ext(); // phpcs:ignore ?>><?php echo zv_icono( 'whatsapp' ); // phpcs:ignore ?>Cotizar por WhatsApp</a>
          <a class="btn btn-call" href="<?php echo esc_url( zv_tel() ); ?>" aria-label="Llamar a un asesor"><?php echo zv_icono( 'telefono' ); // phpcs:ignore ?><span class="btn-call-label">Llamar</span></a>
        </div>
        <div class="pd-details"></div>
        <p class="pd-note"></p>
        <nav class="pd-pager" aria-label="Otros equipos">
          <button class="pd-pg" type="button" data-go="prev"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg><span><small>Anterior</small><strong></strong></span></button>
          <button class="pd-pg" type="button" data-go="next"><span><small>Siguiente</small><strong></strong></span><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></button>
        </nav>
      </div>
    </div>
  </div>
</dialog>

<?php
get_footer();
