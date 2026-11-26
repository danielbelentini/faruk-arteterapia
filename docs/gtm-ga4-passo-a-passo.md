# GTM e GA4 — passo a passo para o site do Faruk

> **Ainda não executar.** Este roteiro só vale quando o site estiver publicado em ambiente de homologação. O GTM **não está instalado** e o GA4 **não está recebendo eventos** deste site. O código do site (dataLayer) já está pronto e funciona sem o GTM.
>
> Pontos marcados com **⚠ conferir na tela** dependem da versão atual da interface do GTM/GA4, que muda com frequência.

Resumo do que o site envia (padrão D.R.A. Seguros):

| Evento | Parâmetros (todos eventos) |
|---|---|
| `whatsapp_click` · `navigation_click` · `social_click` | `page_name` · `section_name` · `button_name` · `button_label` · `link_url` |

## Parte 1 — Google Tag Manager

### 1.1 Preparar o contêiner

1. Crie (ou abra) o contêiner **Web** do Faruk em tagmanager.google.com.
2. Em **Variáveis → Variáveis integradas → Configurar**, ative **Event** (*Evento*). Ela será usada como `{{Event}}` no nome do evento das tags.

### 1.2 Variáveis de camada de dados (DLV)

Em **Variáveis → Variáveis definidas pelo usuário → Nova → Configuração da variável → Variável da camada de dados**. Crie cinco, com **Versão da camada de dados = Versão 2**:

| Nome da variável (sugestão) | Nome da variável da camada de dados |
|---|---|
| `DLV - page_name` | `page_name` |
| `DLV - section_name` | `section_name` |
| `DLV - button_name` | `button_name` |
| `DLV - button_label` | `button_label` |
| `DLV - link_url` | `link_url` |

Os nomes devem ser **idênticos** aos do dataLayer (minúsculas, com `_`).

### 1.3 Acionadores (Evento personalizado)

Em **Acionadores → Novo → Configuração do acionador → Evento personalizado**. Crie três:

| Nome | Nome do evento | Usar correspondência de regex | Este acionador é disparado em |
|---|---|---|---|
| `CE - whatsapp_click` | `whatsapp_click` | **desmarcado** | Todos os eventos personalizados |
| `CE - navigation_click` | `navigation_click` | **desmarcado** | Todos os eventos personalizados |
| `CE - social_click` | `social_click` | **desmarcado** | Todos os eventos personalizados |

Use **correspondência exata**, sem regex: um acionador com regex sobreposta (por exemplo, `.*_click`) dispara duas tags para o mesmo evento.

### 1.4 Tags de evento do GA4

Em **Tags → Nova → Configuração da tag → Google Analytics: evento GA4** (⚠ conferir na tela: em contêineres novos, o campo pode aparecer como **ID da tag do Google / ID de métricas**, e pode haver uma tag "Tag do Google" de configuração criada antes).

1. Se ainda não existir, crie a **Tag do Google** (configuração) com o ID de métricas do GA4 (`G-XXXXXXXXXX`), acionada por **Initialization – All Pages**.
2. Para cada evento, crie uma tag de evento do GA4:

| Tag | Nome do evento | Acionador |
|---|---|---|
| `GA4 - whatsapp_click` | `{{Event}}` | `CE - whatsapp_click` |
| `GA4 - navigation_click` | `{{Event}}` | `CE - navigation_click` |
| `GA4 - social_click` | `{{Event}}` | `CE - social_click` |

3. Em cada tag, em **Parâmetros do evento**, adicione as cinco linhas:

| Nome do parâmetro | Valor |
|---|---|
| `page_name` | `{{DLV - page_name}}` |
| `section_name` | `{{DLV - section_name}}` |
| `button_name` | `{{DLV - button_name}}` |
| `button_label` | `{{DLV - button_label}}` |
| `link_url` | `{{DLV - link_url}}` |

Dica: crie a primeira tag completa e use **Duplicar** nas outras duas, trocando só o nome e o acionador.

### 1.5 Consentimento (Consent Mode v2)

O site define o Consent Mode v2 no `<head>` (`ad_storage`, `ad_user_data`, `ad_personalization` e `analytics_storage` = `denied`) e usa o **modelo básico**: o contêiner do GTM **só é carregado depois que o visitante autoriza "Análise"** (botão Aceitar ou chave Análise no modal). Ao autorizar, o site envia `consent update` (`analytics_storage` = `granted`) e o evento `cookie_consent_granted`. Cliques feitos antes da autorização não são enviados ao GTM. Lembre-se:

