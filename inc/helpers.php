<?php
/**
 * Funções auxiliares do tema: opções do site, Google Tag Manager,
 * navegação e preload de fontes.
 *
 * @package faruk-arteterapia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------------
 * Opções do site (painel "Configurações do site", via Carbon Fields)
 * ---------------------------------------------------------------- */

/**
 * Lê uma opção do tema. Retorna o padrão se o Carbon Fields não estiver
 * disponível ou se o campo estiver vazio.
 *
 * @param string $key     Chave do campo.
 * @param string $default Valor padrão.
 * @return string
 */
function faruk_option( string $key, string $default = '' ): string {
	if ( function_exists( 'carbon_get_theme_option' ) ) {
		$value = carbon_get_theme_option( $key );

		if ( is_string( $value ) && '' !== trim( $value ) ) {
			return trim( $value );
		}
	}

	return $default;
}

/**
 * URL do WhatsApp. O padrão é um placeholder (igual ao protótipo).
 */
function faruk_whatsapp_url(): string {
	return esc_url( faruk_option( 'faruk_whatsapp_url', 'https://wa.me/5500000000000' ) );
}

/**
 * URL do Instagram. O padrão é um placeholder (igual ao protótipo).
 */
function faruk_instagram_url(): string {
	return esc_url( faruk_option( 'faruk_instagram_url', 'https://instagram.com/faruk.arteterapia' ) );
}

/**
 * Texto do registro profissional. O padrão é um placeholder (igual ao protótipo).
 */
function faruk_registro_profissional(): string {
	return faruk_option( 'faruk_registro', 'n.º 000/00' );
}

/**
 * Telefone de exibição (texto livre, ex.: "(11) 99999-9999"). Vazio se ausente.
 */
function faruk_phone_display(): string {
	return faruk_option( 'faruk_phone' );
}

/**
 * Telefone no formato do link tel: (só dígitos e "+"). Vazio se ausente.
 */
function faruk_phone_href(): string {
	$digits = preg_replace( '/[^0-9+]/', '', faruk_phone_display() );

	return $digits ? 'tel:' . $digits : '';
}

/**
 * E-mail de contato. Vazio se ausente ou inválido.
 */
function faruk_contact_email(): string {
	$email = faruk_option( 'faruk_email' );

	return is_email( $email ) ? $email : '';
}

/**
 * Verdadeiro se o banner de cookies está ativo (padrão: ativo).
 */
function faruk_cookie_banner_enabled(): bool {
	if ( function_exists( 'carbon_get_theme_option' ) ) {
		return ! carbon_get_theme_option( 'faruk_cookie_banner' );
	}

	return true;
}

/**
 * URL de uma página legal: usa o campo do painel; se vazio, a página
 * criada com o slug padrão; se ela não existir, devolve vazio.
 *
 * @param string $type 'privacy' ou 'cookies'.
 */
function faruk_legal_url( string $type ): string {
	$map = array(
		'privacy' => array( 'faruk_privacy_url', 'politica-de-privacidade' ),
		'cookies' => array( 'faruk_cookies_url', 'politica-de-cookies' ),
	);

	if ( ! isset( $map[ $type ] ) ) {
		return '';
	}

	$custom = faruk_option( $map[ $type ][0] );

	if ( '' !== $custom ) {
		return faruk_resolve_link( $custom );
	}

	$page = get_page_by_path( $map[ $type ][1] );

	return $page ? esc_url( get_permalink( $page ) ) : '';
}

/* ------------------------------------------------------------------
 * Links e contexto de renderização
 * ---------------------------------------------------------------- */

/**
 * Converte o link digitado em um campo do bloco em uma URL segura.
 * Caminhos que começam com "/" são relativos ao endereço do site
 * (funciona também quando o WordPress está em uma subpasta).
 *
 * @param string $url Link informado.
 */
