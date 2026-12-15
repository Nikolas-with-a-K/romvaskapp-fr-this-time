// app.js – JavaScript for forsiden.
// Innloggingen kobles til PHP-API-et (api/login.php) i neste steg.
 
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
 
    // TODO: send til api/login.php med fetch() og send brukeren videre etter rolle.
    visMelding('Innloggingen er ikke koblet til serveren ennå.', 'info');
});
 