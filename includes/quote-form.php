<?php /** Formulario de cotización reutilizable. $form_comuna (slug) preselecciona comuna. */
$sel = $form_comuna ?? '';
?>
<form class="qform" id="form-cotizar" action="mailto:<?= e($SITE['email']) ?>" method="post" enctype="text/plain" data-wa="<?= e($SITE['wa']) ?>">
  <div class="field">
    <label for="f-nombre">Nombre</label>
    <input id="f-nombre" name="Nombre" type="text" autocomplete="name" required>
  </div>
  <div class="field">
    <label for="f-comuna">Comuna</label>
    <select id="f-comuna" name="Comuna" required>
      <option value="" disabled <?= $sel === '' ? 'selected' : '' ?>>Selecciona</option>
      <?php foreach ($COMUNAS as $slug => $c): ?>
        <option <?= $slug === $sel ? 'selected' : '' ?>><?= e($c['name']) ?></option>
      <?php endforeach; ?>
      <option <?= ($form_comuna ?? '') === 'otra' ? 'selected' : '' ?>>Otra comuna RM</option>
    </select>
  </div>
  <div class="field">
    <label for="f-servicio">Servicio</label>
    <select id="f-servicio" name="Servicio" required>
      <?php foreach ($SERVICIOS as $s): ?><option <?= ($form_servicio ?? '') === $s['id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="field">
    <label for="f-tel">Teléfono</label>
    <input id="f-tel" name="Telefono" type="tel" inputmode="tel" autocomplete="tel" placeholder="+56 9 …" required>
  </div>
  <button class="btn btn--cta" type="submit">Pedir cotización cerrada <?= icon('arrow', 18) ?></button>
  <p class="qform__note">Se abre WhatsApp con tus datos ya escritos. Respondemos en horario de atención.</p>
</form>
