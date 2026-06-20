<footer class="w-full pt-16 pb-8 bg-on-background border-t border-secondary">
  <div class="grid grid-cols-1 md:grid-cols-12 gap-8 px-5 md:px-16 max-w-[1280px] mx-auto text-surface-container">

    <!-- Brand -->
    <div class="col-span-1 md:col-span-5">
      <a href="index.php" class="flex items-center gap-2.5 mb-5 group">
        <img src="https://res.cloudinary.com/dnfbik3if/image/upload/v1781939832/logo2_lpx9pn.png" alt="GreenSenz Logo" class="h-9 md:h-12 w-auto object-contain brightness-0 invert opacity-80 group-hover:opacity-100 transition-all duration-300"/>
        <span class="font-cormorant text-[20px] md:text-[25px] leading-none text-secondary-fixed italic font-medium whitespace-nowrap group-hover:text-white transition-colors duration-300">
          GreenSenz Resort &amp; Hostel
        </span>
      </a>
      <p class="font-['DM_Sans'] text-base opacity-70 mb-6 leading-relaxed">
        A timeless sanctuary celebrating the spirit of Sri Lanka.
      </p>
      <div class="flex gap-4">
        <a class="hover:text-secondary-fixed transition-colors" href="#" aria-label="Facebook">
          <span class="material-symbols-outlined">public</span>
        </a>
        <a class="hover:text-secondary-fixed transition-colors" href="https://wa.me/94766800222" target="_blank" aria-label="WhatsApp">
          <span class="material-symbols-outlined">forum</span>
        </a>
      </div>
    </div>

    <!-- Sanctuary -->
    <div class="col-span-1 md:col-span-2 flex flex-col gap-3">
      <h4 class="font-cinzel text-sm md:text-base text-secondary-fixed uppercase tracking-[0.2em] mb-2">Sanctuary</h4>
      <a class="font-['DM_Sans'] text-sm text-surface-variant opacity-70 hover:opacity-100 hover:text-secondary-fixed transition-all" href="rooms.php">Hostel (AC Dorm)</a>
      <a class="font-['DM_Sans'] text-sm text-surface-variant opacity-70 hover:opacity-100 hover:text-secondary-fixed transition-all" href="rooms.php">Couple Room (Private AC)</a>
      <a class="font-['DM_Sans'] text-sm text-surface-variant opacity-70 hover:opacity-100 hover:text-secondary-fixed transition-all" href="rooms.php">Family Room (Private AC)</a>
    </div>

    <!-- Activities -->
    <div class="col-span-1 md:col-span-2 flex flex-col gap-3">
      <h4 class="font-cinzel text-sm md:text-base text-secondary-fixed uppercase tracking-[0.2em] mb-2">Activities</h4>
      <a class="font-['DM_Sans'] text-sm text-surface-variant opacity-70 hover:opacity-100 hover:text-secondary-fixed transition-all" href="activities.php">Traditional Cooking</a>
      <a class="font-['DM_Sans'] text-sm text-surface-variant opacity-70 hover:opacity-100 hover:text-secondary-fixed transition-all" href="activities.php">Wildlife Safaris</a>
      <a class="font-['DM_Sans'] text-sm text-surface-variant opacity-70 hover:opacity-100 hover:text-secondary-fixed transition-all" href="activities.php">Open Air Gym &amp; Fitness</a>
      <a class="font-['DM_Sans'] text-sm text-surface-variant opacity-70 hover:opacity-100 hover:text-secondary-fixed transition-all" href="activities.php">Lake Boat Rides &amp; Rafting</a>
    </div>

    <!-- About & Legal -->
    <div class="col-span-1 md:col-span-3 flex flex-col gap-3">
      <h4 class="font-cinzel text-sm md:text-base text-secondary-fixed uppercase tracking-[0.2em] mb-2">About &amp; Events</h4>
      <a class="font-['DM_Sans'] text-sm text-surface-variant opacity-70 hover:opacity-100 hover:text-secondary-fixed transition-all" href="heritage.php">Our Story &amp; Legacy</a>
      <a class="font-['DM_Sans'] text-sm text-surface-variant opacity-70 hover:opacity-100 hover:text-secondary-fixed transition-all" href="heritage.php">Seminars &amp; Events</a>
      <a class="font-['DM_Sans'] text-sm text-surface-variant opacity-70 hover:opacity-100 hover:text-secondary-fixed transition-all" href="heritage.php">Visual Guest Gallery</a>
      <a class="font-['DM_Sans'] text-sm text-surface-variant opacity-70 hover:opacity-100 hover:text-secondary-fixed transition-all" href="https://wa.me/94766800222" target="_blank">Contact Us</a>
    </div>
  </div>

  <!-- Bottom bar -->
  <div class="mt-12 px-5 md:px-16 max-w-[1280px] mx-auto border-t border-secondary/20 pt-8 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 text-surface-variant opacity-75 font-['DM_Sans'] text-[13px]">
    <!-- Left: Copyright info -->
    <div>
      <p>&copy; <?php echo date('Y'); ?> GreenSenz Resort & Hostel. All rights reserved.</p>
      <p class="text-[11px] opacity-75 mt-1">Reg Name: Wildflower Resort | Owner: Sajith Pinnalwatta</p>
    </div>

    <!-- Center: Legal Links -->
    <div class="flex items-center gap-3 text-[12px] opacity-80">
      <a href="#" class="hover:text-secondary-fixed transition-colors">Privacy Policy</a>
      <span class="opacity-30">|</span>
      <a href="#" class="hover:text-secondary-fixed transition-colors">Terms of Service</a>
    </div>

    <!-- Right: Contact info with icons -->
    <div class="flex flex-col sm:flex-row flex-wrap gap-x-6 gap-y-3 text-[12px]">
      <a href="https://wa.me/94766800222" target="_blank" class="flex items-center gap-2 hover:text-secondary-fixed transition-all duration-300">
        <span class="material-symbols-outlined text-secondary-fixed text-[18px]">forum</span>
        <span>WhatsApp: 0766 800 222</span>
      </a>
      <a href="tel:0766800222" class="flex items-center gap-2 hover:text-secondary-fixed transition-all duration-300">
        <span class="material-symbols-outlined text-secondary-fixed text-[18px]">call</span>
        <span>Call: 0766 800 222 / 0770 576 976</span>
      </a>
      <a href="mailto:greensenzbywildflower@gmail.com" class="flex items-center gap-2 hover:text-secondary-fixed transition-all duration-300">
        <span class="material-symbols-outlined text-secondary-fixed text-[18px]">mail</span>
        <span>greensenzbywildflower@gmail.com</span>
      </a>
    </div>
  </div>
</footer>

<script>
  // Scroll-reveal for .reveal elements
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
        revealObserver.unobserve(e.target);
      }
    });
  }, { threshold: 0.12 });
  document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));
</script>
