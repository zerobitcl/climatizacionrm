<?php
/**
 * Landing de búsqueda (Google Ads). noindex: no compite con la home.
 * ?comuna=maipu&servicio=reparacion calza el titular con el anuncio.
 * "Todas las comunas" no entra al H1: el selector muestra la llegada y el titular nombra el trabajo.
 */
require_once __DIR__ . '/includes/config.php';

function camp_data(array $row, array $map): string {
    $out = '';
    foreach ($map as $key => $attr) {
        if (!array_key_exists($key, $row)) continue;
        $out .= ' data-' . $attr . '="' . e((string)$row[$key]) . '"';
    }
    return $out;
}

$up = static function (string $s): string {
    return function_exists('mb_strtoupper') ? mb_strtoupper($s, 'UTF-8') : $s;
};

$servName = [];
foreach ($SERVICIOS as $s) $servName[$s['id']] = $s['name'];

$locations = [[
    'value'  => '',
    'text'   => 'Santiago — toda la RM',
    'place'  => 'Santiago',
    'reach'  => 'Santiago y toda la Región Metropolitana',
    'where'  => 'Santiago',
    'eta'    => 'Cubrimos la Región Metropolitana, de oriente a poniente. Elige tu comuna y ves el tiempo de llegada.',
    'cta'    => 'Cotizar por WhatsApp',
    'kicker' => 'PRECIO CERRADO · REGIÓN METROPOLITANA',
    'form'   => '',
]];
foreach ($COMUNAS as $slug => $c) {
    $locations[] = [
        'value'  => $slug,
        'text'   => $c['name'] . ' · ' . $c['tiempo'],
        'place'  => $c['name'],
        'reach'  => $c['name'],
        'where'  => $c['name'],
        'eta'    => "Llegada referencial a {$c['name']}: {$c['tiempo']}, en horario hábil. Zona {$c['zona']}.",
        'cta'    => "Cotizar en {$c['name']}",
        'kicker' => 'PRECIO CERRADO · ' . $up($c['name']),
        'form'   => $c['name'],
    ];
}
$locations[] = [
    'value'  => 'otra',
    'text'   => 'Otra comuna de la RM',
    'place'  => 'tu comuna',
    'reach'  => 'tu comuna de la Región Metropolitana',
    'where'  => 'otra comuna de la RM',
    'eta'    => 'Llegamos a toda la Región Metropolitana. Escribe la comuna por WhatsApp y confirmamos el tiempo.',
    'cta'    => 'Cotizar por WhatsApp',
    'kicker' => 'PRECIO CERRADO · REGIÓN METROPOLITANA',
    'form'   => 'Otra comuna RM',
];

$intents = [
    '' => [
        'text' => 'Instalar, mantener o reparar',
        'h1'   => 'Aire acondicionado en {place}, con precio cerrado.',
        'lead' => 'Instalación, mantención o reparación en {reach}. Llegada según la comuna, y el valor queda por escrito antes de la visita.',
        'ask'  => 'un servicio de aire acondicionado',
        'form' => '',
    ],
    'instalacion' => [
        'text' => 'Instalar un split',
        'h1'   => 'Instalación de aire acondicionado en {place}, con precio cerrado.',
        'lead' => 'Split inverter con vacío, prueba de estanqueidad y puesta en marcha en {reach}. Materiales y mano de obra quedan escritos antes de ir.',
        'ask'  => 'instalación de aire acondicionado',
        'form' => $servName['instalacion'],
    ],
    'mantencion' => [
        'text' => 'Mantención del equipo',
        'h1'   => 'Mantención de aire acondicionado en {place}, con hora agendada.',
        'lead' => 'Hidrolavado de turbina, filtros y revisión de presiones en {reach}. El valor se confirma por WhatsApp antes de agendar la visita.',
        'ask'  => 'mantención de aire acondicionado',
        'form' => $servName['mantencion'],
    ],
    'reparacion' => [
        'text' => 'Reparación o carga de gas',
        'h1'   => 'Reparación de aire acondicionado en {place}, con el valor cerrado antes.',
        'lead' => 'Equipo que no enfría, fuga o falla en {reach}. Diagnosticamos con manómetros y cargamos R32 o R410A según la etiqueta del equipo.',
        'ask'  => 'reparación o carga de gas',
        'form' => $servName['reparacion'],
    ],
    'comercial' => [
        'text' => 'Oficina o local',
        'h1'   => 'Aire acondicionado para oficinas en {place}, con factura.',
        'lead' => 'Split, cassette o piso-cielo para local y oficina en {reach}. Cotización con IVA y, si lo necesitas, contrato de mantención.',
        'ask'  => 'climatización de oficina o local',
        'form' => $servName['comercial'],
    ],
];

