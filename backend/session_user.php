<?php
session_start();

if (!isset($_SESSION['User_ID'])) {
    echo json_encode(["logged_in" => false]);
    exit;
}

echo json_encode([
    "logged_in" => true,
    "user" => [
        "User_ID" => $_SESSION['User_ID'],
        "Nama" => $_SESSION['nama'],
        "Email" => $_SESSION['email'] ?? '',
        "Role" => $_SESSION['role']
    ]
]);
