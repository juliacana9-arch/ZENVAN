<?php
/**
 * Template Name: Contacto (ZENVAN)
 *
 * Los textos se editan en Páginas → Contacto; la dirección, teléfono y redes en ZENVAN → Datos de la empresa.
 */

defined( 'ABSPATH' ) || exit;

get_header();
zv_cabecera( get_the_title() );
?>

<section class="contact" aria-label="Datos de contacto y formulario">
  <div class="contact-grid">
    <div class="contact-info">
      <h2><?php echo zv_inline( zv_f( 'info_titulo' ) ); // phpcs:ignore ?></h2>
      <?php echo zv_parrafos( zv_f( 'info_texto' ) ); // phpcs:ignore ?>
      <ul class="info-list">
        <?php if ( zv_direccion() ) : ?>
        <li class="info-row">
          <span class="info-icon"><?php echo zv_icono( 'ubicacion' ); // phpcs:ignore ?></span>
          <div><p class="info-label">Dirección</p><address class="info-value"><?php echo esc_html( zv_direccion() ); ?></address></div>
        </li>
        <?php endif; ?>
        <li class="info-row">
          <span class="info-icon"><?php echo zv_icono( 'whatsapp' ); // phpcs:ignore ?></span>
          <div><p class="info-label">WhatsApp</p><a class="info-value" href="<?php echo esc_url( zv_wa( zv_dato( 'mensaje' ) ) ); ?>" <?php echo zv_ext(); // phpcs:ignore ?>>Escríbenos directo</a></div>
        </li>
        <li class="info-row">
          <span class="info-icon"><?php echo zv_icono( 'telefono' ); // phpcs:ignore ?></span>
          <div><p class="info-label">Teléfono</p><a class="info-value" href="<?php echo esc_url( zv_tel() ); ?>"><?php echo esc_html( zv_dato( 'telefono' ) ); ?></a></div>
        </li>
        <?php if ( zv_dato( 'correo' ) ) : ?>
        <li class="info-row">
          <span class="info-icon"><?php echo zv_icono( 'correo' ); // phpcs:ignore ?></span>
          <div><p class="info-label">Correo</p><a class="info-value" href="<?php echo esc_url( 'mailto:' . zv_dato( 'correo' ) ); ?>"><?php echo esc_html( zv_dato( 'correo' ) ); ?></a></div>
        </li>
        <?php endif; ?>
        <?php if ( zv_redes() ) : ?>
        <li class="info-row">
          <span class="info-icon"><?php echo zv_icono( 'instagram' ); // phpcs:ignore ?></span>
          <div><p class="info-label">Redes sociales</p>
            <p class="info-social"><?php foreach ( zv_redes() as $zv_k => $zv_red ) : ?><a href="<?php echo esc_url( $zv_red[0] ); ?>" <?php echo zv_ext(); // phpcs:ignore ?>><?php echo zv_icono( $zv_k ); // phpcs:ignore ?><span><?php echo esc_html( $zv_red[1] ); ?></span></a><?php endforeach; ?></p></div>
        </li>
        <?php endif; ?>
      </ul>
      <?php if ( zv_dato( 'mapa' ) ) : ?>
      <div class="contact-map">
        <div class="map-frame"><iframe src="<?php echo esc_url( zv_mapa_embed() ); ?>" title="Mapa de la ubicación de ZENVAN Centroamérica" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
        <a class="btn btn-primary" href="<?php echo esc_url( zv_como_llegar() ); ?>" <?php echo zv_ext(); // phpcs:ignore ?>>Cómo llegar</a>
      </div>
      <?php endif; ?>
    </div>

    <form class="contact-form reveal" id="contactForm" novalidate aria-labelledby="form-title" data-wa="<?php echo esc_attr( preg_replace( '/\D/', '', zv_dato( 'whatsapp' ) ) ); ?>" data-saludo="<?php echo esc_attr( zv_f( 'form_saludo' ) ); ?>">
      <h2 id="form-title"><?php echo zv_inline( zv_f( 'form_titulo' ) ); // phpcs:ignore ?></h2>
      <?php if ( zv_f( 'form_texto' ) ) : ?><p class="form-intro"><?php echo zv_inline( zv_f( 'form_texto' ) ); // phpcs:ignore ?></p><?php endif; ?>
      <div class="field">
        <label for="f-nombre">Nombre</label>
        <input id="f-nombre" name="nombre" type="text" autocomplete="name" placeholder="Tu nombre" required minlength="2" aria-describedby="e-nombre" data-error="Escribe tu nombre.">
        <p class="field-error" id="e-nombre"></p>
      </div>
      <div class="field">
        <label for="f-empresa">Empresa <span class="opt">(opcional)</span></label>
        <input id="f-empresa" name="empresa" type="text" autocomplete="organization" placeholder="Nombre de tu empresa">
      </div>
      <div class="field">
        <label for="f-telefono">Teléfono</label>
        <input id="f-telefono" name="telefono" type="tel" inputmode="tel" autocomplete="tel" placeholder="Tu número" required aria-describedby="e-telefono" data-error="Escribe un teléfono de al menos 8 dígitos.">
        <p class="field-error" id="e-telefono"></p>
      </div>
      <?php $zv_opciones = zv_renglones( zv_f( 'form_opciones' ) ); ?>
      <?php if ( $zv_opciones ) : ?>
      <div class="field">
        <label for="f-maquina">¿Qué máquina te interesa?</label>
        <select id="f-maquina" name="maquina">
          <?php foreach ( $zv_opciones as $zv_o ) : ?><option><?php echo esc_html( $zv_o ); ?></option><?php endforeach; ?>
        </select>
      </div>
      <?php endif; ?>
      <div class="field">
        <label for="f-mensaje">Mensaje <span class="opt">(opcional)</span></label>
        <textarea id="f-mensaje" name="mensaje" placeholder="Cuéntanos sobre tu proyecto"></textarea>
      </div>
      <button class="btn btn-primary" type="submit">
        <?php echo zv_icono( 'whatsapp' ); // phpcs:ignore ?>Enviar por WhatsApp
      </button>
      <?php if ( zv_f( 'form_nota' ) ) : ?><p class="form-note"><?php echo esc_html( zv_f( 'form_nota' ) ); ?></p><?php endif; ?>
      <p class="form-status" id="formStatus" role="status" aria-live="polite"></p>
    </form>
  </div>
</section>

<?php
get_footer();
