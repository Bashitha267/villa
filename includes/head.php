<?php
// $pageTitle and $pageDesc must be set before including this file
?>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title><?php echo htmlspecialchars($pageTitle ?? 'GreenSenz Resort & Hostel'); ?></title>
<meta name="description" content="<?php echo htmlspecialchars($pageDesc ?? 'Discover the timeless elegance of Sri Lanka at GreenSenz Resort & Hostel.'); ?>"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=DM+Sans:ital,wght@0,400;0,500;0,700;1,400&family=Cinzel:wght@400;700;900&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<script>
  tailwind.config = {
    darkMode: "class",
    theme: {
      extend: {
        colors: {
          "error-container": "#ffdad6",
          "surface-container-lowest": "#ffffff",
          "on-error": "#ffffff",
          "inverse-surface": "#3e2d1d",
          "on-secondary-container": "#714800",
          "outline": "#73817a",
          "on-secondary": "#ffffff",
          "primary-fixed-dim": "#98dfb6",
          "on-surface-variant": "#434f49",
          "surface-container-highest": "#fbddc5",
          "tertiary-fixed": "#a6f3c2",
          "on-tertiary": "#ffffff",
          "primary": "#133827",
          "surface-container": "#ffeada",
          "on-primary": "#ffffff",
          "secondary-container": "#ffb54c",
          "error": "#ba1a1a",
          "surface-bright": "#fff8f5",
          "background": "#fff8f5",
          "on-primary-fixed-variant": "#133827",
          "surface-variant": "#fbddc5",
          "on-primary-container": "#a6f3c2",
          "outline-variant": "#ccd6d0",
          "tertiary": "#003b21",
          "surface-dim": "#f2d5bd",
          "secondary": "#845400",
          "inverse-primary": "#98dfb6",
          "secondary-fixed": "#ffddb5",
          "primary-fixed": "#d1f7e0",
          "primary-container": "#1b4e37",
          "tertiary-container": "#005431",
          "surface-tint": "#133827",
          "inverse-on-surface": "#ffeee1",
          "surface-container-low": "#fff1e8",
          "surface": "#fff8f5",
          "on-background": "#27180a",
          "on-surface": "#27180a",
          "on-error-container": "#93000a",
          "on-secondary-fixed": "#2a1800",
          "surface-container-high": "#ffe3cd",
          "secondary-fixed-dim": "#ffb958"
        },
        borderRadius: { DEFAULT: "0.25rem", lg: "0.5rem", xl: "0.75rem", full: "9999px" },
        spacing: {
          unit: "8px", "margin-mobile": "20px", gutter: "24px",
          "margin-desktop": "64px", "container-max": "1280px"
        },
        fontFamily: {
          "cormorant": ["Cormorant Garamond", "serif"],
          "cinzel": ["Cinzel", "serif"],
          "dm-sans": ["DM Sans", "sans-serif"],
          "headline-md": ["Cormorant Garamond"],
          "body-md": ["DM Sans"],
          "headline-lg": ["Cormorant Garamond"],
          "body-lg": ["DM Sans"],
          "caption": ["DM Sans"],
          "accent-label": ["Cinzel"],
          "headline-xl": ["Cormorant Garamond"]
        },
        fontSize: {
          "headline-md": ["32px", {lineHeight:"40px", fontWeight:"500"}],
          "body-md": ["16px", {lineHeight:"24px", fontWeight:"400"}],
          "headline-lg": ["48px", {lineHeight:"56px", fontWeight:"500"}],
          "body-lg": ["18px", {lineHeight:"28px", fontWeight:"400"}],
          "caption": ["13px", {lineHeight:"18px", letterSpacing:"0.01em", fontWeight:"400"}],
          "accent-label": ["16px", {lineHeight:"24px", letterSpacing:"0.15em", fontWeight:"700"}],
          "headline-xl": ["72px", {lineHeight:"80px", letterSpacing:"-0.02em", fontWeight:"600"}]
        }
      }
    }
  }
</script>
<style>
  .material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
    display: inline-block; vertical-align: middle;
  }
  /* Sri Lankan Art Heritage Watermark Background */
  body {
    position: relative;
  }
  body::before {
    content: "";
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background-image: linear-gradient(rgba(19, 56, 39, 0.08), rgba(19, 56, 39, 0.08)), url('assets/heritage-bg.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    opacity: 0.08; /* Increased slightly for vibrant green-tint visibility */
    pointer-events: none;
    z-index: -1;
  }
  .batik-bg {
    background-color: transparent !important;
  }
  .wood-divider {
    height: 1px;
    background: linear-gradient(90deg, transparent, #D4A55A, transparent);
    position: relative;
  }
  .wood-divider::after {
    content: '❦';
    position: absolute; left: 50%; top: 50%;
    transform: translate(-50%, -50%);
    background: #F5ECD6; padding: 0 10px;
    color: #D4A55A; font-size: 14px;
  }
  .saffron-glow { transition: all 0.3s ease; }
  .saffron-glow:hover {
    box-shadow: 0 8px 40px rgba(132, 84, 0, 0.18);
    transform: translateY(-4px);
    border-color: #ffb958 !important;
  }
  .nav-link {
    font-family: 'Cinzel', serif;
    font-size: 13px;
    letter-spacing: 0.15em;
    font-weight: 700;
    text-transform: uppercase;
  }
  @keyframes bounce {
    0%,20%,50%,80%,100%{transform:translateY(0);}
    40%{transform:translateY(-10px);}
    60%{transform:translateY(-5px);}
  }
  .bounce-anim { animation: bounce 2s infinite; }
  .hero-gradient {
    background: linear-gradient(to bottom, rgba(0,0,0,0.45) 0%, rgba(0,0,0,0) 45%, rgba(0,0,0,0.65) 100%);
  }
  .reveal { opacity:0; transform:translateY(32px); transition: opacity 0.9s ease, transform 0.9s ease; }
  .reveal.visible { opacity:1; transform:translateY(0); }
</style>
