<?php
session_start();
require_once 'php/conexao.php';

// Bloqueio de segurança
if (!isset($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit;
}

// Verifica se o carrinho tem itens E se a forma de pagamento foi enviada
if (
    isset($_SESSION['carrinho']) && count($_SESSION['carrinho']) > 0 &&
    isset($_POST['forma_pagamento'])
) {
    
    $cliente_id = $_SESSION['cliente_id'];
    $nome_cliente = $_SESSION['nome_cliente'] ?? $_SESSION['cliente_nome'] ?? 'Cliente';
    $forma_pagamento = $_POST['forma_pagamento'];   // ⬅️ NOVO
    $total = 0;

    foreach ($_SESSION['carrinho'] as $item) {
        $total += ($item['preco'] * $item['quantidade']);
    }

    $data_atual = date('Y-m-d H:i:s');
    $status = "Aguardando pagamento";  // ⬅️ NOVO texto

    // ⬇️ SQL agora inclui forma_pagamento
    $sql = "INSERT INTO pedidos (cliente_id, nome_cliente, valor_total, data_pedido, status, forma_pagamento) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        // "isdsss" = int, string, double, string, string, string
        $stmt->bind_param("isdsss", $cliente_id, $nome_cliente, $total, $data_atual, $status, $forma_pagamento);
        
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

            header("Location: sucesso.php");
            exit;
        }
    }
}
header("Location: index.php");
exit;
?>