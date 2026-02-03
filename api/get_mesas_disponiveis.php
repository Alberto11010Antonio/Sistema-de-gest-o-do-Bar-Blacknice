<?php
session_start();
require_once '../includes/session.php';
require_once '../config/database.php';
verificarSessao('funcionario');

$database = new Database();
$db = $database->getConnection();

// Buscar mesas disponíveis (livres ou reservadas sem check-in)
$hoje = date('Y-m-d');
$query = "SELECT 
            m.*,
            CASE 
                WHEN r.id IS NOT NULL AND r.checkin_realizado = 0 AND r.status = 'confirmada' THEN 'reservada'
                ELSE m.status
            END as status_atual
          FROM mesas m
          LEFT JOIN reservas r ON m.id = r.mesa_id 
            AND r.data_reserva = :hoje 
            AND r.status = 'confirmada'
          WHERE m.status IN ('livre', 'reservada')
          ORDER BY m.numero";

$stmt = $db->prepare($query);
$stmt->bindParam(':hoje', $hoje);
$stmt->execute();

while ($mesa = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $status = $mesa['status_atual'];
    $status_class = '';
    $status_text = '';
    $badge_class = '';
    
    switch ($status) {
        case 'livre':
            $status_class = 'mesa-livre';
            $status_text = 'Livre';
            $badge_class = 'bg-success';
            break;
        case 'reservada':
            $status_class = 'mesa-reservada';
            $status_text = 'Reservada';
            $badge_class = 'bg-warning';
            break;
        case 'ocupada':
            $status_class = 'mesa-ocupada';
            $status_text = 'Ocupada';
            $badge_class = 'bg-danger';
            break;
    }
    
    echo "<div class='col-md-3 mb-3'>
            <div class='card mesa-card $status_class' id='mesa-{$mesa['id']}' onclick='selecionarMesa({$mesa['id']}, \"{$mesa['numero']}\", \"{$status}\")'>
                <div class='card-body'>
                    <div class='d-flex justify-content-between align-items-center'>
                        <h5 class='card-title mb-0'>Mesa {$mesa['numero']}</h5>
                        <span class='badge $badge_class'>$status_text</span>
                    </div>
                    <p class='card-text mt-2'>
                        <small>Capacidade: {$mesa['capacidade']} pessoas</small><br>
                        <small>Local: {$mesa['localizacao']}</small>
                    </p>
                </div>
            </div>
          </div>";
}
?>