<?php
/**
 * Componente: aviso de cookies + modal de preferências (LGPD + Google Consent Mode v2).
 *
 * Barra: "Aceitar" e "Recusar" têm exatamente o mesmo peso visual (mesma classe).
 * Modal: "Necessários" (sempre ativos) e "Análise" (desativada até o visitante
 * autorizar). Abre pelo botão "Gerenciar cookies" do rodapé ([data-cookie-settings]).
 *
 * Os dois nascem escondidos (atributo hidden) e são exibidos por assets/js/main.js
 * (módulo 5) somente se o visitante ainda não escolheu. Isso evita que o banner
 * apareça "preso" em páginas servidas por cache. A escolha e o bloqueio do GTM
 * ficam em inc/helpers.php > faruk_gtm_head (window.farukConsent).
 *
 * Estilos: assets/css/cookie-consent.css (CSS próprio, não depende da compilação do Tailwind).
 *
 * @package faruk-arteterapia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$privacy_url = faruk_legal_url( 'privacy' );
$cookies_url = faruk_legal_url( 'cookies' );
?>
<div
	id="cookie-banner"
	class="fc-banner"
	role="region"
	aria-label="<?php esc_attr_e( 'Aviso de cookies', 'faruk-arteterapia' ); ?>"
	data-cookie-banner
	data-open="false"
	hidden
>
	<div class="fc-banner__inner">
		<div class="fc-banner__text">
			<p class="fc-banner__title"><?php esc_html_e( 'Sua privacidade é importante para nós.', 'faruk-arteterapia' ); ?></p>
			<p class="fc-banner__desc">
				<?php esc_html_e( 'Usamos cookies de análise para entender como o site é utilizado, somente com a sua autorização.', 'faruk-arteterapia' ); ?>
				<?php if ( $privacy_url ) : ?>
					<a href="<?php echo $privacy_url; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- já escapado em faruk_legal_url(). ?>" class="fc-link"<?php echo faruk_link_attrs( $privacy_url, 'cookie_banner', 'cookie_banner_privacy_policy' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado em faruk_atts_to_html(). ?>><?php esc_html_e( 'Política de Privacidade', 'faruk-arteterapia' ); ?></a>
				<?php endif; ?>
				<?php if ( $cookies_url ) : ?>
					<span aria-hidden="true">·</span>
					<a href="<?php echo $cookies_url; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- já escapado em faruk_legal_url(). ?>" class="fc-link"<?php echo faruk_link_attrs( $cookies_url, 'cookie_banner', 'cookie_banner_cookies_policy' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado em faruk_atts_to_html(). ?>><?php esc_html_e( 'Política de Cookies', 'faruk-arteterapia' ); ?></a>
				<?php endif; ?>
			</p>
		</div>

		<div class="fc-banner__actions">
			<button type="button" class="fc-btn" data-cookie-accept><?php esc_html_e( 'Aceitar', 'faruk-arteterapia' ); ?></button>
			<button type="button" class="fc-btn" data-cookie-decline><?php esc_html_e( 'Recusar', 'faruk-arteterapia' ); ?></button>
		</div>
	</div>
</div>

<div class="fc-modal" data-cookie-modal data-open="false" hidden>
	<div class="fc-modal__backdrop" data-cookie-close></div>
	<div
		class="fc-modal__dialog"
		role="dialog"
		aria-modal="true"
		aria-labelledby="cookie-modal-title"
		tabindex="-1"
	>
		<div class="fc-modal__head">
			<h2 id="cookie-modal-title" class="fc-modal__title"><?php esc_html_e( 'Preferências de cookies', 'faruk-arteterapia' ); ?></h2>
			<button type="button" class="fc-modal__close" data-cookie-close aria-label="<?php esc_attr_e( 'Fechar', 'faruk-arteterapia' ); ?>">
				<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M18 6 6 18M6 6l12 12"/></svg>
			</button>
		</div>

		<p class="fc-modal__intro">
			<?php esc_html_e( 'Você escolhe quais cookies opcionais podem ser usados. Recusar não impede a navegação no site nem o contato pelo WhatsApp.', 'faruk-arteterapia' ); ?>
			<?php if ( $privacy_url ) : ?>
				<br><a href="<?php echo $privacy_url; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- já escapado em faruk_legal_url(). ?>" class="fc-link"<?php echo faruk_link_attrs( $privacy_url, 'cookie_modal', 'cookie_modal_privacy_policy' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado em faruk_atts_to_html(). ?>><?php esc_html_e( 'Política de Privacidade', 'faruk-arteterapia' ); ?></a>
			<?php endif; ?>
			<?php if ( $cookies_url ) : ?>
				<?php if ( $privacy_url ) : ?><span aria-hidden="true">·</span><?php else : ?><br><?php endif; ?>
				<a href="<?php echo $cookies_url; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- já escapado em faruk_legal_url(). ?>" class="fc-link"<?php echo faruk_link_attrs( $cookies_url, 'cookie_modal', 'cookie_modal_cookies_policy' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado em faruk_atts_to_html(). ?>><?php esc_html_e( 'Política de Cookies', 'faruk-arteterapia' ); ?></a>
			<?php endif; ?>
		</p>

		<div class="fc-row">
			<div class="fc-row__head">
				<h3 class="fc-row__title"><?php esc_html_e( 'Necessários', 'faruk-arteterapia' ); ?></h3>
				<span class="fc-row__status"><?php esc_html_e( 'Sempre ativos', 'faruk-arteterapia' ); ?></span>
			</div>
			<p class="fc-row__desc"><?php esc_html_e( 'O site não usa cookies próprios para funcionar. Guardamos apenas o registro da sua escolha sobre cookies, no armazenamento local do seu navegador.', 'faruk-arteterapia' ); ?></p>
		</div>

		<div class="fc-row">
			<div class="fc-row__head">
				<h3 class="fc-row__title" id="cookie-analytics-label"><?php esc_html_e( 'Análise', 'faruk-arteterapia' ); ?></h3>
				<label class="fc-switch">
					<span class="fc-switch__state" data-cookie-analytics-state><?php esc_html_e( 'Desativado', 'faruk-arteterapia' ); ?></span>
					<input type="checkbox" class="fc-switch__input" role="switch" aria-labelledby="cookie-analytics-label" data-cookie-analytics>
					<span class="fc-switch__track" aria-hidden="true"></span>
				</label>
			</div>
			<p class="fc-row__desc"><?php esc_html_e( 'Nos ajudam a entender quais páginas são acessadas e como os botões do site são utilizados, por meio do Google Analytics (carregado pelo Google Tag Manager). Ficam desativados até você autorizar.', 'faruk-arteterapia' ); ?></p>
		</div>

		<button type="button" class="fc-btn fc-btn--save" data-cookie-save><?php esc_html_e( 'Salvar preferências', 'faruk-arteterapia' ); ?></button>
	</div>
</div>
