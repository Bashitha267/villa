<?php $currentPage = basename($_SERVER['PHP_SELF'], '.php'); ?>
<nav id="main-nav" style="
  position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
  background: var(--clr-dark);
  transition: all 0.3s ease;
">
  <div class="container" style="display: flex; align-items: center; justify-content: space-between; height: 72px;">

    <!-- Logo -->
    <a href="index.php" style="display: flex; align-items: center; gap: 10px; text-decoration: none; flex-shrink: 0;">
      <img src="https://res.cloudinary.com/dnfbik3if/image/upload/v1781939832/logo2_lpx9pn.png"
           alt="GreenSenz Logo"
           style="height: 40px; width: auto; object-fit: contain; filter: brightness(0) invert(1);"/>
      <span style="
        font-family: var(--font-display);
        font-size: 18px;
        font-weight: 800;
        color: var(--clr-white);
        letter-spacing: -0.02em;
        line-height: 1;
      ">Green<span style="color: var(--clr-lime);">Senz</span></span>
    </a>

    <!-- Desktop Links -->
    <div id="desktop-links" style="display: flex; align-items: center; gap: 36px;">
      <a href="index.php" style="
        font-family: var(--font-body); font-size: 14px; font-weight: 600;
        color: <?php echo $currentPage === 'index' ? 'var(--clr-lime)' : 'rgba(255,255,255,0.75)'; ?>;
        text-decoration: none; letter-spacing: 0.03em;
        transition: color 0.2s ease;
        position: relative;
        <?php echo $currentPage === 'index' ? 'padding-bottom: 2px; border-bottom: 2px solid var(--clr-lime);' : ''; ?>
      " onmouseover="this.style.color='var(--clr-lime)'" onmouseout="this.style.color='<?php echo $currentPage === 'index' ? 'var(--clr-lime)' : 'rgba(255,255,255,0.75)'; ?>'">
        Home
      </a>
      <a href="rooms.php" style="
        font-family: var(--font-body); font-size: 14px; font-weight: 600;
        color: <?php echo $currentPage === 'rooms' ? 'var(--clr-lime)' : 'rgba(255,255,255,0.75)'; ?>;
        text-decoration: none; letter-spacing: 0.03em;
        transition: color 0.2s ease;
        <?php echo $currentPage === 'rooms' ? 'padding-bottom: 2px; border-bottom: 2px solid var(--clr-lime);' : ''; ?>
      " onmouseover="this.style.color='var(--clr-lime)'" onmouseout="this.style.color='<?php echo $currentPage === 'rooms' ? 'var(--clr-lime)' : 'rgba(255,255,255,0.75)'; ?>'">
        Rooms &amp; Stay
      </a>
      <a href="activities.php" style="
        font-family: var(--font-body); font-size: 14px; font-weight: 600;
        color: <?php echo $currentPage === 'activities' ? 'var(--clr-lime)' : 'rgba(255,255,255,0.75)'; ?>;
        text-decoration: none; letter-spacing: 0.03em;
        transition: color 0.2s ease;
        <?php echo $currentPage === 'activities' ? 'padding-bottom: 2px; border-bottom: 2px solid var(--clr-lime);' : ''; ?>
      " onmouseover="this.style.color='var(--clr-lime)'" onmouseout="this.style.color='<?php echo $currentPage === 'activities' ? 'var(--clr-lime)' : 'rgba(255,255,255,0.75)'; ?>'">
        Experiences
      </a>
      <a href="heritage.php" style="
        font-family: var(--font-body); font-size: 14px; font-weight: 600;
        color: <?php echo $currentPage === 'heritage' ? 'var(--clr-lime)' : 'rgba(255,255,255,0.75)'; ?>;
        text-decoration: none; letter-spacing: 0.03em;
        transition: color 0.2s ease;
        <?php echo $currentPage === 'heritage' ? 'padding-bottom: 2px; border-bottom: 2px solid var(--clr-lime);' : ''; ?>
      " onmouseover="this.style.color='var(--clr-lime)'" onmouseout="this.style.color='<?php echo $currentPage === 'heritage' ? 'var(--clr-lime)' : 'rgba(255,255,255,0.75)'; ?>'">
        About Us
      </a>
    </div>

    <!-- Book Now CTA -->
    <div id="desktop-cta" style="display: flex; align-items: center; gap: 12px;">
      <a href="https://wa.me/94768843059" target="_blank" class="btn btn-lime" style="padding: 10px 24px; font-size: 13px;">
        Book Now →
      </a>
    </div>

    <!-- Mobile Hamburger -->
    <button id="mobile-menu-btn" aria-label="Open menu" style="
      display: none;
      background: none; border: none; cursor: pointer;
      color: var(--clr-white); padding: 4px;
    ">
      <span class="material-symbols-outlined" style="font-size: 28px;">menu</span>
    </button>
  </div>

  <!-- Mobile Drawer -->
  <div id="mobile-menu" style="
    display: none;
    flex-direction: column;
    gap: 0;
    background: var(--clr-dark);
    border-top: 1px solid rgba(255,255,255,0.1);
  ">
    <?php
    $mobileLinks = [
      ['href' => 'index.php',      'page' => 'index',      'label' => 'Home'],
      ['href' => 'rooms.php',      'page' => 'rooms',      'label' => 'Rooms &amp; Stay'],
      ['href' => 'activities.php', 'page' => 'activities', 'label' => 'Experiences'],
      ['href' => 'heritage.php',   'page' => 'heritage',   'label' => 'About Us'],
    ];
    foreach ($mobileLinks as $link):
    ?>
    <a href="<?php echo $link['href']; ?>" style="
      display: block; padding: 16px 24px;
      font-family: var(--font-body); font-size: 15px; font-weight: 600;
      color: <?php echo $currentPage === $link['page'] ? 'var(--clr-lime)' : 'rgba(255,255,255,0.8)'; ?>;
      text-decoration: none;
      border-bottom: 1px solid rgba(255,255,255,0.08);
    "><?php echo $link['label']; ?></a>
    <?php endforeach; ?>
    <div style="padding: 20px 24px;">
      <a href="https://wa.me/94768843059" target="_blank" class="btn btn-lime" style="width: 100%; justify-content: center;">Book Now →</a>
    </div>
  </div>
</nav>

<style>
  @media (max-width: 900px) {
    #desktop-links, #desktop-cta { display: none !important; }
    #mobile-menu-btn { display: block !important; }
  }
  #main-nav.scrolled {
    box-shadow: 0 4px 32px rgba(10,22,40,0.3);
  }
</style>

<script>
  // Mobile menu toggle
  document.getElementById('mobile-menu-btn').addEventListener('click', () => {
    const m = document.getElementById('mobile-menu');
    const isOpen = m.style.display === 'flex';
    m.style.display = isOpen ? 'none' : 'flex';
  });
  // Scroll effect
  window.addEventListener('scroll', () => {
    document.getElementById('main-nav').classList.toggle('scrolled', window.scrollY > 30);
  });
</script>
