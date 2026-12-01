# Atividade em andamento

Esse repositório às vezes é trabalhado por duas sessões de IA ao mesmo
tempo (Claude e Codex, em janelas de terminal separadas). Já aconteceu
colisão real duas vezes num único dia (2026-09-08): dois crons de
renovação de certificado duplicados, e os dois mexendo no mesmo script
(`ops/sync-contador.sh`) ao mesmo tempo.

**Antes de editar qualquer arquivo, deploy na VPS, ou mexer em cron/systemd
deste projeto:**
1. Leia as duas seções abaixo. Se a outra IA tiver algo anotado que
   sobrepõe o que você ia fazer, pare e avise o usuário em vez de
   prosseguir.
2. Anote aqui o que você vai mexer, antes de começar.
3. Apague sua anotação (volte pra "(livre)") quando terminar ou for
   pausar por mais que alguns minutos.

Isso é só um acordo entre as sessões — não é reforçado por nenhuma
ferramenta. Só funciona se as duas realmente checarem antes de agir.

## Claude
(livre) — 2026-12-01: banco próprio dos coletores antigos no ar: `gr_contador_mysql` (mysql:8.0, porta 3306 pública, sem binlog, ~115 MB, teto 400 MB), domínio `sistemasrjd.com.br` → 82.25.76.130 (registro.br: provedor HostGator retirado, DNS do Registro.br). Usuário dos coletores `sistem84`@% (mysql_native_password, só SELECT/INSERT/UPDATE em `sistem84_impressoras.contador`); `gr_sync`@172.18.% (só leitura) usado por `ops/sync-contador.sh` (env em `/root/.config/gr-contador-sync.env`, cópia `.bak-20261201T204617Z`). Script `ops/contador-mysql.sh` (--dry-run/--apply/--continuar/--desfazer). Domínio só até vencer (05/02/2027), enquanto os clientes migram para o coletor da API.

(livre) — 2026-09-20: Publicação inicial do **RJD Sistemas PDV** concluída.
Página pública: `/rjd-sistemas-pdv/` (ID 5774), renderizada pelo novo
MU-plugin `wordpress/mu-plugins/gr-rjd-product.php`. O formulário chama
`POST https://api.grcartuchos.com.br/projos/register`, criando a licença ativa
por três meses e tratando e-mail duplicado, limite e erros de rede. Produto
WooCommerce publicado: ID 5775, `RJD Sistemas PDV — 3 meses grátis`, tipo
externo/virtual, preço R$0 e botão para a página de cadastro — sem carrinho ou
cobrança. Logo RJD anexado como imagem de destaque (mídia 5776). PHP lintado
no container; página e botão conferidos publicamente em desktop e celular.
Ainda não há instalador público nem cobrança Stripe: a página declara macOS
em preparação e Windows em desenvolvimento. Não alterar campanhas, Pixel,
siteAtende ou páginas de locação como parte deste trabalho.

(livre) — 2026-09-19: Pixel Meta `GR Cartuchos - Site` (ID `1741966330370457`) criado no portfólio `GR Cartuchos - Locação de Impressoras` e instalado no WordPress. Só carrega após consentimento de publicidade do CookieYes; `PageView`, `Contact` (clique em WhatsApp) e `Lead` (envio dos formulários do siteAtende) não enviam dados pessoais. Domínio `grcartuchos.com.br` verificado por metatag e Página oficial associada. API de Conversões permanece desativada.

(livre) — 2026-09-17: **fechamento da sessão de 2026-09-16** (dono vai
seguir com o Codex agora). Resumo do que foi feito nesse dia inteiro,
pra quem pegar o repositório a partir daqui:

1. As 4 páginas de maior bounce rate do GA4 (análise anterior) —
   Barueri e hub de São Paulo já estavam otimizadas (sem ação); Recarga
   de Cartucho (CEP corrigido + CTA mais claro) e Assistência Epson
   (card de preço R$220 adicionado) receberam correção real.
2. Auditoria completa de SEO/GEO na página de Guarulhos (post 432) —
   veio limpa quase toda, só faltava imagem de conteúdo e menção a
   Canon/Brother, corrigido.
3. **Acesso programático real ao Google Ads e ao GA4 configurado pela
   primeira vez** — ver seção nova "Google Ads + GA4 API access" no
   CLAUDE.md pra credenciais/como reusar. **Importante: esse acesso
   vive só no Mac desta sessão Claude (`~/.claude/*-tokens.json`), não
   está neste repositório nem disponível pro Codex automaticamente.**
4. Achados e corrigidos na conta do Ads (600-284-3019): 0 conversões
   reais apesar de cliques (rastreamento de WhatsApp e do widget
   siteatende nunca instalado no site — corrigido, ver commits
   `13cb05f` e `7dfee17`); 15 palavras-chave irrelevantes removidas;
   raio de alcance 15km→30km; campanha reestruturada em 2 grupos
   regionais (Guarulhos e São Paulo, cada um com URL final pra página
   certa em vez da home genérica).
5. Tentado acesso ao Perfil da Empresa no Google (Google Meu Negócio)
   — bloqueado por cota zero por padrão da API, exige pedido manual ao
   Google; deixado de lado por decisão do dono.

**Em aberto, pra quem continuar**:
- Saldo baixo da conta de Ads (visto no navegador em algum momento) —
  não confirmado se já foi resolvido pelo dono.
- Um dos dois anúncios da campanha ficou em revisão do Google depois
  da mudança de URL — deve liberar sozinho em horas/1 dia útil, só
  checar depois.
- Página-hub de São Paulo (post 3207) sem pitch/preço antes do
  diretório de bairros — ideia já discutida com o dono, não implementada
  ainda (ele pediu pra focar no Ads antes).
- `generate_lead` do siteatende deve virar conversão importável do GA4
  (hoje HIDDEN até o Google descobrir sozinho) em algumas semanas —
  trocar pela conversão manual atual (`chat: 5511992006743`) quando
  aparecer.
- Reavaliar lance automático (CPA-alvo) só depois de ~15-20 dias de
  conversão real acumulada.
- Bug antigo do `/produto/.../null` (JS do carrinho) — causa raiz nunca
  achada, só o sintoma redirecionado.

(livre) — 2026-09-16: cancelada a ideia de mexer na página-hub de São
Paulo por enquanto (dono pediu pra continuar no Google Ads em vez
disso) — nenhuma edição foi feita, `_elementor_data` do post 3207
intacto. Fica registrada como oportunidade pendente de qualquer forma:
adicionar pitch/preço/CTA logo após a "resposta rápida", antes do
diretório de 80+ bairros.

(livre) — 2026-09-16: **reestruturação regional da campanha do Google
Ads** (a pedido do dono, depois de confirmar CPC manual e propor
anúncio por região com página específica). Achado antes de mudar
qualquer coisa: o único anúncio ativo, num grupo literalmente chamado
"aluguel guarulhos", mandava todo mundo pra **home genérica** em vez
da página de Guarulhos que já existe pronta - prejudicava tanto a
Qualidade do anúncio quanto a conversão.

