<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once dirname(__DIR__) . '/includes/config.php';
require_once __DIR__ . '/store.php';

cotizador_require_page();
$csrf = cotizador_csrf();
$next = cotizador_next_number();
$keyReady = trim((string)(cotizador_config()['api2pdf_key'] ?? '')) !== '';
?>
<!DOCTYPE html>
<html lang="es-CL">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow">
  <title>Cotizador | Climatización RM</title>
  <link rel="icon" href="/favicon.ico" sizes="48x48">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&family=Space+Grotesk:wght@500;700&display=swap">
  <link rel="stylesheet" href="/assets/css/cotizador.css?v=1">
</head>
<body class="app" data-csrf="<?= e($csrf) ?>" data-next="<?= e($next) ?>" data-key="<?= $keyReady ? '1' : '0' ?>">
  <header class="bar">
    <div class="bar__brand">
      <img src="/assets/img/climatizacion-rm-isotipo.webp" width="32" height="32" alt="">
      <div>
        <p>Climatización RM</p>
        <span>Cotizador interno</span>
      </div>
    </div>
    <div class="bar__ally">
      <img src="/assets/img/boreal-integrales-spa-logo.png" width="36" height="36" alt="Logo de Boreal Integrales SpA">
      <span>Ejecuta<br><b>Boreal Integrales SpA</b></span>
    </div>
    <a class="bar__out" href="/cotizador/logout">Salir</a>
  </header>

  <main class="shell">
    <form class="form" id="quote-form">
      <div class="form__head">
        <h1>Nueva cotización</h1>
        <p class="mono" id="quote-number"><?= e($next) ?></p>
      </div>

      <?php if (!$keyReady): ?>
        <p class="banner">La clave de API2PDF todavía no está cargada. Puedes armar la cotización, revisar el encuadre e imprimirla. Cuando pegues la clave en <span class="mono">includes/config.local.php</span>, el botón generará el PDF.</p>
      <?php endif; ?>

      <fieldset>
        <legend>Documento</legend>
        <div class="grid2">
          <label>Tipo de servicio
            <select name="service" id="service">
              <option value="instalacion">Instalación de split inverter</option>
              <option value="mantencion">Mantención preventiva profunda</option>
              <option value="reparacion">Reparación y carga de gas</option>
              <option value="comercial">Climatización comercial</option>
              <option value="libre">Presupuesto libre</option>
            </select>
          </label>
          <label>Fecha
            <input type="date" name="date" id="date">
          </label>
          <label class="span2">Título
            <input type="text" name="title" id="title" maxlength="80" value="Cotización técnica">
          </label>
        </div>
      </fieldset>

      <fieldset>
        <legend>Cliente</legend>
        <div class="grid2">
          <label class="span2">Nombre o razón social
            <input type="text" name="name" id="name" maxlength="80" required>
          </label>
          <label>RUT
            <input type="text" name="rut" id="rut" maxlength="16">
          </label>
          <label>Teléfono
            <input type="tel" name="phone" id="phone" maxlength="24">
          </label>
          <label>Correo
            <input type="email" name="email" id="email" maxlength="80">
          </label>
          <label>Comuna
            <select name="comuna" id="comuna">
              <option value="">Selecciona</option>
              <?php foreach ($COMUNAS as $c): ?>
                <option><?= e($c['name']) ?></option>
              <?php endforeach; ?>
              <option>Otra comuna RM</option>
            </select>
          </label>
          <label class="span2">Dirección
            <input type="text" name="address" id="address" maxlength="120">
          </label>
          <label class="span2">Equipo o referencia
            <input type="text" name="equipment" id="equipment" maxlength="140" placeholder="Marca, capacidad, ubicación del equipo">
          </label>
        </div>
      </fieldset>

      <fieldset>
        <legend>Partidas</legend>
        <div class="items" id="items"></div>
        <div class="rowbtns">
          <button type="button" class="ghost" id="add-item">Agregar partida</button>
          <button type="button" class="ghost" id="fill-items">Cargar partidas del servicio</button>
        </div>
      </fieldset>

      <fieldset>
        <legend>Valores</legend>
        <div class="grid2">
          <label>Descuento
            <input type="text" name="discount" id="discount" inputmode="numeric" value="0">
          </label>
          <label>Nombre del descuento
            <input type="text" name="discountLabel" id="discountLabel" maxlength="32" value="Descuento">
          </label>
          <label class="check"><input type="checkbox" name="includeIva" id="includeIva" checked> Agregar IVA 19%</label>
          <label class="check"><input type="checkbox" name="pricesIncludeIva" id="pricesIncludeIva"> Los valores ingresados ya incluyen IVA</label>
        </div>
        <dl class="totals" id="live-totals"></dl>
      </fieldset>

      <fieldset>
        <legend>Condiciones</legend>
        <label>Alcance
          <textarea name="scope" id="scope" rows="3" maxlength="600"></textarea>
        </label>
        <label>Condición de pago
          <textarea name="payment" id="payment" rows="2" maxlength="280">50% al aceptar la cotización y 50% al terminar la puesta en marcha.</textarea>
        </label>
        <label>Garantía
          <textarea name="warranty" id="warranty" rows="3" maxlength="420">La instalación incluye garantía escrita de <?= (int)$SITE['garantia_meses'] ?> meses sobre la mano de obra y las uniones. La garantía del equipo la otorga el fabricante o el distribuidor. No cubre daños por mal uso, variaciones de voltaje ni intervenciones de terceros.</textarea>
        </label>
        <label>No incluye
          <textarea name="exclusions" id="exclusions" rows="2" maxlength="360">Obras civiles, pintura, andamios, permisos de administración y trabajos eléctricos fuera del alcance descrito se cotizan aparte.</textarea>
        </label>
        <label>Observaciones
          <textarea name="notes" id="notes" rows="2" maxlength="280"></textarea>
        </label>
        <label>Validez en días
          <input type="number" name="validity" id="validity" min="1" max="30" value="10">
        </label>
      </fieldset>

      <p class="err" id="form-error" role="alert" hidden></p>
      <div class="actions">
        <button type="button" class="ghost" id="btn-preview">Actualizar vista</button>
        <button type="button" class="ghost" id="btn-print">Imprimir vista</button>
        <button type="submit" class="cta" id="btn-pdf">Generar PDF</button>
      </div>
    </form>

    <aside class="preview">
      <div class="preview__bar">
        <p>Vista A4</p>
        <span class="mono" id="page-count">—</span>
      </div>
      <iframe id="preview" title="Vista previa de la cotización"></iframe>
    </aside>
  </main>

  <section class="hist">
    <h2>Cotizaciones emitidas</h2>
    <div id="history" class="hist__list"><p class="muted">Cargando historial…</p></div>
  </section>

  <dialog id="pdf-dialog">
    <p class="login__k" id="pdf-kicker">Documento listo</p>
    <h2 id="pdf-title">Cotización generada</h2>
    <p id="pdf-msg"></p>
    <a class="cta" id="pdf-open" href="#" target="_blank" rel="noopener">Abrir PDF</a>
    <button type="button" class="ghost" id="pdf-close">Cerrar</button>
  </dialog>

  <script src="/assets/js/cotizador.js?v=1" defer></script>
</body>
</html>
