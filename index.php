<?php
require_once __DIR__ . '/includes/config.php';
$page = [
    'title'       => 'Aire acondicionado en Santiago: instalación, mantención y reparación | Climatización RM',
    'description' => 'Instalación de split inverter, mantención con hidrolavado de turbina y carga de gas R32/R410A en la Región Metropolitana. Cotización cerrada, boleta o factura y garantía escrita.',
    'canonical'   => '/',
    'faqs'        => $FAQS,
    'services'    => true,
    'preload'     => '/assets/img/instalacion-aire-acondicionado-tecnico-samsung.webp', // LCP
];
include __DIR__ . '/includes/header.php';

// Tabla GEO: misma constante (600 BTU/m²) que usa la calculadora en main.js
$tabla = [
    [9000,  15, 16, 12, '0,5 – 0,9', 'Dormitorio, escritorio'],
    [12000, 20, 22, 16, '0,7 – 1,1', 'Dormitorio grande, oficina chica'],
    [18000, 30, 33, 25, '1,1 – 1,7', 'Living-comedor, sala abierta'],
    [24000, 40, 44, 33, '1,5 – 2,3', 'Open space, local comercial'],
];
?>

<!-- 2. HERO -->
<section class="hero">
  <div class="wrap hero__in">
    <div class="hero__txt">
      <p class="label">SERVICIO TÉCNICO RM · SANTIAGO</p>
      <h1>Aire acondicionado en Santiago, instalado con vacío y probado antes de irnos.</h1>
      <p class="lead">Instalamos split inverter, hacemos mantención con hidrolavado de turbina y reparamos con carga de gas R32 o R410A. Precio cerrado por escrito antes de la visita.</p>
      <div class="cta-row">
        <a class="btn btn--cta" href="/#calculadora">Calcular mis BTU <?= icon('arrow', 18) ?></a>
        <a class="btn btn--line" href="<?= e(wa_url('Hola Climatización RM, necesito cotizar un servicio de aire acondicionado.')) ?>" rel="noopener"><?= icon('wa', 18) ?> Escribir por WhatsApp</a>
      </div>
      <dl class="metrics">
        <?php foreach ($METRICAS as $m): ?>
          <div><dt><?= e($m['l']) ?></dt><dd><?= e($m['v']) ?></dd></div>
        <?php endforeach; ?>
      </dl>
    </div>

    <figure class="hero__fig">
      <!-- width/height + aspect-ratio en CSS = cero CLS. Sin lazy: es el LCP. -->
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

<section class="ally" aria-labelledby="h-ally">
  <div class="wrap ally__in">
    <img src="<?= e($PARTNER['logo']) ?>" width="128" height="128" alt="Logo de <?= e($PARTNER['name']) ?>, empresa que ejecuta el servicio técnico" decoding="async">
    <div>
      <p class="label">EJECUCIÓN TÉCNICA</p>
      <h2 id="h-ally">El trabajo en terreno lo hace <?= e($PARTNER['name']) ?></h2>
      <p>Cada instalación, mantención y reparación de Climatización RM la ejecuta el equipo de <?= e($PARTNER['name']) ?>. Es la misma empresa que aparece en el registro de obras: vacío, prueba y puesta en marcha a cargo de quienes van a tu domicilio.</p>
    </div>
  </div>
</section>

