<?php
/**
 * SEO-basis.
 *
 * Het thema levert een nette SEO-basis (meta description, Open Graph,
 * Twitter Cards en schema.org JSON-LD). Zodra een SEO-plugin actief is
 * (Yoast, Rank Math, AIOSEO, SEOPress, The SEO Framework, Slim SEO) doet het
 * thema niets, zodat er nooit dubbele tags ontstaan.
 *
 * Volledig uitzetten: add_filter( 'minimal_elementor_seo', '__return_false' );
 *
 * @package Minimal_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is er een SEO-plugin actief?
 *
 * @return bool
 */
function minimal_elementor_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' )
		|| defined( 'RANK_MATH_VERSION' )
		|| defined( 'AIOSEO_VERSION' )
		|| defined( 'SEOPRESS_VERSION' )
		|| defined( 'THE_SEO_FRAMEWORK_VERSION' )
		|| defined( 'SLIM_SEO_VER' );
}

/**
 * Moet het thema zijn eigen SEO-tags uitvoeren?
 *
 * @return bool
 */
function minimal_elementor_seo_enabled() {
	return (bool) apply_filters( 'minimal_elementor_seo', ! minimal_elementor_has_seo_plugin() );
}

/**
 * Hello Elementor zet zelf een meta description (alleen als er een
 * samenvatting is). Uitzetten wanneer dit thema of een SEO-plugin de
 * description verzorgt, zodat er nooit een dubbele description ontstaat.
 */
add_filter(
	'hello_elementor_description_meta_tag',
	static function ( $enabled ) {
		return ( minimal_elementor_seo_enabled() || minimal_elementor_has_seo_plugin() ) ? false : $enabled;
	}
);

/**
 * Maakt platte tekst van maximaal $length tekens.
 *
 * @param string $text   Tekst of HTML.
 * @param int    $length Maximale lengte.
 * @return string
 */
function minimal_elementor_clean_text( $text, $length = 160 ) {
	$text = wp_strip_all_tags( strip_shortcodes( (string) $text ), true );
	$text = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( $text, ENT_QUOTES, get_bloginfo( 'charset' ) ) ) );
	if ( function_exists( 'mb_strlen' ) && mb_strlen( $text ) > $length ) {
		$cut  = mb_substr( $text, 0, $length - 1 );
		$last = mb_strrpos( $cut, ' ' );
		$text = rtrim( false !== $last && $last > $length * 0.6 ? mb_substr( $cut, 0, $last ) : $cut, " ,.;:-" ) . '…';
	}
	return $text;
}

/**
 * Beschrijving van de huidige pagina.
 *
 * @return string
 */
function minimal_elementor_meta_description() {
	$desc = '';

	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post && ! post_password_required( $post ) ) {
			$desc = has_excerpt( $post ) ? $post->post_excerpt : $post->post_content;
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
	} elseif ( is_author() ) {
		$desc = get_the_author_meta( 'description', (int) get_query_var( 'author' ) );
	} elseif ( is_post_type_archive() ) {
		$desc = get_the_post_type_description();
	}

	if ( '' === trim( wp_strip_all_tags( (string) $desc ) ) && ( is_front_page() || is_home() ) ) {
		$desc = get_bloginfo( 'description' );
	}

	return minimal_elementor_clean_text( apply_filters( 'minimal_elementor_meta_description', $desc ) );
}

/**
 * Afbeelding voor social media: uitgelichte afbeelding, anders het logo.
 *
 * @return array{url:string,width:int,height:int,alt:string}|null
 */
function minimal_elementor_social_image() {
	$id = 0;
	if ( is_singular() && has_post_thumbnail( get_queried_object_id() ) ) {
		$id = get_post_thumbnail_id( get_queried_object_id() );
	} elseif ( has_custom_logo() ) {
		$id = (int) get_theme_mod( 'custom_logo' );
	}
	if ( ! $id ) {
		return null;
	}
	$img = wp_get_attachment_image_src( $id, 'large' );
	if ( ! $img ) {
		return null;
	}
	return array(
		'url'    => $img[0],
		'width'  => (int) $img[1],
		'height' => (int) $img[2],
		'alt'    => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ),
	);
}

/**
 * Canonieke URL van de huidige pagina (zonder querystrings).
 *
 * @return string
 */
function minimal_elementor_current_url() {
	if ( is_singular() ) {
		$url = wp_get_canonical_url( get_queried_object_id() );
		return $url ? $url : get_permalink( get_queried_object_id() );
	}
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_home() ) {
		return get_permalink( (int) get_option( 'page_for_posts' ) );
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$link = get_term_link( get_queried_object() );
		return is_wp_error( $link ) ? home_url( '/' ) : $link;
	}
	if ( is_author() ) {
		return get_author_posts_url( (int) get_query_var( 'author' ) );
	}
	if ( is_post_type_archive() ) {
		return (string) get_post_type_archive_link( get_query_var( 'post_type' ) );
	}
	return home_url( '/' );
}

/**
 * Meta description, Open Graph en Twitter Card in de <head>.
 */
