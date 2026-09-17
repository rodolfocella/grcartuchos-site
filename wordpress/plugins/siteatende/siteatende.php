<?php
/**
 * Plugin Name: siteAtende
 * Description: Widget de atendimento para sites com LLM, texto configurável e formulário de lead.
 * Version: 1.2.0
 * Author: siteAtende
 */

if (!defined('ABSPATH')) {
    exit;
}

define('SITEATENDE_VERSION', '1.2.0');
define('SITEATENDE_SCHEMA_VERSION', '1.0');

function siteatende_conversations_table()
{
    global $wpdb;
    return $wpdb->prefix . 'siteatende_conversations';
}

function siteatende_install_conversations_table()
{
    global $wpdb;
    $table = siteatende_conversations_table();
    $charset = $wpdb->get_charset_collate();
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta("CREATE TABLE {$table} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        conversation_id varchar(64) NOT NULL,
        created_at datetime NOT NULL,
        role varchar(16) NOT NULL,
        message longtext NOT NULL,
        page_url text NOT NULL,
        is_lead tinyint(1) NOT NULL DEFAULT 0,
        PRIMARY KEY  (id),
        KEY conversation_id (conversation_id),
        KEY created_at (created_at),
        KEY is_lead (is_lead)
    ) {$charset};");
    update_option('siteatende_schema_version', SITEATENDE_SCHEMA_VERSION);
}

function siteatende_maybe_upgrade_schema()
{
    if (get_option('siteatende_schema_version') !== SITEATENDE_SCHEMA_VERSION) {
        siteatende_install_conversations_table();
    }
}

function siteatende_conversation_id($value)
{
    $value = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $value);
    return strlen($value) >= 16 && strlen($value) <= 64 ? $value : '';
}

function siteatende_local_mysql_time($secondsAgo = 0)
{
    // current_time('timestamp') is the WordPress-local timestamp. Formatting it
    // with gmdate keeps it in the same wall-clock timezone as current_time('mysql').
    return gmdate('Y-m-d H:i:s', current_time('timestamp') - absint($secondsAgo));
}

function siteatende_format_local_datetime($datetime, $format)
{
    $date = date_create_immutable_from_format('Y-m-d H:i:s', $datetime, wp_timezone());
    return $date ? wp_date($format, $date->getTimestamp(), wp_timezone()) : '';
}

function siteatende_log_conversation_message($conversationId, $role, $message, $pageUrl = '', $isLead = false)
{
    global $wpdb;
    $conversationId = siteatende_conversation_id($conversationId);
    $message = siteatende_clean_field($message, 4000, true);
    if ($conversationId === '' || !in_array($role, array('visitor', 'assistant', 'system'), true) || $message === '') {
        return false;
    }
    return false !== $wpdb->insert(siteatende_conversations_table(), array(
        'conversation_id' => $conversationId,
        'created_at' => siteatende_local_mysql_time(),
        'role' => $role,
        'message' => $message,
        'page_url' => esc_url_raw($pageUrl),
        'is_lead' => $isLead ? 1 : 0,
    ), array('%s', '%s', '%s', '%s', '%s', '%d'));
}

function siteatende_models()
{
    return array(
        'groq' => array(
            'label' => 'Groq',
            'models' => array('openai/gpt-oss-20b', 'llama-3.3-70b-versatile', 'llama-3.1-8b-instant'),
        ),
        'openai' => array(
            'label' => 'OpenAI',
            'models' => array('gpt-4o-mini', 'gpt-4.1-mini', 'gpt-4o'),
        ),
        'gemini' => array(
            'label' => 'Google Gemini',
            'models' => array('gemini-2.0-flash', 'gemini-2.5-flash', 'gemini-2.5-pro'),
        ),
    );
}

function siteatende_get_default_config()
{
    return array(
        'provider' => 'groq',
        'model' => 'openai/gpt-oss-20b',
        'site_name' => 'GR Cartuchos',
        'bot_name' => 'GR Cartuchos',
        'lead_email' => 'janaine@grcartuchos.com.br',
        'logo_url' => 'https://grcartuchos.com.br/wp-content/uploads/2023/08/logo.png.webp',
        'greeting_text' => 'Oi! 👋 Quer saber sobre impressoras, suprimentos ou como começar? Pergunta aí',
        'intro_message' => 'Olá! Como posso ajudar com impressoras, suprimentos e suporte da GR Cartuchos?',
        'lead_button_text' => 'Quero um orçamento de locação',
        'lead_submit_text' => 'Enviar para a equipe comercial',
        'contact_button_text' => 'Falar com um atendente',
        'contact_submit_text' => 'Enviar para a equipe',
        'chat_placeholder' => 'Digite sua mensagem...',
        'success_message' => 'Formulário enviado com sucesso! Nossa equipe entrará em contato em breve.',
        'business_context' => "A GR Cartuchos atua desde 2006 em Guarulhos, São Paulo capital e Grande São Paulo.\n"
            . "Serviços divulgados: locação e outsourcing de impressoras e multifuncionais; gestão e monitoramento do parque; manutenção e suporte técnico; toner, cartuchos, tintas e recargas; assistência técnica Epson; suporte remoto de TI.\n"
            . "Equipamentos e linhas divulgados incluem Canon, Brother, Epson e Ricoh, com opções monocromáticas, coloridas, A4 e A3.\n"
            . "Na locação, a empresa divulga instalação rápida, manutenção e suprimentos conforme o plano, contratos flexíveis e dimensionamento conforme volume e necessidade.\n"
            . "Referência pública de entrada: R$ 69 por mês mais R$ 0,05 por página; o valor final depende do equipamento, volume e projeto e deve ser confirmado pela equipe comercial.\n"
            . "WhatsApp comercial: (11) 99200-6743.\n"
            . "A loja física funciona de segunda a sexta, das 9h às 18h (fechada sábado e domingo), na Av. José Miguel Ackel, 2047, Guarulhos, telefone (11) 2486-0975. "
            . "Lá funcionam: o suporte remoto para clientes de locação; o setor que despacha toner e insumos por motoboy; "
            . "e o balcão de atendimento, onde são vendidos insumos (toner, cartuchos, tintas) e feita manutenção presencial "
            . "de impressoras Epson — limpeza, retirada de ar, reset de contador e troca de almofadas. "
            . "No balcão da loja também é feito serviço de impressão avulsa e venda de cartuchos; para essas duas coisas "
            . "o cliente deve comparecer ao endereço da loja ou ligar no WhatsApp comercial (11) 99200-6743 para mais informações.\n"
            . "Quem já é cliente de locação (tem impressora alugada com a empresa) e está com problema, dúvida técnica ou "
            . "quer abrir um chamado sobre essa máquina deve chamar diretamente no WhatsApp comercial (11) 99200-6743 — "
            . "esse é o canal de suporte para quem já é cliente, separado do formulário do chat, que é só para quem ainda não é cliente.",
    );
}

