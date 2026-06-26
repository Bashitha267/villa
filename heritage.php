<?php
include_once 'data.php';
$pageTitle = "About Us & Heritage | GreenSenz Resort & Hostel";
$pageDesc = "Learn about our rich history, our community co-living vibe, group event hosting options, and explore our visual guest gallery near Sigiriya.";

// Gather unique, non-empty image URLs for the gallery
$galleryImages = [];
foreach ($slideshow['desktop'] as $img) {
    if (!empty($img)) { $galleryImages[] = ['url' => $img, 'title' => 'Resort View']; }
}
foreach ($slideshow['mobile'] as $img) {
    if (!empty($img)) { $galleryImages[] = ['url' => $img, 'title' => 'Vibe & Fitness']; }
}
foreach ($rooms as $room) {
    if (!empty($room['image'])) { $galleryImages[] = ['url' => $room['image'], 'title' => $room['title']]; }
}
foreach ($activities as $act) {
    if (!empty($act['image'])) { $galleryImages[] = ['url' => $act['image'], 'title' => $act['title']]; }
}
// Remove duplicates
$uniqueUrls = []; $finalGallery = [];
foreach ($galleryImages as $item) {
    if (!in_array($item['url'], $uniqueUrls)) {
        $uniqueUrls[] = $item['url'];
        $finalGallery[] = $item;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'includes/head.php'; ?>
</head>
<body>

    <!-- Navigation -->
    <?php include 'includes/nav.php'; ?>

    <main style="padding-top: 72px;">

      <!-- ======================================
           PAGE HERO — About Header
      ======================================= -->
      <section style="background: var(--clr-dark); padding: 100px 0 80px; position: relative; overflow: hidden;" class="vibe-glow-container">
        <!-- Background Aura Glows -->
        <div class="vibe-glow vibe-glow-lime" style="top: -100px; right: 10%; opacity: 0.15; width: 400px; height: 400px;"></div>
        <div class="vibe-glow vibe-glow-orange" style="bottom: -50px; left: -50px; opacity: 0.15; width: 350px; height: 350px;"></div>

        <div class="container" style="position: relative; z-index: 2;">
          <div style="max-width: 700px;">
            <span class="section-label light">Our Story &amp; Vibe</span>
            <div class="divider-lime"></div>
            <h1 style="
              font-family: var(--font-display);
              font-size: clamp(48px, 7vw, 80px);
              font-weight: 800;
              color: var(--clr-white);
              line-height: 1.05;
              letter-spacing: -0.03em;
              margin-bottom: 20px;
            ">
              About<br/><span style="color: var(--clr-lime);">GreenSenz</span>
            </h1>
            <p style="font-size: 17px; color: rgba(255,255,255,0.65); max-width: 540px; line-height: 1.8;">
              A sanctuary near Sigiriya where nature inspires, community thrives, and global travelers connect as a family.
            </p>
          </div>
        </div>
      </section>

      <!-- ======================================
           CO-LIVING VIBE SECTION
      ======================================= -->
      <section style="padding: 100px 0; background: var(--clr-cream); position: relative; overflow: hidden;" class="reveal vibe-glow-container">
        <!-- Background Aura Glows -->
        <div class="vibe-glow vibe-glow-lime" style="top: -100px; left: -100px; opacity: 0.12; width: 400px; height: 400px;"></div>
        <div class="vibe-glow vibe-glow-teal" style="bottom: -100px; right: -100px; opacity: 0.12; width: 400px; height: 400px;"></div>

        <div class="container" style="position: relative; z-index: 2;">
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center;">

            <!-- Text -->
            <div>
              <span class="section-label">The Vibe</span>
              <div class="divider-lime"></div>
              <h2 style="
                font-family: var(--font-display);
                font-size: clamp(32px, 4vw, 52px);
                font-weight: 800;
                color: var(--clr-dark);
                line-height: 1.1;
                letter-spacing: -0.02em;
                margin-bottom: 24px;
              ">A Warm<br/>Co-Living<br/><span style="color: var(--clr-forest);">Family Vibe</span></h2>
              <p style="font-size: 16px; color: var(--clr-muted); line-height: 1.8; margin-bottom: 20px;">
                At GreenSenz Resort &amp; Hostel (Reg. Wildflower Resort), we are building a supportive environment that is perfect for digital nomads, remote workers, long stays, and creative souls. Surrounded by tropical nature and peaceful villageside tranquility, our space features an open-air coworking setup and a vibrant community house where you can work, share stories, and build lasting friendships.
              </p>
              <p style="font-size: 16px; color: var(--clr-muted); line-height: 1.8; margin-bottom: 36px;">
                We encourage a slow-paced lifestyle focused on wellness and connection. From working out in our outdoor gym to gathering around the dining table, you will feel part of the family from day one.
              </p>

              <!-- Vibe tags -->
              <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                <span class="tag tag-lime">🌿 Community Living</span>
                <span class="tag tag-teal">💻 Co-Working Space</span>
                <span class="tag tag-orange">🌅 Tropical Nature</span>
                <span class="tag tag-yellow">🤝 Warm Connections</span>
              </div>
            </div>

            <!-- Image -->
            <div style="position: relative;">
              <div style="border-radius: var(--radius-xl); overflow: hidden; aspect-ratio: 4/5;">
                <img style="width: 100%; height: 100%; object-fit: cover; display: block;"
                     src="https://res.cloudinary.com/dnfbik3if/image/upload/v1781938193/485810758_1158793929272711_7017811035855500420_n_qw6j6j.jpg"
                     alt="Co-Living Community"/>
              </div>
              <!-- Floating badge -->
              <div style="
                position: absolute; bottom: -20px; right: -20px;
                background: var(--clr-dark);
                border-radius: var(--radius-lg);
                padding: 20px 24px;
                text-align: center;
              ">
                <div style="font-family: var(--font-display); font-size: 36px; font-weight: 800; color: var(--clr-lime); line-height: 1;">2023</div>
                <div style="font-size: 11px; font-weight: 700; color: rgba(255,255,255,0.5); letter-spacing: 0.12em; text-transform: uppercase; margin-top: 4px;">Est. Year</div>
              </div>
            </div>

          </div>
        </div>
      </section>

      <!-- ======================================
           EVENTS HOSTING SECTION
      ======================================= -->
      <section style="background: var(--clr-sand); padding: 100px 0; position: relative; overflow: hidden;" class="reveal vibe-glow-container">
        <!-- Background Aura Glows -->
        <div class="vibe-glow vibe-glow-lime" style="top: -120px; left: -120px; opacity: 0.12; width: 400px; height: 400px;"></div>
        <div class="vibe-glow vibe-glow-orange" style="bottom: -120px; right: -120px; opacity: 0.12; width: 400px; height: 400px;"></div>

        <div class="container" style="position: relative; z-index: 2;">
          <div style="text-align: center; margin-bottom: 64px;">
            <span class="section-label">Seminars &amp; Event Hosting</span>
            <div class="divider-lime" style="margin: 0 auto 16px;"></div>
            <h2 style="
              font-family: var(--font-display);
              font-size: clamp(32px, 5vw, 60px);
              font-weight: 800;
              color: var(--clr-dark);
              line-height: 1.1;
              letter-spacing: -0.03em;
              margin-bottom: 20px;
            ">Host Your Events<br/><span style="color: var(--clr-orange);">With Us</span></h2>
            <p style="font-size: 17px; color: var(--clr-muted); max-width: 600px; margin: 0 auto; line-height: 1.8;">
              Looking for a tropical setting to bring your team together? We are fully equipped to host your <strong>office function</strong>, <strong>birthday party</strong>, <strong>BBQ or BYOB getaways</strong>, and <strong>seminars (sammantrana)</strong>.
            </p>
          </div>

          <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;">

            <!-- Card 1 (Seminars - Teal glass) -->
            <div class="card-lift" style="
              background: rgba(26, 188, 176, 0.05);
              border: 1.5px solid rgba(26, 188, 176, 0.25);
              backdrop-filter: blur(16px) saturate(120%);
              -webkit-backdrop-filter: blur(16px) saturate(120%);
              border-radius: var(--radius-xl);
              padding: 40px 32px;
              position: relative;
              overflow: hidden;
              transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
            "
            onmouseover="this.style.transform='translateY(-8px)'; this.style.borderColor='rgba(26, 188, 176, 0.8)'; this.style.boxShadow='0 16px 40px rgba(26, 188, 176, 0.3)'; this.style.background='rgba(26, 188, 176, 0.08)';"
            onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(26, 188, 176, 0.25)'; this.style.boxShadow='none'; this.style.background='rgba(26, 188, 176, 0.05)';"
            >
              <div style="position: absolute; top: -30px; right: -30px; width: 120px; height: 120px; border-radius: 50%; background: var(--clr-teal); opacity: 0.12;"></div>
              <span class="material-symbols-outlined" style="font-size: 40px; color: var(--clr-teal); margin-bottom: 20px; display: block;">co_present</span>
              <h4 style="font-family: var(--font-display); font-size: 22px; font-weight: 800; color: var(--clr-dark); margin-bottom: 12px; line-height: 1.2;">Seminars &amp; Workshops</h4>
              <p style="font-size: 14px; color: var(--clr-muted); line-height: 1.8;">Host staff training, seminars (sammantrana), or educational workshops in a relaxing, focus-oriented environment.</p>
            </div>

            <!-- Card 2 (Parties - Orange glass) -->
            <div class="card-lift" style="
              background: rgba(242, 97, 53, 0.05);
              border: 1.5px solid rgba(242, 97, 53, 0.25);
              backdrop-filter: blur(16px) saturate(120%);
              -webkit-backdrop-filter: blur(16px) saturate(120%);
              border-radius: var(--radius-xl);
              padding: 40px 32px;
              position: relative;
              overflow: hidden;
              transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
            "
            onmouseover="this.style.transform='translateY(-8px)'; this.style.borderColor='rgba(242, 97, 53, 0.8)'; this.style.boxShadow='0 16px 40px rgba(242, 97, 53, 0.3)'; this.style.background='rgba(242, 97, 53, 0.08)';"
            onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(242, 97, 53, 0.25)'; this.style.boxShadow='none'; this.style.background='rgba(242, 97, 53, 0.05)';"
            >
              <div style="position: absolute; top: -30px; right: -30px; width: 120px; height: 120px; border-radius: 50%; background: var(--clr-orange); opacity: 0.12;"></div>
              <span class="material-symbols-outlined" style="font-size: 40px; color: var(--clr-orange); margin-bottom: 20px; display: block;">celebration</span>
              <h4 style="font-family: var(--font-display); font-size: 22px; font-weight: 800; color: var(--clr-dark); margin-bottom: 12px; line-height: 1.2;">Parties &amp; Functions</h4>
              <p style="font-size: 14px; color: var(--clr-muted); line-height: 1.8;">Celebrate special occasions with custom catering options, birthday setups, and custom burgers from our cafe.</p>
            </div>

            <!-- Card 3 (BBQ - Lime glass) -->
            <div class="card-lift" style="
              background: rgba(200, 229, 53, 0.08);
              border: 1.5px solid rgba(200, 229, 53, 0.35);
              backdrop-filter: blur(16px) saturate(120%);
              -webkit-backdrop-filter: blur(16px) saturate(120%);
              border-radius: var(--radius-xl);
              padding: 40px 32px;
              position: relative;
              overflow: hidden;
              transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
            "
            onmouseover="this.style.transform='translateY(-8px)'; this.style.borderColor='rgba(200, 229, 53, 0.8)'; this.style.boxShadow='0 16px 40px rgba(200, 229, 53, 0.3)'; this.style.background='rgba(200, 229, 53, 0.12)';"
            onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(200, 229, 53, 0.35)'; this.style.boxShadow='none'; this.style.background='rgba(200, 229, 53, 0.08)';"
            >
              <div style="position: absolute; top: -30px; right: -30px; width: 120px; height: 120px; border-radius: 50%; background: var(--clr-lime); opacity: 0.12;"></div>
              <span class="material-symbols-outlined" style="font-size: 40px; color: var(--clr-dark); margin-bottom: 20px; display: block;">local_fire_department</span>
              <h4 style="font-family: var(--font-display); font-size: 22px; font-weight: 800; color: var(--clr-dark); margin-bottom: 12px; line-height: 1.2;">BBQ &amp; BYOB Events</h4>
              <p style="font-size: 14px; color: var(--clr-muted); line-height: 1.8;">Enjoy relaxing evenings with our outdoor BBQ grill setup and group dining spaces designed for social events.</p>
            </div>

          </div>

          <!-- Contact CTA -->
          <div style="text-align: center; margin-top: 48px;">
            <a href="https://wa.me/94768843059" target="_blank" class="btn btn-dark">Plan Your Event →</a>
          </div>
        </div>
      </section>

      <!-- ======================================
           HERITAGE NARRATIVE
      ======================================= -->
      <section style="padding: 100px 0; background: var(--clr-cream);" class="reveal">
        <div class="container">
          <div style="text-align: center; margin-bottom: 64px;">
            <span class="section-label">Our Legacy</span>
            <div class="divider-lime" style="margin: 0 auto 16px;"></div>
            <h2 style="
              font-family: var(--font-display);
              font-size: clamp(32px, 5vw, 60px);
              font-weight: 800;
              color: var(--clr-dark);
              line-height: 1.1;
              letter-spacing: -0.03em;
            ">A Century of <span style="color: var(--clr-forest);">Heritage</span></h2>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: center; margin-bottom: 80px;">
            <div style="border-radius: var(--radius-xl); overflow: hidden; height: 420px;">
              <img style="width: 100%; height: 100%; object-fit: cover; display: block;"
                   src="https://images.unsplash.com/photo-1546768292-cd12e850f406?auto=format&fit=crop&w=800&q=80"
                   alt="Resort Colonial Architecture"/>
            </div>
            <div>
              <h3 style="font-family: var(--font-display); font-size: 32px; font-weight: 800; color: var(--clr-dark); margin-bottom: 20px; line-height: 1.2;">A Century of Stories</h3>
              <div style="height: 3px; width: 40px; background: var(--clr-lime); border-radius: 2px; margin-bottom: 20px;"></div>
              <p style="font-size: 16px; color: var(--clr-muted); line-height: 1.8; margin-bottom: 20px;">
                Every stone, every timber, and every tradition tells a story of craftsmanship passed down through generations. We invite you to step into a sanctuary where history breathes, and modern comfort is defined by the depth of cultural connection.
              </p>
              <p style="font-size: 16px; color: var(--clr-muted); line-height: 1.8;">
                Today, we continue to honor these traditions by sourcing locally, supporting traditional artisans, and protecting the delicate ecosystems that surround our estate.
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- ======================================
           QUOTE CALLOUT
      ======================================= -->
      <section style="background: var(--clr-forest); padding: 80px 0;" class="reveal">
        <div class="container" style="max-width: 900px; text-align: center;">
          <div style="font-size: 80px; font-family: Georgia, serif; color: var(--clr-lime); line-height: 0.5; margin-bottom: 32px;">"</div>
          <p style="
            font-family: var(--font-display);
            font-size: clamp(20px, 3vw, 30px);
            font-weight: 600;
            color: var(--clr-white);
            line-height: 1.5;
            letter-spacing: -0.01em;
            margin-bottom: 32px;
          ">
            At GreenSenz Resort &amp; Hostel, luxury isn't found in excess, but in the quiet moments of connection — between the traveler and the land, the guest and the artisan, and the present and the past.
          </p>
          <span style="
            font-size: 13px; font-weight: 700;
            color: var(--clr-lime);
            letter-spacing: 0.15em; text-transform: uppercase;
          ">— Sajith Pinnalwatta, Owner</span>
        </div>
      </section>

      <!-- ======================================
           VISUAL GALLERY
      ======================================= -->
      <section style="padding: 100px 0; background: var(--clr-dark); position: relative; overflow: hidden;" class="reveal vibe-glow-container">
        <!-- Background Aura Glows -->
        <div class="vibe-glow vibe-glow-lime" style="top: -150px; right: -50px; opacity: 0.15; width: 450px; height: 450px;"></div>
        <div class="vibe-glow vibe-glow-teal" style="bottom: -150px; left: 5%; opacity: 0.15; width: 400px; height: 400px;"></div>

        <style>
          .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            border: 1px solid rgba(255, 255, 255, 0.08);
          }
          .gallery-item img {
            width: 100%; height: 100%;
            object-fit: cover; display: block;
            transition: transform 0.8s cubic-bezier(0.25, 0.8, 0.25, 1);
          }
          .gallery-item:hover img {
            transform: scale(1.08);
          }
          .gallery-item .overlay {
            position: absolute; inset: 0;
            background: linear-gradient(to top, rgba(10,22,40,0.85) 0%, rgba(10,22,40,0.2) 60%, transparent 100%);
            opacity: 0; transition: opacity 0.4s ease;
            display: flex; align-items: flex-end; padding: 16px;
            z-index: 2;
          }
          .gallery-item:hover .overlay {
            opacity: 1;
          }
          .gallery-item:hover {
            box-shadow: 0 16px 40px rgba(200, 229, 53, 0.2);
            border-color: rgba(200, 229, 53, 0.5);
            transform: translateY(-4px);
          }
        </style>

        <div class="container" style="position: relative; z-index: 2;">
          <div style="text-align: center; margin-bottom: 64px;">
            <span class="section-label light">Visual Gallery</span>
            <div class="divider-lime" style="margin: 0 auto 16px;"></div>
            <h2 style="
              font-family: var(--font-display);
              font-size: clamp(32px, 5vw, 60px);
              font-weight: 800;
              color: var(--clr-white);
              line-height: 1.1;
              letter-spacing: -0.03em;
              margin-bottom: 16px;
            ">Life at <span style="color: var(--clr-lime);">GreenSenz</span></h2>
            <p style="font-size: 16px; color: rgba(255,255,255,0.5); max-width: 480px; margin: 0 auto; line-height: 1.7;">
              Explore visual snippets of our cozy co-living environments, daily local activities, and beautiful property.
            </p>
          </div>

          <!-- Gallery Grid -->
          <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px;" id="gallery-grid">
            <?php foreach ($finalGallery as $idx => $item): ?>
            <div class="gallery-item" style="
              aspect-ratio: 1;
              <?php echo $idx % 7 === 0 ? 'grid-column: span 2; grid-row: span 2; aspect-ratio: unset; height: auto;' : ''; ?>
            ">
              <img src="<?php echo htmlspecialchars($item['url']); ?>"
                   alt="<?php echo htmlspecialchars($item['title']); ?>"
                   loading="lazy"/>
              <div class="overlay">
                <span class="tag tag-lime" style="font-size: 9px;"><?php echo htmlspecialchars($item['title']); ?></span>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- ======================================
           FINAL CTA
      ======================================= -->
      <section style="background: var(--clr-lime); padding: 80px 0;">
        <div class="container" style="text-align: center;">
          <h2 style="
            font-family: var(--font-display);
            font-size: clamp(32px, 5vw, 60px);
            font-weight: 800; color: var(--clr-dark);
            line-height: 1.1; letter-spacing: -0.03em; margin-bottom: 20px;
          ">Come Join<br/>The Community</h2>
          <p style="font-size: 17px; color: rgba(10,22,40,0.65); margin-bottom: 40px; max-width: 440px; margin-left: auto; margin-right: auto; line-height: 1.7;">
            Whether you're a solo traveler, digital nomad, or group — GreenSenz is your home away from home.
          </p>
          <div style="display: flex; flex-wrap: wrap; gap: 16px; justify-content: center;">
            <a href="rooms.php" class="btn btn-dark">Book Your Stay</a>
            <a href="activities.php" class="btn" style="background: transparent; border: 2px solid var(--clr-dark); color: var(--clr-dark);">View Experiences</a>
          </div>
        </div>
      </section>

    </main>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Responsive -->
    <style>
      @media (max-width: 1024px) {
        div[style*="grid-template-columns: 1fr 1fr"] {
          grid-template-columns: 1fr !important;
          gap: 40px !important;
        }
        div[style*="grid-template-columns: repeat(3, 1fr)"] {
          grid-template-columns: 1fr !important;
        }
        #gallery-grid { grid-template-columns: repeat(3, 1fr) !important; }
      }
      @media (max-width: 640px) {
        #gallery-grid { grid-template-columns: repeat(2, 1fr) !important; }
        #gallery-grid > div[style*="span 2"] {
          grid-column: span 1 !important;
          grid-row: span 1 !important;
        }
      }
    </style>

</body>
</html>
