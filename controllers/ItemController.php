<?php

class ItemController
{

    public static function getItems($conn)
    {
        $result = pg_query(
            $conn,
            "SELECT id, name, price, quantity, img_path FROM medicines"
        );

        $items = pg_fetch_all($result) ?: [];

        header('Content-Type: application/json');
        echo json_encode($items);
    }

    public static function createItem($conn)
    {
         header('Content-Type: application/json');
         error_log(print_r($_POST, true));
         error_log(print_r($_FILES, true));
         error_log(__DIR__); 
         error_log ($_SERVER['DOCUMENT_ROOT']);
         error_log("-------------");
         $img_path ='uploads/' . $_FILES['img']['name'];
        error_log($img_path);
         move_uploaded_file(
        $_FILES['img']['tmp_name'],
        $img_path
        );
        
        
        $name = $_POST['name'] ?? null;
        $price = $_POST['price'] ?? null;
        $quantity = $_POST['quantity'] ?? null;
        $result = pg_query_params(
            $conn,
            "INSERT INTO medicines (name, price, quantity, img_path)
             VALUES ($1, $2, $3, $4)
             RETURNING id, name, price, quantity, img_path", 
            [$name, $price, $quantity, $img_path]
        );

        if (!$result) {
            http_response_code(500);
            echo json_encode(["message" => "Database error: " . pg_last_error($conn)]);
            return;
        }

        $item = pg_fetch_assoc($result);

        http_response_code(201);
       echo json_encode($item); 
    }
}