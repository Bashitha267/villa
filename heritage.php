<?php
include_once 'data.php';
$pageTitle = "About Us & Heritage | GreenSenz Resort & Hostel";
$pageDesc = "Learn about our rich history since 1924, our community co-living vibe, group event hosting options, and explore our visual guest gallery near Sigiriya.";

// Gather unique, non-empty image URLs for the gallery
$galleryImages = [];
foreach ($slideshow['desktop'] as $img) {
    if (!empty($img)) {
        $galleryImages[] = [
            'url' => $img,
            'title' => 'Resort View'
        ];
    }
}
foreach ($slideshow['mobile'] as $img) {
    if (!empty($img)) {
        $galleryImages[] = [
            'url' => $img,
            'title' => 'Vibe & Fitness'
        ];
    }
}
foreach ($rooms as $room) {
    if (!empty($room['image'])) {
        $galleryImages[] = [
            'url' => $room['image'],
            'title' => $room['title']
        ];
    }
}
foreach ($activities as $act) {
    if (!empty($act['image'])) {
        $galleryImages[] = [
            'url' => $act['image'],
            'title' => $act['title']
        ];
    }
}

// Remove duplicate URLs
$uniqueUrls = [];
$finalGallery = [];
foreach ($galleryImages as $item) {
    if (!in_array($item['url'], $uniqueUrls)) {
        $uniqueUrls[] = $item['url'];
        $finalGallery[] = $item;
    }
}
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
            <span class="font-accent-label text-sm md:text-base text-secondary uppercase tracking-[0.3em]">Our Story &amp; Vibe</span>
            <h1 class="font-headline-xl text-headline-xl text-primary mt-4 mb-4 font-semibold">About GreenSenz</h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto italic">
                A sanctuary near Sigiriya where history breathes, nature inspires, and global travelers connect as a family.
            </p>
        </section>

        <!-- Concept & Co-Living Vibe -->
        <section class="max-w-[1280px] mx-auto px-5 md:px-16 mb-24 reveal">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-5">
                    <span class="font-accent-label text-sm md:text-base text-secondary tracking-widest uppercase">The Vibe</span>
                    <h2 class="font-headline-lg text-headline-lg text-primary mt-2 mb-6">A Warm Co-Living Family Vibe</h2>
                    <p class="font-body-md text-on-surface-variant mb-6 leading-relaxed">
                        At GreenSenz Resort & Hostel (Reg. Wildflower Resort), we are building a supportive environment that is perfect for digital nomads, remote workers, long stays, and creative souls. Surrounded by tropical nature and peaceful villageside tranquility, our space features an open-air coworking setup and a vibrant community house where you can work, share stories, and build lasting friendships.
                    </p>
                    <p class="font-body-md text-on-surface-variant leading-relaxed">
                        We encourage a slow-paced lifestyle focused on wellness and connection. From working out in our outdoor gym to gathering around the dining table, you will feel part of the family from day one.
                    </p>
                </div>
                <div class="lg:col-span-7 rounded-xl overflow-hidden shadow-lg aspect-[16/10]">
                    <img class="w-full h-full object-cover" src="https://res.cloudinary.com/dnfbik3if/image/upload/v1781938193/485810758_1158793929272711_7017811035855500420_n_qw6j6j.jpg" alt="Co-Living Community"/>
                </div>
            </div>
        </section>

        <!-- Seminars & Group Events -->
        <section class="py-20 bg-surface-container-low mb-24">
            <div class="max-w-[1280px] mx-auto px-5 md:px-16 text-center reveal">
                <span class="font-accent-label text-sm md:text-base text-secondary tracking-widest uppercase">Seminars &amp; Event Hosting</span>
                <h2 class="font-headline-lg text-headline-lg text-primary mt-2 mb-6">Host Your Events With Us</h2>
                <p class="font-body-lg text-on-surface-variant max-w-3xl mx-auto mb-12">
                    Looking for a tropical setting to bring your team together? We are fully equipped to host your <strong>office function</strong>, <strong>birthday party</strong>, <strong>office day out</strong>, <strong>BBQ or BYOB getaways</strong>, and <strong>seminars (sammantrana)</strong>. Let us provide comfortable, decent accommodations and handle your event plans while your group explores Sigiriya.
                </p>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left max-w-5xl mx-auto">
                    <div class="bg-background rounded-xl p-8 border border-outline-variant/30 shadow-sm">
                        <span class="material-symbols-outlined text-secondary text-4xl mb-4">co_present</span>
                        <h4 class="font-headline-md text-xl text-primary mb-2">Seminars &amp; Workshops</h4>
                        <p class="font-body-sm text-on-surface-variant">Host staff training, seminars (sammantrana), or educational workshops in a relaxing, focus-oriented environment.</p>
                    </div>
                    <div class="bg-background rounded-xl p-8 border border-outline-variant/30 shadow-sm">
                        <span class="material-symbols-outlined text-secondary text-4xl mb-4">celebration</span>
                        <h4 class="font-headline-md text-xl text-primary mb-2">Parties &amp; Functions</h4>
                        <p class="font-body-sm text-on-surface-variant">Celebrate special occasions with custom catering options, birthday setups, and custom burgers from our cafe.</p>
                    </div>
                    <div class="bg-background rounded-xl p-8 border border-outline-variant/30 shadow-sm">
                        <span class="material-symbols-outlined text-secondary text-4xl mb-4">local_fire_department</span>
                        <h4 class="font-headline-md text-xl text-primary mb-2">BBQ &amp; BYOB Events</h4>
                        <p class="font-body-sm text-on-surface-variant">Enjoy relaxing evenings with our outdoor BBQ grill setup and group dining spaces designed for social events.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Heritage Narrative & Timeline -->
        <section class="max-w-[1280px] mx-auto px-5 md:px-16 mb-24 reveal">
            <div class="text-center mb-16">
                <span class="font-accent-label text-sm md:text-base text-secondary tracking-widest uppercase">Our Legacy</span>
                <h2 class="font-headline-lg text-headline-lg text-primary mt-2">A Century of Heritage</h2>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center mb-16">
                <div class="lg:col-span-6 rounded-xl overflow-hidden shadow-lg h-[400px]">
                    <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1546768292-cd12e850f406?auto=format&fit=crop&w=800&q=80" alt="Resort Colonial Architecture"/>
                </div>
                <div class="lg:col-span-6">
                    <h3 class="font-headline-md text-headline-md text-primary mb-4">A Century of Stories</h3>
                    <p class="font-body-md text-body-md text-on-surface-variant mb-4 leading-relaxed">
                        Every stone, every timber, and every batik-patterned textile tells a story of craftsmanship passed down through generations. We invite you to step into a sanctuary where history breathes, and modern comfort is defined by the depth of cultural connection.
                    </p>
                    <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                        Today, we continue to honor these traditions by sourcing locally, supporting traditional artisans, and protecting the delicate ecosystems that surround our estate.
                    </p>
                </div>
            </div>

        </section>

        <!-- Quote Callout -->
        <section class="max-w-4xl mx-auto px-5 py-12 text-center reveal">
            <span class="text-secondary text-6xl font-serif">“</span>
            <p class="font-headline-md text-headline-md text-primary italic max-w-2xl mx-auto mb-6">
                At GreenSenz Resort & Hostel, luxury isn't found in the excess, but in the quiet moments of connection—between the traveler and the land, the guest and the artisan, and the present and the past.
            </p>
            <span class="font-accent-label text-accent-label text-on-surface-variant uppercase tracking-widest">— Sajith Pinnalwatta, Owner</span>
        </section>

        <!-- Gallery Section -->
        <section class="max-w-[1280px] mx-auto px-5 md:px-16 mt-24 reveal">
            <div class="text-center mb-16">
                <span class="font-accent-label text-sm md:text-base text-secondary tracking-widest uppercase">Visual Gallery</span>
                <h2 class="font-headline-lg text-headline-lg text-primary mt-2">Life at GreenSenz</h2>
                <p class="font-body-md text-on-surface-variant max-w-2xl mx-auto mt-4">
                    Explore visual snippets of our cozy co-living environments, daily local activities, and beautiful property.
                </p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <?php foreach ($finalGallery as $item): ?>
                <div class="group relative rounded-xl overflow-hidden shadow-md aspect-square bg-[#F5ECD6] border border-transparent saffron-glow">
                    <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="<?php echo htmlspecialchars($item['url']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" loading="lazy"/>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                        <span class="text-white font-accent-label text-xs uppercase tracking-wider"><?php echo htmlspecialchars($item['title']); ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

</body>
</html>
