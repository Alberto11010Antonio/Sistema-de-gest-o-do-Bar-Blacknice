<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('admin');

require_once '../../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Verificar se tem ID da bebida
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$bebida_id = $_GET['id'];

// Buscar bebida para confirmar
$query = "SELECT b.*, c.nome as categoria_nome 
          FROM bebidas b
          LEFT JOIN categorias_bebidas c ON b.categoria_id = c.id
          WHERE b.id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $bebida_id);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    header('Location: index.php');
    exit();
}

$bebida = $stmt->fetch(PDO::FETCH_ASSOC);

// Remover bebida
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['confirmar'])) {
        try {
            // Remover bebida
            $query = "DELETE FROM bebidas WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $bebida_id);
            $stmt->execute();

            registrarAtividade("Removeu bebida: " . $bebida['nome'] . " (ID: $bebida_id)", 'Bebidas');

            header('Location: index.php?removido=1');
            exit();
        } catch(PDOException $e) {
            $erro = "Erro ao remover bebida: " . $e->getMessage();
        }
    } else {
        header('Location: index.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Remover Bebida - Bar Blacknice</title>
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
        .confirmacao {
            border: 2px solid #dc3545;
            border-radius: 10px;
            padding: 20px;
            background: #fff5f5;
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
                    <h2>Remover Bebida</h2>
                    <div>
                        <span class="me-3"><?php echo $_SESSION['usuario_nome']; ?></span>
                        <a href="../../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                    </div>
                </div>

                <!-- Conteúdo -->
                <div class="row mt-4">
                    <div class="col-md-8 mx-auto">
                        <div class="card">
                            <div class="card-header">
                                <h5>Confirmar Remoção</h5>
                            </div>
                            <div class="card-body">
                                <?php if (isset($erro)): ?>
                                    <div class="alert alert-danger"><?php echo $erro; ?></div>
                                <?php endif; ?>

                                <div class="confirmacao">
                                    <h5 class="text-danger">⚠️ Atenção!</h5>
                                    <p>Você está prestes a remover a seguinte bebida do sistema:</p>

                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <h5><?php echo htmlspecialchars($bebida['nome']); ?></h5>
                                            <p class="mb-1"><strong>Marca:</strong> <?php echo htmlspecialchars($bebida['marca']); ?></p>
                                            <p class="mb-1"><strong>Categoria:</strong> <?php echo htmlspecialchars($bebida['categoria_nome']); ?></p>
                                            <p class="mb-1"><strong>Preço:</strong> <?php echo number_format($bebida['preco'], 2, ',', '.'); ?>kz</p>
                                            <p class="mb-1"><strong>Stock:</strong> <?php echo $bebida['stock']; ?> <?php echo $bebida['unidade_medida']; ?></p>
                                            <p class="mb-1"><strong>Registrado em:</strong> <?php echo date('d/m/Y H:i', strtotime($bebida['data_registro'])); ?></p>
                                        </div>
                                    </div>

                                    <div class="alert alert-warning">
                                        <h6><strong>Esta ação não pode ser desfeita!</strong></h6>
                                        <p class="mb-0">
                                            A bebida será permanentemente removida do sistema. 
                                            Qualquer pedido que contenha esta bebida manterá o registro, 
                                            mas a bebida não estará mais disponível para novos pedidos.
                                        </p>
                                    </div>

                                    <form method="POST" action="">
                                        <div class="d-flex justify-content-between">
                                            <a href="index.php" class="btn btn-secondary">Cancelar</a>
                                            <button type="submit" name="confirmar" class="btn btn-danger">Confirmar Remoção</button>
                                        </div>
                                    </form>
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
    <script>
        function atualizarData() {
            const data = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('dataAtual').textContent = data.toLocaleDateString('pt-PT', options);
        }
        atualizarData();
    </script>
</body>
</html>