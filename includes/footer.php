</main>

<footer class="ftr">
  <div class="wrap ftr__in">
    <div>
      <p class="ftr__brand"><?= e($SITE['brand']) ?></p>
      <p>Instalación, mantención y reparación de aire acondicionado en la Región Metropolitana de Santiago.</p>
      <p class="partner partner--ftr">
        <img src="<?= e($PARTNER['logo']) ?>" width="88" height="88" alt="Logo de <?= e($PARTNER['name']) ?>" loading="lazy">
        <span class="mono">Ejecución técnica en terreno<br><b><?= e($PARTNER['name']) ?></b><?php if ($PARTNER['rut'] !== ''): ?><br>RUT <?= e($PARTNER['rut']) ?><?php endif; ?><br>Instalación, mantención y reparación</span>
      </p>
    </div>
    <div>
      <p class="ftr__t">Contacto</p>
      <p><a href="tel:<?= e($SITE['tel']) ?>"><?= e($SITE['tel_display']) ?></a><br>
      <a href="<?= e(wa_url()) ?>" rel="noopener">WhatsApp</a><br>
      <a href="mailto:<?= e($SITE['email']) ?>"><?= e($SITE['email']) ?></a></p>
      <p class="mono"><?= e($SITE['horario_txt']) ?></p>
    </div>
    <div>
      <p class="ftr__t">Comunas</p>
      <ul>
        <?php foreach ($COMUNAS as $slug => $c): if ($c['live']): ?>
          <li><a href="/comunas/<?= e($slug) ?>"><?= e($c['name']) ?></a></li>
        <?php endif; endforeach; ?>
        <li><a href="/#cobertura">Ver toda la cobertura</a></li>
      </ul>
    </div>
  </div>
  <div class="wrap ftr__legal mono">© <?= date('Y') ?> <?= e($SITE['brand']) ?> · <?= e($SITE['domain']) ?> · Servicio ejecutado por <?= e($PARTNER['name']) ?></div>
</footer>

<!-- Solo mobile (CSS). Azul estructural: el naranja queda para el CTA principal -->
<a class="wafloat" href="<?= e(wa_url('Hola Climatización RM, quiero cotizar.')) ?>" rel="noopener" aria-label="Escribir por WhatsApp"><?= icon('wa', 26) ?></a>

<script src="/assets/js/main.js?v=2" defer></script>
</body>
</html>
