<?php
// ── Demo / WIP page configuration — edit these to personalize ────────
$name = "JCL";
// Public URL — auto-detected from the request when hosted, so og:url/og:image
// are correct without editing. To pin a fixed URL instead, set it directly:
// $site_url = "https://yourname.infinityfreeapp.com";
$site_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http')
          . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost:8000');

// status: e.g. "idea", "WIP", "almost done"
// link:   SoundCloud secret link works fine for private WIP tracks
$demos = [
    [
        "title"       => "bachata_2",
        "status"      => "WIP",
        "description" => "A schranz track I'm working on — not quite ready yet.",
        "link"        => "https://soundcloud.com/quintu-17059766/bachata_2/s-Ax3oAOpkPRI",
    ],
    [
        "title"       => "crashout",
        "status"      => "WIP",
        "description" => "Work in progress — shared via SoundCloud secret link.",
        "link"        => "https://soundcloud.com/quintu-17059766/crashout/s-x6h67N6g0wI",
    ],
    [
        "title"       => "TODO — Demo 3",
        "status"      => "WIP",
        "description" => "A Groovy night starter, something to open your set with.",
        "link"        => "#",
    ],
];

$marquee_items = ["Demos", "WIP", "Experiments", "JCL"];

$year = date("Y");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Demos and works in progress by <?= htmlspecialchars($name) ?>" />
  <meta name="theme-color" content="#0a0a0a" />
  <link rel="icon" type="image/svg+xml" href="logo.svg" />
  <meta property="og:type" content="website" />
  <meta property="og:title" content="<?= htmlspecialchars($name) ?> — Demos & WIP" />
  <meta property="og:description" content="Tracks and projects in progress by <?= htmlspecialchars($name) ?>." />
  <meta property="og:url" content="<?= htmlspecialchars($site_url) ?>/demo.php" />
  <meta property="og:image" content="<?= htmlspecialchars($site_url) ?>/og-image.png" />
  <meta name="twitter:card" content="summary_large_image" />
  <title><?= htmlspecialchars($name) ?> — Demos</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg:        #0a0a0a;
      --accent:    #f4f4f2;
      --border:    #232323;
      --text:      #f4f4f2;
      --muted:     #7d7d7d;
      --sans:      'Space Grotesk', 'Helvetica Neue', Arial, sans-serif;
      --mono:      'DM Mono', 'Courier New', monospace;
      --transition: 0.35s cubic-bezier(0.4, 0, 0.2, 1);
      --glow: rgba(244, 244, 242, 0.35);
    }

    html { scroll-behavior: smooth; }
    body {
      background: var(--bg);
      color: var(--text);
      font-family: var(--sans);
      font-size: 16px;
      line-height: 1.6;
      overflow-x: hidden;
    }
    a { color: inherit; text-decoration: none; }
    :focus-visible { outline: 2px solid var(--accent); outline-offset: 3px; }
    ::selection { background: var(--text); color: var(--bg); }

    /* theme-matched scrollbar */
    ::-webkit-scrollbar { width: 10px; }
    ::-webkit-scrollbar-track { background: var(--bg); }
    ::-webkit-scrollbar-thumb { background: #2a2a2a; border: 2px solid var(--bg); border-radius: 5px; transition: background var(--transition); }
    ::-webkit-scrollbar-thumb:hover { background: var(--text); }
    html { scrollbar-width: thin; scrollbar-color: #2a2a2a var(--bg); }

    /* custom scrollbar (JS replaces the native one on desktop; rules above stay as no-JS fallback) */
    html.custom-scrollbar { scrollbar-width: none; }
    html.custom-scrollbar::-webkit-scrollbar { width: 0; display: none; }
    #scrollbar { position: fixed; top: 0; right: 0; width: 10px; height: 100vh; z-index: 250; }
    #scrollbar .sb-thumb {
      position: absolute; top: 0; right: 0;
      width: 10px; height: 80px;
      border-radius: 5px;
      background: #2a2a2a;
      transition: background var(--transition);
    }
    #scrollbar:hover .sb-thumb { background: var(--text); }

    /* custom cursor (enabled via JS on fine pointers only) */
    html.custom-cursor, html.custom-cursor a, html.custom-cursor button { cursor: none; }
    #cursor-dot, #cursor-ring {
      position: fixed; top: 0; left: 0;
      transform: translate(-50%, -50%);
      border-radius: 50%;
      pointer-events: none;
      z-index: 400;
      display: none;
    }
    html.custom-cursor #cursor-dot { display: block; }
    html.custom-cursor #cursor-ring { display: flex; }
    #cursor-dot {
      width: 6px; height: 6px;
      background: var(--accent);
      transition: opacity 0.2s ease;
    }
    #cursor-ring {
      width: 34px; height: 34px;
      align-items: center;
      justify-content: center;
      border: 1px solid var(--accent);
      opacity: 0.55;
      transition: width 0.25s ease, height 0.25s ease, opacity 0.25s ease, background 0.25s ease;
    }
    #cursor-ring.hovering { width: 58px; height: 58px; opacity: 1; }
    #cursor-ring.labeled {
      width: 76px; height: 76px;
      opacity: 1;
      background: rgba(10, 10, 10, 0.85);
    }
    #cursor-ring.clicking { width: 22px; height: 22px; opacity: 0.9; }
    #cursor-label {
      font-family: var(--mono);
      font-size: 0.55rem;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--accent);
      opacity: 0;
      transition: opacity 0.2s ease;
      pointer-events: none;
    }
    #cursor-ring.labeled #cursor-label { opacity: 1; }
    html.cursor-off #cursor-dot, html.cursor-off #cursor-ring { opacity: 0; }

    /* intro loader */
    #loader {
      position: fixed; inset: 0;
      z-index: 1000;
      background: var(--bg);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: transform 0.8s cubic-bezier(0.76, 0, 0.24, 1);
    }
    #loader.done { transform: translateY(-100%); }
    .loader-text {
      font-family: var(--mono);
      font-size: 1rem;
      letter-spacing: 0.4em;
      text-transform: uppercase;
    }
    .loader-text::after {
      content: '▮';
      margin-left: 0.5em;
      color: var(--accent);
      animation: blink 1.2s steps(1) infinite;
    }

    /* film grain overlay */
    body::after {
      content: '';
      position: fixed; top: -100%; left: -100%;
      width: 300%; height: 300%;
      z-index: 200;
      pointer-events: none;
      opacity: 0.05;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='2' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='120' height='120' filter='url(%23n)'/%3E%3C/svg%3E");
      animation: grainShift 0.9s steps(6) infinite;
    }
    @keyframes grainShift {
      0%, 100% { transform: translate(0, 0); }
      20%      { transform: translate(-3%, 2%); }
      40%      { transform: translate(2%, -3%); }
      60%      { transform: translate(-2%, -2%); }
      80%      { transform: translate(3%, 3%); }
    }
    @media (prefers-reduced-motion: reduce) {
      body::after { animation: none; }
      #loader { transition: none; }
    }

    /* vignette */
    body::before {
      content: '';
      position: fixed; inset: 0;
      z-index: 150;
      pointer-events: none;
      background: radial-gradient(ellipse at center, transparent 60%, rgba(0, 0, 0, 0.4) 100%);
    }

    /* scroll progress bar */
    #progress {
      position: fixed; top: 0; left: 0;
      height: 2px; width: 0;
      background: var(--accent);
      box-shadow: 0 0 8px var(--accent);
      z-index: 300;
    }

    nav {
      position: fixed;
      top: 0; left: 0; right: 0;
      z-index: 100;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 1.3rem 4rem;
      border-bottom: 1px solid var(--border);
      background: rgba(10, 10, 10, 0.8);
      backdrop-filter: blur(12px);
    }
    .nav-logo { display: flex; align-items: center; gap: 0.6rem; font-family: var(--mono); font-size: 0.8rem; letter-spacing: 0.2em; text-transform: uppercase; }
    .nav-logo-img { height: 34px; width: auto; display: block; transition: filter var(--transition); }
    .nav-logo:hover .nav-logo-img { filter: drop-shadow(0 0 10px rgba(244, 244, 242, 0.55)); }
    .nav-back {
      font-family: var(--mono);
      font-size: 0.72rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--muted);
      transition: color var(--transition);
    }
    .nav-back:hover { color: var(--accent); }

    header.page-head {
      position: relative;
      min-height: 55vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 9rem 4rem 4rem;
      max-width: 1200px;
      margin: 0 auto;
      overflow: hidden;
    }
    .bg-word {
      position: absolute;
      top: 2rem; left: 0;
      font-size: 20vw;
      font-weight: 700;
      line-height: 1;
      text-transform: uppercase;
      white-space: nowrap;
      color: transparent;
      -webkit-text-stroke: 1px #1b1b1b;
      pointer-events: none;
      z-index: 0;
      will-change: transform;
    }
    .head-inner { position: relative; z-index: 1; }
    .section-label {
      font-family: var(--mono);
      font-size: 0.7rem;
      letter-spacing: 0.3em;
      text-transform: uppercase;
      color: var(--muted);
      margin-bottom: 1rem;
    }
    .section-label::after {
      content: '▮';
      margin-left: 0.5em;
      color: var(--accent);
      animation: blink 1.2s steps(1) infinite;
    }
    @keyframes blink { 50% { opacity: 0; } }
    h1 {
      font-size: clamp(2.4rem, 6vw, 5rem);
      font-weight: 500;
      letter-spacing: -0.02em;
      line-height: 1.05;
      margin-bottom: 1.5rem;
    }
    h1 .outline { color: transparent; -webkit-text-stroke: 1.2px var(--text); text-shadow: 0 0 22px rgba(244, 244, 242, 0.18); }
    .head-note { color: var(--muted); max-width: 520px; font-size: 0.95rem; }

    .marquee {
      overflow: hidden;
      border-top: 1px solid var(--border);
      border-bottom: 1px solid var(--border);
      padding: 1.2rem 0;
    }
    .marquee-track { display: flex; width: max-content; animation: marquee 22s linear infinite; }
    .marquee-track span {
      font-size: clamp(1.2rem, 2.6vw, 2rem);
      font-weight: 500;
      text-transform: uppercase;
      white-space: nowrap;
      padding-right: 3rem;
    }
    .marquee-track span.outline { color: transparent; -webkit-text-stroke: 1px var(--muted); }
    .marquee:hover .marquee-track { animation-play-state: paused; }

    section { padding: 5rem 4rem 7rem; max-width: 1200px; margin: 0 auto; }

    .rows { border-top: 1px solid var(--border); }
    .row {
      position: relative;
      overflow: hidden;
      display: grid;
      grid-template-columns: 4rem 2fr auto 3rem;
      gap: 2rem;
      align-items: center;
      padding: 2rem 1rem;
      border-bottom: 1px solid var(--border);
      transition: color var(--transition);
    }
    .row::before {
      content: '';
      position: absolute; inset: 0;
      z-index: 0;
      background: var(--text);
      transform: scaleX(0);
      transform-origin: left;
      transition: transform var(--transition);
    }
    .row > * { position: relative; z-index: 1; }
    a.row:hover::before { transform: scaleX(1); }
    a.row:hover { color: var(--bg); }
    .row-num { font-family: var(--mono); font-size: 0.7rem; color: var(--muted); transition: color var(--transition); }
    .row-title { display: block; font-size: clamp(1.3rem, 2.4vw, 1.9rem); font-weight: 500; letter-spacing: -0.01em; margin-bottom: 0.4rem; }
    .row-desc { display: block; color: var(--muted); font-size: 0.9rem; line-height: 1.6; transition: color var(--transition); }
    a.row:hover .row-num, a.row:hover .row-desc { color: var(--bg); }
    .status-tag {
      justify-self: start;
      font-family: var(--mono);
      font-size: 0.65rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      border: 1px solid var(--border);
      padding: 0.25rem 0.8rem;
      color: var(--muted);
      transition: color var(--transition), border-color var(--transition);
    }
    a.row:hover .status-tag { color: var(--bg); border-color: #0a0a0a; }
    .row-arrow { font-size: 1.4rem; text-align: right; transition: transform var(--transition); }
    a.row:hover .row-arrow { transform: translateX(6px); }

    /* SoundCloud player under a demo row (secret links work too) */
    .track-embed {
      width: 100%; height: 120px;
      border: 1px solid var(--border);
      border-radius: 6px;
      display: block;
      background: #101010;
      box-shadow: 0 0 24px rgba(244, 244, 242, 0.08);
      margin-bottom: 0.5rem;
    }

    footer {
      border-top: 1px solid var(--border);
      padding: 2rem 4rem;
      display: flex;
      justify-content: space-between;
      font-family: var(--mono);
      font-size: 0.68rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--muted);
    }

    @keyframes marquee { to { transform: translateX(-50%); } }
    .reveal { opacity: 0; transform: translateY(26px); transition: opacity 0.8s ease, transform 0.8s ease; }
    .reveal.visible { opacity: 1; transform: none; }

    @media (max-width: 900px) {
      nav { padding: 1.1rem 1.5rem; }
      header.page-head { padding: 8rem 1.5rem 3rem; }
      section { padding: 4rem 1.5rem 5rem; }
      .row { grid-template-columns: 1fr; gap: 0.6rem; padding: 1.8rem 0.5rem; }
      .row-arrow { display: none; }
      #scrollbar { display: none; }
      footer { flex-direction: column; gap: 0.5rem; text-align: center; padding: 2rem 1.5rem; }
    }
  </style>
  <noscript>
    <style>.reveal { opacity: 1 !important; transform: none !important; } #loader { display: none !important; }</style>
  </noscript>
