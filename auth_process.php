<?php

session_start();
require_once 'config.php';

if (isset($_POST['register_btn'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check_email = $conn->query("SELECT email FROM users WHERE email = '$email'");
    if($check_email->num_rows > 0) {
        $_SESSION['alerts'][] = [
            'type' => 'error',
            'message' => 'Email já está registrado!'
        ];
        $_SESSION['active_form'] = 'register';
    } else {
        $conn->query("INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')");
        $_SESSION['alerts'][] = [
            'type' => 'success',
            'message' => 'Cadastro bem sucedido'
        ];
        $_SESSION['active_form'] = 'login';
    }

    header('location: index.php');
    exit();
}

if (isset($_POST['login_btn'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");
    $user = $result->num_rows > 0 ? $result->fetch_assoc() : null;

    if ($user && password_verify($password, $user['password'])) {

        // ❗❗❗ AQUI É O QUE FALTAVA
        $_SESSION['id'] = $user['id']; 

        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];

        $_SESSION['alerts'][] = [
            'type' => 'success', 
            'message' => 'Login bem sucedido'
        ];

    } else {
        $_SESSION['alerts'][] = [
            'type' => 'error',
            'message' => 'Email ou Senha incorreto!'
        ];
        $_SESSION['active_form'] = 'login';
    }

    header('Location: index.php');
    exit();
}
?>