Levantei a distância real de todas as ~140 páginas de bairro do site
(extraindo o "a cerca de X km" já publicado em cada uma, direto do
`_elementor_data`) pra decidir o que entra no raio de 15km pedido:
Guarulhos (a cidade toda, incluindo as 11 páginas de bairro internas)
mais ~24 bairros de São Paulo entre 10-15km (Vila Guilherme, Santana,
Tucuruvi, Tatuapé, Penha, Belém, Casa Verde, Pari, etc.).

Decisão: em vez de criar ~24 grupos de anúncio sem nenhum dado de
busca por bairro ainda, fiz uma estrutura em 2 grupos:
1. **"aluguel guarulhos"** (já existia): URL final corrigida pra
   `/aluguel-de-impressoras-em-guarulhos/`, mais 2 palavras-chave
   novas qualificadas ("aluguel de impressoras guarulhos", "locação
   de impressoras guarulhos").
2. **"aluguel sao paulo"** (novo, grupo `199589425865`): 6 palavras-
   chave qualificadas com são paulo/sp, anúncio novo (mesmo texto já
   aprovado do anúncio de Guarulhos, só a última descrição trocada pra
   mencionar São Paulo em vez de Guarulhos), URL final pro **hub de São
   Paulo** (`/locacao-de-impressoras-sao-paulo/`) - que já lista os 80+
   bairros organizados por zona, deixando o próprio visitante navegar
   pro bairro dele em vez de eu escolher um no escuro.

**Combinado com o dono**: se o relatório de termos de busca mostrar
volume real de algum bairro específico depois de rodar um tempo, aí
sim criar um grupo dedicado pra esse bairro com a página específica -
abordagem orientada a dado real, não a granularidade preventiva.

(livre) — 2026-09-16: **conversão do widget siteatende no Google Ads**
(a pedido do dono, seguindo o mesmo achado do WhatsApp). O widget já
disparava um evento GA4 `generate_lead` num envio de lead bem-sucedido
(orçamento ou contato) - achado bom, só faltava o lado do Ads. Tentei
criar uma ação de conversão nova pro `generate_lead` via API e não deu:
conversão importada do GA4 só pode ser **habilitada** via API depois
que o próprio Google já descobriu o evento sozinho (fica em status
HIDDEN até isso acontecer) - não dá pra criar uma do zero, e esse
evento específico ainda não tinha sido descoberto.

Caminho mais rápido: já existia uma ação de conversão **pronta e
habilitada** no Ads ("Contato", evento esperado
`chat: 5511992006743`) que nunca recebeu dado real - mesma classe de
problema do WhatsApp, código nunca instalado. Adicionado um segundo
`trackEvent('chat: 5511992006743', ...)` logo depois do
`generate_lead` já existente, nos dois formulários (orçamento e
contato) de `siteatende.js`. Versão `1.1.18`, backup em
`/root/backups/siteatende-20260916T1457Z-claude-adsconv/`. Deploy pelo
skill `deploy-siteatende` (lint JS/PHP, cache limpo dos dois lados).

Testado ao vivo simulando o envio completo do formulário de orçamento
com a chamada de rede real interceptada (pra não gerar lead falso de
verdade) - sequência de eventos confirmada:
`chat_widget_open → chat_form_started → generate_lead →
chat: 5511992006743`.

**Em aberto**: o `generate_lead` deve aparecer como conversão
importável (HIDDEN) no Ads em algum momento nas próximas semanas,
depois que o Google processar volume suficiente - vale checar de vez
em quando e habilitar quando aparecer, é mais robusto/padrão do que
reaproveitar o nome de evento antigo do WhatsApp.

(livre) — 2026-09-16: **conectada a API do Google Ads pela primeira
vez** (a pedido do dono: "veja meu Google Ads"), com acesso real de
leitura+escrita na conta 600-284-3019. Setup: projeto novo no Google
Cloud (`lateral-avatar-508812-q6`), OAuth Desktop app, tela de
consentimento em modo teste (dono como test user), token trocado por
um listener local (`/tmp/gads-oauth`) que captura o `code` do redirect
`http://localhost:8721`. Acesso à API precisou de duas coisas que não
existiam antes: ativar a Google Ads API no projeto, e solicitar o
nível "Exploração" (aprovado automático em minutos) — o antigo token
de desenvolvedor foi descontinuado pelo Google em 09/09/2026, o fluxo
novo é todo via projeto do Cloud, sem precisar de conta de
administrador do Ads. Tokens salvos em `~/.claude/gads-tokens.json`
(fora do repo, `chmod 600`).

**Achados reais na conta, com dados de verdade (últimos 30 dias)**: de
~35 campanhas no histórico, só 1 está ativa ("Aluguel de impressoras
Guarulhos e sp") — R$253,58 gastos, 20 cliques, **0 conversões**. 62%
do gasto (R$156,69) veio de uma única palavra-chave ("locacao de
impressoras"), também com 0 conversão. Uma segunda conta vinculada
(3513335027) está desativada, sem acesso.

**Corrigido, a pedido do dono**:
1. Removidas 15 palavras-chave irrelevantes da campanha ativa (driver,
   download, conserto, curso, vaga, assistência, grátis, emprego,
   usada, erro, olx, comprar impressora, doméstica, mercadolivre,
   manutenção impressora doméstica) — confirmado com o dono que as 3
   restantes sem clique (afinko, rp prime, sinall) são nomes de
   concorrente, de propósito, mantidas.
2. Raio de alcance da campanha aumentado de 15km pra 30km (mesmo
   centro em Guarulhos) — a API não deixa editar o raio direto
   (`IMMUTABLE_FIELD`), precisou remover o critério antigo e criar um
   novo.
3. **Achada a causa mais provável do "0 conversões"**: a ação de
   conversão "whatsapp" já estava configurada no Ads
   (`AW-719780967/hQZICLbj17MaEOf4m9cC`) mas o código
   `gtag_report_conversion` nunca tinha sido instalado no site de
   verdade — confirmado lendo o HTML ao vivo (os botões de WhatsApp
   são só `<a href="https://wa.me/...">` puros, sem nenhum disparo de
   conversão). Corrigido com um mu-plugin novo,
   `gr-whatsapp-conversion.php` — um listener sitewide no rodapé que
   escuta clique em qualquer link `wa.me`/`api.whatsapp.com` e dispara
   a conversão, reaproveitando o `gtag` do GA4 já carregado (cobre
   todos os botões do site de uma vez, sem editar página por página).
   Testado ao vivo simulando um clique real no botão da home — o
   evento `conversion` disparou corretamente, junto com o
   `clique_whatsapp` que já existia.

**Nota de segurança**: essa mudança na conta do Ads (remover
palavra-chave + mudar raio) foi bloqueada uma vez pelo classificador
do modo automático do Claude Code por mexer com "transação do mundo
real" (gasto de anúncio) — o dono trocou de modo de permissão pra
aprovar manualmente antes de eu executar.

**Em aberto**: ainda não sei se o gasto/CPC atual é competitivo
(análise de concorrência dentro do próprio Ads não foi feita), nem se
vale ativar lance automático (Target CPA) agora que a conversão
principal está de fato rastreada — só faz sentido depois de acumular
alguns dias de dado real. Também não investiguei os outros ~10
"Local actions"/conversões do Perfil da Empresa (ligações, rotas,
etc.) — essas parecem vir do Google Business Profile, não do site.

(livre) — 2026-09-16: **auditoria completa de SEO/GEO na página
flagship de Guarulhos** (`aluguel-de-impressoras-em-guarulhos/`, post
432), a pedido do dono ("preciso que ela tenha o melhor SEO e GEO de
Guarulhos"). Checklist inteiro batido contra o que já é padrão no
resto do site: canonical correto, sem meta robots bloqueando, sitemap
inclui a página, schema válido (`Service`+`Offer`+`FAQPage`+
`speakable`, sem `LocalBusiness` concorrente), 1 único H1, 0 markdown
sobrando, `llms.txt` já cita essa página por nome como referência da
cidade-sede. Core Web Vitals medidos com `agent-browser vitals`: TTFB
89.6ms, FCP/LCP 996ms, CLS 0.01 — excelente, sem gargalo de
performance.

**Achado 1 gap real e corrigido**: a página não tinha nenhuma imagem
de conteúdo (só o logo, 2x) e nunca mencionava os dois diferenciais de
equipamento (Canon 1643 / Brother com fusor reforçado) já usados com
sucesso nas 103 páginas de bairro — justamente ausentes na página mais
importante do site. Adicionada uma seção nova ("Canon ou Brother: qual
impressora você recebe em Guarulhos") entre "O que está incluso" e
"Quanto custa", com 2 fotos reais já existentes na biblioteca de mídia
(`canon-1643.png` id 1981, alt já correto; `i2.webp` id 1676, o
Brother multifuncional já usado nas outras páginas) — zero upload
novo, só reaproveitando assets já testados. String-splice em
`_elementor_data`, `wp_slash()` + `--user=1`, cache purgado.

**Lição nova, relevante pra qualquer futura edição em post antigo**:
este post (432) guarda `_elementor_data` com barras e acentos
**literais** (`</style>`, `página`), diferente de posts mais recentes
(3410, 3466) que guardam `\/` e `á` escapados — confirmado
comparando os bytes crus antes de montar qualquer âncora de
string-splice. Descobri isso depois de uma âncora falhar com "achei 0
ocorrências" mesmo copiando o texto certo — o script de fix usa
`json_encode($texto, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)`
pra bater com a convenção real deste post especificamente. **Sempre
confirmar a convenção de escaping de cada post antes de montar uma
âncora — não assumir que todos os posts do site foram salvos da mesma
forma.**

Verificado ao vivo: seção renderiza corretamente (screenshot desktop),
schema continua válido (2 blocos JSON-LD, ambos parseiam), FAQ e H1
intactos, imagens carregam com alt text correto.

(livre) — 2026-09-16: **trabalho nas 4 páginas de maior bounce rate do
GA4** (post do dono: "pode trabalhar nas páginas que precisa de
melhoria"). Antes de reescrever qualquer coisa, investiguei o HTML ao
vivo das 4 (não só confiei no número do GA4) e descobri que 2 delas já
tinham sido otimizadas a fundo em 2026-09-09 (Barueri: hero
premium+preço+schema `Offer`; hub São Paulo: diretório completo com
`ItemList`/`CollectionPage`) — o bounce de 28 dias provavelmente ainda
carrega semanas anteriores a essa reforma, então não reescrevi nada
nelas agora (recomendei ao dono conferir um período mais curto, pós
09/09, antes de decidir se ainda precisam de mais trabalho). Também
confirmei, com verificação byte-a-byte, que a nota de planejamento
embutida no HTML da página de Barueri está corretamente dentro de um
comentário HTML contínuo (sem fechamento prematuro) — não vaza como
texto visível, foi falso alarme da minha própria extração por regex.

Achado e corrigido de verdade, na página **Recarga de Cartucho** (post
3466): CEP desatualizado (`07273-000`) sobrevivendo em 2 lugares —
o widget "Nossa Loja Física" dentro do `_elementor_data` (texto
visível na página) e o `post_content` (mirror que alimenta a meta
`og:description`) — enquanto o schema sitewide já usava o CEP certo
(`07241-090`) desde 2026-09-08. Corrigido nos dois lugares, string-splice
+ `wp_slash()` + `--user=1` como sempre, confirmado ao vivo (0
ocorrências do CEP antigo em toda a página). Também troquei o texto do
CTA principal dessa página (ícone do WhatsApp + "Saiba Mais", genérico
demais) por "Chamar no WhatsApp" — o link já funcionava, só a intenção
de ação não ficava clara.

Página de **Assistência Técnica Epson** (3410, a de menor bounce das 4,
57%): dono confirmou o preço real do serviço mais pedido (limpeza de
cabeça de impressão + retirada de ar do sistema + troca de almofada e
reset, tudo por R$220) — adicionado um card de preço no hero, logo
acima do botão "SOLICITAR ORÇAMENTO WHATSAPP", com o estilo (cores,
fonte, cantos arredondados) já usado no resto dessa página. Inserção
por string-splice em `_elementor_data` (ancora construída com
`json_encode()` sobre o texto puro em vez de digitar `\uXXXX`/`\/` na
mão — digitar esses escapes manualmente decodificou errado na primeira
tentativa, ver lição abaixo), `wp_slash()` + `--user=1`, cache purgado.
Verificado ao vivo: card renderiza exatamente antes do CTA (298
caracteres de distância, só a tag `<a>` no meio).

**Lição nova**: ao montar uma âncora de string-splice que precisa bater
byte-a-byte com um texto já salvo em `_elementor_data` (que guarda
acentos como `á` e barras como `\/`), não digite esses escapes à
mão no PHP — o pipeline de escrita de arquivo decodifica `\uXXXX` pra o
caractere literal antes de chegar no disco, então a âncora nunca bate
(0 ocorrências). Construa a âncora a partir do texto puro (com acento
normal) e rode `json_encode()` nela, removendo as aspas externas — isso
reproduz exatamente o mesmo escaping que o Elementor/WordPress usou pra
salvar o texto original.

(livre) — 2026-09-16: **análise do GA4 (28 dias) + correção de 404s
reais.** Pedido pelo dono: acesso programático ao GA4 continua
bloqueado (falta escopo `analytics.readonly` no token do Site Kit —
reconectar não resolveu, precisa desconectar+revogar no Google e
reconectar do zero; deixado pra depois). Dono colou o CSV do relatório
manualmente.

Achado principal: a página "Não encontrada" é a **2ª mais vista do
site** (23 visualizações/28 dias). Fui nos logs do `zap_nginx` achar as
URLs quebradas de verdade (cuidado: esse nginx serve vários domínios no
mesmo log, sem campo de host — precisa filtrar por palavra-chave do
conteúdo, não por domínio). Corrigido via `wordpress/mu-plugins/gr-fix-404s.php`
(novo):
- Slug com erro de acentuação: `aluguel-de-impressoras-gopoiva-guarulhos`
  → corrigido o post 5755 pro certo (`gopouva`) + redirect do antigo.
  **Atenção**: `wp post update --post_name=...` via CLI **não** aciona o
  redirect automático de slug antigo do WordPress (`_wp_old_slug`) do
  jeito que editar pelo wp-admin aciona — confirmado ao vivo (meta não
  foi setada, URL antiga dava 404 puro). Sempre que trocar slug via
  wp-cli, adicionar o redirect manualmente.
- `impressora-multifuncional-laser-monocromatica-ricoh-mp-305spf` nunca
  existiu nesse WordPress (nem em lixeira) — redirect pra categoria de
  multifuncionais mono.
- `/sistema/consultaimpressoras.php` (ferramenta legada HostGator, já
  descartada como "sem tráfego" numa sessão anterior) na verdade recebeu
  **15 acessos** nos últimos 28 dias — redirect pra home em vez de 404.
- **Bug de JS real, ainda não achei a causa raiz**: várias URLs de
  produto/carrinho terminando em `/null` (`/produto/{slug}/null`,
  `/carrinho/null`) — provavelmente do widget "WP Menu Cart" ou do
  carrinho customizado do header, gerando um link com variável
  indefinida. Corrigido o sintoma (redirect genérico que corta o sufixo
  `/null`), mas a causa raiz no JS continua sem achar — vale investigar
  quando sobrar tempo.

Também achados, sem correção ainda (precisam de decisão de conteúdo, não
é bug técnico): página de Barueri com 83% de rejeição apesar de tráfego
real, hub de São Paulo com 67%, Recarga de cartucho 75%, Assistência
técnica Epson 57%.

(livre) — 2026-09-16: **`/contato` já existia (página 48, formulário
WPForms #104) — descoberto só depois de eu já ter criado uma segunda
página por engano.** O dono pediu uma página de contato "parecida com a
do zap-agenda"; eu não conferi antes se já existia uma, criei uma nova
com `post_name=contato`, e o WordPress silenciosamente renomeou pra
`contato-2` (sem erro) porque o slug já estava em uso. **Apaguei a
duplicata (post 5769)** assim que percebi.

**Achado real na página que já existia**: a notificação do WPForms #104
mandava pra `janaine@grcartuchos.com.br,rodolfocella@gmail.com` juntos —
o mesmo bug de e-mail misto interno+externo já documentado abaixo (caso
do WooCommerce, 2026-09-15). Confirmei com um teste direto de
`wp_mail()`: com os dois juntos, a função retorna `false` (diferente do
caso do WooCommerce, aqui o e-mail *ainda chega* pra Janaine mesmo assim,
mas quase certamente nunca chegou pro Gmail externo, já que esse relay
não entrega fora de `@grcartuchos.com.br`). **Corrigido**: notificação
agora só vai pra `janaine@grcartuchos.com.br` (mesma técnica de
substituição de string usada no `_elementor_data`, sem decodificar o
JSON inteiro). Reteste depois da correção: `wp_mail()` retornou `true` e
o e-mail chegou no Maildir dela. Dois e-mails de teste ("TESTE
diagnostico contato" e "... - pode apagar") ficaram na caixa da Janaine,
pode apagar.

Página `/contato` verificada no ar (HTTP 200) depois da correção; nada
mais nela foi alterado.

(livre) — 2026-09-15, continuação: **e-mail de "novo pedido" do
WooCommerce agora avisa a Janaine.** O dono pediu que toda venda gere
aviso por e-mail pra `janaine@grcartuchos.com.br`. O WooCommerce já tem
esse e-mail nativo ("New order"), só que ia pro e-mail pessoal do dono
(`rodolfocella@gmail.com`, o `admin_email` do site) — troquei o
destinatário configurado (`woocommerce_new_order_settings['recipient']`,
**não** a option solta `woocommerce_email_recipient_new_order`, que o
WooCommerce não lê de verdade — essa é só um resquício/opção não usada).

- **Achado real no processo**: coloquei `janaine@grcartuchos.com.br` e
  `rodolfocella@gmail.com` juntos no mesmo campo (separado por vírgula)
  numa primeira tentativa — e o e-mail parou de chegar pros DOIS. Causa:
  esse servidor de e-mail (relay interno usado pelo `wp_mail()`, mesmo
  usado pelos leads do siteatende) só entrega pra caixa hospedada aqui
  (`@grcartuchos.com.br`) — não é um relay de saída de verdade pra
  provedor externo tipo Gmail. Quando um destinatário externo está no
  mesmo envio que um interno, a rejeição do externo derruba o e-mail
  inteiro, os dois ficam sem receber. Corrigido deixando só
  `janaine@grcartuchos.com.br` no campo.
- Testado de ponta a ponta 4 vezes com pedido real (criado e depois
  apagado via `wc_create_order()`/`WC_Order::delete(true)`, todos
  marcados "TESTE" no nome): a versão final entregou de verdade — achei
  os 2 e-mails de teste na pasta `cur/` do Maildir da Janaine (não
  `new/` — o cliente de e-mail dela deve estar sincronizando na hora).
  Marcados como teste, ela pode apagar.
- **Vale saber pra qualquer notificação futura por e-mail nesse site**:
  esse relay não alcança e-mail externo (Gmail, Outlook, etc.) — só
  endereços `@grcartuchos.com.br`. Um destinatário externo misturado
  com um interno no mesmo envio derruba os dois.

(livre) — 2026-09-15, continuação: **ícone de carrinho + Minha conta
reais no header, e achado real via GA4.** O dono liberou acesso de
leitura do GA4 no Site Kit (precisou conceder permissão adicional pelo
painel — acesso programático via `wp eval`/REST continua bloqueado por
algum motivo não identificado, mas o dono consegue ver os relatórios no
`wp-admin` normalmente e colar aqui).

- Relatório real de "Conteúdo principal" (28 dias, 128 sessões) mostrou
  **0% de taxa de "adicionar ao carrinho"** mesmo com a loja já
  conectada e produtos com bom engajamento onde aparecem (ex:
  `/toner-para-impressora/`: 75% engajamento, 2min26s de sessão média).
  Causa provável: não existia ícone de carrinho nenhum no site, só um
  link de texto "Comprar na loja" escondido num submenu.
- Um achado inicial ("página quebrada recebendo tráfego real",
  `/sistema/consultaimpressoras.php`) foi checado e **descartado**: só 2
  acessos nos logs dos últimos 30 dias, ambos parecendo teste (um
  provavelmente meu). Registrando aqui pra não reaparecer como "achado"
  numa sessão futura sem essa checagem de novo.
- Também identificado (não é um bug, é esperado): os números de sessão
  curta/pouco engajamento de hoje estão contaminados pelas várias
  limpezas de cache que fiz hoje mesmo (confirmei: a mesma página caiu
  de 20s pra 71ms de carregamento entre duas tentativas seguidas, cache
  frio vs quente). Recomendei esperar a métrica de páginas com saída
  rápida se estabilizar por uns dias antes de agir em cima dela.
- **Corrigido o achado sólido**: adicionado link "Carrinho" (com
  contador ao vivo via AJAX) + "Minha conta" no header sitewide
  (`elementor_library` post 522 — conteúdo de página, editado direto no
  banco, não versionado neste repo). Primeira versão colocou os dois
  como um bloco `.h-actions` separado (pra não ficarem escondidos no
  celular, já que `.h-side`, onde ficam selo do Google e botão de
  WhatsApp, some inteiro abaixo de 980px); o dono pediu pra ficarem
  dentro do próprio menu principal em vez disso, e a versão final é
  assim: dois `<li>` novos no final do `<ul>` do menu, com a mesma
  classe `.h-link` de todo link do menu — mais simples e resolve o
  problema do celular de graça, já que a gaveta mobile já mostra todo
  `.h-link` normalmente.
- **Incidente real no meio do caminho, causado por mim**: a primeira
  tentativa salvou o header via `wp eval-file` sem `--user=1`, e o
  WordPress descartou a tag `<style>` inteira do conteúdo salvo (mesmo
  bug já documentado no CLAUDE.md horas antes, por mim mesmo, numa
  sessão anterior no mesmo dia — só não apliquei o próprio aviso dessa
  vez). Resultado: CSS e comentário interno do header apareceram como
  texto puro pro dono, visível em produção (ele mandou print). Corrigido
  em duas etapas: (1) restaurado o backup pré-edição com `--user=1` +
  `wp_set_current_user(1)` de verdade, confirmando `<style>` intacto
  antes de seguir; (2) refeita a adição do carrinho/conta do jeito
  pedido (menu, não bloco separado), com a mesma autenticação e uma
  verificação explícita pós-save (tag `<style>` e os dois links
  presentes) antes de considerar concluído. Backup do estado limpo em
  `/root/backups/header-cart-20260915T1409Z/elementor_data_522.json`.
- `wordpress/mu-plugins/gr-header-cart.php` (novo, commit `4872791`,
  comentário atualizado no commit seguinte pra refletir a posição final
  como itens de menu): garante que o script `wc-cart-fragments` carregue
  em toda página (por padrão só carrega perto de loja/conta) e registra
  o fragmento do seletor `.h-cart-count` pra atualizar sozinho via AJAX.
  Testado com um POST real em `?wc-ajax=add_to_cart` (duas vezes, antes
  e depois da mudança de layout): devolveu o fragmento certo nas duas.
- **Gotcha novo, documentado no CLAUDE.md**: `wp post meta get <id>
  _elementor_data` (o jeito usado a sessão inteira até agora pra ler/
  fazer backup desse tipo de conteúdo) **não devolve o valor bruto** —
  o wp-cli normaliza/re-escapa o JSON pra exibição (achei 36238 bytes
  via `wp post meta get`, contra 36387 bytes reais via `get_post_meta()`
  direto em PHP). Pra edição por string-splice (a técnica segura já
  estabelecida hoje) isso importa: usei `wp eval`/`file_put_contents`
  pra pegar o valor cru de verdade antes de editar, não `wp post meta
  get`. Backup de verdade em
  `/root/backups/header-cart-20260915T1409Z/elementor_data_522.json`.

(livre) — 2026-09-15, continuação: **eventos do widget de chat mandados
pro Google Analytics.** O dono pediu pra usar o Site Kit/GA4 (já ativo,
`G-52G3G063PQ`) pra acompanhar interação com o balão. Versão em produção:
`1.1.17`.

- `chat_widget_open` (abriu o balão), `chat_form_started` (abriu
  formulário de orçamento ou contato) e `chat_message_sent` (mandou a
  primeira mensagem, uma vez por sessão) — engajamento, não conversão.
- `generate_lead` (nome recomendado do GA4) só no envio bem-sucedido de
  cada formulário, com `lead_type` diferenciando orçamento de contato —
  esse sim é o evento de conversão real. Decidido não marcar toda
  interação como "lead" (inflaria/mentiria a métrica) — separei
  engajamento de conversão de propósito.
- `trackEvent()` só chama `gtag` se ele existir, pra não quebrar o widget
  se um bloqueador de anúncio remover o Analytics.
- Ainda falta (não fiz, é passo manual no painel do GA4): marcar
  `generate_lead` como "evento-chave"/conversão no Admin do GA4, pra
  aparecer nos relatórios de conversão. Avisar o dono.
- Commit `a362223`. Backup em
  `/root/backups/siteatende-20260915T13*-claude-ga4/`.

(livre) — 2026-09-15, continuação: **a checagem diária virou atualização
automática, filtrada por risco.** O dono pediu pra passar a atualizar de
verdade, não só avisar. Trocado `check-plugin-updates.sh` por
`update-plugins-safe.sh` (mesmo horário, `/etc/cron.d/gr-plugin-auto-update`):
- Atualiza sozinho só quando é mudança de patch (major.minor da versão
  igual, ex: 4.1.6 → 4.1.7). Qualquer salto de versão maior ou menor
  (ex: WooCommerce 11.0.1 → 11.1.0, Elementor Pro 3.14.1 → 4.2.3) fica só
  no e-mail — esse projeto não tem staging, então update grande direto em
  produção é risco demais pra automatizar sem revisão.
- Depois de atualizar, confere se a home responde 200 e avisa em destaque
  no e-mail se não responder.
- Testado ao vivo, de verdade, em produção (o dono topou o risco dessa
  primeira rodada): 9 plugins atualizados com sucesso (cookie-law-info,
  elementskit-lite, essential-addons-for-elementor-lite,
  google-listings-and-ads, royal-elementor-addons, astra-sites,
  templately, wordfence, insert-headers-and-footers), 4 de risco maior
  deixados de fora (astra-addon, elementor-pro, jetpack, woocommerce),
  site respondeu 200 antes e depois (home, `/shop/`,
  `/toner-para-impressora/`), e-mail chegou.
- Commit `c785a38`.

(livre) — 2026-09-15: **cron diário de checagem de atualização de plugin do
WordPress.** O dono pediu um `/loop` pra isso; expliquei que rotina na
nuvem do Claude não alcança a VPS via SSH (só repositório git + conector
do claude.ai), então virou um cron de verdade na VPS em vez de qualquer
coisa ligada a sessão de IA — mais confiável e não depende de nenhuma
sessão ficar aberta.

- `ops/check-plugin-updates.sh` roda `wp plugin list --update=available`
  dentro do `gr_wordpress` e só manda e-mail (via `wp_mail`, mesmo relay
  SMTP dos leads do siteatende) quando tem algo pendente — não aplica
  nada sozinho. Instalado em `/etc/cron.d/gr-plugin-update-check`, `0 11
  * * *` (08h São Paulo). Confirmei que não existia nada parecido antes de
  instalar (checei `/etc/cron.d/` e `crontab -l` primeiro).
- Testado manualmente antes de instalar o cron: achou 13 plugins
  desatualizados agora mesmo (astra-addon, elementor-pro, jetpack,
  woocommerce, wordfence, etc.) e o e-mail chegou de verdade — confirmei
  olhando o arquivo novo no Maildir do `gr_mail`, não só o retorno de
  `wp_mail()` (o `docker logs gr_mail` não mostra esse tipo de entrega,
  não é confiável pra esse tipo de checagem).
- Commit `1cd73a1`.

(livre) — 2026-09-15: **loja WooCommerce ligada ao resto do site**, a pedido
do dono depois de eu conferir e achar que os 38 produtos publicados
(toners, tintas Epson, planos de aluguel) tinham checkout de verdade
funcionando (Mercado Pago: Pix, cartão, boleto) mas nenhuma forma de um
visitante chegar neles navegando — sem página de loja configurada, sem
link em menu nenhum.

- Achado importante logo de cara: o header do site (não é um menu WP
  normal — é um mega menu inteiro escrito à mão num widget HTML do
  template sitewide `elementor_library` post 522, "logo novo", comentário
  interno chamado "HEADER GR CARTUCHOS - VERSÃO 2026") **já tinha um link
  "Comprar na loja" apontando pra `/shop/`**, e até links diretos pra 2
  produtos específicos — só que `/shop/` nunca existiu. Em vez de editar
  esse mega menu (grande, feito por outra sessão, risco maior), criei a
  página em `/shop/` (mesmo slug que o link já esperava) e apontei
  `woocommerce_shop_page_id` pra ela — o link que já existia passou a
  funcionar sem tocar no header.
- Embutido `[products category="..."]` como uma seção nova (só acrescentada,
  nada reestruturado) nas 3 páginas de conteúdo relacionado: toner (26
  produtos), recarga de cartucho → tinta Epson (10 produtos), locação de
  impressoras → os 2 planos de aluguel.
- **Dois bugs reais achados e corrigidos no processo, os dois relevantes pra
  qualquer edição futura de `_elementor_data` neste site:**
  1. Meu primeiro método (decodificar o `_elementor_data` inteiro com
     `json_decode(..., true)` e regravar com `wp_json_encode()`) corrompeu
     silenciosamente TODO `{}` (objeto vazio) da página inteira pra `[]`
     (lista vazia) — PHP não distingue as duas coisas depois de decodificar
     como array associativo. O Elementor descarta em silêncio qualquer
     elemento cujo `settings` vire lista em vez de objeto. Troquei pra uma
     técnica de "colar string": nunca decodificar o documento inteiro, só
     achar o `]` final e inserir `,<novo elemento>` antes dele — preserva
     byte a byte tudo que já existia.
  2. Mesmo com o dado certo salvo, o conteúdo novo não aparecia ao vivo —
     nem limpando o WP Rocket (`rocket_clean_domain()`). Causa: o Elementor
     mantém um cache próprio de renderização/CSS, separado do WP Rocket, que
     só `\Elementor\Plugin::$instance->files_manager->clear_cache()` limpa.
     Necessário rodar os dois depois de qualquer escrita direta em
     `_elementor_data` por fora do editor.
- Verificado ao vivo com fetch/curl (não screenshot): grade de produtos de
  verdade renderizando (preço, botão comprar) nas 3 páginas + `/shop/`,
  nenhum shortcode aparecendo como texto literal, título e tamanho de cada
  página consistentes com conteúdo antigo intacto.
- Backups das 3 páginas antes da edição (dado original, sem corrupção) em
  `/root/backups/woocommerce-embed-20260915T1132Z/`.

(livre) — 2026-09-15, continuação: **mais um bug real de UX achado pelo dono.**
Versão em produção: `1.1.16`.

- Print real (não cache antigo — confirmei checando o JS ao vivo antes de
  mexer) mostrando: depois de já ter trocado mensagens no chat e clicar em
  "Quero um orçamento de locação", o histórico de conversa continuava
  visível ocupando quase todo o painel, e o formulário (título "Orçament...")
  ficava espremido lá embaixo, só dando pra ver o campo "Seu nome". Causa:
  `#gr-chat-messages` nunca era escondido ao abrir um formulário, só
  `quickActions`. Corrigido: `leadOpen`/`contactOpen` agora escondem as
  mensagens também, e `resetToChat()` (botão voltar, envio com sucesso,
  fechar o balão) volta a mostrá-las.
- Commit `1113ff2`. Backup em
  `/root/backups/siteatende-20260915T0551Z-claude-hide-messages/`.

(livre) — 2026-09-15, continuação: **regra de roteamento para WhatsApp e mais
dois fatos do negócio.** Versão em produção: `1.1.15`.

- O dono pediu: cliente que já tem impressora alugada e liga com problema/
  chamado técnico não deve ser levado ao formulário do chat — deve ir direto
  pro WhatsApp comercial (11) 99200-6743, que é o canal de suporte de quem já
  é cliente. Adicionei isso como regra 12 do system prompt (exceção explícita
  à regra 10, que só manda pro formulário). Também vim a saber que o balcão da
  loja faz impressão avulsa e vende cartucho — para essas duas coisas o
  cliente precisa ir até a loja ou ligar no WhatsApp, então isso entrou na
  base factual.
- Testado ao vivo contra o endpoint `/chat` antes do commit: pergunta de
  "já sou cliente, impressora alugada, quero abrir chamado" → respondeu
  certo, mandou pro WhatsApp sem tentar coletar dado nenhum. Pergunta de
  impressão avulsa/venda de cartucho → respondeu certo, mandou pra loja ou
  pro WhatsApp. Uma terceira pergunta de controle (não-cliente querendo
  comprar cartucho) confirmou que o fluxo normal do formulário continua
  intacto.
- Commit `90e0b6a`. Backup em
  `/root/backups/siteatende-20260915T05*-claude-whatsapp-rule/`.

(livre) — 2026-09-15, continuação: **dois bugs reais achados pelo dono ao
testar, mais a base factual da loja.** Versão em produção: `1.1.14`.

- Ao abrir qualquer formulário (orçamento ou o novo de contato), não tinha
  como voltar pro chat — nem "Voltar", nem fechar e reabrir o balão. Agora
  os dois formulários têm um "←" no cabeçalho, e fechar o balão também
  volta pro chat sozinho.
- Testei o agente com perguntas reais de cliente: acertou serviços, marcas,
  preço (como referência), recusou marca/serviço que não fazem (sem
  inventar) — só achei que ele "chutou" os dias da semana da loja quando
  perguntado. O dono confirmou os dias e adicionei à base factual, junto
  com horário (seg-sex, 9h-18h), endereço, telefone fixo e o que funciona
  na loja física (suporte remoto, despacho por motoboy, balcão com venda
  de insumos e manutenção presencial Epson). Testado de novo depois: o
  agente parou de inventar e passou a responder certo.
- Commit `d19f8a7`. Backups em
  `/root/backups/siteatende-20260915T051*-claude-*`.

(livre) — 2026-09-15: **segundo fluxo "Falar com um atendente" no
`siteatende`, mais um bug real corrigido no processo.** Versão em
produção: `1.1.8`.

- Novo botão, separado do "Quero um orçamento de locação" (que continua
  idêntico). Pergunta o canal preferido — WhatsApp, e-mail ou ligação — e
  só mostra/exige o campo daquele canal (telefone, e-mail, ou telefone +
  melhor horário). Mesmo endpoint (`POST /lead`, campo `type`), mesmo
  destino `janaine@grcartuchos.com.br`, mesmo limite de tentativas e
  honeypot do formulário de orçamento. Testado ao vivo pelos 3 canais e
  confirmado: o e-mail de teste chegou de verdade na caixa da Janaine
  (`lmtp(janaine@grcartuchos.com.br): stored mail into mailbox 'INBOX'`
  no log do `gr_mail`, às 01:57 UTC) — pode apagar, está marcado como
  TESTE.
- **Bug real e já existente antes de eu mexer** (confirmado por captura de
  tela do site como estava, e por print que o dono mandou do celular): o
  balão do chat abria sozinho, por cima do conteúdo, em toda visita, e o
  X não fechava de verdade. Causa: `#gr-chat-panel { display:flex }` é
  uma regra por ID que vence a regra padrão do navegador para o atributo
  `hidden` — então esconder o painel nunca teve efeito visual algum, só
  no atributo. Corrigido com `#gr-chat-panel[hidden] { display:none }`,
  mesmo padrão já usado nos outros elementos do widget. Confirmado ao
  vivo: fechado por padrão, e o X fecha de verdade.
- Commits: `c3b7562` (1.1.6 da Codex, só posto no git agora),
  `43ca840` (o novo fluxo), `64b2520` (a correção do painel). Backups em
  `/root/backups/siteatende-20260915T0455Z-claude/` e
  `siteatende-20260915T0502Z-claude-panelfix/`.
- `wp-cli` tinha sumido do container `gr_wordpress` (perdido numa
  recriação, como o README já avisava) — reinstalado a partir da cópia
  salva em `/root/backups/gr-rename-20260913T0238Z/wp-cli.phar`.

(livre) — tela administrativa adicionada ao plugin do assistente da GR Cartuchos para selecionar o provedor LLM e o modelo correspondente; o endpoint usa a configuração salva sem editar código. Padrão validado: Groq + `openai/gpt-oss-20b`. Também corrigido o fallback do chat causado por um header `X-WP-Nonce` vazio que gerava HTTP 403 no navegador. Leads agora são enviados para `janaine@grcartuchos.com.br`; remetente técnico permanece `rodolfo@grcartuchos.com.br`.

(livre) — última coisa feita: backup diário completo da VPS ficou
pronto e testado ponta a ponta, mas por pedido do dono o agendamento
automático foi DESATIVADO no mesmo dia (removido o cron na VPS e
descarregado o LaunchAgent no Mac) — os dois scripts continuam
intactos e funcionando, só não rodam mais sozinhos. Em vez disso,
criado `~/VPS-Backups/run-backup-now.sh` no Mac do dono: um único
comando (`bash ~/VPS-Backups/run-backup-now.sh`) que gera o backup na
VPS e já puxa pro Mac, para rodar sob demanda quando o dono avisar.
VPS gera `/root/backups/vps-full-backup.tar.gz` (6,4GB) +
`/root/db-dumps/all-databases.sql` (411MB); Mac sempre sobrescreve a
cópia local anterior (mesmo comportamento do snapshot semanal da
Hostinger). Detalhes técnicos e descoberta do bug do rsync antigo do
macOS no CLAUDE.md.

Antes disso: trocada a lista estática de 105 bairros
na home (antes do rodapé) por um campo de busca com autocomplete
(digita e filtra em tempo real, sem backend, mesmos 105 links reais
reaproveitados). Testado ao vivo: busca funciona, navegação por
teclado, mobile responsivo.

Antes disso: levado o padrão de hero premium (badge, checklist, stats,
card de preço R$69+R$0,05/pág, CTA gradiente) + Offer no schema.org
pras 82 páginas dos lotes 1-9 (todas confirmadas, ao vivo). Com isso,
103 das páginas de bairro (82+21) têm o mesmo padrão visual premium e
preço visível. Só faltam as 4 páginas não-padrão + Ponte Rasa/Vila
Sônia (que já têm hero próprio diferente) e os 3 hubs (tipo de página
diferente) — de propósito fora desse padrão.

Antes disso: modernização da home completa. Fiz um
tour visual das ~29 seções (a maioria já estava ótima) e achei/corrigi
3 problemas reais: bug de markdown (`**texto**` aparecendo literal em
vez de negrito, em 2 widgets) e 2 seções datadas ("Multifuncional
Laser Monocromática" e "Tome um café") sem badge/card/CTA, agora no
mesmo padrão visual do resto da home. Antes disso: corrigido o schema
duplicado (LocalBusiness+aggregateRating em `d5df1fe`, conteúdo visível
preservado) e um H1 duplicado. Análise dos concorrentes JS
Sistema/Star Cópias + upgrade visual (preço, Offer, hero premium) nas
21 páginas "distantes" ainda não foi levado pras outras ~89 páginas já
reescritas — oportunidade pendente. Auditoria original das 113 páginas
doorway está com todo item resolvido. Retrofit pendente: uma 2ª
frase-modelo duplicada nunca tratada nos lotes 1-9.

**Também achei (não relacionado ao conteúdo do site): o servidor
sofreu um OOM kill real (~13:22 UTC) que matou o MySQL e o Apache por
falta de memória — sem swap configurado. Site se recuperou sozinho,
nada perdido, mas é um risco real de estabilidade que vale o Codex ou
o dono resolver (adicionar swap é a correção mais simples). Ver seção
"Real VPS outage" no CLAUDE.md.**

Ver CLAUDE.md.

## Codex
(livre) — 2026-09-19: gestão mestre das licenças do PDV Java publicada. O
perfil `owner` recebe token temporário de duas horas e acessa `/projos/owner`
para listar, criar avaliações e ativar/desativar contas; o token não é salvo
no SQLite nem expõe o MySQL. A API foi testada com a conta mestre e retornou
as licenças existentes. A entrega de e-mails de boas-vindas/reset continua
pendente de relay SMTP externo, pois o Poste.io atual entrega somente ao
domínio interno.

(livre) — 2026-09-19: API pública de avaliação do PDV Java publicada em
`POST /projos/register`. Cria conta por e-mail único, senha com hash e
validade de três meses; há limite de três cadastros por IP/dia. O MySQL segue
privado e a API recebeu apenas `INSERT` em `sistem84_projos.tbusuarios`.
Também foi publicado o proxy HTTPS e validada a rota com dados inválidos.

(livre) — 2026-09-19: licença do aplicativo Java `prjos` migrada para
validação por `POST https://api.grcartuchos.com.br/projos/auth`. O MySQL
`sistem84_projos` segue sem porta publicada; o PDV distribuído não recebe
credenciais de banco e conserva produtos, vendas, clientes e OS no SQLite
local. A tabela central ganhou `ativo`, `expira_em` e `senha_hash`; a API faz
hash de contas legadas após o primeiro login válido, limita tentativas e tem
permissão apenas `SELECT, UPDATE` nessa tabela. Endpoint, sintaxe PHP/nginx e
compilação Java foram verificados. Tailscale permanece instalado na VPS, mas
não é usado pelo aplicativo nem publica o banco.

(livre) — 2026-09-17: painel **siteAtende → Atendimentos** publicado como
versão 1.2.0. Registra conversas novas sem dados pessoais dos formulários,
tem filtros/transcrição/limpeza de 90 dias e é restrito a administradores.
Validação real passou: chat sintético gerou 2 registros e foi removido;
painel renderiza para admin e rota pública de conversas retorna 404. Backup:
`/root/backups/siteatende-1.2.0-20260917/` na VPS. Sem alterações em Ads,
PDV, containers ou nginx.

(livre) — 2026-09-17: módulo Sign in with Google desativado somente no
Google Site Kit. Analytics, Ads, Tag Manager e PageSpeed permaneceram ativos;
cache limpo e Minha Conta validada sem o botão. Backup da lista anterior de
módulos: `/root/backups/sitekit-sign-in-google-20260917/` na VPS.

(livre) — 2026-09-17: origem do botão "Fazer login com Google" confirmada:
módulo Sign in with Google do Google Site Kit. Essential Addons tem suporte
ao recurso, mas não está configurado em nenhuma página; Minha Conta é só o
shortcode padrão do WooCommerce. Nenhuma configuração foi alterada.

(livre) — 2026-09-17: auditoria do convite para criar conta feita. A home
pública não exibe pop-up; há apenas o link "Minha conta" do WooCommerce.
Nenhum plugin foi desativado, pois é necessário identificar a tela exata sem
arriscar loja, carrinho, produtos ou atendimento.

(livre) — 2026-09-17: canal oficial da GR Cartuchos no YouTube
(`https://www.youtube.com/@Alugueldeimpressoras`) conectado ao rodapé global,
ao lado de Instagram, Facebook e WhatsApp, e ao `sameAs` do schema global do
plugin `seo-gr-cartuchos`. Backup prévio na VPS:
`/root/backups/gr-social-links-20260917/`. Plugin validado com `php -l`, cache
do WP Rocket limpo e HTML público conferido. Sem alterações em Ads, siteatende,
PDV, containers ou nginx.

(livre) — 2026-09-14: retomada do `siteatende` concluída e publicada como
versão `1.1.5`. O plugin normal foi consolidado no repositório; recebeu base
factual editável, memória das oito últimas mensagens, respostas sem Markdown,
limites de tamanho/frequência, honeypot e escape das configurações exibidas.
Groq + `openai/gpt-oss-20b` foi validado em produção com perguntas sobre
serviços e preço; OpenAI e Gemini continuam implementados, mas estão sem chave
no servidor e isso agora aparece no painel sem revelar valores. Layout do chat
e formulário conferido em 1440×900 e 390×568 após limpar o cache do WP Rocket.
Backups para rollback: `/root/backups/siteatende-20260914-codex-{113,114,115}`.
Somente arquivos do plugin da GR foram publicados; nenhum container, banco,
nginx, PDV, coletor ou serviço do Atende Zap Brasil foi alterado.
## Codex

(livre) — 2026-09-20: painel RJD agora lista chamados recebidos. Cada item
abre a ficha com cliente, e-mail, WhatsApp, assunto, mensagem e data; a equipe
pode alterar o status entre aberto, em atendimento, aguardando cliente e
concluído. As respostas pelo próprio aplicativo serão a próxima etapa.

(livre) — 2026-09-20: abertura de chamados adicionada ao PDV em
`Ajuda > Abrir chamado de suporte`. O login cria uma sessão HTTPS temporária
de oito horas, sem gravar senha no computador; a API cria ticket e primeira
mensagem na fila do painel RJD. Nginx e JAR foram validados. Não houve
alteração em SQLite ou WordPress.

(livre) — 2026-09-20: adicionada busca server-side no painel RJD por nome,
e-mail, CPF/CNPJ ou WhatsApp, limitada a 100 resultados por consulta. A
gestão central de licenças foi removida do menu do PDV Java; os usuários locais
do SQLite continuam disponíveis e a administração comercial fica apenas no
painel web.

(livre) — 2026-09-20: painel RJD ampliado com ficha cadastral por licença:
razão social, CPF/CNPJ, contatos, endereço, e-mail de cobrança, situação e
observações. Novos e-mails agora gravam `criado_em`; cadastros anteriores são
identificados sem inventar data histórica. O owner pode ativar uma assinatura
(libera acesso sem vencimento) ou desativar o acesso. O fim do teste de três
meses já é bloqueado automaticamente pela API. Nenhum boleto foi emitido.

(livre) — 2026-09-20: painel interno RJD Sistemas publicado em
`https://rjdsistemas.grcartuchos.com.br`. Serviço isolado (`gr_rjd_panel`),
HTTPS ativo, login de equipe, visão de licenças, cadastro de equipe pelo
perfil owner e base de dados/auditoria para chamados. O painel recebeu apenas
metadados do banco central; WordPress, PDV público e bancos SQLite dos
clientes não foram alterados. A abertura e resposta de chamados dentro do
aplicativo Java ficam para a próxima etapa.

(livre) — 2026-09-20: atualização do aplicativo Java `prjos` publicada.
`GET /projos/version` entrega o manifesto HTTPS e
`/projos/releases/prjos-1.0.0.zip` foi conferido por SHA-256. O pacote
contém somente JAR e relatórios; banco SQLite, configurações e dados de
clientes ficam fora da atualização.
