<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

try {
    $sql = "SELECT p.*, u.name as autor 
            FROM projetos p 
            INNER JOIN users u ON p.user_id = u.id 
            ORDER BY p.criado_em DESC";
    
    $result = $conn->query($sql);
    $projetos = [];

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $projetos[] = [
                'titulo' => htmlspecialchars($row['titulo']),
                'descricao' => htmlspecialchars($row['descricao']),
                'categoria' => htmlspecialchars($row['categoria']),
                'autor' => htmlspecialchars($row['autor']),
                'criado_em' => $row['criado_em']
            ];
        }
    }

    echo json_encode($projetos);
    
} catch (Exception $e) {
    echo json_encode([]);
}
?>