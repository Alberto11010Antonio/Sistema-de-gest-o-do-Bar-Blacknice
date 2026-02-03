<?php
// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../../login.php');
    exit();
}
?>
<nav class="col-md-3 col-lg-2 sidebar">
    <div class="position-sticky">
        <div class="text-center p-3">
            <img src="../../assets/img/log.png" alt="Logo" class="img-fluid mb-3" style="max-width: 120px;">
            <h5>Bar Blacknice</h5>
            <small>Painel Funcionário</small>
        </div>
        
        <ul class="nav flex-column">
            <?php
            // Função para verificar página ativa
            function isActiveFunc($page) {
                $current = basename($_SERVER['PHP_SELF']);
                return $current == $page ? 'active' : '';
            }
            ?>
            
            <li class="nav-item">
                <a href="../dashboard.php" class="nav-link <?php echo isActiveFunc('dashboard.php'); ?>">
                    <i class="bi bi-speedometer2"></i> inicio
                </a>
            </li>
            <li class="nav-item">
                <a href="../atendimento_rapido.php" class="nav-link <?php echo isActiveFunc('dashboard.php'); ?>">
                    <i class="bi bi-speedometer2"></i> Atendimento Rápido
                </a>
            </li>
            <li class="nav-item">
                <a href="../clientes/registrar.php" class="nav-link <?php echo isActiveFunc('registrar.php'); ?>">
                    <i class="bi bi-person-plus"></i> Registrar Cliente
                </a>
            </li>
            
            <li class="nav-item">
                <a href="../bebidas/catalogo.php" class="nav-link <?php echo isActiveFunc('catalogo.php'); ?>">
                    <i class="bi bi-cup-straw"></i> Catálogo Bebidas
                </a>
            </li>
            
            <li class="nav-item">
                <a href="../pedidos/index.php" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], 'pedidos') !== false ? 'active' : ''; ?>">
                    <i class="bi bi-cart"></i> Pedidos
                </a>
            </li>
            
            <li class="nav-item">
                <a href="../mesas/index.php" class="nav-link <?php echo isActiveFunc('index.php') && strpos($_SERVER['REQUEST_URI'], 'mesas') !== false ? 'active' : ''; ?>">
                    <i class="bi bi-table"></i> Verificar Mesas
                </a>
            </li>
            
            <li class="nav-item">
                <a href="../mesas/reservar.php" class="nav-link <?php echo isActiveFunc('reservar.php'); ?>">
                    <i class="bi bi-calendar-check"></i> Reservar Mesa
                </a>
            </li>
            
            <li class="nav-item mt-4">
                <a href="../logout.php" class="nav-link text-danger">
                    <i class="bi bi-box-arrow-right"></i> Sair
                </a>
            </li>
        </ul>
    </div>
</nav>