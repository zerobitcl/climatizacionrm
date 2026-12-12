<?php
declare(strict_types=1);

function cot_h(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function cot_clip(string $s, int $max): string {
    $s = trim(preg_replace("/[ \t]+/", ' ', $s) ?? '');
    if (mb_strlen($s) <= $max) {
        return $s;
    }
    return rtrim(mb_substr($s, 0, $max - 1)) . '…';
}

function cot_money($v): int {
    if (is_int($v) || is_float($v)) {
        return (int) round((float) $v);
    }
    $s = trim((string) $v);
    $s = str_replace(['$', ' '], '', $s);
    if (str_contains($s, ',') && str_contains($s, '.')) {
        $s = str_replace('.', '', $s);
        $s = str_replace(',', '.', $s);
    } elseif (str_contains($s, ',')) {
        $s = str_replace(',', '.', $s);
    } else {
        $s = str_replace('.', '', $s);
    }
    return (int) round((float) $s);
}

function cot_clp(int $n): string {
    return '$' . number_format($n, 0, ',', '.');
}

function cot_asset_data(string $rel): string {
    $path = dirname(__DIR__) . $rel;
    if (!is_readable($path)) {
        return '';
    }
    $data = file_get_contents($path);
    if ($data === false || strlen($data) < 40) {
        return '';
    }
    $mime = 'image/png';
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $detected = finfo_buffer($finfo, $data);
            if ($detected) {
                $mime = explode(';', $detected)[0];
            }
            finfo_close($finfo);
        }
    }
    return 'data:' . $mime . ';base64,' . base64_encode($data);
}

