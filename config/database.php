<?php

$host = "localhost";
$port = "5432";
$dbname = "pharmacy"; 
$user = "pharmacyuser";
$password = "pharmacypassword";

$conn = pg_connect(
"host=$host port=$port dbname=$dbname user=$user password=$password"
);

if (!$conn) {
http_response_code(500);
die("Database connection failed");
}


