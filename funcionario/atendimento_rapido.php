<?php
session_start();
require_once '../includes/session.php';
verificarSessao('funcionario');
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atendimento Rápido - Bar Blacknice</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        .card-option {
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
        }
        .card-option:hover {
            transform: translateY(-5px);
            border-color: #007bff;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .selected {
            border-color: #007bff !important;
            background-color: #e7f3ff;
        }
        .quick-btn {
            font-size: 1.5rem;
            padding: 15px;
            margin: 5px;
        }
        .mesa-status {
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include '../includes/sidebar_funcionario1.php'; ?>
            
            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <!-- Header -->
                <div class="content-header  justify-content-between text-center">
                    <h2><i class=" "></i>Atendimento Rápido</h2>
                    
                </div>
                
                <!-- Modo de Atendimento -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5>Selecione o Modo de Atendimento</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="card card-option text-center p-4" onclick="selecionarModo('mesa')" id="modo-mesa">
                                            <i class="bi bi-table display-4 text-primary mb-3"></i>
                                            <h4>Atender Mesa</h4>
                                            <p class="text-muted">Abrir pedido para uma mesa específica</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card card-option text-center p-4" onclick="selecionarModo('balcao')" id="modo-balcao">
                                            <i class="bi bi-cup display-4 text-success mb-3"></i>
                                            <h4>Balcão/Bar</h4>
                                            <p class="text-muted">Pedidos diretos no balcão</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card card-option text-center p-4" onclick="selecionarModo('takeaway')" id="modo-takeaway">
                                            <i class="bi bi-bag display-4 text-warning mb-3"></i>
                                            <h4>Para Levar</h4>
                                            <p class="text-muted">Para levar</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Seção de Mesas (aparece apenas se modo mesa selecionado) -->
                <div class="row mt-4" id="secao-mesas" style="display: none;">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Selecione uma Mesa</h5>
                            </div>
                            <div class="card-body">
                                <div class="row" id="lista-mesas">
                                    <!-- Mesas serão carregadas via AJAX -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Formulário Rápido -->
                <div class="row mt-4" id="secao-formulario" style="display: none;">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 id="titulo-formulario">Novo Pedido</h5>
                            </div>
                            <div class="card-body">
                                <form id="form-pedido-rapido">
                                    <input type="hidden" id="modo-atendimento" name="modo_atendimento">
                                    <input type="hidden" id="mesa-id" name="mesa_id">
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="cliente" class="form-label">Cliente (opcional)</label>
                                                <input type="text" class="form-control" id="cliente" placeholder="Nome do cliente">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="quantidade_pessoas" class="form-label">Quantidade de Pessoas</label>
                                                <input type="number" class="form-control" id="quantidade_pessoas" value="1" min="1">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="observacoes" class="form-label">Observações</label>
                                        <textarea class="form-control" id="observacoes" rows="2" placeholder="Observações sobre o pedido..."></textarea>
                                    </div>
                                    
                                    <div class="text-center">
                                        <button type="button" class="btn btn-primary btn-lg" onclick="criarPedidoRapido()">
                                            <i class="bi bi-check-circle me-2"></i>Criar Pedido
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Ações Rápidas -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h5>Ações Rápidas</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3 text-center">
                                        <button class="btn btn-outline-primary btn-lg quick-btn w-100" onclick="liberarMesasOcupadas()">
                                            <i class="bi bi-unlock"></i><br>
                                            <small>Liberar Mesas</small>
                                        </button>
                                    </div>
                                    <div class="col-md-3 text-center">
                                        <button class="btn btn-outline-success btn-lg quick-btn w-100" onclick="fecharContasRapido()">
                                            <i class="bi bi-cash-stack"></i><br>
                                            <small>Fechar Contas</small>
                                        </button>
                                    </div>
                                    <div class="col-md-3 text-center">
                                        <a href="clientes/registrar.php" class="btn btn-outline-warning btn-lg quick-btn w-100">
                                            <i class="bi bi-person-plus"></i><br>
                                            <small>Cliente Novo</small>
                                        </a>
                                    </div>
                                    <div class="col-md-3 text-center">
                                        <a href="pedidos/index.php" class="btn btn-outline-danger btn-lg quick-btn w-100">
                                            <i class="bi bi-list-check"></i><br>
                                            <small>Ver Pedidos</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    
    <!-- Modal de Sucesso -->
    <div class="modal fade" id="sucessoModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Sucesso!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <i class="bi bi-check-circle display-1 text-success"></i>
                        <h4 class="mt-3" id="mensagem-sucesso"></h4>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <a href="#" class="btn btn-primary" id="btn-redirecionar">Ir para o Pedido</a>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        let modoSelecionado = null;
        let mesaSelecionada = null;
        
        function selecionarModo(modo) {
            modoSelecionado = modo;
            
            // Remover seleção anterior
            document.querySelectorAll('.card-option').forEach(card => {
                card.classList.remove('selected');
            });
            
            // Adicionar seleção atual
            document.getElementById('modo-' + modo).classList.add('selected');
            document.getElementById('modo-atendimento').value = modo;
            
            // Mostrar/ocultar seções
            if (modo === 'mesa') {
                document.getElementById('secao-mesas').style.display = 'block';
                document.getElementById('secao-formulario').style.display = 'none';
                carregarMesasDisponiveis();
            } else {
                document.getElementById('secao-mesas').style.display = 'none';
                document.getElementById('secao-formulario').style.display = 'block';
                document.getElementById('titulo-formulario').textContent = 
                    modo === 'balcao' ? 'Novo Pedido - Balcão' : 'Novo Pedido - Takeaway';
            }
        }
        
        function carregarMesasDisponiveis() {
            fetch('api/get_mesas_disponiveis.php')
                .then(response => response.text())
                .then(data => {
                    document.getElementById('lista-mesas').innerHTML = data;
                });
        }
        
        function selecionarMesa(mesaId, numero, status) {
            mesaSelecionada = mesaId;
            
            // Remover seleção anterior
            document.querySelectorAll('.mesa-card').forEach(card => {
                card.classList.remove('selected');
            });
            
            // Adicionar seleção atual
            document.getElementById('mesa-' + mesaId).classList.add('selected');
            document.getElementById('mesa-id').value = mesaId;
            
            // Mostrar formulário
            document.getElementById('secao-formulario').style.display = 'block';
            document.getElementById('titulo-formulario').textContent = 'Novo Pedido - Mesa ' + numero;
        }
        
        function criarPedidoRapido() {
            const dados = {
                modo_atendimento: modoSelecionado,
                mesa_id: mesaSelecionada,
                cliente: document.getElementById('cliente').value,
                quantidade_pessoas: document.getElementById('quantidade_pessoas').value,
                observacoes: document.getElementById('observacoes').value
            };
            
            fetch('../c', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(dados)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('mensagem-sucesso').textContent = data.message;
                    document.getElementById('btn-redirecionar').href = 'pedidos/editar.php?id=' + data.pedido_id;
                    const modal = new bootstrap.Modal(document.getElementById('sucessoModal'));
                    modal.show();
                    
                    // Limpar formulário
                    document.getElementById('form-pedido-rapido').reset();
                    mesaSelecionada = null;
                    modoSelecionado = null;
                    
                    // Atualizar lista de mesas
                    if (modoSelecionado === 'mesa') {
                        carregarMesasDisponiveis();
                    }
                } else {
                    alert('Erro: ' + data.message);
                }
            });
        }
        
        function liberarMesasOcupadas() {
            if (confirm('Deseja liberar TODAS as mesas ocupadas?')) {
                fetch('api/liberar_todas_mesas.php')
                    .then(response => response.json())
                    .then(data => {
                        alert(data.message);
                        if (modoSelecionado === 'mesa') {
                            carregarMesasDisponiveis();
                        }
                    });
            }
        }
        
        function fecharContasRapido() {
            window.location.href = 'dashboard.php#fecharContaModal';
        }
    </script>
</body>
</html>