</head>
<body>

<div id="loader"><span class="loader-text">JCL</span></div>

<div id="progress"></div>
<div id="cursor-dot"></div>
<div id="cursor-ring"><span id="cursor-label"></span></div>
<div id="scrollbar"><div class="sb-thumb"></div></div>

<nav>
  <a class="nav-logo" href="index.php"><img class="nav-logo-img" src="logo.svg" alt="JCL"><span>— demos</span></a>
  <a class="nav-back" href="index.php">← back to site</a>
</nav>

<header class="page-head">
  <div class="bg-word" data-slide="110" aria-hidden="true">Demo</div>
  <div class="head-inner">
    <p class="section-label">// Work in progress</p>
    <h1>Demos &amp;<br><span class="outline">experiments.</span></h1>
    <p class="head-note">Tracks and projects I'm working on right now — unfinished, unpolished and honest. Some may end up on the main page, some won't.</p>
  </div>
</header>

<div class="marquee" aria-hidden="true">
  <div class="marquee-track">
    <?php for ($loop = 0; $loop < 2; $loop++): ?>
      <?php foreach ($marquee_items as $i => $item): ?>
        <span class="<?= $i % 2 === 1 ? 'outline' : '' ?>"><?= htmlspecialchars($item) ?>&nbsp;&nbsp;—</span>
      <?php endforeach; ?>
    <?php endfor; ?>
  </div>
