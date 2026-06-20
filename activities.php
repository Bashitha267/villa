<?php
$pageTitle = "Activities & Experiences | GreenSenz Resort & Hostel";
$pageDesc = "Participate in traditional cooking lessons, open-air coworking, wildlife safaris, fitness training, and team building events near Sigiriya. Fun and connection guaranteed.";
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
            <span class="font-accent-label text-sm md:text-base text-secondary uppercase tracking-[0.3em]">Resort Vibe</span>
            <h1 class="font-headline-xl text-headline-xl text-primary mt-4 mb-4 font-semibold">Resort Activities &amp; Vibe</h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto italic">
                Rediscover yourself, move, laugh, cook, train &amp; enjoy life together under the Sri Lankan tropical sun.
            </p>
        </section>

        <!-- Activities List -->
        <section class="max-w-container-max mx-auto px-5 md:px-16 space-y-24">
            <?php 
            include 'data.php'; 
            foreach ($activities as $index => $act): 
                $isEven = ($index % 2 === 0);
            ?>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center reveal <?php echo !$isEven ? 'lg:flex-row-reverse' : ''; ?>">
                    <div class="<?php echo !$isEven ? 'lg:order-2' : ''; ?> rounded-xl overflow-hidden shadow-lg h-96 relative">
                        <img class="w-full h-full object-cover" src="<?php echo htmlspecialchars($act['image']); ?>" alt="<?php echo htmlspecialchars($act['title']); ?>"/>
                    </div>
                    <div class="<?php echo !$isEven ? 'lg:order-1' : ''; ?>">
                        <span class="font-accent-label text-xs uppercase bg-primary text-white px-3 py-1 rounded-sm"><?php echo htmlspecialchars($act['tag']); ?></span>
                        <h2 class="font-headline-lg text-headline-lg text-primary mt-4 mb-4"><?php echo htmlspecialchars($act['title']); ?></h2>
                        <p class="font-body-md text-body-md text-on-surface-variant mb-6">
                            <?php echo htmlspecialchars($act['desc']); ?>
                        </p>
                        <div class="flex gap-4">
                            <?php foreach ($act['icons'] as $ico): ?>
                                <span class="font-caption text-caption text-secondary flex items-center gap-1">
                                    <span class="material-symbols-outlined text-base"><?php echo htmlspecialchars($ico['icon']); ?></span> <?php echo htmlspecialchars($ico['label']); ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>

        <!-- Nearby Tourist Attractions Section -->
        <section class="mt-24 py-20 bg-surface-container-low reveal">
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
    </main>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

</body>
</html>
