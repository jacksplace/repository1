<?php
/**
 * Minimal Elementor – child theme van Hello Elementor.
 *
 * Hello Elementor levert de templates, de header/footer en de Elementor-
 * integratie. Dit child theme voegt daar snelheids- en SEO-optimalisaties
 * aan toe (zie inc/performance.php en inc/seo.php).
 *
 * @package Minimal_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MINIMAL_ELEMENTOR_VERSION', '2.0.0' );

/**
 * Vertalingen van het child theme laden.
 */
function minimal_elementor_setup() {
	load_child_theme_textdomain( 'minimal-elementor', get_stylesheet_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'minimal_elementor_setup' );

/**
 * Eigen CSS uit style.css alleen laden als daar echt regels in staan.
 * De stylesheet wordt dan inline gezet, zodat er geen extra verzoek is.
 */
function minimal_elementor_child_css() {
	$css = minimal_elementor_minify_css_file( get_stylesheet_directory() . '/style.css' );
	if ( '' === $css ) {
		return;
	}
	wp_register_style( 'minimal-elementor', false, array(), MINIMAL_ELEMENTOR_VERSION );
	wp_enqueue_style( 'minimal-elementor' );
	wp_add_inline_style( 'minimal-elementor', $css );
}
add_action( 'wp_enqueue_scripts', 'minimal_elementor_child_css', 30 );

/**
 * Leest een CSS-bestand en geeft een geminificeerde versie terug (zonder
 * commentaar). Gecachet in een transient zolang het bestand niet wijzigt.
 *
 * @param string $path Absoluut pad naar het CSS-bestand.
 * @return string
 */
function minimal_elementor_minify_css_file( $path ) {
	if ( ! is_readable( $path ) ) {
		return '';
	}
	$key    = 'minimal_elementor_css_' . md5( $path . filemtime( $path ) . MINIMAL_ELEMENTOR_VERSION );
	$cached = get_transient( $key );
	if ( false !== $cached ) {
		return $cached;
	}
	$css = (string) file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$css = preg_replace( '#/\*.*?\*/#s', '', $css );
	$css = preg_replace( '/\s+/', ' ', $css );
	$css = preg_replace( '/\s*([{};,>])\s*/', '$1', $css );
	$css = str_replace( ';}', '}', trim( $css ) );
	set_transient( $key, $css, WEEK_IN_SECONDS );
	return $css;
}

/**
 * Is de (opgevraagde) post met Elementor gebouwd?
 *
 * @param int|null $post_id Post ID.
 * @return bool
 */
function minimal_elementor_is_built_with_elementor( $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = is_singular() ? get_queried_object_id() : get_the_ID();
	}
	if ( ! $post_id || ! did_action( 'elementor/loaded' ) ) {
		return false;
	}
	return (bool) get_post_meta( $post_id, '_elementor_edit_mode', true );
}

require get_stylesheet_directory() . '/inc/performance.php';
require get_stylesheet_directory() . '/inc/seo.php';
