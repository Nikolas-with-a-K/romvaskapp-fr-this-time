// app.js – JavaScript for forsiden (innlogging).
 
const skjema = document.getElementById('login-skjema');
const melding = document.getElementById('melding');
const passordFelt = document.getElementById('passord');
const visKnapp = document.getElementById('vis-passord');
 
function visMelding(tekst, type = 'feil') {
    melding.textContent = tekst;
    melding.className = 'melding' + (type === 'info' ? ' info' : '');
    melding.hidden = false;
}
 
// Vis/skjul passord
visKnapp.addEventListener('click', () => {
    const skjult = passordFelt.type === 'password';
    passordFelt.type = skjult ? 'text' : 'password';
    visKnapp.textContent = skjult ? 'Skjul' : 'Vis';
    visKnapp.setAttribute('aria-pressed', String(skjult));
});
 
skjema.addEventListener('submit', async (e) => {
    e.preventDefault();
    melding.hidden = true;
 
    const brukernavn = skjema.brukernavn.value.trim();
    const passord = skjema.passord.value;
 
    if (!brukernavn || !passord) {
        visMelding('Fyll inn både brukernavn og passord.');
        return;
    }
 
    try {
        const respons = await fetch('api/login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ brukernavn, passord }),
        });
        const data = await respons.json();
 
        if (respons.ok && data.redirect) {
            window.location.href = data.redirect; // serveren bestemmer hvilken side
        } else {
            visMelding(data.feil || 'Innloggingen feilet.');
        }
    } catch (feil) {
        visMelding('Fikk ikke kontakt med serveren.');
    }
});
 