<?php
session_start();

if (!isset($_SESSION['id'])) {
    $_SESSION['redirect_after_login'] = "inscricao.php";
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Inscrição do Projeto</title>

<style>
    body {
        margin: 0;
        padding: 0;
        background: #0b1a33; /* Azul marinho */
        font-family: Arial, Helvetica, sans-serif;
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }

    .container {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        padding: 40px;
        border-radius: 12px;
        width: 100%;
        max-width: 500px;
        box-shadow: 0 0 20px rgba(0,0,0,0.4);
        backdrop-filter: blur(8px);
        animation: fadeIn 0.4s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    h1 {
        text-align: center;
        margin-bottom: 25px;
        font-size: 26px;
        letter-spacing: 1px;
    }

    label {
        font-size: 16px;
        margin-bottom: 5px;
        display: block;
        font-weight: 500;
    }

    input, textarea {
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        border: none;
        outline: none;
        font-size: 15px;
        margin-bottom: 20px;
        background: rgba(255,255,255,0.15);
        color: white;
        transition: 0.2s;
    }

    input:focus, textarea:focus {
        background: rgba(255,255,255,0.25);
    }

    textarea {
        height: 120px;
        resize: none;
    }

    button {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 8px;
        background: #1d5bff;
        color: white;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.25s;
        letter-spacing: 0.5px;
    }

    button:hover {
        background: #3d74ff;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }
</style>

</head>
<body>

<div class="container">

<h1>Inscrever Projeto</h1>

<form action="salvar_projeto.php" method="POST">
    <label>Título do Projeto:</label>
    <input type="text" name="titulo" required>

    <label>Descrição:</label>
    <textarea name="descricao" required></textarea>

    <label>Área / Categoria:</label>
    <input type="text" name="categoria" required>

    <button type="submit">Enviar Projeto</button>
</form>

</div>

</body>
</html>
