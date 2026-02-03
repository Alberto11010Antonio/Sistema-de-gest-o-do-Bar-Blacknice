<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header('Location: ../../login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcionários - Bar Blacknice</title>
    <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/Estilos_principais.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar (igual ao index.php) -->
            <?php include '../layouts/sidebar_admin.php'; ?>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Gestão de Funcionários</h1>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <h3>Lista de Funcionários</h3>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nome</th>
                                    <th>Usuário</th>
                                    <th>Tipo</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Exemplo de dados estáticos -->
                                <tr>
                                    <td>1</td>
                                    <td>Administrador</td>
                                    <td>admin</td>
                                    <td>admin</td>
                                    <td>
                                        <button class="btn btn-sm btn-warning">Editar</button>
                                        <button class="btn btn-sm btn-danger">Remover</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Funcionário Exemplo</td>
                                    <td>funcionario</td>
                                    <td>funcionario</td>
                                    <td>
                                        <button class="btn btn-sm btn-warning">Editar</button>
                                        <button class="btn btn-sm btn-danger">Remover</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <footer class="footer mt-auto py-3 bg-light">
        <div class="container text-center">
            <span class="text-muted"><?php echo date('d/m/Y'); ?></span>
        </div>
    </footer>

    <script src="../../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>