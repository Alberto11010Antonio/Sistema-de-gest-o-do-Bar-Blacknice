<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('admin');

require_once '../../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Estatísticas
$query = "SELECT COUNT(*) as total FROM bebidas";
$stmt = $db->prepare($query);
$stmt->execute();
$total_bebidas = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$query = "SELECT SUM(stock) as total_stock FROM bebidas";
$stmt = $db->prepare($query);
$stmt->execute();
$total_stock = $stmt->fetch(PDO::FETCH_ASSOC)['total_stock'];

$query = "SELECT COUNT(*) as total FROM pedidos WHERE DATE(data_pedido) = CURDATE()";
$stmt = $db->prepare($query);
$stmt->execute();
$pedidos_hoje = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$query = "SELECT SUM(total) as total FROM pedidos WHERE MONTH(data_pedido) = MONTH(CURDATE())";
$stmt = $db->prepare($query);
$stmt->execute();
$receita_mes = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios - Bar Blacknice</title>
    <link rel="stylesheet" href="../../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .sidebar {
            background: #1e3a8a;
            min-height: 100vh;
            color: white;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            border-radius: 5px;
            margin: 5px 0;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #3b82f6;
        }
        .content-header {
            background: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }
        .report-card {
            transition: transform 0.3s;
        }
        .report-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include '../../includes/sidebar_admin.php'; ?>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <!-- Header -->
                <div class="content-header d-flex justify-content-between align-items-center py-3">
                    <h2>Relatórios</h2>
                    <div>
                        <span class="me-3"><?php echo $_SESSION['usuario_nome']; ?></span>
                        <a href="../../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                    </div>
                </div>

                <!-- Cards de Estatísticas -->
                <div class="row mt-4">
                    <div class="col-md-3 mb-4">
                        <div class="card report-card bg-primary text-white">
                            <div class="card-body">
                                <h5 class="card-title">Total Bebidas</h5>
                                <h2><?php echo $total_bebidas; ?></h2>
                                <p class="card-text">Produtos registrados</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card report-card bg-success text-white">
                            <div class="card-body">
                                <h5 class="card-title">Total Stock</h5>
                                <h2><?php echo $total_stock ?: '0'; ?></h2>
                                <p class="card-text">Unidades em stock</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card report-card bg-warning text-dark">
                            <div class="card-body">
                                <h5 class="card-title">Pedidos Hoje</h5>
                                <h2><?php echo $pedidos_hoje; ?></h2>
                                <p class="card-text">Realizados hoje</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card report-card bg-info text-white">
                            <div class="card-body">
                                <h5 class="card-title">Receita Mês</h5>
                                <h2><?php echo number_format($receita_mes ?: 0, 2, ',', '.'); ?>kz</h2>
                                <p class="card-text">Este mês</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Opções de Relatório -->
                <div class="row mt-4">
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <h5 class="card-title">Relatório de Bebidas</h5>
                                <p class="card-text">Lista completa de bebidas em stock</p>
                                <div class="mt-3">
                                    <a href="pdf.php?tipo=bebidas" class="btn btn-danger">Gerar PDF</a>
                                    <a href="excel.php?tipo=bebidas" class="btn btn-success">Gerar Excel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <h5 class="card-title">Relatório de Pedidos</h5>
                                <p class="card-text">Pedidos por período</p>
                                <div class="mt-3">
                                    <a href="pdf.php?tipo=pedidos" class="btn btn-danger">Gerar PDF</a>
                                    <a href="excel.php?tipo=pedidos" class="btn btn-success">Gerar Excel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <h5 class="card-title">Relatório Financeiro</h5>
                                <p class="card-text">Receitas e despesas</p>
                                <div class="mt-3">
                                    <a href="pdf.php?tipo=financeiro" class="btn btn-danger">Gerar PDF</a>
                                    <a href="excel.php?tipo=financeiro" class="btn btn-success">Gerar Excel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- QR Code Generator -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Gerador de Código QR</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="qrTexto" class="form-label">Texto para QR Code</label>
                                            <input type="text" class="form-control" id="qrTexto" 
                                                   value="Bar Blacknice - Sistema de Gestão">
                                        </div>
                                        <button class="btn btn-primary" onclick="gerarQRCodePersonalizado()">
                                            Gerar QR Code
                                        </button>
                                    </div>
                                    <div class="col-md-6 text-center">
                                        <div id="qrCodeContainer" class="mt-3">
                                            <!-- QR Code será gerado aqui -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer mt-auto py-3 bg-light " style="margin-left: 25%; width: 75%;">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 text-center">
                    <span class="text-muted">© <?php echo date('Y'); ?> Bar Blacknice - 
                    <span id="dataAtual"><?php echo date('d/m/Y'); ?></span></span>
                </div>
            </div>
        </div>
    </footer>

    <script src="../../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js"></script>
    <script>
        function gerarQRCodePersonalizado() {
            const texto = document.getElementById('qrTexto').value;
            const qrCodeUrl = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${encodeURIComponent(texto)}`;
            document.getElementById('qrCodeContainer').innerHTML = 
                `<img src="${qrCodeUrl}" alt="QR Code" class="img-fluid">`;
        }
        
        // Gerar QR Code inicial
        window.onload = function() {
            gerarQRCodePersonalizado();
        };
    </script>
</body>
</html>