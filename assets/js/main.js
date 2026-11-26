/**
 * Faruk Arteterapia — JavaScript global do tema.
 *
 * Só o que vale para TODAS as páginas. Os carrosséis (Swiper) ficam em
 * arquivos próprios, carregados apenas onde há o bloco:
 *   - assets/js/hero-carousel.js
 *   - assets/js/testimonials-carousel.js
 *
 * Módulos:
 *   1. Cabeçalho ao rolar
 *   2. Menu mobile
 *   3. (reservado: o rastreamento de cliques fica em assets/js/tracking.js)
 *   4. FAQ (accordion)
 *   5. Banner de cookies / Google Consent Mode v2 (LGPD)
 *   6. Botão "voltar ao topo"
 *
 * Rolagem suave e offset do header fixo nas âncoras são feitos em CSS
 * (html { scroll-behavior: smooth; scroll-padding-top }), em input.css.
 *
 * Importante: as classes do Tailwind abaixo estão escritas por inteiro,
 * para que o compilador (tailwind.config.js > content) as detecte.
 */
( function () {
	'use strict';

	window.dataLayer = window.dataLayer || [];

	/**
	 * Executa uma função sem deixar um erro quebrar os demais módulos.
	 *
	 * @param {Function} fn Função do módulo.
	 */
	function safe( fn ) {
		try {
			fn();
		} catch ( error ) {
			if ( window.console && window.console.warn ) {
				window.console.warn( '[faruk] módulo com erro:', error );
			}
		}
	}

	/* ------------------------------------------------------------
	 * 1. Cabeçalho: muda de aparência depois de rolar 20px
	 * ---------------------------------------------------------- */
	safe( function () {
		var header = document.getElementById( 'site-header' );

		if ( ! header ) {
			return;
		}

		var headerTop = [ 'bg-creme/80', 'backdrop-blur-sm' ];
		var headerScrolled = [ 'bg-creme/95', 'shadow-sm', 'backdrop-blur-md' ];

		function update() {
			var scrolled = window.scrollY > 20;

			headerTop.forEach( function ( cls ) {
				header.classList.toggle( cls, ! scrolled );
			} );

			headerScrolled.forEach( function ( cls ) {
				header.classList.toggle( cls, scrolled );
			} );
		}

		window.addEventListener( 'scroll', update, { passive: true } );
		update();
	} );

	/* ------------------------------------------------------------
	 * 2. Menu mobile
	 * ---------------------------------------------------------- */
	safe( function () {
		var toggle = document.getElementById( 'menu-toggle' );
		var menu = document.getElementById( 'mobile-menu' );

		if ( ! toggle || ! menu ) {
			return;
		}

		var menuClosed = [ 'invisible', 'max-h-0' ];
		var menuOpen = [ 'visible', 'max-h-96', 'border-t', 'border-creme-dark' ];

		function setMenu( open ) {
			menuClosed.forEach( function ( cls ) {
				menu.classList.toggle( cls, ! open );
			} );

			menuOpen.forEach( function ( cls ) {
				menu.classList.toggle( cls, open );
			} );

			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			toggle.setAttribute(
				'aria-label',
				open ? toggle.getAttribute( 'data-label-close' ) : toggle.getAttribute( 'data-label-open' )
			);

			var iconOpen = toggle.querySelector( '[data-icon="open"]' );
			var iconClose = toggle.querySelector( '[data-icon="close"]' );

			if ( iconOpen && iconClose ) {
				iconOpen.classList.toggle( 'hidden', open );
				iconClose.classList.toggle( 'hidden', ! open );
			}
		}

		toggle.addEventListener( 'click', function () {
			setMenu( toggle.getAttribute( 'aria-expanded' ) !== 'true' );
		} );

		// Fecha ao escolher um item do menu.
		menu.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( 'a' ) ) {
				setMenu( false );
			}
		} );

		// Fecha com a tecla Esc.
		document.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' && toggle.getAttribute( 'aria-expanded' ) === 'true' ) {
				setMenu( false );
				toggle.focus();
			}
		} );

		// Fecha ao passar para o layout desktop (breakpoint lg = 1024px).
		window.matchMedia( '(min-width: 1024px)' ).addEventListener( 'change', function ( event ) {
			if ( event.matches ) {
				setMenu( false );
			}
		} );
	} );

	/* ------------------------------------------------------------
	 * 4. FAQ (accordion)
	 *
	 * Cada bloco FAQ tem [data-faq]; abrir uma pergunta fecha as outras.
	 * O visual (abre/fecha com transição) vem do atributo data-open nas
	 * classes do Tailwind (group-data-[open=true]:...).
	 * ---------------------------------------------------------- */
	safe( function () {
		function setItem( item, open ) {
			var trigger = item.querySelector( '[data-faq-trigger]' );
			var panel = item.querySelector( '[data-faq-panel]' );

			item.setAttribute( 'data-open', open ? 'true' : 'false' );

			if ( trigger ) {
				trigger.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			}

			if ( panel ) {
				// Painel fechado fica fora da navegação por teclado e dos leitores de tela.
				panel.inert = ! open;
			}
		}

		document.querySelectorAll( '[data-faq]' ).forEach( function ( faq ) {
			var items = faq.querySelectorAll( '[data-faq-item]' );

			items.forEach( function ( item ) {
				setItem( item, item.getAttribute( 'data-open' ) === 'true' );
			} );

			faq.addEventListener( 'click', function ( event ) {
				var trigger = event.target.closest( '[data-faq-trigger]' );

				if ( ! trigger || ! faq.contains( trigger ) ) {
					return;
				}

				var current = trigger.closest( '[data-faq-item]' );
				var willOpen = current.getAttribute( 'data-open' ) !== 'true';

				items.forEach( function ( item ) {
					setItem( item, item === current ? willOpen : false );
				} );
			} );
		} );
	} );

	/* ------------------------------------------------------------
	 * 5. Aviso de cookies + modal de preferências (LGPD + Consent Mode v2)
	 *
	 * O estado padrão ("denied"), a restauração da escolha e o bloqueio do
	 * GTM ficam no <head> (inc/helpers.php > faruk_gtm_head), que expõe
	 * window.farukConsent { get(), set(analytics) }. Aqui fica só a interface:
	 *   - barra: "Aceitar" / "Recusar" (mesmo peso visual) se ainda não houve escolha;
	 *   - modal: "Necessários" (sempre ativos) + "Análise" (liga/desliga) e
	 *     "Salvar preferências"; abre pelo botão "Gerenciar cookies" (rodapé);
	 *   - o GTM só carrega depois que "Análise" for autorizada.
	 * ---------------------------------------------------------- */
	safe( function () {
		var banner = document.querySelector( '[data-cookie-banner]' );
		var modal = document.querySelector( '[data-cookie-modal]' );
		var consent = window.farukConsent;

		if ( ! banner || ! modal || ! consent ) {
			return;
		}

		var dialog = modal.querySelector( '[role="dialog"]' );
		var toggle = modal.querySelector( '[data-cookie-analytics]' );
		var stateLabel = modal.querySelector( '[data-cookie-analytics-state]' );
		var lastFocus = null;
		var modalTimer = null;
		var bannerTimer = null;

		function nextFrames( callback ) {
			// Dois quadros: o navegador registra o estado inicial antes da transição.
			window.requestAnimationFrame( function () {
				window.requestAnimationFrame( callback );
			} );
		}

		function showBanner() {
			window.clearTimeout( bannerTimer );
			banner.hidden = false;
			nextFrames( function () {
				banner.setAttribute( 'data-open', 'true' );
			} );
		}

		function hideBanner() {
			banner.setAttribute( 'data-open', 'false' );
			window.clearTimeout( bannerTimer );
			bannerTimer = window.setTimeout( function () {
				banner.hidden = true;
			}, 450 );
		}

		function syncToggleLabel() {
			if ( stateLabel ) {
				stateLabel.textContent = toggle.checked ? 'Ativado' : 'Desativado';
			}
		}

		function focusables() {
			return Array.prototype.slice
				.call( dialog.querySelectorAll( 'a[href], button:not([disabled]), input:not([disabled])' ) )
				.filter( function ( el ) {
					return el.getClientRects().length > 0;
				} );
		}

		function openModal( opener ) {
			window.clearTimeout( modalTimer );
			lastFocus = opener || document.activeElement;

			var saved = consent.get();
			toggle.checked = !! ( saved && saved.analytics );
			syncToggleLabel();

			modal.hidden = false;
			document.documentElement.classList.add( 'fc-lock' );
			nextFrames( function () {
				modal.setAttribute( 'data-open', 'true' );
				dialog.focus();
			} );
		}

		function closeModal() {
			if ( modal.hidden ) {
				return;
			}

			modal.setAttribute( 'data-open', 'false' );
			document.documentElement.classList.remove( 'fc-lock' );
			window.clearTimeout( modalTimer );
			modalTimer = window.setTimeout( function () {
				modal.hidden = true;
			}, 260 );

			if ( lastFocus && document.contains( lastFocus ) && typeof lastFocus.focus === 'function' ) {
				lastFocus.focus();
			}
		}

		function choose( analytics ) {
			consent.set( analytics );
			hideBanner();
		}

		var accept = banner.querySelector( '[data-cookie-accept]' );
		var decline = banner.querySelector( '[data-cookie-decline]' );
		var save = modal.querySelector( '[data-cookie-save]' );

		if ( accept ) {
			accept.addEventListener( 'click', function () {
				choose( true );
			} );
		}

		if ( decline ) {
			decline.addEventListener( 'click', function () {
				choose( false );
			} );
		}

		if ( save ) {
			save.addEventListener( 'click', function () {
				choose( toggle.checked );
				closeModal();
			} );
		}

		toggle.addEventListener( 'change', syncToggleLabel );

		modal.querySelectorAll( '[data-cookie-close]' ).forEach( function ( el ) {
			el.addEventListener( 'click', closeModal );
		} );

		document.querySelectorAll( '[data-cookie-settings]' ).forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				openModal( button );
			} );
		} );

		// Esc fecha o modal (sem salvar); Tab fica preso dentro dele.
		document.addEventListener( 'keydown', function ( event ) {
			if ( modal.hidden || modal.getAttribute( 'data-open' ) !== 'true' ) {
				return;
			}

			if ( event.key === 'Escape' ) {
				event.preventDefault();
				closeModal();
				return;
			}

			if ( event.key !== 'Tab' ) {
				return;
			}

			var items = focusables();

			if ( ! items.length ) {
				return;
			}

			var first = items[ 0 ];
			var last = items[ items.length - 1 ];
			var active = document.activeElement;

			if ( event.shiftKey && ( active === first || active === dialog ) ) {
				event.preventDefault();
				last.focus();
			} else if ( ! event.shiftKey && active === last ) {
				event.preventDefault();
				first.focus();
			} else if ( ! dialog.contains( active ) ) {
				event.preventDefault();
				first.focus();
			}
		} );

		if ( consent.get() === null ) {
			showBanner();
		}
	} );

	/* ------------------------------------------------------------
	 * 6. Voltar ao topo
	 *
	 * O botão [data-back-to-top] (footer.php) aparece, com fade, depois
	 * que a primeira dobra (a altura da janela) é rolada, em qualquer
	 * página. Ao clicar, volta ao topo (suave, salvo "reduzir movimento").
	 * ---------------------------------------------------------- */
	safe( function () {
		var button = document.querySelector( '[data-back-to-top]' );

		if ( ! button ) {
			return;
		}

		var hidden = [ 'invisible', 'opacity-0', 'translate-y-2' ];
		var shown = [ 'visible', 'opacity-100', 'translate-y-0' ];
		var isVisible = null;
		var ticking = false;

		function setVisible( show ) {
			if ( show === isVisible ) {
				return;
			}

			isVisible = show;

			hidden.forEach( function ( cls ) {
				button.classList.toggle( cls, ! show );
			} );

			shown.forEach( function ( cls ) {
				button.classList.toggle( cls, show );
			} );
		}

		function update() {
			ticking = false;
			setVisible( window.scrollY > window.innerHeight * 0.9 );
		}

		window.addEventListener(
			'scroll',
			function () {
				if ( ! ticking ) {
					ticking = true;
					window.requestAnimationFrame( update );
				}
			},
			{ passive: true }
		);

		button.addEventListener( 'click', function () {
			var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

			window.scrollTo( { top: 0, behavior: reduce ? 'auto' : 'smooth' } );
		} );

		update();
	} );
}() );
