<?php
session_start();
require_once "config.php";

header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'Usuário não logado']);
    exit();
}

if (!isset($_POST['id']) || empty($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID do projeto não fornecido']);
    exit();
}

$projeto_id = intval($_POST['id']);
$user_id = $_SESSION['id'];

// Verifica se o projeto pertence ao usuário
$stmt = $conn->prepare("SELECT id FROM projetos WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $projeto_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Projeto não encontrado ou você não tem permissão para excluí-lo']);
    exit();
}

// Exclui o projeto
$stmt = $conn->prepare("DELETE FROM projetos WHERE id = ?");
$stmt->bind_param("i", $projeto_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Projeto excluído com sucesso']);
} else {
    echo json_encode(['success' => false, 'message' => 'Erro ao excluir projeto no banco de dados']);
}

$stmt->close();
$conn->close();
?>