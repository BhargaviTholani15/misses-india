/* The walk: a dark gallery with slim gold arches and pairs of portraits on a polished floor. It ends in the bright
   studio of her gown portrait, where a crown is set on her head.
   Loaded by site.js only on the home page, only when WebGL works and motion is allowed. */
import * as T from './three.min.js';

const clamp = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v));
const smooth = t => t * t * (3 - 2 * t);
const span = (p, from, to) => smooth(clamp((p - from) / (to - from)));
const rand = (a, b) => a + Math.random() * (b - a);

const NIGHT = '#080e1f';
const GEM = '#14389e', WHITE = '#ffffff';
const ARCHES = 7, STEP = 8, CROWN_Z = -2 - ARCHES * STEP - 1;

function painted(w, h, draw) {
  const c = document.createElement('canvas');
  c.width = w; c.height = h;
  draw(c.getContext('2d'), w, h);
  const t = new T.CanvasTexture(c);
  t.colorSpace = T.SRGBColorSpace;
  t.anisotropy = 8;
  return t;
}
const glowPicture = painted(128, 128, g => {
  const r = g.createRadialGradient(64, 64, 0, 64, 64, 64);
  [[0, '#fff'], [.15, '#f3dcb4aa'], [.5, '#d9b98a22'], [1, '#d9b98a00']].forEach(s => r.addColorStop(...s));
  g.fillStyle = r; g.fillRect(0, 0, 128, 128);
});
const starPicture = painted(128, 128, g => {
  g.translate(64, 64);
  const r = g.createRadialGradient(0, 0, 0, 0, 0, 62);
  r.addColorStop(0, '#fff'); r.addColorStop(.25, '#fff1dcaa'); r.addColorStop(1, '#fff1dc00');
  g.fillStyle = r;
  for (const a of [0, Math.PI / 2]) {
    g.save(); g.rotate(a); g.beginPath(); g.moveTo(-62, 0); g.quadraticCurveTo(0, 0, 0, -5); g.quadraticCurveTo(0, 0, 62, 0); g.quadraticCurveTo(0, 0, 0, 5); g.quadraticCurveTo(0, 0, -62, 0); g.fill(); g.restore();
  }
  g.beginPath(); g.arc(0, 0, 11, 0, 7); g.fill();
});

/* One arch: two slim gold lines following a Rajasthani cusped outline. */
function archway(gold) {
  const arch = new T.Group();
  for (const [grow, thick] of [[0, .028], [.17, .011]]) {
    const W = 2.7 + grow, spring = 2.6, H = 2.0 + grow, lobes = 9, line = new T.Path();
    const at = i => { const a = Math.PI * (1 - i / lobes); return [Math.cos(a) * W, spring + Math.sin(a) * H, a]; };
    line.moveTo(-W, 0);
    line.lineTo(-W, spring);
    for (let i = 0; i < lobes; i++) {
      const [x1, y1, a1] = at(i), [x2, y2, a2] = at(i + 1), a = (a1 + a2) / 2, out = i === (lobes - 1) / 2 ? .8 : .42;
      line.quadraticCurveTo((x1 + x2) / 2 + Math.cos(a) * out, (y1 + y2) / 2 + Math.sin(a) * out, x2, y2);
    }
    line.lineTo(W, 0);
    const curve = new T.CatmullRomCurve3(line.getSpacedPoints(420).map(q => new T.Vector3(q.x, q.y, 0)));
    arch.add(new T.Mesh(new T.TubeGeometry(curve, 900, thick, 8), gold));
  }
  return arch;
}

function lamps(points, size) {
  const shape = new T.BufferGeometry();
  shape.setAttribute('position', new T.Float32BufferAttribute(points, 3));
  return new T.Points(shape, new T.PointsMaterial({ map: glowPicture, size, transparent: true, depthWrite: false, blending: T.AdditiveBlending }));
}

/* Soft boxes around the crown; gold and pearl only look real when they have something to reflect. */
function studio(renderer) {
  const room = new T.Scene();
  room.add(new T.Mesh(new T.BoxGeometry(20, 20, 20), new T.MeshBasicMaterial({ color: '#4a3424', side: T.BackSide })));
  [[0, 9, 0, 9, 1, 7, '#fff1dc', 5], [-9, 2, 3, 1, 9, 3, '#ffffff', 7], [9, 1, 2, 1, 8, 2, '#ffe0b8', 6], [3, 3, 9, 3, 1.4, 1, '#fff6e8', 9], [-4, -2, 9, 1, 5, 1, '#ffc27a', 5], [0, -9, 0, 8, 1, 8, '#5a3a20', 1.2], [4, 6, -8, 2, 2, 1, '#ffffff', 8]]
    .forEach(([x, y, z, w, h, d, colour, power]) => {
      const box = new T.Mesh(new T.BoxGeometry(w, h, d), new T.MeshBasicMaterial({ color: new T.Color(colour).multiplyScalar(power) }));
      box.position.set(x, y, z);
      room.add(box);
    });
  return new T.PMREMGenerator(renderer).fromScene(room, .03).texture;
}

