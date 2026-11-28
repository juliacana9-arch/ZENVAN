<?php
/**
 * Cabecera común: <head>, menú y botón de WhatsApp.
 */

defined( 'ABSPATH' ) || exit;

$zv_actual = zv_plantilla_actual();
$zv_menu   = array(
	'inicio'   => 'Inicio',
	'catalogo' => 'Catálogo',
	'nosotros' => 'Conócenos',
	'contacto' => 'Contacto',
);
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<script>
  // .anim: la intro oculta el contenido hasta animarlo (se quita si GSAP no carga en 3 s)
  (function(){
    var root = document.documentElement;
    root.classList.add('js', 'anim');
    setTimeout(function(){
      if (!(window.gsap && window.ScrollTrigger)) { root.classList.remove('anim'); }
    }, 3000);
  })();
</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="cursor-dot" id="cursorDot" aria-hidden="true"></div>

<?php if ( is_front_page() ) : ?>
<div class="preloader" id="preloader" aria-hidden="true">
  <img class="pre-logo" src="<?php echo esc_url( zv_asset( 'img/logo-zenvan.png' ) ); ?>" alt="" width="640" height="113">
  <div class="pre-bar"><span></span></div>
  <p class="pre-text">Preparando maquinaria…</p>
</div>
<?php endif; ?>

<a class="skip-link" href="#contenido">Saltar al contenido</a>

<header class="site-header">
  <nav class="nav" aria-label="Principal">
    <a class="nav-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( zv_asset( 'img/logo-zenvan.png' ) ); ?>" alt="ZENVAN Centroamérica, inicio" width="640" height="113"></a>
    <ul class="nav-links">
      <?php foreach ( $zv_menu as $clave => $texto ) : ?>
        <li><a href="<?php echo esc_url( zv_url( $clave ) ); ?>"<?php echo $clave === $zv_actual ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $texto ); ?></a></li>
      <?php endforeach; ?>
    </ul>
    <div class="nav-contact">
      <a class="nav-phone" href="<?php echo esc_url( zv_tel() ); ?>"><?php echo esc_html( zv_dato( 'telefono' ) ); ?></a>
      <a class="nav-wa" href="<?php echo esc_url( zv_wa( zv_dato( 'mensaje' ) ) ); ?>" <?php echo zv_ext(); // phpcs:ignore ?>>Escríbenos por WhatsApp</a>
    </div>
    <a class="nav-wa-icon" href="<?php echo esc_url( zv_wa( zv_dato( 'mensaje' ) ) ); ?>" <?php echo zv_ext(); // phpcs:ignore ?> aria-label="Escribir a ZENVAN por WhatsApp">
      <?php echo zv_icono( 'whatsapp' ); // phpcs:ignore ?>
    </a>
  </nav>
</header>

<main id="contenido">
