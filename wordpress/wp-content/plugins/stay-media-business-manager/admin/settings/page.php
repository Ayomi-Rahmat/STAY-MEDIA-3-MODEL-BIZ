<?php

if (!defined('ABSPATH')) {
  exit;
}

if (!current_user_can('manage_options')) {
  wp_die(
    'You do not have permission to access this page.'
  );
}


/*
|--------------------------------------------------------------------------
| Save Settings
|--------------------------------------------------------------------------
*/

if (
  isset($_POST['stay_media_save_settings'])
) {

  check_admin_referer(
    'stay_media_save_settings'
  );


  $api_url = isset($_POST['api_url'])
    ? esc_url_raw(
      wp_unslash($_POST['api_url'])
    )
    : '';


  $api_secret = isset($_POST['api_secret'])
    ? sanitize_text_field(
      wp_unslash($_POST['api_secret'])
    )
    : '';


  update_option(
    'stay_media_api_url',
    rtrim($api_url, '/')
  );


  if (!empty($api_secret)) {

    update_option(
      'stay_media_api_secret',
      $api_secret
    );
  }


  echo '<div class="notice notice-success is-dismissible">';
  echo '<p>Settings saved successfully.</p>';
  echo '</div>';
}


/*
|--------------------------------------------------------------------------
| Test API Connection
|--------------------------------------------------------------------------
*/

if (
  isset($_POST['stay_media_test_connection'])
) {

  check_admin_referer(
    'stay_media_test_connection'
  );


  $result = stay_media_api_request(
    'health.php'
  );


  if (is_wp_error($result)) {

    echo '<div class="notice notice-error">';
    echo '<p>';
    echo '<strong>API Connection Failed:</strong> ';
    echo esc_html(
      $result->get_error_message()
    );
    echo '</p>';
    echo '</div>';

  } else {

    echo '<div class="notice notice-success">';
    echo '<p>';
    echo '<strong>API Connection Successful.</strong>';
    echo '</p>';
    echo '</div>';
  }
}


$api_url = stay_media_get_api_url();

?>

<div class="wrap">

  <h1>STAY MEDIA Settings</h1>


  <h2>API Configuration</h2>

  <p>
    Configure the connection between the
    WordPress admin dashboard and the
    STAY MEDIA PHP API.
  </p>


  <form method="post">

    <?php

    wp_nonce_field(
      'stay_media_save_settings'
    );

    ?>


    <table class="form-table">

      <tr>

        <th scope="row">

          <label for="api_url">
            API URL
          </label>

        </th>

        <td>

          <input type="url" id="api_url" name="api_url" value="<?php echo esc_attr(
            $api_url
          ); ?>" class="regular-text" placeholder="http://localhost/restaurant-api">

          <p class="description">
            Example:
            http://localhost/restaurant-api
          </p>

        </td>

      </tr>


      <tr>

        <th scope="row">

          <label for="api_secret">
            API Secret
          </label>

        </th>

        <td>

          <input type="password" id="api_secret" name="api_secret" value="" class="regular-text"
            autocomplete="new-password">

          <p class="description">
            Leave blank to keep the
            existing secret.
          </p>

        </td>

      </tr>

    </table>


    <p>

      <button type="submit" name="stay_media_save_settings" class="button button-primary">
        Save Settings
      </button>

    </p>

  </form>


  <hr>


  <h2>API Connection</h2>

  <p>
    Test whether WordPress can communicate
    with the STAY MEDIA PHP API.
  </p>


  <form method="post">

    <?php

    wp_nonce_field(
      'stay_media_test_connection'
    );

    ?>

    <button type="submit" name="stay_media_test_connection" class="button">
      Test API Connection
    </button>

  </form>

</div>