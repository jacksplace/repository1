<?php
/**
 * Hoofdtemplate (blog, archief, zoekresultaten).
 *
 * @package Minimal_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ! minimal_elementor_location( 'archive' ) ) :
	?>
	<div class="container content-area">
		<?php if ( is_home() && is_front_page() ) : ?>
			<h1 class="screen-reader-text"><?php bloginfo( 'name' ); ?></h1>
		<?php elseif ( is_home() ) : ?>
			<header class="page-header"><h1 class="page-title"><?php single_post_title(); ?></h1></header>
		<?php elseif ( is_archive() ) : ?>
			<header class="page-header">
				<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
				<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
			</header>
		<?php elseif ( is_search() ) : ?>
			<header class="page-header">
				<h1 class="page-title">
					<?php
					/* translators: %s: zoekterm */
					printf( esc_html__( 'Zoekresultaten voor: %s', 'minimal-elementor' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
					?>
				</h1>
				<?php get_search_form(); ?>
			</header>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="post-list">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'excerpt' );
				endwhile;
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'prev_text' => __( '&larr; Vorige', 'minimal-elementor' ),
					'next_text' => __( 'Volgende &rarr;', 'minimal-elementor' ),
				)
			);
		else :
			?>
			<p><?php esc_html_e( 'Er is niets gevonden.', 'minimal-elementor' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
	<?php
endif;

get_footer();
