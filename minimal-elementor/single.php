<?php
/**
 * Enkel bericht.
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
				<header class="entry-header">
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
					<?php if ( 'post' === get_post_type() ) { minimal_elementor_posted_on(); } ?>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="entry-thumbnail"><?php
					// Meestal het grootste element in beeld (LCP): direct en met voorrang laden.
					the_post_thumbnail(
						'large',
						array(
							'loading'       => 'eager',
							'fetchpriority' => 'high',
						)
					);
					?></figure>
				<?php endif; ?>

				<div class="entry-content">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>

				<footer class="entry-footer">
					<?php the_tags( '<div class="tags">', ' ', '</div>' ); ?>
				</footer>

				<?php
				the_post_navigation(
					array(
						'prev_text' => '&larr; %title',
						'next_text' => '%title &rarr;',
					)
				);
				?>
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
