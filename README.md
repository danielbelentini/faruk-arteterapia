# Faruk Arteterapia — tema WordPress

Tema WordPress sob medida para o site de **Faruk, Arteterapeuta e Analista Junguiano**. Sem construtores de página (page builders) e sem plugins pagos: PHP nativo, Tailwind CSS e blocos do Gutenberg.

> Versão do tema: 0.1.0 · PHP 8.0+ · WordPress 6.4+

## 1. Visão geral da arquitetura

| Camada | Tecnologia | Observação |
|---|---|---|
| Tema | PHP nativo (WordPress) | Sem page builders |
| Estilos | Tailwind CSS v3 (CLI) | Compilado em `assets/css/main.css` |
| Blocos | Gutenberg + Carbon Fields (`Block::make`) | 19 blocos; templates em `template-parts/components/` |
| Ícones | Lucide, SVG inline | `inc/icons.php` (sem biblioteca no navegador) |
| Carrosséis | Swiper.js local | `assets/vendor/swiper/`, carregado só onde há o bloco |
| Fontes | `.woff2` hospedadas no tema | Cormorant Garamond e Outfit (sem Google Fonts) |
| Rastreamento | dataLayer (padrão D.R.A.) + GTM | `assets/js/tracking.js`, `inc/tracking.php`; taxonomia em `docs/gtm-taxonomia.md` |
| Privacidade | Barra de cookies + modal de preferências + Google Consent Mode v2 | LGPD; o GTM só carrega depois que o visitante autoriza "Análise" |

Princípios: leve (JavaScript global mínimo), acessível (foco visível, `aria-*`, "reduzir movimento") e editável (todo texto dos blocos é editável no Gutenberg; campos vazios usam textos provisórios).

## 2. Estrutura de pastas

```
faruk-arteterapia/
├── style.css                 Cabeçalho do tema (o CSS real é compilado)
├── functions.php             Constantes, menus, scripts, estilos, avisos
├── header.php / footer.php   Cabeçalho, menu, rodapé, banner de cookies
├── index.php                 Template de reserva (posts e demais)
├── page.php                  Páginas em largura total (blocos)
├── page-legal.php            Modelo "Página Legal"
├── page-politica-de-privacidade.php / page-politica-de-cookies.php
├── tailwind.config.js        Cores, fontes e animações da identidade
├── package.json / composer.json
├── assets/
│   ├── css/input.css         Fonte do Tailwind  →  main.css (gerado)
│   ├── js/main.js            JS global (menu, FAQ, barra e modal de cookies)
│   ├── css/cookie-consent.css Estilo da barra e do modal de cookies (escrito à mão, não depende do Tailwind)
│   ├── js/tracking.js        Rastreamento: único listener de cliques (dataLayer)
│   ├── js/hero-carousel.js   Carrossel do Hero (só onde há o bloco)
│   ├── js/testimonials-carousel.js
│   ├── fonts/                4 arquivos .woff2 (você adiciona)
│   ├── img/favicon/          Favicons claro/escuro (SVG, PNG, ICO) e manifest
│   ├── img/social/og-image.png   Imagem de compartilhamento 1200×630
│   └── vendor/swiper/        Gerado por "npm install"
├── inc/
│   ├── carbon-fields.php     Opções do tema + registro dos blocos
│   ├── helpers.php           Opções, GTM/Consent Mode, menus
│   ├── tracking.php          Carrega tracking.js + atributos de marcação (data-wa-*, data-track-*)
│   ├── head-meta.php         Favicons (claro/escuro) e Open Graph/Twitter Card
│   └── icons.php             Ícones Lucide (SVG inline)
├── template-parts/
│   ├── legal-page.php
│   └── components/           Um template por bloco + logo + banner
├── scripts/copy-vendor.js    Copia o Swiper para assets/vendor/
├── vendor/                   Carbon Fields (gerado por "composer install")
└── docs/                     Guias (instalação, deploy, checklist, testes)
```

### Blocos do Gutenberg (categoria "Faruk Arteterapia")

Hero Carrossel · Hero de Página Interna · Duas Portas de Entrada · Conceito Iceberg · Sobre da Home · Definição · Perfil Sobre · Trajetória · Formação e Valores · Como Funciona · Linguagens e Materiais · Escopo e Limites · FAQ Perguntas Frequentes · Depoimentos · Canais de Contato · Chamada Final WhatsApp · Grupos e Vivências · Navegação por Âncoras · Escolas e Empresas · Supervisão para Arteterapeutas.

**Fundo da seção:** todos os blocos de seção têm o campo "Fundo da seção" (Padrão/creme, Areia ou Branco; Linguagens e Materiais também tem a faixa verde escura). Alterne os fundos entre blocos vizinhos para separar as seções. No bloco Canais de Contato (3 seções), as seguintes alternam a partir do fundo escolhido. O Hero de Página Interna usa imagem de fundo opcional; sem imagem, mostra o degradê da marca (terracota ou verde sálvia).

(O banner de cookies e o logo são componentes do tema, não blocos.)

## 3. Build

Pré-requisitos: Node.js 20 LTS, Composer e PHP 8.0+. Passo a passo no Windows: `docs/instalacao-local-windows.md`.

```bash
npm install                          # instala Tailwind e Swiper; copia o Swiper para assets/vendor/
composer install                     # instala o Carbon Fields em vendor/
npm run dev                          # Tailwind em modo observação (durante o desenvolvimento)
npm run build                        # CSS final minificado (produção)
composer install --no-dev --optimize-autoloader   # dependências de produção
```

Regras do Tailwind neste tema:
- classes escritas por inteiro (nunca montadas por concatenação), senão não entram no CSS;
- as cores/fontes oficiais estão em `tailwind.config.js`;
- sempre rode `npm run build` antes de publicar.