function cot_sanitize(array $in): array {
    global $SITE, $PARTNER;

    $services = [
        'instalacion' => 'Instalación de split inverter',
        'mantencion'  => 'Mantención preventiva profunda',
        'reparacion'  => 'Reparación y carga de gas',
        'comercial'   => 'Climatización comercial',
        'libre'       => 'Presupuesto de servicio técnico',
    ];
    $service = (string)($in['service'] ?? 'instalacion');
    if (!isset($services[$service])) {
        $service = 'instalacion';
    }

    $items = [];
    foreach (($in['items'] ?? []) as $row) {
        if (!is_array($row)) {
            continue;
        }
        $desc = cot_clip((string)($row['desc'] ?? ''), 180);
        $detail = cot_clip((string)($row['detail'] ?? ''), 220);
        $qty = (float) str_replace(',', '.', (string)($row['qty'] ?? '1'));
        if ($qty <= 0) {
            $qty = 1;
        }
        if ($qty > 999) {
            $qty = 999;
        }
        $unit = cot_money($row['price'] ?? 0);
        if ($unit < 0) {
            $unit = 0;
        }
        if ($desc === '' && $detail === '' && $unit === 0) {
            continue;
        }
        if ($desc === '') {
            $desc = 'Ítem';
        }
        $line = (int) round($qty * $unit);
        $items[] = [
            'desc' => $desc,
            'detail' => $detail,
            'qty' => $qty,
            'price' => $unit,
            'total' => $line,
        ];
        if (count($items) >= 24) {
            break;
        }
    }

    $pricesIncludeIva = !empty($in['pricesIncludeIva']);
    $includeIva = !isset($in['includeIva']) || !empty($in['includeIva']);
    $discountIn = max(0, cot_money($in['discount'] ?? 0));

    $subtotal = 0;
    foreach ($items as $it) {
        $subtotal += $it['total'];
    }

    if ($pricesIncludeIva && $includeIva) {
        $gross = $subtotal;
        $neto = (int) round($gross / 1.19);
        $ivaFromGross = $gross - $neto;
    } else {
        $neto = $subtotal;
        $ivaFromGross = 0;
        $gross = $subtotal;
    }

    $discount = min($discountIn, $neto);
    $netoFinal = max(0, $neto - $discount);
    if ($includeIva) {
        $iva = ($pricesIncludeIva && $discount === 0) ? $ivaFromGross : (int) round($netoFinal * 0.19);
        $total = $netoFinal + $iva;
    } else {
        $iva = 0;
        $total = $netoFinal;
    }

    $validity = (int)($in['validity'] ?? 10);
    if ($validity < 1) {
        $validity = 1;
    }
    if ($validity > 30) {
        $validity = 30;
    }

    $number = preg_replace('/[^A-Za-z0-9\-]/', '', (string)($in['number'] ?? '')) ?: '';
    $date = (string)($in['date'] ?? '');
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        $date = date('Y-m-d');
    }

    $client = is_array($in['client'] ?? null) ? $in['client'] : [];

    return [
        'number' => $number,
        'date' => $date,
        'service' => $service,
        'serviceLabel' => $services[$service],
        'title' => cot_clip((string)($in['title'] ?? ''), 80) ?: 'Cotización técnica',
        'client' => [
            'name' => cot_clip((string)($client['name'] ?? ''), 80),
            'rut' => cot_clip((string)($client['rut'] ?? ''), 16),
            'phone' => cot_clip((string)($client['phone'] ?? ''), 24),
            'email' => cot_clip((string)($client['email'] ?? ''), 80),
            'address' => cot_clip((string)($client['address'] ?? ''), 120),
            'comuna' => cot_clip((string)($client['comuna'] ?? ''), 40),
        ],
        'equipment' => cot_clip((string)($in['equipment'] ?? ''), 140),
        'items' => $items,
        'scope' => cot_clip((string)($in['scope'] ?? ''), 600),
        'payment' => cot_clip((string)($in['payment'] ?? ''), 280),
        'warranty' => cot_clip((string)($in['warranty'] ?? ''), 420),
        'exclusions' => cot_clip((string)($in['exclusions'] ?? ''), 360),
        'notes' => cot_clip((string)($in['notes'] ?? ''), 280),
        'validity' => $validity,
        'discount' => $discount,
        'discountLabel' => cot_clip((string)($in['discountLabel'] ?? ''), 32) ?: 'Descuento',
        'includeIva' => $includeIva,
        'pricesIncludeIva' => $pricesIncludeIva,
        'neto' => $neto,
        'netoFinal' => $netoFinal,
        'iva' => $iva,
        'total' => $total,
        'subtotal' => $subtotal,
        'brand' => $SITE['brand'] ?? 'Climatización RM',
        'phoneSite' => $SITE['tel_display'] ?? '',
        'emailSite' => $SITE['email'] ?? '',
        'domain' => $SITE['domain'] ?? '',
        'partner' => $PARTNER['name'] ?? 'Boreal Integrales SpA',
        'partnerRut' => $PARTNER['rut'] ?? '',
        'garantiaMeses' => (int)($SITE['garantia_meses'] ?? 12),
    ];
}

function cot_date_cl(string $iso): string {
    $t = strtotime($iso . ' 12:00:00');
    if (!$t) {
        return $iso;
    }
    $meses = [1=>'enero',2=>'febrero',3=>'marzo',4=>'abril',5=>'mayo',6=>'junio',7=>'julio',8=>'agosto',9=>'septiembre',10=>'octubre',11=>'noviembre',12=>'diciembre'];
    return (int)date('j', $t) . ' de ' . $meses[(int)date('n', $t)] . ' de ' . date('Y', $t);
}

function cot_qty(float $q): string {
    if (abs($q - round($q)) < 0.001) {
        return (string)(int) round($q);
    }
    return rtrim(rtrim(number_format($q, 2, ',', '.'), '0'), ',');
}

