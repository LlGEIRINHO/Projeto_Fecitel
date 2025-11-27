<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['id'];
$titulo = $_POST['titulo'];
$descricao = $_POST['descricao'];
$categoria = $_POST['categoria'];

$stmt = $conn->prepare("INSERT INTO projetos (user_id, titulo, descricao, categoria) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $user_id, $titulo, $descricao, $categoria);

if ($stmt->execute()) {
    $_SESSION['alerts'][] = [
        "type" => "success",
        "message" => "Projeto inscrito com sucesso!"
    ];
} else {
    $_SESSION['alerts'][] = [
        "type" => "error",
        "message" => "Erro ao salvar o projeto."
    ];
}

header("Location: index.php");
exit();
