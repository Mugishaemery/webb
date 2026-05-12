<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Smart TaxPark — Musanze Team Portfolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet" />

  <style>
    /* ══════════════════════════════════════════════════
       Smart TaxiPark — All-in-One Stylesheet
       Palette : Deep charcoal · Saffron yellow · Ivory
       Fonts   : Syne (display) · DM Sans (body)
       Layout  : CSS Grid (page) + Flexbox (components)
       Breaks  : 480px / 768px / 1024px
    ══════════════════════════════════════════════════ */

    /* 1. CSS Custom Properties */
    :root {
      --c-bg:          #0c0c0c;
      --c-surface:     #141414;
      --c-surface-2:   #1c1c1c;
      --c-border:      #272727;
      --c-text:        #f0ede8;
      --c-muted:       #7a7672;
      --c-accent:      #f5c100;
      --c-accent-dk:   #c49a00;
      --c-accent-glow: rgba(245,193,0,0.13);
      --c-green:       #3ddc84;
      --c-red:         #ff5252;
      --font-d: 'Syne', sans-serif;
      --font-b: 'DM Sans', sans-serif;
      --sp-xs: .5rem;  --sp-sm: 1rem;
      --sp-md: 2rem;   --sp-lg: 4rem;
      --sp-xl: 7rem;
      --max-w: 1200px;
      --r: 12px;  --r-lg: 20px;
      --ease: cubic-bezier(.16,1,.3,1);
    }

    /* 2. Reset */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; font-size: 16px; }
    body {
      background: var(--c-bg);
      color: var(--c-text);
      font-family: var(--font-b);
      font-weight: 400;
      line-height: 1.7;
      -webkit-font-smoothing: antialiased;
      overflow-x: hidden;
    }
    img { max-width: 100%; display: block; }
    a  { color: var(--c-accent); text-decoration: none; transition: opacity .2s; }
    a:hover { opacity: .8; }
    ul { list-style: none; }

    /* 3. Typography */
    h1,h2,h3,h4 { font-family: var(--font-d); font-weight: 700; line-height: 1.15; letter-spacing: -.02em; }
    h1 { font-size: clamp(2.2rem,6vw,4.2rem); font-weight: 800; }
    h2 { font-size: clamp(1.7rem,4vw,2.7rem); }
    h3 { font-size: 1.1rem; font-weight: 600; }
    .body-text { font-size: 1.05rem; color: #b0aca6; line-height: 1.85; max-width: 62ch; }

    /* 4. Utilities */
    .tag {
      display: inline-block;
      font-family: var(--font-d);
      font-size: .72rem; font-weight: 700;
      letter-spacing: .18em; text-transform: uppercase;
      color: var(--c-accent); border: 1px solid var(--c-accent);
      padding: .3em .85em; border-radius: 100px;
      margin-bottom: var(--sp-sm);
    }
    .inner {
      max-width: var(--max-w);
      margin: 0 auto;
      padding: var(--sp-xl) var(--sp-md);
    }
    .sec-intro { color: var(--c-muted); font-size: 1.05rem; margin-top: -.5rem; margin-bottom: var(--sp-md); }

    /* 5. Buttons */
    .btn {
      display: inline-block;
      font-family: var(--font-d); font-weight: 700; font-size: .95rem;
      padding: .85em 2em; border-radius: 8px; cursor: pointer;
      border: 2px solid transparent; transition: all .25s var(--ease);
      text-align: center; letter-spacing: .02em;
    }
    .btn-p  { background: var(--c-accent); color: #0c0c0c; border-color: var(--c-accent); }
    .btn-p:hover { background: transparent; color: var(--c-accent); opacity: 1; }
    .btn-g  { background: transparent; color: var(--c-text); border-color: var(--c-border); }
    .btn-g:hover { border-color: var(--c-accent); color: var(--c-accent); opacity: 1; }
    .full   { width: 100%; }

    /* 6. Header */
    .site-header {
      position: fixed; top: 0; left: 0; right: 0; z-index: 100;
      background: rgba(12,12,12,.88);
      backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);
      border-bottom: 1px solid var(--c-border);
    }
    .h-inner {
      max-width: var(--max-w); margin: 0 auto;
      padding: 1rem var(--sp-md);
      display: flex; align-items: center; justify-content: space-between; gap: var(--sp-md);
    }
    .logo { display: flex; align-items: center; gap: .5rem; font-family: var(--font-d); font-size: 1.1rem; color: var(--c-text); white-space: nowrap; }
    .logo-icon { font-size: 1.4rem; }
    .logo strong { color: var(--c-accent); }
    .nav-list { display: flex; align-items: center; gap: .25rem; }
    .nav-a {
      color: var(--c-muted); font-family: var(--font-d); font-size: .9rem; font-weight: 600;
      padding: .45em 1em; border-radius: 6px; transition: all .2s; letter-spacing: .02em;
    }
    .nav-a:hover { color: var(--c-text); background: var(--c-surface-2); opacity: 1; }
    .nav-cta { background: var(--c-accent); color: #0c0c0c !important; margin-left: .5rem; }
    .nav-cta:hover { background: var(--c-accent-dk); opacity: 1; }
    .nav-toggle {
      display: none; flex-direction: column; gap: 5px;
      background: none; border: none; cursor: pointer; padding: 4px;
    }
    .nav-toggle span { display: block; width: 24px; height: 2px; background: var(--c-text); border-radius: 2px; transition: all .3s; }

    /* 7. Hero */
    #hero {
      min-height: 100vh;
      display: grid; grid-template-columns: 1fr 1fr;
      align-items: center; gap: var(--sp-lg);
      max-width: var(--max-w); margin: 0 auto;
      padding: calc(var(--sp-xl) + 4rem) var(--sp-md) var(--sp-xl);
      position: relative;
    }
    .hero-grid-bg {
      position: fixed; inset: 0;
      background-image:
        linear-gradient(rgba(245,193,0,.035) 1px, transparent 1px),
        linear-gradient(90deg, rgba(245,193,0,.035) 1px, transparent 1px);
      background-size: 60px 60px;
      pointer-events: none; z-index: 0;
    }
    .hero-content { position: relative; z-index: 1; }
    .hero-badge {
      display: inline-flex; align-items: center; gap: .5rem;
      font-size: .8rem; font-weight: 500; color: var(--c-accent);
      background: var(--c-accent-glow);
      border: 1px solid rgba(245,193,0,.3);
      padding: .4em 1em; border-radius: 100px;
      margin-bottom: var(--sp-md); letter-spacing: .05em;
    }
    .hero-title { display: flex; flex-direction: column; margin-bottom: var(--sp-md); }
    .hero-title .line { display: block; }
    .hero-title .accent { color: var(--c-accent); }
    .hero-sub { font-size: 1.1rem; color: #b0aca6; line-height: 1.8; margin-bottom: var(--sp-md); max-width: 52ch; }
    .hero-actions { display: flex; gap: 1rem; flex-wrap: wrap; margin-bottom: var(--sp-lg); }
    .hero-stats { display: flex; gap: var(--sp-md); flex-wrap: wrap; border-top: 1px solid var(--c-border); padding-top: var(--sp-md); }
    .stat { display: flex; flex-direction: column; gap: .2rem; }
    .stat-num { font-family: var(--font-d); font-size: 1.8rem; font-weight: 800; color: var(--c-accent); line-height: 1; }
    .stat-label { font-size: .8rem; color: var(--c-muted); max-width: 12ch; }
    .hero-visual { display: flex; justify-content: center; align-items: center; position: relative; z-index: 1; }

    /* Phone mockup */
    .phone {
      width: 400px; height: 510px;
      background: #181818; border-radius: 40px;
      border: 2px solid var(--c-border);
      padding: 16px;
      box-shadow: 0 0 0 8px #0c0c0c, 0 0 55px rgba(245,193,0,.18), 0 40px 80px rgba(0,0,0,.6);
      animation: float 4s ease-in-out infinite;
      position: relative;
    }
    .phone::before {
      content: ''; position: absolute; top: 14px; left: 50%; transform: translateX(-50%);
      width: 76px; height: 4px; background: var(--c-border); border-radius: 4px;
    }
    .phone-screen {
      background: #0e0e0e; border-radius: 28px; height: 100%;
      overflow: hidden; padding: 28px 14px 14px;
      display: flex; flex-direction: column; gap: 14px;
    }
    .app-bar { font-family: var(--font-d); font-weight: 700; font-size: .82rem; color: var(--c-accent); text-align: center; padding-bottom: 10px; border-bottom: 1px solid var(--c-border); }
    .r-card { background: var(--c-surface-2); border-radius: 10px; padding: 11px; }
    .r-label { font-size: .63rem; color: var(--c-muted); margin-bottom: 3px; }
    .r-val { font-size: .78rem; font-weight: 500; color: var(--c-text); }
    .fare-box { background: var(--c-accent-glow); border: 1px solid rgba(245,193,0,.3); border-radius: 10px; padding: 14px; display: flex; flex-direction: column; align-items: center; }
    .f-lbl { font-size: .63rem; color: var(--c-accent); letter-spacing: .1em; text-transform: uppercase; }
    .f-amt { font-family: var(--font-d); font-size: 1.5rem; font-weight: 800; color: var(--c-accent); }
    .ci-btn { background: var(--c-green); color: #0c0c0c; font-family: var(--font-d); font-weight: 700; font-size: .8rem; text-align: center; padding: 11px; border-radius: 10px; }
    .rating-row { display: flex; justify-content: space-between; align-items: center; background: var(--c-surface-2); border-radius: 10px; padding: 10px 12px; }
    .r-name { font-size: .72rem; color: var(--c-text); font-weight: 500; }
    .stars { color: var(--c-accent); font-size: .75rem; letter-spacing: 1px; }
    @keyframes float { 0%,100%{ transform: translateY(0) rotate(-1deg); } 50%{ transform: translateY(-12px) rotate(1deg); } }

    /* 8. Problem */
    #problem { border-top: 1px solid var(--c-border); background: var(--c-surface); }
    .two-col { display: grid; grid-template-columns: 1fr 2fr; gap: var(--sp-lg); align-items: start; }
    .col-label h2 { font-size: clamp(1.4rem,3vw,1.9rem); margin-top: var(--sp-sm); }
    .p-cards { display: flex; flex-wrap: wrap; gap: var(--sp-sm); margin-top: var(--sp-md); }
    .p-card {
      flex: 1 1 220px;
      background: var(--c-surface-2); border: 1px solid var(--c-border);
      border-radius: var(--r); padding: var(--sp-md);
      transition: border-color .3s, transform .3s var(--ease);
    }
    .p-card:hover { border-color: var(--c-accent); transform: translateY(-4px); }
    .p-icon { font-size: 1.8rem; margin-bottom: var(--sp-sm); }
    .p-card h3 { margin-bottom: .5rem; font-size: 1rem; }
    .p-card p { font-size: .88rem; color: var(--c-muted); line-height: 1.65; }

    /* 9. Solution */
    #solution { border-top: 1px solid var(--c-border); }
    #solution h2 { margin-top: var(--sp-sm); margin-bottom: var(--sp-md); }
    .sol-grid { display: grid; grid-template-columns: 1fr 1fr; gap: var(--sp-lg); align-items: start; margin-bottom: var(--sp-lg); }
    .feat-list { margin-top: var(--sp-md); display: flex; flex-direction: column; gap: .75rem; }
    .feat-list li { font-size: .95rem; color: var(--c-text); display: flex; gap: .75rem; align-items: flex-start; }
    .flow { display: flex; flex-direction: column; gap: 0; }
    .f-step {
      display: flex; align-items: flex-start; gap: 1rem;
      padding: var(--sp-sm) var(--sp-md);
      border: 1px solid var(--c-border); border-radius: var(--r);
      background: var(--c-surface); transition: all .3s;
    }
    .f-step:hover { border-color: var(--c-accent); background: var(--c-accent-glow); }
    .f-step.hl { border-color: var(--c-accent); background: var(--c-accent-glow); }
    .f-num { font-family: var(--font-d); font-size: 1.35rem; font-weight: 800; color: var(--c-accent); min-width: 2.4rem; line-height: 1; padding-top: 3px; }
    .f-txt { font-size: .88rem; color: var(--c-text); line-height: 1.5; }
    .f-txt strong { display: block; margin-bottom: 2px; }
    .f-arrow { text-align: center; color: var(--c-accent); font-size: 1.1rem; padding: 3px 0 3px 1rem; }
    .val-bar {
      display: flex; align-items: center; justify-content: center;
      gap: var(--sp-md); flex-wrap: wrap;
      border: 1px solid var(--c-border); border-radius: var(--r-lg);
      padding: var(--sp-md) var(--sp-lg); background: var(--c-surface);
    }
    .v-item { display: flex; flex-direction: column; align-items: center; text-align: center; gap: .3rem; }
    .v-head { font-family: var(--font-d); font-weight: 700; font-size: 1.1rem; color: var(--c-accent); }
    .v-sub  { font-size: .86rem; color: var(--c-muted); max-width: 18ch; }
    .v-div  { font-size: 2rem; color: var(--c-border); user-select: none; }

    /* 10. Team */
    #team { border-top: 1px solid var(--c-border); background: var(--c-surface); }
    #team h2 { margin-top: var(--sp-sm); }
    .team-grid { display: flex; flex-wrap: wrap; gap: var(--sp-md); margin-top: var(--sp-lg); }
    .team-card {
      flex: 1 1 300px;
      background: var(--c-surface-2); border: 1px solid var(--c-border);
      border-radius: var(--r-lg); padding: var(--sp-md);
      display: flex; flex-direction: column; align-items: center;
      text-align: center; gap: var(--sp-sm);
      transition: border-color .3s, transform .3s var(--ease), box-shadow .3s;
      cursor: default;
    }
    .team-card:hover { border-color: var(--c-accent); transform: translateY(-6px); box-shadow: 0 12px 40px rgba(245,193,0,.1); }
    .team-card img {
      width: 120px; height: 120px; border-radius: 50%;
      max-width: 150px; object-fit: cover;
      border: 3px solid var(--c-border);
      transition: border-color .25s, box-shadow .25s;
    }
    .team-card img.hovered,
    .team-card:hover img {
      border-color: var(--c-accent);
      box-shadow: 0 0 0 4px var(--c-accent-glow);
    }
    .m-name { font-family: var(--font-d); font-size: 1.1rem; font-weight: 700; color: var(--c-text); }
    .m-role {
      display: inline-block; font-size: .7rem; font-weight: 700;
      letter-spacing: .12em; text-transform: uppercase;
      color: var(--c-accent); background: var(--c-accent-glow);
      padding: .3em .9em; border-radius: 100px;
    }
    .m-bio { font-size: .86rem; color: var(--c-muted); line-height: 1.65; }
    .m-contrib {
      font-size: .81rem; color: var(--c-text);
      background: var(--c-surface); border-left: 3px solid var(--c-accent);
      padding: .6em .9em; border-radius: 0 8px 8px 0;
      text-align: left; width: 100%;
    }
    .m-contrib strong { display: block; font-size: .68rem; text-transform: uppercase; letter-spacing: .1em; color: var(--c-accent); margin-bottom: .25rem; }

    /* 11. Contact */
    #contact { border-top: 1px solid var(--c-border); }
    .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: var(--sp-lg); align-items: start; }
    .contact-copy h2 { margin-top: var(--sp-sm); margin-bottom: var(--sp-md); }
    .c-info { font-style: normal; margin-top: var(--sp-md); display: flex; flex-direction: column; gap: .5rem; font-size: .95rem; color: var(--c-muted); }
    .c-info a { color: var(--c-accent); }
    .form-wrap { background: var(--c-surface); border: 1px solid var(--c-border); border-radius: var(--r-lg); padding: var(--sp-md); }
    .form-group { display: flex; flex-direction: column; gap: .4rem; margin-bottom: var(--sp-sm); }
    label { font-family: var(--font-d); font-size: .84rem; font-weight: 600; color: var(--c-text); letter-spacing: .02em; }
    input, textarea {
      background: var(--c-surface-2); border: 1px solid var(--c-border);
      border-radius: 8px; padding: .75em 1em;
      color: var(--c-text); font-family: var(--font-b); font-size: .95rem;
      width: 100%; transition: border-color .2s, box-shadow .2s; resize: vertical;
    }
    input:focus, textarea:focus { outline: none; border-color: var(--c-accent); box-shadow: 0 0 0 3px var(--c-accent-glow); }
    input.invalid, textarea.invalid { border-color: var(--c-red); box-shadow: 0 0 0 3px rgba(255,82,82,.15); }
    input.valid,   textarea.valid   { border-color: var(--c-green); }
    .f-err { font-size: .79rem; color: var(--c-red); min-height: 1.2em; display: block; }
    .f-success {
      background: rgba(61,220,132,.12); border: 1px solid rgba(61,220,132,.4);
      color: var(--c-green); border-radius: var(--r); padding: 1em 1.25em;
      font-weight: 500; margin-bottom: var(--sp-sm);
      display: flex; align-items: center; gap: .5rem;
    }

    /* 12. Footer */
    .site-footer { border-top: 1px solid var(--c-border); background: var(--c-surface); }
    .foot-grid {
      max-width: var(--max-w); margin: 0 auto;
      padding: var(--sp-lg) var(--sp-md) var(--sp-md);
      display: grid; grid-template-columns: 2fr 1fr 1fr; gap: var(--sp-lg);
    }
    .foot-brand p { margin-top: var(--sp-sm); font-size: .86rem; color: var(--c-muted); max-width: 30ch; line-height: 1.65; }
    .foot-col h3 { font-size: .78rem; text-transform: uppercase; letter-spacing: .12em; color: var(--c-muted); margin-bottom: var(--sp-sm); font-weight: 600; }
    .foot-col ul { display: flex; flex-direction: column; gap: .5rem; }
    .foot-col a { color: var(--c-muted); font-size: .88rem; transition: color .2s; }
    .foot-col a:hover { color: var(--c-accent); opacity: 1; }
    .foot-bottom { max-width: var(--max-w); margin: 0 auto; padding: var(--sp-sm) var(--sp-md); border-top: 1px solid var(--c-border); }
    .foot-bottom p { font-size: .78rem; color: var(--c-muted); line-height: 1.9; }

    /* ── Responsive 1024px ── */
    @media (max-width: 1024px) {
      :root { --sp-xl: 5rem; }
      #hero { grid-template-columns: 1fr; text-align: center; padding-top: calc(5rem + 4rem); min-height: auto; }
      .hero-content { display: flex; flex-direction: column; align-items: center; }
      .hero-visual { margin-top: var(--sp-md); }
      .hero-stats { justify-content: center; }
      .hero-actions { justify-content: center; }
      .body-text, .hero-sub { margin-left: auto; margin-right: auto; }
      .two-col  { grid-template-columns: 1fr; }
      .sol-grid { grid-template-columns: 1fr; }
      .contact-grid { grid-template-columns: 1fr; }
      .foot-grid { grid-template-columns: 1fr 1fr; }
      .foot-brand { grid-column: 1 / -1; }
    }

    /* ── Responsive 768px ── */
    @media (max-width: 768px) {
      :root { --sp-xl: 3.5rem; --sp-lg: 2.5rem; --sp-md: 1.5rem; }
      .nav-list {
        display: none; position: absolute; top: 100%; left: 0; right: 0;
        background: var(--c-surface); border-bottom: 1px solid var(--c-border);
        flex-direction: column; padding: var(--sp-sm); gap: .25rem;
      }
      .nav-list.open { display: flex; }
      .nav-toggle { display: flex; }
      .nav-a { display: block; text-align: center; padding: .75em 1em; }
      .site-header { position: relative; }
      .val-bar { flex-direction: column; }
      .v-div { display: none; }
      .foot-grid { grid-template-columns: 1fr; gap: var(--sp-md); }
      .hero-stats { flex-direction: column; align-items: center; }
      .stat { align-items: center; text-align: center; }
      .stat-label { max-width: none; }
      .phone { width: 215px; height: 430px; }
    }

    /* ── Responsive 480px ── */
    @media (max-width: 480px) {
      :root { --sp-xl: 2.5rem; --sp-lg: 2rem; --sp-md: 1.25rem; }
      h1 { font-size: 2rem; }
      h2 { font-size: 1.45rem; }
      .inner { padding: var(--sp-xl) 1rem; }
      .hero-actions { flex-direction: column; width: 100%; }
      .hero-actions .btn { width: 100%; }
      .p-card { flex: 1 1 100%; }
      .team-card { flex: 1 1 100%; }
      .f-step { flex-direction: column; gap: .5rem; }
      .form-wrap { padding: var(--sp-sm); }
      .phone { width: 195px; height: 390px; }
      .f-amt { font-size: 1.25rem; }
    }

    /* Motion reduction & focus */
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { animation-duration: .01ms !important; transition-duration: .01ms !important; }
      html { scroll-behavior: auto; }
    }
    :focus-visible { outline: 2px solid var(--c-accent); outline-offset: 3px; border-radius: 4px; }
  </style>
</head>
<body>

<!-- ══════════ HEADER ══════════ -->
<header class="site-header" role="banner">
  <div class="h-inner">
    <div class="logo">
      <span class="logo-icon">🛵</span>
      <span class="logo-text">Smart<strong>TaxPark</strong></span>
    </div>
    <nav aria-label="Main site navigation">
      <ul class="nav-list" role="list">
        <li><a href="#hero"     class="nav-a">Home</a></li>
        <li><a href="#problem"  class="nav-a">Problem</a></li>
        <li><a href="#solution" class="nav-a">Solution</a></li>
        <li><a href="#team"     class="nav-a">Team</a></li>
        <li><a href="#contact"  class="nav-a nav-cta">Contact</a></li>
      </ul>
      <button class="nav-toggle" aria-label="Toggle navigation menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </nav>
  </div>
</header>

<main>

<!-- ══════════ HERO ══════════ -->
<section id="hero" aria-labelledby="hero-h">
  <div class="hero-grid-bg" aria-hidden="true"></div>

  <div class="hero-content">
    <div class="hero-badge">Smart TaxPark · Musanze · 2026</div>
    <h1 id="hero-h" class="hero-title">
      <span class="line">Ride Safe.</span>
      <span class="line accent">Pay Fair.</span>
      <span class="line">Know Before You Go.</span>
    </h1>
    <p class="hero-sub">Smart TaxiPark gives Musanze moto-taxi passengers a transparent fare benchmark and a live safety check-in — right from their phone, before they even hop on.</p>
    <div class="hero-actions">
      <a href="#problem" class="btn btn-p">See the Problem</a>
      <a href="#solution" class="btn btn-g">Our Solution →</a>
    </div>
    <div class="hero-stats" aria-label="Key statistics">
      <div class="stat"><span class="stat-num">3×</span><span class="stat-label">Fare overcharging common</span></div>
      <div class="stat"><span class="stat-num">0</span><span class="stat-label">Official fare board in Musanze</span></div>
      <div class="stat"><span class="stat-num">~12k</span><span class="stat-label">Daily moto rides Northern Province</span></div>
    </div>
  </div>

  <div class="hero-visual" aria-hidden="true">
    <div class="phone">
      <div class="phone-screen">
        <div class="app-bar">🛵 Smart TaxPark</div>
        <div class="r-card">
          <div class="r-label">From → To</div>
          <div class="r-val">Musanze-Karisimbi → Volcanoes Gate</div>
        </div>
        <div class="fare-box">
          <span class="f-lbl">Fair Fare</span>
          <span class="f-amt">RWF 600</span>
        </div>
        <div class="ci-btn">✅ Send Check-In</div>
        <div class="rating-row">
          <span class="r-name">Driver: Arsene</span>
          <span class="stars">★★★★☆</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════ PROBLEM ══════════ -->
<section id="problem" aria-labelledby="prob-h">
  <div class="inner two-col">
    <div class="col-label">
      <div class="tag">The Problem</div>
      <h2 id="prob-h">Musanze's moto-taxi riders are flying blind.</h2>
    </div>
    <div>
      <p class="body-text">Every day, thousands of passengers in Musanze board moto-taxis with no idea what a fair fare looks like. There is no official tariff board, no app, and no standard — only the negotiation skill of the rider. First-time visitors, students, and rural commuters routinely overpay by 200–300%. Worse, no one knows where the passenger is going or when they arrived safely. A single accident or detour leaves families with no information and no recourse.</p>
      <div class="p-cards" role="list">
        <div class="p-card" role="listitem">
          <div class="p-icon" aria-hidden="true">💸</div>
          <h3>No Fare Standard</h3>
          <p>Prices vary wildly for identical routes. Tourists and newcomers pay 2–3× more than locals.</p>
        </div>
        <div class="p-card" role="listitem">
          <div class="p-icon" aria-hidden="true">📍</div>
          <h3>Zero Safety Check-In</h3>
          <p>No way to share your route or arrival with family. If something goes wrong, no digital trace exists.</p>
        </div>
        <div class="p-card" role="listitem">
          <div class="p-icon" aria-hidden="true">🤝</div>
          <h3>No Driver Accountability</h3>
          <p>Passengers cannot rate drivers or report dangerous behaviour. Problems repeat with no consequence.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════ SOLUTION ══════════ -->
<section id="solution" aria-labelledby="sol-h">
  <div class="inner">
    <div class="tag">The Solution</div>
    <h2 id="sol-h">Smart TaxPark: transparent fares, instant safety check-ins.</h2>
    <div class="sol-grid">
      <div>
        <p class="body-text">Smart TaxPark is a lightweight web app — no download needed — that lets a passenger select their start and end point in Musanze, instantly see a community-verified fare range, then send a GPS-stamped check-in link to one trusted contact. Drivers can opt in to build a rating profile. Works on 2G, open-source, and entirely local-first.</p>
        <ul class="feat-list" role="list">
          <li>✦ Community fare database — crowd-sourced &amp; verified</li>
          <li>✦ One-tap safety check-in via SMS or WhatsApp</li>
          <li>✦ Driver opt-in rating system</li>
          <li>✦ Works on 2G — no app download needed</li>
          <li>✦ Open district dashboard for transport authorities</li>
        </ul>
      </div>
      <div class="flow" aria-label="How it works">
        <div class="f-step">
          <div class="f-num">01</div>
          <div class="f-txt"><strong>Select Route</strong>Pick start &amp; end point from map or list</div>
        </div>
        <div class="f-arrow" aria-hidden="true">↓</div>
        <div class="f-step">
          <div class="f-num">02</div>
          <div class="f-txt"><strong>See Fair Fare</strong>Instant community-verified price range</div>
        </div>
        <div class="f-arrow" aria-hidden="true">↓</div>
        <div class="f-step">
          <div class="f-num">03</div>
          <div class="f-txt"><strong>Send Check-In</strong>GPS-stamped link to your trusted contact</div>
        </div>
        <div class="f-arrow" aria-hidden="true">↓</div>
        <div class="f-step hl">
          <div class="f-num">04</div>
          <div class="f-txt"><strong>Ride Safe</strong>Rate driver on arrival. Data improves the system.</div>
        </div>
      </div>
    </div>
    <div class="val-bar" aria-label="Who benefits">
      <div class="v-item"><span class="v-head">Passengers</span><span class="v-sub">Pay fair prices. Travel with a safety net.</span></div>
      <div class="v-div" aria-hidden="true">·</div>
      <div class="v-item"><span class="v-head">Drivers</span><span class="v-sub">Build reputation. Attract more riders.</span></div>
      <div class="v-div" aria-hidden="true">·</div>
      <div class="v-item"><span class="v-head">Authorities</span><span class="v-sub">Access real route data to set formal fares.</span></div>
    </div>
  </div>
</section>

<!-- ══════════ TEAM ══════════ -->
<section id="team" aria-labelledby="team-h">
  <div class="inner">
    <div class="tag">The Team</div>
    <h2 id="team-h">Six roles. One portfolio. Zero excuses.</h2>
    <p class="sec-intro">Each member owns a distinct competency, assessed individually, delivered together.</p>
    <!-- Cards injected by JS from teamMembers array -->
    <div id="team-grid" class="team-grid" role="list" aria-label="Team members"></div>
  </div>
</section>

<!-- ══════════ CONTACT ══════════ -->
<section id="contact" aria-labelledby="contact-h">
  <div class="inner contact-grid">
    <div class="contact-copy">
      <div class="tag">Get In Touch</div>
      <h2 id="contact-h">Want to collaborate or give feedback?</h2>
      <p class="body-text">We are students at INES-Ruhengeri, and this is our first public-facing product. Feedback, partnerships, or just encouragement — all welcome.</p>
      <address class="c-info">
        <p>📍 Musanze, Rwanda</p>
        <p>✉️ <a href="#">Email</a></p>
      </address>
    </div>
    <div class="form-wrap">
      <div id="form-success" class="f-success" role="alert" aria-live="polite" hidden>
        <span>✅</span> Message saved! We'll get back to you soon.
      </div>
      <form id="contact-form" novalidate aria-label="Contact form">
        <div class="form-group">
          <label for="fname">Your Name</label>
          <input type="text" id="fname" name="name" placeholder="e.g. Amina Uwimana" autocomplete="name" />
          <span class="f-err" id="name-err" role="alert" aria-live="polite"></span>
        </div>
        <div class="form-group">
          <label for="femail">Email Address</label>
          <input type="email" id="femail" name="email" placeholder="you@example.com" autocomplete="email" />
          <span class="f-err" id="email-err" role="alert" aria-live="polite"></span>
        </div>
        <div class="form-group">
          <label for="fmsg">Message</label>
          <textarea id="fmsg" name="message" rows="4" placeholder="What would you like to tell us? (min 10 characters)"></textarea>
          <span class="f-err" id="msg-err" role="alert" aria-live="polite"></span>
        </div>
        <button type="submit" class="btn btn-p full">Send Message</button>
      </form>
    </div>
  </div>
</section>

</main>

<!-- ══════════ FOOTER ══════════ -->
<footer class="site-footer" role="contentinfo">
  <div class="foot-grid">
    <div class="foot-brand">
      <div class="logo"><span class="logo-icon">🛵</span><span class="logo-text">Smart<strong>TaxiPark</strong></span></div>
      <p>A micro-startup portfolio project by Year IIC students at INES-Ruhengeri — Advanced Web Design &amp; Development, 2026.</p>
    </div>
    <div class="foot-col">
      <h3>Navigate</h3>
      <ul role="list">
        <li><a href="#hero">Home</a></li>
        <li><a href="#problem">Problem</a></li>
        <li><a href="#solution">Solution</a></li>
        <li><a href="#team">Team</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </div>
    <div class="foot-col">
      <h3>Institution</h3>
      <ul role="list">
        <li><a href="https://github.com" target="_blank" rel="noopener">GitHub Repo</a></li>
        <li><a href="www.ines.ac.rw" target="_blank" rel="noopener">Ines - Ruhengeri</a></li>
      </ul>
      </ul>
    </div>
  </div>
  <div class="foot-bottom">
    <p>© 2026 Smart TaxiPark Team · Musanze ·</p>
  </div>
</footer>

<!-- ══════════════════════════════════════════════════════
     DATA LAYER  (data.js equivalent — Database Developer)
     Mirrors future MySQL schema:
       tables: teams, members, projects, contact_messages
══════════════════════════════════════════════════════ -->
<script>
"use strict";

/* ── Team Members Array ─────────────────────────────────────
   Schema = future MySQL `members` table:
   id | name | role | role_tag | bio | contribution | photo | team_id
─────────────────────────────────────────────────────────── */
const teamMembers = [
  {
    id: 1, team_id: 1,
    name: "NAZZA",
    role: "Project Manager / Team Lead", role_tag: "PM",
    bio: "Year IIC Computer Science student passionate about product thinking and cross-team coordination. Led all stand-ups and delivery checkpoints for this sprint.",
    contribution: "Defined the Problem / Solution / Value paragraphs, ran daily stand-ups, reviewed every branch before merge, and led the 10-minute class presentation.",
    photo: "assets/images/aline.jpg"
  },
  {
    id: 2, team_id: 1,
    name: "MIZERO J Octavier",
    role: "Frontend Developer", role_tag: "Frontend",
    bio: "UI-focused developer who believes semantic HTML and accessible CSS are the foundation of everything. Built all visual components of this portfolio from scratch.",
    contribution: "Authored the full semantic HTML5 structure, external CSS with Flexbox/Grid layouts, three responsive breakpoints (480/768/1024px), and all ARIA labels.",
    photo: "assets/images/jean-pierre.jpg"
  },
  {
    id: 3, team_id: 1,
    name: "ISHIMWE M Emery",
    role: "Backend Developer", role_tag: "Backend",
    bio: "Logic-first thinker who makes interfaces talk. Owns all client-side application logic in this build and will lead the PHP-MySQLi migration in the next sprint.",
    contribution: "Implemented dynamic DOM rendering from data array, smooth-scroll nav, hover effects on team photos, and full contact-form validation with localStorage persistence.",
    photo: "assets/images/eric.jpg"
  },
  {
    id: 4, team_id: 1,
    name: "UWASE J Arsene",
    role: "Database Developer", role_tag: "Database",
    bio: "Data architecture enthusiast who thinks in schemas first and code second. Designed both the current JS data layer and the future MySQL schema for this project.",
    contribution: "Structured teamMembers array, designed the ER diagram (teams / members / projects / contact_messages), and implemented full localStorage CRUD for messages.",
    photo: "assets/images/claudine.jpg"
  },
  {
    id: 5, team_id: 1,
    name: "KEJI Simon",
    role: "System Tester / QA", role_tag: "QA",
    bio: "The team's quality guardian. If it can break, Patrick finds it. Ran 8-case form validation tests, cross-browser checks, and a full Lighthouse accessibility audit.",
    contribution: "Produced bug-report.md with all severity ratings, ran Lighthouse audit achieving 91 accessibility score, and captured screenshots at all three device breakpoints.",
    photo: "assets/images/patrick.jpg"
  },
  {
    id: 6, team_id: 1,
    name: "NIYONKURU Promesse",
    role: "DevOps / Deployment", role_tag: "DevOps",
    bio: "Git workflow architect and deployment specialist. Created the repo structure, managed all feature branches, and shipped the live GitHub Pages deployment on time.",
    contribution: "Set up GitHub repository with branch-per-role model, merged all feature branches, deployed to GitHub Pages, tagged v1.0 release, and maintained README.md.",
    photo: "assets/images/solange.jpg"
  }
];

/* ── Contact Messages (mirrors future MySQL contact_messages table) ── */
let contactMessages = [];
const STORAGE_KEY = "smarttaxipark_messages";

/* CRUD: Read — load from localStorage on startup */
function loadMessages() {
  try {
    const stored = localStorage.getItem(STORAGE_KEY);
    if (stored) contactMessages = JSON.parse(stored);
  } catch (e) {
    console.warn("localStorage read failed:", e);
    contactMessages = [];
  }
}

/* CRUD: Create — save new message */
function saveMessage(name, email, message) {
  const msg = {
    id: Date.now(),
    name: name.trim(), email: email.trim(), message: message.trim(),
    submitted_at: new Date().toISOString(),
    team_id: 1
  };
  contactMessages.push(msg);
  try { localStorage.setItem(STORAGE_KEY, JSON.stringify(contactMessages)); }
  catch (e) { console.warn("localStorage write failed:", e); }
  return msg;
}

/* CRUD: Read — return all messages */
function getMessages() { return contactMessages; }

/* CRUD: Delete — remove by id (future admin panel) */
function deleteMessage(id) {
  contactMessages = contactMessages.filter(m => m.id !== id);
  try { localStorage.setItem(STORAGE_KEY, JSON.stringify(contactMessages)); }
  catch (e) { console.warn("localStorage delete failed:", e); }
}

loadMessages(); // initialise on parse
</script>

<!-- ══════════════════════════════════════════════════════
     APPLICATION LOGIC  (script.js equivalent — Backend Dev)
     Behaviours (per brief Step 5):
       1. Dynamic team render from data array
       2. Hover effect on team photos
       3. Smooth-scroll navigation
       4. Contact form validation + localStorage persistence
══════════════════════════════════════════════════════ -->
<script>
"use strict";

/* ─── 1 + 2 : DYNAMIC TEAM RENDERING + HOVER EFFECT ────── */
function renderTeam() {
  const grid = document.getElementById("team-grid");
  if (!grid) return;
  grid.innerHTML = "";

  teamMembers.forEach(member => {
    const card = document.createElement("article");
    card.className = "team-card";
    card.setAttribute("role", "listitem");
    card.setAttribute("aria-label", `${member.name}, ${member.role}`);

    card.innerHTML = `
      <img
        src="${member.photo}"
        alt="Portrait photo of ${member.name}"
        loading="lazy"
        onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22120%22 height=%22120%22><rect width=%22120%22 height=%22120%22 rx=%2260%22 fill=%22%231c1c1c%22/><text x=%2250%25%22 y=%2254%25%22 font-size=%2242%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22>🧑</text></svg>'"
      />
      <p class="m-name">${member.name}</p>
      <span class="m-role">${member.role_tag}: ${member.role}</span>
      <p class="m-bio">${member.bio}</p>
      <div class="m-contrib">
        <strong>My Contribution</strong>
        ${member.contribution}
      </div>
    `;

    /* ── 2. Hover effect on team photos (deck 4, slide 27) ── */
    const img = card.querySelector("img");
    img.addEventListener("mouseover", () => img.classList.add("hovered"));
    img.addEventListener("mouseout",  () => img.classList.remove("hovered"));
    img.addEventListener("touchstart", () => img.classList.toggle("hovered"), { passive: true });

    grid.appendChild(card);
  });

  console.log(`✅ Team rendered: ${teamMembers.length} members`);
}

/* ─── 3. SMOOTH-SCROLL NAVIGATION ──────────────────────── */
function initSmoothScroll() {
  const header = document.querySelector(".site-header");
  document.querySelectorAll('a[href^="#"]').forEach(link => {
    link.addEventListener("click", function(e) {
      const target = document.querySelector(this.getAttribute("href"));
      if (!target) return;
      e.preventDefault();
      const offset = (header ? header.offsetHeight : 0) + 16;
      window.scrollTo({ top: target.getBoundingClientRect().top + window.scrollY - offset, behavior: "smooth" });
      // Close mobile nav if open
      const nl = document.querySelector(".nav-list");
      const tb = document.querySelector(".nav-toggle");
      if (nl && nl.classList.contains("open")) { nl.classList.remove("open"); tb.setAttribute("aria-expanded","false"); }
    });
  });
}

/* ─── 4. CONTACT FORM VALIDATION ───────────────────────── */
/*
 * 8 test cases covered (4 valid / 4 invalid):
 *   Invalid: all empty | name only | bad email (no dot) | message < 10 chars
 *   Valid:   correct submit | localStorage stored | 2nd message appended | persists on reload
 */
function initContactForm() {
  const form   = document.getElementById("contact-form");
  const banner = document.getElementById("form-success");
  if (!form) return;

  const fName  = document.getElementById("fname");
  const fEmail = document.getElementById("femail");
  const fMsg   = document.getElementById("fmsg");
  const eN = document.getElementById("name-err");
  const eE = document.getElementById("email-err");
  const eM = document.getElementById("msg-err");

  /* Validation rules */
  const vName  = v => (!v || !v.trim()) ? "Name is required." : null;
  const vEmail = v => {
    if (!v || !v.trim()) return "Email is required.";
    if (!v.includes("@")) return "Email must contain @.";
    const d = v.split("@")[1];
    if (!d || !d.includes(".")) return "Email must contain a valid domain (e.g. .com).";
    return null;
  };
  const vMsg = v => {
    if (!v || !v.trim()) return "Message is required.";
    if (v.trim().length < 10) return `Message too short (${v.trim().length}/10 chars minimum).`;
    return null;
  };

  /* Set field state */
  function setErr(input, errEl, msg) {
    input.classList.remove("valid"); input.classList.add("invalid");
    errEl.textContent = msg;
  }
  function setOk(input, errEl) {
    input.classList.remove("invalid"); input.classList.add("valid");
    errEl.textContent = "";
  }

  /* Live validation on blur */
  fName.addEventListener("blur",  () => { const e = vName(fName.value);   e ? setErr(fName,  eN, e) : setOk(fName,  eN); });
  fEmail.addEventListener("blur", () => { const e = vEmail(fEmail.value); e ? setErr(fEmail, eE, e) : setOk(fEmail, eE); });
  fMsg.addEventListener("blur",   () => { const e = vMsg(fMsg.value);     e ? setErr(fMsg,   eM, e) : setOk(fMsg,   eM); });

  /* Submit */
  form.addEventListener("submit", e => {
    e.preventDefault();
    const ne = vName(fName.value), ee = vEmail(fEmail.value), me = vMsg(fMsg.value);
    let bad = false;
    if (ne) { setErr(fName,  eN, ne); bad = true; } else { setOk(fName,  eN); }
    if (ee) { setErr(fEmail, eE, ee); bad = true; } else { setOk(fEmail, eE); }
    if (me) { setErr(fMsg,   eM, me); bad = true; } else { setOk(fMsg,   eM); }
    if (bad) return;

    /* All valid — persist to localStorage via data layer */
    const saved = saveMessage(fName.value, fEmail.value, fMsg.value);
    console.log("Message saved:", saved);
    console.log("All messages in localStorage:", getMessages());

    banner.hidden = false;
    banner.focus();
    form.reset();
    [fName, fEmail, fMsg].forEach(el => el.classList.remove("valid","invalid"));
    setTimeout(() => { banner.hidden = true; }, 6000);
  });
}

/* ─── MOBILE NAV TOGGLE ─────────────────────────────────── */
function initMobileNav() {
  const toggle = document.querySelector(".nav-toggle");
  const list   = document.querySelector(".nav-list");
  if (!toggle || !list) return;
  toggle.addEventListener("click", () => {
    const open = list.classList.toggle("open");
    toggle.setAttribute("aria-expanded", String(open));
  });
}

/* ─── SCROLL-SPY (active nav highlight) ────────────────── */
function initScrollSpy() {
  const sections = document.querySelectorAll("main section[id]");
  const links    = document.querySelectorAll(".nav-list .nav-a");
  const obs = new IntersectionObserver(entries => {
    entries.forEach(en => {
      if (en.isIntersecting) {
        const id = en.target.id;
        links.forEach(l => {
          l.style.color = l.getAttribute("href") === `#${id}` ? "var(--c-text)" : "";
        });
      }
    });
  }, { threshold: 0.4 });
  sections.forEach(s => obs.observe(s));
}

/* ─── INIT ──────────────────────────────────────────────── */
document.addEventListener("DOMContentLoaded", () => {
  renderTeam();
  initSmoothScroll();
  initContactForm();
  initMobileNav();
  initScrollSpy();
  console.log("🛵 Quickcab portfolio initialised");
  console.log(`  ${teamMembers.length} members loaded`);
  console.log(`  ${getMessages().length} stored messages`);
});
</script>

</body>
</html>