</div>

<section>
  <div class="rows reveal">
    <?php $n = 0; foreach ($demos as $demo): ?>
      <?php if (strpos($demo['title'], 'TODO') === 0) continue; $n++; ?>
      <div class="track">
        <a href="<?= htmlspecialchars($demo['link']) ?>" class="row" target="_blank" rel="noopener" data-cursor="open">
          <span class="row-num"><?= str_pad($n, 2, '0', STR_PAD_LEFT) ?></span>
          <span>
            <span class="row-title"><?= htmlspecialchars($demo['title']) ?></span>
            <span class="row-desc"><?= htmlspecialchars($demo['description']) ?></span>
          </span>
          <span class="status-tag"><?= htmlspecialchars($demo['status']) ?></span>
          <span class="row-arrow">→</span>
        </a>
        <?php if (strpos($demo['link'], 'https://soundcloud.com/') === 0): ?>
          <?php $embed_src = 'https://w.soundcloud.com/player/?url=' . urlencode($demo['link']) . '&color=%23f4f4f2&hide_related=true&show_comments=false&show_user=false&show_reposts=false&visual=false'; ?>
          <iframe class="track-embed" src="<?= htmlspecialchars($embed_src) ?>" title="<?= htmlspecialchars($demo['title']) ?> — player" loading="lazy" scrolling="no" frameborder="no" allow="autoplay"></iframe>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
    <?php if ($n === 0): ?>
      <p style="padding:2rem 1rem; color:var(--muted); font-family:var(--mono); font-size:0.78rem; letter-spacing:0.1em;">// no demos posted yet — new WIP drops land here first</p>
    <?php endif; ?>
  </div>
