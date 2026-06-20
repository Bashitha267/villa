<?php
include_once 'data.php';
$pageTitle = "GreenSenz Resort & Hostel | Best Place to Stay in Sigiriya";
$pageDesc = "Find your tribe at GreenSenz Resort & Hostel, the best place to stay in Sigiriya. Enjoy free open-air coworking, outdoor gym, traditional cooking, and a warm co-living vibe surrounded by tropical nature.";
?>
<!DOCTYPE html>
<html class="scroll-smooth" lang="en">
<head>
    <?php include 'includes/head.php'; ?>
    <style>
        /* Smooth scrolling container for carousel */
        .carousel-container {
            display: flex;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
        }
        .carousel-container::-webkit-scrollbar {
            display: none;
        }
        .carousel-item {
            scroll-snap-align: start;
            flex-shrink: 0;
        }
    </style>
</head>
<body class="bg-background text-on-background selection:bg-secondary-container">

    <!-- Top Navigation -->
    <?php include 'includes/nav.php'; ?>

    <!-- 1st: Slideshow Hero Section -->
    <section class="relative h-screen w-full overflow-hidden flex items-center justify-center text-center">
        <!-- Background Slideshow Containers -->
        <div class="absolute inset-0 z-0">
            <!-- Desktop Slideshow (visible on md and up) -->
            <div class="hidden md:block absolute inset-0">
                <?php foreach ($slideshow['desktop'] as $idx => $imgUrl): ?>
                <div id="hero-slide-desktop-<?php echo ($idx + 1); ?>" class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 <?php echo $idx === 0 ? 'opacity-100' : 'opacity-0'; ?>" style="background-image: url('<?php echo htmlspecialchars($imgUrl); ?>')"></div>
                <?php endforeach; ?>
            </div>
            <!-- Mobile Slideshow (visible on mobile screens) -->
            <div class="block md:hidden absolute inset-0">
                <?php foreach ($slideshow['mobile'] as $idx => $imgUrl): ?>
                <div id="hero-slide-mobile-<?php echo ($idx + 1); ?>" class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 <?php echo $idx === 0 ? 'opacity-100' : 'opacity-0'; ?>" style="background-image: url('<?php echo htmlspecialchars($imgUrl); ?>')"></div>
                <?php endforeach; ?>
            </div>
            <div class="absolute inset-0 bg-black/45"></div>
            <div class="absolute inset-0 batik-overlay opacity-10"></div>
            <div class="absolute inset-0 hero-gradient"></div>
        </div>
        <!-- Content -->
        <div class="relative z-10 px-margin-mobile md:px-margin-desktop max-w-4xl">
            <span class="font-accent-label text-sm md:text-base text-secondary-fixed tracking-widest uppercase mb-4 block drop-shadow-md">Best Place to Stay in Sigiriya</span>
            <h1 class="font-headline-xl text-headline-xl text-white mb-6 leading-none drop-shadow-lg">
                Discover Your Tribe <br/>at GreenSenz
            </h1>
            <p class="font-body-lg text-body-lg text-white/95 max-w-xl mx-auto italic mb-12 drop-shadow">
                We're building more than just desks; we're fostering connections and fueling big ideas right here near Sigiriya.
            </p>
            <div class="flex flex-wrap gap-4 justify-center">
                <a href="rooms.php" class="bg-secondary text-white font-accent-label text-xs uppercase tracking-widest px-8 py-4 rounded hover:bg-opacity-90 transition-all shadow-md">
                    Explore Accommodations
                </a>
                <a href="activities.php" class="bg-transparent border-2 border-white text-white font-accent-label text-xs uppercase tracking-widest px-8 py-4 rounded hover:bg-white hover:text-primary transition-all shadow-md">
                    View Resort Vibe
                </a>
            </div>
        </div>
    </section>

    <!-- 2nd: Welcome & Vibe Section -->
    <section class="py-24 px-5 md:px-16 bg-background max-w-[1280px] mx-auto reveal">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-5">
                <span class="font-accent-label text-sm md:text-base text-secondary tracking-widest uppercase">Best Place to Stay in Sigiriya</span>
                <h2 class="font-headline-lg text-[42px] leading-tight text-primary font-semibold mt-2 mb-6">
                    Charming, Greeny & Surrounded by Nature
                </h2>
                <p class="font-body-md text-on-surface-variant mb-6 leading-relaxed">
                    Nestled in a peaceful villageside close to the world-famous <strong>Sigiriya Rock</strong>, <strong>Pidurangala Rock</strong>, and the <strong>Dambulla Cave Temple</strong>, GreenSenz Resort & Hostel (Reg. Wildflower Resort) is designed for connection and sharing. Whether you are a digital nomad, remote worker, long-stay creative, or group traveler, we invite you to experience our supportive family co-living vibe.
                </p>
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-secondary">wifi</span>
                        <span class="font-body-md text-sm">Free High-Speed Wi-Fi</span>
                    </div>
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-secondary">forest</span>
                        <span class="font-body-md text-sm">Lush Green Vibe</span>
                    </div>
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-secondary">workspace_premium</span>
                        <span class="font-body-md text-sm">Coworking Space</span>
                    </div>
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-secondary">pets</span>
                        <span class="font-body-md text-sm">Pets Allowed</span>
                    </div>
                </div>
                <a href="heritage.php">
                    <button class="bg-primary text-white font-accent-label text-xs uppercase tracking-widest px-8 py-3 rounded hover:bg-opacity-90 transition-all">
                        Our Story & Legacy
                    </button>
                </a>
            </div>
            <div class="lg:col-span-7">
                <div class="rounded-xl overflow-hidden shadow-lg aspect-[16/10]">
                    <img class="w-full h-full object-cover" src="https://res.cloudinary.com/dnfbik3if/image/upload/v1781938193/485810758_1158793929272711_7017811035855500420_n_qw6j6j.jpg"/>
                </div>
            </div>
        </div>
    </section>

    <!-- 3rd: Sliding Gallery Carousel -->
    <section class="py-16 bg-surface-container-low reveal">
        <div class="max-w-[1280px] mx-auto px-5 md:px-16 flex justify-between items-end mb-8">
            <div>
                <span class="font-accent-label text-sm md:text-base text-secondary tracking-widest uppercase">Visual Journey</span>
                <h2 class="font-headline-lg text-headline-lg text-primary mt-2">Life at GreenSenz</h2>
            </div>
            <!-- Slide buttons -->
            <div class="flex gap-2">
                <button onclick="scrollGallery(-320)" class="w-10 h-10 rounded-full border border-secondary text-secondary flex items-center justify-center hover:bg-secondary hover:text-white transition-colors" aria-label="Previous image">
                    <span class="material-symbols-outlined text-xl">chevron_left</span>
                </button>
                <button onclick="scrollGallery(320)" class="w-10 h-10 rounded-full border border-secondary text-secondary flex items-center justify-center hover:bg-secondary hover:text-white transition-colors" aria-label="Next image">
                    <span class="material-symbols-outlined text-xl">chevron_right</span>
                </button>
            </div>
        </div>
        
        <div id="gallery-carousel" class="carousel-container gap-6 px-5 md:px-16 pb-6">
            <?php 
            foreach ($activities as $act): 
            ?>
            <div class="carousel-item w-80 h-96 rounded-xl overflow-hidden relative group">
                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?php echo htmlspecialchars($act['image']); ?>" alt="<?php echo htmlspecialchars($act['title']); ?>"/>
                <div class="absolute bottom-4 left-4 bg-primary/95 text-white text-xs px-3 py-1 font-accent-label uppercase rounded-sm"><?php echo htmlspecialchars($act['title']); ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 4th: Featured Accommodations -->
    <section class="py-24 px-5 md:px-16 bg-background max-w-[1280px] mx-auto reveal">
        <div class="text-center mb-16">
            <span class="font-accent-label text-sm md:text-base text-secondary tracking-widest uppercase">Decent Facilities & Vibe</span>
            <h2 class="font-headline-lg text-headline-lg text-primary mt-2">Rooms &amp; Hostels</h2>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <?php 
            foreach ($rooms as $room): 
            ?>
            <div class="bg-[#F5ECD6] rounded-xl overflow-hidden border border-transparent saffron-glow group">
                <div class="h-72 overflow-hidden relative">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?php echo htmlspecialchars($room['image']); ?>" alt="<?php echo htmlspecialchars($room['title']); ?>"/>
                </div>
                <div class="p-8">
                    <div class="wood-divider mb-6"></div>
                    <h3 class="font-headline-md text-primary mb-2"><?php echo htmlspecialchars($room['title']); ?></h3>
                    <p class="font-body-sm text-on-surface-variant mb-6"><?php echo htmlspecialchars($room['desc']); ?></p>
                    <a href="rooms.php" class="font-accent-label text-xs text-secondary uppercase tracking-widest hover:text-primary transition-colors">View Details →</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 5th: Highlight Package and Events Callout -->
    <section class="py-20 px-5 md:px-16 bg-surface-container-low reveal">
        <div class="max-w-[1280px] mx-auto text-center">
            <span class="font-accent-label text-sm md:text-base text-secondary tracking-widest uppercase">Seminars (Sammantrana), Events &amp; Group Getaways</span>
            <h2 class="font-headline-lg text-headline-lg text-primary mt-2 mb-6">Host Your Events &amp; Team Getaways</h2>
            <p class="font-body-lg text-on-surface-variant max-w-3xl mx-auto mb-10">
                Are you looking for a place to host your <strong>office function</strong>, <strong>birthday party</strong>, <strong>office day out</strong>, <strong>BBQ or BYOB</strong>, <strong>seminar (sammantrana)</strong>, or <strong>staff training</strong>? We are ready to welcome you! Enjoy our delicious bites at the restaurant, custom burgers at the Cafe, and our decent accommodation facilities.
            </p>
            <div class="bg-[#F5ECD6] border border-secondary/30 rounded-xl p-8 max-w-4xl mx-auto text-left shadow-md">
                <h4 class="font-headline-md text-primary mb-6 flex items-center gap-2 border-b border-secondary/20 pb-4 justify-center md:justify-start">
                    <span class="material-symbols-outlined text-secondary text-2xl">spa</span> Included In Your Stay
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-4">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary mt-0.5">wifi</span>
                        <div>
                            <strong class="font-headline-md text-base text-primary block">Free High-Speed WiFi</strong>
                            <span class="font-body-sm text-on-surface-variant">Stay connected seamlessly with our high-speed internet.</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary mt-0.5">forest</span>
                        <div>
                            <strong class="font-headline-md text-base text-primary block">Charming &amp; Greeny Nature</strong>
                            <span class="font-body-sm text-on-surface-variant">Surrounded by lush tropical vegetation and serene nature.</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary mt-0.5">explore</span>
                        <div>
                            <strong class="font-headline-md text-base text-primary block">Peaceful Villageside Location</strong>
                            <span class="font-body-sm text-on-surface-variant">Near Sigiriya Rock, Pidurangala Rock, and Dambulla Cave Temple.</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary mt-0.5">fitness_center</span>
                        <div>
                            <strong class="font-headline-md text-base text-primary block">Daily Gym &amp; Movement</strong>
                            <span class="font-body-sm text-on-surface-variant">Keep your body and mind fresh with free outdoor gym access.</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary mt-0.5">restaurant</span>
                        <div>
                            <strong class="font-headline-md text-base text-primary block">Traditional Cooking Lessons</strong>
                            <span class="font-body-sm text-on-surface-variant">Learn to cook and eat healthy Sri Lankan curries made with love.</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary mt-0.5">forum</span>
                        <div>
                            <strong class="font-headline-md text-base text-primary block">Community Dinners &amp; Conversations</strong>
                            <span class="font-body-sm text-on-surface-variant">Cozy evenings sharing stories and connecting with other travelers.</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary mt-0.5">wb_sunny</span>
                        <div>
                            <strong class="font-headline-md text-base text-primary block">Sunny Afternoons &amp; Sunsets</strong>
                            <span class="font-body-sm text-on-surface-variant">Relaxed tropical afternoons and magical sunset canal walks.</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary mt-0.5">groups</span>
                        <div>
                            <strong class="font-headline-md text-base text-primary block">Supportive Co-Living Family Vibe</strong>
                            <span class="font-body-sm text-on-surface-variant">A warm, welcoming household ideal for long stays and digital nomads.</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary mt-0.5">pets</span>
                        <div>
                            <strong class="font-headline-md text-base text-primary block">Pets Allowed &amp; Welcomed</strong>
                            <span class="font-body-sm text-on-surface-variant">Bring your furry friends along to enjoy our green open spaces.</span>
                        </div>
                    </div>
                </div>
                <div class="mt-8 text-center border-t border-secondary/20 pt-6">
                    <a href="https://wa.me/94766800222" target="_blank" class="inline-block bg-primary text-white font-accent-label text-xs uppercase tracking-widest px-8 py-3.5 rounded hover:bg-opacity-90 transition-all shadow-md">Plan Your Stay With Us</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Nearby Tourist Attractions Section -->
    <section class="py-24 bg-surface-container-low reveal">
        <div class="max-w-[1280px] mx-auto px-5 md:px-16 text-center">
            <span class="font-accent-label text-sm md:text-base text-secondary tracking-widest uppercase">Sigiriya Surroundings</span>
            <h3 class="font-headline-lg text-headline-lg text-primary mt-2 mb-12">Nearby Tourist Hotspots</h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-left">
                <!-- Card 1: Sigiriya Rock -->
                <div class="bg-[#F5ECD6] rounded-xl overflow-hidden shadow-sm border border-transparent saffron-glow group transition-all duration-300">
                    <div class="h-40 overflow-hidden relative">
                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://images.unsplash.com/photo-1578593139811-2928678970e7?auto=format&fit=crop&w=600&q=80" alt="Sigiriya Rock Fortress"/>
                    </div>
                    <div class="p-6">
                        <h4 class="font-headline-md text-xl text-primary mb-2">Sigiriya Rock</h4>
                        <p class="font-body-sm text-on-surface-variant">The world-famous 8th Wonder of the World and ancient fortress, located just minutes away.</p>
                    </div>
                </div>
                <!-- Card 2: Pidurangala Rock -->
                <div class="bg-[#F5ECD6] rounded-xl overflow-hidden shadow-sm border border-transparent saffron-glow group transition-all duration-300">
                    <div class="h-40 overflow-hidden relative">
                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://images.unsplash.com/photo-1608958415210-911e2f7b8f9e?auto=format&fit=crop&w=600&q=80" alt="Pidurangala Rock Sunrise"/>
                    </div>
                    <div class="p-6">
                        <h4 class="font-headline-md text-xl text-primary mb-2">Pidurangala Rock</h4>
                        <p class="font-body-sm text-on-surface-variant">Famous for offering the best sunrise and panoramic views of Sigiriya Rock Fortress.</p>
                    </div>
                </div>
                <!-- Card 3: Dambulla Cave Temple -->
                <div class="bg-[#F5ECD6] rounded-xl overflow-hidden shadow-sm border border-transparent saffron-glow group transition-all duration-300">
                    <div class="h-40 overflow-hidden relative">
                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://images.unsplash.com/photo-1586861635167-e5223aadc9fe?auto=format&fit=crop&w=600&q=80" alt="Dambulla Cave Golden Temple"/>
                    </div>
                    <div class="p-6">
                        <h4 class="font-headline-md text-xl text-primary mb-2">Dambulla Cave Temple</h4>
                        <p class="font-body-sm text-on-surface-variant">Also known as the Golden Temple, featuring ancient Buddhist mural paintings and statues.</p>
                    </div>
                </div>
                <!-- Card 4: Kandalama Lake -->
                <div class="bg-[#F5ECD6] rounded-xl overflow-hidden shadow-sm border border-transparent saffron-glow group transition-all duration-300">
                    <div class="h-40 overflow-hidden relative">
                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://images.unsplash.com/photo-1590001155093-a3c66ab0c3ff?auto=format&fit=crop&w=600&q=80" alt="Kandalama Lake Sunset"/>
                    </div>
                    <div class="p-6">
                        <h4 class="font-headline-md text-xl text-primary mb-2">Kandalama Lake</h4>
                        <p class="font-body-sm text-on-surface-variant">A peaceful and picturesque reservoir perfect for sunset walks and scenic views.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script>
        // Hero background slideshow
        let currentDesktopSlide = 1;
        let currentMobileSlide = 1;
        const totalDesktopSlides = <?php echo count($slideshow['desktop']); ?>;
        const totalMobileSlides = <?php echo count($slideshow['mobile']); ?>;

        setInterval(() => {
            // Desktop Transition
            const currentDesktopEl = document.getElementById(`hero-slide-desktop-${currentDesktopSlide}`);
            if (currentDesktopEl) {
                currentDesktopEl.classList.remove('opacity-100');
                currentDesktopEl.classList.add('opacity-0');
                currentDesktopSlide = currentDesktopSlide === totalDesktopSlides ? 1 : currentDesktopSlide + 1;
                const nextDesktopEl = document.getElementById(`hero-slide-desktop-${currentDesktopSlide}`);
                if (nextDesktopEl) {
                    nextDesktopEl.classList.remove('opacity-0');
                    nextDesktopEl.classList.add('opacity-100');
                }
            }

            // Mobile Transition
            const currentMobileEl = document.getElementById(`hero-slide-mobile-${currentMobileSlide}`);
            if (currentMobileEl) {
                currentMobileEl.classList.remove('opacity-100');
                currentMobileEl.classList.add('opacity-0');
                currentMobileSlide = currentMobileSlide === totalMobileSlides ? 1 : currentMobileSlide + 1;
                const nextMobileEl = document.getElementById(`hero-slide-mobile-${currentMobileSlide}`);
                if (nextMobileEl) {
                    nextMobileEl.classList.remove('opacity-0');
                    nextMobileEl.classList.add('opacity-100');
                }
            }
        }, 5000);

        // Scroll helper for sliding gallery carousel
        function scrollGallery(val) {
            const carousel = document.getElementById('gallery-carousel');
            carousel.scrollBy({ left: val, behavior: 'smooth' });
        }
    </script>
</body>
</html>
