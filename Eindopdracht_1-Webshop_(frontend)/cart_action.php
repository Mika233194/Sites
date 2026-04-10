<?php
session_start();
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$id = $data['id'] ?? null;
$action = $data['action'] ?? null;

if (!$id && $action !== "get") {
    echo json_encode($_SESSION['cart']);
    exit;
}

switch ($action) {

    case "add":
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty']++;
        } else {
            $_SESSION['cart'][$id] = [
                "name" => $data['name'],
                "price" => (float)$data['price'],
                "qty" => 1
            ];
        }
        break;

    case "plus":
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty']++;
        }
        break;

    case "minus":
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty']--;
            if ($_SESSION['cart'][$id]['qty'] <= 0) {
                unset($_SESSION['cart'][$id]);
            }
        }
        break;

    case "delete":
        unset($_SESSION['cart'][$id]);
        break;

    case "get":
        break;
}

echo json_encode($_SESSION['cart']);