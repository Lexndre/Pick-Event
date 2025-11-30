const finalText = "BIENTOT DISPONIBLE";
const chars = "ABCopqrstuvDEFGHI56789@#&JKLMNOPQRhijklSTUV34éWXYZabcdefgmnwxyz012èàç?!";
const duration = 5000; // 5 secondes
const revealInterval = duration / finalText.length; // Temps entre 2 lettres révélées

//const el = document.getElementById("texte");
const els = document.querySelectorAll(".texte");
Array.from(els).forEach(el => {
    let revealedCount = 0;

    function randomChar() {
        return chars[Math.floor(Math.random() * chars.length)];
    }

    function render() {
        let result = "";

        for (let i = 0; i < finalText.length; i++) {
            if (i < revealedCount) {
                result += finalText[i]; // lettre révélée définitivement
            } else if (finalText[i] === " ") {
                result += " ";
            } else {
                result += randomChar(); // lettre encore aléatoire
            }
        }
        el.textContent = result;
    }

    // Animation glitch (toutes les 50ms)
    const glitch = setInterval(render, 50);

    // Révélation des lettres une par une
    const reveal = setInterval(() => {
        revealedCount++;
        if (revealedCount > finalText.length) {
            clearInterval(reveal);
            clearInterval(glitch);
        }
    }, revealInterval);
})