/* Crown, radius 1. Returns the metal, the resting place of each pearl and where the light sparkles. */
function makeCrown() {
  const metal = new T.Group(), pearls = [], sparkles = [];
  const gold = new T.MeshStandardMaterial({ color: '#e0b469', metalness: 1, roughness: .24, side: T.DoubleSide, envMapIntensity: 1.25 });
  const profile = [[.99, -.46], [1.03, -.45], [1.045, -.42], [1.02, -.39], [1.0, -.37], [1.0, -.24], [1.02, -.22], [1.05, -.19], [1.03, -.16], [.99, -.15], [.96, -.17], [.95, -.44], [.99, -.46]];
  metal.add(new T.Mesh(new T.LatheGeometry(profile.map(p => new T.Vector2(...p)), 128), gold));

  const PEAKS = 10;
  const on = (a, y, lift = 0) => { const r = 1.0 + (y + .16) * .24 + lift; return new T.Vector3(Math.sin(a) * r, y, Math.cos(a) * r); };
  const pearl = (v, r) => pearls.push({ x: v.x, y: v.y, z: v.z, r });
  const tube = (points, r) => metal.add(new T.Mesh(new T.TubeGeometry(new T.CatmullRomCurve3(points), 40, r, 8), gold));
  const stones = { [GEM]: [], [WHITE]: [] };
  const facing = new T.Object3D();
  const stone = (colour, v, w, h) => {
    facing.position.copy(v); facing.lookAt(v.x * 3, v.y, v.z * 3); facing.scale.set(w, h, w * .55); facing.updateMatrix();
    stones[colour].push(facing.matrix.clone());
  };
  for (let k = 0; k < PEAKS; k++) {
    const a = k / PEAKS * Math.PI * 2, half = Math.PI / PEAKS;
    const tall = .42 + .4 * (1 + Math.cos(a)) / 2;
    const top = -.16 + tall;
    // two curved stems leaning into each peak, with a curl on each side
    for (const s of [-1, 1]) {
      tube([on(a + s * half, -.16), on(a + s * half * .82, -.16 + tall * .22), on(a + s * half * .36, -.16 + tall * .52), on(a + s * half * .1, -.16 + tall * .82), on(a, top)], .017);
      const c = i => { const q = i / 9 * 5.2, r = .085 * (1 - i / 13); return on(a + s * (half * .42 + Math.cos(q) * r * .9), -.02 + tall * .2 + Math.sin(q) * r); };
      tube(Array.from({ length: 10 }, (_, i) => c(i)), .011);
    }
    pearl(on(a, top + .085), .075);
    pearl(on(a + half, -.07), .045);
    sparkles.push(on(a, top + .1, .06), on(a, -.16 + tall * .42, .08));
    stone(GEM, on(a, -.16 + tall * .42, .02), .062 + tall * .03, .1 + tall * .06);
    for (let i = 0; i < 9; i++) { const q = i / 9 * Math.PI * 2; stone('#ffffff', on(a + Math.cos(q) * (.092 + tall * .03), -.16 + tall * .42 + Math.sin(q) * (.13 + tall * .065), .02), .019, .019); }
    stone(k % 2 ? '#ffffff' : GEM, on(a, -.305, .035), .06, .06);
    stone('#ffffff', on(a + half, -.305, .035), .075, .05);
  }
  for (const [colour, list] of Object.entries(stones)) {
    const m = new T.InstancedMesh(new T.IcosahedronGeometry(1, 0), new T.MeshStandardMaterial({ color: colour, metalness: colour === '#ffffff' ? .95 : .45, roughness: .03, flatShading: true, envMapIntensity: 2.6, emissive: colour, emissiveIntensity: colour === WHITE ? .04 : .12 }), list.length);
    list.forEach((matrix, i) => m.setMatrixAt(i, matrix));
    metal.add(m);
  }
  for (const [count, y, r] of [[92, -.47, .034], [96, -.135, .032]]) for (let i = 0; i < count; i++) pearl(on(i / count * Math.PI * 2, y, y < -.3 ? .11 : .035), r);
  return { metal, pearls, sparkles };
}

