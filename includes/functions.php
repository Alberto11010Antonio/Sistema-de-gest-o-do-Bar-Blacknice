<?php
function gerarQRCode($texto) {
    // Simulação de geração de QR Code
    $url = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($texto);
    return $url;
}

function exportarPDF($dados, $titulo) {
    // Simulação de exportação para PDF
    $html = "<html><head><title>$titulo</title></head><body>";
    $html .= "<h1>$titulo</h1>";
    $html .= "<p>Gerado em: " . date('d/m/Y H:i:s') . "</p>";
    $html .= "</body></html>";
    
    // Na prática, usar uma biblioteca como TCPDF ou DomPDF
    return $html;
}

function exportarExcel($dados, $nomeArquivo) {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="' . $nomeArquivo . '.xls"');
    
    echo "<table border='1'>";
    // Adicionar dados
    echo "</table>";
    exit();
}

function alertaStock($quantidade, $minimo = 10) {
    if ($quantidade <= $minimo) {
        return "<span class='badge bg-danger'>Stock Baixo</span>";
    } elseif ($quantidade <= $minimo * 2) {
        return "<span class='badge bg-warning'>Stock Médio</span>";
    } else {
        return "<span class='badge bg-success'>Stock Bom</span>";
    }
}
?>