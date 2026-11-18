<?php
session_start();
require_once 'conexao.php';

// Segurança: Se não estiver logado, volta pro login
if (!isset($_SESSION['cliente_id'])) {
    header("Location: ../login.php");
    exit;
}

// Verifica se o carrinho existe e não está vazio
if (isset($_SESSION['carrinho']) && count($_SESSION['carrinho']) > 0) {
    
    $cliente_id = $_SESSION['cliente_id'];
    $nome_cliente = $_SESSION['cliente_nome'];
    $total = 0;

    // 1. Calcula o valor total do carrinho
    foreach ($_SESSION['carrinho'] as $item) {
        $total += ($item['preco'] * $item['quantidade']);
    }

    $data_atual = date('Y-m-d H:i:s');
    $status = "Aguardando confirmação";

    // 2. Salva o Pedido Principal
    // (Usando Prepared Statements para evitar erros e injeção de SQL)
    $sql = "INSERT INTO pedidos (cliente_id, nome_cliente, valor_total, data_pedido, status) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("isdss", $cliente_id, $nome_cliente, $total, $data_atual, $status);
        
        if ($stmt->execute()) {
            // Pega o ID do pedido que acabou de ser criado
            $pedido_id = $conn->insert_id;

            // 3. Salva os itens do pedido
            $sql_item = "INSERT INTO itens_pedido (pedido_id, nome_produto, preco, quantidade) VALUES (?, ?, ?, ?)";
            $stmt_item = $conn->prepare($sql_item);

            foreach ($_SESSION['carrinho'] as $id_prod => $item) {
                $nome_prod = $item['nome'];
                $preco_prod = $item['preco'];
                $qtd = $item['quantidade'];
                
                // Bind dos parâmetros do item
                $stmt_item->bind_param("isdi", $pedido_id, $nome_prod, $preco_prod, $qtd);
                $stmt_item->execute();
            }

            // 4. Limpa o carrinho da sessão
            unset($_SESSION['carrinho']);

            // 5. Cria uma mensagem de sucesso na sessão
            $_SESSION['mensagem_sucesso'] = "Pedido realizado com sucesso! Acompanhe o status abaixo.";

            // 6. Redireciona direto para o painel
            header("Location: ../painel_clientes.php");
            exit;

        } else {
            echo "Erro ao salvar o pedido: " . $stmt->error;
        }
    } else {
        echo "Erro na preparação da query: " . $conn->error;
    }

} else {
    // Se o carrinho estiver vazio
    echo "<script>
            alert('Seu carrinho está vazio.');
            window.location.href = '../index.php';
          </script>";
    exit;
}
?>