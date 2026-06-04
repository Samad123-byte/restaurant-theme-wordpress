<?php
$hero_eyebrow = get_field('hero_eyebrow_text', get_the_ID());
$hero_title   = get_field('hero_title', get_the_ID());
$hero_subtitle = get_field('hero_subtitle', get_the_ID());

$btn1_text = get_field('hero_btn1_text', get_the_ID());
$btn1_link = get_field('hero_btn1_link', get_the_ID());

$btn2_text = get_field('hero_btn2_text', get_the_ID());
$btn2_link = get_field('hero_btn2_link', get_the_ID());
?>


<section class="hero">
  
  <div class="hero-bg">
    <div class="hero-bg-image"></div>
  </div>

  <div class="container">
    <div class="hero-content">

      <!-- EYEBROW -->
      <?php if ($hero_eyebrow): ?>
        <div class="hero-eyebrow">
          <span class="hero-eyebrow-line"></span>
          <span class="hero-eyebrow-text">
            <?php echo esc_html($hero_eyebrow); ?>
          </span>
        </div>
      <?php endif; ?>

      <!-- TITLE -->
      <?php if ($hero_title): ?>
        <h1 class="hero-title">
          <?php echo esc_html($hero_title); ?>
        </h1>
      <?php endif; ?>

      <!-- SUBTITLE -->
      <?php if ($hero_subtitle): ?>
        <p class="hero-sub">
          <?php echo esc_html($hero_subtitle); ?>
        </p>
      <?php endif; ?>

      <!-- BUTTONS -->
      <div class="hero-buttons">

        <?php if ($btn1_text && $btn1_link): ?>
          <a href="<?php echo esc_attr($btn1_link); ?>" class="btn btn-gold">
            <span>📅</span> <?php echo esc_html($btn1_text); ?>
          </a>
        <?php endif; ?>

        <?php if ($btn2_text && $btn2_link): ?>
          <a href="<?php echo esc_attr($btn2_link); ?>" class="btn btn-outline">
            <span>🍽️</span> <?php echo esc_html($btn2_text); ?>
          </a>
        <?php endif; ?>

      </div>

    </div>
  </div>

  <div class="hero-scroll">
    <span class="hero-scroll-text">Scroll</span>
    <div class="hero-scroll-line"></div>
  </div>

</section>