function faruk_resolve_link( string $url ): string {
	$url = trim( $url );

	if ( '' === $url ) {
		return '#';
	}

	if ( 0 === strpos( $url, '/' ) && 0 !== strpos( $url, '//' ) ) {
		return esc_url( home_url( $url ) );
	}

	return esc_url( $url );
}

/**
 * Verdadeiro quando o bloco está sendo renderizado para a prévia do
 * editor (admin ou requisição REST), e não para o visitante do site.
 */
function faruk_is_editor_request(): bool {
	return is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST );
}

/* ------------------------------------------------------------------
 * Google Tag Manager + dataLayer
 * ---------------------------------------------------------------- */

/**
 * ID do contêiner do GTM, validado (formato GTM-XXXXXXX). Vazio se ausente.
 */
function faruk_gtm_id(): string {
	$id = strtoupper( faruk_option( 'faruk_gtm_id' ) );

	return preg_match( '/^GTM-[A-Z0-9]+$/', $id ) ? $id : '';
}

/**
 * <head>: inicializa o dataLayer, define o Consent Mode v2 e controla o carregamento do GTM.
 *
 * Modelo "básico" do Consent Mode: com o banner de cookies ativo, o GTM NÃO é
 * carregado enquanto o visitante não autorizar a categoria "Análise". Sem
 * autorização, nenhuma requisição é feita ao Google. Quem já autorizou volta
 * com o consentimento restaurado e o GTM carrega logo no <head>.
 *
 * Com o banner desativado no painel (outro mecanismo de consentimento cuida
 * disso), o GTM carrega normalmente, como antes.
 *
 * Expõe window.farukConsent { gated, get(), set(analytics) }, usada pelo
 * banner/modal (assets/js/main.js, módulo 5). A escolha fica em
 * localStorage "faruk_cookie_consent" (JSON {analytics, v, ts}); os valores
 * antigos "granted"/"denied" continuam sendo lidos.
 */
