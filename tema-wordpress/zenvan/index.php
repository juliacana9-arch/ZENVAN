<?php
/**
 * Respaldo general de WordPress: muestra el contenido con el diseño del sitio.
 */

defined( 'ABSPATH' ) || exit;

get_header();
zv_cabecera_simple( is_singular() ? get_the_title() : wp_get_document_title() );
?>
<section class="page-content">
  <div class="wrap prose">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<?php if ( ! is_singular() ) : ?><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php endif; ?>
			<?php is_singular() ? the_content() : the_excerpt(); ?>
		<?php endwhile; ?>
	<?php else : ?>
		<p>No hay contenido aquí todavía. <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Volver al inicio</a>.</p>
	<?php endif; ?>
  </div>
</section>
<?php
get_footer();
