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

  add_submenu_page(
    'stay-media',
    'Menu Categories',
    'Menu Categories',
    'manage_options',
    'stay-media-menu-categories',
    'stay_media_menu_categories_page'
  );

  add_submenu_page(
    'stay-media',
    'Menu Items',
    'Menu Items',
    'manage_options',
    'stay-media-menu-items',
    'stay_media_menu_items_page'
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
  require STAY_MEDIA_PLUGIN_PATH .
    'admin/restaurant/dashboard.php';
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

function stay_media_menu_items_page()
{
  require STAY_MEDIA_PLUGIN_PATH .
    'admin/restaurant/menu-items.php';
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

function stay_media_menu_categories_page()
{
  require STAY_MEDIA_PLUGIN_PATH .
    'admin/restaurant/menu-categories.php';
}


/*
|--------------------------------------------------------------------------
| Menu Category Form Handler
|--------------------------------------------------------------------------
*/

add_action('admin_init', 'stay_media_handle_category_submission');

function stay_media_handle_category_submission()
{
  /*
  |--------------------------------------------------------------------------
  | Check Request
  |--------------------------------------------------------------------------
  */

  if (
    ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' ||
    !isset($_POST['category_action'])
  ) {
    return;
  }

  if (!current_user_can('manage_options')) {
    wp_die('You do not have permission to perform this action.');
  }

  check_admin_referer('stay_media_category_action');

  $page_url = admin_url('admin.php?page=stay-media-menu-categories');

  $action = sanitize_key(
    wp_unslash($_POST['category_action'])
  );

  $category_id = absint(
    $_POST['category_id'] ?? 0
  );

  $redirect_notice = '';

  /*
  |--------------------------------------------------------------------------
  | Check Optional Image Upload
  |--------------------------------------------------------------------------
  */

  $has_image = (
    isset($_FILES['image']) &&
    is_array($_FILES['image']) &&
    ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE
  );

  /*
  |--------------------------------------------------------------------------
  | Create Category
  |--------------------------------------------------------------------------
  */

  if ($action === 'create') {

    $name = sanitize_text_field(
      wp_unslash($_POST['name'] ?? '')
    );

    $description = sanitize_textarea_field(
      wp_unslash($_POST['description'] ?? '')
    );

    $sort_order = (int) (
      $_POST['sort_order'] ?? 0
    );

    if ($name === '') {

      $redirect_notice = 'invalid_name';

    } else {

      $fields = [
        'name' => $name,
        'description' => $description,
        'sort_order' => $sort_order
      ];

      if ($has_image) {

        $response = stay_media_api_multipart_request(
          'api/restaurant/menu-categories.php',
          'POST',
          $fields,
          $_FILES['image']
        );

      } else {

        $response = stay_media_api_request(
          'api/restaurant/menu-categories.php',
          'POST',
          $fields
        );
      }

      $redirect_notice = is_wp_error($response)
        ? 'create_error'
        : 'created';
    }
  }

  /*
  |--------------------------------------------------------------------------
  | Update Category
  |--------------------------------------------------------------------------
  */ elseif ($action === 'update') {

    $name = sanitize_text_field(
      wp_unslash($_POST['name'] ?? '')
    );

    $description = sanitize_textarea_field(
      wp_unslash($_POST['description'] ?? '')
    );

    $sort_order = (int) (
      $_POST['sort_order'] ?? 0
    );

    $status = sanitize_key(
      wp_unslash($_POST['status'] ?? '')
    );

    if (!$category_id || $name === '') {

      $redirect_notice = 'invalid_name';

    } elseif (!in_array($status, ['active', 'inactive'], true)) {

      $redirect_notice = 'update_error';

    } else {

      /*
      |--------------------------------------------------------------------------
      | Update Category Details
      |--------------------------------------------------------------------------
      */

      $response = stay_media_api_request(
        'api/restaurant/menu-categories.php?id=' . $category_id,
        'PATCH',
        [
          'name' => $name,
          'description' => $description,
          'sort_order' => $sort_order,
          'status' => $status
        ]
      );

      if (is_wp_error($response)) {

        $redirect_notice = 'update_error';

      } else {

        /*
        |--------------------------------------------------------------------------
        | Replace Category Image
        |--------------------------------------------------------------------------
        */

        if ($has_image) {

          $image_response = stay_media_api_multipart_request(
            'api/restaurant/menu-category-image.php?id=' . $category_id,
            'POST',
            [],
            $_FILES['image']
          );

          $redirect_notice = is_wp_error($image_response)
            ? 'image_error'
            : 'updated';
        }

        /*
        |--------------------------------------------------------------------------
        | Remove Category Image
        |--------------------------------------------------------------------------
        */ elseif (!empty($_POST['remove_image'])) {

          $image_response = stay_media_api_request(
            'api/restaurant/menu-category-image.php?id=' . $category_id,
            'DELETE'
          );

          $redirect_notice = is_wp_error($image_response)
            ? 'image_error'
            : 'updated';
        }

        /*
        |--------------------------------------------------------------------------
        | No Image Changes
        |--------------------------------------------------------------------------
        */ else {

          $redirect_notice = 'updated';
        }
      }
    }
  }

  /*
  |--------------------------------------------------------------------------
  | Deactivate Category
  |--------------------------------------------------------------------------
  */ elseif ($action === 'deactivate') {

    if (!$category_id) {

      $redirect_notice = 'delete_error';

    } else {

      $response = stay_media_api_request(
        'api/restaurant/menu-categories.php?id=' . $category_id,
        'DELETE'
      );

      $redirect_notice = is_wp_error($response)
        ? 'delete_error'
        : 'deactivated';
    }
  }

  /*
  |--------------------------------------------------------------------------
  | Unsupported Action
  |--------------------------------------------------------------------------
  */ else {

    return;
  }

  /*
  |--------------------------------------------------------------------------
  | Redirect
  |--------------------------------------------------------------------------
  */

  wp_safe_redirect(
    add_query_arg(
      'notice',
      $redirect_notice,
      $page_url
    )
  );

  exit;
}


/*
|--------------------------------------------------------------------------
| Menu Item Form Handler
|--------------------------------------------------------------------------
*/

add_action('admin_init', 'stay_media_handle_menu_item_submission');

function stay_media_handle_menu_item_submission()
{
  /*
  |--------------------------------------------------------------------------
  | Check Request
  |--------------------------------------------------------------------------
  */

  if (
    ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' ||
    !isset($_POST['menu_item_action'])
  ) {
    return;
  }

  if (!current_user_can('manage_options')) {
    wp_die('You do not have permission to perform this action.');
  }

  check_admin_referer('stay_media_menu_item_action');

  $page_url = admin_url('admin.php?page=stay-media-menu-items');

  $action = sanitize_key(
    wp_unslash($_POST['menu_item_action'])
  );

  $item_id = absint(
    $_POST['item_id'] ?? 0
  );

  $notice = '';
  /*
|--------------------------------------------------------------------------
| Handle Menu Item Deactivation
|--------------------------------------------------------------------------
*/

  if ($action === 'deactivate') {

    if (!$item_id) {
      $notice = 'invalid_input';
    } else {

      $response = stay_media_api_request(
        'api/restaurant/menu-items.php?id=' . $item_id,
        'DELETE'
      );

      if (is_wp_error($response)) {

        error_log(
          'STAY MEDIA MENU ITEM DEACTIVATION ERROR: ' .
          $response->get_error_message()
        );

        $notice = 'deactivate_error';

      } else {

        $notice = 'deactivated';
      }
    }

    wp_safe_redirect(
      add_query_arg('notice', $notice, $page_url)
    );

    exit;
  }


  /*
  |--------------------------------------------------------------------------
  | Handle Menu Item Activation
  |--------------------------------------------------------------------------
  */

  if ($action === 'activate') {

    if (!$item_id) {
      $notice = 'invalid_input';
    } else {

      $response = stay_media_api_request(
        'api/restaurant/menu-items.php?id=' . $item_id,
        'PATCH',
        [
          'status' => 'active'
        ]
      );

      if (is_wp_error($response)) {

        error_log(
          'STAY MEDIA MENU ITEM ACTIVATION ERROR: ' .
          $response->get_error_message()
        );

        $notice = 'activate_error';

      } else {

        $notice = 'activated';
      }
    }

    wp_safe_redirect(
      add_query_arg('notice', $notice, $page_url)
    );

    exit;
  }


  /*
  |--------------------------------------------------------------------------
  | Read and Validate Form Data
  |--------------------------------------------------------------------------
  */

  $name = sanitize_text_field(
    wp_unslash($_POST['name'] ?? '')
  );

  $description = sanitize_textarea_field(
    wp_unslash($_POST['description'] ?? '')
  );

  $price = wp_unslash($_POST['price'] ?? '');

  $category_id = absint(
    $_POST['category_id'] ?? 0
  );

  $category_id = $category_id ?: null;

  $sort_order = absint(
    $_POST['sort_order'] ?? 0
  );

  $is_featured = isset($_POST['is_featured']) ? 1 : 0;

  $status = sanitize_key(
    wp_unslash($_POST['status'] ?? 'active')
  );

  if (
    $name === '' ||
    !is_numeric($price) ||
    (float) $price < 0 ||
    !in_array($status, ['active', 'inactive'], true)
  ) {
    $notice = 'invalid_input';
  }

  /*
  |--------------------------------------------------------------------------
  | Check Image Upload
  |--------------------------------------------------------------------------
  */

  $has_image = (
    isset($_FILES['image']) &&
    is_array($_FILES['image']) &&
    ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE
  );

  if (
    $notice === '' &&
    $has_image &&
    $_FILES['image']['error'] !== UPLOAD_ERR_OK
  ) {
    $notice = 'upload_error';
  }

  /*
  |--------------------------------------------------------------------------
  | Prepare API Data
  |--------------------------------------------------------------------------
  */

  $fields = [
    'name' => $name,
    'description' => $description,
    'category_id' => $category_id,
    'price' => (float) $price,
    'sort_order' => $sort_order,
    'is_featured' => $is_featured,
    'status' => $status
  ];

  /*
  |--------------------------------------------------------------------------
  | Create Menu Item
  |--------------------------------------------------------------------------
  */

  if ($notice === '' && $action === 'create') {

    if ($has_image) {

      $response = stay_media_api_multipart_request(
        'api/restaurant/menu-items.php',
        'POST',
        $fields,
        $_FILES['image']
      );

    } else {

      $response = stay_media_api_request(
        'api/restaurant/menu-items.php',
        'POST',
        $fields
      );
    }

    $notice = is_wp_error($response)
      ? 'create_error'
      : 'created';
  }

  /*
  |--------------------------------------------------------------------------
  | Update Menu Item
  |--------------------------------------------------------------------------
  */ elseif ($notice === '' && $action === 'deactivate') {

    if (!$item_id) {
      $notice = 'invalid_input';
    } else {

      $response = stay_media_api_request(
        'api/restaurant/menu-items.php?id=' . $item_id,
        'DELETE'
      );

      if (is_wp_error($response)) {
        error_log(
          'STAY MEDIA MENU ITEM DEACTIVATION ERROR: ' .
          $response->get_error_message()
        );

        $notice = 'deactivate_error';
      } else {
        $notice = 'deactivated';
      }
    }
  }

  /*
  |--------------------------------------------------------------------------
  | Unsupported Action
  |--------------------------------------------------------------------------
  */ elseif ($notice === '') {

    return;
  }

  /*
  |--------------------------------------------------------------------------
  | Redirect
  |--------------------------------------------------------------------------
  */

  wp_safe_redirect(
    add_query_arg(
      'notice',
      $notice,
      $page_url
    )
  );

  exit;
}


