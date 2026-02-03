<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('funcionario');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once '../../config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    // Capturar dados
    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $email = $_POST['email'];
    $nif = $_POST['nif'];
    $endereco = $_POST['endereco'];
    $data_nascimento = $_POST['data_nascimento'];
    
    try {
        $query = "INSERT INTO clientes (nome, telefone, email, nif, endereco, data_nascimento) 
                  VALUES (:nome, :telefone, :email, :nif, :endereco, :data_nascimento)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':telefone', $telefone);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':nif', $nif);
        $stmt->bindParam(':endereco', $endereco);
        $stmt->bindParam(':data_nascimento', $data_nascimento);
        $stmt->execute();
        
        registrarAtividade("Registrou cliente: $nome", 'Clientes');
        
        $sucesso = "Cliente registrado com sucesso!";
        
        // Limpar formulário
        $_POST = array();
    } catch(PDOException $e) {
        $erro = "Erro ao registrar cliente: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Cliente - Bar Blacknice</title>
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
            <?php include '../../includes/sidebar_funcionario.php'; ?>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <!-- Header -->
                <div class="content-header d-flex justify-content-between align-items-center py-3">
                    <h2>Registrar Cliente</h2>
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
                                <h5>Novo Cliente</h5>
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
                                            <label for="nome" class="form-label">Nome Completo *</label>
                                            <input type="text" class="form-control" id="nome" name="nome" 
                                                   value="<?php echo $_POST['nome'] ?? ''; ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="telefone" class="form-label">Telefone *</label>
                                            <input type="tel" class="form-control" id="telefone" name="telefone" 
                                                   value="<?php echo $_POST['telefone'] ?? ''; ?>" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" class="form-control" id="email" name="email" 
                                                   value="<?php echo $_POST['email'] ?? ''; ?>">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="nif" class="form-label">NIF</label>
                                            <input type="text" class="form-control" id="nif" name="nif" 
                                                   value="<?php echo $_POST['nif'] ?? ''; ?>">
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="endereco" class="form-label">Endereço</label>
                                        <textarea class="form-control" id="endereco" name="endereco" rows="2"><?php echo $_POST['endereco'] ?? ''; ?></textarea>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="data_nascimento" class="form-label">Data de Nascimento</label>
                                            <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" 
                                                   value="<?php echo $_POST['data_nascimento'] ?? ''; ?>">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="tipo_cliente" class="form-label">Tipo de Cliente</label>
                                            <select class="form-control" id="tipo_cliente" name="tipo_cliente">
                                                <option value="regular">Regular</option>
                                                <option value="vip">VIP</option>
                                                <option value="funcionario">Funcionário</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between">
                                        <button type="reset" class="btn btn-secondary">Limpar</button>
                                        <button type="submit" class="btn btn-primary">Registrar Cliente</button>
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
        
        // Máscara para telefone
        document.getElementById('telefone').addEventListener('input', function(e) {
            let valor = e.target.value.replace(/\D/g, '');
            
            if (valor.length <= 2) {
                valor = valor.replace(/^(\d{0,2})/, '($1');
            } else if (valor.length <= 7) {
                valor = valor.replace(/^(\d{0,2})(\d{0,5})/, '($1) $2');
            } else {
                valor = valor.replace(/^(\d{0,2})(\d{0,5})(\d{0,4})/, '($1) $2-$3');
            }
            
            e.target.value = valor;
        });
    </script>
</body>
</html>