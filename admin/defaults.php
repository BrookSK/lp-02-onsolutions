<?php
// Padrões desta LP (versionado). O que for salvo no painel fica em admin/data/config.php.
$json = <<<'JSON'
{
  "site": {
    "name": "ON Solutions Brasil",
    "url": "https://onsolutionsbrasil.com.br/lp/erp-sob-medida/",
    "lang": "pt-BR",
    "locale": "pt_BR"
  },
  "seo": {
    "title": "ERP Sob Medida para Empresas | ON Solutions Brasil",
    "description": "ERP sob medida com financeiro, estoque, compras e vendas em um só sistema, desenhado para o seu processo. Converse com a ON e peça orçamento no WhatsApp.",
    "keywords": "erp sob medida, erp personalizado, sistema de gestão empresarial, desenvolvimento de erp, erp para empresas, sistema de estoque e financeiro, software de gestão sob medida",
    "author": "ON Solutions Brasil",
    "robots_index": true,
    "robots_follow": true,
    "max_snippet": true,
    "hreflang": true,
    "legal_robots": "noindex,follow",
    "og_title": "ERP Sob Medida para Empresas | ON Solutions Brasil",
    "og_description": "ERP sob medida com financeiro, estoque, compras e vendas em um só sistema, desenhado para o seu processo. Converse com a ON e peça orçamento no WhatsApp.",
    "og_image": "og-image.png",
    "og_image_alt": "ERP sob medida | ON Solutions Brasil",
    "og_image_wide": true
  },
  "schema": {
    "enabled": true,
    "org_name": "ON Solutions Brasil",
    "org_url": "https://onsolutionsbrasil.com.br/",
    "org_logo": "assets/img/on-solutions-logo.png",
    "phone": "+55 11 97224-3329",
    "contact_phone": "+55 11 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "country": "BR",
    "service_name": "ERP sob medida",
    "service_type": "Desenvolvimento de ERP",
    "area_served": "Brasil",
    "faq": true
  },
  "contact": {
    "wa_number": "5511972243329",
    "wa_display": "(11) 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "append_origin": true,
    "display_orig": "(11) 97224-3329",
    "email_orig": "contato@onsolutionsbrasil.com.br"
  },
  "smtp": {
    "port": "587",
    "secure": "tls",
    "from_name": "ON Solutions Brasil",
    "from_email": "contato@onsolutionsbrasil.com.br",
    "reply_to": "contato@onsolutionsbrasil.com.br",
    "notify_to": "contato@onsolutionsbrasil.com.br"
  },
  "sitemap": {
    "enabled": true
  },
  "admin": {
    "user": "admin",
    "hash": "$2y$12$u8m3qhIeuWyIXDqP7cv1kOuIFaK/YWcL7ssftv5LzA48H8O1gdn4S"
  }
}
JSON;
return json_decode($json, true);
