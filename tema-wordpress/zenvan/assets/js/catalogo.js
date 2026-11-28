/* ZENVAN Centroamérica — catálogo: filtros animados (GSAP Flip), búsqueda y ficha de producto con galería.
   Los datos de cada producto vienen del JSON #catalogData que está en catalogo.html. */
(() => {
  const dataEl = document.getElementById('catalogData');
  if (!dataEl) return;
  const DATA = JSON.parse(dataEl.textContent);
  const byId = new Map(DATA.products.map(p => [p.id, p]));
  const root = document.documentElement;
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => [...el.querySelectorAll(s)];
  const norm = (s) => s.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().trim();
  const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({'&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;'}[c]));
  const ICON = {
    check: '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>',
    shield: '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>',
    arrow: '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>'
  };

  // =========================================================
  // FILTROS: marca + categoría + búsqueda
  // =========================================================
  const grid = $('#catGrid');
  const cards = $$('.pc', grid);
  const segBtns = $$('.seg-btn');
  const segThumb = $('.seg-thumb');
  const chips = $$('.chip[data-cat]');
  const search = $('#catSearch');
  const countEl = $('#filterCount');
  const emptyEl = $('#catalogEmpty');
  const resetBtns = $$('[data-reset]');
  const state = {brand:'todas', cat:'todos', q:''};
  let revealed = false;

  const matches = (c, s = state) =>
    (s.brand === 'todas' || c.dataset.brand === s.brand) &&
    (s.cat === 'todos' || c.dataset.cat === s.cat) &&
    (!s.q || c.dataset.search.includes(s.q));

  function moveThumb(){
    const b = segBtns.find(x => x.dataset.brand === state.brand);
    if (!b || !segThumb) return;
    segThumb.style.width = b.offsetWidth + 'px';
    segThumb.style.transform = `translateX(${b.offsetLeft - 4}px)`;
  }

  // La primera vez que se filtra, las tarjetas dejan la animación de entrada por scroll
  // (la de los filtros la reemplaza) y quedan visibles
  function revealAll(){
    if (revealed) return;
    revealed = true;
    if (window.ScrollTrigger) ScrollTrigger.getAll().forEach(t => { if (t.trigger && t.trigger.classList && t.trigger.classList.contains('pc')) t.kill(); });
    cards.forEach(c => c.classList.remove('reveal'));
    if (window.gsap) gsap.set(cards, {clearProps:'opacity,transform'});
  }

  function updateControls(){
    segBtns.forEach(b => b.setAttribute('aria-pressed', String(b.dataset.brand === state.brand)));
    chips.forEach(b => {
      const inBrand = cards.some(c => matches(c, {brand:state.brand, cat:b.dataset.cat, q:''}));
      b.hidden = !inBrand;
      b.querySelector('.chip-n').textContent = cards.filter(c => matches(c, {...state, cat:b.dataset.cat})).length;
      b.setAttribute('aria-pressed', String(b.dataset.cat === state.cat));
    });
    moveThumb();
  }

  function filterHash(){ return state.cat !== 'todos' ? state.cat : (state.brand !== 'todas' ? state.brand : ''); }
  const filterURL = () => filterHash() ? '#' + filterHash() : location.pathname + location.search;

  // Si estabas más abajo en la lista, vuelve al inicio de los resultados (justo debajo de la barra de filtros).
  // Sin esto, al quedar pocos equipos la lista se acorta y la página se queda más abajo, mostrando solo el cierre.
  const toolbar = $('.cat-toolbar');
  const statusEl = $('.tb-status');
  const header = $('.site-header');
  function toResultsTop(){
    const stuck = getComputedStyle(toolbar).position === 'sticky';
    const limit = (stuck ? toolbar : header).getBoundingClientRect().bottom + 12;
    const top = statusEl.getBoundingClientRect().top;
    if (top >= limit) return;
    root.style.scrollBehavior = 'auto';     // salto directo: la animación del filtro se ve ya en su lugar
    window.scrollTo(0, window.scrollY + top - limit);
    root.style.scrollBehavior = '';
  }

  function applyFilters(animate){
    updateControls();
    const next = new Set(cards.filter(c => matches(c)));
    const useFlip = animate && !reduceMotion && window.gsap && window.Flip;
    if (animate){ revealAll(); toResultsTop(); }
    if (useFlip){
      // Las tarjetas se quedan en su lugar mientras se animan (solo las que salen flotan) y la altura del
      // catálogo pasa suave de la anterior a la nueva: así lo de abajo nunca salta encima
      const st = Flip.getState(cards);
      const h0 = grid.offsetHeight;
      cards.forEach(c => { c.hidden = !next.has(c); });
      const h1 = grid.offsetHeight;
      // Si crece, el espacio se abre junto con las tarjetas; si se achica, espera a que se acomoden y luego se cierra
      if (h1 >= h0) gsap.fromTo(grid, {height:h0}, {height:h1, duration:.55, ease:'power3.inOut', clearProps:'height', overwrite:true});
      else gsap.fromTo(grid, {height:h0}, {height:h1, duration:.45, ease:'power3.inOut', delay:.5, clearProps:'height', overwrite:true});
      Flip.from(st, {
        duration:.55, ease:'power3.inOut', absoluteOnLeave:true, simple:true, stagger:.012,
        onEnter:(els) => gsap.fromTo(els, {opacity:0, scale:.94}, {opacity:1, scale:1, duration:.45, ease:'power3.out', stagger:.03, delay:.08}),
        onLeave:(els) => gsap.to(els, {opacity:0, scale:.94, duration:.22, ease:'power2.out'}),
        onComplete:() => { if (window.ScrollTrigger) ScrollTrigger.refresh(); }
      });
    } else {
      cards.forEach(c => { c.hidden = !next.has(c); });
    }
    const n = next.size;
    countEl.textContent = n === 1 ? '1 equipo' : `${n} equipos`;
    emptyEl.hidden = n > 0;
    const filtered = state.brand !== 'todas' || state.cat !== 'todos' || !!state.q;
    resetBtns.forEach(b => { if (b.closest('.tb-status')) b.hidden = !filtered; });
    if (animate && !dlg.open) history.replaceState(null, '', filterURL());
  }

  segBtns.forEach(b => b.addEventListener('click', () => {
    state.brand = b.dataset.brand;
    if (!cards.some(c => matches(c, {brand:state.brand, cat:state.cat, q:''}))) state.cat = 'todos';
    applyFilters(true);
  }));
  chips.forEach(b => b.addEventListener('click', () => { state.cat = b.dataset.cat; applyFilters(true); }));
  let searchTimer = 0;
  search.addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => { state.q = norm(search.value); applyFilters(true); }, 160);
  });
  resetBtns.forEach(b => b.addEventListener('click', () => {
    state.brand = 'todas'; state.cat = 'todos'; state.q = ''; search.value = '';
    applyFilters(true);
  }));
  let resizeRaf = 0;
  window.addEventListener('resize', () => { cancelAnimationFrame(resizeRaf); resizeRaf = requestAnimationFrame(moveThumb); });
  if (document.fonts) document.fonts.ready.then(moveThumb);
  // Precarga las fotos de todas las tarjetas cuando el navegador queda libre, para que al filtrar ya estén listas
  window.addEventListener('load', () => {
    const idle = window.requestIdleCallback || ((fn) => setTimeout(fn, 1500));
    idle(() => cards.forEach(c => { const img = c.querySelector('img'); if (img) img.loading = 'eager'; }));
  });

  // =========================================================
  // FICHA DE PRODUCTO (ventana) con galería
  // =========================================================
  const dlg = $('#productDialog');
  const body = $('.pd-body', dlg);
  const info = $('.pd-info', dlg);
  const track = $('.pd-track', dlg);
  const thumbs = $('.pd-thumbs', dlg);
  const counter = $('.pd-counter', dlg);
  const prevBtn = $('.pd-prev', dlg);
  const nextBtn = $('.pd-next', dlg);
  let current = null, index = 0, lastFocus = null, closeTimer = 0, pushed = false;

  function visibleOrder(){
    const list = cards.filter(c => !c.hidden).map(c => c.id);
    return list.length ? list : cards.map(c => c.id);
  }

  function fill(p){
    current = p; index = 0;
    const n = p.gallery.length;
    $('#pdTitle', dlg).textContent = p.name;
    $('.pd-meta', dlg).innerHTML =
      `<span class="pc-brand pc-brand--${p.brandKey}">${esc(p.brand)}</span><span>${esc(p.cat)}</span><span aria-hidden="true">·</span><span>Equipo nuevo</span>` +
      (p.rent ? '<span class="pd-rent">Venta y renta</span>' : '');
    $('.pd-desc', dlg).textContent = p.desc;

    const secs = [];
    if (p.specs.length) secs.push(`<section class="pd-sec"><h3>Especificaciones</h3><dl class="pd-specs">${p.specs.map(([k, v]) => `<div><dt>${esc(k)}</dt><dd>${esc(v)}</dd></div>`).join('')}</dl></section>`);
    if (p.features.length) secs.push(`<section class="pd-sec"><h3>Características</h3><ul class="pd-feats">${p.features.map(f => `<li>${ICON.check}<span>${esc(f)}</span></li>`).join('')}</ul></section>`);
    if (p.warranty) secs.push(`<section class="pd-sec pd-warranty">${ICON.shield}<div><h3>Garantía</h3><p>${esc(DATA.warranty)}</p></div></section>`);
    if (p.pdf) secs.push(`<section class="pd-sec"><h3>Documentos</h3><a class="pd-doc" href="${p.pdf}" target="_blank" rel="noopener"><span class="pd-doc-ic">PDF</span><span><strong>Ficha técnica ${esc(p.name)}</strong><small>Abrir en una pestaña nueva · ${esc(p.pdfSize)}</small></span>${ICON.arrow}</a></section>`);
    if (!p.specs.length && !p.features.length) secs.push(`<p class="pd-ask">¿Necesitas la ficha técnica completa de este equipo? Pídela a un asesor por WhatsApp y te la enviamos.</p>`);
    $('.pd-details', dlg).innerHTML = secs.join('');

    const msg = encodeURIComponent(`Hola, quiero cotizar: ${p.name} (${p.brand}). Lo vi en su catálogo: ${DATA.catalogUrl || DATA.site + '/catalogo.html'}#${p.id}`);
    $('.pd-wa', dlg).href = `https://wa.me/${DATA.whatsapp}?text=${msg}`;
    $('.pd-note', dlg).textContent = p.note || DATA.note || 'Imágenes y especificaciones referenciales; pueden variar según el modelo y la configuración.';

    // Galería
    track.innerHTML = p.gallery.map((src, i) =>
      `<figure class="pd-slide" role="group" aria-roledescription="imagen" aria-label="${i + 1} de ${n}"><img src="${src}" alt="${esc(p.name)} — imagen ${i + 1} de ${n}" width="1080" height="810" decoding="async"${i ? '' : ' fetchpriority="high"'}></figure>`).join('');
    thumbs.innerHTML = n > 1 ? p.gallery.map((src, i) =>
      `<button class="pd-thumb" type="button" data-i="${i}" aria-label="Ver imagen ${i + 1} de ${n}"><img src="${src}" alt="" width="1080" height="810" loading="lazy" decoding="async"></button>`).join('') : '';
    dlg.classList.toggle('pd--single', n < 2);
    setIndex(0, {instant:true});

    // Anterior / siguiente equipo (según los filtros actuales)
    const order = visibleOrder(), at = order.indexOf(p.id);
    [['prev', order[at - 1]], ['next', order[at + 1]]].forEach(([dir, id]) => {
      const b = $(`.pd-pg[data-go="${dir}"]`, dlg);
      b.disabled = !id;
      b.dataset.target = id || '';
      $('strong', b).textContent = id ? byId.get(id).name : '';
    });
    info.scrollTop = 0; body.scrollTop = 0;
  }

  // Galería: las imágenes se funden entre sí y avanzan solas, despacio (cada 7 s).
  // Se pausa con el ratón encima o con el foco del teclado dentro; flechas, miniaturas y deslizar siguen funcionando.
  const AUTO_MS = 7000;
  const gallery = $('.pd-gallery', dlg);
  const viewer = $('.pd-viewer', dlg);
  const bar = $('.pd-progress span', dlg);
  let autoAnim = null, hovering = false, focusing = false;

  function setIndex(i, {instant = false, manual = false} = {}){
    const n = current.gallery.length;
    if (typeof zoomOut === 'function') zoomOut();
    index = (i + n) % n;
    track.style.setProperty('--pd-fade', instant ? '0s' : (manual ? '.6s' : '1.8s'));
    $$('.pd-slide', track).forEach((s, k) => {
      s.classList.toggle('is-active', k === index);
      s.setAttribute('aria-hidden', String(k !== index));
    });
    counter.textContent = `${index + 1} / ${n}`;
    $$('.pd-thumb', thumbs).forEach((t, k) => t.setAttribute('aria-current', String(k === index)));
    const active = thumbs.children[index];
    if (active) thumbs.scrollTo({left:active.offsetLeft - thumbs.clientWidth / 2 + active.offsetWidth / 2, behavior:reduceMotion ? 'auto' : 'smooth'});
  }

  const paused = () => hovering || focusing || document.hidden;
  function stopAuto(){ if (autoAnim){ autoAnim.cancel(); autoAnim = null; } }
  function startAuto(){
    stopAuto();
    if (reduceMotion || !current || current.gallery.length < 2 || !dlg.open || !bar.animate) return;
    autoAnim = bar.animate([{transform:'scaleX(0)'}, {transform:'scaleX(1)'}], {duration:AUTO_MS, easing:'linear', fill:'forwards'});
    autoAnim.onfinish = () => { setIndex(index + 1); startAuto(); };
    if (paused()) autoAnim.pause();
  }
  function syncAuto(){ if (autoAnim) paused() ? autoAnim.pause() : autoAnim.play(); }
  function go(i){ if (!current) return; setIndex(i, {manual:true}); startAuto(); }

  viewer.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse'){ hovering = true; syncAuto(); } });
  viewer.addEventListener('pointerleave', (e) => { if (e.pointerType === 'mouse'){ hovering = false; syncAuto(); } });
  gallery.addEventListener('focusin', (e) => { focusing = e.target.matches(':focus-visible'); syncAuto(); });
  gallery.addEventListener('focusout', () => { focusing = false; syncAuto(); });
  document.addEventListener('visibilitychange', syncAuto);

  // ---- Zoom (lupa): clic para acercar donde apuntas, mover el ratón para recorrer la foto, clic otra vez para alejar.
  // En celular: doble toque para acercar y arrastrar con el dedo para recorrer.
  const ZOOM = 2.2;
  const hint = $('.pd-zoom-hint span', dlg);
  const touchUI = window.matchMedia('(hover: none)').matches;
  let zoomed = null, drag = null, swipe = null, lastTap = null;
  const clamp = (v) => Math.max(0, Math.min(100, v));
  const activeSlide = () => $$('.pd-slide', track)[index];

  function setHint(){ hint.textContent = zoomed ? (touchUI ? 'Toca dos veces para alejar' : 'Clic para alejar') : (touchUI ? 'Toca dos veces para acercar' : 'Clic para acercar'); }
  function originAt(slide, x, y){
    const r = viewer.getBoundingClientRect();
    slide.style.transformOrigin = `${clamp((x - r.left) / r.width * 100)}% ${clamp((y - r.top) / r.height * 100)}%`;
  }
  function zoomIn(x, y){
    const s = activeSlide(); if (!s) return;
    originAt(s, x, y);
    s.classList.add('is-zoomed'); viewer.classList.add('is-zoomed');
    zoomed = s; stopAuto(); setHint();
  }
  function zoomOut(){
    if (!zoomed) return;
    zoomed.classList.remove('is-zoomed'); viewer.classList.remove('is-zoomed');
    zoomed = null; setHint();
    if (dlg.open) startAuto();
  }
  setHint();

  track.addEventListener('pointerdown', (e) => {
    if (e.pointerType === 'mouse') return;
    swipe = {x:e.clientX, y:e.clientY, t:performance.now()};
    if (zoomed){
      const [ox, oy] = zoomed.style.transformOrigin.split(' ').map(parseFloat);
      drag = {x:e.clientX, y:e.clientY, ox, oy};
      track.setPointerCapture(e.pointerId);
    }
  }, {passive:true});
  track.addEventListener('pointermove', (e) => {
    if (!zoomed) return;
    if (e.pointerType === 'mouse'){ originAt(zoomed, e.clientX, e.clientY); return; }
    if (!drag) return;
    // La foto sigue al dedo: el origen se mueve en sentido contrario al arrastre
    const r = viewer.getBoundingClientRect();
    zoomed.style.transformOrigin = `${clamp(drag.ox - (e.clientX - drag.x) / r.width * 100 / (ZOOM - 1))}% ${clamp(drag.oy - (e.clientY - drag.y) / r.height * 100 / (ZOOM - 1))}%`;
  });
  track.addEventListener('pointerup', (e) => {
    if (e.pointerType === 'mouse'){
      if (e.button === 0) zoomed ? zoomOut() : zoomIn(e.clientX, e.clientY);
      return;
    }
    drag = null;
    if (!swipe) return;
    const dx = e.clientX - swipe.x, dy = e.clientY - swipe.y, dt = performance.now() - swipe.t;
    swipe = null;
    const isTap = Math.abs(dx) < 10 && Math.abs(dy) < 10;
    if (isTap){
      const now = performance.now();
      if (lastTap && now - lastTap.t < 320 && Math.hypot(e.clientX - lastTap.x, e.clientY - lastTap.y) < 30){
        lastTap = null; zoomed ? zoomOut() : zoomIn(e.clientX, e.clientY);
      } else lastTap = {t:now, x:e.clientX, y:e.clientY};
      return;
    }
    // Deslizar (umbral de 40 px o un gesto rápido) cambia de foto, salvo con la foto acercada
    if (!zoomed && Math.abs(dx) > Math.abs(dy) * 1.3 && (Math.abs(dx) > 40 || Math.abs(dx) / dt > .4)) go(index + (dx < 0 ? 1 : -1));
  });
  track.addEventListener('pointercancel', () => { swipe = null; drag = null; });
  viewer.addEventListener('pointerleave', (e) => { if (e.pointerType === 'mouse') zoomOut(); });
  prevBtn.addEventListener('click', () => go(index - 1));
  nextBtn.addEventListener('click', () => go(index + 1));
  thumbs.addEventListener('click', (e) => { const t = e.target.closest('.pd-thumb'); if (t) go(+t.dataset.i); });

  function open(id, {push = true} = {}){
    const p = byId.get(id);
    if (!p) return;
    const wasOpen = dlg.open;
    fill(p);
    if (wasOpen){
      if (window.gsap && !reduceMotion) gsap.fromTo(body, {opacity:0}, {opacity:1, duration:.3, ease:'power1.out'});
      startAuto();
      history.replaceState(null, '', '#' + id);
      return;
    }
    clearTimeout(closeTimer);
    lastFocus = document.activeElement;
    dlg.showModal();
    root.classList.add('pd-lock');
    void dlg.offsetWidth; // fija el estado inicial para que la transición de entrada se vea
    dlg.classList.add('is-open');
    startAuto();
    if (push){ history.pushState({pd:id}, '', '#' + id); pushed = true; }
    else history.replaceState(null, '', '#' + id);
  }

  function animateClose(){
    if (!dlg.open) return;
    dlg.classList.remove('is-open');
    zoomOut();
    stopAuto();
    clearTimeout(closeTimer);
    closeTimer = setTimeout(() => {
      dlg.close();
      root.classList.remove('pd-lock');
      if (lastFocus && document.contains(lastFocus)) lastFocus.focus({preventScroll:true});
    }, reduceMotion ? 0 : 260);
  }

  // Cerrar: si la ficha agregó una entrada al historial, "atrás" la quita (también cierra con el botón atrás del celular)
  function requestClose(){
    if (pushed){ pushed = false; history.back(); }
    else { animateClose(); history.replaceState(null, '', filterURL()); }
  }

  window.addEventListener('popstate', () => {
    const id = decodeURIComponent(location.hash.slice(1));
    if (byId.has(id)) open(id, {push:false});
    else { pushed = false; animateClose(); }
  });

  document.addEventListener('click', (e) => {
    const t = e.target.closest('[data-open]');
    if (t){ e.preventDefault(); open(t.dataset.open); }
  });
  $('.pd-close', dlg).addEventListener('click', requestClose);
  $('.pd-scrim', dlg).addEventListener('click', requestClose);
  dlg.addEventListener('cancel', (e) => { e.preventDefault(); requestClose(); });
  dlg.addEventListener('keydown', (e) => {
    if (e.target.matches('input, textarea')) return;
    if (e.key === 'ArrowRight'){ e.preventDefault(); go(index + 1); }
    if (e.key === 'ArrowLeft'){ e.preventDefault(); go(index - 1); }
  });
  $$('.pd-pg', dlg).forEach(b => b.addEventListener('click', () => { if (b.dataset.target) open(b.dataset.target, {push:false}); }));

  // =========================================================
  // Estado inicial desde la dirección: #gript, #compresores o #id-del-producto
  // =========================================================
  const fromUrl = decodeURIComponent(location.hash.slice(1));
  if (chips.some(c => c.dataset.cat === fromUrl)) state.cat = fromUrl;
  else if (segBtns.some(b => b.dataset.brand === fromUrl)) state.brand = fromUrl;
  applyFilters(false);
  if (byId.has(fromUrl)) setTimeout(() => open(fromUrl, {push:false}), 450);
})();
