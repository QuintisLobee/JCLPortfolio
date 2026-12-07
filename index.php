<?php
// ── Portfolio configuration — edit these to personalize ─────────────
$name     = "JCL";
$title    = "Music Producer & Developer";
$tagline  = "I produce music and build tech around it — my portfolio for HKU Music & Technology.";
$email    = "quintislobee@gmail.com";
$linkedin = "https://www.linkedin.com/in/quintis-lobée-9b8528250";
$instagram = "https://www.instagram.com/quintisjcl/";
// Public URL — auto-detected from the request when hosted, so og:url/og:image
// are correct without editing. To pin a fixed URL instead, set it directly:
// $site_url = "https://yourname.infinityfreeapp.com";
$site_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http')
          . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost:8000');

$about = "I'm Quintis — aka JCL — a music producer at heart. I spend my days producing tracks, designing sounds and mixing, and I love the technology behind music: DAWs, synths and code. Next to that I design and build for the web, which feeds straight into the tech side of things. That combination is exactly why I'm applying to HKU Music & Technology — and why I don't mind any task, as long as I get to create: new tracks, new sounds, new systems.";

$motivation = "Music has always been my way of thinking. I've been playing instruments since I was 5 years old, and after finding out that digital production was a thing I never wanted anything else with my life. I produce because I love shaping sound into something people feel — and I want to do that professionally. I want to work on unique underground sounds with rhythm from techno and bochka, 2 completely different ways of producing, but I feel like the atmosphere is the same. The music just keeps going, sure there are breaks here and there, but I feel like the music has a certain flow to it. At HKU Music & Technology I want to combine music with the tech side: synthesis, audio programming and interactive sound. I learn fastest when I build real things with real people, so I don't mind the task — I mind not creating. That's why this program fits me: it's where music and engineering meet. And my engineering focus will obviously fall a little short when I start at HKU, but I will use this knowledge for the productions of some sick hardware. Not only do I want to use software to my advantage, but also my passion for creating things for my own use, like own synths, own drumpads, loopstations and effects. I want to teach myself to create these things for myself, because if you create your own sound you use your own gear.";

$motivation_tags = ["Synthesis", "Audio programming", "Interactive sound", "DIY hardware — synths, drum pads, effects", "Underground & techno production"];

$skills = ["PHP", "Python", "HTML", "CSS", "JavaScript", "FL Studio (DAW)", "Guitar", "Piano", "Vocalist"];

$passions = [
    ["title" => "Music production", "description" => "From first beat to final mix — producing tracks is where I switch off and create. I'm planning to study Music & Technology at the HKU to take it further."],
    ["title" => "Fashion", "description" => "Self-expression through clothing — every outfit is a choice that says something about me. The design, the culture, the styling: fashion is a core part of my life, just like my music."],
    ["title" => "Engineering & people", "description" => "New engineering challenges motivate me, and I love building things together with others."],
];

$career = [
    ["period" => "Now", "role" => "Developer & Designer", "place" => "Own projects", "description" => "Designing and building web projects — adding new things to existing systems is my favorite."],
    ["period" => "Now", "role" => "Student — Software Development (MBO, 4-year)", "place" => "Vista College", "description" => "Following a 4-year MBO software development course next to my own projects and music."],
    ["period" => "Upcoming", "role" => "Student — Music & Technology", "place" => "HKU, Utrecht", "description" => "Looking to join the HKU to study Music & Technology — combining code with music."],
];

// "link":  where the track row links to (SoundCloud / YouTube / Spotify)
// "embed": SoundCloud track page URL — renders a playable embed under the row.
//          Works with secret/unlisted links. Leave "" to skip the embed.
$tracks = [
    [
        "title"       => "Scratchmastah (Free DL)",
        "description" => "Latest posted cut — hard schranz/techno, free download on SoundCloud.",
        "tags"        => ["Schranz", "Techno", "Free DL"],
        "link"        => "https://soundcloud.com/quintu-17059766/scratchmastahfree-dl",
        "embed"       => "https://soundcloud.com/quintu-17059766/scratchmastahfree-dl",
    ],
    [
        "title"       => "TODO — Track 2",
        "description" => "Genre, vibe and what you did on it, in one or two sentences.",
        "tags"        => ["TODO — genre"],
        "link"        => "TODO — SoundCloud / YouTube / Spotify link",
        "embed"       => "",
    ],
    [
        "title"       => "TODO — Track 3",
        "description" => "Genre, vibe and what you did on it, in one or two sentences.",
        "tags"        => ["TODO — genre"],
        "link"        => "TODO — SoundCloud / YouTube / Spotify link",
        "embed"       => "",
    ],
];

