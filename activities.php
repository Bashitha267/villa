<?php
$pageTitle = "Activities & Experiences | GreenSenz Resort & Hostel";
$pageDesc = "Participate in traditional cooking lessons, open-air coworking, wildlife safaris, fitness training, and team building events near Sigiriya. Fun and connection guaranteed.";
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
           PAGE HERO — Activities Header
      ======================================= -->
      <section style="background: var(--clr-forest); padding: 100px 0 80px; position: relative; overflow: hidden;" class="vibe-glow-container">
        <!-- Background Aura Glows -->
        <div class="vibe-glow vibe-glow-lime" style="top: -100px; right: -50px; opacity: 0.15; width: 400px; height: 400px;"></div>
        <div class="vibe-glow vibe-glow-orange" style="bottom: -80px; left: 10%; opacity: 0.15; width: 350px; height: 350px;"></div>

        <div class="container" style="position: relative; z-index: 2;">
          <div style="max-width: 700px;">
            <span class="section-label light">Resort Vibe</span>
            <div class="divider-lime"></div>
            <h1 style="
              font-family: var(--font-display);
              font-size: clamp(30px, 5vw, 50px);
              font-weight: 800;
              color: var(--clr-white);
              line-height: 1.05;
              letter-spacing: -0.03em;
              margin-bottom: 20px;
            ">
              Resort<br/><span style="color: var(--clr-lime);">Activities</span><br/>&amp; Vibe
            </h1>
            <p style="font-size: 14px; color: rgba(255,255,255,0.65); max-width: 500px; line-height: 1.8;">
              Rediscover yourself, move, laugh, cook, train &amp; enjoy life together under the Sri Lankan tropical sun.
            </p>
          </div>

          <!-- Category tags -->
          <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 36px;">
            <span class="tag tag-lime">🍳 Cooking</span>
            <span class="tag tag-orange">🐘 Wildlife</span>
            <span class="tag tag-yellow">💪 Wellness</span>
            <span class="tag tag-teal">🚣 Watersports</span>
            <span class="tag" style="background: rgba(255,255,255,0.15); color: var(--clr-white);">🌿 Nature</span>
            <span class="tag" style="background: rgba(255,255,255,0.15); color: var(--clr-white);">🎮 Social Vibes</span>
          </div>
        </div>
      </section>

      <!-- ======================================
           ACTIVITIES LIST — Alternating Layout
      ======================================= -->
      <section style="padding: 100px 0; background: var(--clr-cream); position: relative; overflow: hidden;" class="vibe-glow-container">
        <!-- Background Aura Glows -->
        <div class="vibe-glow vibe-glow-teal" style="top: 15%; left: -120px; opacity: 0.08; width: 450px; height: 450px;"></div>
        <div class="vibe-glow vibe-glow-orange" style="top: 50%; right: -120px; opacity: 0.08; width: 450px; height: 450px;"></div>
        <div class="vibe-glow vibe-glow-lime" style="bottom: 10%; left: -120px; opacity: 0.08; width: 450px; height: 450px;"></div>

        <div class="container" style="position: relative; z-index: 2;">
          <?php
          include 'data.php';
          $accentColors = [
            'tag-lime', 'tag-orange', 'tag-teal', 'tag-yellow',
            'tag-forest', 'tag-lime', 'tag-orange', 'tag-teal', 'tag-yellow', 'tag-forest'
          ];
          $bgAccents = [
            'var(--clr-lime)', 'var(--clr-orange)', 'var(--clr-teal)', 'var(--clr-yellow)',
            'var(--clr-forest)', 'var(--clr-lime)', 'var(--clr-orange)', 'var(--clr-teal)',
            'var(--clr-yellow)', 'var(--clr-forest)'
          ];

          foreach ($activities as $index => $act):
            $isEven = ($index % 2 === 0);
            $accent = $bgAccents[$index % count($bgAccents)];
            $tagCls = $accentColors[$index % count($accentColors)];
          ?>
          <div class="reveal" style="
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 64px;
            align-items: center;
            margin-bottom: <?php echo $index < count($activities) - 1 ? '100px' : '0'; ?>;
          ">
            <!-- Image (alternates side) -->
            <div style="order: <?php echo $isEven ? '1' : '2'; ?>; position: relative;">
              <div style="border-radius: var(--radius-xl); overflow: hidden; aspect-ratio: 4/3; position: relative;">
                <img style="width: 100%; height: 100%; object-fit: cover; display: block;"
                     src="<?php echo htmlspecialchars($act['image']); ?>"
                     alt="<?php echo htmlspecialchars($act['title']); ?>"/>
                <!-- Colored corner accent -->
                <div style="
                  position: absolute;
                  <?php echo $isEven ? 'bottom: -12px; right: -12px;' : 'bottom: -12px; left: -12px;'; ?>
                  width: 64px; height: 64px;
                  background: <?php echo $accent; ?>;
                  border-radius: var(--radius-md);
                  z-index: -1;
                "></div>
              </div>
            </div>

            <!-- Text Content -->
            <div style="order: <?php echo $isEven ? '2' : '1'; ?>;">
              <span class="tag <?php echo $tagCls; ?>" style="margin-bottom: 20px; display: inline-block;"><?php echo htmlspecialchars($act['tag']); ?></span>
              <h2 style="
                font-family: var(--font-display);
                font-size: clamp(20px, 2.5vw, 30px);
                font-weight: 800;
                color: var(--clr-dark);
                line-height: 1.15;
                letter-spacing: -0.02em;
                margin-bottom: 20px;
              "><?php echo htmlspecialchars($act['title']); ?></h2>

              <!-- Colored divider -->
              <div style="height: 3px; width: 40px; background: <?php echo $accent; ?>; border-radius: 2px; margin-bottom: 20px;"></div>

              <p style="font-size: 14px; color: var(--clr-muted); line-height: 1.8; margin-bottom: 24px;">
                <?php echo htmlspecialchars($act['desc']); ?>
              </p>

              <!-- Feature highlights -->
              <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                <?php foreach ($act['icons'] as $ico): ?>
                <div style="
                  display: flex; align-items: center; gap: 8px;
                  background: var(--clr-sand);
                  border-radius: var(--radius-full);
                  padding: 8px 16px;
                  font-size: 12px; font-weight: 700;
                  color: var(--clr-dark);
                ">
                  <span class="material-symbols-outlined" style="font-size: 16px; color: <?php echo $accent; ?>;"><?php echo htmlspecialchars($ico['icon']); ?></span>
                  <?php echo htmlspecialchars($ico['label']); ?>
                </div>
                <?php endforeach; ?>
              </div>
            </div>

          </div>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- ======================================
           NEARBY TOURIST HOTSPOTS (With Background Video & Glassmorphism)
      ======================================= -->
      <section style="padding: 100px 0; position: relative; overflow: hidden;" class="reveal">
        
        <!-- Background Video -->
        <video autoplay loop muted playsinline style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1;">
          <source src="https://res.cloudinary.com/dnfbik3if/video/upload/v1782454292/191283-889685028_tiny_1_gsfsq0.mp4" type="video/mp4">
        </video>
        
        <!-- Dark gradient overlay to ensure contrast and readability -->
        <div style="position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(10,22,40,0.85) 0%, rgba(10,22,40,0.7) 50%, rgba(10,22,40,0.85) 100%); z-index: 2;"></div>

        <div class="container" style="position: relative; z-index: 3;">
          <div style="text-align: center; margin-bottom: 64px;">
            <span class="section-label light">Sigiriya Surroundings</span>
            <div class="divider-lime" style="margin: 0 auto 16px;"></div>
            <h2 class="section-heading" style="color: var(--clr-white); font-size: clamp(22px, 3vw, 34px);">
              Nearby Tourist <span style="color: var(--clr-lime);">Hotspots</span>
            </h2>
          </div>

          <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;" id="hotspots-grid">
            <?php
            $hotspots = [
              ['name' => 'Sigiriya Rock',       'img' => 'https://res.cloudinary.com/dnfbik3if/image/upload/v1782327438/sigiria_i9mige.jpg', 'desc' => 'The world-famous 8th Wonder of the World and ancient fortress.', 'tag' => 'Heritage', 'tagCls' => 'tag-lime'],
              ['name' => 'Pidurangala Rock',    'img' => 'https://res.cloudinary.com/dnfbik3if/image/upload/v1782454535/images_1_mdkbkm.jpg', 'desc' => 'Best sunrise and panoramic views of Sigiriya Rock Fortress.', 'tag' => 'Nature', 'tagCls' => 'tag-teal'],
              ['name' => 'Dambulla Cave Temple','img' => 'https://res.cloudinary.com/dnfbik3if/image/upload/v1782454609/maradha-31_o9btpq.webp', 'desc' => 'Golden Temple featuring ancient Buddhist murals and statues.', 'tag' => 'Culture', 'tagCls' => 'tag-orange'],
              ['name' => 'Kandalama Lake',      'img' => 'https://res.cloudinary.com/dnfbik3if/image/upload/v1782454608/images_2_gotesq.jpg', 'desc' => 'Peaceful reservoir perfect for sunset walks and scenic views.', 'tag' => 'Serenity', 'tagCls' => 'tag-yellow'],
            ];
            
            // Custom color styling for each glassmorphic card to make it colorful
            $cardColors = [
              [ // Sigiriya - Heritage (Lime)
                'bg' => 'rgba(200, 229, 53, 0.05)',
                'hoverBg' => 'rgba(200, 229, 53, 0.12)',
                'border' => 'rgba(200, 229, 53, 0.25)',
                'hoverBorder' => 'rgba(200, 229, 53, 0.7)',
                'glow' => 'rgba(200, 229, 53, 0.35)'
              ],
              [ // Pidurangala - Nature (Teal)
                'bg' => 'rgba(26, 188, 156, 0.05)',
                'hoverBg' => 'rgba(26, 188, 156, 0.12)',
                'border' => 'rgba(26, 188, 156, 0.25)',
                'hoverBorder' => 'rgba(26, 188, 156, 0.7)',
                'glow' => 'rgba(26, 188, 156, 0.35)'
              ],
              [ // Dambulla - Culture (Orange)
                'bg' => 'rgba(242, 142, 43, 0.05)',
                'hoverBg' => 'rgba(242, 142, 43, 0.12)',
                'border' => 'rgba(242, 142, 43, 0.25)',
                'hoverBorder' => 'rgba(242, 142, 43, 0.7)',
                'glow' => 'rgba(242, 142, 43, 0.35)'
              ],
              [ // Kandalama - Serenity (Yellow)
                'bg' => 'rgba(241, 196, 15, 0.05)',
                'hoverBg' => 'rgba(241, 196, 15, 0.12)',
                'border' => 'rgba(241, 196, 15, 0.25)',
                'hoverBorder' => 'rgba(241, 196, 15, 0.7)',
                'glow' => 'rgba(241, 196, 15, 0.35)'
              ]
            ];

            foreach ($hotspots as $i => $hs):
              $c = $cardColors[$i % count($cardColors)];
            ?>
            <div class="glass-card-colorful" style="
              border-radius: var(--radius-lg);
              overflow: hidden;
              background: <?php echo $c['bg']; ?>;
              backdrop-filter: blur(16px) saturate(120%);
              -webkit-backdrop-filter: blur(16px) saturate(120%);
              border: 1px solid <?php echo $c['border']; ?>;
              box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
              transition: all 0.35s ease;
            "
            onmouseover="this.style.transform='translateY(-8px)'; this.style.background='<?php echo $c['hoverBg']; ?>'; this.style.borderColor='<?php echo $c['hoverBorder']; ?>'; this.style.boxShadow='0 20px 48px 0 <?php echo $c['glow']; ?>';"
            onmouseout="this.style.transform='translateY(0)'; this.style.background='<?php echo $c['bg']; ?>'; this.style.borderColor='<?php echo $c['border']; ?>'; this.style.boxShadow='0 8px 32px 0 rgba(0, 0, 0, 0.3)';"
            >
              <div style="height: 180px; overflow: hidden; position: relative;">
                <img style="width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.6s ease;"
                     src="<?php echo $hs['img']; ?>"
                     alt="<?php echo $hs['name']; ?>"
                     onmouseover="this.style.transform='scale(1.08)'"
                     onmouseout="this.style.transform='scale(1)'"/>
              </div>
              <div style="padding: 20px;">
                <span class="tag <?php echo $hs['tagCls']; ?>" style="margin-bottom: 10px; display: inline-block; font-size: 8px;"> <?php echo $hs['tag']; ?></span>
                <h4 style="font-family: var(--font-display); font-size: 15px; font-weight: 700; color: var(--clr-white); margin-bottom: 6px; line-height: 1.2;"><?php echo $hs['name']; ?></h4>
                <p style="font-size: 12px; color: rgba(255,255,255,0.7); line-height: 1.6;"><?php echo $hs['desc']; ?></p>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- ======================================
           BOOK CTA
      ======================================= -->
      <section style="background: var(--clr-lime); padding: 80px 0;">
        <div class="container" style="text-align: center;">
          <h2 style="
            font-family: var(--font-display);
            font-size: clamp(22px, 3vw, 36px);
            font-weight: 800; color: var(--clr-dark);
            line-height: 1.1; letter-spacing: -0.03em;
            margin-bottom: 20px;
          ">Experience It All<br/>at GreenSenz</h2>
          <p style="font-size: 14px; color: rgba(10,22,40,0.65); margin-bottom: 36px; max-width: 440px; margin-left: auto; margin-right: auto; line-height: 1.7;">
            Book your activities and stay as a package — get in touch via WhatsApp for the best deals.
          </p>
          <div style="display: flex; flex-wrap: wrap; gap: 16px; justify-content: center;">
            <a href="rooms.php" class="btn btn-dark">View Rooms</a>
            <a href="https://wa.me/94768843059" target="_blank" class="btn" style="background: transparent; border: 2px solid var(--clr-dark); color: var(--clr-dark);">WhatsApp Us</a>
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
        div[style*="grid-template-columns: 1fr 1fr"] > div {
          order: unset !important;
        }
        #hotspots-grid { grid-template-columns: repeat(2, 1fr) !important; }
      }
      @media (max-width: 640px) {
        #hotspots-grid { grid-template-columns: 1fr !important; }
      }
    </style>

</body>
</html>
