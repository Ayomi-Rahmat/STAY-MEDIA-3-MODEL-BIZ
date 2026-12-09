<?php

if (!defined('STAY_MEDIA_API')) {
  define('STAY_MEDIA_API', true);
}

/*
|--------------------------------------------------------------------------
| Database
|--------------------------------------------------------------------------
*/

define('DB_HOST', 'localhost');
define('DB_NAME', 'stay-media');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/*
|--------------------------------------------------------------------------
| Frontend
|--------------------------------------------------------------------------
*/

define(
  'STAY_MEDIA_FRONTEND_URL',
  'http://localhost:5173'
);


/*
|--------------------------------------------------------------------------
| API
|--------------------------------------------------------------------------
|
| IMPORTANT:
| This secret must be the same secret configured in
| the WordPress plugin.
|
*/

define(
  'STAY_MEDIA_API_SECRET',
  'stay-media-local-api-2026-secret'
);

/*
|--------------------------------------------------------------------------
| Mailpit
|--------------------------------------------------------------------------
*/

define(
  'MAIL_HOST',
  'localhost'
);

define(
  'MAIL_PORT',
  1025
);

define(
  'MAIL_USERNAME',
  ''
);

define(
  'MAIL_PASSWORD',
  ''
);

define(
  'MAIL_ENCRYPTION',
  ''
);

define(
  'MAIL_FROM_ADDRESS',
  'no-reply@staymedia.local'
);

define(
  'MAIL_FROM_NAME',
  'STAY MEDIA'
);