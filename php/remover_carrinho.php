<?php
session_start();

$id = $_GET['id'] ?? '';

if ($id !== '' && isset($_SESSION['carrinho'][$id])) {
    unset($_SESSION['carrinho'][$id]);
}

header("Location: ../painel_clientes.php");
exit;
