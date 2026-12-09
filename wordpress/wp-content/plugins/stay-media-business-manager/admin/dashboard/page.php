<?php

if (!defined('ABSPATH')) {
  exit;
}

if (!current_user_can('manage_options')) {
  wp_die(
    'You do not have permission to access this page.'
  );
}

?>

<div class="wrap stay-media-dashboard">

  <h1>STAY MEDIA</h1>

  <p>
    Business Management Dashboard
  </p>


  <div class="stay-media-cards">

    <div class="stay-media-card">

      <h2>Restaurant</h2>

      <p>
        Manage menus, facilities,
        services and restaurant bookings.
      </p>

      <a href="<?php echo esc_url(
        admin_url(
          'admin.php?page=stay-media-restaurant'
        )
      ); ?>" class="button button-primary">
        Manage Restaurant
      </a>

    </div>


    <div class="stay-media-card">

      <h2>Hotel</h2>

      <p>
        Manage rooms, categories,
        availability and reservations.
      </p>

      <a href="<?php echo esc_url(
        admin_url(
          'admin.php?page=stay-media-hotel'
        )
      ); ?>" class="button button-primary">
        Manage Hotel
      </a>

    </div>


    <div class="stay-media-card">

      <h2>Club</h2>

      <p>
        Manage facilities, services,
        events and reservations.
      </p>

      <a href="<?php echo esc_url(
        admin_url(
          'admin.php?page=stay-media-club'
        )
      ); ?>" class="button button-primary">
        Manage Club
      </a>

    </div>

  </div>


  <h2>Overview</h2>

  <div class="stay-media-stats">

    <div class="stay-media-stat">
      <strong>0</strong>
      <span>Total Bookings</span>
    </div>

    <div class="stay-media-stat">
      <strong>0</strong>
      <span>Pending Bookings</span>
    </div>

    <div class="stay-media-stat">
      <strong>0</strong>
      <span>Customers</span>
    </div>

    <div class="stay-media-stat">
      <strong>0</strong>
      <span>Payments</span>
    </div>

  </div>

</div>