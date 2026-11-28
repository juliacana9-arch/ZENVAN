
(() => {
  const root = document.documentElement;
  const hasGsap = () => !!(window.gsap && window.ScrollTrigger);

  
  const header = document.querySelector('.site-header');
  if (header){
    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 24);
    onScroll();
    window.addEventListener('scroll', onScroll, {passive:true});
  }

  
  const cursorDot = document.getElementById('cursorDot');
  if (cursorDot && window.matchMedia('(hover:hover)').matches){
    window.addEventListener('pointermove', (e) => {
      cursorDot.style.transform = `translate(${e.clientX}px, ${e.clientY}px)`;
    }, {passive:true});
  }

  
  document.querySelectorAll('[data-stack]').forEach(initStack);

  function initStack(stack){
    const cards = [...stack.querySelectorAll('.stack-card')];
    const hit = stack.querySelector('.stack-hit');
    const figure = stack.closest('figure');
    const nameEl = figure && figure.querySelector('.stack-name');
    const countEl = figure && figure.querySelector('.stack-count');
    if (cards.length < 2 || !hit) return;

    const HIDDEN = 4;                       
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
    const order = cards.map((_, i) => i);   
    const pad = (n) => String(n).padStart(2, '0');
    let flight = null;

    const layout = () => order.forEach((c, pos) => { cards[c].dataset.depth = Math.min(pos, HIDDEN); });
    const describe = () => {
      const top = cards[order[0]];
      if (nameEl) nameEl.textContent = top.dataset.caption || '';
      if (countEl) countEl.textContent = `${pad(order[0] + 1)} / ${pad(cards.length)}`;
      cards.forEach((card) => card.setAttribute('aria-hidden', card === top ? 'false' : 'true'));
    };
    layout();
    describe();

    hit.addEventListener('click', () => {
      if (flight) flight.finish();          
      const card = cards[order[0]];
      order.push(order.shift());

      if (reduce.matches || !card.animate){
        layout();
        describe();
        if (card.animate) cards[order[0]].animate([{opacity:0}, {opacity:1}], {duration:220, easing:'ease'});
        return;
      }

      const from = getComputedStyle(card).transform;
      card.classList.add('is-leaving');     
      layout();                             
      describe();
      const to = getComputedStyle(card).transform;
      const w = card.offsetWidth, h = card.offsetHeight;
      const out = `translate(${Math.round(w * .66)}px, ${Math.round(-h * .08)}px) rotate(13deg) scale(.9)`;
      
      flight = card.animate([
        {offset:0,  transform:from, zIndex:9, opacity:1, easing:'cubic-bezier(0.23, 1, 0.32, 1)'},
        {offset:.4, transform:out,  zIndex:9, opacity:1},
        {offset:.4, transform:out,  zIndex:1, opacity:1, easing:'cubic-bezier(0.77, 0, 0.175, 1)'},
        {offset:1,  transform:to,   zIndex:1, opacity:1}
      ], {duration:880});
      const done = () => { card.classList.remove('is-leaving'); flight = null; };
      flight.onfinish = done;
      flight.oncancel = done;
    });

    
    if (!reduce.matches && 'IntersectionObserver' in window){
      stack.classList.add('is-gathered');
      const io = new IntersectionObserver((entries) => {
        if (!entries[0].isIntersecting) return;
        io.disconnect();
        setTimeout(() => {
          stack.classList.add('is-dealing');
          stack.classList.remove('is-gathered');
          setTimeout(() => stack.classList.remove('is-dealing'), 1300);
        }, 200);
      }, {threshold:.45});
      io.observe(stack);
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    // Si GSAP no cargó, la página se muestra completa y sin animaciones
    if (!hasGsap()){ root.classList.remove('anim'); return; }
    if (!document.querySelector('.page-hero') || !root.classList.contains('anim')) return;
    // Espera la tipografía (máx. 0,8 s) para no recalcular la página a mitad de la intro
    const fontsReady = document.fonts ? document.fonts.ready : Promise.resolve();
    Promise.race([fontsReady, new Promise(r => setTimeout(r, 800))]).then(initInnerPage);
  });

 
  function initInnerPage(){
    gsap.registerPlugin(ScrollTrigger);
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const lines = [...document.querySelectorAll('.page-title .line > span')];
    const crumb = document.querySelector('.page-hero .breadcrumb');
    const lead = document.querySelector('.page-lead');
    const nav = [...document.querySelectorAll('.nav > *')];
    const scene = document.querySelector('.page-hero-scene');

    if (reduceMotion){
      root.classList.add('intro-done');
      gsap.from([scene, crumb, lead, ...lines, ...nav].filter(Boolean), {opacity:0, duration:.4, ease:'power1.out'});
      gsap.utils.toArray('.reveal').forEach((el) => {
        gsap.to(el, {opacity:1, duration:.4, ease:'power1.out', scrollTrigger:{trigger:el, start:'top 90%'}});
      });
      return;
    }

    const stacked = window.matchMedia('(max-width: 900px)').matches;
    
    const cover = document.createElement('div');
    cover.className = 'scene-cover';
    scene.appendChild(cover);

    gsap.set(scene, {opacity:1});
    gsap.set(lines, {opacity:1, yPercent:105});
    gsap.set([crumb, lead].filter(Boolean), {opacity:0, y:14});
    gsap.set(nav, {opacity:0, y:-10});
    root.classList.add('intro-done');

    gsap.timeline({defaults:{ease:'power3.out'}})
      .to(nav, {opacity:1, y:0, duration:.5, stagger:.04}, 0)
      .to(cover, stacked ? {yPercent:-101, duration:1.1, ease:'expo.inOut', onComplete:() => cover.remove()} : {xPercent:-101, duration:1.1, ease:'expo.inOut', onComplete:() => cover.remove()}, 0)
      .fromTo(scene.querySelector('img'), {scale:1.12}, {scale:1, duration:1.6, ease:'power2.out'}, 0)
      .to(crumb, {opacity:1, y:0, duration:.5}, .15)
      .to(lines, {yPercent:0, duration:1, ease:'expo.out', stagger:.08}, .25)
      .to(lead, {opacity:1, y:0, duration:.7}, .5);

    
    const whenIdle = (fn) => ('requestIdleCallback' in window) ? requestIdleCallback(fn, {timeout:1400}) : setTimeout(fn, 1000);
    whenIdle(setupScrollAnimations);
  }

  function setupScrollAnimations(){
    
    const values = document.querySelector('.values');
    if (values && !window.matchMedia('(prefers-reduced-motion: reduce)').matches){
      const tl = gsap.timeline({defaults:{ease:'power3.out'}, scrollTrigger:{trigger:values, start:'top 72%', once:true}});
      tl.to(values.querySelectorAll('.values-title .line > span'), {y:0, yPercent:0, duration:1, ease:'expo.out'}, 0)
        .to(values.querySelector('.values-lead'), {opacity:1, y:0, duration:.7}, .15);
      values.querySelectorAll('.value').forEach((item, i) => {
        const at = .3 + i * .18;
        tl.to(item.querySelector('.value-line span'), {scaleX:1, duration:.95, ease:'power3.inOut'}, at)
          .to(item.querySelector('.value-icon'), {opacity:1, duration:.5}, at + .25)
          .to(item.querySelector('.value-icon svg'), {scale:1, duration:.7, clearProps:'transform'}, at + .25)
          .to(item.querySelectorAll('.value-icon svg *'), {strokeDashoffset:0, duration:1.2, ease:'power2.inOut', stagger:.1}, at + .3)
          .to(item.querySelectorAll('h3, p'), {opacity:1, y:0, duration:.7, stagger:.08, clearProps:'transform'}, at + .35);
      });
    }

    
    ScrollTrigger.batch('.reveal', {
      start:'top 88%', once:true,
      onEnter:(batch) => gsap.to(batch, {opacity:1, y:0, duration:.7, ease:'power3.out', stagger:.07})
    });

    
    if (document.querySelector('.cta-logo')){
      gsap.fromTo('.cta-logo', {scale:.9}, {
        scale:1.05, ease:'none',
        scrollTrigger:{trigger:'.cta', start:'top bottom', end:'bottom top', scrub:true}
      });
    }

    if (document.fonts && document.fonts.status !== 'loaded') document.fonts.ready.then(() => ScrollTrigger.refresh());
  }
})();
