const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
/* Pointer position, -1..1, shared by the tilting photos and the 3D scenes. */
const pointer = { x: 0, y: 0 };
if (!still && matchMedia('(hover: hover)').matches) {
  const tilting = document.querySelectorAll('[data-tilt]');
  addEventListener('pointermove', e => {
    pointer.x = e.clientX / innerWidth * 2 - 1;
    pointer.y = e.clientY / innerHeight * 2 - 1;
    for (const el of tilting) {
      el.style.setProperty('--mx', pointer.x.toFixed(3));
      el.style.setProperty('--my', pointer.y.toFixed(3));
    }
  }, { passive: true });
}

/* Banner: the photo is moved point by point according to a depth picture, so the pillars, her hair and her face shift like a real scene. */
const deep = document.querySelector('.hero-photo');
if (deep && !still) {
  const [photo, canvas] = [deep.querySelector('img'), deep.querySelector('canvas')];
  const gl = canvas.getContext('webgl');
  const depth = new Image();
  depth.src = deep.dataset.depth;
  if (gl) Promise.all([photo.decode(), depth.decode()]).then(() => {
    const program = gl.createProgram();
    for (const [type, code] of [[gl.VERTEX_SHADER, 'attribute vec2 at; varying vec2 uv; void main() { uv = at * .5 + .5; gl_Position = vec4(at, 0, 1); }'],
      [gl.FRAGMENT_SHADER, `precision highp float; varying vec2 uv; uniform sampler2D photo, depth; uniform vec2 view, part, focus; uniform float zoom;
        void main() {
          vec2 q = (vec2(uv.x, 1. - uv.y) - .5) * part / zoom + focus;
          float d = texture2D(depth, q).r;
          d = texture2D(depth, q + view * (d - .5)).r;
          gl_FragColor = texture2D(photo, q + view * (d - .5));
        }`]]) {
      const shader = gl.createShader(type);
      gl.shaderSource(shader, code); gl.compileShader(shader); gl.attachShader(program, shader);
    }
    gl.linkProgram(program); gl.useProgram(program);
    gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
    const at = gl.getAttribLocation(program, 'at');
    gl.enableVertexAttribArray(at);
    gl.vertexAttribPointer(at, 2, gl.FLOAT, false, 0, 0);
    [photo, depth].forEach((picture, i) => {
      gl.activeTexture(gl.TEXTURE0 + i);
      gl.bindTexture(gl.TEXTURE_2D, gl.createTexture());
      gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGB, gl.RGB, gl.UNSIGNED_BYTE, picture);
      gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
      gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
      gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
    });
    const set = (name, ...v) => gl[`uniform${v.length}f`](gl.getUniformLocation(program, name), ...v);
    gl.uniform1i(gl.getUniformLocation(program, 'depth'), 1);
    let part = [1, 1];
    const fit = () => {
      const scale = Math.min(devicePixelRatio, 1.5), w = canvas.clientWidth, h = canvas.clientHeight, shape = w / h * photo.naturalHeight / photo.naturalWidth;
      canvas.width = w * scale; canvas.height = h * scale;
      gl.viewport(0, 0, canvas.width, canvas.height);
      part = shape < 1 ? [shape, 1] : [1, 1 / shape]; // same crop as object-fit: cover
    };
    new ResizeObserver(fit).observe(canvas);
    fit();
    let frame = 0, x = 0, y = 0;
    const draw = ms => {
      const t = ms / 1000;
      x += (pointer.x + Math.sin(t * .5) * .45 - x) * .05;
      y += (pointer.y + Math.cos(t * .4) * .3 - y) * .05;
      const zoom = 1.06 + scrollY / innerHeight * .12, edge = part.map(v => v / zoom / 2);
      const inside = (v, i) => Math.min(1 - edge[i] - .012, Math.max(edge[i] + .012, v));
      set('part', ...part); set('zoom', zoom); set('view', -x * .02, -y * .014);
      set('focus', inside(.5, 0), inside(.42, 1));
      gl.drawArrays(gl.TRIANGLES, 0, 3);
      canvas.style.opacity = 1;
      frame = requestAnimationFrame(draw);
    };
    new IntersectionObserver(([entry]) => {
      cancelAnimationFrame(frame);
      if (entry.isIntersecting) frame = requestAnimationFrame(draw);
    }).observe(canvas);
  }).catch(console.error); // the plain photo stays in place
}

/* The ramp needs WebGL. Without it, or with reduced motion, the section stays a still picture with the quote. */
const ramp = document.querySelector('.ramp');
if (ramp && !still && document.createElement('canvas').getContext('webgl2')) {
  ramp.classList.add('live');
  const load = () => import(new URL(ramp.dataset.scene, document.baseURI))
    .then(m => m.start(ramp, pointer))
    .catch(error => { ramp.classList.remove('live', 'ready'); console.error(error); });
  document.readyState === 'complete' ? load() : addEventListener('load', load);
}

