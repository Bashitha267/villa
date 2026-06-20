<?php
$pageTitle = "Rooms & Co-Living | GreenSenz Resort & Hostel";
$pageDesc = "Explore our comfortable AC Dormitories, private AC & Non-AC rooms, and flexible monthly co-living packages near Sigiriya. Pet-friendly and surrounded by nature.";
?>
<!DOCTYPE html>
<html class="scroll-smooth" lang="en">
<head>
    <?php include 'includes/head.php'; ?>
</head>
<body class="bg-[#F9F3E8] text-on-background font-body-md batik-bg">

    <!-- Top Navigation -->
    <?php include 'includes/nav.php'; ?>

    <main class="pt-32 pb-20">
        <!-- Hero Title Section -->
        <section class="max-w-container-max mx-auto px-margin-desktop text-center mb-16 reveal">
            <h1 class="font-headline-xl text-headline-xl text-primary mb-4 font-semibold">Our Sanctuaries</h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto italic">
                Decent accommodation facilities surrounded by greeny nature. Perfect for digital nomads, remote workers, long stays, and group adventures.
            </p>
        </section>

        <!-- Room Grid -->
        <section class="max-w-container-max mx-auto px-margin-desktop">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
                <?php 
                include_once 'data.php'; 
                foreach ($rooms as $room): 
                ?>
                <!-- Room Card: <?php echo htmlspecialchars($room['title']); ?> -->
                <div class="room-card bg-[#F5ECD6] rounded-xl overflow-hidden transition-all duration-300 border border-transparent saffron-glow group reveal" data-category="<?php echo htmlspecialchars($room['category']); ?>">
                    <div class="h-80 relative overflow-hidden">
                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?php echo htmlspecialchars($room['image']); ?>" alt="<?php echo htmlspecialchars($room['title']); ?>"/>
                        <?php if (!empty($room['badge'])): ?>
                        <div class="absolute top-4 left-4 bg-tertiary-container/80 backdrop-blur-sm text-tertiary-fixed px-3 py-1 text-xs font-accent-label uppercase tracking-widest rounded-sm">
                            <?php echo htmlspecialchars($room['badge']); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="p-8">
                        <div class="wood-divider mb-6"></div>
                        <div class="flex justify-between items-end mb-4">
                            <h2 class="font-headline-md text-headline-md text-primary"><?php echo htmlspecialchars($room['title']); ?></h2>
                        </div>
                        <p class="font-body-md text-body-md text-on-surface-variant mb-6 line-clamp-2">
                            <?php echo htmlspecialchars($room['desc']); ?>
                        </p>
                        <div class="flex flex-wrap items-center gap-6 mb-8 text-on-surface-variant">
                            <?php foreach ($room['icons'] as $ico): ?>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-secondary"><?php echo htmlspecialchars($ico['icon']); ?></span>
                                <span class="font-caption text-caption"><?php echo htmlspecialchars($ico['label']); ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <a href="https://wa.me/94766800222" target="_blank" class="block w-full text-center bg-primary-container text-on-primary py-4 font-accent-label text-accent-label uppercase tracking-widest hover:opacity-90 transition-opacity shadow-lg">
                            Inquire via WhatsApp
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Resort Valuables & Inclusions -->
        <section class="mt-24 max-w-container-max mx-auto px-margin-desktop reveal">
            <div class="bg-on-background text-surface-container rounded-2xl p-8 md:p-12 shadow-2xl">
                <div class="text-center md:text-left mb-8">
                    <span class="font-accent-label text-sm md:text-base text-secondary-fixed uppercase tracking-[0.2em]">Our Values &amp; Inclusions</span>
                    <h3 class="font-headline-lg text-headline-lg text-secondary-fixed mt-2 mb-4">What We Offer Our Guests</h3>
                    <p class="font-body-lg text-surface-container/80 max-w-3xl">
                        Discover the unique features, activities, and supportive community environment we provide to ensure your stay near Sigiriya is comfortable, inspiring, and filled with connection.
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 border-t border-b border-secondary/20 py-8 text-surface-container">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary-fixed mt-0.5">wifi</span>
                        <div>
                            <strong class="font-headline-md text-base text-secondary-fixed block">Free High-Speed WiFi</strong>
                            <span class="font-body-sm opacity-80">Stay connected seamlessly with our high-speed internet.</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary-fixed mt-0.5">forest</span>
                        <div>
                            <strong class="font-headline-md text-base text-secondary-fixed block">Charming &amp; Greeny Nature</strong>
                            <span class="font-body-sm opacity-80">Surrounded by lush tropical vegetation and serene nature.</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary-fixed mt-0.5">explore</span>
                        <div>
                            <strong class="font-headline-md text-base text-secondary-fixed block">Peaceful Villageside Location</strong>
                            <span class="font-body-sm opacity-80">Near Sigiriya Rock, Pidurangala Rock, and Dambulla Cave Temple.</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary-fixed mt-0.5">fitness_center</span>
                        <div>
                            <strong class="font-headline-md text-base text-secondary-fixed block">Daily Gym &amp; Movement</strong>
                            <span class="font-body-sm opacity-80">Keep fit with free access to our open-air outdoor gym.</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary-fixed mt-0.5">restaurant</span>
                        <div>
                            <strong class="font-headline-md text-base text-secondary-fixed block">Traditional Cooking Lessons</strong>
                            <span class="font-body-sm opacity-80">Learn to cook and eat healthy Sri Lankan curries made with love.</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary-fixed mt-0.5">forum</span>
                        <div>
                            <strong class="font-headline-md text-base text-secondary-fixed block">Community Dinners</strong>
                            <span class="font-body-sm opacity-80">Cozy evenings sharing stories and connecting with other travelers.</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary-fixed mt-0.5">wb_sunny</span>
                        <div>
                            <strong class="font-headline-md text-base text-secondary-fixed block">Sunny Afternoons &amp; Sunsets</strong>
                            <span class="font-body-sm opacity-80">Relaxed tropical afternoons and magical sunset canal walks.</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary-fixed mt-0.5">groups</span>
                        <div>
                            <strong class="font-headline-md text-base text-secondary-fixed block">Supportive Co-Living Vibe</strong>
                            <span class="font-body-sm opacity-80">A warm, welcoming household ideal for long stays and digital nomads.</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary-fixed mt-0.5">pets</span>
                        <div>
                            <strong class="font-headline-md text-base text-secondary-fixed block">Pets Allowed &amp; Welcomed</strong>
                            <span class="font-body-sm opacity-80">Bring your furry friends along to enjoy our green open spaces.</span>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex flex-col sm:flex-row items-center justify-between gap-6">
                    <div>
                        <p class="font-body-md text-sm opacity-80">Ready to join our community? Contact us today to plan your stay!</p>
                    </div>
                    <div class="flex gap-4">
                        <a href="tel:0766800222" class="bg-secondary-fixed text-on-secondary-fixed px-8 py-3.5 font-accent-label text-xs uppercase tracking-widest hover:bg-white hover:text-primary transition-all">Call Now</a>
                        <a href="https://wa.me/94766800222" target="_blank" class="bg-transparent border border-white text-white px-8 py-3.5 font-accent-label text-xs uppercase tracking-widest hover:bg-white hover:text-primary transition-all">WhatsApp Us</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script>
    </script>
</body>
</html>
