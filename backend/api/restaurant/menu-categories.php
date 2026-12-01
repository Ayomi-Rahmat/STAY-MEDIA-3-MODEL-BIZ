<?php

require_once __DIR__ . '/../../bootstrap.php';

authenticate_api_request();

/*
|--------------------------------------------------------------------------
| Request Method
|--------------------------------------------------------------------------
*/

$method = strtoupper($_SERVER['REQUEST_METHOD']);

/*
|--------------------------------------------------------------------------
| Business Unit
|--------------------------------------------------------------------------
|
| For now, Restaurant has ID 1.
| Later we can resolve this dynamically using
| the business unit slug.
|
*/

$business_unit_id = 1;

/*
|--------------------------------------------------------------------------
| Request Body
|--------------------------------------------------------------------------
*/

function get_request_body(): array
{
  $raw = file_get_contents('php://input');

  if (empty($raw)) {
    return [];
  }

  $data = json_decode($raw, true);

  if (json_last_error() !== JSON_ERROR_NONE) {
    send_json([
      'success' => false,
      'message' => 'Invalid JSON request body.'
    ], 400);
  }

  if (!is_array($data)) {
    send_json([
      'success' => false,
      'message' => 'Request body must be a JSON object.'
    ], 400);
  }

  return $data;
}

/*
|--------------------------------------------------------------------------
| GET - List Categories
|--------------------------------------------------------------------------
*/

if ($method === 'GET') {

  try {

    $stmt = db()->prepare("SELECT id, name, description, status, sort_order, created_at, updated_at FROM menu_categories WHERE business_unit_id = ? ORDER BY sort_order ASC, id ASC");

    $stmt->execute([
      $business_unit_id
    ]);

    $categories = $stmt->fetchAll();

    send_json([
      'success' => true,
      'data' => $categories
    ]);

  } catch (Throwable $e) {

    send_json([
      'success' => false,
      'message' => 'Unable to retrieve menu categories.'
    ], 500);
  }
}

/*
|--------------------------------------------------------------------------
| POST - Create Category
|--------------------------------------------------------------------------
*/

if ($method === 'POST') {

  $data = get_request_body();

  $name = trim($data['name'] ?? '');
  $description = trim($data['description'] ?? '');
  $sort_order = (int) ($data['sort_order'] ?? 0);

  if ($name === '') {

    send_json([
      'success' => false,
      'message' => 'Category name is required.'
    ], 422);
  }

  if (mb_strlen($name) > 100) {

    send_json([
      'success' => false,
      'message' => 'Category name cannot exceed 100 characters.'
    ], 422);
  }

  try {

    $stmt = db()->prepare("INSERT INTO menu_categories (business_unit_id, name, description, sort_order)VALUES (?, ?, ?, ?)");

    $stmt->execute([
      $business_unit_id,
      $name,
      $description !== '' ? $description : null,
      $sort_order
    ]);

    $category_id = (int) db()->lastInsertId();

    send_json([
      'success' => true,
      'message' => 'Menu category created successfully.',
      'data' => [
        'id' => $category_id
      ]
    ], 201);

  } catch (Throwable $e) {

    send_json([
      'success' => false,
      'message' => 'Unable to create menu category.'
    ], 500);
  }
}

/*
|--------------------------------------------------------------------------
| PATCH - Update Category
|--------------------------------------------------------------------------
*/

if ($method === 'PATCH') {

  $category_id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
  );

  if (!$category_id) {

    send_json([
      'success' => false,
      'message' => 'A valid category ID is required.'
    ], 422);
  }

  $data = get_request_body();

  $name = trim($data['name'] ?? '');
  $description = trim($data['description'] ?? '');
  $sort_order = (int) ($data['sort_order'] ?? 0);

  $status = $data['status'] ?? 'active';

  if ($name === '') {

    send_json([
      'success' => false,
      'message' => 'Category name is required.'
    ], 422);
  }

  if (!in_array($status, ['active', 'inactive'], true)) {

    send_json([
      'success' => false,
      'message' => 'Invalid category status.'
    ], 422);
  }

  try {

    $stmt = db()->prepare("UPDATE menu_categories SET name = ?, description = ?, status = ?, sort_order = ? WHERE id = ? AND business_unit_id = ?");

    $stmt->execute([
      $name,
      $description !== '' ? $description : null,
      $status,
      $sort_order,
      $category_id,
      $business_unit_id
    ]);
    $check = db()->prepare("SELECT id FROM menu_categories WHERE id = ? AND business_unit_id = ?");

    $check->execute([
      $category_id,
      $business_unit_id
    ]);

    if (!$check->fetch()) {

      send_json([
        'success' => false,
        'message' => 'Menu category not found.'
      ], 404);
    }

    send_json([
      'success' => true,
      'message' => 'Menu category updated successfully.'
    ]);

  } catch (Throwable $e) {

    send_json([
      'success' => false,
      'message' => 'Unable to update menu category.'
    ], 500);
  }
}

/*
|--------------------------------------------------------------------------
| DELETE - Deactivate Category
|--------------------------------------------------------------------------
|
| We do not physically delete the category.
|
| This preserves historical data and prevents old
| menu records from unexpectedly losing their category.
|
*/

if ($method === 'DELETE') {

  $category_id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
  );

  if (!$category_id) {

    send_json([
      'success' => false,
      'message' => 'A valid category ID is required.'
    ], 422);
  }

  try {

    $stmt = db()->prepare("UPDATE menu_categories SET status = 'inactive' WHERE id = ? AND business_unit_id = ?");

    $stmt->execute([
      $category_id,
      $business_unit_id
    ]);

    if ($stmt->rowCount() === 0) {

      send_json([
        'success' => false,
        'message' => 'Category not found or already inactive.'
      ], 404);
    }

    send_json([
      'success' => true,
      'message' => 'Menu category deactivated successfully.'
    ]);

  } catch (Throwable $e) {

    send_json([
      'success' => false,
      'message' => 'Unable to deactivate menu category.'
    ], 500);
  }
}

/*
|--------------------------------------------------------------------------
| Unsupported Method
|--------------------------------------------------------------------------
*/

send_json([
  'success' => false,
  'message' => 'Method not allowed.'
], 405);