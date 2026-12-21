<?php
/**
 * Snelheidsoptimalisaties bovenop Hello Elementor.
 *
 * Alles hieronder kan per onderdeel worden uitgezet met de filter
 * `minimal_elementor_performance`, bijvoorbeeld in een child theme:
 *
 *     add_filter( 'minimal_elementor_performance', function ( $opts ) {
 *         $opts['disable_emojis'] = false;
 *         return $opts;
 *     } );
 *
 * @package Minimal_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Instellingen voor de optimalisaties.
 *
 * @return array<string,bool>
 */
function minimal_elementor_perf_options() {
	static $opts = null;
	if ( null === $opts ) {
		$opts = apply_filters(
			'minimal_elementor_performance',
			array(
				'disable_emojis'           => true, // Emoji-script en -CSS (~15 KB) verwijderen.
				'clean_head'               => true, // Overbodige <head>-tags verwijderen.
				'disable_embeds_discovery' => true, // oEmbed-discovery en wp-embed van andere sites.
				'block_css_on_demand'      => true, // Alleen CSS laden van blokken die echt gebruikt worden.
				'no_block_css_elementor'   => true, // Geen Gutenberg-CSS op Elementor-pagina's.
				'disable_xmlrpc'           => true, // XML-RPC uit (sneller en veiliger).
				'inline_hello_css'         => true, // CSS van Hello inline i.p.v. 3 render-blokkerende bestanden.
				'skip_unused_hello_css'    => true, // Header/footer-CSS van Hello weglaten als Elementor Pro die vervangt.
			)
		);
	}
	return $opts;
}

/**
 * Optimalisaties registreren.
 */
function minimal_elementor_performance_init() {
	$o = minimal_elementor_perf_options();

	if ( $o['disable_emojis'] ) {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
		remove_action( 'admin_enqueue_scripts', 'wp_enqueue_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		add_filter( 'emoji_svg_url', '__return_false' );
		add_filter(
			'tiny_mce_plugins',
			static function ( $plugins ) {
				return is_array( $plugins ) ? array_diff( $plugins, array( 'wpemoji' ) ) : array();
			}
		);
	}

	if ( $o['clean_head'] ) {
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'wp_generator' );
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );
		remove_action( 'template_redirect', 'wp_shortlink_header', 11 );
		add_filter( 'the_generator', '__return_empty_string' );
	}

	if ( $o['disable_embeds_discovery'] ) {
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'wp_oembed_add_host_js' );
	}

	if ( $o['block_css_on_demand'] ) {
		add_filter( 'should_load_separate_core_block_assets', '__return_true' );
	}

	if ( $o['disable_xmlrpc'] ) {
		add_filter( 'xmlrpc_enabled', '__return_false' );
		add_filter(
			'wp_headers',
			static function ( $headers ) {
				unset( $headers['X-Pingback'] );
				return $headers;
			}
		);
	}
}
add_action( 'init', 'minimal_elementor_performance_init' );

/**
 * Gutenberg-CSS niet laden op pagina's die volledig met Elementor zijn
 * gebouwd (niet in de Elementor-editor/preview).
 */
