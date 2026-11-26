# Elementos rastreados

Gerado a partir dos **templates reais do tema**, renderizados com os blocos padrão (textos provisórios) e clicados no Chromium em desktop e mobile. O `page_name` **não é fixo**: é lido da URL no clique (`home`, `sobre`, `arteterapia-junguiana`, `grupos-projetos-e-vivencias`, `contato`, `politica-de-privacidade`...). Por isso, os elementos globais abaixo valem para qualquer página, e a coluna "Página" nos demais mostra onde foram renderizados no teste.

- Os `button_label` dos botões editáveis no painel (Hero, Duas Portas, Grupos, Escolas e Empresas etc.) seguem o texto cadastrado no Gutenberg; aqui aparece o texto padrão/de teste.
- A composição real das páginas (quais blocos entram em qual página) é definida no WordPress. Blocos que aparecem em várias páginas (Hero interno, Chamada Final) usam o **mesmo** `button_name`; a página é diferenciada pelo `page_name`.
- Menus (desktop, mobile e rodapé) têm nomes distintos, derivados do destino do link (não de IDs do WordPress).
- `contact_whatsapp` e `contact_instagram` são cartões inteiros clicáveis: o `button_label` é o texto visível completo do cartão.

## Elementos globais (cabeçalho, rodapé, botão flutuante, banner de cookies)

| Página | Evento | section_name | button_name | button_label |
|---|---|---|---|---|
| todas as páginas | `navigation_click` | `header` | `header_logo` | Faruk Arteterapia Junguiana — **não dispara aqui: âncora da mesma página** |
| todas as páginas | `navigation_click` | `header` | `header_menu_home` | Início — **não dispara aqui: âncora da mesma página** |
| todas as páginas | `navigation_click` | `header` | `header_menu_arteterapia_junguiana` | Arteterapia Junguiana |
| todas as páginas | `navigation_click` | `header` | `header_menu_grupos_projetos_e_vivencias` | Grupos, projetos e vivências |
| todas as páginas | `navigation_click` | `header` | `header_menu_sobre` | Sobre |
| todas as páginas | `navigation_click` | `header` | `header_menu_contato` | Contato |
| todas as páginas | `whatsapp_click` | `header` | `header_whatsapp` | WhatsApp |
| todas as páginas | `navigation_click` | `header` | `header_mobile_menu_home` | Início — **não dispara aqui: âncora da mesma página** |
| todas as páginas | `navigation_click` | `header` | `header_mobile_menu_arteterapia_junguiana` | Arteterapia Junguiana |
| todas as páginas | `navigation_click` | `header` | `header_mobile_menu_grupos_projetos_e_vivencias` | Grupos, projetos e vivências |
| todas as páginas | `navigation_click` | `header` | `header_mobile_menu_sobre` | Sobre |
| todas as páginas | `navigation_click` | `header` | `header_mobile_menu_contato` | Contato |
| todas as páginas | `whatsapp_click` | `header` | `header_mobile_whatsapp` | Fale pelo WhatsApp |
| todas as páginas | `navigation_click` | `footer` | `footer_menu_home` | Início — **não dispara aqui: âncora da mesma página** |
| todas as páginas | `navigation_click` | `footer` | `footer_menu_arteterapia_junguiana` | Arteterapia Junguiana |
| todas as páginas | `navigation_click` | `footer` | `footer_menu_grupos_projetos_e_vivencias` | Grupos, projetos e vivências |
| todas as páginas | `navigation_click` | `footer` | `footer_menu_sobre` | Sobre |
| todas as páginas | `navigation_click` | `footer` | `footer_menu_contato` | Contato |
| todas as páginas | `whatsapp_click` | `footer` | `footer_whatsapp` | WhatsApp |
| todas as páginas | `social_click` | `footer` | `footer_instagram` | Instagram |
| todas as páginas | `navigation_click` | `footer` | `footer_privacy_policy` | Política de Privacidade |
| todas as páginas | `navigation_click` | `footer` | `footer_cookies_policy` | Política de Cookies |
| todas as páginas | `whatsapp_click` | `floating_button` | `floating_whatsapp` | Falar pelo WhatsApp *(aria-label)* |
| todas as páginas | `navigation_click` | `cookie_banner` | `cookie_banner_privacy_policy` | Política de Privacidade |
| todas as páginas | `navigation_click` | `cookie_banner` | `cookie_banner_cookies_policy` | Política de Cookies |
| todas as páginas (modal aberto) | `navigation_click` | `cookie_modal` | `cookie_modal_privacy_policy` | Política de Privacidade |
| todas as páginas (modal aberto) | `navigation_click` | `cookie_modal` | `cookie_modal_cookies_policy` | Política de Cookies |