function siteatende_get_config()
{
    $models = siteatende_models();
    $default = siteatende_get_default_config();
    $config = get_option('siteatende_config', array());
    $provider = isset($config['provider']) && isset($models[$config['provider']]) ? $config['provider'] : $default['provider'];
    $model = isset($config['model']) && in_array($config['model'], $models[$provider]['models'], true)
        ? $config['model']
        : $models[$provider]['models'][0];

    return array(
        'provider' => $provider,
        'model' => $model,
        'site_name' => isset($config['site_name']) ? sanitize_text_field($config['site_name']) : $default['site_name'],
        'bot_name' => isset($config['bot_name']) ? sanitize_text_field($config['bot_name']) : $default['bot_name'],
        'lead_email' => isset($config['lead_email']) ? sanitize_email($config['lead_email']) : $default['lead_email'],
        'logo_url' => isset($config['logo_url']) ? esc_url_raw($config['logo_url']) : $default['logo_url'],
        'greeting_text' => isset($config['greeting_text']) ? sanitize_text_field($config['greeting_text']) : $default['greeting_text'],
        'intro_message' => isset($config['intro_message']) ? sanitize_text_field($config['intro_message']) : $default['intro_message'],
        'lead_button_text' => isset($config['lead_button_text']) ? sanitize_text_field($config['lead_button_text']) : $default['lead_button_text'],
        'lead_submit_text' => isset($config['lead_submit_text']) ? sanitize_text_field($config['lead_submit_text']) : $default['lead_submit_text'],
        'contact_button_text' => isset($config['contact_button_text']) ? sanitize_text_field($config['contact_button_text']) : $default['contact_button_text'],
        'contact_submit_text' => isset($config['contact_submit_text']) ? sanitize_text_field($config['contact_submit_text']) : $default['contact_submit_text'],
        'chat_placeholder' => isset($config['chat_placeholder']) ? sanitize_text_field($config['chat_placeholder']) : $default['chat_placeholder'],
        'success_message' => isset($config['success_message']) ? sanitize_text_field($config['success_message']) : $default['success_message'],
        'business_context' => isset($config['business_context']) ? sanitize_textarea_field($config['business_context']) : $default['business_context'],
    );
}

function siteatende_sanitize_config($value)
{
    $models = siteatende_models();
    $default = siteatende_get_default_config();
    $provider = sanitize_key($value['provider'] ?? $default['provider']);
    $model = sanitize_text_field($value['model'] ?? '');

    if (!isset($models[$provider])) {
        $provider = $default['provider'];
    }
    if (!in_array($model, $models[$provider]['models'], true)) {
        $model = $models[$provider]['models'][0];
    }

    return array(
        'provider' => $provider,
        'model' => $model,
        'site_name' => sanitize_text_field($value['site_name'] ?? $default['site_name']),
        'bot_name' => sanitize_text_field($value['bot_name'] ?? $default['bot_name']),
        'lead_email' => sanitize_email($value['lead_email'] ?? $default['lead_email']),
        'logo_url' => esc_url_raw($value['logo_url'] ?? $default['logo_url']),
        'greeting_text' => sanitize_text_field($value['greeting_text'] ?? $default['greeting_text']),
        'intro_message' => sanitize_text_field($value['intro_message'] ?? $default['intro_message']),
        'lead_button_text' => sanitize_text_field($value['lead_button_text'] ?? $default['lead_button_text']),
        'lead_submit_text' => sanitize_text_field($value['lead_submit_text'] ?? $default['lead_submit_text']),
        'contact_button_text' => sanitize_text_field($value['contact_button_text'] ?? $default['contact_button_text']),
        'contact_submit_text' => sanitize_text_field($value['contact_submit_text'] ?? $default['contact_submit_text']),
        'chat_placeholder' => sanitize_text_field($value['chat_placeholder'] ?? $default['chat_placeholder']),
        'success_message' => sanitize_text_field($value['success_message'] ?? $default['success_message']),
        'business_context' => sanitize_textarea_field($value['business_context'] ?? $default['business_context']),
    );
}

function siteatende_register_settings()
{
    register_setting('siteatende_settings', 'siteatende_config', array(
        'sanitize_callback' => 'siteatende_sanitize_config',
    ));
}

function siteatende_add_settings_page()
{
    add_menu_page(
        'Atendimentos do siteAtende',
        'siteAtende',
        'manage_options',
        'siteatende-atendimentos',
        'siteatende_render_attendances',
        'dashicons-format-chat',
        58
    );
    add_submenu_page(
        'siteatende-atendimentos',
        'Atendimentos',
        'Atendimentos',
        'manage_options',
        'siteatende-atendimentos',
        'siteatende_render_attendances'
    );
    add_submenu_page(
        'siteatende-atendimentos',
        'Configurações do siteAtende',
        'Configurações',
        'manage_options',
        'siteatende',
        'siteatende_render_settings'
    );
}

