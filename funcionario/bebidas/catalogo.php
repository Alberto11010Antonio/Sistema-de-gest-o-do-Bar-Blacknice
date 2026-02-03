<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('funcionario');

require_once '../../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Buscar bebidas por categoria
$query = "SELECT b.*, c.nome as categoria_nome 
          FROM bebidas b 
          LEFT JOIN categorias_bebidas c ON b.categoria_id = c.id 
          ORDER BY c.nome, b.nome";
$stmt = $db->prepare($query);
$stmt->execute();
$bebidas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Agrupar por categoria
$categorias = [];
foreach ($bebidas as $bebida) {
    $categoria = $bebida['categoria_nome'];
    if (!isset($categorias[$categoria])) {
        $categorias[$categoria] = [];
    }
    $categorias[$categoria][] = $bebida;
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Bebidas - Bar Blacknice</title>
    <link rel="stylesheet" href="../../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .sidebar {
            background: #1e3a8a;
            min-height: 100vh;
            color: white;
        }
        .content-header {
            background: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }
        .categoria-card {
            margin-bottom: 30px;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            overflow: hidden;
        }
        .categoria-header {
            background: #1e3a8a;
            color: white;
            padding: 15px;
            font-weight: bold;
        }
        .bebida-item {
            padding: 10px 15px;
            border-bottom: 1px solid #dee2e6;
        }
        .bebida-item:last-child {
            border-bottom: none;
        }
        .bebida-preco {
            color: #28a745;
            font-weight: bold;
        }
        .stock-baixo {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include '../../includes/sidebar_funcionario.php'; ?>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <!-- Header -->
                <div class="content-header d-flex justify-content-between align-items-center py-3">
                    <h2>Catálogo de Bebidas</h2>
                    <div>
                        <span class="me-3"><?php echo $_SESSION['usuario_nome']; ?></span>
                        <a href="../../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                    </div>
                </div>

                <!-- Filtros -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 mb-2">
                                        <input type="text" class="form-control" id="filtroNome" placeholder="Pesquisar bebida...">
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <select class="form-control" id="filtroCategoria">
                                            <option value="">Todas as categorias</option>
                                            <?php foreach (array_keys($categorias) as $categoria): ?>
                                                <option value="<?php echo htmlspecialchars($categoria); ?>"><?php echo htmlspecialchars($categoria); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <select class="form-control" id="filtroStock">
                                            <option value="">Todo o stock</option>
                                            <option value="disponivel">Disponível</option>
                                            <option value="baixo">Stock baixo</option>
                                            <option value="esgotado">Esgotado</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Catálogo -->
                <div class="row" id="catalogoBebidas">
                    <?php foreach ($categorias as $categoria_nome => $bebidas_categoria): ?>
                        <div class="col-12 mb-4">
                            <div class="categoria-card">
                                <div class="categoria-header">
                                    <?php echo htmlspecialchars($categoria_nome); ?>
                                </div>
                                <div class="categoria-body">
                                    <?php foreach ($bebidas_categoria as $bebida): 
                                        $stock_class = $bebida['stock'] <= 5 ? 'stock-baixo' : '';
                                    ?>
                                        <div class="bebida-item d-flex justify-content-between align-items-center" 
                                             data-categoria="<?php echo htmlspecialchars($categoria_nome); ?>"
                                             data-stock="<?php echo $bebida['stock']; ?>">
                                            <div>
                                                <h6 class="mb-1"><?php echo htmlspecialchars($bebida['nome']); ?></h6>
                                                <small class="text-muted"><?php echo htmlspecialchars($bebida['marca']); ?></small>
                                            </div>
                                            <div class="text-end">
                                                <div class="bebida-preco"><?php echo number_format($bebida['preco'], 2, ',', '.'); ?>kz</div>
                                                <div class="stock <?php echo $stock_class; ?>">
                                                    Stock: <?php echo $bebida['stock']; ?> <?php echo $bebida['unidade_medida']; ?>
                                                </div>
                                                <?php if ($bebida['stock'] <= 5): ?>
                                                    <small class="text-danger">Stock baixo!</small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <?php if (empty($categorias)): ?>
                        <div class="col-12">
                            <div class="alert alert-info">
                                Nenhuma bebida cadastrada no sistema.
                            </div>
                        </div>
                    <?php endif; ?>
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
    <script>
        function atualizarData() {
            const data = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('dataAtual').textContent = data.toLocaleDateString('pt-PT', options);
        }
        atualizarData();
        
        // Filtros do catálogo
        document.addEventListener('DOMContentLoaded', function() {
            const filtroNome = document.getElementById('filtroNome');
            const filtroCategoria = document.getElementById('filtroCategoria');
            const filtroStock = document.getElementById('filtroStock');
            const bebidasItens = document.querySelectorAll('.bebida-item');
            const categoriasCards = document.querySelectorAll('.categoria-card');
            
            function aplicarFiltros() {
                const nomeFiltro = filtroNome.value.toLowerCase();
                const categoriaFiltro = filtroCategoria.value;
                const stockFiltro = filtroStock.value;
                
                let categoriaVisivel = false;
                let categoriasParaMostrar = new Set();
                
                // Primeiro, filtrar os itens
                bebidasItens.forEach(item => {
                    const nome = item.querySelector('h6').textContent.toLowerCase();
                    const categoria = item.dataset.categoria;
                    const stock = parseInt(item.dataset.stock);
                    
                    let mostrar = true;
                    
                    // Filtro por nome
                    if (nomeFiltro && !nome.includes(nomeFiltro)) {
                        mostrar = false;
                    }
                    
                    // Filtro por categoria
                    if (categoriaFiltro && categoria !== categoriaFiltro) {
                        mostrar = false;
                    }
                    
                    // Filtro por stock
                    if (stockFiltro === 'disponivel' && stock <= 0) {
                        mostrar = false;
                    } else if (stockFiltro === 'baixo' && stock > 5) {
                        mostrar = false;
                    } else if (stockFiltro === 'esgotado' && stock > 0) {
                        mostrar = false;
                    }
                    
                    if (mostrar) {
                        item.style.display = 'flex';
                        categoriasParaMostrar.add(categoria);
                    } else {
                        item.style.display = 'none';
                    }
                });
                
                // Mostrar/ocultar categorias
                categoriasCards.forEach(card => {
                    const categoriaNome = card.querySelector('.categoria-header').textContent;
                    
                    if (categoriasParaMostrar.has(categoriaNome) || (!categoriaFiltro && !nomeFiltro && !stockFiltro)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }
            
            filtroNome.addEventListener('input', aplicarFiltros);
            filtroCategoria.addEventListener('change', aplicarFiltros);
            filtroStock.addEventListener('change', aplicarFiltros);
        });
    </script>
</body>
</html>