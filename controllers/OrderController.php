<?php

class OrderController
{
    public static function addOrder($conn)
    {
        header('Content-Type: application/json');

        $body = json_decode(file_get_contents("php://input"), true);
        $customerId = $body['user'] ?? null; 
        $address = $body['address'] ?? null; 

        if (!$customerId || !$address) {
            http_response_code(400);
            echo json_encode([
                "message" => "Missing fields (customerId, address)"
                ]);
            return;
        } 
       $result = pg_query_params(
            $conn,
            "INSERT INTO orders (customer_id, address)
            VALUES ($1, $2)
            RETURNING id",
            [$customerId, $address] 
        );

        if (!$result) {
            http_response_code(500);
            echo json_encode(["message" => "Database error: " . pg_last_error($conn)]);
            return;
        }

        $orderItem = pg_fetch_assoc($result);
        $orderId = $orderItem["id"];

        $result = pg_query_params(
            $conn,
            "SELECT medicine_id, quantity FROM baskets WHERE customer_id=$1",
            [$customerId] 
        );

        if (!$result) {
            http_response_code(500);
            echo json_encode(["message" => "Database error: " . pg_last_error($conn)]);
            return;
        }
        $medicines = pg_fetch_all($result);
        foreach ($medicines as $medicine) {
            $result= pg_query_params(
                $conn,
                "INSERT INTO order_medicines (order_id, medicine_id, quantity)
                VALUES ($1, $2, $3)",
                [
                    $orderId,
                    $medicine['medicine_id'],
                    $medicine['quantity']
                ]
            );
            if (!$result) {
            http_response_code(500);
            echo json_encode(["message" => "Database error: " . pg_last_error($conn)]);
            return;
            }   
        }
        $result = pg_query_params(
            $conn,
            "DELETE FROM baskets WHERE customer_id=$1",
            [$customerId] 
        );
        if (!$result) {
            http_response_code(500);
            echo json_encode(["message" => "Database error: " . pg_last_error($conn)]);
            return;
        }

        http_response_code(201);
        echo json_encode([
            "item" => $orderItem
        ]);
    }

}