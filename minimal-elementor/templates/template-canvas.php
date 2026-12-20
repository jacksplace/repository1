<?php
/**
 * Template Name: Canvas (leeg)
 * Template Post Type: page, post
 *
 * Volledig lege pagina zonder header en footer – ideaal voor landingspagina's
 * die volledig in Elementor worden opgebouwd.
 *
 * @package Minimal_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'template-canvas' ); ?>>
<?php
wp_body_open();

while ( have_posts() ) :
	the_post();
	the_content();
endwhile;

wp_footer();
?>
</body>
</html>
