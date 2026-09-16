<?php
/**
 * Dispara a conversão "whatsapp" do Google Ads (AW-719780967/hQZICLbj17MaEOf4m9cC)
 * sempre que um visitante clica em qualquer link de WhatsApp do site.
 *
 * Achado em 2026-09-16 via API do Google Ads: essa ação de conversão já
 * estava configurada na conta há tempo, mas o snippet gerado pelo próprio
 * Google Ads (gtag_report_conversion) nunca tinha sido instalado no site -
 * confirmado direto no HTML ao vivo. Resultado: 0 conversões registradas
 * apesar de cliques reais vindos dos anúncios. Em vez de editar cada botão
 * de WhatsApp individualmente (existem dezenas, espalhados por mais de 100
 * páginas), um único listener sitewide no rodapé cobre todos de uma vez,
 * reaproveitando o gtag do GA4 (G-52G3G063PQ) que já carrega em todo lugar.
 */

add_action('wp_footer', function () {
    if (is_admin()) {
        return;
    }
    ?>
    <script>
    (function () {
        document.addEventListener('click', function (e) {
            var link = e.target.closest('a[href*="wa.me/"], a[href*="api.whatsapp.com/send"]');
            if (!link) return;
            if (typeof gtag === 'function') {
                gtag('event', 'conversion', {'send_to': 'AW-719780967/hQZICLbj17MaEOf4m9cC'});
            }
        }, true);
    })();
    </script>
    <?php
}, 20);