## Elementos específicos de página/bloco

| Página | Evento | section_name | button_name | button_label |
|---|---|---|---|---|
| home | `whatsapp_click` | `hero` | `hero_slide_1_whatsapp` | Falar pelo WhatsApp |
| home | `navigation_click` | `hero` | `hero_slide_2_cta` | Ver projeto |
| home | `navigation_click` | `hero` | `hero_slide_3_cta` | Ancora Home — **não dispara aqui: âncora da mesma página** |
| home | `navigation_click` | `hero` | `hero_slide_4_cta` | Form externo |
| home | `navigation_click` | `dual_entry` | `dual_entry_card_1` | Conhecer |
| home | `navigation_click` | `dual_entry` | `dual_entry_card_2` | Explorar |
| home | `navigation_click` | `sobre` | `about_summary_cta` | Conhecer minha história |
| home | `whatsapp_click` | `cta_final` | `final_cta_whatsapp` | Falar pelo WhatsApp |
| arteterapia-junguiana | `whatsapp_click` | `hero` | `hero_whatsapp` | Falar pelo WhatsApp |
| arteterapia-junguiana | `whatsapp_click` | `cta_final` | `final_cta_whatsapp` | Falar pelo WhatsApp |
| grupos-projetos-e-vivencias | `navigation_click` | `hero` | `hero_cta` | Ver o Sobre |
| grupos-projetos-e-vivencias | `navigation_click` | `grupos` | `groups_project_1_signup` | Inscrever-se |
| grupos-projetos-e-vivencias | `whatsapp_click` | `grupos` | `groups_waitlist_whatsapp` | Entrar na lista de espera |
| grupos-projetos-e-vivencias | `navigation_click` | `escolas_empresas` | `schools_companies_1_cta` | Quero saber mais |
| grupos-projetos-e-vivencias | `navigation_click` | `escolas_empresas` | `schools_companies_2_cta` | Quero saber mais |
| grupos-projetos-e-vivencias | `navigation_click` | `supervisao` | `supervision_cta` | Quero saber mais |
| sobre | `navigation_click` | `hero` | `hero_cta` | Formulário |
| sobre | `whatsapp_click` | `cta_final` | `final_cta_whatsapp` | Falar pelo WhatsApp |
| contato | `whatsapp_click` | `contato` | `contact_whatsapp` | WhatsApp Canal principal Resposta mais rápida. Ideal para… |
| contato | `social_click` | `contato` | `contact_instagram` | Instagram @faruk.arteterapia Conteúdos sobre arteterapia,… |
| contato | `navigation_click` | `outros_formatos` | `contact_other_formats` | Ir para grupos e projetos |

## Elementos que usam `aria-label` como `button_label`

- `floating_whatsapp`: “Falar pelo WhatsApp”

## Existem no site e **não** são rastreados (por regra do padrão)

- Âncoras da mesma página (Navegação por Âncoras: `#grupos`, `#escolas-empresas`, `#supervisao`) e botão de destino igual à página atual.
- `mailto:` (e-mail do rodapé) e `tel:` (telefone e CVV 188).
- Botões de interface: abrir/fechar menu, FAQ, "Gerenciar cookies", Aceitar/Recusar cookies, chave Análise e "Salvar preferências" do modal, "Voltar ao topo", setas e pontos dos carrosséis.
- Links externos sem marcação (por exemplo, links inseridos manualmente em textos).
- Logo do rodapé (não é um link).

## Regra de destino dos botões editáveis

Botões cuja URL é cadastrada no painel (Hero, Duas Portas, Sobre da Home, Canais de Contato, Grupos, Escolas e Empresas, Supervisão) são marcados pelo **destino**: `wa.me`/`whatsapp.com` ⇒ `whatsapp_click`; Instagram, Facebook, LinkedIn, YouTube, TikTok, X/Twitter, Threads, Pinterest e Telegram ⇒ `social_click`; qualquer outro ⇒ `navigation_click` (inclusive Google Forms). Se o destino for uma âncora da própria página, não dispara.
