<?php

if (!defined('ABSPATH')) {
  exit;
}


/**
 * Register STAY MEDIA admin menu.
 */
function stay_media_register_admin_menu()
{
  /*
  |--------------------------------------------------------------------------
  | Main Menu
  |--------------------------------------------------------------------------
  */

  add_menu_page(
    'STAY MEDIA',
    'STAY MEDIA',
    'manage_options',
    'stay-media',
    'stay_media_dashboard_page',
    'dashicons-building',
    25
  );


  /*
  |--------------------------------------------------------------------------
  | Dashboard
  |--------------------------------------------------------------------------
  */

  add_submenu_page(
    'stay-media',
    'Dashboard',
    'Dashboard',
    'manage_options',
    'stay-media',
    'stay_media_dashboard_page'
  );


  /*
  |--------------------------------------------------------------------------
  | Restaurant
  |--------------------------------------------------------------------------
  */

  add_submenu_page(
    'stay-media',
    'Restaurant',
    'Restaurant',
    'manage_options',
    'stay-media-restaurant',
    'stay_media_restaurant_page'
  );


  /*
  |--------------------------------------------------------------------------
  | Hotel
  |--------------------------------------------------------------------------
  */

  add_submenu_page(
    'stay-media',
    'Hotel',
    'Hotel',
    'manage_options',
    'stay-media-hotel',
    'stay_media_hotel_page'
  );


  /*
  |--------------------------------------------------------------------------
  | Club
  |--------------------------------------------------------------------------
  */

  add_submenu_page(
    'stay-media',
    'Club',
    'Club',
    'manage_options',
    'stay-media-club',
    'stay_media_club_page'
  );


  /*
  |--------------------------------------------------------------------------
  | Bookings
  |--------------------------------------------------------------------------
  */

  add_submenu_page(
    'stay-media',
    'Bookings',
    'Bookings',
    'manage_options',
    'stay-media-bookings',
    'stay_media_bookings_page'
  );


  /*
  |--------------------------------------------------------------------------
  | Payments
  |--------------------------------------------------------------------------
  */

  add_submenu_page(
    'stay-media',
    'Payments',
    'Payments',
    'manage_options',
    'stay-media-payments',
    'stay_media_payments_page'
  );


  /*
  |--------------------------------------------------------------------------
  | Customers
  |--------------------------------------------------------------------------
  */

  add_submenu_page(
    'stay-media',
    'Customers',
    'Customers',
    'manage_options',
    'stay-media-customers',
    'stay_media_customers_page'
  );


  /*
  |--------------------------------------------------------------------------
  | Reports
  |--------------------------------------------------------------------------
  */

  add_submenu_page(
    'stay-media',
    'Reports',
    'Reports',
    'manage_options',
    'stay-media-reports',
    'stay_media_reports_page'
  );


  /*
  |--------------------------------------------------------------------------
  | Settings
  |--------------------------------------------------------------------------
  */

  add_submenu_page(
    'stay-media',
    'Settings',
    'Settings',
    'manage_options',
    'stay-media-settings',
    'stay_media_settings_page'
  );
}

add_action(
  'admin_menu',
  'stay_media_register_admin_menu'
);


/*
|--------------------------------------------------------------------------
| Page Callbacks
|--------------------------------------------------------------------------
*/

function stay_media_dashboard_page()
{
  require STAY_MEDIA_PLUGIN_PATH .
    'admin/dashboard/page.php';
}


function stay_media_restaurant_page()
{
  echo '<div class="wrap">';
  echo '<h1>Restaurant</h1>';
  echo '<p>Restaurant management will be implemented here.</p>';
  echo '</div>';
}


function stay_media_hotel_page()
{
  echo '<div class="wrap">';
  echo '<h1>Hotel</h1>';
  echo '<p>Hotel management will be implemented here.</p>';
  echo '</div>';
}


function stay_media_club_page()
{
  echo '<div class="wrap">';
  echo '<h1>Club</h1>';
  echo '<p>Club management will be implemented here.</p>';
  echo '</div>';
}


function stay_media_bookings_page()
{
  echo '<div class="wrap">';
  echo '<h1>Bookings</h1>';
  echo '<p>Booking management will be implemented here.</p>';
  echo '</div>';
}


function stay_media_payments_page()
{
  echo '<div class="wrap">';
  echo '<h1>Payments</h1>';
  echo '<p>Payment management will be implemented here.</p>';
  echo '</div>';
}


function stay_media_customers_page()
{
  echo '<div class="wrap">';
  echo '<h1>Customers</h1>';
  echo '<p>Customer management will be implemented here.</p>';
  echo '</div>';
}


function stay_media_reports_page()
{
  echo '<div class="wrap">';
  echo '<h1>Reports</h1>';
  echo '<p>Reports will be implemented here.</p>';
}


function stay_media_settings_page()
{
  require STAY_MEDIA_PLUGIN_PATH .
    'admin/settings/page.php';
}
function stay_media_admin_assets($hook)
{
  if (
    strpos($hook, 'stay-media') === false
  ) {
    return;
  }

  wp_enqueue_style(
    'stay-media-admin',
    STAY_MEDIA_PLUGIN_URL . 'assets/css/admin.css',
    [],
    STAY_MEDIA_PLUGIN_VERSION
  );
}

add_action(
  'admin_enqueue_scripts',
  'stay_media_admin_assets'
);