<?php

session_start();

$name        = $_SESSION['name'] ?? null;
$email       = $_SESSION['email'] ?? null;
$user_id     = $_SESSION['id'] ?? null;
$alerts      = $_SESSION['alerts'] ?? [];
$active_form = $_SESSION['active_form'] ?? '';

$_SESSION = [];

if ($name)    $_SESSION['name'] = $name;
if ($email)   $_SESSION['email'] = $email;
if ($user_id) $_SESSION['id']    = $user_id;

?>

<!DOCTYPE html>
<html lang='pt-br'>

<head>
    <meta charset="utf-8">
    <title>FECITEL-IFMS-2025</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href='https://cdn.boxicons.com/3.0.3/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <a href="#home" class="logo"><img src="logo.png" alt="" style='width: 150px; height: auto;'></a>

        <nav>
            <a href="#about">Sobre</a>
            <a href="#events">Inscrições</a>
            <a href="#locale">Local</a>
            <a href="#projects">Projetos</a>
        </nav>

        <div class="user-auth">
            <?php if (!empty($name)): ?>
                <div class="profile-box">
                    <div class="avatar-circle"><?= strtoupper($name[0]); ?></div>
                    <div class="dropdown">
                        <a href="meus_eventos.php">Meus Eventos</a>
                        <a href="logout.php">Sair</a>
                    </div>
                </div>
            <?php else: ?>
                <button type="button" class="login-btn-modal">Login</button>
            <?php endif; ?>
        </div>
    </header>

    <section id='home' class="page-section">
        <h1>Bem Vindo(a) <?= $name ?? 'Participante' ?>!</h1>
    </section>

    <section id="about" class="page-section">
        <h2 class="section-title">Sobre o Evento</h2>
        <div class="about-content">
            <p>O FECITEL-IFMS 2025 é a maior feira de ciência e tecnologia do Instituto Federal de Mato Grosso do Sul, reunindo estudantes, pesquisadores e profissionais para compartilhar conhecimentos e inovações.</p>
            <p>Este ano, o evento conta com palestras, workshops, competições e exposições que abrangem diversas áreas do conhecimento científico e tecnológico.</p>
            <p>Junte-se a nós nessa jornada de descobertas e inovações!</p>
        </div>
    </section>

    <section id="events" class="page-section">
        <h2 class="section-title">Inscreva aqui o seu projeto para a Fecitel</h2>

        <div class="activities-grid" style="display: flex; justify-content: center;">
            <button class="subscribe-btn" onclick="inscreverProjeto()">
                Inscreva-se
            </button>

        </div>
    </section>


    <section id="locale" class="page-section">
        <h2 class="section-title">Local</h2>
        <div class="map-container">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3730.678931153942!2d-51.70679859339294!3d-20.76380362027852!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9490986742d159b1%3A0xbcaf71f3adf22558!2sInstituto%20Federal%20de%20Mato%20Grosso%20do%20Sul%20(IFMS)%20-%20Campus%20Tr%C3%AAs%20Lagoas!5e0!3m2!1spt-BR!2sbr!4v1763653198996!5m2!1spt-BR!2sbr"
                width="100%"
                height="300"
                style="border:0; border-radius: 10px;"
                allowfullscreen=""
                loading="lazy">
            </iframe>
        </div>
    </section>

    <section id="projects" class="page-section">
        <h2 class="section-title">Projetos Apresentados - 1 a 4 OUT</h2>
        <div class="projects-grid" id="projects-container">

        </div>
    </section>

    <?php if (!empty($alerts)) : ?>
        <div class="alert-box">
            <?php foreach ($alerts as $alert): ?>
                <div class="alert <?= $alert['type']; ?>">
                    <i class='bx  <?= $alert['type'] === 'success' ? 'bxs-check' : 'bxs-x'; ?>'></i>
                    <span><?= $alert['message']; ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="auth-modal <?= $active_form === 'register' ? 'show slide' : ($active_form === 'login' ? 'show' : ''); ?>">
        <button type="button" class="close-btn-modal"><i class='bx  bx-x'></i> </button>

        <div class="form-box login">
            <h2>Login</h2>
            <form action="auth_process.php" method="POST">
                <div class="input-box">
                    <input type="email" name="email" placeholder="Email" required>
                    <i class='bx  bxs-envelope'></i>
                </div>
                <div class="input-box">
                    <input type="password" name="password" placeholder="Senha" required>
                    <i class='bx  bxs-lock'></i>
                </div>
                <button type="submit" name="login_btn" class="btn">Login</button>
                <p>Não tem uma conta? <a href="#" class="register-link">Cadastre-se</a></p>
            </form>
        </div>

        <div class="form-box register">
            <h2>Cadastrar-se</h2>
            <form action="auth_process.php" method="POST">
                <div class="input-box">
                    <input type="name" name="name" placeholder="Nome" required>
                    <i class='bx  bxs-user'></i>
                </div>
                <div class="input-box">
                    <input type="email" name="email" placeholder="Email" required>
                    <i class='bx  bxs-envelope'></i>
                </div>
                <div class="input-box">
                    <input type="password" name="password" placeholder="Senha" required>
                    <i class='bx  bxs-lock'></i>
                </div>
                <button type="submit" name="register_btn" class="btn">Cadastrar-se</button>
                <p>Já tem uma conta? <a href="#" class="login-link">Login</a></p>
            </form>
        </div>
    </div>

    <script src="script.js"></script>

    <script>
        function subscribeActivity(eventId) {
            fetch("subscribe.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: "event_id=" + eventId
                })
                .then(res => res.text())
                .then(res => {
                    if (res === "not_logged") {
                        alert("Você precisa estar logado para se inscrever.");
                        return;
                    }
                    if (res === "already") {
                        alert("Você já está inscrito neste evento!");
                        return;
                    }
                    if (res === "ok") {
                        alert("Inscrição realizada com sucesso!");
                        return;
                    }
                });
        }

        function inscreverProjeto() {
            fetch("verificar_login.php")
                .then(res => res.text())
                .then(status => {
                    if (status === "logged") {
                        window.location.href = "inscricao.php";
                    } else {
                        // abre o modal
                        authModal.classList.add("show");
                        // salva a intenção
                        sessionStorage.setItem("redirect_after_login", "inscricao.php");
                    }
                });
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            carregarProjetos();
        });

        function carregarProjetos() {
            fetch('carregar_projetos.php')
                .then(response => response.json())
                .then(projetos => {
                    const container = document.getElementById('projects-container');
                    container.innerHTML = '';

                    if (projetos.length === 0) {
                        container.innerHTML = '<p style="text-align: center; grid-column: 1/-1;">Nenhum projeto cadastrado ainda.</p>';
                        return;
                    }

                    projetos.forEach(projeto => {
                        const card = document.createElement('div');
                        card.className = 'project-card';
                        card.innerHTML = `
                    <h3>${projeto.titulo}</h3>
                    <div class="author">Por: ${projeto.autor}</div>
                    <div class="category">${projeto.categoria}</div>
                    <p>${projeto.descricao}</p>
                `;
                        container.appendChild(card);
                    });
                })
                .catch(error => {
                    console.error('Erro ao carregar projetos:', error);
                    document.getElementById('projects-container').innerHTML =
                        '<p style="text-align: center; grid-column: 1/-1;">Erro ao carregar projetos.</p>';
                });
        }
    </script>

</body>

</html>