$marquee_items = ["JCL", "Music", "Fashion", "Beats", "Sound design", "Tech"];

// Show the Music section (and its nav link). Track rows whose title still
// starts with "TODO" are skipped below, so slots can be filled in gradually.
$show_music = true;

$year = date("Y");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Portfolio of <?= htmlspecialchars($name) ?>" />
  <meta name="theme-color" content="#0a0a0a" />
  <link rel="icon" type="image/svg+xml" href="logo.svg" />
  <meta property="og:type" content="website" />
  <meta property="og:title" content="<?= htmlspecialchars($name) ?> — Music Producer & Developer" />
  <meta property="og:description" content="<?= htmlspecialchars($tagline) ?>" />
  <meta property="og:url" content="<?= htmlspecialchars($site_url) ?>/" />
  <meta property="og:image" content="<?= htmlspecialchars($site_url) ?>/og-image.png" />
  <meta name="twitter:card" content="summary_large_image" />
  <title><?= htmlspecialchars($name) ?> — Portfolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
  <style>
    /* ── Reset & Base ─────────────────────────────────────────── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg:        #0a0a0a;
      --surface:   #101010;
      --accent:    #f4f4f2;
      --border:    #232323;
      --text:      #f4f4f2;
      --muted:     #7d7d7d;
      --dim:       #3a3a3a;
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

    /* ── Nav ──────────────────────────────────────────────────── */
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

    .nav-logo {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      font-family: var(--mono);
      font-size: 0.8rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
    }
    .nav-logo-img { height: 34px; width: auto; display: block; transition: filter var(--transition); }
    .nav-logo:hover .nav-logo-img { filter: drop-shadow(0 0 10px rgba(244, 244, 242, 0.55)); }

    .nav-links {
      display: flex;
      gap: 2.2rem;
      list-style: none;
      font-family: var(--mono);
      font-size: 0.72rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
    }
    .nav-links a { position: relative; color: var(--muted); transition: color var(--transition); }
    .nav-links a::after {
      content: '';
      position: absolute; left: 0; bottom: -4px;
      width: 100%; height: 1px;
      background: var(--accent);
      transform: scaleX(0);
      transform-origin: left;
      transition: transform var(--transition);
    }
    .nav-links a:hover { color: var(--text); }
    .nav-links a:hover::after { transform: scaleX(1); }

    .nav-toggle { display: none; }

    /* ── Hero ─────────────────────────────────────────────────── */
    #hero {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 8rem 2rem 6rem;
      position: relative;
      overflow: hidden;
    }

    .hero-eyebrow {
      font-family: var(--mono);
      font-size: 0.72rem;
      letter-spacing: 0.35em;
      text-transform: uppercase;
      color: var(--muted);
      margin-bottom: 2rem;
      animation: fadeUp 0.9s ease both;
    }

    .hero-name {
      font-size: clamp(3.2rem, 12vw, 10rem);
      font-weight: 700;
      line-height: 0.95;
      letter-spacing: -0.03em;
      text-transform: uppercase;
      text-shadow: 0 0 80px rgba(244, 244, 242, 0.14);
      animation: fadeUp 1s 0.1s ease both;
    }
    .hero-name .line { display: block; }
    .hero-name .outline { color: transparent; -webkit-text-stroke: 2px var(--text); }

    .hero-bg {
      position: absolute;
      inset: 0;
      display: flex;
      align-items: center;
      z-index: 0;
      pointer-events: none;
    }
    .hero-bg .bg-word {
      position: static;
      font-size: 40vw;
      -webkit-text-stroke: 1px #262626;
    }
    #hero > *:not(.hero-bg):not(.scroll-hint):not(.eq) { position: relative; z-index: 1; }

    .hero-tagline {
      color: var(--muted);
      max-width: 520px;
      margin: 2rem auto 3rem;
      font-size: 1.05rem;
      animation: fadeUp 1s 0.25s ease both;
    }

    .hero-cta {
      font-family: var(--mono);
      font-size: 0.75rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      border: 1px solid var(--text);
      padding: 0.85rem 2.2rem;
      transition: background var(--transition), color var(--transition);
      animation: fadeUp 1s 0.4s ease both;
    }
    .hero-cta:hover { background: var(--text); color: var(--bg); box-shadow: 0 0 28px var(--glow); }

    .scroll-hint {
      position: absolute;
      bottom: 2rem; left: 50%;
      transform: translateX(-50%);
      font-family: var(--mono);
      font-size: 0.65rem;
      letter-spacing: 0.3em;
      text-transform: uppercase;
      color: var(--muted);
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 0.6rem;
    }
    .scroll-hint::after {
      content: '';
      width: 1px; height: 48px;
      background: var(--muted);
      transform-origin: top;
      animation: drop 1.8s ease-in-out infinite;
    }

    /* hero equalizer bars */
    .eq {
      position: absolute;
      bottom: 6.5rem; left: 50%;
      transform: translateX(-50%);
      display: flex;
      align-items: flex-end;
      gap: 4px;
      height: 34px;
      opacity: 0.55;
      z-index: 0;
      pointer-events: none;
    }
    .eq span {
      width: 3px;
      background: var(--accent);
      box-shadow: 0 0 8px var(--accent);
      transform-origin: bottom;
      animation: eqBounce 1s ease-in-out infinite alternate;
    }
    @keyframes eqBounce {
      from { transform: scaleY(0.15); }
      to   { transform: scaleY(1); }
    }

    /* ── Marquee (scrolling text strip) ───────────────────────── */
    .marquee {
      overflow: hidden;
      border-top: 1px solid var(--border);
      border-bottom: 1px solid var(--border);
      padding: 1.4rem 0;
    }
    .marquee-track {
      display: flex;
      width: max-content;
      animation: marquee 24s linear infinite;
    }
    .marquee-track span {
      font-size: clamp(1.4rem, 3vw, 2.4rem);
      font-weight: 500;
      text-transform: uppercase;
      white-space: nowrap;
      padding-right: 3rem;
    }
    .marquee-track span.outline { color: transparent; -webkit-text-stroke: 1px var(--muted); }
    .marquee:hover .marquee-track { animation-play-state: paused; }

    /* ── Sections ─────────────────────────────────────────────── */
    section {
      position: relative;
      padding: 7rem 4rem;
      max-width: 1200px;
      margin: 0 auto;
      overflow: hidden;
    }

    .bg-word {
      position: absolute;
      top: 3rem; left: 0;
      font-size: 22vw;
      font-weight: 700;
      line-height: 1;
      text-transform: uppercase;
      letter-spacing: -0.02em;
      white-space: nowrap;
      color: transparent;
      -webkit-text-stroke: 1px #1b1b1b;
      pointer-events: none;
      z-index: 0;
      will-change: transform;
    }

    .section-inner { position: relative; z-index: 1; }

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

    .section-title {
      font-size: clamp(2.2rem, 5vw, 4rem);
      font-weight: 500;
      letter-spacing: -0.02em;
      line-height: 1.05;
      margin-bottom: 3.5rem;
    }
    .section-title .outline { color: transparent; -webkit-text-stroke: 1.2px var(--text); text-shadow: 0 0 22px rgba(244, 244, 242, 0.18); }

    /* ── About ────────────────────────────────────────────────── */
    .about-grid {
      display: grid;
      grid-template-columns: 1.2fr 1fr;
      gap: 5rem;
      align-items: start;
    }

    .about-text {
      font-size: clamp(1.15rem, 1.8vw, 1.5rem);
      line-height: 1.6;
    }
    .about-text .w { color: var(--dim); transition: color 0.25s linear; }
    .about-text .w.lit { color: var(--text); }

    .skills-grid { display: flex; flex-wrap: wrap; gap: 0.6rem; }
    .skill-tag {
      font-family: var(--mono);
      font-size: 0.7rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      border: 1px solid var(--border);
      padding: 0.4rem 1rem;
      color: var(--muted);
      transition: background var(--transition), color var(--transition), border-color var(--transition);
    }
    .skill-tag:hover { background: var(--text); color: var(--bg); border-color: var(--text); box-shadow: 0 0 16px rgba(244, 244, 242, 0.25); }

    /* ── Career (simple list) ─────────────────────────────────── */
    .career { margin-top: 4.5rem; }
    .career-list { border-top: 1px solid var(--border); margin-top: 1.2rem; }
    .career-row {
      display: grid;
      grid-template-columns: 9rem 1fr 1.5fr;
      gap: 2rem;
      padding: 1.4rem 0.5rem;
      border-bottom: 1px solid var(--border);
      font-size: 0.9rem;
    }
    .career-period {
      font-family: var(--mono);
      font-size: 0.72rem;
      letter-spacing: 0.08em;
      color: var(--muted);
      padding-top: 0.2rem;
    }
    .career-role { font-weight: 500; }
    .career-place { color: var(--muted); font-size: 0.78rem; font-family: var(--mono); }
    .career-desc { color: var(--muted); font-size: 0.85rem; }

    /* ── Rows (passions & projects) ───────────────────────────── */
    .rows { border-top: 1px solid var(--border); }
    .row {
      position: relative;
      overflow: hidden;
      display: grid;
      gap: 2rem;
      align-items: center;
      padding: 2.2rem 1rem;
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
    a.row:hover::before, .row.link:hover::before { transform: scaleX(1); }
    a.row:hover, .row.link:hover { color: var(--bg); }

    .row-num { font-family: var(--mono); font-size: 0.7rem; color: var(--muted); transition: color var(--transition); }
    .row-title { font-size: clamp(1.4rem, 2.5vw, 2rem); font-weight: 500; letter-spacing: -0.01em; }
    .row-desc { color: var(--muted); font-size: 0.9rem; line-height: 1.6; transition: color var(--transition); }
    a.row:hover .row-num, a.row:hover .row-desc,
    .row.link:hover .row-num, .row.link:hover .row-desc { color: var(--bg); }

    .passion-row { grid-template-columns: 4rem 1fr 1.6fr; }

    .project-row { grid-template-columns: 4rem 2fr 1fr 3rem; }
    .project-main .row-title { display: block; margin-bottom: 0.5rem; }
    .project-main .row-desc { display: block; }
    .project-tags { display: flex; flex-wrap: wrap; gap: 0.4rem; }
    .project-tag {
      font-family: var(--mono);
      font-size: 0.65rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--muted);
      border: 1px solid var(--border);
      padding: 0.2rem 0.6rem;
      transition: color var(--transition), border-color var(--transition);
    }
    a.row:hover .project-tag { color: var(--bg); border-color: #0a0a0a; }
    .project-arrow { font-size: 1.4rem; text-align: right; transition: transform var(--transition); }
    a.row:hover .project-arrow { transform: translateX(6px); }

    /* ── Track embed (SoundCloud player under a track row) ─────── */
    .track-embed {
      width: 100%; height: 120px;
      border: 1px solid var(--border);
      border-radius: 6px;
      display: block;
      background: var(--surface);
      box-shadow: 0 0 24px rgba(244, 244, 242, 0.08);
      margin-bottom: 0.5rem;
    }

    .section-more { margin-top: 2.2rem; }
    .section-more a {
      font-family: var(--mono);
      font-size: 0.72rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--muted);
      transition: color var(--transition);
    }
    .section-more a:hover { color: var(--text); }

    /* ── Contact ──────────────────────────────────────────────── */
    #contact { text-align: center; padding-bottom: 8rem; }
    .contact-email {
      display: inline-block;
      font-size: clamp(1.4rem, 3.5vw, 2.6rem);
      font-weight: 500;
      letter-spacing: -0.01em;
      border-bottom: 1px solid var(--border);
      padding-bottom: 0.4rem;
      margin-bottom: 3rem;
      transition: border-color var(--transition);
    }
    .contact-email:hover { border-color: var(--text); text-shadow: 0 0 24px rgba(244, 244, 242, 0.35); }

    .social-links {
      display: flex;
      justify-content: center;
      gap: 2.5rem;
      font-family: var(--mono);
      font-size: 0.72rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
    }
    .social-links a { color: var(--muted); transition: color var(--transition); }
    .social-links a:hover { color: var(--text); }

    /* ── Footer ───────────────────────────────────────────────── */
    footer {
      border-top: 1px solid var(--border);
      padding: 2rem 4rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-family: var(--mono);
      font-size: 0.68rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--muted);
    }

    /* ── Animations ───────────────────────────────────────────── */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(28px); }
      to   { opacity: 1; transform: none; }
    }
    @keyframes marquee {
      to { transform: translateX(-50%); }
    }
    @keyframes drop {
      0%   { transform: scaleY(0); opacity: 1; }
      45%  { transform: scaleY(1); opacity: 1; }
      100% { transform: scaleY(1); opacity: 0; }
    }

    .reveal {
      opacity: 0;
      transform: translateY(26px);
      transition: opacity 0.8s ease, transform 0.8s ease;
    }
    .reveal.visible { opacity: 1; transform: none; }

    /* ── Responsive ───────────────────────────────────────────── */
    @media (max-width: 900px) {
      nav { padding: 1.1rem 1.5rem; gap: 1rem; }

      .nav-toggle {
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 6px;
        width: 40px; height: 40px;
        padding: 9px;
        background: none;
        border: 1px solid var(--border);
        cursor: pointer;
        flex-shrink: 0;
      }
      .nav-toggle span {
        display: block;
        height: 1px; width: 100%;
        background: var(--text);
        transition: transform var(--transition);
      }
      .nav-toggle.open span:nth-child(1) { transform: translateY(3.5px) rotate(45deg); }
      .nav-toggle.open span:nth-child(2) { transform: translateY(-3.5px) rotate(-45deg); }

      .nav-links {
        position: absolute;
        top: 100%; left: 0; right: 0;
        display: none;
        flex-direction: column;
        gap: 0;
        padding: 0.4rem 1.5rem 1.2rem;
        background: rgba(10, 10, 10, 0.97);
        border-bottom: 1px solid var(--border);
      }
      .nav-links.open { display: flex; }
      .nav-links li { border-bottom: 1px solid var(--border); }
      .nav-links li:last-child { border-bottom: 0; }
      .nav-links a { display: block; padding: 0.9rem 0; font-size: 0.78rem; }
      .nav-links a::after { display: none; }

      section { padding: 5rem 1.5rem; }
      .about-grid { grid-template-columns: 1fr; gap: 3rem; }
      .career-row { grid-template-columns: 1fr; gap: 0.3rem; }
      .passion-row, .project-row { grid-template-columns: 1fr; gap: 0.6rem; padding: 1.8rem 0.5rem; }
      .project-arrow { display: none; }
      #scrollbar { display: none; }
      .bg-word { font-size: 34vw; }
      footer { flex-direction: column; gap: 0.5rem; text-align: center; padding: 2rem 1.5rem; }
    }

  </style>
  <noscript>
    <style>
      .reveal { opacity: 1 !important; transform: none !important; }
      .about-text .w { color: var(--text) !important; }
      #loader { display: none !important; }
    </style>
  </noscript>
