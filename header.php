<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🔥</text></svg>">

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<nav class="navbar <?php echo is_page('about') ? 'light-nav' : ''; ?>" id="navbar">

  <div class="nav-container">

    <!-- LEFT: LOGO -->
    <div class="nav-left">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-logo">
      <span class="nav-logo-main" style="white-space:nowrap;">Ember &amp; Oak</span>
        <span class="nav-logo-sub">Fine Dining</span>
      </a>
    </div>

    <!-- CENTER: MENU -->
    <div class="nav-center">
      <ul class="nav-links">
        <li><a href="<?php echo esc_url(home_url('/')); ?>" class="nav-link <?php if(is_front_page()) echo 'active'; ?>">Home</a></li>
        <li><a href="<?php echo esc_url(home_url('/#home-about')); ?>" class="nav-link">About</a></li>
        <li><a href="<?php echo esc_url(home_url('/#home-menu')); ?>" class="nav-link">Menu</a></li>
        <li><a href="<?php echo esc_url(home_url('/#home-gallery')); ?>" class="nav-link">Gallery</a></li>
      </ul>
    </div>

    <!-- RIGHT: CTA + HAMBURGER -->
    <div class="nav-right">
      <a href="<?php echo esc_url(home_url('/#home-reservation')); ?>" class="btn btn-gold nav-cta">
        Reserve a Table
      </a>

      <button class="hamburger" id="hamburger" aria-label="Menu">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>

  </div>
</nav>

<!-- MOBILE MENU -->
<div class="mobile-nav-overlay" id="mobileNav">
  <button class="mobile-nav-close" id="mobileNavClose" aria-label="Close menu">
    <span></span>
    <span></span>
  </button>
  <nav class="mobile-nav-inner">
    <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
    <a href="<?php echo esc_url(home_url('/#home-about')); ?>">About</a>
    <a href="<?php echo esc_url(home_url('/#home-menu')); ?>">Menu</a>
    <a href="<?php echo esc_url(home_url('/#home-gallery')); ?>">Gallery</a>
    <a href="<?php echo esc_url(home_url('/#home-reservation')); ?>" class="btn btn-gold mobile-nav-cta">Reserve a Table</a>
  </nav>
</div>