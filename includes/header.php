<?php
/** Espera $page: title, description, canonical (path), faqs?, crumbs?, services? */
require_once __DIR__ . '/config.php';
$canonical = url($page['canonical']);
$nav = [['/#servicios', 'Servicios'], ['/#calculadora', 'Calculadora BTU'], ['/#guia-btu', 'Guía BTU'], ['/#proceso', 'Proceso'], ['/#cobertura', 'Cobertura'], ['/#faq', 'Preguntas']];
?><!DOCTYPE html>
<html lang="es-CL">
<head>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-WKVMG7PC');</script>
<!-- End Google Tag Manager -->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page['title']) ?></title>
<meta name="description" content="<?= e($page['description']) ?>">
<?php if (!empty($page['robots'])): ?><meta name="robots" content="<?= e($page['robots']) ?>"><?php endif; ?>
<link rel="canonical" href="<?= e($canonical) ?>">
<meta name="theme-color" content="#0E3A5D">
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="icon" type="image/png" sizes="192x192" href="/assets/img/icon-192.png">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
<meta property="og:type" content="website">
<meta property="og:locale" content="es_CL">
<meta property="og:site_name" content="<?= e($SITE['brand']) ?>">
<meta property="og:title" content="<?= e($page['title']) ?>">
<meta property="og:description" content="<?= e($page['description']) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e(url($SITE['og_image'])) ?>">
<?php if (!empty($page['preload'])): ?><link rel="preload" as="image" href="<?= e($page['preload']) ?>" fetchpriority="high"><?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php $fonts = 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&family=Space+Grotesk:wght@500;700&display=swap'; ?>
<!-- Fuentes sin bloquear el render: carga como print y pasa a all -->
<link rel="stylesheet" href="<?= $fonts ?>" media="print" onload="this.media='all'">
<noscript><link rel="stylesheet" href="<?= $fonts ?>"></noscript>
<link rel="stylesheet" href="/assets/css/styles.css?v=4">
<script type="application/ld+json"><?= schema_graph($page) ?></script>
</head>
<body<?= !empty($page['campaign']) ? ' class="is-camp"' : '' ?>>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WKVMG7PC"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<a class="skip" href="#contenido">Saltar al contenido</a>

<div class="topbar">
  <div class="wrap topbar__in">
    <span><?= icon('pin', 14) ?> Cobertura Región Metropolitana</span>
    <span class="topbar__hrs"><?= e($SITE['horario_txt']) ?></span>
    <a href="tel:<?= e($SITE['tel']) ?>"><?= icon('phone', 14) ?> <?= e($SITE['tel_display']) ?></a>
  </div>
</div>

<header class="hdr">
  <div class="wrap hdr__in">
    <a class="brand" href="<?= !empty($page['campaign']) ? e($page['canonical']) : '/' ?>" aria-label="<?= e($SITE['brand']) ?><?= !empty($page['campaign']) ? '' : ', inicio' ?>">
      <img src="/assets/img/climatizacion-rm-isotipo.webp" width="36" height="36" alt="" decoding="async">
      <span>Climatización <b>RM</b></span>
    </a>
    <p class="hdr-partner">
      <img src="<?= e($PARTNER['logo']) ?>" width="36" height="36" alt="Logo de <?= e($PARTNER['name']) ?>" decoding="async">
      <span>Ejecuta<b>Boreal Integrales SpA</b></span>
    </p>
    <?php if (!empty($page['campaign'])): ?>
    <a class="btn btn--cta hdr__cta" data-wa href="<?= e($page['wa']) ?>">WhatsApp</a>
    <?php else: ?>
    <nav class="nav" aria-label="Principal">
      <?php foreach ($nav as $nv): ?><a href="<?= $nv[0] ?>"><?= $nv[1] ?></a><?php endforeach; ?>
    </nav>
    <a class="btn btn--cta hdr__cta" href="/#cotizar">Cotizar</a>
    <!-- Menú móvil sin JS -->
    <details class="mmenu">
      <summary aria-label="Menú"><?= icon('menu', 24) ?></summary>
      <nav aria-label="Móvil">
        <?php foreach ($nav as $nv): ?><a href="<?= $nv[0] ?>"><?= $nv[1] ?></a><?php endforeach; ?>
      </nav>
    </details>
    <?php endif; ?>
  </div>
</header>

<main id="contenido">
