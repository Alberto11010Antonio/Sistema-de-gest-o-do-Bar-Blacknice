<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('admin');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once '../../config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    // Capturar dados
    $nome = $_POST['nome'];
    $marca = $_POST['marca'];
    $categoria = $_POST['categoria'];
    $preco = $_POST['preco'];
    $stock = $_POST['stock'];
    $unidade_medida = $_POST['unidade_medida'];
    $descricao = $_POST['descricao'];
    
    try {
        // Verificar se categoria existe
        $query = "SELECT id FROM categorias_bebidas WHERE nome = :categoria";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':categoria', $categoria);
        $stmt->execute();
        
        if ($stmt->rowCount() == 0) {
            // Criar nova categoria
            $query = "INSERT INTO categorias_bebidas (nome) VALUES (:categoria)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':categoria', $categoria);
            $stmt->execute();
            $categoria_id = $db->lastInsertId();
        } else {
            $categoria_data = $stmt->fetch(PDO::FETCH_ASSOC);
            $categoria_id = $categoria_data['id'];
        }
        
        // Inserir bebida
        $query = "INSERT INTO bebidas (nome, marca, categoria_id, preco, stock, unidade_medida, descricao) 
                  VALUES (:nome, :marca, :categoria_id, :preco, :stock, :unidade_medida, :descricao)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':marca', $marca);
        $stmt->bindParam(':categoria_id', $categoria_id);
        $stmt->bindParam(':preco', $preco);
        $stmt->bindParam(':stock', $stock);
        $stmt->bindParam(':unidade_medida', $unidade_medida);
        $stmt->bindParam(':descricao', $descricao);
        $stmt->execute();
        
        registrarAtividade("Adicionou bebida: $nome ($marca)", 'Bebidas');
        
        $sucesso = "Bebida adicionada com sucesso!";
    } catch(PDOException $e) {
        $erro = "Erro ao adicionar bebida: " . $e->getMessage();
    }
}

// Buscar categorias existentes
require_once '../../config/database.php';
$database = new Database();
$db = $database->getConnection();

$query = "SELECT DISTINCT nome FROM categorias_bebidas ORDER BY nome";
$stmt = $db->prepare($query);
$stmt->execute();
$categorias = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Bebida - Bar Blacknice</title>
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
                    <h2>Adicionar Bebida</h2>
                    <div>
                        <span class="me-3"><?php echo $_SESSION['usuario_nome']; ?></span>
                        <a href="../../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                    </div>
                </div>

                <!-- Formulário -->
                <div class="row mt-4">
                    <div class="col-md-8 mx-auto">
                        <div class="card">
                            <div class="card-header">
                                <h5>Nova Bebida</h5>
                            </div>
                            <div class="card-body">
                                <?php if (isset($sucesso)): ?>
                                    <div class="alert alert-success"><?php echo $sucesso; ?></div>
                                <?php endif; ?>
                                
                                <?php if (isset($erro)): ?>
                                    <div class="alert alert-danger"><?php echo $erro; ?></div>
                                <?php endif; ?>
                                
                                <form method="POST" action="">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="nome" class="form-label">Nome da Bebida *</label>
                                            <input type="text" class="form-control" id="nome" name="nome" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="marca" class="form-label">Marca *</label>
                                            <input type="text" class="form-control" id="marca" name="marca" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="categoria" class="form-label">Categoria *</label>
                                            <select class="form-control" id="categoria" name="categoria" required>
                                                <option value="">Selecione...</option>
                                                <option value="Álcool">Álcool</option>
                                                <option value="Água">Água</option>
                                                <option value="Gasosa">Gasosa</option>
                                                <option value="Vinho">Vinho</option>
                                                <option value="Whisky">Whisky</option>
                                                <option value="Cerveja">Cerveja</option>
                                                <option value="Vodka">Vodka</option>
                                                <option value="Licor">Licor</option>
                                                <option value="Refrigerante">Refrigerante</option>
                                                <option value="Suco">Suco</option>
                                            </select>
                                            <div class="form-text">Ou digite uma nova categoria</div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="preco" class="form-label">Preço (kz) *</label>
                                            <input type="number" step="0.01" class="form-control" id="preco" name="preco" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="stock" class="form-label">Stock Inicial *</label>
                                            <input type="number" class="form-control" id="stock" name="stock" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="unidade_medida" class="form-label">Unidade de Medida *</label>
                                            <select class="form-control" id="unidade_medida" name="unidade_medida" required>
                                                <option value="">Selecione...</option>
                                                <option value="Litro">Litro (L)</option>
                                                <option value="Mililitro">Mililitro (ml)</option>
                                                <option value="Garrafa">Garrafa</option>
                                                <option value="Lata">Lata</option>
                                                <option value="Copo">Copo</option>
                                                <option value="Dose">Dose</option>
                                                <option value="Garrafão">Garrafão</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="descricao" class="form-label">Descrição</label>
                                        <textarea class="form-control" id="descricao" name="descricao" rows="3"></textarea>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between">
                                        <a href="index.php" class="btn btn-secondary">Cancelar</a>
                                        <button type="submit" class="btn btn-primary">Adicionar Bebida</button>
                                    </div>
                                </form>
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
    <script>
        function atualizarData() {
            const data = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('dataAtual').textContent = data.toLocaleDateString('pt-PT', options);
        }
        atualizarData();
        
        // Auto-complete para categoria
        const categorias = <?php echo json_encode($categorias); ?>;
        const categoriaInput = document.getElementById('categoria');
        let datalist = document.createElement('datalist');
        datalist.id = 'categorias-lista';
        
        categorias.forEach(categoria => {
            let option = document.createElement('option');
            option.value = categoria;
            datalist.appendChild(option);
        });
        
        document.body.appendChild(datalist);
        categoriaInput.setAttribute('list', 'categorias-lista');
    </script>
</body>
</html>