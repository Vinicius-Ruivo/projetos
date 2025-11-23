// Aguarda o carregamento completo do documento HTML
document.addEventListener('DOMContentLoaded', () => {
    
    // 1. ANIMAÇÃO DE ENTRADA (FADE IN)
    const mainContent = document.querySelector('main.fade-in-content');
    
    if (mainContent) {
        // Adiciona a classe que muda a opacidade de 0 para 1
        setTimeout(() => {
            mainContent.classList.add('show-content');
        }, 100); 
    }

});