</section>

<footer>
  <span>&copy; <?= $year ?> <?= htmlspecialchars($name) ?> — demo page</span>
  <a class="nav-back" href="index.php">main site →</a>
</footer>

<script>
  // Scroll-velocity marquee (CSS animation stays as no-JS fallback)
  const tracks = document.querySelectorAll('.marquee-track');
  if (tracks.length && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    tracks.forEach(t => { t.style.animation = 'none'; });
    let lastY = window.scrollY, vel = 0, off = 0;
    (function tick() {
      const y = window.scrollY;
      vel = vel * 0.9 + (y - lastY) * 0.1;
      lastY = y;
      const half = tracks[0].scrollWidth / 2;
      off -= 0.6 + Math.min(Math.abs(vel) * 0.2, 8);
      if (half > 0 && off <= -half) off += half;
      const skew = Math.max(-8, Math.min(8, vel * 0.4));
      tracks.forEach(t => { t.style.transform = 'translateX(' + off + 'px) skewX(' + skew + 'deg)'; });
      requestAnimationFrame(tick);
    })();
  }

  // Intro loader — wipe away shortly after load
  const loader = document.getElementById('loader');
  if (loader) {
    document.body.style.overflow = 'hidden';
    const dismissLoader = () => {
      if (loader.classList.contains('done')) return;
      loader.classList.add('done');
      document.body.style.overflow = '';
      setTimeout(() => loader.remove(), 900);
    };
    if (document.readyState === 'complete') setTimeout(dismissLoader, 400);
    else window.addEventListener('load', () => setTimeout(dismissLoader, 400));
    // max wait — never keep the page hidden behind slow fonts/embeds
    setTimeout(dismissLoader, 1500);
  }

  // Custom cursor — dot follows instantly, ring trails/stretches with speed
  // (trailing disabled under reduced motion), label over data-cursor elements, click pulse
  if (window.matchMedia('(pointer: fine)').matches) {
    document.documentElement.classList.add('custom-cursor');
    const dot = document.getElementById('cursor-dot');
    const ring = document.getElementById('cursor-ring');
    const label = document.getElementById('cursor-label');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let mx = window.innerWidth / 2, my = window.innerHeight / 2, rx = mx, ry = my;
    window.addEventListener('mousemove', e => {
      mx = e.clientX; my = e.clientY;
      dot.style.left = mx + 'px';
      dot.style.top = my + 'px';
      if (reduceMotion) {
        ring.style.left = mx + 'px';
        ring.style.top = my + 'px';
      }
    }, { passive: true });
    if (!reduceMotion) {
      (function cursorTick() {
        const dx = mx - rx, dy = my - ry;
        rx += dx * 0.18;
        ry += dy * 0.18;
        ring.style.left = rx + 'px';
        ring.style.top = ry + 'px';
        const speed = Math.min(Math.sqrt(dx * dx + dy * dy), 40);
        const ang = Math.atan2(dy, dx) * 180 / Math.PI;
        const stretch = 1 + speed * 0.006;
        ring.style.transform = 'translate(-50%, -50%) rotate(' + ang + 'deg) scale(' + stretch + ', ' + (2 - stretch) + ')';
        requestAnimationFrame(cursorTick);
      })();
    }
    document.querySelectorAll('a, button').forEach(el => {
      el.addEventListener('mouseenter', () => {
        const text = el.getAttribute('data-cursor');
        if (text) {
          label.textContent = text;
          ring.classList.add('labeled');
          ring.classList.remove('hovering');
        } else {
          ring.classList.add('hovering');
          ring.classList.remove('labeled');
        }
      });
      el.addEventListener('mouseleave', () => {
        ring.classList.remove('hovering');
        ring.classList.remove('labeled');
      });
    });
    window.addEventListener('mousedown', () => ring.classList.add('clicking'));
    window.addEventListener('mouseup', () => ring.classList.remove('clicking'));
    // hide when the pointer leaves the window or enters an iframe (e.g. SoundCloud player)
    document.addEventListener('mouseleave', () => document.documentElement.classList.add('cursor-off'));
    document.addEventListener('mouseenter', () => document.documentElement.classList.remove('cursor-off'));
    window.addEventListener('blur', () => document.documentElement.classList.add('cursor-off'));
    window.addEventListener('focus', () => document.documentElement.classList.remove('cursor-off'));
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
        observer.unobserve(e.target);
      }
    });
  }, { threshold: 0.12 });
  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

  const sliders = document.querySelectorAll('[data-slide]');
  const progressEl = document.getElementById('progress');

  // Custom scrollbar (desktop only — mobile keeps touch/overlay scrolling)
  const sbThumb = document.querySelector('#scrollbar .sb-thumb');
  if (sbThumb && window.matchMedia('(min-width: 901px)').matches) {
    document.documentElement.classList.add('custom-scrollbar');
  }
  function sbUpdate() {
    if (!sbThumb) return;
    const doc = document.documentElement;
    const vh = window.innerHeight;
    const max = doc.scrollHeight - vh;
    const h = max > 0 ? Math.max(48, vh * (vh / doc.scrollHeight)) : vh;
    sbThumb.style.height = h + 'px';
    sbThumb.style.top = (max > 0 ? (window.scrollY / max) * (vh - h) : 0) + 'px';
  }
  function update() {
    const vh = window.innerHeight;
    if (progressEl) {
      const max = document.documentElement.scrollHeight - vh;
      progressEl.style.width = (max > 0 ? (window.scrollY / max) * 100 : 0) + '%';
    }
    sbUpdate();
    sliders.forEach(el => {
      const r = el.getBoundingClientRect();
      let p = (vh - r.top) / (vh + r.height);
      p = Math.min(1, Math.max(0, p));
      el.style.transform = 'translateX(' + ((p - 0.5) * parseFloat(el.dataset.slide || '80')) + 'px)';
    });
  }
  let ticking = false;
  window.addEventListener('scroll', () => {
    if (!ticking) {
      ticking = true;
      requestAnimationFrame(() => { update(); ticking = false; });
    }
  }, { passive: true });
  window.addEventListener('resize', update);
  update();
</script>

</body>
</html>
