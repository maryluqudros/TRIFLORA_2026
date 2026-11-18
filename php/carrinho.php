<?php
session_start();
require_once 'php/conexao.php';

// Verifica se o cliente está logado (ajuste conforme seu sistema de login)
if (!isset($_SESSION['cliente_id'])) {
    echo "<script>alert('Você precisa estar logado para finalizar!'); window.location.href='login.php';</script>";
    exit;
}

if (isset($_POST['finalizar_pedido'])) {
    $cliente_id = $_SESSION['cliente_id'];
    $nome_cliente = $_SESSION['cliente_nome']; // Supondo que você salva o nome no login
    $total = 0;

    // Calcula o total
    foreach ($_SESSION['carrinho'] as $item) {
        $total += ($item['preco'] * $item['quantidade']);
    }

    // 1. Salva o Pedido principal
    $data_atual = date('Y-m-d H:i:s');
    $status = "Aguardando confirmação";
    
    $sql_pedido = "INSERT INTO pedidos (cliente_id, nome_cliente, total, data_pedido, status) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql_pedido);
    $stmt->bind_param("isdss", $cliente_id, $nome_cliente, $total, $data_atual, $status);
    $stmt->execute();
    
    // Pega o ID do pedido que acabou de ser criado
    $pedido_id = $conn->insert_id;

    // 2. Salva os itens do pedido
    $sql_item = "INSERT INTO itens_pedido (pedido_id, produto_id, nome_produto, quantidade, preco_unitario) VALUES (?, ?, ?, ?, ?)";
    $stmt_item = $conn->prepare($sql_item);
    
    foreach ($_SESSION['carrinho'] as $id_produto => $item) {
        $stmt_item->bind_param("iisid", $pedido_id, $id_produto, $item['nome'], $item['quantidade'], $item['preco']);
        $stmt_item->execute();
    }

    // 3. Limpa o carrinho
    unset($_SESSION['carrinho']);

    echo "<script>alert('Pedido realizado com sucesso!'); window.location.href='painel_clientes.php';</script>";
}
?>
<!-- Aqui você coloca o HTML da tabela mostrando os produtos do $_SESSION['carrinho'] e o botão de Finalizar -->