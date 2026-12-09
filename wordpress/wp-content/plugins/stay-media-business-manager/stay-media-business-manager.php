<?php

/**
 * Plugin Name: STAY Media Business Manager
 * Plugin URI: https://staymedia.com
 * Description: Admin management system for STAY MEDIA Restaurant, Hotel and Club operations.
 * Version: 1.0.0
 * Author: STAY MEDIA
 * License: GPL-2.0-or-later
 */

if (!defined('ABSPATH')) {
  exit;
}

/*
|--------------------------------------------------------------------------
| Plugin Constants
|--------------------------------------------------------------------------
*/

define('STAY_MEDIA_PLUGIN_VERSION', '1.0.0');

define(
  'STAY_MEDIA_PLUGIN_PATH',
  plugin_dir_path(__FILE__)
);

define(
  'STAY_MEDIA_PLUGIN_URL',
  plugin_dir_url(__FILE__)
);


/*
|--------------------------------------------------------------------------
| Load Required Files
|--------------------------------------------------------------------------
*/

require_once STAY_MEDIA_PLUGIN_PATH . 'includes/api-client.php';
require_once STAY_MEDIA_PLUGIN_PATH . 'includes/admin-menu.php';


/*
|--------------------------------------------------------------------------
| Plugin Activation
|--------------------------------------------------------------------------
*/

function stay_media_activate()
{
  // We will add database/setup logic here later if needed.
}

register_activation_hook(
  __FILE__,
  'stay_media_activate'
);


/*
|--------------------------------------------------------------------------
| Plugin Deactivation
|--------------------------------------------------------------------------
*/

function stay_media_deactivate()
{
  // Nothing to clean up yet.
}

register_deactivation_hook(
  __FILE__,
  'stay_media_deactivate'
);
