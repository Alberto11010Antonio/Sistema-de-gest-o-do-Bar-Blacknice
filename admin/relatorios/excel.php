<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('admin');

require_once '../../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Definir o tipo de relatório
$tipo = $_GET['tipo'] ?? 'vendas';

// Definir cabeçalhos para download do Excel
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="relatorio_' . $tipo . '_' . date('Y-m-d') . '.xls"');
header('Cache-Control: max-age=0');

// Função para formatar data
function formatarData($data) {
    return date('d/m/Y H:i', strtotime($data));
}

// Função para formatar moeda
function formatarMoeda($valor) {
    return number_format($valor, 2, ',', '.') . ' kz';
}

?>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        th {
            background-color: #1e3a8a;
            color: white;
            font-weight: bold;
            padding: 5px;
        }
        td {
            padding: 5px;
            border: 1px solid #ddd;
        }
        .total {
            font-weight: bold;
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Relatório de <?php echo ucfirst($tipo); ?> - Bar Blacknice</h1>
    <p>Gerado em: <?php echo date('d/m/Y H:i:s'); ?></p>
    <p>Por: <?php echo $_SESSION['usuario_nome']; ?></p>
    
    <?php if ($tipo == 'vendas'): ?>
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Data/Hora</th>
                    <th>Mesa</th>
                    <th>Cliente</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT p.id, p.data_pedido, m.numero as mesa, 
                                 c.nome as cliente, p.total, p.status
                          FROM pedidos p
                          LEFT JOIN mesas m ON p.mesa_id = m.id
                          LEFT JOIN clientes c ON p.cliente_id = c.id
                          WHERE p.status = 'fechado'
                          AND MONTH(p.data_pedido) = MONTH(CURDATE())
                          AND YEAR(p.data_pedido) = YEAR(CURDATE())
                          ORDER BY p.data_pedido DESC";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $vendas = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $total_geral = 0;
                foreach ($vendas as $venda):
                    $total_geral += $venda['total'];
                ?>
                <tr>
                    <td>#<?php echo $venda['id']; ?></td>
                    <td><?php echo formatarData($venda['data_pedido']); ?></td>
                    <td><?php echo $venda['mesa']; ?></td>
                    <td><?php echo htmlspecialchars($venda['cliente']); ?></td>
                    <td><?php echo formatarMoeda($venda['total']); ?></td>
                    <td><?php echo ucfirst($venda['status']); ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="total">
                    <td colspan="4" align="right">Total Geral:</td>
                    <td colspan="2"><?php echo formatarMoeda($total_geral); ?></td>
                </tr>
            </tbody>
        </table>
        
    <?php elseif ($tipo == 'bebidas'): ?>
        <table border="1">
            <thead>
                <tr>
                    <th>Bebida</th>
                    <th>Marca</th>
                    <th>Categoria</th>
                    <th>Preço</th>
                    <th>Stock</th>
                    <th>Unidade</th>
                    <th>Valor Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT b.nome, b.marca, c.nome as categoria, 
                                 b.preco, b.stock, b.unidade_medida,
                                 (b.stock * b.preco) as valor_total
                          FROM bebidas b
                          LEFT JOIN categorias_bebidas c ON b.categoria_id = c.id
                          ORDER BY b.stock ASC";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $bebidas = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $total_valor_stock = 0;
                foreach ($bebidas as $bebida):
                    $total_valor_stock += $bebida['valor_total'];
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($bebida['nome']); ?></td>
                    <td><?php echo htmlspecialchars($bebida['marca']); ?></td>
                    <td><?php echo htmlspecialchars($bebida['categoria']); ?></td>
                    <td><?php echo formatarMoeda($bebida['preco']); ?></td>
                    <td><?php echo $bebida['stock']; ?></td>
                    <td><?php echo $bebida['unidade_medida']; ?></td>
                    <td><?php echo formatarMoeda($bebida['valor_total']); ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="total">
                    <td colspan="6" align="right">Valor Total do Stock:</td>
                    <td><?php echo formatarMoeda($total_valor_stock); ?></td>
                </tr>
            </tbody>
        </table>
        
    <?php elseif ($tipo == 'clientes'): ?>
        <table border="1">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Telefone</th>
                    <th>Email</th>
                    <th>Registro</th>
                    <th>Total Pedidos</th>
                    <th>Total Gasto</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT c.*, 
                                 COUNT(p.id) as total_pedidos,
                                 SUM(p.total) as total_gasto
                          FROM clientes c
                          LEFT JOIN pedidos p ON c.id = p.cliente_id
                          GROUP BY c.id
                          ORDER BY total_gasto DESC";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach ($clientes as $cliente):
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($cliente['nome']); ?></td>
                    <td><?php echo $cliente['telefone']; ?></td>
                    <td><?php echo $cliente['email']; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($cliente['data_registro'])); ?></td>
                    <td><?php echo $cliente['total_pedidos']; ?></td>
                    <td><?php echo formatarMoeda($cliente['total_gasto'] ?? 0); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
    <?php elseif ($tipo == 'financeiro'): ?>
        <h2>Resumo Mensal</h2>
        <table border="1">
            <thead>
                <tr>
                    <th>Mês/Ano</th>
                    <th>Pedidos</th>
                    <th>Total Vendas</th>
                    <th>Média por Venda</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT 
                            MONTH(data_pedido) as mes,
                            YEAR(data_pedido) as ano,
                            COUNT(id) as num_pedidos,
                            SUM(total) as total_vendas,
                            AVG(total) as media_venda
                          FROM pedidos 
                          WHERE status = 'fechado'
                          GROUP BY YEAR(data_pedido), MONTH(data_pedido)
                          ORDER BY ano DESC, mes DESC
                          LIMIT 6";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $mensal = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach ($mensal as $mes):
                ?>
                <tr>
                    <td><?php echo $mes['mes'] . '/' . $mes['ano']; ?></td>
                    <td><?php echo $mes['num_pedidos']; ?></td>
                    <td><?php echo formatarMoeda($mes['total_vendas']); ?></td>
                    <td><?php echo formatarMoeda($mes['media_venda']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <h2>Top 5 Bebidas Mais Vendidas</h2>
        <table border="1">
            <thead>
                <tr>
                    <th>Bebida</th>
                    <th>Marca</th>
                    <th>Quantidade</th>
                    <th>Valor Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT b.nome, b.marca, SUM(pi.quantidade) as quantidade_total,
                                 SUM(pi.quantidade * pi.preco_unitario) as valor_total
                          FROM pedido_itens pi
                          JOIN bebidas b ON pi.bebida_id = b.id
                          JOIN pedidos p ON pi.pedido_id = p.id
                          WHERE p.status = 'fechado'
                          GROUP BY b.id
                          ORDER BY quantidade_total DESC
                          LIMIT 5";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $top_bebidas = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach ($top_bebidas as $bebida):
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($bebida['nome']); ?></td>
                    <td><?php echo htmlspecialchars($bebida['marca']); ?></td>
                    <td><?php echo $bebida['quantidade_total']; ?></td>
                    <td><?php echo formatarMoeda($bebida['valor_total']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
    <?php endif; ?>
    
    <br><br>
    <p>Bar Blacknice - Sistema de Gestão</p>
    <p>Relatório gerado automaticamente pelo sistema</p>
    <p>© <?php echo date('Y'); ?> Todos os direitos reservados</p>
</body>
</html>