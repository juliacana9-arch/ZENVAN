/* ZENVAN — Inicio: carrusel del hero, intro de la excavadora y animaciones al hacer scroll.
   (La cabecera, el cursor y la pila de fotos están en zenvan.js) */
document.addEventListener('DOMContentLoaded', () => {
  const root = document.documentElement;
  const hasGsap = !!(window.gsap && window.ScrollTrigger);
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!hasGsap){ root.classList.remove('anim'); }
  const canAnimate = hasGsap && root.classList.contains('anim');
  const motion = canAnimate && !reduceMotion;
  let introTl = null;

  // (La cabecera translúcida y el cursor están en js/zenvan.js)

  // ---- Carrusel del hero ----
  const hero = document.querySelector('.hero');
  const slides = [...hero.querySelectorAll('.hero-slide')];
  const slidesBox = hero.querySelector('.hero-slides');
  const counterNum = hero.querySelector('.counter-num');
  const progressBar = hero.querySelector('.hero-progress span');
  const pauseBtn = hero.querySelector('.hero-pause');
  const SLIDE_SECONDS = 7;
  const autoplay = motion;
  let current = 0, transition = null, finishTransition = null, progressTween = null;
  let userPaused = false, hovering = false, focusing = false, inView = true;
  if (!autoplay) hero.classList.add('no-autoplay');

  const pad = (i) => String(i + 1).padStart(2, '0');
  const partsOf = (slide) => ({
    lines: slide.querySelectorAll('.line > span'),
    rest: slide.querySelectorAll('.hero-text, .hero-actions')
  });

  function setActive(i){
    slides.forEach((s, k) => {
      const on = k === i;
      s.classList.toggle('is-active', on);
      s.toggleAttribute('inert', !on);
      s.setAttribute('aria-hidden', on ? 'false' : 'true');
    });
  }

  function goTo(target, dir, fromUser){
    target = (target + slides.length) % slides.length;
    if (target === current) return;
    if (introTl && introTl.isActive()) introTl.progress(1);
    if (finishTransition) finishTransition();
    if (fromUser) slidesBox.setAttribute('aria-live', 'polite');

    const out = slides[current], inn = slides[target];
    current = target;

    if (!motion){
      setActive(target);
      counterNum.textContent = pad(target);
      restartTimer();
      return;
    }

    const o = partsOf(out), n = partsOf(inn);
    out.classList.add('is-leaving');
    setActive(target);
    gsap.set(n.lines, {yPercent:105 * dir, opacity:1});
    gsap.set(n.rest, {opacity:0, y:14});

    finishTransition = () => {
      transition.kill();
      out.classList.remove('is-leaving');
      gsap.set([...o.lines, ...o.rest], {clearProps:'all'});
      gsap.set(n.lines, {yPercent:0, opacity:1});
      gsap.set(n.rest, {opacity:1, y:0});
      gsap.set(counterNum, {yPercent:0});
      counterNum.textContent = pad(target);
      finishTransition = null;
    };

    // Sale rápido, entra con calma; el contador rueda en la misma dirección
    transition = gsap.timeline({onComplete: () => finishTransition && finishTransition()})
      .to(o.lines, {yPercent:-105 * dir, duration:.42, ease:'power2.out', stagger:.04}, 0)
      .to(o.rest, {opacity:0, y:-10 * dir, duration:.25, ease:'power2.out'}, 0)
      .to(n.lines, {yPercent:0, duration:.9, ease:'expo.out', stagger:.07}, .18)
      .to(n.rest, {opacity:1, y:0, duration:.6, ease:'power3.out', stagger:.06}, .34)
      .to(counterNum, {yPercent:-100 * dir, duration:.22, ease:'power2.out'}, 0)
      .add(() => { counterNum.textContent = pad(target); }, .22)
      .fromTo(counterNum, {yPercent:100 * dir}, {yPercent:0, duration:.5, ease:'expo.out'}, .22);

    restartTimer();
  }

  function applyPause(){
    if (!progressTween) return;
    (userPaused || hovering || focusing || !inView) ? progressTween.pause() : progressTween.resume();
  }
  function restartTimer(){
    if (!autoplay) return;
    if (progressTween) progressTween.kill();
    progressTween = gsap.fromTo(progressBar, {scaleX:0}, {
      scaleX:1, duration:SLIDE_SECONDS, ease:'none',
      onComplete: () => goTo(current + 1, 1, false)
    });
    applyPause();
  }

  hero.querySelector('.hero-prev').addEventListener('click', () => goTo(current - 1, -1, true));
  hero.querySelector('.hero-next').addEventListener('click', () => goTo(current + 1, 1, true));
  pauseBtn.addEventListener('click', () => {
    userPaused = !userPaused;
    pauseBtn.setAttribute('aria-pressed', String(userPaused));
    pauseBtn.setAttribute('aria-label', userPaused ? 'Reanudar presentación' : 'Pausar presentación');
    applyPause();
  });
  hero.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowRight'){ goTo(current + 1, 1, true); }
    if (e.key === 'ArrowLeft'){ goTo(current - 1, -1, true); }
  });
  // Pausa mientras el ratón está sobre el texto o los controles, o el foco del teclado está dentro
  hero.querySelectorAll('.hero-content, .hero-controls > *').forEach(el => {
    el.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse'){ hovering = true; applyPause(); } });
    el.addEventListener('pointerleave', (e) => { if (e.pointerType === 'mouse'){ hovering = false; applyPause(); } });
  });
  hero.addEventListener('focusin', (e) => { focusing = e.target.matches(':focus-visible'); applyPause(); });
  hero.addEventListener('focusout', () => { focusing = false; applyPause(); });
  if ('IntersectionObserver' in window){
    new IntersectionObserver(([entry]) => { inView = entry.isIntersecting; applyPause(); }, {threshold:.25}).observe(hero);
  }
  // Deslizar con el dedo (solo táctil): umbral de 50 px o un gesto rápido
  let swipe = null;
  hero.addEventListener('pointerdown', (e) => {
    if (e.pointerType === 'mouse') return;
    swipe = {x:e.clientX, y:e.clientY, t:performance.now()};
  }, {passive:true});
  hero.addEventListener('pointerup', (e) => {
    if (!swipe) return;
    const dx = e.clientX - swipe.x, dy = e.clientY - swipe.y, dt = performance.now() - swipe.t;
    swipe = null;
    if (Math.abs(dx) > Math.abs(dy) * 1.3 && (Math.abs(dx) > 50 || Math.abs(dx) / dt > .4)){
      const dir = dx < 0 ? 1 : -1;
      goTo(current + dir, dir, true);
    }
  });
  hero.addEventListener('pointercancel', () => { swipe = null; });

  // ---- "¿Por qué elegir ZENVAN?": la razón que estás leyendo se ilumina ----
  // Sin GSAP: IntersectionObserver + transiciones CSS de opacidad y transform (fluido en cualquier equipo)
  const why = document.querySelector('.why');
  if (why && 'IntersectionObserver' in window){
    const reasons = [...why.querySelectorAll('.why-item')];
    const navLinks = [...why.querySelectorAll('.why-nav a')];
    const railFill = why.querySelector('.why-rail-fill');
    const setReason = (i) => {
      reasons.forEach((r, k) => r.classList.toggle('is-active', k === i));
      reasons[i].classList.add('is-drawn');
      navLinks.forEach((a, k) => {
        a.classList.toggle('is-active', k === i);
        if (k === i) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current');
      });
      railFill.style.transform = `scaleY(${(i + 1) / reasons.length})`;
    };
    why.classList.add('why-live');
    // Se activa la razón que cruza la franja central de la pantalla
    const io = new IntersectionObserver((entries) => {
      entries.forEach((e) => { if (e.isIntersecting) setReason(reasons.indexOf(e.target)); });
    }, {rootMargin:'-45% 0px -45% 0px'});
    reasons.forEach((r) => io.observe(r));
    setReason(0);
    navLinks.forEach((a, k) => a.addEventListener('click', (e) => {
      e.preventDefault();
      reasons[k].scrollIntoView({behavior: reduceMotion ? 'auto' : 'smooth', block:'center'});
    }));
  }

  // ---- Arranque: espera las imágenes del hero (máx. 1,5 s) ----
  const heroImgs = [...hero.querySelectorAll('img')];
  const imgsReady = Promise.all(heroImgs.map(img => img.decode ? img.decode().catch(() => {}) : Promise.resolve()));
  // Espera también la tipografía: si llega a mitad de la intro obliga a recalcular toda la página
  const fontsReady = document.fonts ? document.fonts.ready : Promise.resolve();
  Promise.race([Promise.all([imgsReady, fontsReady]), new Promise(r => setTimeout(r, 1500))]).then(() => {
    hidePreloader();
    if (canAnimate) initGSAP();
    restartTimer();
  });

  function hidePreloader(){
    const pre = document.getElementById('preloader');
    if (!pre) return;
    const op = parseFloat(getComputedStyle(pre).opacity);
    if (op < .01){ pre.remove(); return; }
    pre.style.animation = 'none';
    pre.style.opacity = op;
    requestAnimationFrame(() => {
      pre.style.transition = 'opacity .4s ease';
      pre.style.opacity = '0';
      setTimeout(() => pre.remove(), 450);
    });
  }

  function initGSAP(){
    gsap.registerPlugin(ScrollTrigger);
    const first = partsOf(slides[0]);

    // ---- "Reducir movimiento": nada se desplaza, solo fundidos cortos ----
    if (reduceMotion){
      root.classList.add('intro-done');
      const fadeIn = [...document.querySelectorAll('.hero-scene, .hero-machine, .hero-controls > *, .nav > *'), ...first.lines, ...first.rest];
      gsap.from(fadeIn, {opacity:0, duration:.4, ease:'power1.out'});
      gsap.utils.toArray('.reveal').forEach((el) => {
        gsap.to(el, {opacity:1, duration:.4, ease:'power1.out', scrollTrigger:{trigger:el, start:'top 88%'}});
      });
      return;
    }

    const stacked = window.matchMedia('(max-width: 900px)').matches;
    // El atardecer se revela con una tapa que se desliza (transform, sin repintar la escena en cada cuadro)
    const cover = document.createElement('div');
    cover.className = 'scene-cover';
    document.querySelector('.hero-scene').appendChild(cover);

    // Estados iniciales (se fijan antes de mostrar nada)
    gsap.set('.hero-scene', {opacity:1});
    gsap.set('.hero-sky', {scale:1.12});
    gsap.set('.hero-machine', {opacity:1});
    gsap.set('.excavator-rig', {x: stacked ? '75vw' : '60vw'});
    gsap.set('.exc-arm', {rotate:-8, transformOrigin:'57.3% 61.3%'}); // pivote en la base de la pluma
    gsap.set('.ground-shadow', {scaleX:.3, opacity:0, transformOrigin:'center'});
    gsap.set(first.lines, {opacity:1, yPercent:105});
    gsap.set(first.rest, {opacity:0, y:18});
    gsap.set('.nav > *', {opacity:0, y:-10});
    gsap.set('.hero-controls > *', {opacity:0});
    root.classList.add('intro-done');

    // ---- INTRO: el atardecer se abre en diagonal, entra la máquina y aparece el texto ----
    const M = .25; // arranque de la máquina: misma coreografía y tiempos que antes
    introTl = gsap.timeline({defaults:{ease:'power3.out'}})
      .to('.nav > *', {opacity:1, y:0, duration:.6, stagger:.05}, 0)
      .to(cover, {...(stacked ? {yPercent:-101} : {xPercent:-101}), duration:1.2, ease:'expo.inOut', onComplete:() => cover.remove()}, 0)
      .to('.hero-sky', {scale:1, duration:1.8, ease:'power2.out'}, 0)
      .to('.excavator-rig', {x:0, duration:1.4, ease:'back.out(1.3)'}, M)
      .to('.exc-arm', {rotate:4, duration:.9, ease:'power2.out'}, M + .5)
      .to('.exc-arm', {rotate:0, duration:.6, ease:'power2.inOut'}, M + 1.4)
      .to('.ground-shadow', {scaleX:1, opacity:1, duration:1.1}, M + .4)
      .fromTo('.dust-trail', {opacity:0, x:0, y:0}, {opacity:.85, x:18, y:-26, duration:.7, stagger:.12}, M + 1.1)
      .to('.dust-trail', {opacity:0, duration:.5}, M + 2.04)
      .to(first.lines, {yPercent:0, duration:1, ease:'expo.out', stagger:.09}, .35)
      .to(first.rest, {opacity:1, y:0, duration:.8, stagger:.1}, .6)
      .to('.hero-controls > *', {opacity:1, duration:.6, stagger:.06}, .9);

    // Las animaciones ligadas al scroll se preparan cuando el navegador queda libre,
    // para que no compitan con la intro (en equipos modestos causaban tirones al cargar)
    // ---- El brazo se sigue moviendo mientras el hero sale de pantalla (1:1 con el scroll).
    // Se crea al terminar la intro para no pelear con el movimiento de llegada del brazo.
    introTl.eventCallback('onComplete', () => {
      gsap.fromTo('.exc-arm', {rotate:0}, {
        rotate:-12, ease:'none', immediateRender:false,
        scrollTrigger:{trigger:'.hero', start:'top top', end:'bottom top', scrub:true}
      });
    });

    const whenIdle = (fn) => ('requestIdleCallback' in window) ? requestIdleCallback(fn, {timeout:1600}) : setTimeout(fn, 1200);
    whenIdle(setupScrollAnimations);

    function setupScrollAnimations(){
      // ---- Franja de peligro: parallax sutil ----
      gsap.to('.hazard', {
        backgroundPosition:'-200px 0', ease:'none',
        scrollTrigger:{trigger:'.hazard', start:'top bottom', end:'bottom top', scrub:true}
      });

      // ---- "¿Por qué elegir ZENVAN?": el título entra por líneas y luego el índice ----
      gsap.from('.why-title .line > span', {
        yPercent:105, duration:1, ease:'expo.out', stagger:.08,
        scrollTrigger:{trigger:'.why', start:'top 75%', once:true}
      });
      gsap.from('.why-lead, .why-nav, .why-sticky > .link-arrow', {
        opacity:0, y:16, duration:.7, ease:'power3.out', stagger:.08,
        scrollTrigger:{trigger:'.why', start:'top 70%', once:true}
      });

      // ---- Tarjetas del catálogo en cascada ----
      ScrollTrigger.batch('.pc', {
        start:'top 88%', once:true,
        onEnter:(batch) => gsap.to(batch, {opacity:1, y:0, duration:.7, ease:'power3.out', stagger:.08})
      });

      // ---- Logo del CTA final: zoom suave ligado al scroll ----
      gsap.fromTo('.cta-logo', {scale:.9}, {
        scale:1.05, ease:'none',
        scrollTrigger:{trigger:'.cta', start:'top bottom', end:'bottom top', scrub:true}
      });

      // Recalcula posiciones cuando termina de cargar la tipografía (cambia la altura del texto)
      if (document.fonts && document.fonts.status !== 'loaded') document.fonts.ready.then(() => ScrollTrigger.refresh());
    }

  }
});
