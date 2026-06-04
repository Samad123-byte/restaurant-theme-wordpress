<!-- FOOTER -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <span class="footer-logo-main">Ember &amp; Oak</span>
          <span class="footer-logo-sub">Fine Dining · Est. 2008</span>
          <p class="footer-about">An extraordinary culinary experience crafted with passion, precision, and the finest seasonal ingredients. Award-winning cuisine in the heart of Manhattan.</p>
          <div class="footer-social">
            <a href="#" aria-label="Facebook">f</a>
            <a href="#" aria-label="Instagram">📷</a>
            <a href="#" aria-label="Twitter">𝕏</a>
            <a href="#" aria-label="TripAdvisor">🍴</a>
          </div>
        </div>
        <div>
          <h4 class="footer-heading">Navigation</h4>
          <ul class="footer-links">
            <!-- FIXED: Linked to exact hash IDs matching your header setup -->
            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
            <li><a href="<?php echo esc_url( home_url( '/#home-about' ) ); ?>">About Us</a></li>
            <li><a href="<?php echo esc_url( home_url( '/#home-menu' ) ); ?>">Our Menu</a></li>
            <li><a href="<?php echo esc_url( home_url( '/#home-gallery' ) ); ?>">Gallery</a></li>
            <li><a href="<?php echo esc_url( home_url( '/#home-reservation' ) ); ?>">Reservations</a></li>
            <li><a href="<?php echo esc_url( home_url( '/#home-contact' ) ); ?>">Contact</a></li>
          </ul>
        </div>
        <div>
          <h4 class="footer-heading">Menu</h4>
          <ul class="footer-links">
            <li><a href="<?php echo esc_url( home_url( '/?filter=starters#home-menu' ) ); ?>">Starters</a></li>
            <li><a href="<?php echo esc_url( home_url( '/?filter=mains#home-menu' ) ); ?>">Main Course</a></li>
            <li><a href="<?php echo esc_url( home_url( '/?filter=bbq#home-menu' ) ); ?>">BBQ & Grill</a></li>
            <li><a href="<?php echo esc_url( home_url( '/?filter=fastfood#home-menu' ) ); ?>">Fast Food</a></li>
            <li><a href="<?php echo esc_url( home_url( '/?filter=desserts#home-menu' ) ); ?>">Desserts</a></li>
            <li><a href="<?php echo esc_url( home_url( '/?filter=drinks#home-menu' ) ); ?>">Drinks</a></li>
          </ul>
        </div>
        <div>
          <h4 class="footer-heading">Opening Hours</h4>
          <div class="footer-hours">
            <div class="footer-hours-item">
              <span class="footer-hours-day">Mon – Thu</span>
              <span class="footer-hours-time">12pm – 10pm</span>
            </div>
            <div class="footer-hours-item">
              <span class="footer-hours-day">Friday</span>
              <span class="footer-hours-time">12pm – 11pm</span>
            </div>
            <div class="footer-hours-item">
              <span class="footer-hours-day">Saturday</span>
              <span class="footer-hours-time">11am – 11pm</span>
            </div>
            <div class="footer-hours-item">
              <span class="footer-hours-day">Sunday</span>
              <span class="footer-hours-time">11am – 9pm</span>
            </div>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <p class="footer-copy">© <?php echo date('Y'); ?> <span>Ember & Oak</span>. All rights reserved. Crafted with ❤️ in New York.</p>
      </div>
    </div>
  </footer>

  <!-- LIGHTBOX -->
  <div class="lightbox" id="lightbox">
    <button class="lightbox-close" id="lightboxClose">✕</button>
    <button class="lightbox-nav lightbox-prev" id="lightboxPrev">‹</button>
    <img src="" alt="Gallery Image" class="lightbox-img" id="lightboxImg">
    <button class="lightbox-nav lightbox-next" id="lightboxNext">›</button>
    <div class="lightbox-counter" id="lightboxCounter"></div>
  </div>

  <?php wp_footer(); ?> <!-- Crucial for WordPress plugins and scripts -->
</body>
</html>