<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['id'];

$sql = "
SELECT id, titulo, categoria, descricao, criado_em
FROM projetos
WHERE user_id = ?
ORDER BY criado_em DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Meus Projetos</title>

<style>
body {
    margin: 0;
    padding: 40px 20px;
    font-family: "Poppins", Arial, sans-serif;
    color: white;
    background: linear-gradient(135deg, #0b1a33, #0d2347);
}

/* Título */
h1 {
    text-align: center;
    font-size: 34px;
    font-weight: 700;
    margin-bottom: 40px;
}

.projetos-container {
    max-width: 1100px;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 30px;
}

.projeto-card {
    background: rgba(255,255,255,0.12);
    padding: 25px;
    border-radius: 16px;
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,0.18);
    transition: .25s;
    box-shadow: 0 4px 20px #00000040;
    position: relative;
}

.projeto-card:hover {
    transform: translateY(-5px);
    box-shadow: 0px 8px 30px #00000060;
}

.projeto-card h2 {
    color: #66b8ff;
    font-size: 22px;
    margin-bottom: 10px;
    padding-right: 40px;
}

.projeto-info {
    font-size: 15px;
    margin: 6px 0;
    opacity: .85;
}

.excluir-btn {
    position: absolute;
    top: 20px;
    right: 20px;
    background: #ff4757;
    color: white;
    border: none;
    border-radius: 6px;
    width: 32px;
    height: 32px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    transition: all 0.3s ease;
}

.excluir-btn:hover {
    background: #ff3742;
    transform: scale(1.1);
}

.no-projects {
    text-align: center;
    font-size: 20px;
    background: rgba(255,255,255,0.15);
    padding: 25px;
    border-radius: 12px;
    max-width: 500px;
    margin: 40px auto;
}

.voltar-btn {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 22px;
    background: #1d5bff;
    color: white;
    font-size: 16px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.25s;
}

.voltar-btn:hover {
    background: #3d74ff;
    transform: scale(1.05);
}

.confirm-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    backdrop-filter: blur(5px);
}

.confirm-box {
    background: #1e2a47;
    padding: 30px;
    border-radius: 12px;
    text-align: center;
    max-width: 400px;
    width: 90%;
    border: 1px solid rgba(255,255,255,0.1);
}

.confirm-buttons {
    margin-top: 20px;
    display: flex;
    gap: 15px;
    justify-content: center;
}

.confirm-btn {
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s;
}

.confirm-yes {
    background: #ff4757;
    color: white;
}

.confirm-yes:hover {
    background: #ff3742;
}

.confirm-no {
    background: #4a5568;
    color: white;
}

.confirm-no:hover {
    background: #5a6578;
}
</style>

</head>
<body>

<h1>Meus Projetos Inscritos</h1>

<?php if ($result->num_rows == 0): ?>
    <div class="no-projects">
        Você ainda não enviou nenhum projeto.
        <br><br>
        <a class="voltar-btn" href="inscricao.php">Enviar projeto</a>
    </div>

<?php else: ?>

<div class="projetos-container">

<?php while ($p = $result->fetch_assoc()): ?>
    <div class="projeto-card" id="projeto-<?= $p['id'] ?>">
        <button class="excluir-btn" onclick="confirmarExclusao(<?= $p['id'] ?>, '<?= htmlspecialchars(addslashes($p['titulo'])) ?>')">
            ×
        </button>
        
        <h2><?= htmlspecialchars($p['titulo']) ?></h2>

        <p class="projeto-info">
            <b>Categoria:</b> <?= htmlspecialchars($p['categoria']) ?>
        </p>

        <p class="projeto-info">
            <b>Descrição:</b><br>
            <?= nl2br(htmlspecialchars($p['descricao'])) ?>
        </p>

        <p class="projeto-info">
            <b>Enviado em:</b> <?= date("d/m/Y H:i", strtotime($p['criado_em'])) ?>
        </p>
    </div>
<?php endwhile; ?>

</div>

<?php endif; ?>

<!-- Modal de confirmação -->
<div id="confirmModal" class="confirm-modal" style="display: none;">
    <div class="confirm-box">
        <h3>Confirmar Exclusão</h3>
        <p id="confirmMessage">Tem certeza que deseja excluir este projeto?</p>
        <div class="confirm-buttons">
            <button class="confirm-btn confirm-yes" id="confirmYes">Sim, Excluir</button>
            <button class="confirm-btn confirm-no" id="confirmNo">Cancelar</button>
        </div>
    </div>
</div>

<script>
let projetoParaExcluir = null;

function confirmarExclusao(projetoId, tituloProjeto) {
    projetoParaExcluir = projetoId;
    const modal = document.getElementById('confirmModal');
    const message = document.getElementById('confirmMessage');
    
    message.textContent = `Tem certeza que deseja excluir o projeto "${tituloProjeto}"?`;
    modal.style.display = 'flex';
}

// Event listeners para os botões do modal
document.getElementById('confirmYes').addEventListener('click', function() {
    if (projetoParaExcluir) {
        excluirProjeto(projetoParaExcluir);
    }
    fecharModal();
});

document.getElementById('confirmNo').addEventListener('click', fecharModal);

// Fechar modal ao clicar fora
document.getElementById('confirmModal').addEventListener('click', function(e) {
    if (e.target === this) {
        fecharModal();
    }
});

function fecharModal() {
    document.getElementById('confirmModal').style.display = 'none';
    projetoParaExcluir = null;
}

function excluirProjeto(projetoId) {
    fetch('excluir_projeto.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'id=' + projetoId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove o card do projeto da tela
            const card = document.getElementById('projeto-' + projetoId);
            if (card) {
                card.style.opacity = '0';
                card.style.transform = 'translateX(100px)';
                setTimeout(() => {
                    card.remove();
                    // Verifica se não há mais projetos
                    if (document.querySelectorAll('.projeto-card').length === 0) {
                        location.reload(); // Recarrega para mostrar a mensagem "nenhum projeto"
                    }
                }, 300);
            }
            
            // Mostra mensagem de sucesso
            alert('Projeto excluído com sucesso!');
        } else {
            alert('Erro ao excluir projeto: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao excluir projeto.');
    });
}
</script>

</body>
</html>