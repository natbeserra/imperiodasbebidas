<?php 
// remover.php
session_start();
if (isset($_GET['id'])) {
    $id_produto = $_GET['id'];
    unset($_SESSION['cart'][$id_produto]);
}
header('Location: carrinho.php');
exit();
?>