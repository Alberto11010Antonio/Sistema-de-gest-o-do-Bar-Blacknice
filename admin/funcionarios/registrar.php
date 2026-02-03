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
    $email = $_POST['email'];
    $senha = md5($_POST['senha']);
    $cargo = $_POST['cargo'];
    $telefone = $_POST['telefone'];
    $endereco = $_POST['endereco'];
    $data_admissao = $_POST['data_admissao'];
    
    try {
        // Inserir usuário
        $query = "INSERT INTO usuarios (nome, email, senha, tipo) VALUES (:nome, :email, :senha, 'funcionario')";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':senha', $senha);
        $stmt->execute();
        
        $usuario_id = $db->lastInsertId();
        
        // Inserir funcionário
        $query = "INSERT INTO funcionarios (usuario_id, cargo, telefone, endereco, data_admissao) 
                  VALUES (:usuario_id, :cargo, :telefone, :endereco, :data_admissao)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->bindParam(':cargo', $cargo);
        $stmt->bindParam(':telefone', $telefone);
        $stmt->bindParam(':endereco', $endereco);
        $stmt->bindParam(':data_admissao', $data_admissao);
        $stmt->execute();
        
        // Registrar atividade
        registrarAtividade("Registrou novo funcionário: $nome", 'Funcionários');
        
        $sucesso = "Funcionário registrado com sucesso!";
    } catch(PDOException $e) {
        $erro = "Erro ao registrar funcionário: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Funcionário - Bar Blacknice</title>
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
                    <h2>Registrar Funcionário</h2>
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
                                <h5>Novo Funcionário</h5>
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
                                            <input type="text" class="form-control" id="nome" name="nome" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">Email *</label>
                                            <input type="email" class="form-control" id="email" name="email" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="senha" class="form-label">Senha *</label>
                                            <input type="password" class="form-control" id="senha" name="senha" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="cargo" class="form-label">Cargo *</label>
                                            <select class="form-control" id="cargo" name="cargo" required>
                                                <option value="">Selecione...</option>
                                                <option value="Gerente">Gerente</option>
                                                <option value="Garçom">Garçom</option>
                                                <option value="Bartender">Bartender</option>
                                                <option value="Caixa">Caixa</option>
                                                <option value="Limpeza">Limpeza</option>
                                                <option value="Segurança">Segurança</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="telefone" class="form-label">Telefone</label>
                                            <input type="tel" class="form-control" id="telefone" name="telefone">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="data_admissao" class="form-label">Data de Admissão</label>
                                            <input type="date" class="form-control" id="data_admissao" name="data_admissao">
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="endereco" class="form-label">Endereço</label>
                                        <textarea class="form-control" id="endereco" name="endereco" rows="3"></textarea>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between">
                                        <a href="visualizar.php" class="btn btn-secondary">Cancelar</a>
                                        <button type="submit" class="btn btn-primary">Registrar Funcionário</button>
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
    </script>
</body>
</html>