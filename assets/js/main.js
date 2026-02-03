// Funções gerais do sistema
document.addEventListener('DOMContentLoaded', function() {
    // Atualizar data e hora
    function atualizarDataHora() {
        const agora = new Date();
        const options = { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        };
        
        const elementosData = document.querySelectorAll('.data-hora-atual');
        elementosData.forEach(elemento => {
            elemento.textContent = agora.toLocaleDateString('pt-PT', options);
        });
    }
    
    atualizarDataHora();
    setInterval(atualizarDataHora, 1000);
    
    // Confirmar exclusões
    document.querySelectorAll('.btn-excluir').forEach(botao => {
        botao.addEventListener('click', function(e) {
            if (!confirm('Tem certeza que deseja excluir este item?')) {
                e.preventDefault();
            }
        });
    });
    
    // Validação de formulários
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            const inputsObrigatorios = form.querySelectorAll('[required]');
            let valido = true;
            
            inputsObrigatorios.forEach(input => {
                if (!input.value.trim()) {
                    input.classList.add('is-invalid');
                    valido = false;
                } else {
                    input.classList.remove('is-invalid');
                }
            });
            
            if (!valido) {
                e.preventDefault();
                alert('Por favor, preencha todos os campos obrigatórios.');
            }
        });
    });
    
    // Tooltips do Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

// Função para gerar QR Code
function gerarQRCode(texto, elementoId) {
    const qrCodeUrl = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(texto)}`;
    document.getElementById(elementoId).innerHTML = `<img src="${qrCodeUrl}" alt="QR Code">`;
}

// Função para exportar dados
function exportarParaExcel(tabelaId, nomeArquivo) {
    const tabela = document.getElementById(tabelaId);
    const html = tabela.outerHTML;
    
    const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `${nomeArquivo}.xls`;
    a.click();
    URL.revokeObjectURL(url);
}

// Notificações
function mostrarNotificacao(mensagem, tipo = 'info') {
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${tipo} border-0`;
    toast.setAttribute('role', 'alert');
    toast.setAttribute('aria-live', 'assertive');
    toast.setAttribute('aria-atomic', 'true');
    
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${mensagem}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    document.querySelector('.toast-container').appendChild(toast);
    new bootstrap.Toast(toast).show();
}