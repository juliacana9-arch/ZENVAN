<?php
/**
 * Páginas comunes (por ejemplo, Política de privacidad): título y el contenido escrito en el editor.
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	zv_cabecera_simple( get_the_title() );
	?>
	<section class="page-content">
	  <div class="wrap prose"><?php the_content(); ?></div>
	</section>
	<?php
endwhile;
get_footer();
