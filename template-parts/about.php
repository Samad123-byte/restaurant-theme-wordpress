<?php
$about_label  = get_field('about_label', get_the_ID());
$about_title  = get_field('about_title', get_the_ID());
$about_image  = get_field('about_image', get_the_ID());

$about_para_1 = get_field('about_paragraph_1', get_the_ID());
$about_para_2 = get_field('about_paragraph_2', get_the_ID());
$about_para_3 = get_field('about_paragraph_3', get_the_ID());
?>


<section id="home-about" class="about-story section-pad">
  <div class="container">
    <div class="about-story-grid">

      <!-- IMAGE -->
      <div class="about-story-img reveal-left">
        <?php if ($about_image): ?>
          <img src="<?php echo esc_url($about_image['url']); ?>"
               alt="<?php echo esc_attr($about_image['alt']); ?>"
               loading="lazy">
        <?php endif; ?>
      </div>

      <!-- TEXT -->
      <div class="reveal-right">

        <?php if ($about_label): ?>
          <span class="section-label">
            <?php echo esc_html($about_label); ?>
          </span>
        <?php endif; ?>

        <?php if ($about_title): ?>
          <h2 class="section-title">
            <?php echo esc_html($about_title); ?>
          </h2>
        <?php endif; ?>

        <div class="divider">
          <span class="divider-icon">✦</span>
        </div>

        <?php if ($about_para_1): ?>
          <p class="section-desc" style="margin-bottom: 20px;">
            <?php echo esc_html($about_para_1); ?>
          </p>
        <?php endif; ?>

        <?php if ($about_para_2): ?>
          <p class="section-desc" style="margin-bottom: 20px;">
            <?php echo esc_html($about_para_2); ?>
          </p>
        <?php endif; ?>

        <?php if ($about_para_3): ?>
          <p class="section-desc">
            <?php echo esc_html($about_para_3); ?>
          </p>
        <?php endif; ?>

      </div>

    </div>
  </div>
</section>






  <!-- CTA BAND -->
  <section style="background: var(--charcoal); padding: 80px 0; text-align: center;">
    <div class="container reveal">
      <span class="section-label">Experience It Live</span>
      <h2 class="section-title" style="color: var(--white); margin-bottom: 24px;">Ready to <em>Dine?</em></h2>
      <p style="color: rgba(255,255,255,0.55); font-size: 15px; max-width: 480px; margin: 0 auto 40px;">Book your table and let us take care of the rest. Private dining available for groups of 6 or more.</p>
      <a href="reservation.html" class="btn btn-gold">Reserve Your Table</a>
    </div>
  </section>

  

  
</body>
</html>


 <section style="background: var(--cream-dark); padding: 60px 0;">
    <div class="container">
      <div class="text-center reveal" style="margin-bottom: 40px;">
        <span class="section-label">Our Space</span>
        <h2 class="section-title">The <em>Atmosphere</em></h2>
      </div>
      <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;">
        <div style="border-radius: 8px; overflow: hidden; height: 280px;" class="reveal reveal-delay-1">
          <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=600&q=80" alt="Restaurant Dining Room" loading="lazy" style="width:100%;height:100%;object-fit:cover;transition:transform 0.5s ease;">
        </div>
        <div style="border-radius: 8px; overflow: hidden; height: 280px;" class="reveal reveal-delay-2">
          <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=600&q=80" alt="Restaurant Bar" loading="lazy" style="width:100%;height:100%;object-fit:cover;">
        </div>
        <div style="border-radius: 8px; overflow: hidden; height: 280px;" class="reveal reveal-delay-3">
          <img src="https://images.unsplash.com/photo-1424847651672-bf20a4b0982b?w=600&q=80" alt="Private Dining" loading="lazy" style="width:100%;height:100%;object-fit:cover;">
        </div>
      </div>
    </div>
  </section>

  <section class="mission-vision">
    <div class="container">
      <div class="text-center reveal">
        <span class="section-label" style="color: var(--gold);">Our Purpose</span>
        <h2 class="section-title" style="color: var(--white);">Mission & <em>Vision</em></h2>
      </div>
      <div class="mv-grid">
        <div class="mv-card reveal reveal-delay-1">
          <div class="mv-icon">🎯</div>
          <h3 class="mv-title">Our Mission</h3>
          <p class="mv-text">To create extraordinary dining experiences by combining classical culinary techniques with innovative wood-fire cooking. We source only the finest seasonal, locally-grown ingredients and pair them with impeccable hospitality to nourish our guests in body and spirit.</p>
        </div>
        <div class="mv-card reveal reveal-delay-2">
          <div class="mv-icon">🌟</div>
          <h3 class="mv-title">Our Vision</h3>
          <p class="mv-text">To be recognized globally as a restaurant that doesn't just serve exceptional food, but creates lasting memories. We aspire to be a place where every guest, whether celebrating a milestone or simply enjoying a Tuesday evening, feels profoundly cared for and deeply satisfied.</p>
        </div>
      </div>
    </div>
  </section>
