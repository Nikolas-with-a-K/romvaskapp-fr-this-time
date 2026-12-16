// brukere.js – liste over brukere, opprette nye og aktivere/deaktivere (administrator).
 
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
 
function visListeFeil(tekst) {
    listeFeil.textContent = tekst;
    listeFeil.hidden = false;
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
            visListeFeil(data.feil || 'Kunne ikke hente brukere.');
            return;
        }
        tegnTabell(data.brukere, data.meg);
    } catch (feil) {
        visListeFeil('Fikk ikke kontakt med serveren.');
    }
}
 
function tegnTabell(brukere, megId) {
    rader.replaceChildren();
    for (const b of brukere) {
        const erAktiv = Number(b.aktiv) === 1;
        const tr = document.createElement('tr');
        tr.appendChild(lagCelle(b.navn));
        tr.appendChild(lagCelle(b.brukernavn));
        tr.appendChild(lagCelle(ROLLETEKST[b.rolle] || b.rolle));
        tr.appendChild(lagCelle(erAktiv ? 'Aktiv' : 'Deaktivert'));
 
        const knappCelle = document.createElement('td');
        if (Number(b.id) === megId) {
            knappCelle.textContent = '(deg)'; // man kan ikke deaktivere seg selv
        } else {
            const knapp = document.createElement('button');
            knapp.type = 'button';
            knapp.className = 'sekundaer liten';
            knapp.textContent = erAktiv ? 'Deaktiver' : 'Aktiver';
            knapp.addEventListener('click', () => settAktiv(b, !erAktiv, knapp));
            knappCelle.appendChild(knapp);
        }
        tr.appendChild(knappCelle);
 
        rader.appendChild(tr);
    }
}
 
async function settAktiv(b, aktiv, knapp) {
    if (!aktiv && !confirm('Deaktivere ' + b.navn + '? Brukeren mister tilgangen med en gang.')) {
        return;
    }
    listeFeil.hidden = true;
    knapp.disabled = true;
 
    try {
        const respons = await fetch('api/bruker_aktiv.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ bruker_id: b.id, aktiv }),
        });
        const data = await respons.json();
        if (respons.ok) {
            lastBrukere();
        } else {
            visListeFeil(data.feil || 'Kunne ikke endre brukeren.');
            knapp.disabled = false;
        }
    } catch (feil) {
        visListeFeil('Fikk ikke kontakt med serveren.');
        knapp.disabled = false;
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
 