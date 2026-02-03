<?php
// Este arquivo define o layout base para todas as páginas
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit();
}

$tipo_usuario = $_SESSION['usuario_tipo'];
$nome_usuario = $_SESSION['usuario_nome'];
$ambiente = ($tipo_usuario == 'admin') ? 'Painel Administrativo' : 'Painel do Funcionário';
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo ?? 'Bar Blacknice'; ?></title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/bootstrap/icons/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
        }
        
        /* Top Bar */
        .top-bar {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            height: 70px;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo {
            height: 40px;
            width: auto;
        }
        
        .bar-name {
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .ambiente-badge {
            background: rgba(255,255,255,0.2);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        
        .user-name {
            font-weight: 500;
        }
        
        /* Container Principal */
        .main-container {
            display: flex;
            margin-top: 70px; /* Altura da top bar */
            min-height: calc(100vh - 120px); /* Altura total menos top bar e footer */
        }
        
        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #1e293b;
            color: white;
            position: fixed;
            left: 0;
            top: 70px; /* Começa depois da top bar */
            bottom: 50px; /* Para antes do footer */
            overflow-y: auto;
            padding: 20px 0;
            transition: transform 0.3s ease;
            z-index: 999;
        }
        
        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }
        
        .sidebar-menu {
            list-style: none;
        }
        
        .sidebar-menu li {
            margin-bottom: 5px;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 4px solid transparent;
        }
        
        .sidebar-menu a:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: #3b82f6;
        }
        
        .sidebar-menu a.active {
            background: rgba(59, 130, 246, 0.2);
            color: white;
            border-left-color: #3b82f6;
        }
        
        .sidebar-menu .icon {
            margin-right: 10px;
            font-size: 1.2rem;
        }
        
        /* Conteúdo Principal */
        .content-area {
            flex: 1;
            margin-left: 250px; /* Largura do sidebar */
            padding: 20px;
            background: #f5f7fa;
            min-height: calc(100vh - 120px);
        }
        
        .content-header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .content-body {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            min-height: 500px;
        }
        
        /* Footer */
        .footer {
            background: #1e293b;
            color: white;
            padding: 15px;
            text-align: center;
           
            bottom: 0;
            left: 0;
            right: 0;
            height: 50px;
            z-index: 1000;
        }
        
        /* Responsividade */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.open {
                transform: translateX(0);
            }
            
            .content-area {
                margin-left: 0;
            }
            
            .top-bar {
                padding: 15px;
            }
            
            .bar-name {
                font-size: 1.2rem;
            }
            
            .ambiente-badge {
                display: none;
            }
        }
        
        /* Utilitários */
        .hidden {
            display: none;
        }
        
        .loading {
            text-align: center;
            padding: 50px;
            color: #666;
        }
        
        /* Cards */
        .card-custom {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .card-custom:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="logo-container">
            <img src="../assets/img/logo.png" alt="Bar Blacknice" class="logo">
            <div class="bar-name">Bar Blacknice</div>
        </div>
        
        <div class="user-info">
            <span class="ambiente-badge"><?php echo $ambiente; ?></span>
            <span class="user-name"><?php echo htmlspecialchars($nome_usuario); ?></span>
            <a href="../logout.php" class="btn btn-sm btn-outline-light">Sair</a>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h5>Menu Principal</h5>
        </div>
        
        <ul class="sidebar-menu">
            <?php if ($tipo_usuario == 'admin'): ?>
                <!-- Menu Admin -->
                <li><a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                    <span class="icon">📊</span> Dashboard
                </a></li>
                
                <li><a href="funcionarios/index.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'funcionarios') !== false ? 'active' : ''; ?>">
                    <span class="icon">👥</span> Funcionários
                </a></li>
                
                <li><a href="bebidas/index.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'bebidas') !== false ? 'active' : ''; ?>">
                    <span class="icon">🍺</span> Bebidas
                </a></li>
                
                <li><a href="stock/index.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'stock') !== false ? 'active' : ''; ?>">
                    <span class="icon">📦</span> Stock
                </a></li>
                
                <li><a href="relatorios/index.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'relatorios') !== false ? 'active' : ''; ?>">
                    <span class="icon">📋</span> Relatórios
                </a></li>
                
            <?php else: ?>
                <!-- Menu Funcionário -->
                <li><a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                    <span class="icon">📊</span> Dashboard
                </a></li>
                
                <li><a href="clientes/registrar.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'registrar.php' ? 'active' : ''; ?>">
                    <span class="icon">👤</span> Registrar Cliente
                </a></li>
                
                <li><a href="bebidas/catalogo.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'catalogo.php' ? 'active' : ''; ?>">
                    <span class="icon">🍷</span> Catálogo Bebidas
                </a></li>
                
                <li><a href="pedidos/index.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'pedidos') !== false ? 'active' : ''; ?>">
                    <span class="icon">🛒</span> Pedidos
                </a></li>
                
                <li><a href="mesas/index.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'mesas') !== false ? 'active' : ''; ?>">
                    <span class="icon">🍽️</span> Mesas
                </a></li>
                
                <li><a href="mesas/reservar.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'reservar.php' ? 'active' : ''; ?>">
                    <span class="icon">📅</span> Reservar Mesa
                </a></li>
            <?php endif; ?>
        </ul>
    </div>
    
    <!-- Conteúdo Principal -->
    <div class="main-container">
        <div class="content-area">
            <div class="content-header">
                <h2><?php echo $titulo_pagina ?? 'Bem-vindo'; ?></h2>
                <p class="text-muted mb-0"><?php echo $subtitulo ?? ''; ?></p>
            </div>
            
            <div class="content-body" id="main-content">
                <!-- O conteúdo específico de cada página será carregado aqui -->
                <?php 
                // Este conteúdo será preenchido por cada página
                if (isset($conteudo)) {
                    echo $conteudo;
                } else {
                    echo '<div class="loading">Carregando conteúdo...</div>';
                }
                ?>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <span>© <?php echo date('Y'); ?> Bar Blacknice - 
            <span id="dataAtual"><?php echo date('d/m/Y'); ?></span></span>
        </div>
    </footer>
    
    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        // Atualizar data no footer
        function atualizarData() {
            const data = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            };
            document.getElementById('dataAtual').textContent = 
                data.toLocaleDateString('pt-PT', options);
        }
        atualizarData();
        
        // Navegação via AJAX (opcional - para carregar conteúdo sem recarregar a página)
        document.addEventListener('DOMContentLoaded', function() {
            const menuLinks = document.querySelectorAll('.sidebar-menu a');
            
            menuLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    // Se for um link externo ou não tiver href, não faz nada
                    if (!this.href || this.target === '_blank') return;
                    
                    // Remove classe active de todos os links
                    menuLinks.forEach(l => l.classList.remove('active'));
                    // Adiciona classe active ao link clicado
                    this.classList.add('active');
                    
                    // Atualiza título da página
                    document.title = this.textContent.trim() + ' - Bar Blacknice';
                    
                    // Aqui você pode implementar carregamento via AJAX se quiser
                    // Por enquanto, deixamos o comportamento normal do link
                });
            });
        });
        
        // Menu responsivo para mobile
        if (window.innerWidth <= 768) {
            const sidebar = document.querySelector('.sidebar');
            const contentArea = document.querySelector('.content-area');
            
            // Botão para abrir/fechar menu (poderia ser adicionado na top bar)
            const menuToggle = document.createElement('button');
            menuToggle.innerHTML = '☰';
            menuToggle.className = 'btn btn-light btn-sm me-2';
            menuToggle.style.position = 'fixed';
            menuToggle.style.top = '80px';
            menuToggle.style.left = '10px';
            menuToggle.style.zIndex = '1001';
            document.body.appendChild(menuToggle);
            
            menuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('open');
            });
            
            // Fecha menu ao clicar fora (em conteúdo)
            contentArea.addEventListener('click', function() {
                if (sidebar.classList.contains('open')) {
                    sidebar.classList.remove('open');
                }
            });
        }
    </script>
</body>
</html>