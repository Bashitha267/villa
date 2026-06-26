<?php
include_once 'data.php';
$pageTitle = "GreenSenz Resort & Hostel | Best Place to Stay in Sigiriya";
$pageDesc = "Find your tribe at GreenSenz Resort & Hostel, the best place to stay in Sigiriya. Enjoy free open-air coworking, outdoor gym, traditional cooking, and a warm co-living vibe surrounded by tropical nature.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'includes/head.php'; ?>
</head>
<body>

    <!-- Top Navigation -->
    <?php include 'includes/nav.php'; ?>

    <!-- ======================================
         HERO SECTION — Full-screen Background Video
    ======================================= -->
    <section id="hero" style="position: relative; height: 100vh; min-height: 600px; overflow: hidden; display: flex; align-items: flex-end; padding-bottom: 80px;">

      <!-- Background Video -->
      <div style="position: absolute; inset: 0; z-index: 0;">
        <video autoplay loop muted playsinline style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover;">
          <source src="https://res.cloudinary.com/dnfbik3if/video/upload/v1782455177/Untitled_design_zx8vbl.mp4" type="video/mp4">
        </video>
        <!-- Overlay for readability and atmosphere -->
        <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(10,22,40,0.92) 0%, rgba(10,22,40,0.4) 50%, rgba(10,22,40,0.2) 100%); z-index: 1;"></div>
      </div>

      <!-- Hero Content -->
      <div class="container" style="position: relative; z-index: 2; width: 100%;">
        <div style="max-width: 740px;">
          <!-- Pill tag -->
          <div style="margin-bottom: 24px;">
            <span class="tag tag-lime">Best Experiences Near Sigiriya</span>
            <span class="tag tag-orange" style="margin-left: 8px;">Since 2023</span>
          </div>
          <!-- Headline -->
          <h1 style="
            font-family: var(--font-display);
            font-size: clamp(30px, 5.5vw, 56px);
            font-weight: 900;
            color: var(--clr-white);
            line-height: 1.05;
            letter-spacing: -0.02em;
            margin-bottom: 20px;
            text-shadow: 0 4px 20px rgba(10,22,40,0.4);
          ">
            Discover<br/>The Best Vibe<br/>
            <span style="
              background: linear-gradient(135deg, var(--clr-lime) 0%, var(--clr-teal) 100%);
              -webkit-background-clip: text;
              -webkit-text-fill-color: transparent;
              filter: drop-shadow(0 2px 12px rgba(200,229,53,0.45));
              font-weight: 900;
            ">near Sigiriya</span>
          </h1>
          <!-- Subline -->
          <p style="
            font-size: 14.5px;
            color: rgba(255,255,255,0.85);
            max-width: 500px;
            line-height: 1.7;
            margin-bottom: 32px;
          ">
            We host the ultimate experiences near Sigiriya Rock — from elephant safaris and traditional cooking lessons to open-air gym workouts and a warm co-living community tribe.
          </p>
          <!-- CTAs -->
          <div style="display: flex; flex-wrap: wrap; gap: 16px;">
            <a href="rooms.php" class="btn btn-lime">Explore Accommodations →</a>
            <a href="activities.php" class="btn btn-outline-white">View Experiences</a>
          </div>
        </div>
 
        <!-- Scroll indicator -->
        <div style="position: absolute; bottom: 0; right: 0; display: flex; align-items: center; gap: 10px; color: rgba(255,255,255,0.5);">
          <span style="font-size: 11px; letter-spacing: 0.15em; text-transform: uppercase; font-weight: 600;">Scroll to explore</span>
          <div style="width: 1px; height: 40px; background: rgba(255,255,255,0.3);"></div>
        </div>
      </div>
    </section>
 
    <style>
      @media (min-width: 768px) { .visible-mobile { display: none !important; } }
      @media (max-width: 767px) { .hidden-mobile { display: none !important; } .visible-mobile { display: block !important; } }
    </style>
 
    <!-- ======================================
         MARQUEE STRIP
     ======================================= -->
    <div style="background: var(--clr-lime); padding: 14px 0; overflow: hidden;">
      <div class="marquee-track">
        <?php
        $items = ['Wildlife Safari', '•', 'Traditional Cooking', '•', 'Open Air Gym', '•', 'Co-Living Vibe', '•', 'Lake Boat Rides', '•', 'Cultural Experiences', '•', 'Bullock Cart Rides', '•', 'Community Dinners', '•', 'Sigiriya Rock', '•', 'Pets Welcome', '•'];
        $repeated = array_merge($items, $items); // duplicate for seamless loop
        foreach ($repeated as $item):
        ?>
        <span style="
          font-family: var(--font-display);
          font-size: 14px;
          font-weight: 800;
          color: var(--clr-dark);
          padding: 0 16px;
          white-space: nowrap;
          letter-spacing: 0.05em;
        "><?php echo $item; ?></span>
        <?php endforeach; ?>
      </div>
    </div>
 
    <!-- ======================================
         WELCOME / INTRO SECTION
    ======================================= -->
    <section style="padding: 100px 0; background: var(--clr-cream); position: relative; overflow: hidden;" class="reveal vibe-glow-container">
      <!-- Background Aura Glows -->
      <div class="vibe-glow vibe-glow-lime" style="top: -120px; left: -120px; opacity: 0.15;"></div>
      <div class="vibe-glow vibe-glow-teal" style="bottom: -120px; right: -120px; opacity: 0.15;"></div>
      
      <div class="container" style="position: relative; z-index: 2;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center;">
 
          <!-- Left: Text -->
          <div>
            <span class="section-label">Best Place to Stay in Sigiriya</span>
            <div class="divider-lime"></div>
            <h2 class="section-heading" style="color: var(--clr-dark); margin-bottom: 20px;">
              Charming, Greeny &amp; <span style="color: var(--clr-forest);">Nature-first</span>
            </h2>
            <p style="font-size: 14px; color: var(--clr-muted); line-height: 1.8; margin-bottom: 28px;">
              Nestled in a peaceful villageside close to the world-famous <strong style="color: var(--clr-dark);">Sigiriya Rock</strong>, <strong style="color: var(--clr-dark);">Pidurangala Rock</strong>, and the <strong style="color: var(--clr-dark);">Dambulla Cave Temple</strong>, GreenSenz Resort &amp; Hostel (Reg. Wildflower Resort) is designed for connection and sharing. Whether you are a digital nomad, remote worker, long-stay creative, or group traveler, we invite you to experience our supportive family co-living vibe.
            </p>

            <!-- Feature pills -->
            <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 40px;">
              <?php
              $features = [
                ['icon' => 'wifi',              'text' => 'Free High-Speed Wi-Fi',  'color' => 'tag-lime'],
                ['icon' => 'forest',            'text' => 'Lush Green Vibe',        'color' => 'tag-teal'],
                ['icon' => 'workspace_premium', 'text' => 'Coworking Space',        'color' => 'tag-yellow'],
                ['icon' => 'pets',              'text' => 'Pets Allowed',           'color' => 'tag-orange'],
              ];
              foreach ($features as $f):
              ?>
              <span class="tag <?php echo $f['color']; ?>" style="gap: 6px; padding: 8px 16px;">
                <span class="material-symbols-outlined" style="font-size: 16px;"><?php echo $f['icon']; ?></span>
                <?php echo $f['text']; ?>
              </span>
              <?php endforeach; ?>
            </div>

            <a href="heritage.php" class="btn btn-dark">Our Story &amp; Legacy →</a>
          </div>

          <!-- Right: Image collage -->
          <div style="position: relative;">
            <div style="border-radius: var(--radius-xl); overflow: hidden; aspect-ratio: 4/5;">
              <img style="width: 100%; height: 100%; object-fit: cover; display: block;"
                   src="https://res.cloudinary.com/dnfbik3if/image/upload/v1781938193/485810758_1158793929272711_7017811035855500420_n_qw6j6j.jpg"
                   alt="GreenSenz Resort Vibe"/>
            </div>
            <!-- Floating stat badge -->
            <div style="
              position: absolute; bottom: -20px; left: -20px;
              background: var(--clr-lime);
              color: var(--clr-dark);
              border-radius: var(--radius-lg);
              padding: 20px 24px;
              box-shadow: 0 16px 48px rgba(200,229,53,0.4);
            ">
              <div style="font-family: var(--font-display); font-size: 28px; font-weight: 800; line-height: 1;">10+</div>
              <div style="font-size: 12px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; margin-top: 4px;">Activities</div>
            </div>
            <!-- Floating tag -->
            <div style="
              position: absolute; top: 20px; right: -16px;
              background: var(--clr-dark);
              color: var(--clr-white);
              border-radius: var(--radius-md);
              padding: 12px 18px;
            ">
              <div style="font-size: 11px; color: var(--clr-lime); font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase;">Near Sigiriya</div>
              <div style="font-family: var(--font-display); font-size: 15px; font-weight: 800; margin-top: 2px;">Rock &amp; Nature</div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ======================================
         OUR VALUES SECTION
    ======================================= -->
    <section style="background: var(--clr-forest); padding: 100px 0; position: relative; overflow: hidden;" class="reveal vibe-glow-container">
      <!-- Background Aura Glows -->
      <div class="vibe-glow vibe-glow-orange" style="top: -150px; right: -10%; opacity: 0.15; width: 500px; height: 500px;"></div>
      <div class="vibe-glow vibe-glow-lime" style="bottom: -150px; left: -10%; opacity: 0.15; width: 450px; height: 450px;"></div>

      <div class="container" style="position: relative; z-index: 2;">
        <!-- Section Title -->
        <div style="text-align: center; margin-bottom: 56px;">
          <span class="section-label light" style="color: var(--clr-lime);">Our Core Values</span>
          <div class="divider-lime" style="margin: 8px auto 16px;"></div>
          <h2 class="section-heading" style="color: var(--clr-white); font-size: clamp(22px, 3vw, 34px); margin-bottom: 0;">
            What We Stand For
          </h2>
        </div>

        <!-- Values Grid -->
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 32px;">
          
          <!-- Value 1 (Nature First - Lime) -->
          <div style="
            background: rgba(200, 229, 53, 0.04); 
            backdrop-filter: blur(16px) saturate(120%);
            -webkit-backdrop-filter: blur(16px) saturate(120%);
            border: 1.5px solid rgba(200, 229, 53, 0.25); 
            border-radius: var(--radius-lg); 
            padding: 36px 24px; 
            text-align: center;
            transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
          " class="card-lift"
          onmouseover="this.style.transform='translateY(-8px)'; this.style.borderColor='rgba(200, 229, 53, 0.8)'; this.style.boxShadow='0 16px 40px rgba(200, 229, 53, 0.35)'; this.style.background='rgba(200, 229, 53, 0.08)';"
          onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(200, 229, 53, 0.25)'; this.style.boxShadow='none'; this.style.background='rgba(200, 229, 53, 0.04)';">
            <span class="material-symbols-outlined" style="font-size: 40px; color: var(--clr-lime); margin-bottom: 16px;">forest</span>
            <h3 style="font-family: var(--font-display); font-size: 16px; font-weight: 800; color: var(--clr-white); margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.05em;">
              Nature First
            </h3>
            <p style="font-size: 13px; color: rgba(255, 255, 255, 0.75); line-height: 1.7; margin: 0;">
              Embracing Sigiriya's natural beauty with eco-friendly stays and a pet-friendly tropical setting.
            </p>
          </div>

          <!-- Value 2 (Community Tribe - Orange) -->
          <div style="
            background: rgba(242, 97, 53, 0.04); 
            backdrop-filter: blur(16px) saturate(120%);
            -webkit-backdrop-filter: blur(16px) saturate(120%);
            border: 1.5px solid rgba(242, 97, 53, 0.25); 
            border-radius: var(--radius-lg); 
            padding: 36px 24px; 
            text-align: center;
            transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
          " class="card-lift"
          onmouseover="this.style.transform='translateY(-8px)'; this.style.borderColor='rgba(242, 97, 53, 0.8)'; this.style.boxShadow='0 16px 40px rgba(242, 97, 53, 0.35)'; this.style.background='rgba(242, 97, 53, 0.08)';"
          onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(242, 97, 53, 0.25)'; this.style.boxShadow='none'; this.style.background='rgba(242, 97, 53, 0.04)';">
            <span class="material-symbols-outlined" style="font-size: 40px; color: var(--clr-orange); margin-bottom: 16px;">groups</span>
            <h3 style="font-family: var(--font-display); font-size: 16px; font-weight: 800; color: var(--clr-white); margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.05em;">
              Community Tribe
            </h3>
            <p style="font-size: 13px; color: rgba(255, 255, 255, 0.75); line-height: 1.7; margin: 0;">
              More than desks &amp; beds. We foster genuine connections, shared stories, and family co-living.
            </p>
          </div>

          <!-- Value 3 (Adventure & Vibe - Teal) -->
          <div style="
            background: rgba(26, 188, 176, 0.04); 
            backdrop-filter: blur(16px) saturate(120%);
            -webkit-backdrop-filter: blur(16px) saturate(120%);
            border: 1.5px solid rgba(26, 188, 176, 0.25); 
            border-radius: var(--radius-lg); 
            padding: 36px 24px; 
            text-align: center;
            transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
          " class="card-lift"
          onmouseover="this.style.transform='translateY(-8px)'; this.style.borderColor='rgba(26, 188, 176, 0.8)'; this.style.boxShadow='0 16px 40px rgba(26, 188, 176, 0.35)'; this.style.background='rgba(26, 188, 176, 0.08)';"
          onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(26, 188, 176, 0.25)'; this.style.boxShadow='none'; this.style.background='rgba(26, 188, 176, 0.04)';">
            <span class="material-symbols-outlined" style="font-size: 40px; color: var(--clr-teal); margin-bottom: 16px;">explore</span>
            <h3 style="font-family: var(--font-display); font-size: 16px; font-weight: 800; color: var(--clr-white); margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.05em;">
              Adventure &amp; Vibe
            </h3>
            <p style="font-size: 13px; color: rgba(255, 255, 255, 0.75); line-height: 1.7; margin: 0;">
              Unlocking local secrets with elephant safaris, canal walks, and traditional lake boat trips.
            </p>
          </div>

          <!-- Value 4 (Active & Healthy - Yellow) -->
          <div style="
            background: rgba(255, 212, 59, 0.04); 
            backdrop-filter: blur(16px) saturate(120%);
            -webkit-backdrop-filter: blur(16px) saturate(120%);
            border: 1.5px solid rgba(255, 212, 59, 0.25); 
            border-radius: var(--radius-lg); 
            padding: 36px 24px; 
            text-align: center;
            transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
          " class="card-lift"
          onmouseover="this.style.transform='translateY(-8px)'; this.style.borderColor='rgba(255, 212, 59, 0.8)'; this.style.boxShadow='0 16px 40px rgba(255, 212, 59, 0.35)'; this.style.background='rgba(255, 212, 59, 0.08)';"
          onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(255, 212, 59, 0.25)'; this.style.boxShadow='none'; this.style.background='rgba(255, 212, 59, 0.04)';">
            <span class="material-symbols-outlined" style="font-size: 40px; color: var(--clr-yellow); margin-bottom: 16px;">fitness_center</span>
            <h3 style="font-family: var(--font-display); font-size: 16px; font-weight: 800; color: var(--clr-white); margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.05em;">
              Active &amp; Healthy
            </h3>
            <p style="font-size: 13px; color: rgba(255, 255, 255, 0.75); line-height: 1.7; margin: 0;">
              Fueling your body and mind with our free outdoor gym, movement, and home-cooked curries.
            </p>
          </div>

        </div>
      </div>
    </section>

    <!-- ======================================
         GALLERY CAROUSEL — "Life at GreenSenz"
    ======================================= -->
    <section style="padding: 100px 0; background: var(--clr-dark);" class="reveal">
      <div class="container" style="margin-bottom: 48px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 20px;">
          <div>
            <span class="section-label light">Visual Journey</span>
            <h2 class="section-heading" style="color: var(--clr-white); font-size: clamp(22px, 3vw, 34px);">
              Life at <span style="color: var(--clr-lime);">GreenSenz</span>
            </h2>
          </div>
          <div style="display: flex; gap: 10px;">
            <button onclick="scrollGallery(-340)" aria-label="Previous" style="
              width: 48px; height: 48px; border-radius: 50%;
              border: 2px solid rgba(255,255,255,0.25);
              background: transparent; color: var(--clr-white);
              display: flex; align-items: center; justify-content: center;
              cursor: pointer; transition: var(--transition);
            " onmouseover="this.style.borderColor='var(--clr-lime)'; this.style.color='var(--clr-lime)'"
               onmouseout="this.style.borderColor='rgba(255,255,255,0.25)'; this.style.color='var(--clr-white)'">
              <span class="material-symbols-outlined">chevron_left</span>
            </button>
            <button onclick="scrollGallery(340)" aria-label="Next" style="
              width: 48px; height: 48px; border-radius: 50%;
              border: 2px solid rgba(255,255,255,0.25);
              background: transparent; color: var(--clr-white);
              display: flex; align-items: center; justify-content: center;
              cursor: pointer; transition: var(--transition);
            " onmouseover="this.style.borderColor='var(--clr-lime)'; this.style.color='var(--clr-lime)'"
               onmouseout="this.style.borderColor='rgba(255,255,255,0.25)'; this.style.color='var(--clr-white)'">
              <span class="material-symbols-outlined">chevron_right</span>
            </button>
          </div>
        </div>
      </div>

      <style>
        /* ── Activity Cards ── */
        .act-card {
          width: 280px;
          height: 560px; /* Increased height */
          flex-shrink: 0;
          border-radius: 20px;
          overflow: visible;
          background: var(--card-bg, #ffffff);
          border: 1.5px solid var(--card-border, #e2e8f0);
          box-shadow: 0 8px 32px rgba(10,22,40,0.12);
          transition: transform 0.35s ease, box-shadow 0.35s ease, border-color 0.35s ease;
          cursor: pointer;
          position: relative;
          display: flex;
          flex-direction: column;
        }
        .act-card:hover {
          transform: translateY(-8px);
          box-shadow: 0 24px 50px var(--card-shadow-color, rgba(10,22,40,0.22));
          border-color: var(--card-hover-border, var(--clr-forest));
        }
        .act-card:hover .act-card-img {
          transform: scale(1.07);
        }
        .act-card-img-wrap {
          position: relative;
          height: 210px;
          overflow: hidden;
          border-radius: 20px 20px 0 0;
        }
        .act-card-img {
          width: 100%; height: 100%;
          object-fit: cover; display: block;
          transition: transform 0.6s ease;
        }
        .act-card-body {
          padding: 24px 20px 22px; /* Adjusted padding since icon is removed */
          background: var(--card-bg, #ffffff);
          border-radius: 0 0 20px 20px;
          flex: 1;
          display: flex;
          flex-direction: column;
          overflow: hidden; /* Keep body layout contained */
        }
        .act-card-tag {
          display: inline-block;
          font-size: 10px;
          font-weight: 800;
          letter-spacing: 0.12em;
          text-transform: uppercase;
          color: var(--tag-color, var(--clr-forest));
          background: var(--tag-bg, rgba(30,90,50,0.10));
          border-radius: 30px;
          padding: 3px 10px;
          margin-bottom: 10px;
          width: fit-content;
        }
        .act-card-title {
          font-family: var(--font-display);
          font-size: 16px;
          font-weight: 800;
          color: #0d1f30;
          line-height: 1.3;
          margin-bottom: 9px;
        }
        .act-card-desc {
          font-size: 12.5px;
          color: #667388;
          line-height: 1.7;
          margin-bottom: 18px;
          flex: 1;
          overflow-y: auto; /* Enable vertical scroll */
          padding-right: 6px;
        }
        /* Custom scrollbar for description text */
        .act-card-desc::-webkit-scrollbar {
          width: 4px;
        }
        .act-card-desc::-webkit-scrollbar-track {
          background: transparent;
        }
        .act-card-desc::-webkit-scrollbar-thumb {
          background: var(--scrollbar-thumb, rgba(30, 90, 50, 0.25));
          border-radius: 2px;
        }
        .act-card-btns {
          display: flex; gap: 10px;
          margin-top: auto; /* Push buttons to very bottom */
        }
        .act-btn-outline {
          flex: 1;
          padding: 9px 12px;
          border-radius: 10px;
          border: 1.5px solid var(--btn-outline-border, #d0d8e4);
          background: transparent;
          font-size: 12px;
          font-weight: 700;
          color: #0d1f30;
          cursor: pointer;
          transition: all 0.25s ease;
          text-align: center;
          text-decoration: none;
          display: inline-block;
          line-height: 1.4;
        }
        .act-btn-outline:hover {
          border-color: var(--btn-outline-hover-border, var(--clr-forest));
          color: var(--btn-outline-hover-border, var(--clr-forest));
        }
        .act-btn-solid {
          flex: 1;
          padding: 9px 12px;
          border-radius: 10px;
          border: none;
          background: var(--btn-bg, var(--clr-forest));
          font-size: 12px;
          font-weight: 700;
          color: var(--btn-color, #ffffff);
          cursor: pointer;
          transition: all 0.25s ease;
          text-align: center;
          text-decoration: none;
          display: inline-block;
          line-height: 1.4;
        }
        .act-btn-solid:hover {
          background: var(--btn-hover-bg, var(--clr-lime));
          color: var(--btn-hover-color, var(--clr-dark));
        }
      </style>

      <?php
        $tagIcons = [
          'Connection'  => 'groups',
          'Adventure'   => 'explore',
          'Wellness'    => 'self_improvement',
          'Gatherings'  => 'co_present',
          'Social Vibe' => 'sentiment_very_satisfied',
          'Nature'      => 'park',
          'Serenity'    => 'directions_boat',
          'Local Life'  => 'phishing',
          'Heritage'    => 'temple_hindu',
          'Culture'     => 'festival',
        ];

        // Unique colorful styling map for each category
        $actCardStyles = [
          'Connection'  => [
            'bg' => '#fbfdf2', 
            'border' => '#e6ebd0', 
            'hoverBorder' => 'var(--clr-lime)', 
            'shadowColor' => 'rgba(200,229,53,0.3)',
            'badge' => 'var(--clr-lime)', 
            'badgeColor' => 'var(--clr-dark)', 
            'tagBg' => 'rgba(200,229,53,0.18)', 
            'tagColor' => '#7e9408',
            'btnBg' => 'var(--clr-lime)', 
            'btnColor' => 'var(--clr-dark)',
            'btnHoverBg' => 'var(--clr-dark)',
            'btnHoverColor' => '#ffffff',
            'outlineHover' => 'var(--clr-lime)'
          ],
          'Adventure'   => [
            'bg' => '#fff9f4', 
            'border' => '#fbe6d5', 
            'hoverBorder' => 'var(--clr-orange)', 
            'shadowColor' => 'rgba(242,142,43,0.25)',
            'badge' => 'var(--clr-orange)', 
            'badgeColor' => '#ffffff', 
            'tagBg' => 'rgba(242,142,43,0.15)', 
            'tagColor' => 'var(--clr-orange)',
            'btnBg' => 'var(--clr-orange)', 
            'btnColor' => '#ffffff',
            'btnHoverBg' => 'var(--clr-dark)',
            'btnHoverColor' => '#ffffff',
            'outlineHover' => 'var(--clr-orange)'
          ],
          'Wellness'    => [
            'bg' => '#f2fbf9', 
            'border' => '#daf0eb', 
            'hoverBorder' => 'var(--clr-teal)', 
            'shadowColor' => 'rgba(26,188,156,0.25)',
            'badge' => 'var(--clr-teal)', 
            'badgeColor' => '#ffffff', 
            'tagBg' => 'rgba(26,188,156,0.15)', 
            'tagColor' => '#16a085',
            'btnBg' => 'var(--clr-teal)', 
            'btnColor' => '#ffffff',
            'btnHoverBg' => 'var(--clr-dark)',
            'btnHoverColor' => '#ffffff',
            'outlineHover' => 'var(--clr-teal)'
          ],
          'Gatherings'  => [
            'bg' => '#fffdf2', 
            'border' => '#faebd2', 
            'hoverBorder' => 'var(--clr-yellow)', 
            'shadowColor' => 'rgba(241,196,15,0.25)',
            'badge' => 'var(--clr-yellow)', 
            'badgeColor' => 'var(--clr-dark)', 
            'tagBg' => 'rgba(241,196,15,0.18)', 
            'tagColor' => '#b78902',
            'btnBg' => 'var(--clr-yellow)', 
            'btnColor' => 'var(--clr-dark)',
            'btnHoverBg' => 'var(--clr-dark)',
            'btnHoverColor' => '#ffffff',
            'outlineHover' => 'var(--clr-yellow)'
          ],
          'Social Vibe' => [
            'bg' => '#f6faf7', 
            'border' => '#d0e6d7', 
            'hoverBorder' => 'var(--clr-forest)', 
            'shadowColor' => 'rgba(30,90,50,0.25)',
            'badge' => 'var(--clr-forest)', 
            'badgeColor' => 'var(--clr-lime)', 
            'tagBg' => 'rgba(30,90,50,0.15)', 
            'tagColor' => 'var(--clr-forest)',
            'btnBg' => 'var(--clr-forest)', 
            'btnColor' => '#ffffff',
            'btnHoverBg' => 'var(--clr-lime)',
            'btnHoverColor' => 'var(--clr-dark)',
            'outlineHover' => 'var(--clr-forest)'
          ],
          'Nature'      => [
            'bg' => '#f3fbf6', 
            'border' => '#cfe9d9', 
            'hoverBorder' => 'var(--clr-forest)', 
            'shadowColor' => 'rgba(30,90,50,0.25)',
            'badge' => 'var(--clr-forest)', 
            'badgeColor' => 'var(--clr-lime)', 
            'tagBg' => 'rgba(30,90,50,0.15)', 
            'tagColor' => 'var(--clr-forest)',
            'btnBg' => 'var(--clr-forest)', 
            'btnColor' => '#ffffff',
            'btnHoverBg' => 'var(--clr-lime)',
            'btnHoverColor' => 'var(--clr-dark)',
            'outlineHover' => 'var(--clr-forest)'
          ],
          'Serenity'    => [
            'bg' => '#f3f8fc', 
            'border' => '#cfe2f3', 
            'hoverBorder' => '#2980b9', 
            'shadowColor' => 'rgba(41,128,185,0.25)',
            'badge' => '#2980b9', 
            'badgeColor' => '#ffffff', 
            'tagBg' => 'rgba(41,128,185,0.15)', 
            'tagColor' => '#2980b9',
            'btnBg' => '#2980b9', 
            'btnColor' => '#ffffff',
            'btnHoverBg' => 'var(--clr-dark)',
            'btnHoverColor' => '#ffffff',
            'outlineHover' => '#2980b9'
          ],
          'Local Life'  => [
            'bg' => '#faf6f3', 
            'border' => '#eddcd1', 
            'hoverBorder' => '#d35400', 
            'shadowColor' => 'rgba(211,84,0,0.25)',
            'badge' => '#d35400', 
            'badgeColor' => '#ffffff', 
            'tagBg' => 'rgba(211,84,0,0.15)', 
            'tagColor' => '#d35400',
            'btnBg' => '#d35400', 
            'btnColor' => '#ffffff',
            'btnHoverBg' => 'var(--clr-dark)',
            'btnHoverColor' => '#ffffff',
            'outlineHover' => '#d35400'
          ]
        ];
      ?>

      <div id="gallery-carousel" class="h-carousel" style="padding: 0 64px 40px; gap: 24px; align-items: flex-start;">
        <?php foreach ($activities as $act):
          $icon = $tagIcons[$act['tag']] ?? 'star';
          $style = $actCardStyles[$act['tag']] ?? [
            'bg' => '#ffffff', 
            'border' => '#e2e8f0', 
            'hoverBorder' => 'var(--clr-forest)', 
            'shadowColor' => 'rgba(10,22,40,0.2)',
            'badge' => 'var(--clr-forest)', 
            'badgeColor' => 'var(--clr-lime)', 
            'tagBg' => 'rgba(30,90,50,0.1)', 
            'tagColor' => 'var(--clr-forest)',
            'btnBg' => 'var(--clr-forest)', 
            'btnColor' => '#ffffff',
            'btnHoverBg' => 'var(--clr-lime)',
            'btnHoverColor' => 'var(--clr-dark)',
            'outlineHover' => 'var(--clr-forest)'
          ];
        ?>
        <div class="act-card h-carousel-item" style="
          --card-bg: <?php echo $style['bg']; ?>; 
          --card-border: <?php echo $style['border']; ?>; 
          --card-hover-border: <?php echo $style['hoverBorder']; ?>; 
          --card-shadow-color: <?php echo $style['shadowColor']; ?>;
          --badge-bg: <?php echo $style['badge']; ?>; 
          --badge-color: <?php echo $style['badgeColor']; ?>; 
          --tag-bg: <?php echo $style['tagBg']; ?>; 
          --tag-color: <?php echo $style['tagColor']; ?>; 
          --btn-bg: <?php echo $style['btnBg']; ?>; 
          --btn-color: <?php echo $style['btnColor']; ?>; 
          --btn-hover-bg: <?php echo $style['btnHoverBg']; ?>; 
          --btn-hover-color: <?php echo $style['btnHoverColor']; ?>;
          --btn-outline-hover-border: <?php echo $style['outlineHover']; ?>;
          --scrollbar-thumb: <?php echo $style['border']; ?>;
        ">
          <!-- Image -->
          <div class="act-card-img-wrap">
            <img class="act-card-img"
                 src="<?php echo htmlspecialchars($act['image']); ?>"
                 alt="<?php echo htmlspecialchars($act['title']); ?>"/>
          </div>
          <!-- Body -->
          <div class="act-card-body">
            <span class="act-card-tag"><?php echo htmlspecialchars($act['tag']); ?></span>
            <div class="act-card-title"><?php echo htmlspecialchars($act['title']); ?></div>
            <div class="act-card-desc"><?php echo htmlspecialchars($act['desc']); ?></div>
            <div class="act-card-btns">
              <a href="activities.php" class="act-btn-outline">Explore More</a>
              <a href="https://wa.me/94768843059?text=I%27m+interested+in+<?php echo urlencode($act['title']); ?>" target="_blank" rel="noopener" class="act-btn-solid">Book Activity</a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- ======================================
         FEATURED ROOMS
    ======================================= -->
    <section style="padding: 100px 0; background: var(--clr-sand); position: relative; overflow: hidden;" class="reveal vibe-glow-container">
      <!-- Background Aura Glows -->
      <div class="vibe-glow vibe-glow-lime" style="top: -120px; right: -120px; opacity: 0.12; width: 400px; height: 400px;"></div>
      <div class="vibe-glow vibe-glow-teal" style="bottom: -120px; left: -120px; opacity: 0.12; width: 450px; height: 450px;"></div>

      <div class="container" style="position: relative; z-index: 2;">
        <div style="text-align: center; margin-bottom: 64px;">
          <span class="section-label">Decent Facilities &amp; Vibe</span>
          <div class="divider-lime" style="margin: 0 auto 16px;"></div>
          <h2 class="section-heading" style="color: var(--clr-dark); font-size: clamp(22px, 3vw, 34px);">
            Rooms &amp; <span style="color: var(--clr-forest);">Hostels</span>
          </h2>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;">
          <?php foreach ($rooms as $idx => $room): ?>
          <?php
          $cardColors = [
            ['bg' => 'var(--clr-dark)', 'accent' => 'var(--clr-lime)', 'tag' => 'tag-lime', 'glow' => 'rgba(200,229,53,0.3)'],
            ['bg' => 'var(--clr-forest)', 'accent' => 'var(--clr-yellow)', 'tag' => 'tag-yellow', 'glow' => 'rgba(255,212,59,0.25)'],
            ['bg' => '#1a2e40', 'accent' => 'var(--clr-teal)', 'tag' => 'tag-teal', 'glow' => 'rgba(26,188,176,0.3)'],
          ];
          $cc = $cardColors[$idx % count($cardColors)];
          ?>
          <div class="card-lift" style="
            background: <?php echo $cc['bg']; ?>;
            border-radius: var(--radius-xl);
            overflow: hidden;
            border: 2px solid transparent;
            transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
          "
          onmouseover="this.style.transform='translateY(-8px)'; this.style.borderColor='<?php echo $cc['accent']; ?>'; this.style.boxShadow='0 20px 48px <?php echo $cc['glow']; ?>';"
          onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='transparent'; this.style.boxShadow='none';">
            <!-- Image -->
            <div style="height: 260px; overflow: hidden; position: relative;">
              <img style="width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.7s ease;"
                   src="<?php echo htmlspecialchars($room['image']); ?>"
                   alt="<?php echo htmlspecialchars($room['title']); ?>"
                   onmouseover="this.style.transform='scale(1.07)'"
                   onmouseout="this.style.transform='scale(1)'"/>
              <?php if (!empty($room['badge'])): ?>
              <div style="position: absolute; top: 16px; left: 16px;">
                <span class="tag <?php echo $cc['tag']; ?>"><?php echo htmlspecialchars($room['badge']); ?></span>
              </div>
              <?php endif; ?>
            </div>
            <!-- Content -->
            <div style="padding: 28px;">
              <h3 style="
                font-family: var(--font-display);
                font-size: 17px; font-weight: 800;
                color: var(--clr-white);
                margin-bottom: 10px; line-height: 1.2;
              "><?php echo htmlspecialchars($room['title']); ?></h3>
              <p style="font-size: 13px; color: rgba(255,255,255,0.6); line-height: 1.7; margin-bottom: 16px;">
                <?php echo htmlspecialchars($room['desc']); ?>
              </p>
              <!-- Icons row -->
              <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 24px;">
                <?php foreach ($room['icons'] as $ico): ?>
                <div style="display: flex; align-items: center; gap: 6px; color: rgba(255,255,255,0.7); font-size: 12px; font-weight: 600;">
                  <span class="material-symbols-outlined" style="font-size: 16px; color: <?php echo $cc['accent']; ?>;"><?php echo htmlspecialchars($ico['icon']); ?></span>
                  <?php echo htmlspecialchars($ico['label']); ?>
                </div>
                <?php endforeach; ?>
              </div>
              <!-- CTA -->
              <a href="rooms.php" style="
                display: flex; align-items: center; justify-content: space-between;
                color: <?php echo $cc['accent']; ?>;
                font-size: 13px; font-weight: 700;
                text-decoration: none; letter-spacing: 0.05em;
                border-top: 1px solid rgba(255,255,255,0.1);
                padding-top: 20px;
              ">
                View Details
                <span class="material-symbols-outlined" style="font-size: 20px;">arrow_forward</span>
              </a>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ======================================
         EVENTS & INCLUSIONS CALLOUT
    ======================================= -->
    <section style="padding: 100px 0; background: var(--clr-cream); overflow: hidden;" class="reveal bg-shapes-section">
      <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: start;">

          <!-- Left: Title + CTA -->
          <div>
            <span class="section-label">Seminars, Events &amp; Group Getaways</span>
            <div class="divider-lime"></div>
            <h2 class="section-heading" style="color: var(--clr-dark); margin-bottom: 20px;">
              Host Your Events &amp; <span style="color: var(--clr-orange);">Team Getaways</span>
            </h2>
            <p style="font-size: 14px; color: var(--clr-muted); line-height: 1.8; margin-bottom: 28px;">
              Looking for a place to host your <strong>office function</strong>, <strong>birthday party</strong>, <strong>BBQ or BYOB</strong>, <strong>seminar (sammantrana)</strong>, or <strong>staff training</strong>? We are ready to welcome you!
            </p>
            <a href="https://wa.me/94768843059" target="_blank" class="btn btn-orange">Plan Your Stay With Us →</a>
          </div>

          <!-- Right: Feature grid -->
          <div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
              <?php
              $inclusions = [
                ['icon' => 'wifi',             'title' => 'Free High-Speed WiFi',         'bg' => 'var(--clr-lime)',   'iconColor' => 'var(--clr-dark)'],
                ['icon' => 'forest',           'title' => 'Charming Greeny Nature',       'bg' => 'var(--clr-teal)',   'iconColor' => 'var(--clr-white)'],
                ['icon' => 'explore',          'title' => 'Peaceful Villageside',         'bg' => 'var(--clr-orange)', 'iconColor' => 'var(--clr-white)'],
                ['icon' => 'fitness_center',   'title' => 'Daily Gym &amp; Movement',    'bg' => 'var(--clr-yellow)', 'iconColor' => 'var(--clr-dark)'],
                ['icon' => 'restaurant',       'title' => 'Traditional Cooking',         'bg' => 'var(--clr-forest)', 'iconColor' => 'var(--clr-lime)'],
                ['icon' => 'groups',           'title' => 'Co-Living Family Vibe',       'bg' => 'var(--clr-dark)',   'iconColor' => 'var(--clr-lime)'],
                ['icon' => 'wb_sunny',         'title' => 'Sunny Afternoons &amp; Sunsets', 'bg' => '#e8f4e8',        'iconColor' => 'var(--clr-forest)'],
                ['icon' => 'pets',             'title' => 'Pets Allowed &amp; Welcomed', 'bg' => '#fff0e6',           'iconColor' => 'var(--clr-orange)'],
              ];
              foreach ($inclusions as $inc):
              ?>
              <div class="card-lift" style="
                background: <?php echo $inc['bg']; ?>;
                border-radius: var(--radius-md);
                padding: 20px;
              ">
                <div style="margin-bottom: 10px;">
                  <span class="material-symbols-outlined" style="font-size: 28px; color: <?php echo $inc['iconColor']; ?>;"><?php echo $inc['icon']; ?></span>
                </div>
                <div style="font-family: var(--font-display); font-size: 13px; font-weight: 700; line-height: 1.3;
                  color: <?php echo in_array($inc['bg'], ['var(--clr-lime)', 'var(--clr-yellow)', '#e8f4e8', '#fff0e6']) ? 'var(--clr-dark)' : 'var(--clr-white)'; ?>;">
                  <?php echo $inc['title']; ?>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ======================================
         NEARBY HOTSPOTS (With Background Video & Glassmorphism)
    ======================================= -->
    <section style="padding: 100px 0; position: relative; overflow: hidden;" class="reveal">
      
      <!-- Background Video (Replace the src with your Cloudinary link when ready) -->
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

        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
          <?php
          $hotspots = [
            ['name' => 'Sigiriya Rock',       'img' => 'https://res.cloudinary.com/dnfbik3if/image/upload/v1782327438/sigiria_i9mige.jpg', 'desc' => 'The world-famous 8th Wonder of the World and ancient fortress.', 'tag' => 'Heritage'],
            ['name' => 'Pidurangala Rock',    'img' => 'https://res.cloudinary.com/dnfbik3if/image/upload/v1782454535/images_1_mdkbkm.jpg', 'desc' => 'Best sunrise and panoramic views of Sigiriya Rock Fortress.', 'tag' => 'Nature'],
            ['name' => 'Dambulla Cave Temple','img' => 'https://res.cloudinary.com/dnfbik3if/image/upload/v1782454609/maradha-31_o9btpq.webp', 'desc' => 'Golden Temple featuring ancient Buddhist murals and statues.', 'tag' => 'Culture'],
            ['name' => 'Kandalama Lake',      'img' => 'https://res.cloudinary.com/dnfbik3if/image/upload/v1782454608/images_2_gotesq.jpg', 'desc' => 'Peaceful reservoir perfect for sunset walks and scenic views.', 'tag' => 'Serenity'],
          ];
          $hotspotTags = ['tag-lime', 'tag-teal', 'tag-orange', 'tag-yellow'];
          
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
              <span class="tag <?php echo $hotspotTags[$i]; ?>" style="margin-bottom: 10px; display: inline-block; font-size: 8px;"> <?php echo $hs['tag']; ?></span>
              <h4 style="font-family: var(--font-display); font-size: 15px; font-weight: 700; color: var(--clr-white); margin-bottom: 6px; line-height: 1.2;"><?php echo $hs['name']; ?></h4>
              <p style="font-size: 12.5px; color: rgba(255,255,255,0.7); line-height: 1.6;"><?php echo $hs['desc']; ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ======================================
         STAY CONNECTED / SOCIAL STRIP
    ======================================= -->
    <section style="padding: 80px 0; background: #fafcfb; border-top: 1px solid rgba(0,0,0,0.04); border-bottom: 1px solid rgba(0,0,0,0.04); position: relative; overflow: hidden;" class="reveal vibe-glow-container">
      <!-- Background Aura Glows -->
      <div class="vibe-glow vibe-glow-lime" style="top: -100px; left: -100px; opacity: 0.12; width: 350px; height: 350px;"></div>
      <div class="vibe-glow vibe-glow-orange" style="bottom: -100px; right: -100px; opacity: 0.12; width: 350px; height: 350px;"></div>

      <div class="container" style="position: relative; z-index: 2;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 40px;">
          
          <!-- Left side: Text and Wavy Badge -->
          <div style="flex: 1; min-width: 300px;">
            <h3 style="
              font-family: var(--font-display);
              font-size: clamp(20px, 2.8vw, 28px);
              font-weight: 900;
              color: var(--clr-dark);
              letter-spacing: -0.02em;
              margin: 0 0 10px;
              text-transform: uppercase;
            ">
              Don't Just Stay — <span style="color: var(--clr-forest);">Stay Connected</span>
            </h3>
            <p style="font-size: 14.5px; color: #667388; margin: 0 0 24px; line-height: 1.5; font-weight: 500;">
              Tag your stories, share your adventures, and stay in the loop with
            </p>
            
            <!-- Wavy Badge -->
            <div style="position: relative; display: inline-block; vertical-align: middle;">
              <svg width="240" height="70" viewBox="0 0 240 70" xmlns="http://www.w3.org/2000/svg" style="display: block;">
                <path d="M 12,35 C 12,25 17,22 12,15 C 7,8 20,12 27,7 C 34,2 40,10 50,10 C 60,10 64,2 74,7 C 84,12 90,10 100,10 C 110,10 114,2 124,7 C 134,12 140,10 150,10 C 160,10 164,2 174,7 C 184,12 190,10 200,10 C 210,10 216,2 224,7 C 232,12 227,18 232,25 C 237,32 232,38 232,45 C 232,52 237,58 232,65 C 227,72 214,68 207,73 C 200,78 194,70 184,70 C 174,70 170,78 160,73 C 150,68 144,70 134,70 C 124,70 120,78 110,73 C 100,68 94,70 84,70 C 74,70 70,78 60,73 C 50,68 44,70 34,70 C 24,70 20,78 12,73 C 4,68 9,62 4,55 C -1,48 4,42 4,35 C 4,28 -1,22 4,15 Z" fill="var(--clr-lime)" />
              </svg>
              <div style="
                position: absolute; inset: 0;
                display: flex; align-items: center; justify-content: center;
                font-family: var(--font-display);
                font-size: 17px;
                font-weight: 900;
                color: var(--clr-dark);
                letter-spacing: -0.02em;
                padding-bottom: 2px;
              ">
                #greensenzvibe.
              </div>
            </div>
          </div>

          <!-- Right side: Social links panel -->
          <div style="flex: 1; min-width: 300px; display: flex; justify-content: flex-end;" class="social-panel-container">
            <div style="
              background: #ecefe9;
              border-radius: 100px;
              padding: 16px 28px;
              display: flex;
              align-items: center;
              gap: 24px;
              flex-wrap: wrap;
              box-shadow: 0 4px 20px rgba(0,0,0,0.03);
              width: 100%;
              max-width: 500px;
            " class="social-panel">
              <div style="font-family: var(--font-display); font-size: 14px; font-weight: 800; color: var(--clr-dark); line-height: 1.3;">
                Follow us, stay<br/>in the loop
              </div>
              <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                <!-- Instagram -->
                <a href="https://instagram.com/greensenz_sigiriya" target="_blank" class="social-circle" aria-label="Instagram">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                </a>
                <!-- Facebook -->
                <a href="https://facebook.com/greensenz" target="_blank" class="social-circle" aria-label="Facebook">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                </a>
                <!-- TikTok -->
                <a href="https://tiktok.com/@greensenz" target="_blank" class="social-circle" aria-label="TikTok">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path></svg>
                </a>
                <!-- YouTube -->
                <a href="https://youtube.com/@greensenz" target="_blank" class="social-circle" aria-label="YouTube">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg>
                </a>
                <!-- WhatsApp -->
                <a href="https://wa.me/94768843059" target="_blank" class="social-circle" aria-label="WhatsApp">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                </a>
              </div>
            </div>
          </div>

        </div>
      </div>

      <style>
        .social-circle {
          width: 44px;
          height: 44px;
          border-radius: 50%;
          background: #ffffff;
          display: flex;
          align-items: center;
          justify-content: center;
          color: var(--clr-dark);
          transition: transform 0.25s ease, background-color 0.25s ease, color 0.25s ease;
          box-shadow: 0 2px 8px rgba(0,0,0,0.05);
          text-decoration: none;
        }
        .social-circle:hover {
          transform: scale(1.1);
          background-color: var(--clr-forest);
          color: #ffffff;
        }
        @media (max-width: 900px) {
          .social-panel-container {
            justify-content: flex-start !important;
          }
        }
        @media (max-width: 768px) {
          .social-panel {
            border-radius: 24px !important;
            padding: 20px !important;
            gap: 16px !important;
          }
        }
      </style>
    </section>



    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script>
      // ---- Gallery Carousel Auto Scroll & Navigation ----
      const carousel = document.getElementById('gallery-carousel');
      let autoScrollTimer = null;

      function startAutoScroll() {
        autoScrollTimer = setInterval(() => {
          if (!carousel) return;
          const maxScrollLeft = carousel.scrollWidth - carousel.clientWidth;
          
          if (carousel.scrollLeft >= maxScrollLeft - 10) {
            // Reached end, smooth wrap back to start
            carousel.scrollTo({ left: 0, behavior: 'smooth' });
          } else {
            // Scroll by one card width (280px) + gap (24px) = 304px
            carousel.scrollBy({ left: 304, behavior: 'smooth' });
          }
        }, 3000);
      }

      function stopAutoScroll() {
        if (autoScrollTimer) clearInterval(autoScrollTimer);
      }

      if (carousel) {
        startAutoScroll();
        // Pause auto scroll on hover/touch interactions
        carousel.addEventListener('mouseenter', stopAutoScroll);
        carousel.addEventListener('mouseleave', startAutoScroll);
        carousel.addEventListener('touchstart', stopAutoScroll, { passive: true });
        carousel.addEventListener('touchend', startAutoScroll, { passive: true });
      }

      function scrollGallery(val) {
        if (carousel) {
          carousel.scrollBy({ left: val, behavior: 'smooth' });
          // Reset timer so it doesn't jump immediately after manual click
          stopAutoScroll();
          startAutoScroll();
        }
      }
    </script>

    <!-- Responsive grid fixes -->
    <style>
      @media (max-width: 1024px) {
        section > .container > div[style*="grid-template-columns: 1fr 1fr"] {
          grid-template-columns: 1fr !important;
        }
        section > .container > div[style*="grid-template-columns: repeat(3, 1fr)"] {
          grid-template-columns: repeat(2, 1fr) !important;
        }
        section > .container > div[style*="grid-template-columns: repeat(4, 1fr)"] {
          grid-template-columns: repeat(2, 1fr) !important;
        }
      }
      @media (max-width: 640px) {
        section > .container > div[style*="grid-template-columns: repeat(2, 1fr)"],
        section > .container > div[style*="grid-template-columns: repeat(3, 1fr)"],
        section > .container > div[style*="grid-template-columns: repeat(4, 1fr)"] {
          grid-template-columns: 1fr !important;
        }
        section > .container > div[style*="grid-template-columns: 1fr 1fr"] {
          grid-template-columns: 1fr !important;
        }
        #gallery-carousel { padding: 0 24px 16px !important; }
      }
      /* Stats bar responsive */
      @media (max-width: 640px) {
        section[style*="background: var(--clr-forest)"] .container > div {
          grid-template-columns: repeat(2, 1fr) !important;
        }
      }
    </style>

</body>
</html>