<!-- 3. CALCULADORA -->
<section class="sec sec--white" id="calculadora" aria-labelledby="h-calc">
  <div class="wrap">
    <p class="label">HERRAMIENTA · 600 BTU/m² CORREGIDO POR ORIENTACIÓN</p>
    <h2 id="h-calc">Calculadora rápida de BTU para Santiago</h2>
    <div class="calc" data-calc data-wa="<?= e($SITE['wa']) ?>">
      <form class="calc__form" onsubmit="return false">
        <div class="field">
          <label for="c-m2">Superficie del espacio: <output id="c-m2-out" class="mono">20</output> m²</label>
          <input id="c-m2" type="range" min="6" max="60" step="1" value="20">
          <input id="c-m2-num" class="mono" type="number" min="6" max="200" step="1" value="20" inputmode="numeric" aria-label="Superficie en metros cuadrados">
        </div>
        <fieldset class="field seg">
          <legend>Orientación / calor del espacio</legend>
          <label><input type="radio" name="orient" value="sombra"><span>Sombra</span></label>
          <label><input type="radio" name="orient" value="normal" checked><span>Normal</span></label>
          <label><input type="radio" name="orient" value="poniente"><span>Sol tarde poniente</span></label>
        </fieldset>
        <div class="field">
          <label for="c-comuna">Comuna</label>
          <select id="c-comuna">
            <?php foreach ($COMUNAS as $c): ?><option><?= e($c['name']) ?></option><?php endforeach; ?>
            <option>Otra comuna RM</option>
          </select>
        </div>
      </form>
      <div class="calc__out" aria-live="polite">
        <p class="label label--inv">CAPACIDAD RECOMENDADA</p>
        <p class="calc__btu mono"><span data-btu>12.000</span> <small>BTU</small></p>
        <p class="calc__note" data-note>Split Muro Inverter frío/calor para 20 m² con orientación normal.</p>
        <a class="btn btn--cta" data-wa-link href="<?= e(wa_url('Hola Climatización RM, calculé en la web: 20 m², orientación normal, comuna Las Condes. Capacidad recomendada: 12.000 BTU. Quiero cotizar.')) ?>" rel="noopener"><?= icon('wa', 18) ?> Cotizar este equipo por WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<!-- 4. SERVICIOS -->
<section class="sec" id="servicios" aria-labelledby="h-serv">
  <div class="wrap">
    <p class="label">SERVICIOS</p>
    <h2 id="h-serv">Qué hacemos en tu equipo, y cómo</h2>
    <div class="grid4">
      <?php foreach ($SERVICIOS as $s): ?>
        <article class="cell">
          <?= icon($s['icon'], 32) ?>
          <p class="tag<?= !empty($s['urgent']) ? ' tag--hot' : '' ?>"><?= e($s['tag']) ?></p>
          <h3><?= e($s['name']) ?></h3>
          <p><?= e($s['desc']) ?></p>
          <ul>
            <?php foreach ($s['points'] as $pt): ?><li><?= e($pt) ?></li><?php endforeach; ?>
          </ul>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5. TABLA GEO -->
<section class="sec sec--white" id="guia-btu" aria-labelledby="h-guia">
  <div class="wrap">
    <p class="label">GUÍA DE REFERENCIA</p>
    <h2 id="h-guia">Guía de capacidad BTU vs metros cuadrados y consumo eléctrico referencial</h2>
    <p class="lead lead--sm">Valores para cielos de 2,4 m en Santiago, con base de 600 BTU por m². El consumo es el rango típico de un split inverter en operación, no la potencia máxima de placa.</p>
    <div class="tbl" role="region" aria-labelledby="h-guia" tabindex="0">
      <table>
        <caption class="sr">Capacidad de aire acondicionado en BTU según metros cuadrados, orientación y consumo eléctrico</caption>
        <thead>
          <tr><th scope="col">Capacidad</th><th scope="col">Hasta m² (normal)</th><th scope="col">Hasta m² (sombra)</th><th scope="col">Hasta m² (sol poniente)</th><th scope="col">Consumo ref. (kW)</th><th scope="col">Uso típico</th></tr>
        </thead>
        <tbody>
          <?php foreach ($tabla as $r): ?>
            <tr>
              <th scope="row" class="mono"><?= number_format($r[0], 0, ',', '.') ?> BTU</th>
              <td class="mono"><?= $r[1] ?> m²</td><td class="mono"><?= $r[2] ?> m²</td><td class="mono"><?= $r[3] ?> m²</td>
              <td class="mono"><?= $r[4] ?></td><td><?= e($r[5]) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="fine">Factores: sombra ×0,9 · normal ×1,0 · sol de tarde poniente ×1,2. Sobre 40 m² corresponde evaluar dos equipos o unidad por ductos.</p>
  </div>
</section>