$locMap = [
    'place' => 'place', 'reach' => 'reach', 'where' => 'where', 'eta' => 'eta',
    'cta' => 'cta-text', 'kicker' => 'kicker', 'form' => 'form-name',
];
$intentMap = ['h1' => 'h1', 'lead' => 'lead', 'ask' => 'ask', 'form' => 'form-name'];

$comuna = preg_replace('/[^a-z0-9-]/', '', strtolower((string)($_GET['comuna'] ?? '')));
$locValues = array_column($locations, 'value');
if (!in_array($comuna, $locValues, true)) $comuna = '';
$servicio = preg_replace('/[^a-z]/', '', strtolower((string)($_GET['servicio'] ?? '')));
if (!isset($intents[$servicio])) $servicio = '';

$loc = $locations[array_search($comuna, $locValues, true)];
$intent = $intents[$servicio];
$fill = static function (string $t) use ($loc): string {
    return str_replace(['{place}', '{reach}'], [$loc['place'], $loc['reach']], $t);
};
$h1 = $fill($intent['h1']);
$lead = $fill($intent['lead']);
$waMsg = "Hola Climatización RM, vi el anuncio y necesito {$intent['ask']} en {$loc['where']}.";

$names = array_column($COMUNAS, 'name');
$lastName = array_pop($names);
$listaComunas = implode(', ', $names) . ' y ' . $lastName;

$faqs = [
    ['q' => '¿Llegan a mi comuna?',
     'a' => "Sí. Trabajamos en toda la Región Metropolitana: $listaComunas. Si la tuya no está en la lista, elige Otra comuna: igual coordinamos la visita y te confirmamos el tiempo por WhatsApp."],
    ['q' => '¿El precio puede cambiar cuando llegan?',
     'a' => 'El valor se cierra por escrito con materiales y mano de obra antes de ir. Si en el sitio aparece algo que no estaba en las fotos —más metros de cañería, un soporte distinto, permiso del edificio— te lo consultamos antes de hacerlo.'],
    ['q' => '¿Atienden si el equipo dejó de enfriar hoy?',
     'a' => 'Escríbenos por WhatsApp en horario hábil con la comuna y una foto de la etiqueta del equipo. Para falla total priorizamos la visita. El tiempo de llegada es el que muestra tu comuna en esta página.'],
    ['q' => '¿Instalan en departamento, con administración de por medio?',
     'a' => 'Sí. En la mayoría de los edificios hay que autorizar la condensadora. Armamos fotos y un esquema simple para presentar la solicitud, y cotizamos soporte, desagüe y metros de cañería para que el precio no se mueva después.'],
];

$form_comuna = $comuna;
$form_servicio = $servicio;

