<?php
/**
 * <head>: favicons (versões para navegador claro e escuro) e metadados de
 * compartilhamento em redes sociais (Open Graph e Twitter Card).
 *
 * Arquivos em assets/img/favicon/ e assets/img/social/og-image.png.
 * Não tem relação com o rastreamento (dataLayer) nem com o GTM.
 *
 * @package faruk-arteterapia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Verdadeiro quando um plugin de SEO conhecido está ativo. Nesse caso o tema
 * não imprime as tags Open Graph/Twitter, para não duplicá-las.
 */
function faruk_seo_plugin_active(): bool {
	foreach ( array( 'WPSEO_VERSION', 'RANK_MATH_VERSION', 'AIOSEO_VERSION', 'SEOPRESS_VERSION', 'THE_SEO_FRAMEWORK_VERSION' ) as $constant ) {
		if ( defined( $constant ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Favicons. O ícone do site do Customizer do WordPress é desativado no
 * front-end para não duplicar estas tags.
 *
 * O tema do navegador/sistema (claro ou escuro) escolhe a versão do ícone
 * (atributo media="(prefers-color-scheme: ...)"). Navegadores sem esse
 * suporte usam o favicon.ico e o apple-touch-icon.
 */
function faruk_favicon_tags(): void {
	$base = FARUK_URI . '/assets/img/favicon/';

	$tags = array(
		array(
			'rel'   => 'icon',
			'href'  => $base . 'favicon.ico',
			'sizes' => '48x48',
		),
		array(
			'rel'   => 'icon',
			'type'  => 'image/svg+xml',
			'href'  => $base . 'favicon-light.svg',
			'media' => '(prefers-color-scheme: light)',
		),
		array(
			'rel'   => 'icon',
			'type'  => 'image/svg+xml',
			'href'  => $base . 'favicon-dark.svg',
			'media' => '(prefers-color-scheme: dark)',
		),
		array(
			'rel'   => 'icon',
			'type'  => 'image/png',
			'sizes' => '32x32',
			'href'  => $base . 'favicon-light-32.png',
			'media' => '(prefers-color-scheme: light)',
		),
		array(
			'rel'   => 'icon',
			'type'  => 'image/png',
			'sizes' => '32x32',
			'href'  => $base . 'favicon-dark-32.png',
			'media' => '(prefers-color-scheme: dark)',
		),
		array(
			'rel'   => 'apple-touch-icon',
			'sizes' => '180x180',
			'href'  => $base . 'apple-touch-icon.png',
		),
		array(
			'rel'  => 'manifest',
			'href' => $base . 'site.webmanifest',
		),
	);

	foreach ( $tags as $tag ) {
		$html = '<link';

		foreach ( $tag as $name => $value ) {
			$html .= ' ' . $name . '="' . ( 'href' === $name ? esc_url( $value ) : esc_attr( $value ) ) . '"';
		}

		echo $html . ">\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- atributos escapados acima.
	}

	echo '<meta name="theme-color" content="#FEE9D6">' . "\n";
}
add_action( 'wp_head', 'faruk_favicon_tags', 3 );
remove_action( 'wp_head', 'wp_site_icon', 99 );

/**
 * Open Graph e Twitter Card (imagem de compartilhamento 1200x630).
 */
function faruk_social_meta_tags(): void {
	if ( faruk_seo_plugin_active() ) {
		return;
	}

	$title       = wp_get_document_title();
	$site_name   = 'Faruk — Arteterapia Junguiana';
	$url         = is_singular() ? get_permalink() : home_url( '/' );
	$description = is_singular() ? wp_strip_all_tags( get_the_excerpt() ) : '';

	if ( '' === trim( $description ) ) {
		$description = get_bloginfo( 'description' );
	}

	if ( '' === trim( $description ) ) {
		$description = 'Faruk — Arteterapeuta e Analista Junguiano';
	}

	$description = wp_html_excerpt( trim( $description ), 200, '…' );
	$image       = FARUK_URI . '/assets/img/social/og-image.png';
	$image_alt   = 'Faruk — Arteterapia Junguiana: mandala e logotipo';

	$properties = array(
		array( 'property', 'og:type', 'website' ),
		array( 'property', 'og:site_name', $site_name ),
		array( 'property', 'og:locale', str_replace( '-', '_', get_locale() ) ),
		array( 'property', 'og:title', $title ),
		array( 'property', 'og:description', $description ),
		array( 'property', 'og:url', $url ),
		array( 'property', 'og:image', $image ),
		array( 'property', 'og:image:type', 'image/png' ),
		array( 'property', 'og:image:width', '1200' ),
		array( 'property', 'og:image:height', '630' ),
		array( 'property', 'og:image:alt', $image_alt ),
		array( 'name', 'twitter:card', 'summary_large_image' ),
		array( 'name', 'twitter:title', $title ),
		array( 'name', 'twitter:description', $description ),
		array( 'name', 'twitter:image', $image ),
		array( 'name', 'twitter:image:alt', $image_alt ),
	);

	foreach ( $properties as $row ) {
		printf(
			'<meta %1$s="%2$s" content="%3$s">' . "\n",
			esc_attr( $row[0] ),
			esc_attr( $row[1] ),
			in_array( $row[1], array( 'og:url', 'og:image', 'twitter:image' ), true ) ? esc_url( $row[2] ) : esc_attr( $row[2] )
		);
	}
}
add_action( 'wp_head', 'faruk_social_meta_tags', 4 );
