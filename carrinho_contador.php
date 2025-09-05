<?php
session_start();
require_once 'auth.php';
requireClient();

$total_itens = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total_itens += $item['quantidade'];
    }
}

header('Content-Type: application/json');
echo json_encode(['total_itens' => $total_itens]);
?>