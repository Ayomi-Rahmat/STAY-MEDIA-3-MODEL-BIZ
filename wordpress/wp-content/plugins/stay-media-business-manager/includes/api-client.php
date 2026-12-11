<?php

if (!defined('ABSPATH')) {
  exit;
}


/**
 * Get the configured API URL.
 */
function stay_media_get_api_url()
{
  $url = trim(
    get_option('stay_media_api_url', '')
  );

  if (empty($url)) {
    return '';
  }

  return rtrim($url, '/') . '/';
}


/**
 * Get the configured API secret.
 */
function stay_media_get_api_secret()
{
  return get_option(
    'stay_media_api_secret',
    ''
  );
}


/**
 * Send a request to the STAY MEDIA API.
 *
 * @param string $endpoint
 * @param string $method
 * @param array  $body
 *
 * @return array|WP_Error
 */
function stay_media_api_request(
  string $endpoint,
  string $method = 'GET',
  array $body = []
) {
  $api_url = stay_media_get_api_url();
  $api_secret = stay_media_get_api_secret();

  if (empty($api_url)) {
    return new WP_Error(
      'missing_api_url',
      'STAY MEDIA API URL has not been configured.'
    );
  }

  if (empty($api_secret)) {
    return new WP_Error(
      'missing_api_secret',
      'STAY MEDIA API secret has not been configured.'
    );
  }

  $endpoint = ltrim($endpoint, '/');

  $url = $api_url . $endpoint;

  $args = [
    'method' => strtoupper($method),
    'timeout' => 15,
    'headers' => [
      'Accept' => 'application/json',
      'Content-Type' => 'application/json',
      'Authorization' => 'Bearer ' . $api_secret,
    ],
  ];

  if (!empty($body)) {
    $args['body'] = wp_json_encode($body);
  }

  $response = wp_remote_request(
    $url,
    $args
  );


  if (is_wp_error($response)) {
    return $response;
  }


  /*
  |--------------------------------------------------------------------------
  | HTTP status
  |--------------------------------------------------------------------------
  */

  $status_code = wp_remote_retrieve_response_code(
    $response
  );

  $response_body = wp_remote_retrieve_body(
    $response
  );


  /*
  |--------------------------------------------------------------------------
  | Decode JSON
  |--------------------------------------------------------------------------
  */

  $data = json_decode(
    $response_body,
    true
  );


  if (
    json_last_error() !== JSON_ERROR_NONE
  ) {
    return new WP_Error(
      'invalid_api_response',
      'The API returned an invalid JSON response.'
    );
  }


  /*
  |--------------------------------------------------------------------------
  | Handle HTTP errors
  |--------------------------------------------------------------------------
  */

  if ($status_code < 200 || $status_code >= 300) {

    $message = $data['message']
      ?? 'The API request failed.';

    return new WP_Error(
      'api_request_failed',
      $message,
      [
        'status_code' => $status_code,
        'response' => $data
      ]
    );
  }


  return [
    'status_code' => $status_code,
    'data' => $data
  ];
}


/*
|--------------------------------------------------------------------------
| Multipart API Request
|--------------------------------------------------------------------------
| Used for API endpoints that accept file uploads.
|--------------------------------------------------------------------------
*/

function stay_media_api_multipart_request(
  string $endpoint,
  string $method = 'POST',
  array $fields = [],
  ?array $file = null
) {
  $api_url = stay_media_get_api_url();
  $api_secret = stay_media_get_api_secret();

  if (empty($api_url)) {
    return new WP_Error(
      'missing_api_url',
      'STAY MEDIA API URL has not been configured.'
    );
  }

  if (empty($api_secret)) {
    return new WP_Error(
      'missing_api_secret',
      'STAY MEDIA API secret has not been configured.'
    );
  }

  $boundary = wp_generate_password(24, false, false);

  $body = '';

  foreach ($fields as $name => $value) {
    $body .= '--' . $boundary . "\r\n";
    $body .= 'Content-Disposition: form-data; name="' . $name . '"' . "\r\n\r\n";
    $body .= (string) $value . "\r\n";
  }

  if ($file !== null) {

    if (
      !isset($file['error']) ||
      $file['error'] !== UPLOAD_ERR_OK ||
      empty($file['tmp_name']) ||
      !is_uploaded_file($file['tmp_name'])
    ) {
      return new WP_Error(
        'invalid_upload',
        'Please select a valid image to upload.'
      );
    }

    if (
      empty($file['size']) ||
      $file['size'] > 5 * 1024 * 1024
    ) {
      return new WP_Error(
        'invalid_upload_size',
        'The image must not exceed 5 MB.'
      );
    }

    $file_contents = file_get_contents($file['tmp_name']);

    if ($file_contents === false) {
      return new WP_Error(
        'file_read_error',
        'Unable to read the uploaded image.'
      );
    }

    $filename = sanitize_file_name($file['name']);

    $file_type = wp_check_filetype($filename);

    $mime_type = $file_type['type'] ?? 'application/octet-stream';

    $body .= '--' . $boundary . "\r\n";
    $body .= 'Content-Disposition: form-data; name="image"; filename="' . $filename . '"' . "\r\n";
    $body .= 'Content-Type: ' . $mime_type . "\r\n\r\n";
    $body .= $file_contents . "\r\n";
  }

  $body .= '--' . $boundary . "--\r\n";

  $endpoint = ltrim($endpoint, '/');
  $url = $api_url . $endpoint;

  $response = wp_remote_request($url, [
    'method' => strtoupper($method),
    'timeout' => 30,
    'headers' => [
      'Accept' => 'application/json',
      'Content-Type' => 'multipart/form-data; boundary=' . $boundary,
      'Authorization' => 'Bearer ' . $api_secret,
    ],
    'body' => $body,
  ]);

  if (is_wp_error($response)) {
    return $response;
  }

  $status_code = wp_remote_retrieve_response_code($response);
  $response_body = wp_remote_retrieve_body($response);

  $data = json_decode($response_body, true);

  if (json_last_error() !== JSON_ERROR_NONE) {
    return new WP_Error(
      'invalid_api_response',
      'The API returned an invalid JSON response.'
    );
  }

  if ($status_code < 200 || $status_code >= 300) {
    return new WP_Error(
      'api_request_failed',
      $data['message'] ?? 'The API request failed.',
      [
        'status_code' => $status_code,
        'response' => $data
      ]
    );
  }

  return [
    'status_code' => $status_code,
    'data' => $data
  ];
}

