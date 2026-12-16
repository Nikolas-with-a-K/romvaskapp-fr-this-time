// rom.js – liste over rom, legge til rom og aktivere/deaktivere (administrator).
 
const rader = document.getElementById('rom-rader');
const listeFeil = document.getElementById('liste-feil');
const skjema = document.getElementById('rom-skjema');
const melding = document.getElementById('rom-melding');
 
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
 
async function lastRom() {
    listeFeil.hidden = true;
    try {
        const respons = await fetch('api/rom_api.php');
        const data = await respons.json();
        if (!respons.ok) {
            listeFeil.textContent = data.feil || 'Kunne ikke hente rom.';
            listeFeil.hidden = false;
            return;
        }
        tegnTabell(data.rom);
    } catch (feil) {
        listeFeil.textContent = 'Fikk ikke kontakt med serveren.';
        listeFeil.hidden = false;
    }
}
 
function tegnTabell(rom) {
    rader.replaceChildren();
    for (const r of rom) {
        const erAktiv = Number(r.aktiv) === 1;
        const tr = document.createElement('tr');
        tr.appendChild(lagCelle(r.navn));
        tr.appendChild(lagCelle(r.plassering));
        tr.appendChild(lagCelle('Hver ' + r.vaskefrekvens_dager + '. dag'));
        tr.appendChild(lagCelle(erAktiv ? 'Aktiv' : 'Deaktivert'));
 
        const knappCelle = document.createElement('td');
        const knapp = document.createElement('button');
        knapp.type = 'button';
        knapp.className = 'sekundaer liten';
        knapp.textContent = erAktiv ? 'Deaktiver' : 'Aktiver';
        knapp.addEventListener('click', () => settAktiv(r, !erAktiv, knapp));
        knappCelle.appendChild(knapp);
        tr.appendChild(knappCelle);
 
        rader.appendChild(tr);
    }
}
 
async function settAktiv(r, aktiv, knapp) {
    if (!aktiv && !confirm('Deaktivere rom ' + r.navn + '? Det forsvinner fra renholdernes lister.')) {
        return;
    }
    listeFeil.hidden = true;
    knapp.disabled = true;
 
    try {
        const respons = await fetch('api/rom_aktiv.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ rom_id: r.id, aktiv }),
        });
        const data = await respons.json();
        if (respons.ok) {
            lastRom();
        } else {
            listeFeil.textContent = data.feil || 'Kunne ikke endre rommet.';
            listeFeil.hidden = false;
            knapp.disabled = false;
        }
    } catch (feil) {
        listeFeil.textContent = 'Fikk ikke kontakt med serveren.';
        listeFeil.hidden = false;
        knapp.disabled = false;
    }
}
 
skjema.addEventListener('submit', async (e) => {
    e.preventDefault();
    melding.hidden = true;
 
    const navn = skjema.navn.value.trim();
    const plassering = skjema.plassering.value.trim();
    const vaskefrekvens_dager = Number(skjema.vaskefrekvens_dager.value);
 
    if (!navn || !plassering || !vaskefrekvens_dager) {
        visMelding('Fyll inn romnavn, plassering og vaskefrekvens.');
        return;
    }
 
    try {
        const respons = await fetch('api/rom_api.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ navn, plassering, vaskefrekvens_dager }),
        });
        const data = await respons.json();
 
        if (respons.ok) {
            visMelding('Rommet er lagt til.', 'info');
            skjema.reset();
            lastRom();
        } else {
            visMelding(data.feil || 'Kunne ikke legge til rommet.');
        }
    } catch (feil) {
        visMelding('Fikk ikke kontakt med serveren.');
    }
});
 
lastRom();
 