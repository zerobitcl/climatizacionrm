(() => {
  'use strict';

  const app = document.body;
  const csrf = app.dataset.csrf;
  const form = document.getElementById('quote-form');
  const itemsEl = document.getElementById('items');
  const preview = document.getElementById('preview');
  const pageCount = document.getElementById('page-count');
  const errEl = document.getElementById('form-error');
  const numberEl = document.getElementById('quote-number');
  const dialog = document.getElementById('pdf-dialog');

  const CATALOG = {
    instalacion: [
      ['Instalación de split muro inverter', 'Mano de obra, soportes y puesta en marcha', '1'],
      ['Kit de instalación estándar', 'Cañería de cobre, aislación y cableado hasta 3 m', '1'],
      ['Metro adicional de instalación', 'Cañería, aislación y cableado sobre el estándar', '1'],
      ['Soporte de condensadora', 'Soporte mural o de piso según el lugar', '1'],
    ],
    mantencion: [
      ['Mantención preventiva profunda', 'Desarme, hidrolavado de turbina, filtros y bandeja', '1'],
      ['Revisión de presiones y drenaje', 'Medición con manómetros y prueba de funcionamiento', '1'],
    ],
    reparacion: [
      ['Visita de diagnóstico', 'Revisión en terreno con manómetros', '1'],
      ['Detección y reparación de fuga', 'Según hallazgo en el circuito', '1'],
      ['Carga de gas refrigerante', 'R32 o R410A según etiqueta del equipo', '1'],
    ],
    comercial: [
      ['Instalación de equipo comercial', 'Split, cassette o piso-cielo', '1'],
      ['Mantención por equipo', 'Limpieza y revisión de funcionamiento', '1'],
    ],
    libre: [
      ['Servicio técnico', '', '1'],
    ],
  };

  const money = (n) => '$' + Math.round(n).toLocaleString('es-CL');

  const parseMoney = (v) => {
    let s = String(v ?? '').replace(/\$/g, '').replace(/\s/g, '');
    if (s.includes(',') && s.includes('.')) s = s.replace(/\./g, '').replace(',', '.');
    else if (s.includes(',')) s = s.replace(',', '.');
    else s = s.replace(/\./g, '');
    const n = Number(s);
    return Number.isFinite(n) ? Math.max(0, Math.round(n)) : 0;
  };

  const today = () => {
    const d = new Date();
    const z = (n) => String(n).padStart(2, '0');
    return d.getFullYear() + '-' + z(d.getMonth() + 1) + '-' + z(d.getDate());
  };

  document.getElementById('date').value = today();

  function addItem(desc = '', detail = '', qty = '1', price = '') {
    const row = document.createElement('div');
    row.className = 'item';
    row.innerHTML = `
      <label>Descripción<input type="text" data-f="desc" maxlength="180"></label>
      <label>Detalle<input type="text" data-f="detail" maxlength="220"></label>
      <div class="item__top">
        <label>Cantidad<input type="text" data-f="qty" inputmode="decimal"></label>
        <label>Valor unitario<input type="text" data-f="price" inputmode="numeric"></label>
        <span></span>
        <button type="button" data-del aria-label="Quitar partida">Quitar</button>
      </div>`;
    row.querySelector('[data-f=desc]').value = desc;
    row.querySelector('[data-f=detail]').value = detail;
    row.querySelector('[data-f=qty]').value = qty;
    row.querySelector('[data-f=price]').value = price;
    row.querySelector('[data-del]').addEventListener('click', () => {
      row.remove();
      if (!itemsEl.children.length) addItem();
      refreshTotals();
      schedulePreview();
    });
    itemsEl.appendChild(row);
  }

  function items() {
    return [...itemsEl.querySelectorAll('.item')].map((row) => ({
      desc: row.querySelector('[data-f=desc]').value.trim(),
      detail: row.querySelector('[data-f=detail]').value.trim(),
      qty: row.querySelector('[data-f=qty]').value.trim() || '1',
      price: row.querySelector('[data-f=price]').value.trim() || '0',
    }));
  }

  function payload() {
    return {
      csrf,
      number: numberEl.textContent.trim(),
      date: document.getElementById('date').value,
      service: document.getElementById('service').value,
      title: document.getElementById('title').value.trim(),
      client: {
        name: document.getElementById('name').value.trim(),
        rut: document.getElementById('rut').value.trim(),
        phone: document.getElementById('phone').value.trim(),
        email: document.getElementById('email').value.trim(),
        address: document.getElementById('address').value.trim(),
        comuna: document.getElementById('comuna').value.trim(),
      },
      equipment: document.getElementById('equipment').value.trim(),
      items: items(),
      scope: document.getElementById('scope').value.trim(),
      payment: document.getElementById('payment').value.trim(),
      warranty: document.getElementById('warranty').value.trim(),
      exclusions: document.getElementById('exclusions').value.trim(),
      notes: document.getElementById('notes').value.trim(),
      validity: document.getElementById('validity').value,
      discount: document.getElementById('discount').value,
      discountLabel: document.getElementById('discountLabel').value.trim(),
      includeIva: document.getElementById('includeIva').checked,
      pricesIncludeIva: document.getElementById('pricesIncludeIva').checked,
    };
  }

  function refreshTotals() {
    const includeIva = document.getElementById('includeIva').checked;
    const pricesIncludeIva = document.getElementById('pricesIncludeIva').checked;
    let subtotal = 0;
    items().forEach((it) => {
      const qty = Math.max(0.01, Number(String(it.qty).replace(',', '.')) || 1);
      subtotal += Math.round(qty * parseMoney(it.price));
    });
    let neto = subtotal;
    let ivaFromGross = 0;
    if (pricesIncludeIva && includeIva) {
      neto = Math.round(subtotal / 1.19);
      ivaFromGross = subtotal - neto;
    }
    const discount = Math.min(parseMoney(document.getElementById('discount').value), neto);
    const netoFinal = Math.max(0, neto - discount);
    const iva = includeIva ? ((pricesIncludeIva && discount === 0) ? ivaFromGross : Math.round(netoFinal * 0.19)) : 0;
    const total = netoFinal + iva;
    const box = document.getElementById('live-totals');
    box.innerHTML = `
      <div><dt>Neto</dt><dd>${money(neto)}</dd></div>
      ${discount ? `<div><dt>Descuento</dt><dd>−${money(discount)}</dd></div><div><dt>Neto resultante</dt><dd>${money(netoFinal)}</dd></div>` : ''}
      <div><dt>${includeIva ? 'IVA 19%' : 'IVA'}</dt><dd>${includeIva ? money(iva) : 'No incluido'}</dd></div>
      <div><dt>Total</dt><dd>${money(total)}</dd></div>`;
  }

  let timer = 0;
  function schedulePreview() {
    clearTimeout(timer);
    timer = setTimeout(renderPreview, 280);
  }

  async function renderPreview() {
    const res = await fetch('/cotizador/preview', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload()),
    });
    if (res.status === 401) {
      location.href = '/cotizador/login';
      return;
    }
    const html = await res.text();
    preview.srcdoc = html;
  }

  preview.addEventListener('load', () => {
    const doc = preview.contentDocument;
    if (!doc) return;
    const n = doc.documentElement.getAttribute('data-pages');
    pageCount.textContent = n ? (n === '1' ? '1 página' : n + ' páginas') : '—';
  });

  function showError(msg) {
    errEl.hidden = !msg;
    errEl.textContent = msg || '';
  }

  document.getElementById('add-item').addEventListener('click', () => { addItem(); refreshTotals(); });
  document.getElementById('fill-items').addEventListener('click', () => {
    itemsEl.innerHTML = '';
    (CATALOG[document.getElementById('service').value] || CATALOG.libre).forEach((r) => addItem(r[0], r[1], r[2], ''));
    refreshTotals();
    schedulePreview();
  });
  document.getElementById('service').addEventListener('change', () => {
    const titles = {
      instalacion: 'Cotización de instalación',
      mantencion: 'Cotización de mantención',
      reparacion: 'Cotización de reparación',
      comercial: 'Cotización comercial',
      libre: 'Cotización técnica',
    };
    document.getElementById('title').value = titles[document.getElementById('service').value] || 'Cotización técnica';
    schedulePreview();
  });

  form.addEventListener('input', () => { refreshTotals(); schedulePreview(); });
  form.addEventListener('change', () => { refreshTotals(); schedulePreview(); });

  document.getElementById('btn-preview').addEventListener('click', renderPreview);
  document.getElementById('btn-print').addEventListener('click', () => {
    const win = preview.contentWindow;
    if (win) win.print();
  });

  form.addEventListener('submit', async (ev) => {
    ev.preventDefault();
    showError('');
    const btn = document.getElementById('btn-pdf');
    btn.disabled = true;
    btn.textContent = 'Generando…';
    try {
      const res = await fetch('/cotizador/generate', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload()),
      });
      if (res.status === 401) {
        location.href = '/cotizador/login';
        return;
      }
      const json = await res.json();
      if (!json.success) {
        showError(json.error || 'No se pudo generar la cotización.');
        return;
      }
      if (json.number) numberEl.textContent = json.number;
      document.getElementById('pdf-title').textContent = json.number || 'Cotización';
      const open = document.getElementById('pdf-open');
      if (json.previewOnly) {
        document.getElementById('pdf-msg').textContent = json.message || 'Puedes imprimir la vista.';
        open.hidden = true;
      } else {
        document.getElementById('pdf-msg').textContent = 'El PDF quedó generado y guardado en el historial.';
        open.hidden = false;
        open.href = json.pdfUrl;
      }
      dialog.showModal();
      loadHistory();
      const hist = await fetch('/cotizador/history').then((r) => r.json());
      if (hist.next) numberEl.textContent = hist.next;
    } catch {
      showError('Error de conexión.');
    } finally {
      btn.disabled = false;
      btn.textContent = 'Generar PDF';
    }
  });

  document.getElementById('pdf-close').addEventListener('click', () => dialog.close());

  function applyPayload(p) {
    if (!p) return;
    numberEl.textContent = p.number || numberEl.textContent;
    document.getElementById('date').value = p.date || today();
    document.getElementById('service').value = p.service || 'instalacion';
    document.getElementById('title').value = p.title || 'Cotización técnica';
    const c = p.client || {};
    document.getElementById('name').value = c.name || '';
    document.getElementById('rut').value = c.rut || '';
    document.getElementById('phone').value = c.phone || '';
    document.getElementById('email').value = c.email || '';
    document.getElementById('address').value = c.address || '';
    document.getElementById('comuna').value = c.comuna || '';
    document.getElementById('equipment').value = p.equipment || '';
    document.getElementById('scope').value = p.scope || '';
    document.getElementById('payment').value = p.payment || '';
    document.getElementById('warranty').value = p.warranty || '';
    document.getElementById('exclusions').value = p.exclusions || '';
    document.getElementById('notes').value = p.notes || '';
    document.getElementById('validity').value = p.validity || 10;
    document.getElementById('discount').value = p.discount || 0;
    document.getElementById('discountLabel').value = p.discountLabel || 'Descuento';
    document.getElementById('includeIva').checked = p.includeIva !== false;
    document.getElementById('pricesIncludeIva').checked = !!p.pricesIncludeIva;
    itemsEl.innerHTML = '';
    (p.items || []).forEach((it) => addItem(it.desc || '', it.detail || '', it.qty || '1', it.price || ''));
    if (!itemsEl.children.length) addItem();
    refreshTotals();
    renderPreview();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  async function loadHistory() {
    const box = document.getElementById('history');
    try {
      const json = await fetch('/cotizador/history').then((r) => r.json());
      const rows = json.quotes || [];
      if (!rows.length) {
        box.innerHTML = '<p class="muted">Todavía no hay cotizaciones emitidas.</p>';
        return;
      }
      box.innerHTML = '';
      rows.forEach((q) => {
        const art = document.createElement('article');
        const when = q.fecha ? new Date(q.fecha).toLocaleString('es-CL') : '';
        art.innerHTML = `<div><p><b></b></p><p class="muted"></p></div><div class="rowbtns"></div>`;
        art.querySelector('b').textContent = (q.id || '') + ' · ' + (q.cliente || '');
        art.querySelector('.muted').textContent = (q.servicio || '') + ' · ' + money(q.total || 0) + ' · ' + when;
        const actions = art.querySelector('.rowbtns');
        const reuse = document.createElement('button');
        reuse.type = 'button';
        reuse.className = 'ghost';
        reuse.textContent = 'Reabrir';
        reuse.addEventListener('click', () => applyPayload(q.payload));
        actions.appendChild(reuse);
        if (q.pdfUrl) {
          const a = document.createElement('a');
          a.href = q.pdfUrl;
          a.target = '_blank';
          a.rel = 'noopener';
          a.textContent = 'Ver PDF';
          actions.appendChild(a);
        }
        box.appendChild(art);
      });
    } catch {
      box.innerHTML = '<p class="muted">No se pudo cargar el historial.</p>';
    }
  }

  addItem();
  document.getElementById('fill-items').click();
  loadHistory();
})();