$page = [
    'title'       => $h1 . ' | ' . $SITE['brand'],
    'description' => $lead,
    'canonical'   => '/santiago',
    'robots'      => 'noindex, follow',
    'campaign'    => true,
    'faqs'        => $faqs,
    'preload'     => '/assets/img/instalacion-aire-acondicionado-tecnico-samsung.webp',
    'wa'          => wa_url($waMsg),
    'cta'         => $loc['cta'],
];
include __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="wrap hero__in">
    <div class="hero__txt" data-camp data-wa-num="<?= e($SITE['wa']) ?>">
      <p class="label" id="camp-kicker"><?= e($loc['kicker']) ?></p>
      <h1 id="camp-h1"><?= e($h1) ?></h1>
      <p class="lead" id="camp-lead"><?= e($lead) ?></p>

      <div class="camp-fields">
        <div class="field">
          <label for="camp-comuna">Comuna del equipo</label>
          <select id="camp-comuna" autocomplete="address-level2">
            <?php foreach ($locations as $row): ?>
              <option value="<?= e($row['value']) ?>"<?= $row['value'] === $comuna ? ' selected' : '' ?><?= camp_data($row, $locMap) ?>><?= e($row['text']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label for="camp-serv">Qué necesitas</label>
          <select id="camp-serv">
            <?php foreach ($intents as $id => $row): ?>
              <option value="<?= e($id) ?>"<?= $id === $servicio ? ' selected' : '' ?><?= camp_data($row, $intentMap) ?>><?= e($row['text']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <p class="eta" id="camp-eta" aria-live="polite"><?= e($loc['eta']) ?></p>
      <div class="cta-row">
        <a class="btn btn--cta" data-wa href="<?= e($page['wa']) ?>" rel="noopener"><?= icon('wa', 18) ?> <span data-cta><?= e($loc['cta']) ?></span></a>
        <a class="btn btn--line" href="tel:<?= e($SITE['tel']) ?>"><?= icon('phone', 18) ?> Llamar <?= e($SITE['tel_display']) ?></a>
      </div>
      <dl class="metrics">
        <?php foreach ($METRICAS as $m): ?>
          <div><dt><?= e($m['l']) ?></dt><dd><?= e($m['v']) ?></dd></div>
        <?php endforeach; ?>
      </dl>
    </div>

    <figure class="hero__fig">
      <img src="/assets/img/instalacion-aire-acondicionado-tecnico-samsung.webp" width="640" height="800" fetchpriority="high" decoding="async"
           alt="Técnico de Boreal Integrales SpA trabajando en la condensadora Samsung de un split instalado en un balcón">
      <figcaption class="ficha">
        <p class="ficha__t">REGISTRO DE OBRA</p>
        <dl>
          <dt>Trabajo</dt><dd>Instalación split</dd>
          <dt>Equipo</dt><dd>Samsung</dd>
          <dt>Lugar</dt><dd>Balcón, departamento</dd>
          <dt>Ejecuta</dt><dd>Boreal Integrales</dd>
        </dl>
      </figcaption>
    </figure>
  </div>
</section>

<section class="sec" id="proceso" aria-labelledby="h-proc">
  <div class="wrap">
    <p class="label">CÓMO SE CIERRA EL PRECIO</p>
    <h2 id="h-proc">De la foto al valor por escrito</h2>
    <ol class="steps">
      <li><span class="mono step__n">01</span><h3>Comuna y fotos</h3><p>Dices dónde está el equipo. Si mandas fotos del lugar y de la etiqueta, cotizamos sin visita previa.</p></li>
      <li><span class="mono step__n">02</span><h3>Precio cerrado</h3><p>Materiales, metros de cañería y mano de obra quedan escritos antes de ir. Nada se ejecuta fuera de eso.</p></li>
      <li><span class="mono step__n">03</span><h3>Trabajo en terreno</h3><p><?= e($PARTNER['name']) ?> hace el vacío con bomba y manómetro, la prueba y la puesta en marcha.</p></li>
      <li><span class="mono step__n">04</span><h3>Boleta y garantía</h3><p>Entregamos boleta o factura y garantía escrita de <?= (int)$SITE['garantia_meses'] ?> meses sobre la instalación.</p></li>
    </ol>
  </div>
</section>

<section class="sec sec--white" aria-labelledby="h-trab">
  <div class="wrap">
    <p class="label">OBRAS EN LA REGIÓN METROPOLITANA</p>
    <h2 id="h-trab">El mismo estándar en cualquier comuna</h2>
    <ul class="gal">
      <?php foreach (array_slice($GALERIA, 0, 4) as $g): ?>
        <li>
          <figure>
            <img src="/assets/img/<?= e($g['f']) ?>" width="800" height="600" loading="lazy" decoding="async" alt="<?= e($g['alt']) ?>">
            <figcaption class="mono"><?= e($g['cap']) ?></figcaption>
          </figure>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="sec" aria-labelledby="h-faq">
  <div class="wrap wrap--narrow">
    <p class="label">ANTES DE ESCRIBIR</p>
    <h2 id="h-faq">Lo que conviene saber antes de cotizar</h2>
    <?= render_faq($faqs) ?>
  </div>
</section>

<section class="sec sec--steel" id="cotizar" aria-labelledby="h-cot">
  <div class="wrap close">
    <div>
      <p class="label label--inv">COTIZACIÓN</p>
      <h2 id="h-cot">Pide el precio por escrito</h2>
      <p class="lead lead--inv">Con la comuna y fotos del lugar respondemos en horario hábil. El trabajo lo ejecuta <?= e($PARTNER['name']) ?>.</p>
      <p class="mono close__tel"><a href="tel:<?= e($SITE['tel']) ?>"><?= e($SITE['tel_display']) ?></a> · <?= e($SITE['horario_txt']) ?></p>
    </div>
    <div class="panel"><?php include __DIR__ . '/includes/quote-form.php'; ?></div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
