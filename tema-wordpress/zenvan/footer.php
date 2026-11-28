<?php
/**
 * Pie de página común.
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<footer class="site-footer">
  <div class="foot-grid">
    <div class="foot-brand">
      <img src="<?php echo esc_url( zv_asset( 'img/logo-zenvan.png' ) ); ?>" alt="ZENVAN Centroamérica" width="640" height="113" loading="lazy" decoding="async">
      <p><?php echo esc_html( zv_dato( 'pie' ) ); ?></p>
    </div>
    <nav aria-label="Pie de página">
      <h2 class="foot-title">Navegación</h2>
      <ul>
        <li><a href="<?php echo esc_url( zv_url( 'inicio' ) ); ?>">Inicio</a></li>
        <li><a href="<?php echo esc_url( zv_url( 'catalogo' ) ); ?>">Catálogo de maquinaria</a></li>
        <li><a href="<?php echo esc_url( zv_url( 'nosotros' ) ); ?>">Conócenos</a></li>
        <li><a href="<?php echo esc_url( zv_url( 'contacto' ) ); ?>">Contacto</a></li>
      </ul>
    </nav>
    <div class="foot-contact">
      <h2 class="foot-title">Contacto</h2>
      <ul>
        <li><a href="<?php echo esc_url( zv_wa( zv_dato( 'mensaje' ) ) ); ?>" <?php echo zv_ext(); // phpcs:ignore ?>>WhatsApp</a></li>
        <li><a href="<?php echo esc_url( zv_tel() ); ?>"><?php echo esc_html( zv_dato( 'telefono' ) ); ?></a></li>
        <?php if ( zv_dato( 'correo' ) ) : ?>
          <li><a href="<?php echo esc_url( 'mailto:' . zv_dato( 'correo' ) ); ?>"><?php echo esc_html( zv_dato( 'correo' ) ); ?></a></li>
        <?php endif; ?>
      </ul>
    </div>
    <?php if ( zv_redes() ) : ?>
    <div>
      <h2 class="foot-title">Redes</h2>
      <ul class="foot-social">
        <?php foreach ( zv_redes() as $clave => $red ) : ?>
          <li><a href="<?php echo esc_url( $red[0] ); ?>" <?php echo zv_ext(); // phpcs:ignore ?>><?php echo zv_icono( $clave ); // phpcs:ignore ?><span><?php echo esc_html( $red[1] ); ?></span></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>
  </div>
  <div class="foot-bottom"><span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> ZENVAN Centroamérica</span></div>
</footer>

<a class="wa-float" href="<?php echo esc_url( zv_wa( zv_dato( 'mensaje' ) ) ); ?>" <?php echo zv_ext(); // phpcs:ignore ?> aria-label="Escribir a ZENVAN por WhatsApp">
  <?php echo zv_icono( 'whatsapp' ); // phpcs:ignore ?>
</a>

<?php wp_footer(); ?>
</body>
</html>
