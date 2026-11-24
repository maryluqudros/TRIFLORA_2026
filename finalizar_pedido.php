<?php
session_start();
require_once 'php/conexao.php';

// Bloqueio de segurança
if (!isset($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_SESSION['carrinho']) && count($_SESSION['carrinho']) > 0) {
    
    $cliente_id = $_SESSION['cliente_id'];
    $nome_cliente = $_SESSION['nome_cliente'] ?? $_SESSION['cliente_nome'] ?? 'Cliente';
    $total = 0;

    foreach ($_SESSION['carrinho'] as $item) {
        $total += ($item['preco'] * $item['quantidade']);
    }

    $data_atual = date('Y-m-d H:i:s');
    $status = "Aguardando confirmação";

    $sql = "INSERT INTO pedidos (cliente_id, nome_cliente, valor_total, data_pedido, status) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("isdss", $cliente_id, $nome_cliente, $total, $data_atual, $status);
        
        if ($stmt->execute()) {
            $pedido_id = $conn->insert_id;

            $sql_item = "INSERT INTO itens_pedido (pedido_id, nome_produto, preco, quantidade) VALUES (?, ?, ?, ?)";
            $stmt_item = $conn->prepare($sql_item);

            foreach ($_SESSION['carrinho'] as $id_prod => $item) {
                $nome_prod = $item['nome'];
                $preco_prod = $item['preco'];
                $qtd = $item['quantidade'];
                
                $stmt_item->bind_param("isdi", $pedido_id, $nome_prod, $preco_prod, $qtd);
                $stmt_item->execute();
            }

            unset($_SESSION['carrinho']);

            // Redireciona para a tela de SUCESSO
            header("Location: sucesso.php");
            exit;
        }
    }
}
header("Location: index.php");
exit;
?>