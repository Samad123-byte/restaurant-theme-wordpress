<?php

/* =========================
   ASSETS
========================= */
function restaurant_theme_assets() {

    wp_enqueue_style(
        'restaurant-style',
        get_stylesheet_uri(),
        array(),
        '1.0'
    );

    wp_enqueue_script(
        'restaurant-main',
        get_template_directory_uri() . '/js/main.js',
        array(),
        '1.0',
        true
    );

    wp_localize_script('restaurant-main', 'reservation_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php')
    ));
}
add_action('wp_enqueue_scripts', 'restaurant_theme_assets');


/* =========================
   THEME SUPPORT
========================= */
function ember_oak_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'script',
        'style'
    ));
}
add_action('after_setup_theme', 'ember_oak_theme_setup');


/* =========================
   AJAX RESERVATION HANDLER
========================= */
add_action('wp_ajax_submit_reservation', 'submit_reservation');
add_action('wp_ajax_nopriv_submit_reservation', 'submit_reservation');

function submit_reservation() {

    check_ajax_referer('reservation_nonce', 'nonce');

    /* Get data */
    $first_name = sanitize_text_field($_POST['first_name']);
    $last_name  = sanitize_text_field($_POST['last_name']);
    $email      = sanitize_email($_POST['email']);
    $phone      = sanitize_text_field($_POST['phone']);
    $date       = sanitize_text_field($_POST['reservation_date']);
    $time       = sanitize_text_field($_POST['reservation_time']);
    $guests     = intval($_POST['guests']);
    $occasion   = sanitize_text_field($_POST['occasion']);
    $special    = sanitize_textarea_field($_POST['special_instructions']);

    /* Create CPT */
    $post_id = wp_insert_post([
        'post_type'   => 'reservation',
        'post_title'  => $first_name . ' ' . $last_name,
        'post_status' => 'publish',
    ]);

    if (!$post_id) {
        wp_send_json_error(['message' => 'Failed to create reservation']);
    }

    /* Save ACF fields */
    update_field('first_name', $first_name, $post_id);
    update_field('last_name', $last_name, $post_id);
    update_field('email', $email, $post_id);
    update_field('phone', $phone, $post_id);
    update_field('reservation_date', $date, $post_id);
    update_field('reservation_time', $time, $post_id);
    update_field('guests', $guests, $post_id);
    update_field('occasion', $occasion, $post_id);
    update_field('special_instructions', $special, $post_id);
    update_field('status', 'pending', $post_id);

    /* =========================
       CUSTOMER EMAIL (HTML)
    ========================= */

    $subject = "Reservation Confirmed - Ember & Oak";

    $message = "
    <html>
    <head>
      <style>
        body { font-family: Arial; background:#f4f4f4; padding:20px; }
        .box {
          max-width:600px;
          margin:auto;
          background:#fff;
          border-radius:10px;
          padding:20px;
          box-shadow:0 4px 20px rgba(0,0,0,0.1);
        }
        .header {
          background:#111;
          color:#fff;
          padding:15px;
          text-align:center;
          font-size:18px;
        }
        .info {
          background:#f8f8f8;
          padding:10px;
          margin:8px 0;
          border-radius:6px;
        }
      </style>
    </head>

    <body>
      <div class='box'>
        <div class='header'>🍽️ Reservation Confirmed</div>

        <p>Hi <strong>$first_name</strong>,</p>
        <p>Thanks for your reservation at Ember & Oak.</p>

        <div class='info'>Date: $date</div>
        <div class='info'>Time: $time</div>
        <div class='info'>Guests: $guests</div>
        <div class='info'>Occasion: $occasion</div>

        <p>We will contact you soon.</p>
      </div>
    </body>
    </html>";

    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: Ember & Oak <no-reply@emberandoak.com>'
    );

    wp_mail($email, $subject, $message, $headers);

    /* =========================
       ADMIN EMAIL
    ========================= */

    $admin_email = get_option('admin_email');

    $admin_subject = "New Reservation Received";

    $admin_message = "
    New reservation:

    Name: $first_name $last_name
    Email: $email
    Phone: $phone
    Date: $date
    Time: $time
    Guests: $guests
    Occasion: $occasion
    ";

    wp_mail($admin_email, $admin_subject, $admin_message);

    wp_send_json_success([
        'message' => 'Reservation submitted successfully'
    ]);
}


/* =========================
   ADMIN COLUMNS
========================= */
add_filter('manage_reservation_posts_columns', function($columns) {

    $columns['email']    = 'Email';
    $columns['phone']    = 'Phone';
    $columns['date']     = 'Date';
    $columns['time']     = 'Time';
    $columns['guests']   = 'Guests';
    $columns['occasion'] = 'Occasion';
    $columns['status']   = 'Status';

    return $columns;
});


add_action('manage_reservation_posts_custom_column', function($column, $post_id) {

    switch ($column) {

        case 'email':
            echo get_field('email', $post_id);
            break;

        case 'phone':
            echo get_field('phone', $post_id);
            break;

        case 'date':
            $date = get_field('reservation_date', $post_id);
            echo $date ? date('d M Y', strtotime($date)) : '';
            break;

        case 'time':
            echo get_field('reservation_time', $post_id);
            break;

        case 'guests':
            echo get_field('guests', $post_id);
            break;

        case 'occasion':
            echo get_field('occasion', $post_id);
            break;

        case 'status':
            echo get_field('status', $post_id);
            break;
    }

}, 10, 2);