<!-- 6. PROCESO -->
<section class="sec" id="proceso" aria-labelledby="h-proc">
  <div class="wrap">
    <p class="label">PROCESO</p>
    <h2 id="h-proc">Cuatro pasos, sin sorpresas en la boleta</h2>
    <ol class="steps">
      <li><span class="mono step__n">01</span><h3>Diagnóstico</h3><p>Revisamos fotos o visitamos el sitio: metros de cañería, altura, desagüe y ubicación de la condensadora.</p></li>
      <li><span class="mono step__n">02</span><h3>Cotización cerrada sin sorpresas</h3><p>Precio final por escrito con materiales y mano de obra. Si aparece algo nuevo, se te consulta antes de ejecutar.</p></li>
      <li><span class="mono step__n">03</span><h3>Instalación con vacío y prueba de estanqueidad</h3><p><?= e($PARTNER['name']) ?> ejecuta el vacío con bomba y manómetro, la prueba de estanqueidad y la puesta en marcha con medición.</p></li>
      <li><span class="mono step__n">04</span><h3>Garantía escrita</h3><p>Entregamos boleta o factura y documento de garantía de <?= (int)$SITE['garantia_meses'] ?> meses sobre la instalación.</p></li>
    </ol>
  </div>
</section>

<!-- Evidencia: obras reales (refuerza el paso 03 y la señal E-E-A-T) -->
<section class="sec sec--white" id="trabajos" aria-labelledby="h-trab">
  <div class="wrap">
    <div class="trab__head">
      <div>
        <p class="label">REGISTRO DE OBRAS</p>
        <h2 id="h-trab">Instalaciones reales, hechas por nuestro equipo técnico</h2>
      </div>
      <p class="partner partner--lg">
        <img src="<?= e($PARTNER['logo']) ?>" width="96" height="96" alt="Logo de <?= e($PARTNER['name']) ?>" loading="lazy">
        <span class="mono">Obras ejecutadas por<br><b><?= e($PARTNER['name']) ?></b></span>
      </p>
    </div>
    <ul class="gal">
      <?php foreach ($GALERIA as $i => $g): ?>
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

<!-- 7. COBERTURA (silo SEO) -->
<section class="sec" id="cobertura" aria-labelledby="h-cob">
  <div class="wrap">
    <p class="label">COBERTURA · REGIÓN METROPOLITANA</p>
    <h2 id="h-cob">Comunas de Santiago donde trabajamos</h2>
    <p class="lead lead--sm">Tiempos de llegada referenciales desde el aviso, en horario hábil.</p>
    <ul class="cov">
      <?php foreach ($COMUNAS as $slug => $c): ?>
        <li>
          <?php if ($c['live']): ?>
            <a href="/comunas/<?= e($slug) ?>"><h3><?= e($c['name']) ?></h3><span class="mono"><?= e($c['zona']) ?> · <?= e($c['tiempo']) ?></span></a>
          <?php else: ?>
            <div><h3><?= e($c['name']) ?></h3><span class="mono"><?= e($c['zona']) ?> · <?= e($c['tiempo']) ?></span></div>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- 8. FAQ -->
<section class="sec sec--white" id="faq" aria-labelledby="h-faq">
  <div class="wrap wrap--narrow">
    <p class="label">PREGUNTAS FRECUENTES</p>
    <h2 id="h-faq">Lo que más nos preguntan antes de contratar</h2>
    <?= render_faq($FAQS) ?>
  </div>
</section>

<!-- 9. CIERRE -->
<section class="sec sec--steel" id="cotizar" aria-labelledby="h-cot">
  <div class="wrap close">
    <div>
      <p class="label label--inv">COTIZACIÓN</p>
      <h2 id="h-cot">Pide tu cotización cerrada</h2>
      <p class="lead lead--inv">Déjanos tus datos o escríbenos directo. Si adjuntas fotos del lugar por WhatsApp, cotizamos el mismo día. El servicio lo ejecuta <?= e($PARTNER['name']) ?>.</p>
      <p class="partner partner--close">
        <img src="<?= e($PARTNER['logo']) ?>" width="72" height="72" alt="Logo de <?= e($PARTNER['name']) ?>" loading="lazy">
        <span class="mono">Ejecución técnica<br><b><?= e($PARTNER['name']) ?></b></span>
      </p>
      <a class="btn btn--line btn--inv" href="<?= e(wa_url('Hola Climatización RM, quiero cotizar.')) ?>" rel="noopener"><?= icon('wa', 18) ?> Ir directo a WhatsApp</a>
      <p class="mono close__tel"><a href="tel:<?= e($SITE['tel']) ?>"><?= e($SITE['tel_display']) ?></a> · <?= e($SITE['horario_txt']) ?></p>
    </div>
    <div class="panel"><?php include __DIR__ . '/includes/quote-form.php'; ?></div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
