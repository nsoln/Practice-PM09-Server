<?php

class BasketController
{

    public static function addItemBasket($conn)
    {
        header('Content-Type: application/json');

        $body = json_decode(file_get_contents("php://input"), true);
        $medicineId = $body['productId'] ?? null; 
        $customerId = $body['user'] ?? null; 
        $quantity = $body['quantity'] ?? null; 

        if (!$medicineId || !$customerId ) {
            http_response_code(400);
            echo json_encode([
                "message" => "Missing fields (medicineId, medicineId)"
                ]);
            return;
        } 
       $result = pg_query_params(
            $conn,
            "INSERT INTO baskets (customer_id, medicine_id, quantity)
            VALUES ($1, $2, $3)
            RETURNING customer_id, medicine_id, quantity",
            [$customerId, $medicineId, $quantity]
        );

        if (!$result) {
            http_response_code(500);
            echo json_encode(["message" => "Database error: " . pg_last_error($conn)]);
            return;
        }

        $basketItem = pg_fetch_assoc($result);
        http_response_code(200);
        echo json_encode([
            "item" => $basketItem
        ]);
    }

    public static function getItemsBasket($conn)
    {
        header("Access-Control-Allow-Origin: *");
        $customerId = $_GET['customerId'];
        $result = pg_query_params(
            $conn,
            "SELECT  medicine_id, name, price, img_path, baskets.quantity FROM baskets LEFT JOIN medicines ON baskets.medicine_id = medicines.id WHERE customer_id = $1",
            [$customerId]
        );
        if (!$result) {
        http_response_code(500);
        echo json_encode(["error" => "SQL Error: " . pg_last_error($conn)]);
        return;
    }

        $itemsBasket = pg_fetch_all($result) ?: [];

        header('Content-Type: application/json');
        echo json_encode($itemsBasket);
    }
    

}