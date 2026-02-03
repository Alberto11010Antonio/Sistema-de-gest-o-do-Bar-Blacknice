<?php
// Verifica se o usuário é admin
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] != 'admin') {
    header('Location: ../../login.php');
    exit();
}
?>
  <nav class="col-md-3 col-lg-2 sidebar">
                <div class="position-sticky">
                    <div class="text-center p-3">
                        <img src="../../assets/img/log.png" alt="Logotipo" class="img-fluid mb-3" style="max-width: 120px;">
                        <h5>Bar Blacknice</h5>
                        <small>Painel Admin</small>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li><a href="../dashboard.php" class="active"><i class="bi bi-speedometer2"></i> Inicio</a></li>
                        <li><a href="../funcionarios/index.php"><i class="bi bi-people"></i> Funcionários</a></li>
                        <li><a href="../funcionarios/registrar.php"><i class="bi bi-person-plus"></i> Registrar Funcionário</a></li>
                        <li><a href="../bebidas/index.php"><i class="bi bi-cup-straw"></i> Bebidas</a></li>
                        <li><a href="../bebidas/adicionar.php"><i class="bi bi-plus-circle"></i> Adicionar Bebida</a></li>
                        <li><a href="../stock/index.php"><i class="bi bi-box-seam"></i> Stock</a></li>
                        <li><a href="../relatorios/index.php"><i class="bi bi-file-earmark-text"></i> Relatórios</a></li>
                        <li><a href="../../logout.php"><i class="bi bi-box-arrow-right"></i> Sair</a></li>
                    </ul>
                </div>
            </nav>