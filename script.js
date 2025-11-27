const authModal = document.querySelector('.auth-modal');
const loginLink = document.querySelector('.login-link');
const registerLink = document.querySelector('.register-link');
const loginBtnModal = document.querySelector('.login-btn-modal');
const closeBtnModal = document.querySelector('.close-btn-modal');
const profileBox = document.querySelector('.profile-box');
const avatarCircle = document.querySelector('.avatar-circle');
const alertBox = document.querySelector('.alert-box');

if (registerLink) registerLink.addEventListener('click', (e) => {
    e.preventDefault();
    authModal.classList.add('slide');
    authModal.classList.add('show');
});
if (loginLink) loginLink.addEventListener('click', (e) => {
    e.preventDefault();
    authModal.classList.remove('slide');
    authModal.classList.add('show');
});

if (loginBtnModal) loginBtnModal.addEventListener('click', () => authModal.classList.add('show'));
if (closeBtnModal) closeBtnModal.addEventListener('click', () => authModal.classList.remove('show', 'slide'));

if (avatarCircle && profileBox) avatarCircle.addEventListener('click', () => profileBox.classList.toggle('show'));

if (alertBox) {
    setTimeout(() => alertBox.classList.add('show'), 50);
    setTimeout(() => {
        alertBox.classList.remove('show');
        setTimeout(() => alertBox.remove(), 1000);
    }, 6000);
}


function subscribeActivity(id) {
    fetch("subscribe.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "event_id=" + encodeURIComponent(id)
    })
    .then(res => res.text())
    .then(msg => {
        if (msg === "not_logged") {
            authModal.classList.add("show");
        } else if (msg === "already") {
            alert("Você já está inscrito neste evento!");
        } else if (msg === "ok") {
            alert("Inscrição realizada com sucesso!");
        } else {
            alert("Erro ao se inscrever.");
        }
    })
    .catch(() => alert("Erro ao processar inscrição."));
}

document.addEventListener("click", function(e) {
    if (e.target.classList.contains("subscribe-btn") && e.target.dataset.id) {
        subscribeActivity(e.target.dataset.id);
    }
});




