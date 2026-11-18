// Agora o carrinho é 100% PHP (sessão).
// Este arquivo só serve para abrir/fechar o modal.

function toggleCart() {
    document.getElementById('cart-modal').classList.toggle('open');
}

// Fecha o modal ao clicar fora dele
document.addEventListener('click', function (e) {
    const modal = document.getElementById('cart-modal');
    const cartBtn = document.querySelector('.cart-btn');
    if (!modal || !cartBtn) return;

    if (modal.classList.contains('open')
        && !modal.contains(e.target)
        && !cartBtn.contains(e.target)) {
        modal.classList.remove('open');
    }
});