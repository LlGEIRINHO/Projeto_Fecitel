<?php
// subscribe.php
session_start();
require_once 'config.php';

if (!isset($_SESSION['id'])) {
    echo "not_logged";
    exit();
}

$user_id = intval($_SESSION['id']);
$event_id = intval($_POST['event_id'] ?? 0);

if ($event_id <= 0) {
    echo "error";
    exit();
}

// Verifica se evento existe
$stmt = $conn->prepare("SELECT id FROM eventos WHERE id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
    echo "error";
    exit();
}

// Verifica se já está inscrito
$stmt = $conn->prepare("SELECT id FROM inscricoes WHERE user_id = ? AND evento_id = ?");
$stmt->bind_param("ii", $user_id, $event_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    echo "already";
    exit();
}

// Inserir inscrição
$stmt = $conn->prepare("INSERT INTO inscricoes (user_id, evento_id) VALUES (?, ?)");
$stmt->bind_param("ii", $user_id, $event_id);

if ($stmt->execute()) {
    echo "ok";
} else {
    echo "error";
}