</head>
<body>

<div id="loader"><span class="loader-text">JCL</span></div>

<div id="progress"></div>
<div id="cursor-dot"></div>
<div id="cursor-ring"><span id="cursor-label"></span></div>
<div id="scrollbar"><div class="sb-thumb"></div></div>

<!-- ── Navigation ─────────────────────────────────────────────── -->
<nav>
  <a class="nav-logo" href="index.php"><img class="nav-logo-img" src="logo.svg" alt="JCL"></a>
  <ul class="nav-links" id="nav-links">
    <li><a href="#about">About</a></li>
    <li><a href="#motivation">Why HKU</a></li>
    <li><a href="#passions">Passions</a></li>
    <li><a href="fashion.php">Fashion</a></li>
    <?php if ($show_music): ?>
    <li><a href="#music">Music</a></li>
    <?php endif; ?>
    <li><a href="demo.php">Demos</a></li>
    <li><a href="#contact">Contact</a></li>
  </ul>
  <button class="nav-toggle" id="nav-toggle" aria-label="Menu" aria-expanded="false" aria-controls="nav-links">
    <span></span><span></span>
  </button>
</nav>

<!-- ── Hero ───────────────────────────────────────────────────── -->
<header id="hero">
  <div class="hero-bg"><div class="bg-word" data-slide="160" aria-hidden="true">JCL</div></div>
  <p class="hero-eyebrow"><?= htmlspecialchars($title) ?></p>
  <h1 class="hero-name">
    <?php $parts = explode(' ', trim($name)); ?>
    <span class="line"><?= htmlspecialchars($parts[0]) ?></span>
    <?php if (count($parts) > 1): ?>
      <span class="line outline"><?= htmlspecialchars(implode(' ', array_slice($parts, 1))) ?></span>
    <?php endif; ?>
  </h1>
  <p class="hero-tagline"><?= htmlspecialchars($tagline) ?></p>
  <a href="<?= $show_music ? '#music' : 'demo.php' ?>" class="hero-cta" data-cursor="go"><?= $show_music ? 'Listen ↓' : 'WIP ↓' ?></a>
  <div class="eq" id="eq" aria-hidden="true"></div>
  <span class="scroll-hint">scroll</span>
