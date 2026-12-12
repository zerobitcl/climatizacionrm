<?php
/**
 * Landing de comuna. Para replicar: copiar este archivo, cambiar $slug,
 * completar 'sectores' y 'nota' de esa comuna en config.php y poner 'live' => true.
 */
require_once __DIR__ . '/../includes/config.php';
$slug = 'las-condes';
$c = $COMUNAS[$slug];
$n = $c['name'];

$faqs_local = [
    ['q' => "¿Cuánto demoran en llegar a $n?",
     'a' => "El tiempo de llegada referencial a $n es de {$c['tiempo']} desde el aviso, en horario hábil. Para urgencias de falla total, escríbenos por WhatsApp y priorizamos la visita."],
    ['q' => "¿Necesito permiso del edificio para instalar aire acondicionado en $n?",
     'a' => 'Sí, en la mayoría de los edificios la administración o el comité debe autorizar la ubicación de la condensadora y el paso de cañerías por la fachada. Te ayudamos con un plano simple y fotos para presentar la solicitud.'],
    ['q' => "¿Qué capacidad conviene en un departamento de $n con sol de tarde?",
     'a' => 'En departamentos con fachada poniente conviene subir un escalón: un living de 25 m² pasa de 18.000 a 24.000 BTU por la carga solar. La calculadora de la home hace este ajuste automáticamente.'],
];

$page = [
    'title'       => "Aire acondicionado en $n: instalación y mantención | Climatización RM",
    'description' => "Instalación de split inverter, mantención con hidrolavado de turbina y carga de gas en $n. Llegada en {$c['tiempo']}, cotización cerrada, boleta o factura.",
    'canonical'   => "/comunas/$slug",
    'faqs'        => $faqs_local,
    'crumbs'      => [['Inicio', '/'], ['Cobertura', '/#cobertura'], [$n, "/comunas/$slug"]],
];
include __DIR__ . '/../includes/header.php';
$form_comuna = $slug;
?>

<section class="hero hero--sub">
  <div class="wrap">
    <nav class="crumbs mono" aria-label="Migas de pan">
      <a href="/">Inicio</a> / <a href="/#cobertura">Cobertura</a> / <span aria-current="page"><?= e($n) ?></span>
    </nav>
    <p class="label">SERVICIO TÉCNICO · <?= e(strtoupper($n)) ?> · ZONA <?= e(strtoupper($c['zona'])) ?></p>
    <h1>Instalación y mantención de aire acondicionado en <?= e($n) ?></h1>
    <p class="lead">Split inverter, hidrolavado de turbina y carga de gas R32/R410A en <?= e($n) ?>, con llegada en <span class="mono"><?= e($c['tiempo']) ?></span> y precio cerrado por escrito.</p>
    <p class="partner partner--page">
      <img src="<?= e($PARTNER['logo']) ?>" width="72" height="72" alt="Logo de <?= e($PARTNER['name']) ?>">
      <span class="mono">Ejecución técnica en <?= e($n) ?><br><b><?= e($PARTNER['name']) ?></b></span>
    </p>
    <div class="cta-row">
      <a class="btn btn--cta" href="<?= e(wa_url("Hola Climatización RM, necesito servicio de aire acondicionado en $n.")) ?>" rel="noopener"><?= icon('wa', 18) ?> Cotizar en <?= e($n) ?></a>
      <a class="btn btn--line" href="/#calculadora">Calcular BTU <?= icon('arrow', 18) ?></a>
    </div>
  </div>
</section>

<section class="sec sec--white" aria-labelledby="h-serv">
  <div class="wrap">
    <p class="label">SERVICIOS EN <?= e(strtoupper($n)) ?></p>
    <h2 id="h-serv">Servicios de aire acondicionado disponibles en <?= e($n) ?></h2>
    <div class="grid4">
      <?php foreach ($SERVICIOS as $s): ?>
        <article class="cell">
          <?= icon($s['icon'], 32) ?>
          <p class="tag<?= !empty($s['urgent']) ? ' tag--hot' : '' ?>"><?= e($s['tag']) ?></p>
          <h3><?= e($s['name']) ?></h3>
          <p><?= e($s['desc']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec" aria-labelledby="h-loc">
  <div class="wrap wrap--narrow">
    <p class="label">CONTEXTO LOCAL</p>
    <h2 id="h-loc">Lo que cambia al instalar en <?= e($n) ?></h2>
    <p><?= e($c['nota']) ?></p>
    <?php if ($c['sectores']): ?>
      <h3>Sectores que atendemos</h3>
      <ul class="chips mono">
        <?php foreach ($c['sectores'] as $sec): ?><li><?= e($sec) ?></li><?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</section>

<section class="sec sec--white" aria-labelledby="h-faq">
  <div class="wrap wrap--narrow">
    <p class="label">PREGUNTAS FRECUENTES</p>
    <h2 id="h-faq">Preguntas sobre aire acondicionado en <?= e($n) ?></h2>
    <?= render_faq($faqs_local) ?>
  </div>
</section>

<section class="sec sec--steel" id="cotizar" aria-labelledby="h-cot">
  <div class="wrap close">
    <div>
      <p class="label label--inv">COTIZACIÓN</p>
      <h2 id="h-cot">Cotiza tu equipo en <?= e($n) ?></h2>
      <p class="lead lead--inv">Cotización cerrada, boleta o factura y garantía escrita de <?= (int)$SITE['garantia_meses'] ?> meses.</p>
      <p class="mono close__tel"><a href="tel:<?= e($SITE['tel']) ?>"><?= e($SITE['tel_display']) ?></a> · <?= e($SITE['horario_txt']) ?></p>
    </div>
    <div class="panel"><?php include __DIR__ . '/../includes/quote-form.php'; ?></div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
