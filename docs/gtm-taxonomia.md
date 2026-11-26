# Taxonomia de rastreamento — dataLayer (padrão D.R.A. Seguros)

Este site segue **o mesmo padrão** da D.R.A. Seguros e do Coach Kenpachi: os mesmos três eventos, os mesmos cinco parâmetros e a mesma lógica de identificação. **O padrão pertence à estrutura de trabalho, não ao projeto:** não crie eventos nem parâmetros novos neste site.

> O Google Tag Manager **não** faz parte desta implementação. O dataLayer funciona sem o GTM; o código do contêiner continua sendo inserido apenas no campo "ID do Google Tag Manager" de *Configurações do site*.

## Eventos (exclusivos)

| Evento | Quando dispara |
|---|---|
| `whatsapp_click` | Todo botão/link que leva ao WhatsApp. |
| `navigation_click` | Link "normal": leva a outra página (do site ou externa, como os Google Forms). **Âncora da mesma página não dispara.** A página de destino é comparada com a atual no momento do clique: `/#sobre` clicado em `/contato/` conta; clicado na Home não. |
| `social_click` | Links para redes sociais (hoje: Instagram). |

## Parâmetros (exatamente estes cinco, além de `event`)

```javascript
window.dataLayer.push({
  event: "whatsapp_click",
  page_name: "home",
  section_name: "hero",
  button_name: "hero_slide_1_whatsapp",
  button_label: "Falar pelo WhatsApp",
  link_url: "https://wa.me/..."
});
```

| Parâmetro | Origem |
|---|---|
| `page_name` | Slug da página, lido da URL **no momento do clique** (`home`, `sobre`, `arteterapia-junguiana`, `grupos-projetos-e-vivencias`, `contato`...). Funciona com o WordPress em subpasta. |
| `section_name` | `data-wa-section` / `data-track-section`. |
| `button_name` | `data-wa-button` / `data-track-button`. Identificador técnico estável; nunca o texto do botão. |
| `button_label` | Texto visível real, com espaços normalizados. Sem texto (ícone): o `aria-label` que já existe no elemento. |
| `link_url` | `href` completo, com UTMs e parâmetros preservados. |

O mesmo bloco (ex.: Hero interno, Chamada Final) pode aparecer em várias páginas com o **mesmo** `button_name`: o botão é identificado pela combinação `page_name` + `section_name` + `button_name`.

## Como funciona

- **Um único listener** por delegação em `assets/js/tracking.js` (carregado uma vez, em todas as páginas). Não existem listeners por botão.
- Cobre `click` (botão esquerdo) e `auxclick` (**somente** botão do meio), sem duplicar. Clique direito não gera evento.
- Sem `preventDefault`; o push é síncrono, antes da navegação.
- `mailto:` e `tel:` não são rastreados. Elementos sem atributos de marcação não geram evento (um link externo qualquer, por exemplo).
- Funciona com elementos inseridos depois do carregamento (a captura é feita no `document`).
- Inicializa `window.dataLayer = window.dataLayer || []`: nunca substitui um array existente.

## Marcação dos elementos

| Caso | Atributos |
|---|---|
| WhatsApp | `data-wa-section`, `data-wa-button` |
| Navegação / rede social | `data-track-event` (`navigation_click` ou `social_click`), `data-track-section`, `data-track-button` |

Valores de `data-track-event` diferentes de `navigation_click` e `social_click` são ignorados.

Nos templates PHP use as funções de `inc/tracking.php` (já escapam os valores):

```php
<a href="<?php echo faruk_whatsapp_url(); ?>"
   <?php echo faruk_wa_attrs( 'hero', 'hero_whatsapp' ); ?>>…</a>

<a href="https://instagram.com/…"
   <?php echo faruk_track_attrs( 'social_click', 'footer', 'footer_instagram' ); ?>>…</a>

<!-- URL editável no painel: o evento é escolhido pelo destino
     (wa.me => WhatsApp; rede social => social_click; resto => navigation_click) -->
<a href="<?php echo faruk_resolve_link( $url ); ?>"
   <?php echo faruk_link_attrs( $url, 'grupos', 'groups_project_1_signup' ); ?>>…</a>
```

### Como adicionar rastreamento a um novo elemento

Basta incluir os atributos acima (ou a função `faruk_*_attrs`) no link. Não é preciso mexer em JavaScript. Escolha um `button_name` **único na página** e um `section_name` existente (ou novo, em `snake_case`).

## Convenção de nomes

- `section_name`: `header`, `hero`, `dual_entry`, `sobre`, `grupos`, `escolas_empresas`, `supervisao`, `contato`, `outros_formatos`, `cta_final`, `footer`, `floating_button`, `cookie_banner`, `cookie_modal`.
- `button_name`: `<local>_<função>`, em `snake_case`.
- Menus: derivados do **destino** do link (não de IDs do WordPress, que mudam entre ambientes):
  `header_menu_<destino>`, `header_mobile_menu_<destino>`, `footer_menu_<destino>`. Ex.: `header_menu_sobre`, `header_mobile_menu_grupos_projetos_e_vivencias`. O destino `/` vira `home`; `/#sobre` vira `home_sobre`; destino externo usa o domínio.
- Itens repetidos (slides, cards): numerados pela posição (`hero_slide_2_cta`, `groups_project_1_signup`, `schools_companies_2_cta`).

Lista completa de elementos: `docs/elementos-rastreados.md`.

## Consentimento (Consent Mode v2)

O consentimento não faz parte dos três eventos do padrão, mas controla quando eles chegam ao GTM. Modelo básico: o GTM só é carregado depois que o visitante autoriza "Análise" (barra: Aceitar/Recusar; modal "Preferências de cookies" pelo rodapé). Sem autorização, nada é enviado ao GTM. O evento `cookie_consent_granted` é mantido e enviado uma vez ao autorizar. Os três eventos (`whatsapp_click`, `navigation_click`, `social_click`) e os cinco parâmetros não mudaram. Cliques anteriores à autorização são descartados do `dataLayer` antes do GTM carregar.

## Eventos da implementação anterior (removidos)

`nav_click`, `cta_click`, `anchor_nav_click`, `instagram_click`, `form_lead_click`, `faq_toggle`, `phone_click` e os parâmetros `link_location`, `link_text`, `item_name`, `lead_type` **não existem mais**. Os antigos atributos `data-gtm-*` também foram removidos.
