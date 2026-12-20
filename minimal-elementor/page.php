<?php
/**
 * Pagina's.
 *
 * Met Elementor gebouwde pagina's krijgen géén container of titel van het
 * thema, zodat Elementor de volledige controle over de lay-out heeft.
 *
 * @package Minimal_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ! minimal_elementor_location( 'single' ) ) :
	while ( have_posts() ) :
		the_post();

		if ( minimal_elementor_is_built_with_elementor() ) :
			the_content();
		else :
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'container content-area content-area--narrow' ); ?>>
				<header class="entry-header"><?php the_title( '<h1 class="entry-title">', '</h1>' ); ?></header>
				<div class="entry-content">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
			</article>
			<?php
			if ( comments_open() || get_comments_number() ) {
				echo '<div class="container content-area--narrow">';
				comments_template();
				echo '</div>';
			}
		endif;
	endwhile;
endif;

get_footer();
