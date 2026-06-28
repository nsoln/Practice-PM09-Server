<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthController
{
    public static function registerCustomer($conn)
    {
        header('Content-Type: application/json');

        $body = json_decode(file_get_contents("php://input"), true);
        
        $first_name = $body['first_name'] ?? null;
        $last_name  = $body['last_name'] ?? null;
        $phone_number = $body['phone_number'] ?? null;
        $email = $body['email'] ?? null;
        $password = $body['password'] ?? null;
        $hash = password_hash($password, PASSWORD_DEFAULT);

        if (!$first_name || !$last_name || !$phone_number || !$email || !$password) {
            http_response_code(400);
            echo json_encode([
                "message" => "Missing fields (first_name, last_name, phone_number, and email are required)"
            ]);
            return;
        }

        $result = pg_query_params(
            $conn,
            "INSERT INTO customers (first_name, last_name, phone_number, email, password_hash)
             VALUES ($1, $2, $3, $4, $5)
             RETURNING id, first_name, last_name, phone_number, email",
            [$first_name, $last_name, $phone_number, $email, $hash]
        );

        if (!$result) {
            http_response_code(500);
            echo json_encode(["message" => "Database error: " . pg_last_error($conn)]);
            return;
        }

        $customer = pg_fetch_assoc($result);

        http_response_code(201);
        echo json_encode($customer);
    }
     public static function loginCustomer($conn)
     {
         header('Content-Type: application/json');

        $body = json_decode(file_get_contents("php://input"), true);
        
        $email = $body['email'] ?? null;
        $password = $body['password'] ?? null;

        if (!$email || !$password) {
            http_response_code(400);
            echo json_encode([
                "message" => "Missing fields (first_name, last_name, phone_number, and email are required)"
            ]);
            return;
        }
         $result = pg_query_params(
            $conn,
            "SELECT password_hash, id FROM customers WHERE email=$1",
            [$email]
        ); 
        $row = pg_fetch_assoc($result);
        $hash = $row['password_hash'];
        $id = $row['id'];
        $jwtSecret = "j4wyr429hdnti34oho4rjo3hr8o3y3o4fi3g0ohjo3hfi34mro3";
        if (password_verify($password, $hash)) {
        $token = JWT::encode(
        ['userId' => $id],
        $jwtSecret,
        'HS256'
        );
        setcookie(
            'token', 
            $token, 
        [
            "expires" => time() + 7 * 24 * 60 * 60,
            "path" => "/",
            "httponly" => true,
            "samesite" => "Lax"
        ]);
        echo json_encode(['Message' => 'Login sucsesful']);
        } else {
            http_response_code(401);
            echo json_encode(['Erro' => 'Invalid credentials']);
        }
     }
     public static function logoutCustomer($conn)
     {
        setcookie(
            "token",
            "",
            [
                "expires" => time() - 3600,
                "path" => "/",
                "httponly" => true,
                "samesite" => "Lax"
            ]
        );

        http_response_code(200);
        echo json_encode([
            "message" => "Logged out"
        ]);
     }
     public static function getMe($conn)
     {
        if (!isset($_COOKIE['token'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Not authenticated']);
            return;
        }

        try {
            $jwtSecret = "j4wyr429hdnti34oho4rjo3hr8o3y3o4fi3g0ohjo3hfi34mro3";
            $payload = JWT::decode(
                $_COOKIE['token'],
                new Key($jwtSecret, 'HS256')
            );

        $id = $payload->userId;
        error_log("----------------------------------");
        error_log($id);
        $result = pg_query_params(
             $conn,
            'SELECT customers.id, first_name,last_name, email, phone_number, type AS role FROM (customers LEFT JOIN roles ON customers.role_id = roles.id) WHERE customers.id = $1',
            [$id]
        );

        $user = pg_fetch_assoc($result);

        if (!$user) {
            http_response_code(404);
            echo json_encode(['error' => 'User not found']);
            return;
        }

        echo json_encode($user, JSON_UNESCAPED_UNICODE);

        } catch (Exception $e) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid token']);
        }
     }
}
