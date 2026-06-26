<?php
$pageTitle = "Rooms & Co-Living | GreenSenz Resort & Hostel";
$pageDesc = "Explore our comfortable AC Dormitories, private AC & Non-AC rooms, and flexible monthly co-living packages near Sigiriya. Pet-friendly and surrounded by nature.";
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
           PAGE HERO — Rooms Header
      ======================================= -->
      <section style="background: var(--clr-dark); padding: 100px 0 80px; position: relative; overflow: hidden;" class="vibe-glow-container">
        <!-- Background Aura Glows -->
        <div class="vibe-glow vibe-glow-lime" style="top: -100px; right: -50px; opacity: 0.15; width: 400px; height: 400px;"></div>
        <div class="vibe-glow vibe-glow-teal" style="bottom: -80px; left: 10%; opacity: 0.15; width: 350px; height: 350px;"></div>

        <div class="container" style="position: relative; z-index: 2;">
          <div style="max-width: 700px;">
            <span class="section-label light">Decent Facilities &amp; Vibe</span>
            <div class="divider-lime"></div>
            <h1 style="
              font-family: var(--font-display);
              font-size: clamp(30px, 5vw, 52px);
              font-weight: 800;
              color: var(--clr-white);
              line-height: 1.05;
              letter-spacing: -0.03em;
              margin-bottom: 20px;
            ">
              Our <span style="color: var(--clr-lime);">Sanctuaries</span>
            </h1>
            <p style="font-size: 14px; color: rgba(255,255,255,0.65); max-width: 520px; line-height: 1.8;">
              Decent accommodation facilities surrounded by lush nature. Perfect for digital nomads, remote workers, long stays, and group adventures.
            </p>
          </div>

          <!-- Pills row -->
          <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 36px;">
            <span class="tag tag-lime">🌿 Surrounded by Nature</span>
            <span class="tag tag-teal">🐾 Pets Welcome</span>
            <span class="tag tag-orange">⚡ Free High-Speed WiFi</span>
            <span class="tag tag-yellow">❄️ Air Conditioning</span>
          </div>
        </div>
      </section>

      <!-- ======================================
           ROOMS GRID
      ======================================= -->
      <section style="padding: 100px 0; background: var(--clr-cream); position: relative; overflow: hidden;" class="vibe-glow-container">
        <!-- Background Aura Glows -->
        <div class="vibe-glow vibe-glow-orange" style="top: 10%; right: -100px; opacity: 0.1; width: 400px; height: 400px;"></div>
        <div class="vibe-glow vibe-glow-teal" style="bottom: 10%; left: -100px; opacity: 0.1; width: 400px; height: 400px;"></div>

        <div class="container" style="position: relative; z-index: 2;">
          <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px;" id="rooms-grid">
            <?php
            include_once 'data.php';
            $roomCardStyles = [
              ['border' => 'var(--clr-lime)',   'badgeCls' => 'tag-lime',   'iconClr' => 'var(--clr-forest)', 'glow' => 'rgba(200,229,53,0.25)'],
              ['border' => 'var(--clr-orange)', 'badgeCls' => 'tag-orange', 'iconClr' => 'var(--clr-orange)', 'glow' => 'rgba(242,97,53,0.25)'],
              ['border' => 'var(--clr-teal)',   'badgeCls' => 'tag-teal',   'iconClr' => 'var(--clr-teal)',   'glow' => 'rgba(26,188,176,0.25)'],
            ];
            foreach ($rooms as $idx => $room):
              $cs = $roomCardStyles[$idx % count($roomCardStyles)];
            ?>
            <div class="card-lift reveal" data-category="<?php echo htmlspecialchars($room['category']); ?>" style="
              background: var(--clr-white);
              border-radius: var(--radius-xl);
              overflow: hidden;
              border: 2px solid transparent;
              transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
              box-shadow: 0 8px 32px rgba(10,22,40,0.06);
            "
            onmouseover="this.style.borderColor='<?php echo $cs['border']; ?>'; this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 48px <?php echo $cs['glow']; ?>';"
            onmouseout="this.style.borderColor='transparent'; this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 32px rgba(10,22,40,0.06)';">

              <!-- Room Image -->
              <div style="height: 280px; overflow: hidden; position: relative;">
                <img style="width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.7s ease;"
                     src="<?php echo htmlspecialchars($room['image']); ?>"
                     alt="<?php echo htmlspecialchars($room['title']); ?>"
                     onmouseover="this.style.transform='scale(1.07)'"
                     onmouseout="this.style.transform='scale(1)'"/>
                <?php if (!empty($room['badge'])): ?>
                <div style="position: absolute; top: 16px; left: 16px;">
                  <span class="tag <?php echo $cs['badgeCls']; ?>"><?php echo htmlspecialchars($room['badge']); ?></span>
                </div>
                <?php endif; ?>
              </div>

              <!-- Room Content -->
              <div style="padding: 28px 32px 32px;">
                <!-- Colored line accent -->
                <div style="height: 3px; width: 40px; background: <?php echo $cs['border']; ?>; border-radius: 2px; margin-bottom: 20px;"></div>
                <h2 style="font-family: var(--font-display); font-size: 16px; font-weight: 800; color: var(--clr-dark); margin-bottom: 10px; line-height: 1.2;">
                  <?php echo htmlspecialchars($room['title']); ?>
                </h2>
                <p style="font-size: 13px; color: var(--clr-muted); line-height: 1.8; margin-bottom: 20px;">
                  <?php echo htmlspecialchars($room['desc']); ?>
                </p>

                <!-- Feature Icons -->
                <div style="display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 28px; padding-bottom: 24px; border-bottom: 1px solid rgba(10,22,40,0.08);">
                  <?php foreach ($room['icons'] as $ico): ?>
                  <div style="display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 600; color: var(--clr-dark);">
                    <span class="material-symbols-outlined" style="font-size: 18px; color: <?php echo $cs['iconClr']; ?>;"><?php echo htmlspecialchars($ico['icon']); ?></span>
                    <?php echo htmlspecialchars($ico['label']); ?>
                  </div>
                  <?php endforeach; ?>
                </div>

                <!-- Book CTA -->
                <a href="https://wa.me/94768843059" target="_blank" class="btn btn-dark" style="width: 100%; justify-content: center; border-radius: var(--radius-md);">
                  <span class="material-symbols-outlined" style="font-size: 18px;">forum</span>
                  Inquire via WhatsApp
                </a>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- ======================================
           INCLUSIONS / WHAT WE OFFER
      ======================================= -->
      <section style="background: var(--clr-dark); padding: 100px 0; position: relative; overflow: hidden;" class="reveal vibe-glow-container">
        <!-- Background Aura Glows -->
        <div class="vibe-glow vibe-glow-lime" style="top: -150px; right: -50px; opacity: 0.12; width: 450px; height: 450px;"></div>
        <div class="vibe-glow vibe-glow-teal" style="bottom: -150px; left: 10%; opacity: 0.12; width: 400px; height: 400px;"></div>

        <div class="container" style="position: relative; z-index: 2;">

          <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 80px; align-items: start;">

            <!-- Left: Heading -->
            <div style="position: sticky; top: 100px;">
              <span class="section-label light">Our Values &amp; Inclusions</span>
              <div class="divider-lime"></div>
              <h2 style="
                font-family: var(--font-display);
                font-size: clamp(28px, 3.5vw, 40px);
                font-weight: 800;
                color: var(--clr-white);
                line-height: 1.1;
                letter-spacing: -0.03em;
                margin-bottom: 24px;
              ">What We<br/>Offer Our<br/><span style="color: var(--clr-lime);">Guests</span></h2>
              <p style="font-size: 13px; color: rgba(255,255,255,0.55); line-height: 1.8; margin-bottom: 28px;">
                Discover the unique features, activities, and supportive community environment we provide to ensure your stay near Sigiriya is comfortable and filled with connection.
              </p>
              <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <a href="tel:0768843059" class="btn btn-lime" style="padding: 12px 24px; font-size: 13px;">Call Now</a>
                <a href="https://wa.me/94768843059" target="_blank" class="btn btn-outline-white" style="padding: 12px 24px; font-size: 13px;">WhatsApp Us</a>
              </div>
            </div>

            <!-- Right: Feature grid -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
              <?php
              $offerings = [
                ['icon' => 'wifi',           'title' => 'Free High-Speed WiFi',         'desc' => 'Stay connected seamlessly with our high-speed internet.',                     'bg' => 'var(--clr-lime)',   'light' => false],
                ['icon' => 'forest',         'title' => 'Charming & Greeny Nature',     'desc' => 'Surrounded by lush tropical vegetation and serene nature.',                   'bg' => 'var(--clr-teal)',   'light' => true],
                ['icon' => 'explore',        'title' => 'Peaceful Villageside',          'desc' => 'Near Sigiriya Rock, Pidurangala Rock, and Dambulla Cave Temple.',            'bg' => 'var(--clr-orange)', 'light' => true],
                ['icon' => 'fitness_center', 'title' => 'Daily Gym & Movement',         'desc' => 'Keep fit with free access to our open-air outdoor gym.',                     'bg' => 'var(--clr-yellow)', 'light' => false],
                ['icon' => 'restaurant',     'title' => 'Traditional Cooking',          'desc' => 'Learn to cook healthy Sri Lankan curries made with love.',                    'bg' => 'rgba(255,255,255,0.07)', 'light' => true],
                ['icon' => 'forum',          'title' => 'Community Dinners',            'desc' => 'Cozy evenings sharing stories and connecting with other travelers.',          'bg' => 'rgba(255,255,255,0.07)', 'light' => true],
                ['icon' => 'wb_sunny',       'title' => 'Sunny Afternoons & Sunsets',   'desc' => 'Relaxed tropical afternoons and magical sunset canal walks.',                 'bg' => 'rgba(255,255,255,0.07)', 'light' => true],
                ['icon' => 'groups',         'title' => 'Supportive Co-Living Vibe',    'desc' => 'A warm, welcoming household ideal for long stays and digital nomads.',        'bg' => 'rgba(255,255,255,0.07)', 'light' => true],
                ['icon' => 'pets',           'title' => 'Pets Allowed & Welcomed',      'desc' => 'Bring your furry friends along to enjoy our green open spaces.',              'bg' => 'rgba(255,255,255,0.07)', 'light' => true],
              ];
              foreach ($offerings as $off):
                $isDark = !$off['light'];
                $textColor = $isDark ? 'var(--clr-dark)' : 'var(--clr-white)';
                $subColor  = $isDark ? 'rgba(10,22,40,0.65)' : 'rgba(255,255,255,0.55)';
                $iconColor = $isDark ? 'var(--clr-dark)' : 'var(--clr-lime)';
              ?>
              <div class="card-lift" style="
                background: <?php echo $off['bg']; ?>;
                border-radius: var(--radius-md);
                padding: 24px;
                border: 1.5px solid <?php echo $isDark ? 'rgba(10,22,40,0.1)' : 'rgba(255,255,255,0.08)'; ?>;
                backdrop-filter: blur(12px) saturate(120%);
                -webkit-backdrop-filter: blur(12px) saturate(120%);
                transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
              "
              onmouseover="this.style.transform='translateY(-6px)'; this.style.borderColor='<?php echo $iconColor; ?>'; <?php echo $isDark ? '' : "this.style.boxShadow='0 12px 30px rgba(255,255,255,0.08)'"; ?>;"
              onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='<?php echo $isDark ? 'rgba(10,22,40,0.1)' : 'rgba(255,255,255,0.08)'; ?>'; this.style.boxShadow='none';">
                <div style="margin-bottom: 14px;">
                  <span class="material-symbols-outlined" style="font-size: 32px; color: <?php echo $iconColor; ?>;"><?php echo $off['icon']; ?></span>
                </div>
                <div style="font-family: var(--font-display); font-size: 14px; font-weight: 700; color: <?php echo $textColor; ?>; margin-bottom: 6px; line-height: 1.3;">
                  <?php echo $off['title']; ?>
                </div>
                <div style="font-size: 12px; color: <?php echo $subColor; ?>; line-height: 1.6;">
                  <?php echo $off['desc']; ?>
                </div>
              </div>
              <?php endforeach; ?>
            </div>

          </div>

        </div>
      </section>

    </main>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Responsive -->
    <style>
      @media (max-width: 1024px) {
        #rooms-grid { grid-template-columns: repeat(2, 1fr) !important; }
        section > .container > div[style*="grid-template-columns: 1fr 2fr"] {
          grid-template-columns: 1fr !important;
        }
        section > .container > div[style*="grid-template-columns: 1fr 1fr"] {
          grid-template-columns: 1fr !important;
        }
      }
      @media (max-width: 640px) {
        #rooms-grid { grid-template-columns: 1fr !important; }
        div[style*="grid-template-columns: 1fr 1fr"] { grid-template-columns: 1fr !important; }
      }
    </style>

</body>
</html>
