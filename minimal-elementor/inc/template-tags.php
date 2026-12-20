<?php
/**
 * Kleine template-hulpfuncties.
 *
 * @package Minimal_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Toont de sitebranding (logo of sitenaam).
 */
function minimal_elementor_branding() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	printf(
		'<a class="site-title" href="%1$s" rel="home">%2$s</a>',
		esc_url( home_url( '/' ) ),
		esc_html( get_bloginfo( 'name' ) )
	);
}

/**
 * Toont datum en auteur van een bericht.
 */
function minimal_elementor_posted_on() {
	printf(
		'<div class="entry-meta"><time datetime="%1$s">%2$s</time> &middot; <span class="author">%3$s</span></div>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() ),
		esc_html( get_the_author() )
	);
}
