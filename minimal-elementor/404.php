<?php
/**
 * 404-pagina.
 *
 * @package Minimal_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ! minimal_elementor_location( 'single' ) ) :
	?>
	<div class="container content-area content-area--narrow error-404">
		<h1 class="page-title"><?php esc_html_e( 'Pagina niet gevonden', 'minimal-elementor' ); ?></h1>
		<p><?php esc_html_e( 'De pagina die je zoekt bestaat niet (meer). Probeer te zoeken:', 'minimal-elementor' ); ?></p>
		<?php get_search_form(); ?>
		<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '&larr; Terug naar home', 'minimal-elementor' ); ?></a></p>
	</div>
	<?php
endif;

get_footer();
