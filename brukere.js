// brukere.js – liste over brukere og skjema for å opprette nye (administrator).
 
const rader = document.getElementById('bruker-rader');
const listeFeil = document.getElementById('liste-feil');
const skjema = document.getElementById('bruker-skjema');
const melding = document.getElementById('bruker-melding');
 
const ROLLETEKST = { renholder: 'Renholder', administrator: 'Administrator' };
 
function visMelding(tekst, type = 'feil') {
    melding.textContent = tekst;
    melding.className = 'melding' + (type === 'info' ? ' info' : '');
    melding.hidden = false;
}
 
function lagCelle(tekst) {
    const td = document.createElement('td');
    td.textContent = tekst; // textContent hindrer at navn kan kjøre som HTML
    return td;
}
 
async function lastBrukere() {
    listeFeil.hidden = true;
    try {
        const respons = await fetch('api/brukere_api.php');
        const data = await respons.json();
        if (!respons.ok) {
            listeFeil.textContent = data.feil || 'Kunne ikke hente brukere.';
            listeFeil.hidden = false;
            return;
        }
        rader.replaceChildren();
        for (const b of data.brukere) {
            const tr = document.createElement('tr');
            tr.appendChild(lagCelle(b.navn));
            tr.appendChild(lagCelle(b.brukernavn));
            tr.appendChild(lagCelle(ROLLETEKST[b.rolle] || b.rolle));
            tr.appendChild(lagCelle(Number(b.aktiv) === 1 ? 'Aktiv' : 'Deaktivert'));
            rader.appendChild(tr);
        }
    } catch (feil) {
        listeFeil.textContent = 'Fikk ikke kontakt med serveren.';
        listeFeil.hidden = false;
    }
}
 
skjema.addEventListener('submit', async (e) => {
    e.preventDefault();
    melding.hidden = true;
 
    const navn = skjema.navn.value.trim();
    const brukernavn = skjema.brukernavn.value.trim();
    const passord = skjema.passord.value;
    const rolle = skjema.rolle.value;
 
    if (!navn || !brukernavn || !passord) {
        visMelding('Fyll inn navn, brukernavn og passord.');
        return;
    }
 
    try {
        const respons = await fetch('api/brukere_api.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ navn, brukernavn, passord, rolle }),
        });
        const data = await respons.json();
 
        if (respons.ok) {
            visMelding('Brukeren er opprettet.', 'info');
            skjema.reset();
            lastBrukere();
        } else {
            visMelding(data.feil || 'Kunne ikke opprette brukeren.');
        }
    } catch (feil) {
        visMelding('Fikk ikke kontakt med serveren.');
    }
});
 
lastBrukere();
 