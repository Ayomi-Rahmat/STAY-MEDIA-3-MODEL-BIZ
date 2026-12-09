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

  // ... keep the rest of your existing response handling
}