function siteatende_render_attendances()
{
    if (!current_user_can('manage_options')) {
        wp_die('Você não tem permissão para acessar esta página.');
    }
    global $wpdb;
    $table = siteatende_conversations_table();
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && check_admin_referer('siteatende_manage_conversations')) {
        if (isset($_POST['delete_conversation'])) {
            $conversationId = siteatende_conversation_id(wp_unslash($_POST['delete_conversation']));
            if ($conversationId !== '') {
                $wpdb->delete($table, array('conversation_id' => $conversationId), array('%s'));
                echo '<div class="notice notice-success is-dismissible"><p>Conversa excluída.</p></div>';
            }
        }
        if (isset($_POST['cleanup_old'])) {
            // Delete only conversations whose newest message is beyond the
            // retention window; never leave a partial transcript behind.
            $wpdb->query($wpdb->prepare("DELETE messages FROM {$table} AS messages INNER JOIN (SELECT conversation_id FROM (SELECT conversation_id FROM {$table} GROUP BY conversation_id HAVING MAX(created_at) < %s) AS stale_source) AS stale ON stale.conversation_id = messages.conversation_id", siteatende_local_mysql_time(90 * DAY_IN_SECONDS)));
            echo '<div class="notice notice-success is-dismissible"><p>Conversas com mais de 90 dias foram removidas.</p></div>';
        }
    }
    $period = isset($_GET['period']) ? absint($_GET['period']) : 7;
    $period = in_array($period, array(7, 30, 90), true) ? $period : 7;
    $search = isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '';
    $onlyLead = !empty($_GET['lead']);
    $since = siteatende_local_mysql_time($period * DAY_IN_SECONDS);
    // First select conversation IDs by a matching event, then retrieve every
    // row in those conversations. This keeps lead/system rows and the full
    // transcript intact when searching for a word spoken earlier in the chat.
    $where = 'created_at >= %s';
    $params = array($since);
    if ($onlyLead) { $where .= ' AND conversation_id IN (SELECT DISTINCT conversation_id FROM ' . $table . ' WHERE is_lead = 1)'; }
    if ($search !== '') { $where .= ' AND (message LIKE %s OR conversation_id LIKE %s)'; $like = '%' . $wpdb->esc_like($search) . '%'; $params[] = $like; $params[] = $like; }
    $sql = "SELECT conversation_id, MAX(created_at) AS last_at, MAX(is_lead) AS has_lead, SUM(role = 'visitor') AS visitor_messages, SUBSTRING_INDEX(GROUP_CONCAT(message ORDER BY id DESC SEPARATOR '||'), '||', 1) AS preview FROM {$table} WHERE conversation_id IN (SELECT DISTINCT conversation_id FROM {$table} WHERE {$where}) GROUP BY conversation_id ORDER BY last_at DESC LIMIT 100";
    $conversations = $wpdb->get_results($wpdb->prepare($sql, $params));
    $selected = isset($_GET['conversation']) ? siteatende_conversation_id(wp_unslash($_GET['conversation'])) : (!empty($conversations) ? $conversations[0]->conversation_id : '');
    $messages = $selected ? $wpdb->get_results($wpdb->prepare("SELECT * FROM {$table} WHERE conversation_id = %s ORDER BY id ASC", $selected)) : array();
    $week = siteatende_local_mysql_time(7 * DAY_IN_SECONDS);
    $metrics = array(
        'conversations' => (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(DISTINCT conversation_id) FROM {$table} WHERE created_at >= %s", $week)),
        'leads' => (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$table} WHERE is_lead = 1 AND created_at >= %s", $week)),
        'visitors' => (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$table} WHERE role = 'visitor' AND created_at >= %s", $week)),
    );
    ?>
    <div class="wrap siteatende-inbox">
      <h1>Atendimentos do siteAtende</h1><p class="description">Acompanhe as conversas registradas a partir desta publicação. Dados pessoais de formulários não são armazenados aqui.</p>
      <div class="siteatende-metrics"><div><strong><?php echo esc_html($metrics['conversations']); ?></strong><span>Conversas · 7 dias</span></div><div><strong><?php echo esc_html($metrics['leads']); ?></strong><span>Leads enviados · 7 dias</span></div><div><strong><?php echo esc_html($metrics['visitors']); ?></strong><span>Mensagens de visitantes · 7 dias</span></div></div>
      <form method="get" class="siteatende-filters"><input type="hidden" name="page" value="siteatende-atendimentos"><label>Período <select name="period"><?php foreach (array(7,30,90) as $days) echo '<option value="'.esc_attr($days).'" '.selected($period,$days,false).'>Últimos '.esc_html($days).' dias</option>'; ?></select></label><label class="screen-reader-text" for="siteatende-search">Buscar</label><input id="siteatende-search" name="s" value="<?php echo esc_attr($search); ?>" placeholder="Buscar na conversa"><label><input type="checkbox" name="lead" value="1" <?php checked($onlyLead); ?>> Somente com lead</label><button class="button">Filtrar</button></form><p class="description siteatende-list-limit">Exibindo até as 100 conversas mais recentes que correspondem aos filtros.</p>
      <div class="siteatende-workspace"><section class="siteatende-list" aria-label="Lista de conversas"><?php if (!$conversations) : ?><div class="siteatende-empty"><span class="dashicons dashicons-format-chat"></span><h2>Nenhum atendimento encontrado</h2><p>As conversas novas aparecerão aqui quando visitantes falarem com o agente.</p></div><?php else : foreach ($conversations as $conversation) : $url = add_query_arg(array('page'=>'siteatende-atendimentos','period'=>$period,'s'=>$search,'lead'=>$onlyLead ? 1 : null,'conversation'=>$conversation->conversation_id), admin_url('admin.php')); ?><a class="siteatende-conversation <?php echo $selected === $conversation->conversation_id ? 'is-active' : ''; ?>" href="<?php echo esc_url($url); ?>"><span class="siteatende-conversation-top"><strong>Visitante</strong><?php if ($conversation->has_lead) echo '<em>Lead</em>'; ?><time><?php echo esc_html(siteatende_format_local_datetime($conversation->last_at, 'd/m H:i')); ?></time></span><span class="siteatende-preview"><?php echo esc_html(wp_trim_words($conversation->preview, 16)); ?></span><small><?php echo esc_html($conversation->visitor_messages); ?> mensagem(ns) do visitante</small></a><?php endforeach; endif; ?></section>
      <section class="siteatende-transcript" aria-live="polite"><?php if (!$messages) : ?><div class="siteatende-empty"><span class="dashicons dashicons-admin-comments"></span><h2>Selecione uma conversa</h2><p>A transcrição completa aparecerá neste painel.</p></div><?php else : ?><header><div><h2>Conversa</h2><p><?php echo esc_html(siteatende_format_local_datetime($messages[0]->created_at, 'd/m/Y H:i')); ?></p></div><?php if (array_filter($messages, function($message){ return $message->is_lead; })) echo '<span class="siteatende-lead-badge">Lead enviado</span>'; ?></header><div class="siteatende-messages"><?php foreach ($messages as $message) : ?><article class="message-<?php echo esc_attr($message->role); ?>"><strong><?php echo $message->role === 'visitor' ? 'Visitante' : ($message->role === 'assistant' ? 'Assistente' : 'Sistema'); ?></strong><p><?php echo nl2br(esc_html($message->message)); ?></p><time><?php echo esc_html(siteatende_format_local_datetime($message->created_at, 'H:i')); ?></time></article><?php endforeach; ?></div><footer><form method="post" onsubmit="return confirm('Excluir esta conversa permanentemente?');"><?php wp_nonce_field('siteatende_manage_conversations'); ?><input type="hidden" name="delete_conversation" value="<?php echo esc_attr($selected); ?>"><button class="button-link-delete">Excluir conversa</button></form></footer><?php endif; ?></section></div>
      <form method="post" class="siteatende-cleanup" onsubmit="return confirm('Remover permanentemente todas as conversas com mais de 90 dias?');"><?php wp_nonce_field('siteatende_manage_conversations'); ?><button class="button-link-delete" name="cleanup_old" value="1">Limpar conversas com mais de 90 dias</button></form>
    </div><style>.siteatende-inbox{max-width:1280px}.siteatende-metrics{display:flex;flex-wrap:wrap;gap:12px;margin:20px 0}.siteatende-metrics div{background:#fff;border:1px solid #dcdcde;border-left:4px solid #2271b1;padding:16px 22px;min-width:190px}.siteatende-metrics strong{display:block;color:#1d2327;font-size:28px;line-height:1}.siteatende-metrics span{color:#50575e;font-size:13px}.siteatende-filters{display:flex;gap:10px;align-items:center;margin:18px 0}.siteatende-list-limit{margin:-8px 0 12px}.siteatende-workspace{display:grid;grid-template-columns:minmax(280px, .85fr) minmax(420px,1.6fr);min-height:540px;background:#fff;border:1px solid #c3c4c7}.siteatende-list{border-right:1px solid #dcdcde;overflow:auto;min-width:0}.siteatende-conversation{display:block;padding:15px;border-bottom:1px solid #f0f0f1;color:#1d2327;text-decoration:none}.siteatende-conversation:hover,.siteatende-conversation:focus,.siteatende-conversation.is-active{background:#f0f6fc;box-shadow:inset 4px 0 #2271b1}.siteatende-conversation-top{display:flex;gap:8px;align-items:center;min-width:0}.siteatende-conversation time{margin-left:auto;color:#646970;font-size:12px;white-space:nowrap}.siteatende-conversation em,.siteatende-lead-badge{background:#d7f5e8;color:#0a5c36;padding:3px 7px;font-size:11px;font-style:normal;font-weight:600}.siteatende-preview{display:block;margin:6px 0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.siteatende-conversation small{color:#646970}.siteatende-transcript{display:flex;flex-direction:column;min-width:0}.siteatende-transcript header,.siteatende-transcript footer{padding:16px 20px;border-bottom:1px solid #dcdcde;display:flex;justify-content:space-between;align-items:center;gap:12px}.siteatende-transcript footer{border-top:1px solid #dcdcde;border-bottom:0}.siteatende-transcript h2{margin:0}.siteatende-transcript header p{margin:3px 0 0;color:#646970}.siteatende-messages{padding:22px;flex:1;background:#f6f7f7;min-width:0}.siteatende-messages article{max-width:78%;padding:10px 13px;margin:0 0 15px;border:1px solid #dcdcde;background:#fff;overflow-wrap:anywhere;word-break:break-word}.siteatende-messages .message-assistant{margin-left:auto;background:#eaf4fb;border-color:#b8d6ea}.siteatende-messages .message-system{max-width:100%;background:#fff8e5;border-color:#f0d98b}.siteatende-messages p{margin:5px 0;line-height:1.5;overflow-wrap:anywhere}.siteatende-messages time{font-size:11px;color:#646970}.siteatende-empty{text-align:center;padding:70px 25px;color:#646970}.siteatende-empty .dashicons{font-size:32px;width:32px;height:32px;color:#2271b1}.siteatende-empty h2{color:#1d2327}.siteatende-cleanup{margin:20px 0}@media(max-width:782px){.siteatende-metrics{flex-direction:column}.siteatende-filters{align-items:stretch;flex-direction:column}.siteatende-workspace{grid-template-columns:minmax(0,1fr)}.siteatende-list{border-right:0;border-bottom:1px solid #dcdcde;max-height:300px}.siteatende-messages{padding:14px}.siteatende-messages article{max-width:92%}.siteatende-transcript header{align-items:flex-start}.siteatende-lead-badge{white-space:nowrap}}</style>
    <?php
}

function siteatende_render_settings()
{
    $models = siteatende_models();
    $config = siteatende_get_config();
    ?>
    <div class="wrap">
        <h1>siteAtende</h1>
        <p>Configure o provedor, o modelo e o comportamento do assistente que responde no balão do site.</p>
        <form method="post" action="options.php">
            <?php settings_fields('siteatende_settings'); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="siteatende-provider">Provedor LLM</label></th>
                    <td>
                        <select id="siteatende-provider" name="siteatende_config[provider]"></select>
                        <p class="description">
                            Chaves no servidor:
                            Groq <strong><?php echo siteatende_get_api_key('groq') ? 'configurada' : 'ausente'; ?></strong> ·
                            OpenAI <strong><?php echo siteatende_get_api_key('openai') ? 'configurada' : 'ausente'; ?></strong> ·
                            Gemini <strong><?php echo siteatende_get_api_key('gemini') ? 'configurada' : 'ausente'; ?></strong>.
                            Provedores sem chave usam a mensagem de indisponibilidade e não fazem chamada externa.
                        </p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="siteatende-model">Modelo</label></th>
                    <td>
                        <select id="siteatende-model" name="siteatende_config[model]"></select>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="siteatende-site-name">Nome do site</label></th>
                    <td>
                        <input id="siteatende-site-name" type="text" name="siteatende_config[site_name]" value="<?php echo esc_attr($config['site_name']); ?>" class="regular-text" />
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="siteatende-bot-name">Nome do assistente</label></th>
                    <td>
                        <input id="siteatende-bot-name" type="text" name="siteatende_config[bot_name]" value="<?php echo esc_attr($config['bot_name']); ?>" class="regular-text" />
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="siteatende-lead-email">E-mail de lead</label></th>
                    <td>
                        <input id="siteatende-lead-email" type="email" name="siteatende_config[lead_email]" value="<?php echo esc_attr($config['lead_email']); ?>" class="regular-text" />
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="siteatende-logo-url">URL da logo</label></th>
                    <td>
                        <input id="siteatende-logo-url" type="url" name="siteatende_config[logo_url]" value="<?php echo esc_attr($config['logo_url']); ?>" class="regular-text" />
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="siteatende-greeting">Mensagem do balão</label></th>
                    <td>
                        <input id="siteatende-greeting" type="text" name="siteatende_config[greeting_text]" value="<?php echo esc_attr($config['greeting_text']); ?>" class="regular-text" />
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="siteatende-intro">Mensagem inicial</label></th>
                    <td>
                        <input id="siteatende-intro" type="text" name="siteatende_config[intro_message]" value="<?php echo esc_attr($config['intro_message']); ?>" class="regular-text" />
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="siteatende-lead-button">Texto do botão de orçamento</label></th>
                    <td>
                        <input id="siteatende-lead-button" type="text" name="siteatende_config[lead_button_text]" value="<?php echo esc_attr($config['lead_button_text']); ?>" class="regular-text" />
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="siteatende-submit">Texto do botão do formulário</label></th>
                    <td>
                        <input id="siteatende-submit" type="text" name="siteatende_config[lead_submit_text]" value="<?php echo esc_attr($config['lead_submit_text']); ?>" class="regular-text" />
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="siteatende-contact-button">Texto do botão "falar com atendente"</label></th>
                    <td>
                        <input id="siteatende-contact-button" type="text" name="siteatende_config[contact_button_text]" value="<?php echo esc_attr($config['contact_button_text']); ?>" class="regular-text" />
                        <p class="description">Segundo botão do balão, separado do orçamento — para quem quer só falar com a equipe.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="siteatende-contact-submit">Texto do botão do formulário de contato</label></th>
                    <td>
                        <input id="siteatende-contact-submit" type="text" name="siteatende_config[contact_submit_text]" value="<?php echo esc_attr($config['contact_submit_text']); ?>" class="regular-text" />
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="siteatende-placeholder">Placeholder do chat</label></th>
                    <td>
                        <input id="siteatende-placeholder" type="text" name="siteatende_config[chat_placeholder]" value="<?php echo esc_attr($config['chat_placeholder']); ?>" class="regular-text" />
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="siteatende-success">Mensagem de sucesso</label></th>
                    <td>
                        <input id="siteatende-success" type="text" name="siteatende_config[success_message]" value="<?php echo esc_attr($config['success_message']); ?>" class="regular-text" />
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="siteatende-business-context">Base factual do negócio</label></th>
                    <td>
                        <textarea id="siteatende-business-context" name="siteatende_config[business_context]" rows="9" class="large-text"><?php echo esc_textarea($config['business_context']); ?></textarea>
                        <p class="description">Use somente informações públicas e confirmadas. O assistente recebe este texto como referência e continua proibido de inventar condições.</p>
                    </td>
                </tr>
            </table>
            <?php submit_button('Salvar configuração'); ?>
        </form>
    </div>
    <script>
      (() => {
        const providers = <?php echo wp_json_encode($models); ?>;
        const current = <?php echo wp_json_encode($config); ?>;
        const providerSelect = document.getElementById('siteatende-provider');
        const modelSelect = document.getElementById('siteatende-model');

        Object.entries(providers).forEach(([value, provider]) => {
          providerSelect.add(new Option(provider.label, value, value === current.provider, value === current.provider));
        });

        const updateModels = () => {
          modelSelect.replaceChildren();
          const selectedProvider = providers[providerSelect.value] || providers[current.provider];
          selectedProvider.models.forEach((model) => {
            modelSelect.add(new Option(model, model, model === current.model, model === current.model));
          });
        };

        providerSelect.addEventListener('change', updateModels);
        updateModels();
      })();
    </script>
    <?php
}

function siteatende_get_api_key($provider)
{
    $environmentNames = array(
        'groq' => 'GR_CARTUCHOS_GROQ_KEY',
        'openai' => 'GR_CARTUCHOS_OPENAI_KEY',
        'gemini' => 'GR_CARTUCHOS_GEMINI_KEY',
    );

    return getenv($environmentNames[$provider] ?? '') ?: '';
}

function siteatende_client_fingerprint()
{
    $candidates = array(
        $_SERVER['HTTP_CF_CONNECTING_IP'] ?? '',
        $_SERVER['HTTP_X_REAL_IP'] ?? '',
        isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? explode(',', (string) $_SERVER['HTTP_X_FORWARDED_FOR'])[0] : '',
        $_SERVER['REMOTE_ADDR'] ?? '',
    );

    foreach ($candidates as $candidate) {
        $ip = trim((string) $candidate);
        if (filter_var($ip, FILTER_VALIDATE_IP)) {
            return hash_hmac('sha256', $ip, wp_salt('nonce'));
        }
    }

    return hash_hmac('sha256', 'unknown-client', wp_salt('nonce'));
}

/** Fixed-window limit stored in WordPress transients. */
function siteatende_rate_limit($bucket, $limit, $windowSeconds, $global = false)
{
    $subject = $global ? 'global' : siteatende_client_fingerprint();
    $key = 'siteatende_rl_' . md5($bucket . ':' . $subject);
    $now = time();
    $state = get_transient($key);

    if (!is_array($state) || ($state['reset'] ?? 0) <= $now) {
        set_transient($key, array('count' => 1, 'reset' => $now + $windowSeconds), $windowSeconds);
        return null;
    }

    if ((int) ($state['count'] ?? 0) >= $limit) {
        return new WP_Error(
            'siteatende_rate_limited',
            'Muitas tentativas em pouco tempo. Aguarde alguns minutos e tente novamente.',
            array('status' => 429, 'retry_after' => max(1, (int) $state['reset'] - $now))
        );
    }

    $state['count'] = (int) ($state['count'] ?? 0) + 1;
    set_transient($key, $state, max(1, (int) $state['reset'] - $now));
    return null;
}

function siteatende_clean_field($value, $maxLength, $multiline = false)
{
    $text = $multiline
        ? sanitize_textarea_field((string) $value)
        : sanitize_text_field((string) $value);

    return mb_substr(trim($text), 0, $maxLength);
}

function siteatende_register_routes()
{
    register_rest_route('siteatende/v1', '/chat', array(
        'methods' => WP_REST_Server::CREATABLE,
        'callback' => 'siteatende_handle_chat',
        'permission_callback' => '__return_true',
    ));

    register_rest_route('siteatende/v1', '/lead', array(
        'methods' => WP_REST_Server::CREATABLE,
        'callback' => 'siteatende_handle_lead',
        'permission_callback' => '__return_true',
    ));
}

function siteatende_handle_chat(WP_REST_Request $request)
{
    $limited = siteatende_rate_limit('chat', 15, MINUTE_IN_SECONDS);
    if (is_wp_error($limited)) {
        return $limited;
    }

    $payload = $request->get_json_params();
    $message = isset($payload['message']) ? siteatende_clean_field($payload['message'], 2000, true) : '';

    if ($message === '') {
        return new WP_Error('missing_message', 'Mensagem vazia.', array('status' => 400));
    }

    $conversationId = siteatende_conversation_id($payload['conversation_id'] ?? '');
    $pageUrl = esc_url_raw($payload['page_url'] ?? '');
    siteatende_log_conversation_message($conversationId, 'visitor', $message, $pageUrl);

    $config = siteatende_get_config();
    $provider = $config['provider'];
    $model = $config['model'];
    $apiKey = siteatende_get_api_key($provider);
    if (!$apiKey || $apiKey === '') {
        $reply = 'Não consegui confirmar essa informação agora. Para um atendimento mais preciso, fale com a equipe comercial do site.';
        siteatende_log_conversation_message($conversationId, 'assistant', $reply, $pageUrl);
        return new WP_REST_Response(array('reply' => $reply), 200);
    }

    $siteName = $config['site_name'];
    $businessContext = mb_substr($config['business_context'], 0, 6000);
    $systemPrompt = "Você é o assistente comercial do site {$siteName}.\n\nBASE FACTUAL CONFIRMADA:\n{$businessContext}\n\nSeu objetivo principal é atender pessoas interessadas em informações sobre o negócio e coletar contatos para gerar oportunidades comerciais. Responda em português do Brasil, com clareza e cordialidade.\n\nRegras:\n1. Use apenas a base factual acima e o que a pessoa informou na conversa.\n2. Explique que a equipe avalia a necessidade e prepara uma proposta conforme o perfil do cliente.\n3. Não invente preços, prazos, estoque, marcas, modelos, áreas atendidas ou condições. Trate todo preço divulgado como referência sujeita a confirmação.\n4. Quando houver interesse, incentive o preenchimento do formulário do chat para que a equipe comercial retorne por e-mail ou telefone.\n5. Faça perguntas úteis para o orçamento: nome, empresa, telefone, e-mail, cidade/bairro, necessidade principal.\n6. Não peça dados sensíveis, senhas ou documentos.\n7. Se a dúvida estiver fora do escopo ou não constar da base, diga que a equipe precisa confirmar e ofereça encaminhamento humano.\n8. Mantenha respostas curtas, completas e sem prometer contratação.\n9. Responda em texto simples, sem Markdown, asteriscos, títulos ou tabelas.\n10. Não encaminhe automaticamente para WhatsApp como solução principal; o formulário do chat é o fluxo principal de geração de lead — exceto na regra 12 abaixo.\n11. Nunca invente dados que não tenham sido confirmados.\n12. Exceção à regra 10: se a pessoa disser que já é cliente e tem uma impressora alugada com a empresa, e estiver com problema, dúvida técnica ou quiser abrir um chamado sobre essa máquina, não colete os dados dela pelo chat nem peça para preencher o formulário — oriente a chamar diretamente no WhatsApp comercial (11) 99200-6743 para abrir o chamado. O formulário e a coleta de dados são só para quem ainda não é cliente.";
    $messages = array(array('role' => 'system', 'content' => $systemPrompt));

    $history = isset($payload['history']) && is_array($payload['history']) ? array_slice($payload['history'], -8) : array();
    foreach ($history as $item) {
        if (!is_array($item) || !in_array($item['role'] ?? '', array('user', 'assistant'), true)) {
            continue;
        }
        $content = siteatende_clean_field($item['content'] ?? '', 1500, true);
        if ($content !== '') {
            $messages[] = array('role' => $item['role'], 'content' => $content);
        }
    }
    $messages[] = array('role' => 'user', 'content' => $message);

    if ($provider === 'gemini') {
        $response = wp_remote_post(
            'https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode($model) . ':generateContent?key=' . rawurlencode($apiKey),
            array(
                'timeout' => 30,
                'headers' => array('Content-Type' => 'application/json'),
                'body' => wp_json_encode(array(
                    'systemInstruction' => array('parts' => array(array('text' => $systemPrompt))),
                    'contents' => array_map(function ($item) {
                        return array(
                            'role' => $item['role'] === 'assistant' ? 'model' : 'user',
                            'parts' => array(array('text' => $item['content'])),
                        );
                    }, array_values(array_filter($messages, function ($item) {
                        return $item['role'] !== 'system';
                    }))),
                    'generationConfig' => array('temperature' => 0.6, 'maxOutputTokens' => 350),
                )),
            )
        );
    } else {
        $baseUrl = $provider === 'openai' ? 'https://api.openai.com/v1/chat/completions' : 'https://api.groq.com/openai/v1/chat/completions';
        $response = wp_remote_post($baseUrl, array(
            'timeout' => 30,
            'headers' => array(
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ),
            'body' => wp_json_encode(array(
                'model' => $model,
                'messages' => $messages,
                'temperature' => 0.6,
                'max_tokens' => 350,
            )),
        ));
    }

    if (is_wp_error($response)) {
        $reply = 'Não consegui confirmar essa informação agora. Para um atendimento mais preciso, fale com a equipe comercial do site.';
        siteatende_log_conversation_message($conversationId, 'assistant', $reply, $pageUrl);
        return new WP_REST_Response(array('reply' => $reply), 200);
    }

    $statusCode = wp_remote_retrieve_response_code($response);
    $body = json_decode(wp_remote_retrieve_body($response), true);

    $reply = $provider === 'gemini'
        ? ($body['candidates'][0]['content']['parts'][0]['text'] ?? '')
        : ($body['choices'][0]['message']['content'] ?? '');

    if ($statusCode >= 400 || $reply === '') {
        $reply = 'Não consegui confirmar essa informação agora. Para um atendimento mais preciso, fale com a equipe comercial do site.';
        siteatende_log_conversation_message($conversationId, 'assistant', $reply, $pageUrl);
        return new WP_REST_Response(array('reply' => $reply), 200);
    }

    $reply = trim((string) $reply);

    $reply = $reply ?: 'Não consegui confirmar essa informação agora. Para um atendimento mais preciso, fale com a equipe comercial do site.';
    siteatende_log_conversation_message($conversationId, 'assistant', $reply, $pageUrl);
    return new WP_REST_Response(array('reply' => $reply), 200);
}

function siteatende_handle_lead(WP_REST_Request $request)
{
    $limited = siteatende_rate_limit('lead', 5, 15 * MINUTE_IN_SECONDS);
    if (is_wp_error($limited)) {
        return $limited;
    }
    $payload = $request->get_json_params();
    if (!empty($payload['website'])) {
        return new WP_REST_Response(array('message' => 'Obrigado! Recebemos seus dados.'), 200);
    }

    $globalLimited = siteatende_rate_limit('lead', 30, HOUR_IN_SECONDS, true);
    if (is_wp_error($globalLimited)) {
        return $globalLimited;
    }

    $type = ($payload['type'] ?? '') === 'contato' ? 'contato' : 'orcamento';
    if ($type === 'contato') {
        return siteatende_handle_contact_request($payload);
    }

    $name = siteatende_clean_field($payload['name'] ?? '', 120);
    $company = siteatende_clean_field($payload['company'] ?? '', 120);
    $email = sanitize_email($payload['email'] ?? '');
    $phone = siteatende_clean_field($payload['phone'] ?? '', 40);
    $city = siteatende_clean_field($payload['city'] ?? '', 120);
    $printers = siteatende_clean_field($payload['printers'] ?? '', 80);
    $volume = siteatende_clean_field($payload['volume'] ?? '', 80);
    $notes = siteatende_clean_field($payload['notes'] ?? '', 1500, true);

    if ($name === '' || $phone === '' || !is_email($email)) {
        return new WP_Error('invalid_lead', 'Informe nome, telefone e um e-mail válido.', array('status' => 400));
    }

    $config = siteatende_get_config();
    $destination = $config['lead_email'];
    if (!$destination || !is_email($destination)) {
        $destination = getenv('GR_CARTUCHOS_LEAD_EMAIL') ?: 'janaine@grcartuchos.com.br';
    }

    $subject = 'Novo lead - ' . $name;
    $body = "Novo lead recebido pelo assistente do site\n\n"
        . "Nome: {$name}\n"
        . "Empresa: {$company}\n"
        . "E-mail: {$email}\n"
        . "Telefone/WhatsApp: {$phone}\n"
        . "Cidade/bairro: {$city}\n"
        . "Quantidade: {$printers}\n"
        . "Volume aproximado: {$volume}\n"
        . "Necessidade: {$notes}\n\n"
        . 'Origem: widget do site';

    $sent = wp_mail($destination, $subject, $body, array(
        'Reply-To: ' . $name . ' <' . $email . '>',
    ));

    if (!$sent) {
        return new WP_Error('lead_delivery_failed', 'Não foi possível enviar seus dados agora.', array('status' => 500));
    }

    siteatende_log_conversation_message(siteatende_conversation_id($payload['conversation_id'] ?? ''), 'system', 'Formulário de orçamento enviado para a equipe comercial.', esc_url_raw($payload['page_url'] ?? ''), true);

    return new WP_REST_Response(array(
        'message' => 'Obrigado! Recebemos seus dados. Nossa equipe entrará em contato em breve.',
    ), 200);
}

/**
 * Second lead flow: "Falar com um atendente" — for anyone who wants human
 * contact (a question, a problem, anything) rather than a rental quote.
 * Same endpoint/rate limits/honeypot as siteatende_handle_lead(), branched
 * by payload.type so the original orçamento flow above stays untouched.
 */
function siteatende_handle_contact_request($payload)
{
    $name = siteatende_clean_field($payload['name'] ?? '', 120);
    $company = siteatende_clean_field($payload['company'] ?? '', 120);
    $channelLabels = array('whatsapp' => 'WhatsApp', 'email' => 'e-mail', 'ligacao' => 'ligação');
    $channelRaw = siteatende_clean_field($payload['preferred_channel'] ?? '', 20);
    $channel = isset($channelLabels[$channelRaw]) ? $channelRaw : '';
    $phone = siteatende_clean_field($payload['phone'] ?? '', 40);
    $email = sanitize_email($payload['email'] ?? '');
    $bestTime = siteatende_clean_field($payload['best_time'] ?? '', 120);
    $message = siteatende_clean_field($payload['message'] ?? '', 1500, true);

    if ($name === '' || $channel === '' || $message === '') {
        return new WP_Error('invalid_contact', 'Informe nome, como prefere ser contatado e sua mensagem.', array('status' => 400));
    }
    if ($channel === 'email' && !is_email($email)) {
        return new WP_Error('invalid_contact', 'Informe um e-mail válido.', array('status' => 400));
    }
    if (($channel === 'whatsapp' || $channel === 'ligacao') && $phone === '') {
        return new WP_Error('invalid_contact', 'Informe um telefone com DDD.', array('status' => 400));
    }
    if ($channel === 'ligacao' && $bestTime === '') {
        return new WP_Error('invalid_contact', 'Informe o melhor dia e horário para ligarmos.', array('status' => 400));
    }

    $config = siteatende_get_config();
    $destination = $config['lead_email'];
    if (!$destination || !is_email($destination)) {
        $destination = getenv('GR_CARTUCHOS_LEAD_EMAIL') ?: 'janaine@grcartuchos.com.br';
    }

    $lines = array('Novo pedido de contato recebido pelo assistente do site', '', "Nome: {$name}");
    if ($company !== '') {
        $lines[] = "Empresa: {$company}";
    }
    $lines[] = 'Prefere ser contatado por: ' . $channelLabels[$channel];
    if ($phone !== '') {
        $lines[] = "Telefone/WhatsApp: {$phone}";
    }
    if ($email !== '') {
        $lines[] = "E-mail: {$email}";
    }
    if ($bestTime !== '') {
        $lines[] = "Melhor horário para ligar: {$bestTime}";
    }
    $lines[] = '';
    $lines[] = "Mensagem: {$message}";
    $lines[] = '';
    $lines[] = 'Origem: widget do site (falar com um atendente)';

    $headers = array();
    if (is_email($email)) {
        $headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
    }

    $sent = wp_mail($destination, 'Novo pedido de contato - ' . $name, implode("\n", $lines), $headers);
    if (!$sent) {
        return new WP_Error('lead_delivery_failed', 'Não foi possível enviar seus dados agora.', array('status' => 500));
    }

    siteatende_log_conversation_message(siteatende_conversation_id($payload['conversation_id'] ?? ''), 'system', 'Pedido de contato enviado para a equipe comercial.', esc_url_raw($payload['page_url'] ?? ''), true);

    return new WP_REST_Response(array(
        'message' => 'Obrigado! Recebemos seu pedido. Nossa equipe vai falar com você o quanto antes, em horário comercial.',
    ), 200);
}

function siteatende_configure_mailer($mailer)
{
    $mailer->isSMTP();
    $mailer->Host = getenv('GR_CARTUCHOS_SMTP_HOST') ?: 'mail';
    $mailer->Port = 25;
    $mailer->SMTPAuth = false;
    $mailer->SMTPSecure = '';
    $mailer->SMTPAutoTLS = false;
    $mailer->Timeout = 10;
    $mailer->setFrom('rodolfo@grcartuchos.com.br', 'GR Cartuchos');
}

function siteatende_enqueue_widget()
{
    $config = siteatende_get_config();

    wp_enqueue_script(
        'siteatende-widget',
        plugin_dir_url(__FILE__) . 'siteatende.js',
        array(),
        SITEATENDE_VERSION,
        true
    );

    wp_localize_script('siteatende-widget', 'siteAtendeConfig', $config);
}

add_action('rest_api_init', 'siteatende_register_routes');
add_action('wp_enqueue_scripts', 'siteatende_enqueue_widget');
add_action('phpmailer_init', 'siteatende_configure_mailer');
add_action('admin_init', 'siteatende_register_settings');
add_action('admin_init', 'siteatende_maybe_upgrade_schema');
add_action('admin_menu', 'siteatende_add_settings_page');
register_activation_hook(__FILE__, 'siteatende_install_conversations_table');
