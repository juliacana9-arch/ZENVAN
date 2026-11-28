<?php
/**
 * Página no encontrada.
 */

defined( 'ABSPATH' ) || exit;

get_header();
zv_cabecera_simple( 'Página no encontrada', 'La dirección que buscas no existe o cambió.' );
?>
<section class="page-content">
  <div class="wrap prose">
    <p>Puedes volver al inicio, ver el catálogo de maquinaria o escribirnos por WhatsApp.</p>
    <p class="page-actions">
      <a class="btn btn-primary" href="<?php echo esc_url( zv_url( 'catalogo' ) ); ?>">Ver catálogo</a>
      <a class="link-arrow" href="<?php echo esc_url( home_url( '/' ) ); ?>">Ir al inicio <?php echo zv_icono( 'flecha' ); // phpcs:ignore ?></a>
    </p>
  </div>
</section>
<?php
get_footer();