function minimal_elementor_meta_tags() {
	if ( ! minimal_elementor_seo_enabled() || is_404() || is_search() ) {
		return;
	}

	$desc  = minimal_elementor_meta_description();
	$title = wp_get_document_title();
	$url   = minimal_elementor_current_url();
	$image = minimal_elementor_social_image();
	$type  = is_singular( 'post' ) ? 'article' : 'website';

	$tags = array();
	if ( $desc ) {
		$tags[] = array( 'name', 'description', $desc );
	}
	$tags[] = array( 'property', 'og:locale', str_replace( '-', '_', get_bloginfo( 'language' ) ) );
	$tags[] = array( 'property', 'og:type', $type );
	$tags[] = array( 'property', 'og:title', is_singular() ? single_post_title( '', false ) : $title );
	if ( $desc ) {
		$tags[] = array( 'property', 'og:description', $desc );
	}
	$tags[] = array( 'property', 'og:url', $url );
	$tags[] = array( 'property', 'og:site_name', get_bloginfo( 'name' ) );

	if ( 'article' === $type ) {
		$post   = get_queried_object();
		$tags[] = array( 'property', 'article:published_time', get_the_date( DATE_W3C, $post ) );
		$tags[] = array( 'property', 'article:modified_time', get_the_modified_date( DATE_W3C, $post ) );
	}

	if ( $image ) {
		$tags[] = array( 'property', 'og:image', $image['url'] );
		$tags[] = array( 'property', 'og:image:width', (string) $image['width'] );
		$tags[] = array( 'property', 'og:image:height', (string) $image['height'] );
		if ( $image['alt'] ) {
			$tags[] = array( 'property', 'og:image:alt', $image['alt'] );
		}
	}
	$tags[] = array( 'name', 'twitter:card', $image ? 'summary_large_image' : 'summary' );

	echo "\n<!-- Minimal Elementor SEO -->\n";
	foreach ( $tags as $tag ) {
		printf( '<meta %1$s="%2$s" content="%3$s">' . "\n", esc_attr( $tag[0] ), esc_attr( $tag[1] ), esc_attr( $tag[2] ) );
	}
}
add_action( 'wp_head', 'minimal_elementor_meta_tags', 2 );

/**
 * Schema.org gestructureerde data (JSON-LD): WebSite, Organization en,
 * op berichten, BlogPosting. Helpt Google met rich results.
 */
function minimal_elementor_schema() {
	if ( ! minimal_elementor_seo_enabled() || is_404() ) {
		return;
	}

	$home = home_url( '/' );
	$org  = array(
		'@type' => 'Organization',
		'@id'   => $home . '#organization',
		'name'  => get_bloginfo( 'name' ),
		'url'   => $home,
	);
	if ( has_custom_logo() ) {
		$logo = wp_get_attachment_image_src( (int) get_theme_mod( 'custom_logo' ), 'full' );
		if ( $logo ) {
			$org['logo'] = array(
				'@type'  => 'ImageObject',
				'url'    => $logo[0],
				'width'  => (int) $logo[1],
				'height' => (int) $logo[2],
			);
		}
	}

	$graph = array(
		$org,
		array(
			'@type'           => 'WebSite',
			'@id'             => $home . '#website',
			'url'             => $home,
			'name'            => get_bloginfo( 'name' ),
			'description'     => get_bloginfo( 'description' ),
			'inLanguage'      => get_bloginfo( 'language' ),
			'publisher'       => array( '@id' => $home . '#organization' ),
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => array(
					'@type'       => 'EntryPoint',
					'urlTemplate' => home_url( '/?s={search_term_string}' ),
				),
				'query-input' => 'required name=search_term_string',
			),
		),
	);

	if ( is_singular( 'post' ) ) {
		$post    = get_queried_object();
		$article = array(
			'@type'            => 'BlogPosting',
			'@id'              => get_permalink( $post ) . '#article',
			'headline'         => minimal_elementor_clean_text( get_the_title( $post ), 110 ),
			'datePublished'    => get_the_date( DATE_W3C, $post ),
			'dateModified'     => get_the_modified_date( DATE_W3C, $post ),
			'mainEntityOfPage' => get_permalink( $post ),
			'inLanguage'       => get_bloginfo( 'language' ),
			'author'           => array(
				'@type' => 'Person',
				'name'  => get_the_author_meta( 'display_name', (int) $post->post_author ),
				'url'   => get_author_posts_url( (int) $post->post_author ),
			),
			'publisher'        => array( '@id' => $home . '#organization' ),
			'isPartOf'         => array( '@id' => $home . '#website' ),
		);
		$desc = minimal_elementor_meta_description();
		if ( $desc ) {
			$article['description'] = $desc;
		}
		$image = minimal_elementor_social_image();
		if ( $image && has_post_thumbnail( $post ) ) {
			$article['image'] = $image['url'];
		}
		$graph[] = $article;
	}

	$data = apply_filters(
		'minimal_elementor_schema',
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		)
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . "</script>\n";
}
add_action( 'wp_head', 'minimal_elementor_schema', 3 );

/**
 * Pagina's die geen waarde hebben voor zoekmachines niet laten indexeren:
 * bijlagepagina's en gepagineerde reactiepagina's. (WordPress zet zoek-
 * resultaten zelf al op noindex.)
 *
 * @param array $robots Robots-directives.
 * @return array
 */
function minimal_elementor_robots( $robots ) {
	if ( ! minimal_elementor_seo_enabled() ) {
		return $robots;
	}
	if ( is_attachment() || ( is_singular() && get_query_var( 'cpage' ) ) ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'minimal_elementor_robots' );

/**
 * Uitgelichte afbeeldingen in overzichten (blog, archief, zoeken) zonder
 * alt-tekst krijgen de titel van het bericht als alt-tekst. Hello zet die
 * afbeeldingen in een link; zonder alt heeft die link geen naam, wat slecht
 * is voor toegankelijkheid en voor SEO.
 *
 * @param array        $attr       Attributen.
 * @param WP_Post      $attachment Bijlage.
 * @param string|int[] $size       Formaat.
 * @return array
 */
function minimal_elementor_thumbnail_alt( $attr, $attachment, $size ) {
	if ( '' === trim( (string) ( $attr['alt'] ?? '' ) ) && ! is_singular() && in_the_loop() ) {
		$attr['alt'] = wp_strip_all_tags( get_the_title() );
	}
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'minimal_elementor_thumbnail_alt', 10, 3 );
