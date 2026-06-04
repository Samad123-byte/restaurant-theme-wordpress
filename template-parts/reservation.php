  <section id="home-reservation" class="reservation-section section-pad">
    <div class="container">
      <div class="reservation-grid">

        <!-- INFO COLUMN -->
        <div class="reservation-info reveal-left">
          <span class="section-label">Make a Reservation</span>
          <h2 class="section-title">Join Us for an <em>Unforgettable</em> Evening</h2>
          <p>Reserve your table at Ember & Oak and let us craft an evening of extraordinary food, warm hospitality, and memories that linger long after the last bite. Private dining available for groups of 6 or more — please call us directly.</p>

          <div class="res-hours">
            <h4>📅 Opening Hours</h4>
            <div class="res-hours-item">
              <span class="res-hours-day">Monday – Thursday</span>
              <span class="res-hours-time">12:00pm – 10:00pm</span>
            </div>
            <div class="res-hours-item">
              <span class="res-hours-day">Friday</span>
              <span class="res-hours-time">12:00pm – 11:00pm</span>
            </div>
            <div class="res-hours-item">
              <span class="res-hours-day">Saturday</span>
              <span class="res-hours-time">11:00am – 11:00pm</span>
            </div>
            <div class="res-hours-item">
              <span class="res-hours-day">Sunday</span>
              <span class="res-hours-time">11:00am – 9:00pm</span>
            </div>
          </div>

          <!-- Info Cards -->
          <div style="display: flex; flex-direction: column; gap: 16px;">
            <div class="contact-info-card">
              <div class="contact-info-icon">📞</div>
              <div>
                <span class="contact-info-label">Reservations Hotline</span>
                <span class="contact-info-value">+1 (212) 555-0192</span>
              </div>
            </div>
            <div class="contact-info-card">
              <div class="contact-info-icon">✉️</div>
              <div>
                <span class="contact-info-label">Email Reservations</span>
                <span class="contact-info-value">reservations@emberandoak.com</span>
              </div>
            </div>
            <div class="contact-info-card">
              <div class="contact-info-icon">⚠️</div>
              <div>
                <span class="contact-info-label">Cancellation Policy</span>
                <span class="contact-info-value" style="font-size: 13px; font-weight: 400; color: var(--text-mid);">Cancel up to 24 hours before your reservation for a full refund.</span>
              </div>
            </div>
          </div>
        </div>

        <!-- FORM COLUMN -->
        <div class="reveal-right">
          <div class="form-card">
            <h3 class="form-title">Reservation Details</h3>
            <p class="form-subtitle">All fields marked with * are required. We'll confirm by email within 2 hours.</p>

            <form class="ajax-form" id="reservationForm" novalidate>

  <input type="hidden" name="action" value="submit_reservation">
  <input type="hidden" name="nonce" value="<?php echo wp_create_nonce('reservation_nonce'); ?>">

  <div class="form-row">
    <div class="form-group">
      <label>First Name *</label>
      <input type="text" name="first_name" required>
    </div>

    <div class="form-group">
      <label>Last Name *</label>
      <input type="text" name="last_name" required>
    </div>
  </div>

  <div class="form-row">
    <div class="form-group">
      <label>Email *</label>
      <input type="email" name="email" required>
    </div>

    <div class="form-group">
      <label>Phone *</label>
      <input type="tel" name="phone" required>
    </div>
  </div>

  <div class="form-row">
    <div class="form-group">
      <label>Date *</label>
      <input type="date" name="reservation_date" required>
    </div>

    <div class="form-group">
      <label>Time *</label>
      <select name="reservation_time" required>
        <option value="">Select Time</option>
        <option>12:00 PM</option>
        <option>12:30 PM</option>
        <option>1:00 PM</option>
        <option>2:00 PM</option>
        <option>3:00 PM</option>
        <option>4:00 PM</option>
        <option>5:00 PM</option>
        <option>6:00 PM</option>
        <option>7:00 PM</option>
        <option>8:00 PM</option>
      </select>
    </div>
  </div>

  <div class="form-group">
    <label>Guests *</label>
    <input type="number" name="guests" min="1" required>
  </div>

  <div class="form-group">
    <label>Occasion</label>
    <select name="occasion">
      <option value="">Select</option>
      <option>Birthday</option>
      <option>Anniversary</option>
      <option>Business Dinner</option>
    </select>
  </div>

  <div class="form-group">
    <label>Special Instructions</label>
    <textarea name="special_instructions"></textarea>
  </div>

  <button type="submit" class="btn btn-gold form-submit">
    📅 Confirm Reservation
  </button>

</form>

            <div class="form-success" id="formSuccess">
              <div class="form-success-icon">✅</div>
              <h3 class="form-success-title">Reservation Confirmed!</h3>
              <p class="form-success-text">Thank you for choosing Ember & Oak. We've received your reservation and will send a confirmation email within 2 hours. We look forward to welcoming you!</p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>


  <section style="background: var(--charcoal); padding: 80px 0;">
    <div class="container">
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;" class="reveal">
        <div>
          <span class="section-label">Exclusive Experiences</span>
          <h2 class="section-title" style="color: var(--white);">Private <em>Dining</em></h2>
          <p style="font-size: 14px; color: rgba(255,255,255,0.55); line-height: 1.85; margin-bottom: 24px;">Host your most important occasions in our beautiful private dining room. Seating up to 20 guests, with a bespoke menu crafted by Chef Marcus Ellery, our private dining room is perfect for corporate events, milestone celebrations, and intimate gatherings.</p>
          <ul style="display: flex; flex-direction: column; gap: 12px;">
            <li style="display: flex; align-items: center; gap: 12px; font-size: 14px; color: rgba(255,255,255,0.7);">
              <span style="color: var(--gold); font-size: 16px;">✓</span> Dedicated sommelier
            </li>
            <li style="display: flex; align-items: center; gap: 12px; font-size: 14px; color: rgba(255,255,255,0.7);">
              <span style="color: var(--gold); font-size: 16px;">✓</span> Bespoke menu creation
            </li>
            <li style="display: flex; align-items: center; gap: 12px; font-size: 14px; color: rgba(255,255,255,0.7);">
              <span style="color: var(--gold); font-size: 16px;">✓</span> AV equipment available
            </li>
            <li style="display: flex; align-items: center; gap: 12px; font-size: 14px; color: rgba(255,255,255,0.7);">
              <span style="color: var(--gold); font-size: 16px;">✓</span> Floral arrangement service
            </li>
          </ul>
          <a href="contact.html" class="btn btn-gold" style="margin-top: 32px;">Enquire About Private Dining</a>
        </div>
        <div style="border-radius: 8px; overflow: hidden; height: 380px;">
          <img src="https://images.unsplash.com/photo-1424847651672-bf20a4b0982b?w=800&q=80" alt="Private Dining Room" loading="lazy" style="width:100%;height:100%;object-fit:cover;">
        </div>
      </div>
    </div>
  </section>
