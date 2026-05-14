lucide.createIcons();

/* MODAL */
function openModal() {
    document.getElementById("modal").classList.add("active");
}

function closeModal() {
    document.getElementById("modal").classList.remove("active");
}

function showRegister() {
    document.getElementById("loginForm").style.display = "none";
    document.getElementById("registerForm").style.display = "block";
}

function showLogin() {
    document.getElementById("registerForm").style.display = "none";
    document.getElementById("loginForm").style.display = "block";
}

/* DROPDOWN */
document.addEventListener("DOMContentLoaded", () => {
    const toggle = document.getElementById("userToggle");
    const menu = document.getElementById("dropdownMenu");

    if (toggle) {
        toggle.addEventListener("click", (e) => {
            e.stopPropagation();
            menu.classList.toggle("active");
        });
    }

    document.addEventListener("click", () => {
        if (menu) menu.classList.remove("active");
    });
});

/* TOAST */
function showToast(message, isError = false) {
    const toast = document.getElementById("toast");
    toast.textContent = message;

    toast.classList.remove("error");
    if (isError) toast.classList.add("error");

    toast.classList.add("show");

    setTimeout(() => {
        toast.classList.remove("show");
    }, 3000);
}

/* GAME LOGIC */
let score = 0;
const isLoggedIn = document.body.dataset.loggedIn === "1";
let hasShownNoLoginWarning = sessionStorage.getItem("nologinWarningShown") === "1";

function showNoLogin() {
    document.getElementById("nologinModal").classList.add("active");
    hasShownNoLoginWarning = true;
    sessionStorage.setItem("nologinWarningShown", "1");
}

function closeNoLogin() {
    document.getElementById("nologinModal").classList.remove("active");
}

function clickCard(side) {
    if (!isLoggedIn && !hasShownNoLoginWarning) {
        showNoLogin();
        return;
    }

    const cards = document.querySelectorAll(".card:not(.vs)");
    const leftCard = cards[0];
    const rightCard = cards[1];

    const leftNum = parseInt(leftCard.dataset.numero);
    const rightNum = parseInt(rightCard.dataset.numero);

    const leftId = parseInt(leftCard.dataset.id);
    const rightId = parseInt(rightCard.dataset.id);

    let chosenNum = side === "left" ? leftNum : rightNum;
    let otherNum = side === "left" ? rightNum : leftNum;

    let chosenId = side === "left" ? leftId : rightId;
    let otherId = side === "left" ? rightId : leftId;

    leftCard.querySelector(".card-number").textContent = leftNum;
    rightCard.querySelector(".card-number").textContent = rightNum;

    leftCard.querySelector(".card-number").style.opacity = "1";
    rightCard.querySelector(".card-number").style.opacity = "1";

    setTimeout(() => {

        if (chosenNum >= otherNum) {

            // AUMENTA LO SCORE
            score++;
            document.querySelector(".score").textContent = "Score: " + score;

            const alreadyShown = sessionStorage.getItem("shown_" + chosenId) === "1";

            if (alreadyShown) {
                replaceCharacter(side, chosenId);
            } else {
                replaceCharacter(side === "left" ? "right" : "left", otherId);
            }

            sessionStorage.setItem("shown_" + chosenId, "1");

        } else {
            showGameOver(score);
        }


    }, 1000);
}

function replaceCharacter(side, keepId) {
    fetch("getNewCharacter.php?keep=" + keepId)
        .then(res => res.json())
        .then(data => {

            const cards = document.querySelectorAll(".card:not(.vs)");
            const card = side === "left" ? cards[0] : cards[1];

            card.dataset.id = data.ID;
            card.dataset.numero = data.numero;

            card.querySelector(".card-name").textContent = data.nome + " " + data.cognome;
            card.querySelector(".card-desc").textContent = data.descrizione;
            card.querySelector(".card-img").src = "../Foto/" + data.ID + ".jpg";

            card.querySelector(".card-number").style.opacity = "0";
        });
}

function showGameOver(finalScore) {

    saveRecord(finalScore);

    document.getElementById("go-points").textContent = finalScore;
    document.getElementById("gameoverModal").classList.add("active");
}

function saveRecord(score) {
    fetch("saveRecord.php?score=" + score);
}


