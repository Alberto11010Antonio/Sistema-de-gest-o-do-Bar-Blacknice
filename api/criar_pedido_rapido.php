<?php
session_start();
require_once '../includes/session.php';
require_once '../config/database.php';
verificarSessao('funcionario');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    // Validação dos dados
    $modo_atendimento = $data['modo_atendimento'] ?? null;
    $mesa_id = $data['mesa_id'] ?? null;
    $cliente_nome = $data['cliente'] ?? null;
    $quantidade_pessoas = $data['quantidade_pessoas'] ?? 1;
    $observacoes = $data['observacoes'] ?? null;

    if (!$modo_atendimento) {
        echo json_encode(['success' => false, 'message' => 'Modo de atendimento não especificado']);
        exit;
    }

    $database = new Database();
    $db = $database->getConnection();

    try {
        $db->beginTransaction();

        // Cliente
        $cliente_id = null;
        if ($cliente_nome && !empty(trim($cliente_nome))) {
            // Verificar se cliente já existe
            $query_cliente = "SELECT id FROM clientes WHERE nome = :nome LIMIT 1";
            $stmt_cliente = $db->prepare($query_cliente);
            $stmt_cliente->bindParam(':nome', $cliente_nome);
            $stmt_cliente->execute();

            if ($stmt_cliente->rowCount() > 0) {
                $cliente = $stmt_cliente->fetch(PDO::FETCH_ASSOC);
                $cliente_id = $cliente['id'];
            } else {
                // Criar cliente rápido (sem dados completos)
                $query_novo_cliente = "INSERT INTO clientes (nome, data_cadastro, tipo) 
                                      VALUES (:nome, NOW(), 'rapido')";
                $stmt_novo = $db->prepare($query_novo_cliente);
                $stmt_novo->bindParam(':nome', $cliente_nome);
                $stmt_novo->execute();
                $cliente_id = $db->lastInsertId();
            }
        }

        // Para pedidos no balcão ou takeaway, não precisamos de mesa
        if ($modo_atendimento === 'mesa') {
            if (!$mesa_id) {
                echo json_encode(['success' => false, 'message' => 'Mesa não selecionada']);
                exit;
            }

            // Verificar status da mesa
            $query_mesa = "SELECT status FROM mesas WHERE id = :id";
            $stmt_mesa = $db->prepare($query_mesa);
            $stmt_mesa->bindParam(':id', $mesa_id);
            $stmt_mesa->execute();
            $mesa = $stmt_mesa->fetch(PDO::FETCH_ASSOC);

            if (!$mesa) {
                echo json_encode(['success' => false, 'message' => 'Mesa não encontrada']);
                exit;
            }

            // Se mesa está livre, marcar como ocupada
            if ($mesa['status'] === 'livre') {
                $query_ocupar = "UPDATE mesas SET status = 'ocupada' WHERE id = :id";
                $stmt_ocupar = $db->prepare($query_ocupar);
                $stmt_ocupar->bindParam(':id', $mesa_id);
                $stmt_ocupar->execute();

                // Registrar no histórico
                $query_hist = "INSERT INTO mesa_historico (mesa_id, status_anterior, status_novo, funcionario_id, observacao) 
                              VALUES (:mesa_id, 'livre', 'ocupada', :func_id, 'Mesa ocupada via atendimento rápido')";
                $stmt_hist = $db->prepare($query_hist);
                $stmt_hist->bindParam(':mesa_id', $mesa_id);
                $stmt_hist->bindParam(':func_id', $_SESSION['usuario_id']);
                $stmt_hist->execute();
            } elseif ($mesa['status'] === 'reservada') {
                // Verificar se tem reserva confirmada para hoje
                $hoje = date('Y-m-d');
                $query_reserva = "SELECT id FROM reservas WHERE mesa_id = :mesa_id AND data_reserva = :hoje AND status = 'confirmada' AND checkin_realizado = 0 LIMIT 1";
                $stmt_reserva = $db->prepare($query_reserva);
                $stmt_reserva->bindParam(':mesa_id', $mesa_id);
                $stmt_reserva->bindParam(':hoje', $hoje);
                $stmt_reserva->execute();

                if ($stmt_reserva->rowCount() > 0) {
                    // Fazer check-in automático
                    $reserva = $stmt_reserva->fetch(PDO::FETCH_ASSOC);
                    $query_checkin = "UPDATE reservas SET checkin_realizado = 1, hora_checkin = CURRENT_TIME(), funcionario_checkin_id = :func_id WHERE id = :id";
                    $stmt_checkin = $db->prepare($query_checkin);
                    $stmt_checkin->bindParam(':id', $reserva['id']);
                    $stmt_checkin->bindParam(':func_id', $_SESSION['usuario_id']);
                    $stmt_checkin->execute();
                }

                // Atualizar mesa para ocupada
                $query_ocupar = "UPDATE mesas SET status = 'ocupada' WHERE id = :id";
                $stmt_ocupar = $db->prepare($query_ocupar);
                $stmt_ocupar->bindParam(':id', $mesa_id);
                $stmt_ocupar->execute();

                // Registrar no histórico
                $query_hist = "INSERT INTO mesa_historico (mesa_id, status_anterior, status_novo, funcionario_id, observacao) 
                              VALUES (:mesa_id, 'reservada', 'ocupada', :func_id, 'Check-in de reserva via atendimento rápido')";
                $stmt_hist = $db->prepare($query_hist);
                $stmt_hist->bindParam(':mesa_id', $mesa_id);
                $stmt_hist->bindParam(':func_id', $_SESSION['usuario_id']);
                $stmt_hist->execute();
            }
            // Se mesa já está ocupada, não fazemos nada (pode ser um pedido adicional)
        }

        // Determinar tipo de pedido
        $tipo_pedido = 'mesa';
        $atendimento_rapido = 1;

        switch ($modo_atendimento) {
            case 'balcao':
                $tipo_pedido = 'balcao';
                $mesa_id = null; // Balcão não tem mesa
                break;
            case 'takeaway':
                $tipo_pedido = 'takeaway';
                $mesa_id = null; // Takeaway não tem mesa
                break;
        }

        // Criar o pedido
        $query_pedido = "INSERT INTO pedidos 
                        (cliente_id, mesa_id, tipo_pedido, quantidade_pessoas, observacoes, 
                         status, atendimento_rapido, data_pedido, total, funcionario_id) 
                        VALUES 
                        (:cliente_id, :mesa_id, :tipo_pedido, :quantidade_pessoas, :observacoes, 
                         'aberto', :atendimento_rapido, NOW(), 0, :func_id)";
        
        $stmt_pedido = $db->prepare($query_pedido);
        $stmt_pedido->bindParam(':cliente_id', $cliente_id);
        $stmt_pedido->bindParam(':mesa_id', $mesa_id);
        $stmt_pedido->bindParam(':tipo_pedido', $tipo_pedido);
        $stmt_pedido->bindParam(':quantidade_pessoas', $quantidade_pessoas);
        $stmt_pedido->bindParam(':observacoes', $observacoes);
        $stmt_pedido->bindParam(':atendimento_rapido', $atendimento_rapido);
        $stmt_pedido->bindParam(':func_id', $_SESSION['usuario_id']);
        
        $stmt_pedido->execute();
        $pedido_id = $db->lastInsertId();

        // Se for takeaway, podemos criar um número de ordem
        if ($tipo_pedido === 'takeaway') {
            $numero_ordem = date('Ymd') . str_pad($pedido_id, 4, '0', STR_PAD_LEFT);
            $query_ordem = "UPDATE pedidos SET numero_ordem = :numero WHERE id = :id";
            $stmt_ordem = $db->prepare($query_ordem);
            $stmt_ordem->bindParam(':numero', $numero_ordem);
            $stmt_ordem->bindParam(':id', $pedido_id);
            $stmt_ordem->execute();
        }

        $db->commit();

        echo json_encode([
            'success' => true,
            'message' => 'Pedido criado com sucesso!',
            'pedido_id' => $pedido_id,
            'tipo_pedido' => $tipo_pedido,
            'numero_ordem' => $numero_ordem ?? null
        ]);

    } catch (PDOException $e) {
        $db->rollBack();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>