</header>

<!-- ── Marquee ────────────────────────────────────────────────── -->
<div class="marquee" aria-hidden="true">
  <div class="marquee-track">
    <?php for ($loop = 0; $loop < 2; $loop++): ?>
      <?php foreach ($marquee_items as $i => $item): ?>
        <span class="<?= $i % 2 === 1 ? 'outline' : '' ?>"><?= htmlspecialchars($item) ?>&nbsp;&nbsp;—</span>
      <?php endforeach; ?>
    <?php endfor; ?>
  </div>
</div>

<!-- ── About ──────────────────────────────────────────────────── -->
<section id="about">
  <div class="bg-word" data-slide="120" aria-hidden="true">About</div>
  <div class="section-inner">
    <div class="reveal">
      <p class="section-label">// 01 — About</p>
      <h2 class="section-title">A bit about<br><span class="outline">who I am.</span></h2>
    </div>
    <div class="about-grid reveal">
      <p class="about-text"><?= htmlspecialchars($about) ?></p>
      <div>
        <p class="section-label" style="margin-bottom:1.2rem;">// Skills</p>
        <div class="skills-grid">
          <?php foreach ($skills as $skill): ?>
            <span class="skill-tag"><?= htmlspecialchars($skill) ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <div class="career reveal">
      <p class="section-label">// Career</p>
      <div class="career-list">
        <?php foreach ($career as $job): ?>
          <div class="career-row">
            <span class="career-period"><?= htmlspecialchars($job['period']) ?></span>
            <span>
              <span class="career-role"><?= htmlspecialchars($job['role']) ?></span><br>
              <span class="career-place"><?= htmlspecialchars($job['place']) ?></span>
            </span>
            <span class="career-desc"><?= htmlspecialchars($job['description']) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ── Motivation ─────────────────────────────────────────────── -->
