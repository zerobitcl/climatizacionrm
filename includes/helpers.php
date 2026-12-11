<?php
/** Utilidades: escape, URLs, iconos SVG inline, FAQ y JSON-LD. */

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function url(string $path = '/'): string { global $SITE; return $SITE['base_url'] . $path; }

function wa_url(string $msg = ''): string {
    global $SITE;
    return 'https://wa.me/' . $SITE['wa'] . ($msg !== '' ? '?text=' . rawurlencode($msg) : '');
}

/** Iconos de trazo técnico 1.5px; sin librerías externas. */
function icon(string $name, int $size = 22): string {
    static $p = [
        'split'    => 'M3 4h18v7H3z M6 8h8 M7 14l-1 4 M12 14v5 M17 14l1 4',
        'turbine'  => 'M12 3a9 9 0 100 18 9 9 0 000-18z M12 3v6 M21 12h-6 M12 21v-6 M3 12h6',
        'gauge'    => 'M3 17a9 9 0 1118 0 M12 17l4-6 M3 17h2 M19 17h2 M12 7v2',
        'building' => 'M5 21V4h9v17 M14 9h5v12 M8 8h3 M8 12h3 M8 16h3 M3 21h18',
        'wa'       => 'M4 20l1.3-4.2A8 8 0 118.4 19L4 20z M9 9c0 3 3 6 6 6l1-2-2-1-1 .8c-.8-.4-1.6-1.2-2-2L12 10l-1-2z',
        'phone'    => 'M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4H19A15 15 0 014 5z',
        'arrow'    => 'M5 12h14 M13 6l6 6-6 6',
        'pin'      => 'M12 21s7-6 7-11a7 7 0 10-14 0c0 5 7 11 7 11z M12 12a2 2 0 100-4 2 2 0 000 4z',
        'menu'     => 'M4 7h16 M4 12h16 M4 17h16',
        'check'    => 'M5 12l5 5L20 7',
    ];
    return '<svg class="ico" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="miter" stroke-linecap="square" aria-hidden="true" focusable="false"><path d="' . ($p[$name] ?? '') . '"/></svg>';
}

/** FAQ visible con <details> nativo. Mismos datos que alimentan el schema. */
function render_faq(array $faqs): string {
    $o = '<div class="faq">';
    foreach ($faqs as $f) {
        $o .= '<details><summary><h3>' . e($f['q']) . '</h3></summary><p>' . e($f['a']) . '</p></details>';
    }
    return $o . '</div>';
}

/**
 * Grafo JSON-LD. $page: faqs[], crumbs[[name,path]], services(bool).
 * Un solo <script> con @graph; el negocio se referencia por @id.
 */
function schema_graph(array $page): string {
    global $SITE, $COMUNAS, $SERVICIOS, $PARTNER;
    $bizId = $SITE['base_url'] . '/#negocio';
    $partnerId = $SITE['base_url'] . '/#boreal';

    $spec = [];
    foreach ($SITE['horario'] as $h) {
        $spec[] = ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $h['days'], 'opens' => $h['opens'], 'closes' => $h['closes']];
    }
    $area = [];
    foreach ($COMUNAS as $c) { $area[] = ['@type' => 'City', 'name' => $c['name']]; }

    $graph = [[
        '@type' => 'HVACBusiness',
        '@id' => $bizId,
        'name' => $SITE['brand'],
        'url' => $SITE['base_url'] . '/',
        'telephone' => $SITE['tel'],
        'email' => $SITE['email'],
        'logo' => $SITE['base_url'] . $SITE['logo'],
        'image' => $SITE['base_url'] . $SITE['og_image'],
        'description' => 'Instalación, mantención y reparación de aire acondicionado split inverter en la Región Metropolitana de Santiago, Chile.',
        'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Santiago', 'addressRegion' => 'Región Metropolitana', 'addressCountry' => 'CL'],
        'areaServed' => $area,
        'openingHoursSpecification' => $spec,
        'currenciesAccepted' => 'CLP',
        // Ajustar la relación (parentOrganization) si el vínculo legal con el socio es otro.
        'parentOrganization' => ['@id' => $partnerId],
    ]];

    $org = [
        '@type' => 'Organization',
        '@id' => $partnerId,
        'name' => $PARTNER['name'],
        'legalName' => $PARTNER['name'],
        'logo' => $SITE['base_url'] . $PARTNER['logo'],
    ];
    if ($PARTNER['rut'] !== '') { $org['taxID'] = $PARTNER['rut']; }
    $graph[] = $org;

    if (!empty($page['services'])) {
        foreach ($SERVICIOS as $s) {
            $graph[] = [
                '@type' => 'Service',
                'name' => $s['name'],
                'description' => $s['desc'],
                'serviceType' => $s['tag'],
                'provider' => ['@id' => $bizId],
                'areaServed' => ['@type' => 'AdministrativeArea', 'name' => 'Región Metropolitana de Santiago'],
            ];
        }
    }
    if (!empty($page['faqs'])) {
        $q = [];
        foreach ($page['faqs'] as $f) {
            $q[] = ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]];
        }
        $graph[] = ['@type' => 'FAQPage', 'mainEntity' => $q];
    }
    if (!empty($page['crumbs'])) {
        $items = [];
        foreach ($page['crumbs'] as $i => $c) {
            $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $SITE['base_url'] . $c[1]];
        }
        $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }

    return json_encode(['@context' => 'https://schema.org', '@graph' => $graph],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
}
