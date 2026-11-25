<?php
/**
 * Rastreamento via dataLayer (padrão D.R.A. Seguros).
 *
 * Este arquivo faz duas coisas:
 *   1. carrega assets/js/tracking.js (o ÚNICO listener de cliques do site);
 *   2. oferece funções que devolvem os atributos de marcação dos elementos.
 *
 * Eventos exclusivos: whatsapp_click, navigation_click, social_click.
 * Documentação completa: docs/gtm-taxonomia.md.
 *
 * Não instala nem altera nada do Google Tag Manager (isso fica em
 * inc/helpers.php e no painel "Configurações do site").
 *
 * @package faruk-arteterapia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------------
 * Carregamento do script (uma vez, em todas as páginas)
 * ---------------------------------------------------------------- */

/**
 * Enfileira assets/js/tracking.js e informa o caminho-base do site
 * (necessário para calcular o page_name quando o WordPress está em subpasta).
 */
function faruk_enqueue_tracking(): void {
	wp_enqueue_script(
		'faruk-tracking',
		FARUK_URI . '/assets/js/tracking.js',
		array(),
		faruk_asset_version( '/assets/js/tracking.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	$home_path = wp_parse_url( home_url( '/' ), PHP_URL_PATH );

	wp_add_inline_script(
		'faruk-tracking',
		'window.farukTracking = ' . wp_json_encode( array( 'homePath' => $home_path ? $home_path : '/' ) ) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'faruk_enqueue_tracking' );

/* ------------------------------------------------------------------
 * Atributos de marcação
 * ---------------------------------------------------------------- */

/**
 * Normaliza um valor para uso em section_name / button_name:
 * minúsculas, letras, números e "_".
 *
 * @param string $value Texto de entrada.
 */
function faruk_track_slug( string $value ): string {
	$value = strtolower( remove_accents( $value ) );
	$value = preg_replace( '/[^a-z0-9]+/', '_', $value );

	return trim( (string) $value, '_' );
}

/**
 * Identificador funcional estável derivado do DESTINO de um link
 * (não do texto nem de IDs do WordPress, que mudam entre ambientes).
 *
 * Exemplos: "/" => home; "/sobre/" => sobre; "/#sobre" => home_sobre;
 * "/grupos-projetos-e-vivencias/#supervisao" => grupos_projetos_e_vivencias_supervisao.
 *
 * @param string $url     URL do link.
 * @param string $title   Texto do link (só usado se não houver destino utilizável).
 */
function faruk_track_url_slug( string $url, string $title = '' ): string {
	$url   = html_entity_decode( trim( $url ), ENT_QUOTES, 'UTF-8' );
	$parts = wp_parse_url( $url );

	if ( ! is_array( $parts ) || '' === $url ) {
		return faruk_track_slug( $title );
	}

	$home      = wp_parse_url( home_url( '/' ) );
	$home_host = isset( $home['host'] ) ? strtolower( $home['host'] ) : '';
	$home_path = isset( $home['path'] ) ? trim( $home['path'], '/' ) : '';
	$host      = isset( $parts['host'] ) ? strtolower( preg_replace( '/^www\./', '', $parts['host'] ) ) : '';
	$path      = isset( $parts['path'] ) ? trim( $parts['path'], '/' ) : '';
	$fragment  = isset( $parts['fragment'] ) ? $parts['fragment'] : '';

	if ( '' !== $host && $host !== preg_replace( '/^www\./', '', $home_host ) ) {
		// Destino externo: domínio + caminho.
		$slug = faruk_track_slug( $host . '/' . $path );
	} else {
		// Destino interno: caminho sem a subpasta do WordPress.
		if ( '' !== $home_path && 0 === strpos( $path, $home_path ) ) {
			$path = trim( substr( $path, strlen( $home_path ) ), '/' );
		}

		$slug = '' === $path ? 'home' : faruk_track_slug( $path );
	}

	if ( '' !== $fragment ) {
		$slug .= '_' . faruk_track_slug( $fragment );
	}

	return '' !== trim( $slug, '_' ) ? $slug : faruk_track_slug( $title );
}

/**
 * Classifica um destino: 'whatsapp', 'social' ou 'navigation'.
 * É a "regra de links normais": qualquer link que não seja WhatsApp nem rede
 * social é navigation_click (interno ou externo, como os formulários).
 *
 * @param string $url URL do link.
 */
function faruk_track_kind( string $url ): string {
	$url  = html_entity_decode( trim( $url ), ENT_QUOTES, 'UTF-8' );
	$host = wp_parse_url( $url, PHP_URL_HOST );
	$host = is_string( $host ) ? strtolower( preg_replace( '/^www\./', '', $host ) ) : '';

	if ( '' === $host ) {
		return 'navigation';
	}

	$matches = static function ( array $domains ) use ( $host ): bool {
		foreach ( $domains as $domain ) {
			if ( $host === $domain || str_ends_with( $host, '.' . $domain ) ) {
				return true;
			}
		}

		return false;
	};

	if ( $matches( array( 'wa.me', 'whatsapp.com' ) ) ) {
		return 'whatsapp';
	}

	$social = array(
		'instagram.com',
		'facebook.com',
		'fb.com',
		'fb.me',
		'linkedin.com',
		'youtube.com',
		'youtu.be',
		'tiktok.com',
		'x.com',
		'twitter.com',
		'threads.net',
		'pinterest.com',
		't.me',
		'telegram.me',
	);

	return $matches( $social ) ? 'social' : 'navigation';
}

/**
 * Atributos de um elemento de WhatsApp, em forma de array.
 *
 * @param string $section Valor de section_name.
 * @param string $button  Valor de button_name.
 * @return array<string,string>
 */
function faruk_wa_atts( string $section, string $button ): array {
	return array(
		'data-wa-section' => $section,
		'data-wa-button'  => $button,
	);
}

/**
 * Atributos de um elemento de navegação ou rede social, em forma de array.
 * Eventos diferentes de navigation_click e social_click viram navigation_click.
 *
 * @param string $event   'navigation_click' ou 'social_click'.
 * @param string $section Valor de section_name.
 * @param string $button  Valor de button_name.
 * @return array<string,string>
 */
function faruk_track_atts( string $event, string $section, string $button ): array {
	if ( ! in_array( $event, array( 'navigation_click', 'social_click' ), true ) ) {
		$event = 'navigation_click';
	}

	return array(
		'data-track-event'   => $event,
		'data-track-section' => $section,
		'data-track-button'  => $button,
	);
}

/**
 * Atributos escolhidos pelo DESTINO do link (para botões cuja URL é editável
 * no painel): WhatsApp => data-wa-*; rede social => social_click; o resto =>
 * navigation_click.
 *
 * @param string $url     URL do link.
 * @param string $section Valor de section_name.
 * @param string $button  Valor de button_name.
 * @return array<string,string>
 */
function faruk_link_atts( string $url, string $section, string $button ): array {
	switch ( faruk_track_kind( $url ) ) {
		case 'whatsapp':
			return faruk_wa_atts( $section, $button );
		case 'social':
			return faruk_track_atts( 'social_click', $section, $button );
		default:
			return faruk_track_atts( 'navigation_click', $section, $button );
	}
}

/**
 * Converte um array de atributos em texto HTML já escapado (para imprimir
 * dentro de uma tag <a>).
 *
 * @param array<string,string> $atts Atributos.
 */
function faruk_atts_to_html( array $atts ): string {
	$html = '';

	foreach ( $atts as $name => $value ) {
		$html .= ' ' . $name . '="' . esc_attr( $value ) . '"';
	}

	return $html;
}

/** Atributos de WhatsApp, prontos para imprimir. */
function faruk_wa_attrs( string $section, string $button ): string {
	return faruk_atts_to_html( faruk_wa_atts( $section, $button ) );
}

/** Atributos de navegação/rede social, prontos para imprimir. */
function faruk_track_attrs( string $event, string $section, string $button ): string {
	return faruk_atts_to_html( faruk_track_atts( $event, $section, $button ) );
}

/** Atributos escolhidos pelo destino do link, prontos para imprimir. */
function faruk_link_attrs( string $url, string $section, string $button ): string {
	return faruk_atts_to_html( faruk_link_atts( $url, $section, $button ) );
}
