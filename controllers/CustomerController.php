<?php

class CustomerController
{
    public static function getCustomers($conn)
    {
        $result = pg_query(
            $conn,
            "SELECT first_name, last_name, phone_number, email FROM customers"
        );

        $customers = pg_fetch_all($result) ?: [];
        header('Content-Type: application/json');
        echo json_encode($customers);
    }

}