- No Preview, o painel **Consent** mostra o estado de cada evento. Se o visitante não aceitou, a tag do GA4 pode não enviar dados completos ou usar ping sem cookies. Como o GTM só carrega após a autorização, o Preview **só conecta depois que você aceitar os cookies** (ou abrir o modal pelo rodapé, ligar "Análise" e salvar). Para repetir o teste do zero, apague a chave `faruk_cookie_consent` do armazenamento local do navegador.
- ⚠ conferir na tela: **Administrador → Configurações do contêiner → Ativar visão geral do consentimento** e a aba **Consentimento** de cada tag (o padrão para tags do Google é já exigir `analytics_storage`).

### 1.6 Instalar o GTM no site (somente com o ambiente de homologação publicado)

1. Copie o ID do contêiner (`GTM-XXXXXXX`).
2. No WordPress: **Configurações do site → aba Rastreamento → "ID do Google Tag Manager"** — o campo que já existe. Cole o ID e salve.
3. Confira no código-fonte da página: o script do GTM no `<head>` e o `<noscript>` logo após a abertura do `<body>`.

Não instale plugins nem insira o snippet em outro lugar.

### 1.7 Testar no Preview

1. No GTM, clique em **Visualizar**, informe a URL do ambiente de homologação e conecte.
2. Aceite os cookies na barra (o GTM só carrega depois disso).
3. Clique em: WhatsApp do cabeçalho, um item do menu, o Instagram do rodapé, o botão flutuante e um botão de Grupos.
4. No painel de resumo, confirme, para cada clique, **um** evento (`whatsapp_click`, `navigation_click` ou `social_click`) e, na aba **Variáveis**, os cinco valores corretos. Na aba **Tags**, confirme **uma** tag disparada.

> **Lição da D.R.A. e do Kenpachi:** se `navigation_click` aparecer duplicado no DebugView, **confirme fora do Preview** antes de mexer no código. O modo Preview pode duplicar a visualização. Se o GTM disparar duas tags para o mesmo evento, revise acionadores com regex sobreposta. Não altere o código do site para corrigir um problema que seja só de configuração do GTM.

## Parte 2 — Google Analytics 4

### 2.1 Verificar o recebimento

1. Em **Relatórios → Tempo real**, clique nos botões do site e veja os três eventos aparecerem.
2. Em **Administrador → Exibição de dados → Eventos** (⚠ conferir na tela), confirme os três eventos na lista (podem levar algumas horas para aparecer aqui).

### 2.2 Testar no DebugView

1. Com o Preview do GTM ativo, o tráfego é enviado em modo de depuração. Abra **Administrador → Exibição de dados → DebugView** (⚠ conferir na tela).
2. Clique nos elementos do site e confirme cada evento e seus parâmetros (`page_name`, `section_name`, `button_name`, `button_label`, `link_url`).
3. Se houver duplicidade só aqui, veja a lição acima: pode ser do modo Preview.

### 2.3 Dimensões personalizadas (escopo Evento)

Em **Administrador → Exibição de dados → Definições personalizadas → Dimensões personalizadas → Criar dimensão personalizada** (⚠ conferir na tela). Crie quatro, todas com **Escopo = Evento**:

| Nome da dimensão | Escopo | Parâmetro do evento |
|---|---|---|
| Page name | Evento | `page_name` |
| Section name | Evento | `section_name` |
| Button name | Evento | `button_name` |
| Button label | Evento | `button_label` |

O parâmetro precisa já ter sido recebido ao menos uma vez para aparecer na lista, e o nome deve ser digitado exatamente igual. Os dados só aparecem nos relatórios **a partir da criação** da dimensão (não são retroativos). `link_url` não precisa de dimensão para este padrão.

### 2.4 Publicar a versão do GTM

1. No GTM, clique em **Enviar** (canto superior direito).
2. Escolha **Publicar e criar versão**, dê um nome (ex.: "dataLayer padrão D.R.A. v1") e uma descrição, e confirme.
3. Repita o teste no ambiente publicado, **fora do Preview**, e confirme no **Tempo real** do GA4 um evento por clique.

## Checklist rápido

- [ ] 5 DLVs criadas (nomes idênticos aos do dataLayer)
- [ ] 3 acionadores com correspondência **exata**
- [ ] 3 tags GA4 com `{{Event}}` e os 5 parâmetros
- [ ] Cookies aceitos para o teste (Consent Mode)
- [ ] ID do GTM inserido no campo do WordPress (só com homologação publicada)
- [ ] Preview: 1 evento e 1 tag por clique
- [ ] DebugView confere; duplicidade conferida **fora** do Preview
- [ ] 4 dimensões personalizadas (escopo Evento)
- [ ] Versão do GTM publicada
