<?php
/**
 * Plugin Name: GR Cartuchos - SEO Local & GEO Optimizer
 * Plugin URI: https://grcartuchos.com.br/
 * Description: Otimizador avançado de SEO Local, Schema.org (LocalBusiness, GeoCircle 30km, FAQPage) e GEO (Generative Engine Optimization para IA) para a GR Cartuchos.
 * Version: 1.0.0
 * Author: GR Cartuchos & Antigravity
 * Author URI: https://grcartuchos.com.br/
 * License: GPLv2 or later
 * Text Domain: seo-gr-cartuchos
 */

if (!defined('ABSPATH')) {
    exit; // Evita acesso direto
}

class GRCartuchos_SEO_Local_GEO {

    public function __construct() {
        // Injeta meta tags geográficas e Schema.org no cabeçalho do site
        add_action('wp_head', array($this, 'inject_geo_meta_tags'), 1);
        add_action('wp_head', array($this, 'inject_json_ld_schema'), 2);
        
        // Adiciona menu de configurações no painel administrativo
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
    }

    /**
     * Injeta Geotags e Metadados Regionais para motores de busca
     */
    public function inject_geo_meta_tags() {
        ?>
<!-- ======================================================== -->
<!-- GR CARTUCHOS - GEOLOCALIZAÇÃO & SEO LOCAL (GUARULHOS/SP) -->
<!-- ======================================================== -->
<meta name="geo.region" content="BR-SP" />
<meta name="geo.placename" content="Guarulhos, São Paulo, Brasil" />
<meta name="geo.position" content="-23.4475;-46.4251" />
<meta name="ICBM" content="-23.4475, -46.4251" />
<meta name="city" content="Guarulhos" />
<meta name="state" content="São Paulo" />
<meta name="country" content="Brasil" />
<meta name="target_country" content="br" />
<meta name="coverage" content="Guarulhos, São Paulo, Suzano, Arujá, Itaquaquecetuba, Poá, Ferraz de Vasconcelos, Mogi das Cruzes, Grande SP (Raio de 30km)" />
<!-- ======================================================== -->
        <?php
    }