## 4. Opções do tema (painel "Configurações do site")

| Aba | Campo | Uso |
|---|---|---|
| Contato | Link do WhatsApp | Todos os botões de WhatsApp (ex.: `https://wa.me/5511999999999`) |
| Contato | Link do Instagram | Rodapé e Canais de Contato |
| Contato | Telefone de exibição | Rodapé (link de ligação); vazio = oculto |
| Contato | E-mail de contato | Rodapé; vazio = oculto |
| Profissional | Registro profissional | Rodapé |
| Rastreamento | ID do Google Tag Manager | `GTM-XXXXXXX`; vazio = GTM desativado |
| Privacidade (LGPD) | Link da Política de Privacidade | Vazio = usa a página `/politica-de-privacidade/` |
| Privacidade (LGPD) | Link da Política de Cookies | Vazio = usa a página `/politica-de-cookies/` |
| Privacidade (LGPD) | Desativar o banner de cookies | Mantenha o banner se o GTM estiver ativo |

## 5. Rastreamento e privacidade

### dataLayer (padrão D.R.A. Seguros)

O site usa **três eventos** — `whatsapp_click`, `navigation_click` e `social_click` — sempre com **cinco parâmetros**: `page_name`, `section_name`, `button_name`, `button_label` e `link_url`. É o mesmo padrão da D.R.A. Seguros e do Coach Kenpachi; não crie eventos nem parâmetros novos.

- **Um único listener** por delegação: `assets/js/tracking.js` (carregado por `inc/tracking.php`). Não há listeners por botão.
- O JavaScript funciona **sem o GTM** instalado; o dataLayer é preenchido de qualquer forma.
- `page_name` vem da URL no momento do clique; `button_label` é o texto visível (ou o `aria-label`, se o elemento não tiver texto); `link_url` é o `href` completo, com UTMs.
- Âncoras da mesma página, `mailto:`, `tel:` e links sem marcação não geram evento. Clique do meio conta uma vez; clique direito não conta.

**Marcação dos elementos**

| Caso | Atributos |
|---|---|
| WhatsApp | `data-wa-section`, `data-wa-button` |
| Navegação / rede social | `data-track-event` (`navigation_click` ou `social_click`), `data-track-section`, `data-track-button` |

**Para rastrear um novo elemento**, basta marcar o link — nos templates, com `faruk_wa_attrs()`, `faruk_track_attrs()` ou `faruk_link_attrs()` (`inc/tracking.php`). Não é preciso mexer em JavaScript. Detalhes, convenção de nomes e exemplos: `docs/gtm-taxonomia.md`. Lista de todos os elementos: `docs/elementos-rastreados.md`. Passo a passo de GTM/GA4 (para quando houver ambiente de homologação): `docs/gtm-ga4-passo-a-passo.md`.

### Privacidade (inalterado)

- **Consentimento (Consent Mode v2, modelo básico):** a barra de cookies tem dois botões de mesmo peso, **Aceitar** e **Recusar**. O modal **Preferências de cookies** abre pelo link "Gerenciar cookies" do rodapé e tem *Necessários* (sempre ativos) e *Análise* (desligada por padrão). O **GTM só é carregado depois que "Análise" é autorizada**; sem escolha ou com "Recusar", nenhuma requisição ao GTM/Google é feita. Estado padrão: `ad_storage`, `ad_user_data`, `ad_personalization` e `analytics_storage` = `denied`; ao autorizar, só `analytics_storage` vira `granted` (as de publicidade ficam sempre `denied`) e é enviado `cookie_consent_granted`. Ao revogar, o consentimento volta a `denied` e os cookies `_ga`/`_ga_*` são apagados. A escolha fica em `localStorage` (`faruk_cookie_consent`); o valor antigo `granted`/`denied` continua sendo lido. Com "Desativar o banner de cookies" marcado, o GTM carrega direto (sem barra nem bloqueio). Com o banner ativo, o `<noscript>` do GTM não é impresso (sem JavaScript não há como consentir). Atualize o texto da página **Política de Cookies** no editor do WordPress para refletir as categorias *Necessários* e *Análise*.
- O banner é exibido por JavaScript (compatível com cache de página).

### Favicons e imagem de compartilhamento

- `inc/head-meta.php` imprime os favicons (versões para navegador **claro** e **escuro**, via `prefers-color-scheme`) e as tags Open Graph/Twitter Card. O ícone do site do Customizer do WordPress fica desativado no front-end, para não duplicar.
- As tags Open Graph/Twitter não são impressas se um plugin de SEO conhecido (Yoast, Rank Math, AIOSEO, SEOPress, The SEO Framework) estiver ativo.
- Imagem de compartilhamento: `assets/img/social/og-image.png` (1200×630). Os scrapers (WhatsApp, Facebook, LinkedIn) só conseguem lê-la com o site publicado.

## 6. Fluxo de trabalho e documentação

1. Desenvolvimento local: `docs/instalacao-local-windows.md`
2. Roteiro de testes: `docs/roteiro-de-testes.md`
3. Publicação: `docs/deploy-hostinger.md`
4. Depois do lançamento: `docs/checklist-pos-lancamento.md`
5. GTM e GA4 (quando houver homologação): `docs/gtm-ga4-passo-a-passo.md`

## 7. Pendências conhecidas

- Fontes `.woff2` em `assets/fonts/` (4 arquivos).
- Textos, imagens e depoimentos reais (os atuais são provisórios).
- Links dos Google Forms (com UTM) nos botões de inscrição, escolas, empresas e supervisão.
- Conteúdo jurídico das páginas de Privacidade e Cookies (revisão profissional).
- Comparar os ícones de `inc/icons.php` com a biblioteca Lucide (foram escritos manualmente).

## Licença

GPL-2.0-or-later.
