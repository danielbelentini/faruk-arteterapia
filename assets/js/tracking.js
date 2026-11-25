/**
 * Faruk Arteterapia — rastreamento via dataLayer (padrão D.R.A. Seguros).
 *
 * UM ÚNICO listener por delegação, carregado uma vez em todas as páginas.
 * Não há listeners por botão. Para rastrear um novo elemento basta marcá-lo
 * com os atributos abaixo (ver docs/gtm-taxonomia.md e inc/tracking.php).
 *
 * Eventos (exclusivos): whatsapp_click, navigation_click, social_click.
 *
 * Atributos de marcação:
 *   WhatsApp ............ data-wa-section, data-wa-button
 *   Navegação / social .. data-track-event ("navigation_click" | "social_click"),
 *                         data-track-section, data-track-button
 *   (qualquer outro valor de data-track-event é ignorado)
 *
 * Push no dataLayer (sempre exatamente estes 6 campos):
 *   { event, page_name, section_name, button_name, button_label, link_url }
 *
 *   page_name    slug da página atual, lido da URL no momento do clique
 *                (home, sobre, arteterapia-junguiana...)
 *   section_name data-wa-section / data-track-section
 *   button_name  data-wa-button  / data-track-button
 *   button_label texto visível do elemento (espaços normalizados); se não
 *                houver texto, o aria-label que já existe no elemento
 *   link_url     href completo (UTMs e parâmetros preservados)
 *
 * Regras: sem preventDefault; push síncrono (antes da navegação); clique
 * esquerdo (click, botão 0) e clique do meio (auxclick, botão 1) geram UM
 * evento cada; clique direito não gera; mailto:/tel: não são rastreados;
 * navigation_click não dispara para âncora da MESMA página (comparação entre
 * a página de destino e a atual no momento do clique).
 */
( function () {
	'use strict';

	// Carregado uma única vez, mesmo que o arquivo seja incluído duas vezes por engano.
	if ( window.__farukTrackingLoaded ) {
		return;
	}
	window.__farukTrackingLoaded = true;

	// Nunca substitui um dataLayer existente.
	window.dataLayer = window.dataLayer || [];

	var NAVIGATION = 'navigation_click';
	var SOCIAL = 'social_click';
	var WHATSAPP = 'whatsapp_click';

	/**
	 * Caminho-base do site (ex.: "/" em produção, "/faruk/" se o WordPress
	 * estiver em subpasta). Vem de inc/tracking.php; padrão "/".
	 */
	var config = window.farukTracking || {};
	var homePath = String( config.homePath || '/' );

	if ( homePath.charAt( 0 ) !== '/' ) {
		homePath = '/' + homePath;
	}
	if ( homePath.charAt( homePath.length - 1 ) !== '/' ) {
		homePath += '/';
	}

	function normalizeText( value ) {
		return String( value || '' ).replace( /\s+/g, ' ' ).trim();
	}

	function trimSlash( path ) {
		return String( path || '/' ).replace( /\/+$/, '' ) || '/';
	}

	/**
	 * Slug da página atual, derivado da URL no momento do clique.
	 * "/" => home; "/sobre/" => sobre; "/a/b/" => a_b.
	 */
	function currentPageName() {
		var path = window.location.pathname;

		if ( path.charAt( path.length - 1 ) !== '/' ) {
			path += '/';
		}

		if ( path.indexOf( homePath ) === 0 ) {
			path = '/' + path.slice( homePath.length );
		}

		var segments = path.split( '/' ).filter( Boolean ).map( function ( segment ) {
			try {
				return decodeURIComponent( segment );
			} catch ( error ) {
				return segment;
			}
		} );

		return segments.length ? segments.join( '_' ).toLowerCase() : 'home';
	}

	/**
	 * Verdadeiro quando o link aponta para a página em que o visitante já está
	 * (âncora da mesma página, "#" etc.).
	 */
	function isSamePage( link ) {
		return (
			link.origin === window.location.origin &&
			trimSlash( link.pathname ) === trimSlash( window.location.pathname ) &&
			link.search === window.location.search
		);
	}

	function buttonLabel( element ) {
		return normalizeText( element.textContent ) || normalizeText( element.getAttribute( 'aria-label' ) );
	}

	function onClick( event ) {
		// Esquerdo (click) ou do meio (auxclick); o clique direito nunca passa.
		if ( event.type === 'click' && event.button !== 0 ) {
			return;
		}
		if ( event.type === 'auxclick' && event.button !== 1 ) {
			return;
		}

		var target = event.target;

		if ( target && target.nodeType !== 1 ) {
			target = target.parentElement;
		}

		if ( ! target || ! target.closest ) {
			return;
		}

		var link = target.closest( 'a[href][data-wa-button], a[href][data-track-event]' );

		if ( ! link || link.getAttribute( 'aria-disabled' ) === 'true' ) {
			return;
		}

		// Só links web: mailto:, tel:, javascript: etc. não são rastreados.
		if ( link.protocol !== 'http:' && link.protocol !== 'https:' ) {
			return;
		}

		var name;
		var section;
		var button;

		if ( link.hasAttribute( 'data-wa-button' ) ) {
			name = WHATSAPP;
			section = link.getAttribute( 'data-wa-section' );
			button = link.getAttribute( 'data-wa-button' );
		} else {
			name = link.getAttribute( 'data-track-event' );

			if ( name !== NAVIGATION && name !== SOCIAL ) {
				return;
			}

			// Âncora da mesma página não é navegação.
			if ( name === NAVIGATION && isSamePage( link ) ) {
				return;
			}

			section = link.getAttribute( 'data-track-section' );
			button = link.getAttribute( 'data-track-button' );
		}

		// Push síncrono, sem preventDefault: não atrasa nem bloqueia a navegação.
		window.dataLayer.push( {
			event: name,
			page_name: currentPageName(),
			section_name: section || '',
			button_name: button || '',
			button_label: buttonLabel( link ),
			link_url: link.href,
		} );
	}

	// Fase de captura: o push acontece antes de qualquer outro script do site
	// (inclusive um que interrompa a propagação do clique).
	document.addEventListener( 'click', onClick, true );
	document.addEventListener( 'auxclick', onClick, true );
} )();
