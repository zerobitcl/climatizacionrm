/* Climatización RM — JS mínimo: calculadora BTU y envío del formulario a WhatsApp. */
(() => {
  'use strict';

  // Misma base que la tabla de la home (600 BTU/m²) y mismos factores.
  const BTU_M2 = 600;
  const FACTOR = { sombra: 0.9, normal: 1, poniente: 1.2 };
  const LABEL = { sombra: 'sombra', normal: 'orientación normal', poniente: 'sol de tarde poniente' };
  const TIERS = [9000, 12000, 18000, 24000];
  const fmt = n => String(n).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  const waLink = (num, msg) => `https://wa.me/${num}?text=${encodeURIComponent(msg)}`;

  const calc = document.querySelector('[data-calc]');
  if (calc) {
    const range = calc.querySelector('#c-m2');
    const num = calc.querySelector('#c-m2-num');
    const out = calc.querySelector('#c-m2-out');
    const comuna = calc.querySelector('#c-comuna');
    const btuEl = calc.querySelector('[data-btu]');
    const note = calc.querySelector('[data-note]');
    const link = calc.querySelector('[data-wa-link]');

    const update = () => {
      const m2 = Math.max(6, Math.min(200, parseInt(num.value, 10) || 6));
      const o = calc.querySelector('input[name=orient]:checked').value;
      const load = m2 * BTU_M2 * FACTOR[o];
      const tier = TIERS.find(t => load <= t); // undefined si supera 24.000
      out.textContent = m2;
      range.value = Math.min(m2, +range.max);

      let msg;
      if (tier) {
        btuEl.textContent = fmt(tier);
        note.textContent = `Split Muro Inverter frío/calor para ${m2} m² con ${LABEL[o]}.`;
        msg = `Hola Climatización RM, calculé en la web: ${m2} m², ${LABEL[o]}, comuna ${comuna.value}. Capacidad recomendada: ${fmt(tier)} BTU. Quiero cotizar.`;
      } else {
        btuEl.textContent = '24.000+';
        note.textContent = `Sobre 24.000 BTU conviene evaluar dos equipos o ductos. Lo vemos contigo.`;
        msg = `Hola Climatización RM, calculé en la web: ${m2} m², ${LABEL[o]}, comuna ${comuna.value}. Supera 24.000 BTU, necesito evaluación (2 equipos o ductos).`;
      }
      link.href = waLink(calc.dataset.wa, msg);
    };

    range.addEventListener('input', () => { num.value = range.value; update(); });
    num.addEventListener('input', update);
    calc.addEventListener('change', update);
    update();
  }

  // Landing /santiago: el selector reescribe titular, llegada y WhatsApp.
  // Los textos viven en data-* de cada <option> (una sola fuente, la del PHP).
  const camp = document.querySelector('[data-camp]');
  const campComuna = document.getElementById('camp-comuna');
  const campServ = document.getElementById('camp-serv');
  if (camp && campComuna && campServ) {
    const h1 = document.getElementById('camp-h1');
    const lead = document.getElementById('camp-lead');
    const eta = document.getElementById('camp-eta');
    const kicker = document.getElementById('camp-kicker');
    const ctas = document.querySelectorAll('[data-cta]');
    const was = document.querySelectorAll('a[data-wa]');
    const formComuna = document.getElementById('f-comuna');
    const formServ = document.getElementById('f-servicio');
    const fill = (t, c) => (t || '').replaceAll('{place}', c.place || '').replaceAll('{reach}', c.reach || '');
    const byFormName = (select, name) => [...select.options].find((o) => (o.dataset.formName || '') === name);

    let lock = false;
    const apply = () => {
      const c = campComuna.selectedOptions[0].dataset;
      const s = campServ.selectedOptions[0].dataset;
      if (h1) h1.textContent = fill(s.h1, c);
      if (lead) lead.textContent = fill(s.lead, c);
      if (eta) eta.textContent = c.eta || '';
      if (kicker) kicker.textContent = c.kicker || '';
      ctas.forEach((el) => { el.textContent = c.ctaText || 'Cotizar por WhatsApp'; });
      const msg = `Hola Climatización RM, vi el anuncio y necesito ${s.ask || 'un servicio de aire acondicionado'} en ${c.where || 'Santiago'}.`;
      const href = `https://wa.me/${camp.dataset.waNum}?text=${encodeURIComponent(msg)}`;
      was.forEach((a) => { a.href = href; });
      if (h1) document.title = `${h1.textContent} | Climatización RM`;
      lock = true;
      if (formComuna) formComuna.value = c.formName || '';
      if (formServ && s.formName) formServ.value = s.formName;
      lock = false;
      try {
        const u = new URL(location.href);
        if (campComuna.value) u.searchParams.set('comuna', campComuna.value);
        else u.searchParams.delete('comuna');
        if (campServ.value) u.searchParams.set('servicio', campServ.value);
        else u.searchParams.delete('servicio');
        history.replaceState(null, '', u);
      } catch (err) { /* el anuncio igual convierte si el history API falla */ }
    };

    campComuna.addEventListener('change', apply);
    campServ.addEventListener('change', apply);
    if (formComuna) formComuna.addEventListener('change', () => {
      if (lock) return;
      const opt = byFormName(campComuna, formComuna.value);
      if (opt) campComuna.value = opt.value;
      apply();
    });
    if (formServ) formServ.addEventListener('change', () => {
      if (lock) return;
      const opt = byFormName(campServ, formServ.value);
      if (opt) campServ.value = opt.value;
      apply();
    });
    apply();
  }

  // Formulario: abre WhatsApp con los datos; sin JS cae al mailto del action.
  const form = document.getElementById('form-cotizar');
  if (form) {
    form.addEventListener('submit', ev => {
      ev.preventDefault();
      const d = new FormData(form);
      const msg = `Hola Climatización RM, soy ${d.get('Nombre')} de ${d.get('Comuna')}. Necesito: ${d.get('Servicio')}. Mi teléfono: ${d.get('Telefono')}.`;
      window.open(waLink(form.dataset.wa, msg), '_blank', 'noopener');
    });
  }
})();
