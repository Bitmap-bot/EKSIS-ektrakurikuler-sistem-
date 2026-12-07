<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'db_ekstrakurikuler';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    http_response_code(500);
    die('Koneksi database gagal');
}

$conn->set_charset('utf8mb4');