function minimal_elementor_dequeue_block_css() {
	$o = minimal_elementor_perf_options();
	if ( ! $o['no_block_css_elementor'] || ! is_singular() || ! minimal_elementor_is_built_with_elementor() ) {
		return;
	}
	if ( isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles' ) as $handle ) {
		wp_dequeue_style( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'minimal_elementor_dequeue_block_css', 100 );
// WordPress voegt global-styles in de footer opnieuw toe; ook daar weghalen.
add_action( 'wp_footer', 'minimal_elementor_dequeue_block_css', 2 );

/**
 * CSS van Hello Elementor optimaliseren.
 *
 * Hello laadt drie losse, render-blokkerende CSS-bestanden (reset, theme en
 * header-footer, samen ~19 KB). Die worden hier vervangen door één inline
 * <style>-blok, zodat de browser direct kan beginnen met tekenen.
 * De header/footer-CSS van Hello wordt helemaal weggelaten wanneer Elementor
 * Pro zowel de header als de footer levert.
 */
function minimal_elementor_optimize_hello_css() {
	$o = minimal_elementor_perf_options();
	if ( ! $o['inline_hello_css'] && ! $o['skip_unused_hello_css'] ) {
		return;
	}

	$styles  = wp_styles();
	$handles = array( 'hello-elementor', 'hello-elementor-theme-style', 'hello-elementor-header-footer' );
	$css     = '';

	foreach ( $handles as $handle ) {
		if ( ! wp_style_is( $handle, 'enqueued' ) || empty( $styles->registered[ $handle ]->src ) ) {
			continue;
		}

		if ( 'hello-elementor-header-footer' === $handle && $o['skip_unused_hello_css'] && minimal_elementor_pro_replaces_header_footer() ) {
			wp_dequeue_style( $handle );
			continue;
		}

		if ( ! $o['inline_hello_css'] ) {
			continue;
		}

		// URL van het bestand omzetten naar een pad binnen het parent theme.
		$src  = strtok( $styles->registered[ $handle ]->src, '?' );
		$base = get_template_directory_uri();
		if ( 0 !== strpos( $src, $base ) ) {
			continue;
		}
		$file = get_template_directory() . substr( $src, strlen( $base ) );
		$part = minimal_elementor_minify_css_file( $file );
		if ( '' === $part ) {
			continue; // Bestand niet leesbaar: het gewone bestand laten laden.
		}
		$css .= $part;
		wp_dequeue_style( $handle );
	}

	if ( '' !== $css ) {
		wp_register_style( 'hello-elementor-inline', false, array(), MINIMAL_ELEMENTOR_VERSION );
		wp_enqueue_style( 'hello-elementor-inline' );
		wp_add_inline_style( 'hello-elementor-inline', $css );
	}
}
add_action( 'wp_enqueue_scripts', 'minimal_elementor_optimize_hello_css', 20 );

/**
 * Levert Elementor Pro (Theme Builder) zowel de header als de footer?
 *
 * @return bool
 */
function minimal_elementor_pro_replaces_header_footer() {
	return function_exists( 'elementor_location_exits' )
		&& elementor_location_exits( 'header', true )
		&& elementor_location_exits( 'footer', true );
}

/**
 * Snelle standaardinstellingen voor Elementor, alleen gezet bij het activeren
 * van het thema en alleen als ze nog niet bestaan (bestaande keuzes blijven
 * dus behouden).
 */
function minimal_elementor_elementor_speed_defaults() {
	$defaults = array(
		'elementor_font_display'                          => 'swap', // Tekst direct zichtbaar tijdens het laden van fonts.
		'elementor_local_google_fonts'                    => '1',    // Google Fonts lokaal hosten (sneller én AVG-vriendelijk).
		'elementor_load_fa4_shim'                         => '',     // Geen oude Font Awesome 4-compatibiliteit.
		'elementor_experiment-e_font_icon_svg'            => 'active', // Iconen als inline SVG i.p.v. icon fonts.
		'elementor_experiment-e_optimized_markup'         => 'active', // Minder wrapper-divs.
		'elementor_experiment-e_element_cache'            => 'active', // Widgets cachen.
		'elementor_experiment-additional_custom_breakpoints' => 'active',
		'elementor_experiment-container'                  => 'active', // Flexbox containers (lichtere DOM).
		'elementor_experiment-e_lazyload'                 => 'active', // Achtergrondafbeeldingen lazy laden.
	);
	foreach ( $defaults as $option => $value ) {
		if ( false === get_option( $option, false ) ) {
			update_option( $option, $value );
		}
	}
}
add_action( 'after_switch_theme', 'minimal_elementor_elementor_speed_defaults' );
