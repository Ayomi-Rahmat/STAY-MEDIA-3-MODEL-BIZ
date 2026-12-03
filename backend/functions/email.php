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
| Send Verification Email
|--------------------------------------------------------------------------
*/

function send_verification_email(
  string $email,
  string $name,
  string $token
): bool {

  $verification_url =
    rtrim(
      STAY_MEDIA_FRONTEND_URL,
      '/'
    )
    . '/verify-email?token='
    . urlencode($token);

  $subject = 'Verify your STAY MEDIA account';

  $message = "
        <h2>Welcome to STAY MEDIA, {$name}!</h2>

        <p>
            Thank you for creating your customer account.
        </p>

        <p>
            Please verify your email address by clicking
            the button below:
        </p>

        <p>
            <a
                href=\"{$verification_url}\"
                style=\"
                    display:inline-block;
                    padding:12px 20px;
                    background:#000;
                    color:#fff;
                    text-decoration:none;
                    border-radius:6px;
                \"
            >
                Verify Email Address
            </a>
        </p>

        <p>
            This verification link will expire in 24 hours.
        </p>

        <p>
            If you did not create this account, you can
            safely ignore this email.
        </p>
    ";

  return send_email(
    $email,
    $subject,
    $message
  );
}