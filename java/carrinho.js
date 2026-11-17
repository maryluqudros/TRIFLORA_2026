// Pega o carrinho do navegador ou cria um vazio
let carrinho = JSON.parse(localStorage.getItem('carrinhoTriflora')) || [];

// Função chamada quando clica em "Adicionar" no index.php
function adicionarAoCarrinho(nome, preco) {
    // Verifica se o produto já está no carrinho
    let itemExistente = carrinho.find(item => item.nome === nome);
    
    if (itemExistente) {
        itemExistente.quantidade += 1;
    } else {
        carrinho.push({ nome: nome, preco: preco, quantidade: 1 });
    }
    
    // Salva de volta no navegador
    localStorage.setItem('carrinhoTriflora', JSON.stringify(carrinho));
    
    // Atualiza o contador no topo do site
    atualizarContadorCarrinho();
    
    alert(nome + " foi adicionado ao carrinho!");
}

// Atualiza o numerozinho rosa no topo do site
function atualizarContadorCarrinho() {
    let totalItens = carrinho.reduce((total, item) => total + item.quantidade, 0);
    let contador = document.querySelector('.cart-count');
    if (contador) {
        contador.innerText = totalItens;
    }
}

// Executa ao carregar a página para mostrar quantos itens tem
document.addEventListener('DOMContentLoaded', atualizarContadorCarrinho);