/* Headings arrive word by word; the movement itself is in the stylesheet. */
if (!still && CSS.supports('animation-timeline: view()')) {
  document.querySelectorAll('main h2:not(.finale h2, .ramp h2, .letter h2)').forEach(el => {
    el.innerHTML = el.textContent.trim().split(/\s+/).map(word => {
      const span = document.createElement('span');
      span.className = 'word';
      span.textContent = word;
      return span.outerHTML;
    }).join(' ');
  });
}

/* Reveal on scroll, in every browser: blocks rise into place, and lists arrive like cards being dealt, one after another.
   Nothing is hidden without JavaScript or with reduced motion. */
if (!still && 'IntersectionObserver' in window) {
  const seen = new IntersectionObserver(entries => entries.forEach(({ isIntersecting, target }) => {
    if (!isIntersecting) return;
    target.classList.add('in');
    seen.unobserve(target);
    target.addEventListener('transitionend', () => target.style.removeProperty('--i'), { once: true }); // later hover effects without the delay
  }), { rootMargin: '0px 0px -10% 0px' });
  const cards = 'dl, ol, ul, .calls';
  const sort = parent => {
    for (const el of parent.children) {
      if (el.matches(cards)) [...el.children].forEach((card, i) => { card.classList.add('card'); card.style.setProperty('--i', i % 6); seen.observe(card); });
      else if (el.querySelector(cards) || el.matches('.wall-text')) sort(el); // .wall-text is centred with translate, so its parts move instead
      else if (!el.matches('.rise, [data-tilt], .wall-tilt, .clock, script')) { el.classList.add('reveal'); seen.observe(el); }
    }
  };
  document.querySelectorAll('main section:not(.hero, .ramp)').forEach(sort);
}

/* Finale clock: each digit is a small block that rolls over when it changes. */
const clock = document.querySelector('.clock');
if (clock) {
  const until = Date.parse(clock.dataset.until);
  const digits = ['days', 'hours', 'minutes', 'seconds'].flatMap(unit => {
    const box = clock.appendChild(document.createElement('div'));
    const row = box.appendChild(document.createElement('p'));
    box.appendChild(document.createElement('span')).textContent = unit;
    return [0, 1].map(() => {
      const block = row.appendChild(document.createElement('i'));
      block.append(document.createElement('b'), document.createElement('b'));
      return block;
    });
  });
  const tick = () => {
    const left = Math.max(0, Math.floor((until - Date.now()) / 1000));
    const text = [Math.floor(left / 86400), Math.floor(left / 3600) % 24, Math.floor(left / 60) % 60, left % 60].map(n => String(Math.min(n, 99)).padStart(2, '0')).join('');
    digits.forEach((block, i) => {
      const [now, next] = block.children;
      if (now.textContent === text[i]) return;
      const old = now.textContent;
      now.textContent = text[i];
      if (still || !old) return;
      next.textContent = old;
      block.animate([{ transform: 'translateZ(-.5em) rotateX(-90deg)' }, { transform: 'translateZ(-.5em)' }], { duration: 620, easing: 'cubic-bezier(.3,.1,.1,1)' });
    });
    if (left) setTimeout(tick, 1000 - Date.now() % 1000);
  };
  tick();
  clock.hidden = false;
}

/* Gallery viewer. Without JavaScript each photo link simply opens the picture. */
const viewer = document.querySelector('.viewer');
if (viewer) {
  const links = [...document.querySelectorAll('.shots a')];
  const [photo, caption] = [viewer.querySelector('img'), viewer.querySelector('p')];
  let at = 0;
  const show = i => {
    at = (i + links.length) % links.length;
    photo.src = links[at].href;
    photo.alt = caption.textContent = links[at].dataset.caption;
  };
  links.forEach((link, i) => link.addEventListener('click', e => {
    if (e.ctrlKey || e.metaKey || e.shiftKey) return;
    e.preventDefault();
    show(i);
    viewer.showModal();
  }));
  viewer.addEventListener('click', e => {
    if (e.target.dataset.step) show(at + Number(e.target.dataset.step));
    else if (e.target === viewer || 'close' in e.target.dataset) viewer.close();
  });
  viewer.addEventListener('keydown', e => {
    if (e.key === 'ArrowLeft') show(at - 1);
    if (e.key === 'ArrowRight') show(at + 1);
  });
}

/* On narrow screens the side bar would cover text while reading, so it slides away on scroll down and returns on scroll up. */
{
  const rail = document.querySelector('.rail');
  let last = scrollY;
  if (rail) addEventListener('scroll', () => {
    if (Math.abs(scrollY - last) < 8) return;
    rail.classList.toggle('away', scrollY > last && scrollY > 200);
    last = scrollY;
  }, { passive: true });
}