export async function start(section, pointer) {
  const canvas = section.querySelector('canvas');
  const renderer = new T.WebGLRenderer({ canvas, antialias: true, powerPreference: 'high-performance' });
  renderer.toneMapping = T.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.05;
  const scene = new T.Scene();
  scene.background = new T.Color(NIGHT);
  scene.fog = new T.Fog(NIGHT, 6, 40);
  const camera = new T.PerspectiveCamera(45, 1, .1, 90);

  /* Everything standing on the floor; a flipped copy under a see-through floor makes the reflection. */
  const world = new T.Group();
  scene.environment = studio(renderer);
  const gold = new T.MeshStandardMaterial({ color: '#e3ab8b', metalness: 1, roughness: .32, envMapIntensity: .9 });
  const arch = archway(gold);
  for (let i = 0; i < ARCHES; i++) { const a = arch.clone(); a.position.z = -2 - i * STEP; world.add(a); }

  const loader = new T.TextureLoader();
  const washed = new T.MeshBasicMaterial({ map: glowPicture, color: '#8f6a86', transparent: true, opacity: .4, depthWrite: false, blending: T.AdditiveBlending });
  const portraits = JSON.parse(section.dataset.portraits).map(([src, ratio, keep], i) => {
    const picture = loader.load(src, t => renderer.initTexture(t));
    picture.colorSpace = T.SRGBColorSpace;
    picture.anisotropy = 8;
    const g = new T.Group(), w = 2.4, h = 3.2, part = ratio / (w / h); // every picture is cropped to 3:4, so pairs match
    if (part > 1) { picture.repeat.x = 1 / part; picture.offset.x = (1 - 1 / part) * keep; }
    else { picture.repeat.y = part; picture.offset.y = (1 - part) * (1 - keep); }
    const photo = new T.Mesh(new T.PlaneGeometry(w, h), new T.MeshBasicMaterial({ map: picture, toneMapped: false }));
    const back = new T.Mesh(new T.BoxGeometry(w + .05, h + .05, .06), gold);
    const wash = new T.Mesh(new T.PlaneGeometry(w * 2.6, h * 1.9), washed); // light falling on the air behind the picture
    photo.position.z = .035;
    wash.position.z = -.4;
    g.add(wash, back, photo);
    g.name = 'portrait';
    g.position.set(0, 2.0, -6.2 - (i >> 1) * STEP);
    world.add(g);
    return g;
  });
  for (const s of [-1, 1]) {
    const edge = new T.Mesh(new T.PlaneGeometry(.014, 6 - CROWN_Z - 4.3), new T.MeshBasicMaterial({ color: '#b98a76' }));
    edge.rotation.x = -Math.PI / 2;
    edge.position.set(s * 1.25, .012, (6 + CROWN_Z + 4.3) / 2); // stops short of where she stands
    scene.add(edge);
  }

  const far = new T.Mesh(new T.PlaneGeometry(24, 15), new T.MeshBasicMaterial({ map: glowPicture, color: '#a3596a', transparent: true, opacity: .75, depthWrite: false, blending: T.AdditiveBlending, fog: false }));
  far.position.set(0, 2.4, CROWN_Z - 9);
  world.add(far);

  const reflection = world.clone();
  reflection.scale.y = -1;
  const floor = new T.Mesh(new T.PlaneGeometry(60, 110), new T.MeshBasicMaterial({ color: NIGHT, transparent: true, opacity: .8 }));
  floor.rotation.x = -Math.PI / 2;
  floor.position.z = -35;
  scene.add(reflection, floor, world);
  reflection.renderOrder = -2; floor.renderOrder = -1;

  const dust = [];
  for (let i = 0; i < 150; i++) dust.push(rand(-5, 5), rand(.1, 6), rand(CROWN_Z - 2, 6));
  const motes = lamps(dust, .05);
  scene.add(motes);

  /* Crown */
  const key = new T.DirectionalLight('#fff0dd', 1.4);
  key.position.set(3, 5, 6);
  scene.add(key);
  const { metal, pearls: resting, sparkles } = makeCrown();
  const stage = new T.Group();
  stage.position.z = CROWN_Z;
  scene.add(stage);

  /* Dr. Priya in the studio: her real portrait and its own backdrop, widened to fill the screen. */
  const px = .0026, W = 900, H = 1600, TOP = 2.78, HAIR = 75; // metres per picture point; the hair starts 75 points down
  const spot = (x, y) => new T.Vector3((x - 500) * px, TOP - (y - HAIR) * px, 0);
  const load = src => { const i = new Image(); i.src = src; return i.decode().then(() => i); };
  const [portrait, mask] = await Promise.all([load(section.dataset.figure), load(section.dataset.mask)]);
  const flat = map => new T.MeshBasicMaterial({ map, transparent: true, opacity: 0, depthTest: false, depthWrite: false, toneMapped: false, fog: false });
  const add = (w, h, x, y, material, order) => {
    const m = new T.Mesh(new T.PlaneGeometry(w * px, h * px), material);
    m.position.copy(spot(x, y));
    m.renderOrder = order;
    stage.add(m);
    return m;
  };
  // A door of light that opens from the end of the dark gallery.
  const door = add(6000, 6000, 450, 400, flat(painted(256, 256, g => {
    const r = g.createRadialGradient(128, 128, 0, 128, 128, 128);
    [[0, '#f6e9e6'], [.28, '#f0e0dd'], [.5, '#ecdad78c'], [.75, '#e8d2cf26'], [1, '#e6cecb00']].forEach(s => r.addColorStop(...s));
    g.fillStyle = r; g.fillRect(0, 0, 256, 256);
  })), 4);
  door.material.opacity = 1;
  const wall = add(9000, 6000, 450, 800, flat(painted(24, 4, (g, w, h) => { // few points + dithering: no stripes
    const across = g.createLinearGradient(0, 0, w, 0);
    [[0, '#ecd9d5'], [.45, '#e6cecb'], [.55, '#cbbfc3'], [1, '#bdb2b9']].forEach(s => across.addColorStop(...s));
    g.fillStyle = across; g.fillRect(0, 0, w, h);
  })), 5);
  wall.material.dithering = true;
  const figure = add(W, H, W / 2, H / 2, flat(painted(W, H, (g, w, h) => {
    const erase = (c, edges) => {
      c.globalCompositeOperation = 'destination-out';
      for (const [x0, y0, x1, y1] of edges) {
        const fade = c.createLinearGradient(x0, y0, x1, y1);
        fade.addColorStop(0, '#0000'); fade.addColorStop(1, '#000');
        c.fillStyle = fade; c.fillRect(0, 0, w, h);
      }
      c.globalCompositeOperation = 'source-over';
    };
    // her backdrop melts slowly into the wall; she herself stays solid
    g.drawImage(portrait, 0, 0, w, h);
    erase(g, [[360, 0, 0, 0], [620, 0, w, 0], [0, 260, 0, 0]]);
    const her = document.createElement('canvas').getContext('2d');
    her.canvas.width = w; her.canvas.height = h;
    her.drawImage(mask, 0, 0, 900, 1000);
    const below = her.createLinearGradient(0, 850, 0, 1000);
    below.addColorStop(0, '#0000'); below.addColorStop(1, '#000');
    her.fillStyle = below; her.fillRect(0, 850, w, h - 850);
    her.globalCompositeOperation = 'source-in';
    her.drawImage(portrait, 0, 0, w, h);
    erase(her, [[150, 0, 0, 0], [w - 110, 0, w, 0]]);
    g.drawImage(her.canvas, 0, 0);
  })), 6);
  // Unseen outline of her head: it hides the far side of the crown.
  const hides = new T.MeshBasicMaterial({ map: painted(450, 500, (g, w, h) => g.drawImage(mask, 0, 0, w, h)), alphaTest: .5, transparent: true, colorWrite: false });
  add(900, 1000, 450, 500, hides, 7);

  const crown = new T.Group(), head = spot(500, 118), put = new T.Object3D();
  const pearls = new T.InstancedMesh(new T.SphereGeometry(1, 20, 14), new T.MeshPhysicalMaterial({ color: '#f6e9e2', metalness: .35, roughness: .26, clearcoat: 1, clearcoatRoughness: .08 }), resting.length);
  resting.forEach((q, i) => { put.position.set(q.x, q.y, q.z); put.scale.setScalar(q.r); put.updateMatrix(); pearls.setMatrixAt(i, put.matrix); });
  metal.add(pearls);
  metal.traverse(m => { if (m.material) { m.material.transparent = true; m.renderOrder = 8; m.frustumCulled = false; } }); // drawn after the studio picture
  crown.add(metal);
  stage.add(crown);
  const stars = sparkles.map(v => {
    const s = new T.Sprite(new T.SpriteMaterial({ map: starPicture, transparent: true, depthWrite: false, blending: T.AdditiveBlending, fog: false }));
    s.position.copy(v); s.userData.beat = rand(0, 9); s.renderOrder = 9;
    crown.add(s);
    return s;
  });

  const words = [...section.querySelectorAll('li')];
  const [title, lineO, lineA, lineB] = ['h2', '.line-o', '.line-a', '.line-b'].map(q => section.querySelector(q));

  let narrow = false;
  const fit = () => {
    const w = canvas.clientWidth, h = canvas.clientHeight;
    narrow = w / h < .85;
    renderer.setPixelRatio(Math.min(devicePixelRatio, narrow ? 1.75 : 1.5));
    renderer.setSize(w, h, false);
    camera.aspect = w / h;
    camera.fov = narrow ? 60 : 45;
    camera.updateProjectionMatrix();
    for (const set of [portraits, reflection.children.filter(c => c.name === 'portrait')]) set.forEach((g, i) => {
      const side = i % 2 ? -1 : 1;
      g.position.x = side * (narrow ? 1.02 : 2.3);
      g.rotation.y = -side * (narrow ? .3 : .42);
      g.scale.setScalar(narrow ? .62 : 1);
    });
  };
  new ResizeObserver(fit).observe(canvas);
  fit();

  const eye = { x: 0, y: 0 };
  let p = -1, running = 0;
  const END = CROWN_Z + 3.05;
  const draw = ms => {
    const t = ms / 1000;
    const box = section.getBoundingClientRect();
    const want = clamp(-box.top / (box.height - innerHeight));
    p = p < 0 ? want : p + (want - p) * .1; // glide, so a wheel notch never jerks the camera
    eye.x += (pointer.x - eye.x) * .05;
    eye.y += (pointer.y - eye.y) * .05;

    const walk = clamp((p - .035) / .615), eased = walk < .85 ? walk * 1.0811 : 1 - (1 - walk) ** 2 * 3.603;
    const z = 6.5 + (END + (narrow ? .75 : 0) - 6.5) * eased;
    const arrive = span(walk, .86, 1);
    camera.position.set(eye.x * .3 * (1 - arrive * .7), 1.75 - eye.y * .12 + Math.sin(z * 1.9) * .02 * (1 - arrive) + arrive * .25, z);
    camera.lookAt(eye.x * .1, 1.7 + arrive * (narrow ? .05 : .58), z - 6 + arrive * 2.95);
    motes.position.set(Math.sin(t * .1) * .4, Math.sin(t * .17) * .3, 0);

    title.style.opacity = 1 - span(p, .04, .062);
    words.forEach((li, i) => { const d = z - (-6.2 - i * STEP); li.style.opacity = span(-d, -9.6, -8.6) * (1 - span(-d, -3, -2.1)); });
    const light = span(p, .57, .64);
    section.style.setProperty('--dark', 1 - span(p, .57, .605));
    lineO.style.opacity = span(p, .67, .71);
    lineA.style.opacity = span(p, .76, .81);
    lineB.style.opacity = span(p, .87, .92);

    stage.visible = light > 0;
    world.visible = reflection.visible = p < .66;
    if (stage.visible) {
      const half = Math.tan(camera.fov * Math.PI / 360) * (camera.position.z - CROWN_Z) * camera.aspect; // half the width of the view
      stage.position.x = narrow ? 0 : half * .36;
      door.position.x = -stage.position.x;
      door.scale.setScalar(.001 + 5 * light ** 2);
      wall.material.opacity = span(p, .62, .66);
      figure.material.opacity = span(p, .635, .69);
      const high = 1 - span(p, .69, .84);
      crown.visible = p > .66;
      crown.rotation.set(.3, high * 2.6 + Math.sin(t * .5) * .03, -.05); // turns as it comes down, and settles facing front
      crown.scale.setScalar(.287);
      crown.position.set(head.x, head.y + high * 1.6, head.z);
      stars.forEach(s => s.scale.setScalar(.01 + .5 * Math.max(0, Math.sin(t * 1.3 + s.userData.beat)) ** 8));
    }
    renderer.render(scene, camera);
    running = requestAnimationFrame(draw);
  };
  // One frame up front, so shaders and pictures are ready before the visitor arrives.
  renderer.compile(scene, camera);
  new IntersectionObserver(([entry]) => {
    cancelAnimationFrame(running);
    if (entry.isIntersecting) running = requestAnimationFrame(draw);
  }).observe(canvas);
  section.classList.add('ready');
}
