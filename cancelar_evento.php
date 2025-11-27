<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['email'])) {
    echo "erro";
    exit();
}

if (!isset($_POST['id'])) {
    echo "erro";
    exit();
}

$inscricao_id = intval($_POST['id']);

$sql = "DELETE FROM inscricoes WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $inscricao_id);
$stmt->execute();

echo "ok";