function faruk_gtm_head(): void {
	$id    = faruk_gtm_id();
	$gated = faruk_cookie_banner_enabled();
	?>
	<?php // Google Consent Mode v2: tudo negado até o visitante autorizar (ver cookie-banner.php e main.js). ?>
	<script>
	window.dataLayer = window.dataLayer || [];
	function gtag(){dataLayer.push(arguments);}
	gtag('consent', 'default', {
		'ad_storage': 'denied',
		'ad_user_data': 'denied',
		'ad_personalization': 'denied',
		'analytics_storage': 'denied',
		'functionality_storage': 'denied',
		'personalization_storage': 'denied',
		'security_storage': 'granted',
		'wait_for_update': 500
	});
	(function () {
		var STORAGE_KEY = 'faruk_cookie_consent';
		var GTM_ID = <?php echo wp_json_encode( $id ); ?>;
		var GATED = <?php echo $gated ? 'true' : 'false'; ?>;
		var gtmLoaded = false;

		function read() {
			var raw = null;
			try { raw = window.localStorage.getItem(STORAGE_KEY); } catch (e) { return null; }
			if (raw === 'granted') { return { analytics: true }; }
			if (raw === 'denied') { return { analytics: false }; }
			if (!raw) { return null; }
			try {
				var data = JSON.parse(raw);
				if (data && typeof data.analytics === 'boolean') { return { analytics: data.analytics }; }
			} catch (e) {}
			return null;
		}

		function write(analytics) {
			try {
				window.localStorage.setItem(STORAGE_KEY, JSON.stringify({ analytics: analytics, v: 1, ts: Date.now() }));
			} catch (e) {
				// Armazenamento bloqueado: a escolha vale só nesta página.
			}
		}

		function update(analytics) {
			// Sem categoria de marketing: ad_* permanecem sempre "denied".
			gtag('consent', 'update', { 'analytics_storage': analytics ? 'granted' : 'denied' });
		}

		// Descarta eventos de interação registrados ANTES da autorização, para o GTM não reprocessá-los ao carregar.
		function purgePreConsentEvents() {
			var layer = window.dataLayer;
			for (var i = layer.length - 1; i >= 0; i--) {
				var item = layer[i];
				if (item && typeof item === 'object' && !Array.isArray(item) && typeof item.event === 'string' && item.event.indexOf('gtm.') !== 0) {
					layer.splice(i, 1);
				}
			}
		}

		function loadGtm() {
			if (!GTM_ID || gtmLoaded) { return; }
			gtmLoaded = true;
			(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',GTM_ID);
		}

		// Ao revogar, apaga os cookies do Google Analytics já gravados neste domínio.
		function clearAnalyticsCookies() {
			var names = [];
			document.cookie.split(';').forEach(function (part) {
				var name = part.split('=')[0].replace(/^\s+/, '');
				if (name === '_ga' || name === '_gid' || name.indexOf('_ga_') === 0 || name.indexOf('_gat') === 0) { names.push(name); }
			});
			var parts = window.location.hostname.split('.');
			var domains = [''];
			for (var i = 0; i < parts.length - 1; i++) {
				var d = parts.slice(i).join('.');
				domains.push('domain=' + d, 'domain=.' + d);
			}
			names.forEach(function (name) {
				domains.forEach(function (domain) {
					document.cookie = name + '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/' + (domain ? '; ' + domain : '');
				});
			});
		}

		window.farukConsent = {
			gated: GATED,
			get: read,
			set: function (analytics) {
				var previous = read();
				write(analytics);
				update(analytics);

				if (analytics) {
					if (!gtmLoaded) { purgePreConsentEvents(); }
					loadGtm();
					if (!previous || !previous.analytics) {
						window.dataLayer.push({ event: 'cookie_consent_granted' });
					}
				} else {
					clearAnalyticsCookies();
				}
			}
		};

		if (!GATED) {
			// Banner desativado no painel: o GTM carrega sempre (comportamento anterior).
			loadGtm();
			return;
		}

		var saved = read();
		if (saved && saved.analytics) {
			// Quem já autorizou volta com o consentimento restaurado antes de o GTM carregar.
			update(true);
			loadGtm();
		}
	})();
	</script>
	<?php
}
add_action( 'wp_head', 'faruk_gtm_head', 1 );

/**
 * <body>: noscript do GTM (logo após a abertura do body).
 */
function faruk_gtm_body(): void {
	$id = faruk_gtm_id();

	// Com o banner ativo, quem está sem JavaScript não consegue autorizar: o GTM não é carregado.
	if ( ! $id || faruk_cookie_banner_enabled() ) {
		return;
	}
	?>
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo esc_attr( $id ); ?>" height="0" width="0" style="display:none;visibility:hidden" title="Google Tag Manager"></iframe></noscript>
	<?php
}
add_action( 'wp_body_open', 'faruk_gtm_body' );

/* ------------------------------------------------------------------
 * Fontes locais: preload das duas fontes críticas
 * ---------------------------------------------------------------- */

/**
 * Pré-carrega Cormorant Garamond (títulos) e Outfit Regular (corpo),
 * apenas se os arquivos existirem em assets/fonts/.
 */
function faruk_preload_fonts(): void {
	$fonts = array(
		'CormorantGaramond-Regular.woff2',
		'Outfit-Regular.woff2',
	);

	foreach ( $fonts as $font ) {
		if ( file_exists( FARUK_DIR . '/assets/fonts/' . $font ) ) {
			printf(
				'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
				esc_url( FARUK_URI . '/assets/fonts/' . $font )
			);
		}
	}
}
add_action( 'wp_head', 'faruk_preload_fonts', 2 );

/* ------------------------------------------------------------------
 * Navegação
 * ---------------------------------------------------------------- */

/**
 * Itens padrão do menu, usados enquanto nenhum menu for atribuído no
 * painel do WordPress. Os endereços assumem páginas com estes slugs.
 *
 * @return array<int,array{label:string,url:string,current:bool}>
 */
function faruk_default_nav_items(): array {
	return array(
		array(
			'label'   => 'Início',
			'url'     => home_url( '/' ),
			'current' => is_front_page(),
		),
		array(
			'label'   => 'Arteterapia Junguiana',
			'url'     => home_url( '/arteterapia-junguiana/' ),
			'current' => is_page( 'arteterapia-junguiana' ),
		),
		array(
			'label'   => 'Grupos, projetos e vivências',
			'url'     => home_url( '/grupos-projetos-e-vivencias/' ),
			'current' => is_page( 'grupos-projetos-e-vivencias' ),
		),
		array(
			'label'   => 'Sobre',
			'url'     => home_url( '/sobre/' ),
			'current' => is_page( 'sobre' ),
		),
		array(
			'label'   => 'Contato',
			'url'     => home_url( '/contato/' ),
			'current' => is_page( 'contato' ),
		),
	);
}

/**
 * Classes dos links do menu, por variante (desktop, mobile, footer).
 *
 * @param string $variant Variante do menu.
 * @param bool   $current Se o item é a página atual.
 */
function faruk_nav_link_classes( string $variant, bool $current ): string {
	switch ( $variant ) {
		case 'mobile':
			$base   = 'rounded-xl px-4 py-3 text-left text-sm font-medium transition-all';
			$active = 'bg-terracota/10 text-terracota';
			$idle   = 'text-marrom/70 hover:bg-creme-dark/60';
			break;

		case 'footer':
			$base   = 'text-sm transition-colors';
			$active = 'text-creme/60 hover:text-laranja';
			$idle   = 'text-creme/60 hover:text-laranja';
			break;

		case 'desktop':
		default:
			$base   = 'rounded-full px-4 py-2 text-sm font-medium transition-all duration-200';
			$active = 'bg-terracota/10 text-terracota';
			$idle   = 'text-marrom/70 hover:bg-creme-dark/60 hover:text-terracota';
			break;
	}

	return $base . ' ' . ( $current ? $active : $idle );
}

/**
 * Classes da lista <ul> do menu, por variante.
 *
 * @param string $variant Variante do menu.
 */
function faruk_nav_list_classes( string $variant ): string {
	switch ( $variant ) {
		case 'mobile':
			return 'flex flex-col gap-1';
		case 'footer':
			return 'space-y-2.5';
		case 'desktop':
		default:
			return 'flex items-center gap-1';
	}
}

/**
 * Rastreamento dos menus: section_name e prefixo do button_name por variante.
 * O button_name completo é "<prefixo>_menu_<destino>" (ver faruk_nav_button()),
 * ex.: header_menu_sobre, header_mobile_menu_sobre, footer_menu_sobre.
 *
 * @param string $variant 'desktop', 'mobile' ou 'footer'.
 * @return array{section:string,prefix:string}
 */
function faruk_nav_tracking( string $variant ): array {
	switch ( $variant ) {
		case 'footer':
			return array(
				'section' => 'footer',
				'prefix'  => 'footer',
			);
		case 'mobile':
			return array(
				'section' => 'header',
				'prefix'  => 'header_mobile',
			);
		case 'desktop':
		default:
			return array(
				'section' => 'header',
				'prefix'  => 'header',
			);
	}
}

/**
 * button_name estável de um item de menu, derivado do destino do link
 * (e não de IDs do WordPress, que mudam entre ambientes).
 *
 * @param string $variant 'desktop', 'mobile' ou 'footer'.
 * @param string $url     URL do item.
 * @param string $title   Texto do item (só se não houver destino utilizável).
 */
function faruk_nav_button( string $variant, string $url, string $title = '' ): string {
	$tracking = faruk_nav_tracking( $variant );

	return $tracking['prefix'] . '_menu_' . faruk_track_url_slug( $url, $title );
}

/**
 * Imprime o menu. Usa o menu atribuído no painel (localizações "primary"
 * e "footer"); se não houver, usa os itens padrão do protótipo.
 *
 * @param string $variant 'desktop', 'mobile' ou 'footer'.
 */
function faruk_nav( string $variant = 'desktop' ): void {
	$location = 'footer' === $variant ? 'footer' : 'primary';

	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => faruk_nav_list_classes( $variant ),
				'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
				'depth'          => 1,
				'faruk_variant'  => $variant, // Lido pelos filtros abaixo.
			)
		);

		return;
	}

	echo '<ul class="' . esc_attr( faruk_nav_list_classes( $variant ) ) . '">';

	foreach ( faruk_default_nav_items() as $item ) {
		printf(
			'<li><a href="%1$s" class="%2$s"%3$s%4$s>%5$s</a></li>',
			esc_url( $item['url'] ),
			esc_attr( faruk_nav_link_classes( $variant, $item['current'] ) ),
			$item['current'] ? ' aria-current="page"' : '',
			faruk_link_attrs( $item['url'], faruk_nav_tracking( $variant )['section'], faruk_nav_button( $variant, $item['url'], $item['label'] ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado em faruk_atts_to_html().
			esc_html( $item['label'] )
		);
	}

	echo '</ul>';
}

/**
 * Aplica as classes do tema aos links dos menus do WordPress.
 */
function faruk_nav_link_attributes( array $atts, $item, $args ): array {
	if ( empty( $args->faruk_variant ) ) {
		return $atts;
	}

	$current        = ! empty( $item->current );
	$atts['class']  = faruk_nav_link_classes( $args->faruk_variant, $current );

	if ( $current ) {
		$atts['aria-current'] = 'page';
	}

	// Rastreamento (dataLayer): clique no menu. O nome do botão vem do destino.
	$href = isset( $atts['href'] ) ? (string) $atts['href'] : '';
	$atts = array_merge(
		$atts,
		faruk_link_atts(
			$href,
			faruk_nav_tracking( $args->faruk_variant )['section'],
			faruk_nav_button( $args->faruk_variant, $href, isset( $item->title ) ? (string) $item->title : '' )
		)
	);

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'faruk_nav_link_attributes', 10, 3 );

/**
 * Remove as classes padrão dos <li> dos menus do tema.
 */
function faruk_nav_item_classes( array $classes, $item, $args ): array {
	if ( empty( $args->faruk_variant ) ) {
		return $classes;
	}

	return array();
}
add_filter( 'nav_menu_css_class', 'faruk_nav_item_classes', 10, 3 );


/**
 * Classe de fundo da seção, a partir do campo "background" do bloco.
 *
 * Opções: 'default' (creme do site, sem classe), 'sand' (areia) e 'white'.
 * Devolve a classe COM espaço na frente, pronta para concatenar.
 *
 * @param array<string,mixed> $fields  Campos do bloco.
 * @param string              $default Fundo padrão do bloco ('default', 'sand' ou 'white').
 */
function faruk_section_bg_class( array $fields, string $default = 'default' ): string {
	$value = ( isset( $fields['background'] ) && '' !== $fields['background'] ) ? (string) $fields['background'] : $default;

	if ( 'sand' === $value ) {
		return ' bg-creme-dark/50';
	}

	if ( 'white' === $value ) {
		return ' bg-white';
	}

	return '';
}

/**
 * Formata um timestamp como data em português do Brasil
 * (ex.: "26 de novembro de 2026"), independente do idioma do WordPress.
 *
 * @param int $timestamp Timestamp Unix (UTC).
 */
function faruk_date_ptbr( int $timestamp ): string {
	$meses = array(
		1  => 'janeiro',
		2  => 'fevereiro',
		3  => 'março',
		4  => 'abril',
		5  => 'maio',
		6  => 'junho',
		7  => 'julho',
		8  => 'agosto',
		9  => 'setembro',
		10 => 'outubro',
		11 => 'novembro',
		12 => 'dezembro',
	);

	$dia = (int) wp_date( 'j', $timestamp );
	$mes = (int) wp_date( 'n', $timestamp );
	$ano = wp_date( 'Y', $timestamp );

	return sprintf( '%d de %s de %s', $dia, $meses[ $mes ], $ano );
}
