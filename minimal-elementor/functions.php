<?php
/**
 * Minimal Elementor – functies en definities.
 *
 * @package Minimal_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MINIMAL_ELEMENTOR_VERSION', '1.0.0' );

if ( ! isset( $content_width ) ) {
	$content_width = 1140;
}

/**
 * Thema-ondersteuning registreren.
 */
function minimal_elementor_setup() {
	load_theme_textdomain( 'minimal-elementor', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// WooCommerce-basisondersteuning (handig in combinatie met Elementor Pro).
	add_theme_support( 'woocommerce' );

	register_nav_menus(
		array(
			'primary' => __( 'Hoofdmenu', 'minimal-elementor' ),
			'footer'  => __( 'Footermenu', 'minimal-elementor' ),
		)
	);
}
add_action( 'after_setup_theme', 'minimal_elementor_setup' );

/**
 * Stijlen en scripts laden.
 */
function minimal_elementor_assets() {
	wp_enqueue_style(
		'minimal-elementor',
		get_template_directory_uri() . '/assets/css/theme.css',
		array(),
		MINIMAL_ELEMENTOR_VERSION
	);

	wp_enqueue_script(
		'minimal-elementor-navigation',
		get_template_directory_uri() . '/assets/js/navigation.js',
		array(),
		MINIMAL_ELEMENTOR_VERSION,
		array( 'strategy' => 'defer', 'in_footer' => true )
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'minimal_elementor_assets' );

/**
 * Widgetgebied voor de footer (alleen gebruikt als er geen Elementor-footer is).
 */
function minimal_elementor_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'Footer', 'minimal-elementor' ),
			'id'            => 'footer-1',
			'description'   => __( 'Widgets in de standaard footer.', 'minimal-elementor' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'minimal_elementor_widgets' );

/**
 * Elementor Pro Theme Builder: alle standaardlocaties registreren
 * (header, footer, single, archive).
 *
 * @param \ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $manager Locatiebeheer.
 */
function minimal_elementor_register_locations( $manager ) {
	$manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'minimal_elementor_register_locations' );

/**
 * Hulpfunctie: rendert een Elementor-locatie als die bestaat.
 *
 * @param string $location header|footer|single|archive.
 * @return bool True als Elementor de locatie heeft gerenderd.
 */
function minimal_elementor_location( $location ) {
	return function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( $location );
}

/**
 * Elementor standaardinstellingen: thema-kleuren/fonts niet overschrijven
 * en Elementor laten bepalen. Wordt alleen bij activatie gezet.
 */
function minimal_elementor_on_switch() {
	if ( false === get_option( 'elementor_disable_color_schemes', false ) ) {
		update_option( 'elementor_disable_color_schemes', 'yes' );
	}
	if ( false === get_option( 'elementor_disable_typography_schemes', false ) ) {
		update_option( 'elementor_disable_typography_schemes', 'yes' );
	}
	if ( false === get_option( 'elementor_container_width', false ) ) {
		update_option( 'elementor_container_width', 1140 );
	}
}
add_action( 'after_switch_theme', 'minimal_elementor_on_switch' );

/**
 * Body-klasse zodat de standaard-paginatitel verborgen kan worden
 * op pagina's die met Elementor zijn gebouwd.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function minimal_elementor_body_classes( $classes ) {
	if ( is_singular() && minimal_elementor_is_built_with_elementor() ) {
		$classes[] = 'is-elementor-page';
	}
	return $classes;
}
add_filter( 'body_class', 'minimal_elementor_body_classes' );

/**
 * Controleert of de huidige post met Elementor is gebouwd.
 *
 * @param int|null $post_id Post ID.
 * @return bool
 */
function minimal_elementor_is_built_with_elementor( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( ! $post_id || ! did_action( 'elementor/loaded' ) ) {
		return false;
	}
	return (bool) get_post_meta( $post_id, '_elementor_edit_mode', true );
}

/**
 * Fallback voor wp_body_open bij oudere WordPress-versies.
 */
if ( ! function_exists( 'wp_body_open' ) ) {
	function wp_body_open() { // phpcs:ignore
		do_action( 'wp_body_open' );
	}
}

require get_template_directory() . '/inc/template-tags.php';
