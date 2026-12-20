<?php
/**
 * Template Name: Volledige breedte
 * Template Post Type: page, post
 *
 * Header en footer van de site, maar de inhoud zonder container of titel,
 * zodat Elementor-secties de volle breedte kunnen gebruiken.
 *
 * @package Minimal_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	the_content();
endwhile;

get_footer();
