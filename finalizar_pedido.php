<?php
session_start();
require_once 'php/conexao.php';

if (!isset($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit;
}

$formas_validas = ['Pix', 'Cartão de Crédito', 'Cartão de Débito', 'Boleto'];

if (
    empty($_SESSION['carrinho']) ||
    empty($_POST['forma_pagamento']) ||
    !in_array($_POST['forma_pagamento'], $formas_validas, true)
) {
    header("Location: pagamento.php");
    exit;
}

$cliente_id = (int) $_SESSION['cliente_id'];
$forma_pagamento = $_POST['forma_pagamento'];
$total = 0.0;

foreach ($_SESSION['carrinho'] as $item) {
    $total += ((float) $item['preco'] * (int) $item['quantidade']);
}

$data_atual = date('Y-m-d H:i:s');
$status = "Aguardando pagamento";

try {
    $sql = "INSERT INTO pedidos (cliente_id, valor_total, data_pedido, status, forma_pagamento)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("idsss", $cliente_id, $total, $data_atual, $status, $forma_pagamento);

    if (!$stmt->execute()) {
        throw new mysqli_sql_exception($stmt->error);
    }

    $pedido_id = (int) $conn->insert_id;

    $sql_item = "INSERT INTO itens_pedido (pedido_id, nome_produto, preco, quantidade) VALUES (?, ?, ?, ?)";
    $stmt_item = $conn->prepare($sql_item);

    foreach ($_SESSION['carrinho'] as $item) {
        $nome_prod = $item['nome'];
        $preco_prod = (float) $item['preco'];
        $qtd = (int) $item['quantidade'];

        $stmt_item->bind_param("isdi", $pedido_id, $nome_prod, $preco_prod, $qtd);
        $stmt_item->execute();
    }

    unset($_SESSION['carrinho']);

    header("Location: sucesso.php");
    exit;
} catch (mysqli_sql_exception $e) {
    header("Location: pagamento.php?erro=pedido");
    exit;
}