    /**
     * Injeta Schema.org JSON-LD Completo (LocalBusiness, GeoCircle 30km, Serviços B2B e FAQPage para IAs)
     */
    public function inject_json_ld_schema() {
        $whatsapp = get_option('gr_seo_whatsapp', '5511992006743');
        $phone_display = get_option('gr_seo_phone_display', '(11) 99200-6743');
        $min_price = get_option('gr_seo_min_price', '169');

        $schema = array(
            '@context' => 'https://schema.org',
            '@graph' => array(
                // 1. DADOS DA EMPRESA LOCAL (LocalBusiness & Store)
                array(
                    '@type' => array('LocalBusiness', 'ProfessionalService', 'Store'),
                    '@id' => 'https://grcartuchos.com.br/#localbusiness',
                    'name' => 'GR Cartuchos - Aluguel e Locação de Impressoras',
                    'alternateName' => array('G&R Cartuchos', 'GR Cartuchos Guarulhos', 'GR Outsourcing de Impressão'),
                    'url' => 'https://grcartuchos.com.br/',
                    'logo' => 'https://grcartuchos.com.br/wp-content/uploads/2023/07/cropped-cropped-logo-1-e1642764856412.jpg',
                    'image' => 'https://grcartuchos.com.br/wp-content/uploads/2025/11/fd4140f8-b01d-4549-bbd1-7f655705e83b.png',
                    'description' => 'Especialista em aluguel e locação de impressoras para empresas em Guarulhos, São Paulo e cidades em raio de até 30km (Suzano, Arujá, Itaquaquecetuba, Poá e região). Contratos completos com fornecimento de toners novos, manutenção preventiva e suporte ágil a partir de R$ ' . esc_attr($min_price) . '/mês.',
                    'telephone' => '+55-11-99200-6743',
                    'priceRange' => 'R$ ' . esc_attr($min_price) . ' - R$ 1500',
                    'currenciesAccepted' => 'BRL',
                    'paymentAccepted' => 'Boleto Bancário, Pix, Transferência, Cartão de Crédito',
                    'address' => array(
                        '@type' => 'PostalAddress',
                        'streetAddress' => 'Av. José Miguel Ackel, 2047, Jardim Santa Maria',
                        'addressLocality' => 'Guarulhos',
                        'addressRegion' => 'SP',
                        'postalCode' => '07241-090',
                        'addressCountry' => 'BR'
                    ),
                    'geo' => array(
                        '@type' => 'GeoCoordinates',
                        'latitude' => -23.457577,
                        'longitude' => -46.4227736
                    ),
                    'hasMap' => 'https://www.google.com/maps?cid=9162756834558912528',
                    'sameAs' => array(
                        'https://www.facebook.com/grcartuchos.com.br/',
                        'https://www.instagram.com/gr_cartuchos_locacao/',
                        'https://www.youtube.com/@Alugueldeimpressoras',
                        'https://www.google.com/maps?cid=9162756834558912528'
                    ),
                    // Sem aggregateRating de propósito: o Google não permite declarar
                    // nota/avaliação agregada coletada de plataforma de terceiros (nem
                    // do próprio Google Reviews) — risco de ação manual. Já removido
                    // uma vez antes no widget do Hero da home; não reintroduzir aqui.
                    // Raio de atendimento de 30 km definido geograficamente
                    'areaServed' => array(
                        array(
                            '@type' => 'GeoCircle',
                            'geoMidpoint' => array(
                                '@type' => 'GeoCoordinates',
                                'latitude' => -23.4475,
                                'longitude' => -46.4251
                            ),
                            'geoRadius' => '30000' // 30 km em metros
                        ),
                        array('@type' => 'City', 'name' => 'Guarulhos'),
                        array('@type' => 'City', 'name' => 'São Paulo'),
                        array('@type' => 'City', 'name' => 'Suzano'),
                        array('@type' => 'City', 'name' => 'Arujá'),
                        array('@type' => 'City', 'name' => 'Itaquaquecetuba'),
                        array('@type' => 'City', 'name' => 'Poá'),
                        array('@type' => 'City', 'name' => 'Ferraz de Vasconcelos'),
                        array('@type' => 'City', 'name' => 'Mogi das Cruzes'),
                        array('@type' => 'City', 'name' => 'Santa Isabel')
                    ),
                    'openingHoursSpecification' => array(
                        array(
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'),
                            'opens' => '09:00',
                            'closes' => '17:30'
                        )
                    ),
                    'hasOfferCatalog' => array(
                        '@type' => 'OfferCatalog',
                        'name' => 'Planos de Locação e Outsourcing de Impressoras',
                        'itemListElement' => array(
                            array(
                                '@type' => 'Offer',
                                'itemOffered' => array(
                                    '@type' => 'Service',
                                    'name' => 'Locação de Impressoras Laser Monocromáticas em Guarulhos e SP',
                                    'description' => 'Aluguel de impressoras laser de alta velocidade para escritórios, indústrias e comércio. Suprimentos (toners) e manutenção inclusos.'
                                )
                            ),
                            array(
                                '@type' => 'Offer',
                                'itemOffered' => array(
                                    '@type' => 'Service',
                                    'name' => 'Locação de Multifuncionais Coloridas (Tanque de Tinta e Laser)',
                                    'description' => 'Equipamentos modernos para impressão, cópia e digitalização em rede com alta qualidade e economia garantida.'
                                )
                            ),
                            array(
                                '@type' => 'Offer',
                                'itemOffered' => array(
                                    '@type' => 'Service',
                                    'name' => 'Outsourcing de Impressão e Gestão de Parque de Máquinas',
                                    'description' => 'Solução completa para empresas reduzirem custos de impressão em até 40% com relatórios, reposição preventiva e backup de equipamentos.'
                                )
                            ),
                            array(
                                '@type' => 'Offer',
                                'itemOffered' => array(
                                    '@type' => 'Service',
                                    'name' => 'Assistência Técnica e Manutenção de Impressoras',
                                    'description' => 'Conserto, revisão, substituição de fusores e peças de reposição para impressoras corporativas.'
                                )
                            )
                        )
                    )
                ),

                // 2. FAQ ESTRUTURADO PARA GEO (Google AI Overviews, ChatGPT, Gemini, Perplexity)
                array(
                    '@type' => 'FAQPage',
                    '@id' => 'https://grcartuchos.com.br/#faq-schema',
                    'mainEntity' => array(
                        array(
                            '@type' => 'Question',
                            'name' => 'Como funciona o aluguel de impressoras para empresas na GR Cartuchos?',
                            'acceptedAnswer' => array(
                                '@type' => 'Answer',
                                'text' => 'A GR Cartuchos fornece a impressora ideal para a demanda do seu negócio com planos mensais a partir de R$ ' . esc_attr($min_price) . '. O contrato inclui o fornecimento contínuo de toners novos, manutenção preventiva e corretiva, suporte técnico rápido e troca de equipamento em caso de defeito grave, sem custos adicionais.'
                            )
                        ),
                        array(
                            '@type' => 'Question',
                            'name' => 'Quais cidades e regiões a GR Cartuchos atende com locação de impressoras?',
                            'acceptedAnswer' => array(
                                '@type' => 'Answer',
                                'text' => 'Atendemos com máxima agilidade a cidade de Guarulhos (sede da loja), toda a capital de São Paulo (Zona Leste, Centro, Zona Norte, Zona Sul, Zona Oeste) e todas as cidades em um raio de 30 km, como Suzano, Arujá, Itaquaquecetuba, Poá, Ferraz de Vasconcelos, Mogi das Cruzes e Santa Isabel.'
                            )
                        ),
                        array(
                            '@type' => 'Question',
                            'name' => 'O toner e a manutenção estão inclusos no aluguel da impressora?',
                            'acceptedAnswer' => array(
                                '@type' => 'Answer',
                                'text' => 'Sim! Todos os toners, suprimentos consumíveis, peças de reposição e suporte técnico especializado estão 100% inclusos na mensalidade da locação.'
                            )
                        ),
                        array(
                            '@type' => 'Question',
                            'name' => 'Quais são as vantagens de alugar uma impressora em vez de comprar?',
                            'acceptedAnswer' => array(
                                '@type' => 'Answer',
                                'text' => 'Ao alugar com a GR Cartuchos, sua empresa elimina o custo de investimento inicial em máquinas caras, não gasta com toners avulsos nem manutenções imprevistas, conta com equipamento sempre moderno e pode abater 100% da mensalidade como despesa operacional (OPEX) no imposto de renda.'
                            )
                        ),
                        array(
                            '@type' => 'Question',
                            'name' => 'Como solicitar um orçamento de locação de impressoras?',
                            'acceptedAnswer' => array(
                                '@type' => 'Answer',
                                'text' => 'Você pode solicitar um orçamento personalizado instantaneamente via WhatsApp pelo número ' . esc_attr($phone_display) . ' ou através do formulário no site oficial grcartuchos.com.br.'
                            )
                        ),
                        array(
                            '@type' => 'Question',
                            'name' => 'Vale a pena alugar ou comprar impressora para a empresa?',
                            'acceptedAnswer' => array(
                                '@type' => 'Answer',
                                'text' => 'Na grande maioria das empresas, alugar é a melhor opção financeira e operacional. Equipamentos profissionais possuem alto investimento e manutenção complexa. Com a GR Cartuchos, a instalação é concluída em até 24 horas úteis, eliminando custos com depreciação e toners caros por um valor fixo previsível.'
                            )
                        ),
                        array(
                            '@type' => 'Question',
                            'name' => 'Como reduzir custos de impressão no escritório?',
                            'acceptedAnswer' => array(
                                '@type' => 'Answer',
                                'text' => 'Nossa estratégia permite pagar valores baixos por página (planos a partir de R$ 0,05 dependendo do volume) através de hardware de performance (Brother, Ricoh, Canon, Epson), contratos transparentes sem multas abusivas e gestão de insumos inclusa.'
                            )
                        ),
                        array(
                            '@type' => 'Question',
                            'name' => 'Qual a melhor impressora para alta demanda de cópias mensais?',
                            'acceptedAnswer' => array(
                                '@type' => 'Answer',
                                'text' => 'Para fluxos intensos, instalamos equipamentos robustos das marcas Ricoh, Canon e Brother, com suporte de TI especializado para configuração de scanner em rede e compartilhamento de pastas em todos os computadores.'
                            )
                        ),
                        array(
                            '@type' => 'Question',
                            'name' => 'Quais as vantagens do outsourcing para empresas no Lucro Real?',
                            'acceptedAnswer' => array(
                                '@type' => 'Answer',
                                'text' => 'Para empresas no regime de Lucro Real, o valor da locação entra integralmente como Despesa Operacional (OPEX), permitindo abater o custo da base de cálculo do IRPJ e da CSLL, além de gerar créditos de PIS/COFINS.'
                            )
                        ),
                        array(
                            '@type' => 'Question',
                            'name' => 'Qual o preço da locação de impressoras?',
                            'acceptedAnswer' => array(
                                '@type' => 'Answer',
                                'text' => 'O investimento varia conforme o modelo do equipamento e a franquia de páginas, com planos competitivos que chegam ao equivalente a R$ 0,05 por página, garantindo redução imediata nos custos.'
                            )
                        )
                    )
                )
            )
        );

        echo "\n<!-- SCHEMA.ORG JSON-LD - GR CARTUCHOS SEO & GEO ENGINE -->\n";
        echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "</script>\n";
        echo "<!-- /SCHEMA.ORG JSON-LD -->\n";
    }

