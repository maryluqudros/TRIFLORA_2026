<?php

// Conectando ao banco de dados triflora_db
$conexao = mysqli_connect(
    "localhost",
    "root",
    "root",
    "triflora"
);

// Verificando se deu erro na conexão
if (!$conexao) {
    die("Falha na conexão: " . mysqli_connect_error());
}
$conn = $conexao; // Cria um apelido para a variável funcionar nos dois arquivos

?>