<section id="motivation">
  <div class="bg-word" data-slide="-100" aria-hidden="true">Why</div>
  <div class="section-inner">
    <div class="reveal">
      <p class="section-label">// 02 — Motivation</p>
      <h2 class="section-title">Why<br><span class="outline">HKU.</span></h2>
    </div>
    <div class="reveal">
      <p class="about-text"><?= htmlspecialchars($motivation) ?></p>
      <p class="section-label" style="margin:3rem 0 1.2rem;">// What I want to learn</p>
      <div class="skills-grid">
        <?php foreach ($motivation_tags as $tag): ?>
          <span class="skill-tag"><?= htmlspecialchars($tag) ?></span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ── Passions ───────────────────────────────────────────────── -->
<section id="passions">
  <div class="bg-word" data-slide="-140" aria-hidden="true">Love</div>
  <div class="section-inner">
    <div class="reveal">
      <p class="section-label">// 03 — Passions</p>
      <h2 class="section-title">Things I<br><span class="outline">love doing.</span></h2>
    </div>
    <div class="rows reveal">
      <?php foreach ($passions as $i => $passion): ?>
        <div class="row passion-row">
          <span class="row-num"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span>
          <span class="row-title"><?= htmlspecialchars($passion['title']) ?></span>
          <span class="row-desc"><?= htmlspecialchars($passion['description']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── Marquee ────────────────────────────────────────────────── -->
<div class="marquee" aria-hidden="true">
  <div class="marquee-track">
    <?php for ($loop = 0; $loop < 2; $loop++): ?>
      <?php foreach ($marquee_items as $i => $item): ?>
        <span class="<?= $i % 2 === 1 ? 'outline' : '' ?>"><?= htmlspecialchars($item) ?>&nbsp;&nbsp;—</span>
      <?php endforeach; ?>
    <?php endfor; ?>
  </div>
</div>

<!-- ── Work ───────────────────────────────────────────────────── -->
<?php if ($show_music): ?>
<section id="music">
  <div class="bg-word" data-slide="100" aria-hidden="true">Music</div>
  <div class="section-inner">
    <div class="reveal">
      <p class="section-label">// 04 — Music</p>
      <h2 class="section-title">Selected<br><span class="outline">tracks.</span></h2>
    </div>
    <div class="rows reveal">
      <?php $n = 0; foreach ($tracks as $track): ?>
        <?php if (strpos($track['title'], 'TODO') === 0) continue; $n++; ?>
        <div class="track">
          <a href="<?= htmlspecialchars($track['link']) ?>" class="row project-row" target="_blank" rel="noopener" data-cursor="open">
            <span class="row-num"><?= str_pad($n, 2, '0', STR_PAD_LEFT) ?></span>
            <span class="project-main">
              <span class="row-title"><?= htmlspecialchars($track['title']) ?></span>
              <span class="row-desc"><?= htmlspecialchars($track['description']) ?></span>
            </span>
            <span class="project-tags">
              <?php foreach ($track['tags'] as $tag): ?>
                <span class="project-tag"><?= htmlspecialchars($tag) ?></span>
              <?php endforeach; ?>
            </span>
            <span class="project-arrow">→</span>
          </a>
          <?php if (!empty($track['embed'])): ?>
            <?php $embed_src = 'https://w.soundcloud.com/player/?url=' . urlencode($track['embed']) . '&color=%23f4f4f2&hide_related=true&show_comments=false&show_user=false&show_reposts=false&visual=false'; ?>
            <iframe class="track-embed" src="<?= htmlspecialchars($embed_src) ?>" title="<?= htmlspecialchars($track['title']) ?> — player" loading="lazy" scrolling="no" frameborder="no" allow="autoplay"></iframe>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <p class="section-more reveal"><a href="demo.php">→ works in progress &amp; experiments</a></p>
  </div>
</section>
<?php endif; ?>

<!-- ── Contact ────────────────────────────────────────────────── -->
<section id="contact">
  <div class="bg-word" data-slide="80" aria-hidden="true">Hello</div>
  <div class="section-inner reveal">
    <p class="section-label">// 05 — Contact</p>
    <h2 class="section-title">Let's work<br><span class="outline">together.</span></h2>
    <a href="mailto:<?= htmlspecialchars($email) ?>" class="contact-email" data-cursor="mail"><?= htmlspecialchars($email) ?></a>
    <div class="social-links">
      <a href="<?= htmlspecialchars($linkedin) ?>" target="_blank" rel="noopener">LinkedIn</a>
      <a href="<?= htmlspecialchars($instagram) ?>" target="_blank" rel="noopener">Instagram</a>
    </div>
  </div>
</section>

<!-- ── Footer ─────────────────────────────────────────────────── -->
<footer>
  <span>&copy; <?= $year ?> <?= htmlspecialchars($name) ?></span>
  <span>Built with PHP &amp; vanilla JS</span>
</footer>

<script>
  // Mobile nav toggle
  const navToggle = document.getElementById('nav-toggle');
  const navLinks = document.getElementById('nav-links');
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
  navToggle.addEventListener('click', () => {
    const open = navLinks.classList.toggle('open');
    navToggle.classList.toggle('open', open);
    navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
  navLinks.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
    navLinks.classList.remove('open');
    navToggle.classList.remove('open');
    navToggle.setAttribute('aria-expanded', 'false');
  }));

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

  // Reveal sections on scroll
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
        observer.unobserve(e.target);
      }
    });
  }, { threshold: 0.12 });
  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

  // Split the big statement texts into words for the scroll-text effect
  const wordBlocks = [];
  document.querySelectorAll('.about-text').forEach(el => {
    const words = el.textContent.trim().split(/\s+/);
    el.textContent = '';
    const spans = [];
    words.forEach(w => {
      const s = document.createElement('span');
      s.className = 'w';
      s.textContent = w;
      el.appendChild(s);
      el.appendChild(document.createTextNode(' '));
      spans.push(s);
    });
    wordBlocks.push({ el, spans, lastLit: -1 });
  });

  // Scroll-linked animations: word-by-word reveal + sliding background words
  const sliders = document.querySelectorAll('[data-slide]');

  function update() {
    const vh = window.innerHeight;

    if (progressEl) {
      const max = document.documentElement.scrollHeight - vh;
      progressEl.style.width = (max > 0 ? (window.scrollY / max) * 100 : 0) + '%';
    }
    sbUpdate();

    wordBlocks.forEach(block => {
      const r = block.el.getBoundingClientRect();
      let p = (vh * 0.85 - r.top) / (r.height + vh * 0.35);
      p = Math.min(1, Math.max(0, p));
      const lit = Math.round(p * block.spans.length);
      if (lit !== block.lastLit) {
        block.spans.forEach((w, i) => w.classList.toggle('lit', i < lit));
        block.lastLit = lit;
      }
    });

    sliders.forEach(el => {
      const r = el.getBoundingClientRect();
      let p = (vh - r.top) / (vh + r.height);
      p = Math.min(1, Math.max(0, p));
      const speed = parseFloat(el.dataset.slide || '80');
      el.style.transform = 'translateX(' + ((p - 0.5) * speed) + 'px)';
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

  // Hero: background word drifts away from the mouse
  const heroBg = document.querySelector('.hero-bg');
  if (heroBg && window.matchMedia('(pointer: fine)').matches && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    let tx = 0, ty = 0, cx = 0, cy = 0;
    window.addEventListener('mousemove', e => {
      tx = (e.clientX / window.innerWidth - 0.5) * -30;
      ty = (e.clientY / window.innerHeight - 0.5) * -18;
    }, { passive: true });
    (function heroTick() {
      cx += (tx - cx) * 0.06;
      cy += (ty - cy) * 0.06;
      heroBg.style.transform = 'translate(' + cx + 'px, ' + cy + 'px)';
      requestAnimationFrame(heroTick);
    })();
  }

  // Hero: equalizer bars (populated here so markup stays clean)
  const eq = document.getElementById('eq');
  if (eq && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    for (let i = 0; i < 28; i++) {
      const bar = document.createElement('span');
      bar.style.height = (10 + Math.random() * 24) + 'px';
      bar.style.animationDuration = (0.6 + Math.random() * 0.9) + 's';
      bar.style.animationDelay = (-Math.random() * 1.5) + 's';
      eq.appendChild(bar);
    }
  }
</script>

</body>
</html>