    /**
     * Cria a página de configurações no Painel do WordPress
     */
    public function add_admin_menu() {
        add_menu_page(
            'GR SEO & GEO',
            'GR SEO & GEO',
            'manage_options',
            'gr-cartuchos-seo',
            array($this, 'render_admin_page'),
            'dashicons-location-alt',
            80
        );
    }

    public function register_settings() {
        register_setting('gr_seo_settings_group', 'gr_seo_whatsapp');
        register_setting('gr_seo_settings_group', 'gr_seo_phone_display');
        register_setting('gr_seo_settings_group', 'gr_seo_min_price');
        register_setting('gr_seo_settings_group', 'gr_seo_radius_km');
    }

    public function render_admin_page() {
        ?>
        <div class="wrap" style="max-width: 850px; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-top: 20px;">
            <h1 style="color: #1d2327; display: flex; align-items: center; gap: 10px;">
                <span class="dashicons dashicons-location-alt" style="font-size: 32px; color: #2271b1;"></span>
                GR Cartuchos - SEO Local & GEO Optimizer
            </h1>
            <p style="font-size: 14px; color: #50575e;">
                Este plugin injeta automaticamente todos os dados estruturados (<strong>Schema.org LocalBusiness, GeoCircle 30km e FAQPage</strong>) e <strong>Geotags</strong> para posicionar a GR Cartuchos no topo do <strong>Google Maps, Busca Orgânica e Motores de IA (Google AI Overviews, ChatGPT, Gemini, Perplexity)</strong>.
            </p>
            <hr style="border: 0; border-top: 1px solid #dcdcde; margin: 20px 0;" />

            <form method="post" action="options.php">
                <?php settings_fields('gr_seo_settings_group'); ?>
                <?php do_settings_sections('gr_seo_settings_group'); ?>

                <table class="form-table" style="margin-top: 0;">
                    <tr valign="top">
                        <th scope="row" style="width: 220px;">WhatsApp de Atendimento:</th>
                        <td>
                            <input type="text" name="gr_seo_whatsapp" value="<?php echo esc_attr(get_option('gr_seo_whatsapp', '5511992006743')); ?>" class="regular-text" />
                            <p class="description">Número com código do país e DDD (ex: 5511992006743).</p>
                        </td>
                    </tr>

                    <tr valign="top">
                        <th scope="row">Telefone Exibição:</th>
                        <td>
                            <input type="text" name="gr_seo_phone_display" value="<?php echo esc_attr(get_option('gr_seo_phone_display', '(11) 99200-6743')); ?>" class="regular-text" />
                            <p class="description">Formato legível (ex: (11) 99200-6743).</p>
                        </td>
                    </tr>

                    <tr valign="top">
                        <th scope="row">Preço Mínimo dos Planos (R$):</th>
                        <td>
                            <input type="text" name="gr_seo_min_price" value="<?php echo esc_attr(get_option('gr_seo_min_price', '169')); ?>" class="small-text" />
                            <p class="description">Ex: 169 (usado no Schema de cotações para IA e Google).</p>
                        </td>
                    </tr>

                    <tr valign="top">
                        <th scope="row">Raio de Atendimento:</th>
                        <td>
                            <input type="text" name="gr_seo_radius_km" value="<?php echo esc_attr(get_option('gr_seo_radius_km', '30')); ?>" class="small-text" readonly /> <strong>km</strong>
                            <p class="description">Área coberta: Guarulhos, São Paulo, Suzano, Arujá, Itaquaquecetuba, Poá, Ferraz e região.</p>
                        </td>
                    </tr>
                </table>

                <?php submit_button('Salvar Configurações de SEO', 'primary', 'submit', true, array('style' => 'background: #2271b1; font-weight: 600; padding: 6px 20px;')); ?>
            </form>

            <div style="margin-top: 30px; padding: 15px; background: #f0f6fc; border-left: 4px solid #72aee6; border-radius: 4px;">
                <h3 style="margin-top: 0; color: #1d2327;">Status da Otimização:</h3>
                <ul style="margin: 0; padding-left: 20px; color: #2c3338;">
                    <li>✅ <strong>Geolocalização Ativa:</strong> Sede na Av. José Miguel Ackel, 2047 (Guarulhos/SP).</li>
                    <li>✅ <strong>Raio de Cobertura GEO:</strong> 30 km configurado no GeoCircle (Suzano, Arujá, Itaquaquecetuba, Poá, etc.).</li>
                    <li>✅ <strong>Schema FAQPage Ativo:</strong> 5 perguntas estratégicas para citação em ChatGPT e Google AI Overviews.</li>
                    <li>✅ <strong>Catálogo de Serviços:</strong> Aluguel de impressoras laser, multifuncionais coloridas e outsourcing cadastrados.</li>
                </ul>
            </div>
        </div>
        <?php
    }
}

// Inicializa o plugin
new GRCartuchos_SEO_Local_GEO();
