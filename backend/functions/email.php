<?php

if (!defined('STAY_MEDIA_API')) {
  exit;
}

/*
|--------------------------------------------------------------------------
| Send Email
|--------------------------------------------------------------------------
*/

function send_email(
  string $email,
  string $subject,
  string $message
): bool {

  /*
   * Mailpit/local email implementation will go here.
   */

  return true;
}

/*
|--------------------------------------------------------------------------
| Welcome Email
|--------------------------------------------------------------------------
*/

function send_welcome_email(
  string $email,
  string $name
): bool {

  $subject = 'Welcome to STAY MEDIA';

  $message = "
        <h2>Welcome to STAY MEDIA, {$name}!</h2>

        <p>
            Your customer account has been created successfully.
        </p>

        <p>
            Please verify your email address to activate
            your account.
        </p>
    ";

  return send_email(
    $email,
    $subject,
    $message
  );
}