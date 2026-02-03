<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('admin');

require_once '../../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Definir o tipo de relatório
$tipo = $_GET['tipo'] ?? 'vendas';

// Buscar dados conforme o tipo
switch ($tipo) {
    case 'vendas':
        $titulo = "Relatório de Vendas - Bar Blacknice";
        break;
    case 'bebidas':
        $titulo = "Relatório de Bebidas - Bar Blacknice";
        break;
    case 'clientes':
        $titulo = "Relatório de Clientes - Bar Blacknice";
        break;
    case 'financeiro':
        $titulo = "Relatório Financeiro - Bar Blacknice";
        break;
    default:
        $titulo = "Relatório - Bar Blacknice";
}

// Em um sistema real, você usaria uma biblioteca como TCPDF ou DomPDF
// Aqui está um exemplo básico que gera um HTML que pode ser convertido para PDF

?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            color: #1e3a8a;
            margin: 0;
        }
        .header p {
            color: #666;
            margin: 5px 0;
        }
        .info {
            margin-bottom: 20px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #1e3a8a;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .total {
            font-weight: bold;
            color: #1e3a8a;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            color: #666;
            font-size: 12px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><?php echo $titulo; ?></h1>
        <p>Gerado em: <?php echo date('d/m/Y H:i:s'); ?></p>
        <p>Por: <?php echo $_SESSION['usuario_nome']; ?></p>
    </div>
    
    <div class="info">
        <p><strong>Período:</strong> <?php echo date('01/m/Y'); ?> a <?php echo date('d/m/Y'); ?></p>
        <p><strong>Bar Blacknice</strong> - Sistema de Gestão</p>
    </div>
    
    <?php if ($tipo == 'vendas'): ?>
        <h2>Vendas do Mês</h2>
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
        ?>
        
        <table>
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
                <?php foreach ($vendas as $venda): ?>
                <tr>
                    <td>#<?php echo $venda['id']; ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($venda['data_pedido'])); ?></td>
                    <td><?php echo $venda['mesa']; ?></td>
                    <td><?php echo htmlspecialchars($venda['cliente']); ?></td>
                    <td><?php echo number_format($venda['total'], 2, ',', '.'); ?>kz</td>
                    <td><?php echo ucfirst($venda['status']); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (count($vendas) == 0): ?>
                <tr>
                    <td colspan="6" style="text-align: center;">Nenhuma venda encontrada para este mês.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <?php
        $query = "SELECT SUM(total) as total_mes FROM pedidos 
                  WHERE status = 'fechado'
                  AND MONTH(data_pedido) = MONTH(CURDATE())
                  AND YEAR(data_pedido) = YEAR(CURDATE())";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $total_mes = $stmt->fetch(PDO::FETCH_ASSOC);
        ?>
        
        <div class="total">
            <h3>Total do Mês: <?php echo number_format($total_mes['total_mes'] ?? 0, 2, ',', '.'); ?>kz</h3>
        </div>
        
    <?php elseif ($tipo == 'bebidas'): ?>
        <h2>Relatório de Bebidas</h2>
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
        ?>
        
        <table>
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
                $total_valor_stock = 0;
                foreach ($bebidas as $bebida): 
                    $total_valor_stock += $bebida['valor_total'];
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($bebida['nome']); ?></td>
                    <td><?php echo htmlspecialchars($bebida['marca']); ?></td>
                    <td><?php echo htmlspecialchars($bebida['categoria']); ?></td>
                    <td><?php echo number_format($bebida['preco'], 2, ',', '.'); ?>kz</td>
                    <td><?php echo $bebida['stock']; ?></td>
                    <td><?php echo $bebida['unidade_medida']; ?></td>
                    <td><?php echo number_format($bebida['valor_total'], 2, ',', '.'); ?>kz</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="total">
                    <td colspan="6" style="text-align: right;">Valor Total do Stock:</td>
                    <td><?php echo number_format($total_valor_stock, 2, ',', '.'); ?>kz</td>
                </tr>
            </tfoot>
        </table>
        
    <?php elseif ($tipo == 'clientes'): ?>
        <h2>Relatório de Clientes</h2>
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
        ?>
        
        <table>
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
                <?php foreach ($clientes as $cliente): ?>
                <tr>
                    <td><?php echo htmlspecialchars($cliente['nome']); ?></td>
                    <td><?php echo $cliente['telefone']; ?></td>
                    <td><?php echo $cliente['email']; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($cliente['data_registro'])); ?></td>
                    <td><?php echo $cliente['total_pedidos']; ?></td>
                    <td><?php echo number_format($cliente['total_gasto'] ?? 0, 2, ',', '.'); ?>kz</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
    <?php elseif ($tipo == 'financeiro'): ?>
        <h2>Relatório Financeiro Completo</h2>
        
        <h3>Resumo Mensal</h3>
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
        ?>
        
        <table>
            <thead>
                <tr>
                    <th>Mês/Ano</th>
                    <th>Pedidos</th>
                    <th>Total Vendas</th>
                    <th>Média por Venda</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mensal as $mes): ?>
                <tr>
                    <td><?php echo $mes['mes'] . '/' . $mes['ano']; ?></td>
                    <td><?php echo $mes['num_pedidos']; ?></td>
                    <td><?php echo number_format($mes['total_vendas'], 2, ',', '.'); ?>kz</td>
                    <td><?php echo number_format($mes['media_venda'], 2, ',', '.'); ?>kz</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <h3>Top 5 Bebidas Mais Vendidas</h3>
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
        ?>
        
        <table>
            <thead>
                <tr>
                    <th>Bebida</th>
                    <th>Marca</th>
                    <th>Quantidade</th>
                    <th>Valor Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($top_bebidas as $bebida): ?>
                <tr>
                    <td><?php echo htmlspecialchars($bebida['nome']); ?></td>
                    <td><?php echo htmlspecialchars($bebida['marca']); ?></td>
                    <td><?php echo $bebida['quantidade_total']; ?></td>
                    <td><?php echo number_format($bebida['valor_total'], 2, ',', '.'); ?>kz</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
    <?php endif; ?>
    
    <div class="footer">
        <p>Bar Blacknice - Sistema de Gestão</p>
        <p>Relatório gerado automaticamente pelo sistema</p>
        <p>© <?php echo date('Y'); ?> Todos os direitos reservados</p>
    </div>
    
    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" class="btn btn-primary">Imprimir / Salvar como PDF</button>
        <button onclick="window.close()" class="btn btn-secondary">Fechar</button>
    </div>
    
    <script>
        // Auto-print quando a página carregar
        window.onload = function() {
            // Opcional: auto-print
            // window.print();
        };
    </script>
</body>
</html>