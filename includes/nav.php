<?php $currentPage = basename($_SERVER['PHP_SELF'], '.php'); ?>
<nav id="main-nav" class="fixed top-0 w-full z-50 bg-surface/90 backdrop-blur-md border-b border-outline-variant/30 transition-all duration-300">
  <div class="flex justify-between items-center px-5 md:px-16 py-4 max-w-[1280px] mx-auto">

    <!-- Logo -->
    <a href="index.php" class="flex items-center gap-2.5 py-1">
      <img src="https://res.cloudinary.com/dnfbik3if/image/upload/v1781939832/logo2_lpx9pn.png" alt="GreenSenz Logo" class="h-9 md:h-12 w-auto object-contain"/>
      <span class="font-cormorant text-[20px] md:text-[25px] leading-none text-primary italic font-medium whitespace-nowrap">
        GreenSenz Resort &amp; Hostel
      </span>
    </a>

    <!-- Desktop Links -->
    <div class="hidden md:flex gap-8 items-center">
      <a href="index.php"
         class="nav-link transition-colors <?php echo $currentPage==='index' ? 'text-primary border-b-2 border-secondary pb-1' : 'text-on-surface-variant hover:text-secondary'; ?>">
        Home
      </a>
      <a href="rooms.php"
         class="nav-link transition-colors <?php echo $currentPage==='rooms' ? 'text-primary border-b-2 border-secondary pb-1' : 'text-on-surface-variant hover:text-secondary'; ?>">
        Rooms &amp; Sanctuary
      </a>
      <a href="activities.php"
         class="nav-link transition-colors <?php echo $currentPage==='activities' ? 'text-primary border-b-2 border-secondary pb-1' : 'text-on-surface-variant hover:text-secondary'; ?>">
        Activities
      </a>
      <a href="heritage.php"
         class="nav-link transition-colors <?php echo $currentPage==='heritage' ? 'text-primary border-b-2 border-secondary pb-1' : 'text-on-surface-variant hover:text-secondary'; ?>">
        About Us
      </a>
    </div>

    <!-- Book Now -->
    <a href="rooms.php" class="hidden md:inline-block">
      <button class="bg-transparent border border-secondary text-secondary nav-link px-6 py-2 hover:bg-secondary hover:text-on-secondary transition-all duration-300">
        Book Now
      </button>
    </a>

    <!-- Mobile Hamburger -->
    <button id="mobile-menu-btn" class="md:hidden text-primary" aria-label="Open menu">
      <span class="material-symbols-outlined text-3xl">menu</span>
    </button>
  </div>

  <!-- Mobile Drawer -->
  <div id="mobile-menu" class="hidden flex-col gap-5 px-5 py-6 bg-surface border-t border-outline-variant/20 md:hidden">
    <a href="index.php"  class="nav-link <?php echo $currentPage==='index'      ? 'text-primary' : 'text-on-surface-variant'; ?>">Home</a>
    <a href="rooms.php"  class="nav-link <?php echo $currentPage==='rooms'      ? 'text-primary' : 'text-on-surface-variant'; ?>">Rooms &amp; Sanctuary</a>
    <a href="activities.php" class="nav-link <?php echo $currentPage==='activities' ? 'text-primary' : 'text-on-surface-variant'; ?>">Activities</a>
    <a href="heritage.php"   class="nav-link <?php echo $currentPage==='heritage'   ? 'text-primary' : 'text-on-surface-variant'; ?>">About Us</a>
    <a href="rooms.php" class="nav-link border border-secondary text-secondary text-center px-6 py-2 hover:bg-secondary hover:text-on-secondary transition-all">Book Now</a>
  </div>
</nav>

<script>
  // Mobile menu toggle
  document.getElementById('mobile-menu-btn').addEventListener('click', () => {
    const m = document.getElementById('mobile-menu');
    m.classList.toggle('hidden');
    m.classList.toggle('flex');
  });
  // Shrink nav on scroll
  window.addEventListener('scroll', () => {
    const nav = document.getElementById('main-nav');
    nav.classList.toggle('shadow-lg', window.scrollY > 50);
    nav.classList.toggle('py-2',      window.scrollY > 50);
  });
</script>
