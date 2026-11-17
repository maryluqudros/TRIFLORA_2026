<?php
session_start();
require_once 'conexao.php';

// Segurança
if (!isset($_SESSION['cliente_id'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cliente_id = $_SESSION['cliente_id'];
    $valor_total = $_POST['valor_total'];
    $carrinho_json = $_POST['carrinho_dados'];
    $itens = json_decode($carrinho_json, true);

    // 1. Salva o Pedido Principal
    $sql = "INSERT INTO pedidos (cliente_id, valor_total) VALUES ('$cliente_id', '$valor_total')";
    
    if (mysqli_query($conexao, $sql)) {
        // Pega o ID do pedido que acabou de ser criado
        $pedido_id = mysqli_insert_id($conexao);

        // 2. Salva os itens do pedido (um por um)
        foreach ($itens as $item) {
            $nome_prod = $item['nome'];
            $preco_prod = $item['preco'];
            $qtd = $item['quantidade'];

            $sql_item = "INSERT INTO itens_pedido (pedido_id, nome_produto, preco, quantidade) 
                         VALUES ('$pedido_id', '$nome_prod', '$preco_prod', '$qtd')";
            mysqli_query($conexao, $sql_item);
        }

        // 3. Limpa o carrinho do navegador (via JavaScript) e volta pro painel
        echo "<script>
                localStorage.removeItem('carrinhoTriflora');
                alert('Pedido realizado com sucesso!');
                window.location.href = '../painel_clientes.php';
              </script>";
    } else {
        echo "Erro ao finalizar pedido: " . mysqli_error($conexao);
    }
}
?>