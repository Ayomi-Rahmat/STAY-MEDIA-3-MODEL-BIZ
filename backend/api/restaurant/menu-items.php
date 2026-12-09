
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
*/

$business_unit_id = 1;

/*
|--------------------------------------------------------------------------
| GET - Retrieve Menu Items
|--------------------------------------------------------------------------
|
| Supported query parameters:
|
| ?id=1
| ?category_id=2
| ?status=active
| ?is_featured=1
|
*/

if ($method === 'GET') {

    try {

        $sql = "
            SELECT
                mi.id,
                mi.business_unit_id,
                mi.category_id,
                mc.name AS category_name,
                mi.name,
                mi.description,
                mi.price,
                mi.image_url,
                mi.status,
                mi.is_featured,
                mi.sort_order,
                mi.created_at,
                mi.updated_at
            FROM menu_items mi
            LEFT JOIN menu_categories mc
                ON mi.category_id = mc.id
                AND mc.business_unit_id = mi.business_unit_id
            WHERE mi.business_unit_id = ?
        ";

        $params = [$business_unit_id];

        /*
        |--------------------------------------------------------------------------
        | Filter By Item ID
        |--------------------------------------------------------------------------
        */

        if (isset($_GET['id'])) {

            $item_id = filter_var(
                $_GET['id'],
                FILTER_VALIDATE_INT
            );

            if (!$item_id || $item_id < 1) {

                send_json([
                    'success' => false,
                    'message' => 'A valid menu item ID is required.'
                ], 422);
            }

            $sql .= " AND mi.id = ?";
            $params[] = $item_id;
        }

        /*
        |--------------------------------------------------------------------------
        | Filter By Category
        |--------------------------------------------------------------------------
        */

        if (isset($_GET['category_id'])) {

            $category_id = filter_var(
                $_GET['category_id'],
                FILTER_VALIDATE_INT
            );

            if (!$category_id || $category_id < 1) {

                send_json([
                    'success' => false,
                    'message' => 'A valid category ID is required.'
                ], 422);
            }

            $sql .= " AND mi.category_id = ?";
            $params[] = $category_id;
        }

        /*
        |--------------------------------------------------------------------------
        | Filter By Status
        |--------------------------------------------------------------------------
        */

        if (isset($_GET['status'])) {

            $status = $_GET['status'];

            if (!in_array($status, ['active', 'inactive'], true)) {

                send_json([
                    'success' => false,
                    'message' => 'Invalid menu item status.'
                ], 422);
            }

            $sql .= " AND mi.status = ?";
            $params[] = $status;
        }

        /*
        |--------------------------------------------------------------------------
        | Filter Featured Items
        |--------------------------------------------------------------------------
        */

        if (isset($_GET['is_featured'])) {

            $is_featured = filter_var(
                $_GET['is_featured'],
                FILTER_VALIDATE_INT
            );

            if (!in_array($is_featured, [0, 1], true)) {

                send_json([
                    'success' => false,
                    'message' => 'is_featured must be 0 or 1.'
                ], 422);
            }

            $sql .= " AND mi.is_featured = ?";
            $params[] = $is_featured;
        }

        /*
        |--------------------------------------------------------------------------
        | Ordering
        |--------------------------------------------------------------------------
        */

        $sql .= " ORDER BY mi.sort_order ASC, mi.id DESC";

        $stmt = db()->prepare($sql);
        $stmt->execute($params);

        $items = $stmt->fetchAll();

        /*
        |--------------------------------------------------------------------------
        | Single Item Response
        |--------------------------------------------------------------------------
        */

        if (isset($_GET['id'])) {

            if (!$items) {

                send_json([
                    'success' => false,
                    'message' => 'Menu item not found.'
                ], 404);
            }

            send_json([
                'success' => true,
                'data' => $items[0]
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Multiple Items Response
        |--------------------------------------------------------------------------
        */

        send_json([
            'success' => true,
            'data' => $items,
            'count' => count($items)
        ]);

    } catch (Throwable $e) {

        send_json([
            'success' => false,
            'message' => 'Unable to retrieve menu items.'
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
