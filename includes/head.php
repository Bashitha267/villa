<?php
// $pageTitle and $pageDesc must be set before including this file
?>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title><?php echo htmlspecialchars($pageTitle ?? 'GreenSenz Resort & Hostel'); ?></title>
<meta name="description" content="<?php echo htmlspecialchars($pageDesc ?? 'Discover the timeless elegance of Sri Lanka at GreenSenz Resort & Hostel.'); ?>"/>
<!-- Google Fonts: Inter for body, Outfit for headers & display -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800;900&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<style>
  /* =============================================
     GREENSENZ — Design System
     Lub.d inspired color theme, clean readable fonts
  ============================================= */

  :root {
    /* Colors */
    --clr-dark:     #0A1628;
    --clr-forest:   #133827;
    --clr-lime:     #C8E535;
    --clr-orange:   #F26135;
    --clr-teal:     #1ABCB0;
    --clr-yellow:   #FFD43B;
    --clr-sand:     #F7F2E8;
    --clr-cream:    #FFFDF7;
    --clr-white:    #FFFFFF;
    --clr-text:     #1a2332;
    --clr-muted:    #556070;

    /* Single readable font for everything */
    --font-main: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    --font-display: 'Outfit', 'Inter', sans-serif;
    --font-body: 'Inter', sans-serif;

    /* Radius */
    --radius-sm:   6px;
    --radius-md:   10px;
    --radius-lg:   16px;
    --radius-xl:   24px;
    --radius-full: 9999px;

    --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  html { scroll-behavior: smooth; }

  body {
    font-family: var(--font-body);
    font-size: 15px;
    line-height: 1.65;
    color: var(--clr-text);
    background: var(--clr-cream);
    overflow-x: hidden;
    -webkit-font-smoothing: antialiased;
  }

  /* ---- Material Icons ---- */
  .material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    display: inline-block;
    vertical-align: middle;
    font-size: 20px;
  }

  /* ---- Headings — Outfit bold display ---- */
  h1, h2, h3, h4, h5 {
    font-family: var(--font-display);
    font-weight: 800;
    line-height: 1.2;
    letter-spacing: -0.02em;
    color: var(--clr-text);
  }

  /* ---- Container ---- */
  .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
  }
  @media (min-width: 768px)  { .container { padding: 0 40px; } }
  @media (min-width: 1024px) { .container { padding: 0 56px; } }

  /* ---- Tags / Pills ---- */
  .tag {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 12px;
    border-radius: var(--radius-full);
    font-family: var(--font-main);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
  }
  .tag-lime   { background: var(--clr-lime);   color: var(--clr-dark); }
  .tag-orange { background: var(--clr-orange); color: var(--clr-white); }
  .tag-teal   { background: var(--clr-teal);   color: var(--clr-white); }
  .tag-yellow { background: var(--clr-yellow); color: var(--clr-dark); }
  .tag-forest { background: var(--clr-forest); color: var(--clr-white); }
  .tag-dark   { background: var(--clr-dark);   color: var(--clr-lime); }

  /* ---- Buttons ---- */
  .btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 22px;
    border-radius: var(--radius-full);
    font-family: var(--font-main);
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.01em;
    text-decoration: none;
    cursor: pointer;
    border: 2px solid transparent;
    transition: var(--transition);
    white-space: nowrap;
  }
  .btn-lime         { background: var(--clr-lime);    color: var(--clr-dark);   border-color: var(--clr-lime); }
  .btn-lime:hover   { background: var(--clr-dark);    color: var(--clr-lime);   border-color: var(--clr-dark); }
  .btn-dark         { background: var(--clr-dark);    color: var(--clr-white);  border-color: var(--clr-dark); }
  .btn-dark:hover   { background: var(--clr-lime);    color: var(--clr-dark);   border-color: var(--clr-lime); }
  .btn-outline-white         { background: transparent; color: var(--clr-white); border-color: rgba(255,255,255,0.7); }
  .btn-outline-white:hover   { background: var(--clr-white); color: var(--clr-dark); border-color: var(--clr-white); }
  .btn-orange       { background: var(--clr-orange);  color: var(--clr-white);  border-color: var(--clr-orange); }
  .btn-orange:hover { background: var(--clr-dark);    color: var(--clr-white);  border-color: var(--clr-dark); }

  /* ---- Section label (small uppercase) ---- */
  .section-label {
    font-family: var(--font-main);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--clr-muted);
    display: block;
    margin-bottom: 10px;
  }
  .section-label.light { color: rgba(255,255,255,0.55); }

  /* ---- Section heading (h2 standard size) ---- */
  .section-heading {
    font-family: var(--font-main);
    font-size: clamp(22px, 2.8vw, 34px);
    font-weight: 700;
    line-height: 1.25;
    letter-spacing: -0.01em;
    color: var(--clr-text);
  }

  /* ---- Lime divider ---- */
  .divider-lime {
    height: 3px;
    width: 40px;
    background: var(--clr-lime);
    border-radius: 2px;
    margin-bottom: 20px;
  }

  /* ---- Card hover ---- */
  .card-lift { transition: var(--transition); }
  .card-lift:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 48px rgba(10,22,40,0.18);
  }

  /* ---- Buttons Hover Effects & Glows ---- */
  .btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 22px;
    border-radius: var(--radius-full);
    font-family: var(--font-main);
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.01em;
    text-decoration: none;
    cursor: pointer;
    border: 2px solid transparent;
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    white-space: nowrap;
  }
  .btn:hover {
    transform: translateY(-2px);
  }
  .btn-lime         { background: var(--clr-lime);    color: var(--clr-dark);   border-color: var(--clr-lime); }
  .btn-lime:hover   { background: var(--clr-dark);    color: var(--clr-lime);   border-color: var(--clr-dark); box-shadow: 0 8px 24px rgba(200,229,53,0.35); }
  .btn-dark         { background: var(--clr-dark);    color: var(--clr-white);  border-color: var(--clr-dark); }
  .btn-dark:hover   { background: var(--clr-lime);    color: var(--clr-dark);   border-color: var(--clr-lime); box-shadow: 0 8px 24px rgba(10,22,40,0.25); }
  .btn-outline-white         { background: transparent; color: var(--clr-white); border-color: rgba(255,255,255,0.7); }
  .btn-outline-white:hover   { background: var(--clr-white); color: var(--clr-dark); border-color: var(--clr-white); box-shadow: 0 8px 24px rgba(255,255,255,0.25); }
  .btn-orange       { background: var(--clr-orange);  color: var(--clr-white);  border-color: var(--clr-orange); }
  .btn-orange:hover { background: var(--clr-dark);    color: var(--clr-white);  border-color: var(--clr-dark); box-shadow: 0 8px 24px rgba(242,97,53,0.35); }

  /* ---- Glassmorphic Navbar & Underline Animations ---- */
  #main-nav {
    background: rgba(10, 22, 40, 0.80) !important;
    backdrop-filter: blur(16px) saturate(120%);
    -webkit-backdrop-filter: blur(16px) saturate(120%);
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  }
  #desktop-links a {
    position: relative;
    padding-bottom: 4px;
  }
  #desktop-links a::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 2px;
    background: var(--clr-lime);
    transform: scaleX(0);
    transform-origin: right;
    transition: transform 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
  }
  #desktop-links a:hover::after {
    transform: scaleX(1);
    transform-origin: left;
  }

  /* ---- Background Aura Glows ---- */
  .vibe-glow-container {
    position: relative;
    overflow: hidden;
  }
  .vibe-glow {
    position: absolute;
    border-radius: 50%;
    filter: blur(120px);
    opacity: 0.16;
    pointer-events: none;
    z-index: 0;
  }
  @keyframes float-glow-1 {
    0% { transform: translate(0, 0) scale(1); }
    50% { transform: translate(40px, -30px) scale(1.15); }
    100% { transform: translate(0, 0) scale(1); }
  }
  @keyframes float-glow-2 {
    0% { transform: translate(0, 0) scale(1.1); }
    50% { transform: translate(-30px, 40px) scale(0.9); }
    100% { transform: translate(0, 0) scale(1.1); }
  }
  .vibe-glow-lime   { background: var(--clr-lime);   width: 400px; height: 400px; animation: float-glow-1 14s infinite ease-in-out; }
  .vibe-glow-orange { background: var(--clr-orange); width: 450px; height: 450px; animation: float-glow-2 18s infinite ease-in-out; }
  .vibe-glow-teal   { background: var(--clr-teal);   width: 420px; height: 420px; animation: float-glow-1 12s infinite ease-in-out; }

  /* ---- Reveal animation ---- */
  .reveal { opacity: 0; transform: translateY(24px); transition: opacity 0.7s ease, transform 0.7s ease; }
  .reveal.visible { opacity: 1; transform: translateY(0); }

  /* ---- Marquee ---- */
  @keyframes marquee { 0%{ transform: translateX(0); } 100%{ transform: translateX(-50%); } }
  .marquee-track { display: flex; animation: marquee 35s linear infinite; width: max-content; }
  .marquee-track:hover { animation-play-state: paused; }

  /* ---- Carousel ---- */
  .h-carousel {
    display: flex; overflow-x: auto; gap: 16px;
    scroll-snap-type: x mandatory; -webkit-overflow-scrolling: touch; padding-bottom: 4px;
  }
  .h-carousel::-webkit-scrollbar { display: none; }
  .h-carousel-item { scroll-snap-align: start; flex-shrink: 0; }

  /* ---- Scrollbar ---- */
  ::-webkit-scrollbar { width: 8px; height: 8px; }
  ::-webkit-scrollbar-track { background: rgba(10, 22, 40, 0.02); }
  ::-webkit-scrollbar-thumb { background: rgba(19, 56, 39, 0.25); border-radius: 4px; transition: var(--transition); }
  ::-webkit-scrollbar-thumb:hover { background: var(--clr-lime); }

  /* ---- Floating shapes ---- */
  .bg-shapes-section { position: relative; overflow: hidden; }
  .bg-shapes-section::before {
    content: ''; position: absolute; top: -80px; right: -80px;
    width: 320px; height: 320px; border-radius: 50%;
    background: var(--clr-lime); opacity: 0.05; pointer-events: none;
  }

  /* ---- Mobile ---- */
  @media (max-width: 767px) {
    .section-heading { font-size: clamp(18px, 5vw, 24px); }
    .btn { padding: 9px 18px; font-size: 12px; }
    .tag { font-size: 10px; padding: 3px 10px; }
  }
</style>