function cot_document_html(array $q): string {
    $logo = cot_asset_data('/assets/img/logo-climatizacion-rm.webp');
    $iso = cot_asset_data('/assets/img/climatizacion-rm-isotipo.webp');
    $partner = cot_asset_data('/assets/img/boreal-integrales-spa-logo.png');
    $logoSrc = $logo !== '' ? $logo : $iso;

    $rows = '';
    foreach ($q['items'] as $i => $it) {
        $detail = $it['detail'] !== '' ? '<span class="det">' . cot_h($it['detail']) . '</span>' : '';
        $rows .= '<div class="blk row" data-block="row">'
            . '<span class="c-n">' . ($i + 1) . '</span>'
            . '<span class="c-d"><b>' . cot_h($it['desc']) . '</b>' . $detail . '</span>'
            . '<span class="c-q">' . cot_h(cot_qty((float)$it['qty'])) . '</span>'
            . '<span class="c-p">' . cot_h(cot_clp((int)$it['price'])) . '</span>'
            . '<span class="c-t">' . cot_h(cot_clp((int)$it['total'])) . '</span>'
            . '</div>';
    }
    if ($rows === '') {
        $rows = '<div class="blk row" data-block="row"><span class="c-n">—</span><span class="c-d"><b>Sin partidas</b></span><span class="c-q"></span><span class="c-p"></span><span class="c-t"></span></div>';
    }

    $disc = '';
    if ($q['discount'] > 0) {
        $disc = '<div class="sum"><span>' . cot_h($q['discountLabel']) . '</span><b>−' . cot_h(cot_clp((int)$q['discount'])) . '</b></div>'
            . '<div class="sum"><span>Neto resultante</span><b>' . cot_h(cot_clp((int)$q['netoFinal'])) . '</b></div>';
    }
    $ivaRow = $q['includeIva']
        ? '<div class="sum"><span>IVA 19%</span><b>' . cot_h(cot_clp((int)$q['iva'])) . '</b></div>'
        : '<div class="sum"><span>IVA</span><b>No incluido</b></div>';

    $metaBits = [];
    if ($q['client']['rut'] !== '') $metaBits[] = 'RUT ' . $q['client']['rut'];
    if ($q['client']['phone'] !== '') $metaBits[] = $q['client']['phone'];
    if ($q['client']['email'] !== '') $metaBits[] = $q['client']['email'];
    $clientMeta = cot_h(implode(' · ', $metaBits));

    $place = trim($q['client']['address'] . ($q['client']['comuna'] !== '' ? ', ' . $q['client']['comuna'] : ''));

    $blocks = '';
    if ($q['scope'] !== '') {
        $blocks .= '<div class="blk note" data-block="note"><p class="k">Alcance</p><p>' . nl2br(cot_h($q['scope'])) . '</p></div>';
    }
    if ($q['payment'] !== '') {
        $blocks .= '<div class="blk note" data-block="note"><p class="k">Condición de pago</p><p>' . nl2br(cot_h($q['payment'])) . '</p></div>';
    }
    if ($q['warranty'] !== '') {
        $blocks .= '<div class="blk note" data-block="note"><p class="k">Garantía</p><p>' . nl2br(cot_h($q['warranty'])) . '</p></div>';
    }
    if ($q['exclusions'] !== '') {
        $blocks .= '<div class="blk note" data-block="note"><p class="k">No incluye</p><p>' . nl2br(cot_h($q['exclusions'])) . '</p></div>';
    }
    if ($q['notes'] !== '') {
        $blocks .= '<div class="blk note" data-block="note"><p class="k">Observaciones</p><p>' . nl2br(cot_h($q['notes'])) . '</p></div>';
    }
    $blocks .= '<div class="blk note" data-block="note"><p class="k">Validez</p><p>Esta cotización vale ' . (int)$q['validity'] . ' días corridos desde la fecha de emisión.</p></div>';

    $partnerRut = $q['partnerRut'] !== '' ? ' · RUT ' . cot_h($q['partnerRut']) : '';
    $dateLabel = cot_h(cot_date_cl($q['date']));
    $number = cot_h($q['number'] !== '' ? $q['number'] : 'BORRADOR');

    $head = '<header class="top">'
        . '<div class="brandbox">'
        . ($logoSrc !== '' ? '<img class="logo" src="' . $logoSrc . '" alt="">' : '')
        . '<div><p class="eyebrow">Servicio técnico · Región Metropolitana</p><p class="brandname">' . cot_h($q['brand']) . '</p>'
        . '<p class="brandmeta">' . cot_h($q['phoneSite']) . ' · ' . cot_h($q['emailSite']) . '</p></div></div>'
        . '<div class="allybox">'
        . ($partner !== '' ? '<img class="allylogo" src="' . $partner . '" alt="">' : '')
        . '<div><p class="eyebrow">Ejecución técnica</p><p class="allyname">' . cot_h($q['partner']) . '</p>'
        . '<p class="brandmeta">Trabajo en terreno' . $partnerRut . '</p></div></div>'
        . '</header>';

    $headCont = '<header class="top top--cont">'
        . '<div class="brandbox">'
        . ($iso !== '' ? '<img class="logo logo--sm" src="' . $iso . '" alt="">' : '')
        . '<div><p class="brandname">' . cot_h($q['brand']) . '</p><p class="brandmeta">Continuación · ' . $number . '</p></div></div>'
        . '<div class="allybox">'
        . ($partner !== '' ? '<img class="allylogo allylogo--sm" src="' . $partner . '" alt="">' : '')
        . '<div><p class="eyebrow">Ejecución técnica</p><p class="allyname">' . cot_h($q['partner']) . '</p></div></div>'
        . '</header>';

    $foot = '<footer class="foot"><span>' . cot_h($q['brand']) . ' · Ejecuta ' . cot_h($q['partner']) . ' · ' . cot_h($q['domain']) . '</span><span class="pg"></span></footer>';

    $intro = '<div class="blk intro" data-block="intro">'
        . '<div class="titleline"><div><p class="eyebrow">Documento comercial</p><h1>' . cot_h($q['title']) . '</h1><p class="svc">' . cot_h($q['serviceLabel']) . '</p></div>'
        . '<div class="docmeta"><p class="num">' . $number . '</p><p>' . $dateLabel . '</p></div></div>'
        . '<div class="who"><div><p class="k">Cliente</p><p class="who__n">' . cot_h($q['client']['name'] !== '' ? $q['client']['name'] : '—') . '</p>'
        . ($clientMeta !== '' ? '<p class="who__m">' . $clientMeta . '</p>' : '')
        . '</div><div><p class="k">Lugar del trabajo</p><p class="who__n who__n--sm">' . cot_h($place !== '' ? $place : '—') . '</p>'
        . ($q['equipment'] !== '' ? '<p class="who__m">' . cot_h($q['equipment']) . '</p>' : '')
        . '</div></div></div>';

    $thead = '<div class="blk thead" data-block="thead"><span class="c-n">N°</span><span class="c-d">Descripción</span><span class="c-q">Cant.</span><span class="c-p">Valor unit.</span><span class="c-t">Total</span></div>';

    $totals = '<div class="blk totals" data-block="totals"><div class="sums">'
        . '<div class="sum"><span>Neto</span><b>' . cot_h(cot_clp((int)$q['neto'])) . '</b></div>'
        . $disc
        . $ivaRow
        . '<div class="sum sum--total"><span>Total</span><b>' . cot_h(cot_clp((int)$q['total'])) . '</b></div>'
        . '</div></div>';

    $sign = '<div class="blk sign" data-block="sign"><div><span></span><p>Acepta conforme</p><p class="sign__n">' . cot_h($q['client']['name'] !== '' ? $q['client']['name'] : 'Cliente') . '</p></div>'
        . '<div><span></span><p>Por ' . cot_h($q['brand']) . '</p><p class="sign__n">' . cot_h($q['partner']) . '</p></div></div>';

    return '<!DOCTYPE html><html lang="es-CL"><head><meta charset="utf-8"><title>' . $number . '</title><style>
@page{size:A4;margin:0}
*{box-sizing:border-box;margin:0;padding:0}
html,body{background:#fff;color:#111315;-webkit-print-color-adjust:exact;print-color-adjust:exact}
body{font-family:Arial,Helvetica,sans-serif;font-size:11px;line-height:1.35}
.measure{position:absolute;left:-12000px;top:0;width:186mm;visibility:hidden}
.sheet{width:210mm;height:296.2mm;overflow:hidden;background:#fff;position:relative;display:flex;flex-direction:column;page-break-after:always;break-after:page}
.sheet:last-child{page-break-after:auto;break-after:auto}
.top{display:flex;justify-content:space-between;align-items:center;gap:8mm;padding:7mm 12mm 5mm;border-bottom:2px solid #0E3A5D;flex:0 0 auto}
.top--cont{padding-top:6mm;padding-bottom:4mm}
.brandbox,.allybox{display:flex;align-items:center;gap:3mm;min-width:0}
.allybox{justify-content:flex-end;text-align:right}
.logo{width:16mm;height:16mm;object-fit:contain;flex:none}
.logo--sm{width:11mm;height:11mm}
.allylogo{width:16mm;height:16mm;object-fit:contain;flex:none}
.allylogo--sm{width:12mm;height:12mm}
.eyebrow{font-size:8px;letter-spacing:.12em;text-transform:uppercase;color:#0E3A5D;font-weight:700}
.brandname{font-size:15px;font-weight:700;color:#0E3A5D;letter-spacing:-.02em;line-height:1.15}
.allyname{font-size:11px;font-weight:700;color:#111315;line-height:1.2}
.brandmeta{font-size:9px;color:#4a5056;margin-top:1px}
.body{flex:1 1 auto;min-height:0;padding:5mm 12mm 3mm;overflow:hidden}
.foot{flex:0 0 auto;display:flex;justify-content:space-between;gap:4mm;padding:3mm 12mm 5mm;border-top:1px solid #DCDCD8;font-size:8.5px;color:#4a5056}
.titleline{display:flex;justify-content:space-between;gap:6mm;align-items:flex-start;margin-bottom:3.5mm}
h1{font-size:16px;line-height:1.15;color:#111315;font-weight:700}
.svc{font-size:11px;color:#0E3A5D;margin-top:1mm;font-weight:700}
.docmeta{text-align:right;flex:none}
.num{font-family:Consolas,"Courier New",monospace;font-size:12px;font-weight:700;color:#0E3A5D}
.who{display:flex;gap:6mm;border:1px solid #DCDCD8;padding:2.6mm 3.2mm;margin-bottom:3.2mm}
.who>div{flex:1;min-width:0}
.k{font-size:8px;letter-spacing:.1em;text-transform:uppercase;color:#0E3A5D;font-weight:700;margin-bottom:1mm}
.who__n{font-size:12.5px;font-weight:700;line-height:1.25;overflow-wrap:anywhere}
.who__n--sm{font-size:11.5px;font-weight:600}
.who__m{font-size:10px;color:#4a5056;margin-top:.6mm;overflow-wrap:anywhere}
.thead,.row{display:grid;grid-template-columns:9mm 1fr 14mm 24mm 24mm;gap:2mm;align-items:start}
.thead{background:#0E3A5D;color:#fff;font-size:8.5px;letter-spacing:.04em;text-transform:uppercase;padding:1.6mm 2mm;font-weight:700}
.row{padding:1.7mm 2mm;border-bottom:1px solid #E6E6E2;break-inside:avoid}
.row:nth-child(even){background:#F7F7F5}
.c-n,.c-q,.c-p,.c-t{font-variant-numeric:tabular-nums}
.c-q,.c-p,.c-t,.thead .c-q,.thead .c-p,.thead .c-t{text-align:right;white-space:nowrap}
.c-d{min-width:0}
.c-d b{display:block;font-weight:700;overflow-wrap:anywhere;word-break:break-word}
.det{display:block;color:#4a5056;font-size:10px;margin-top:.4mm;overflow-wrap:anywhere;word-break:break-word}
.totals{display:flex;justify-content:flex-end;margin-top:3mm}
.sums{width:72mm;border:1px solid #DCDCD8}
.sum{display:flex;justify-content:space-between;gap:4mm;padding:1.5mm 2.4mm;border-bottom:1px solid #E6E6E2}
.sum b{font-variant-numeric:tabular-nums;white-space:nowrap}
.sum--total{background:#0E3A5D;color:#fff;border:0;font-size:13px;font-weight:700;padding:2.2mm 2.4mm}
.note{margin-top:2.4mm;break-inside:avoid}
.note p{overflow-wrap:anywhere;word-break:break-word}
.sign{display:flex;justify-content:space-between;gap:12mm;margin-top:6mm;break-inside:avoid}
.sign>div{width:72mm;text-align:center}
.sign span{display:block;height:12mm;border-bottom:1px solid #111315;margin-bottom:1.4mm}
.sign p{font-size:9px;color:#4a5056}
.sign__n{font-weight:700;color:#111315!important;margin-top:.4mm;overflow-wrap:anywhere}
@media screen{body{background:#d8d8d4;padding:10px 0}.sheet{margin:0 auto 10px}}
@media print{body{background:#fff;padding:0}.sheet{margin:0!important;transform:none!important}}
</style></head><body>
<div class="measure" id="measure">' . $intro . $thead . $rows . $totals . $blocks . $sign . '</div>
<div id="pages"></div>
<template id="sheet-first"><article class="sheet">' . $head . '<div class="body"></div>' . $foot . '</article></template>
<template id="sheet-next"><article class="sheet">' . $headCont . '<div class="body"></div>' . $foot . '</article></template>
<script>
(function(){
  var measure = document.getElementById("measure");
  var pages = document.getElementById("pages");
  var firstTpl = document.getElementById("sheet-first");
  var nextTpl = document.getElementById("sheet-next");
  var nodes = Array.prototype.slice.call(measure.children);
  var thead = measure.querySelector("[data-block=thead]");

  function make(first){
    var node = (first ? firstTpl : nextTpl).content.firstElementChild.cloneNode(true);
    pages.appendChild(node);
    return node;
  }
  function fits(body){
    return body.scrollHeight <= body.clientHeight + 1;
  }
  function clone(el){ return el.cloneNode(true); }

  var sheet = make(true);
  var body = sheet.querySelector(".body");
  var i = 0;
  while (i < nodes.length) {
    var el = nodes[i];
    var kind = el.getAttribute("data-block");
    if (kind === "row" && !body.querySelector("[data-block=thead]") && thead) {
      body.appendChild(clone(thead));
    }
    var copy = clone(el);
    body.appendChild(copy);
    var minKeep = kind === "row" ? 2 : 1;
    if (!fits(body) && body.children.length > minKeep) {
      body.removeChild(copy);
      var last = body.lastElementChild;
      if (last && last.getAttribute("data-block") === "thead") body.removeChild(last);
      sheet = make(false);
      body = sheet.querySelector(".body");
      continue;
    }
    i++;
  }

  var sheets = pages.querySelectorAll(".sheet");
  var total = sheets.length;
  sheets.forEach(function(s, idx){
    var pg = s.querySelector(".pg");
    if (pg) pg.textContent = "Página " + (idx + 1) + " de " + total;
  });
  measure.remove();
  document.documentElement.setAttribute("data-pages", String(total));
  if (window.matchMedia("screen").matches) {
    var first = pages.querySelector(".sheet");
    var scale = first ? Math.min(1, (document.documentElement.clientWidth - 16) / first.offsetWidth) : 1;
    pages.querySelectorAll(".sheet").forEach(function(s){
      s.style.transformOrigin = "top center";
      s.style.transform = "scale(" + scale + ")";
      s.style.marginBottom = (12 - s.offsetHeight * (1 - scale)) + "px";
    });
  }
  document.documentElement.setAttribute("data-ready", "1");
})();
</script>
</body></html>';
}
