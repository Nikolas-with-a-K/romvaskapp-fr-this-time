// admin.js – statusoversikt og fordeling av rom (administrator).
 
const rader = document.getElementById('status-rader');
const statusFeil = document.getElementById('status-feil');
const skjema = document.getElementById('tildel-skjema');
const tildelMelding = document.getElementById('tildel-melding');
 
const STATUSTEKST = { vasket: 'Vasket', gjenstar: 'Gjenstår', forsinket: 'Forsinket' };
 
function visTildelMelding(tekst, type = 'feil') {
    tildelMelding.textContent = tekst;
    tildelMelding.className = 'melding' + (type === 'info' ? ' info' : '');
    tildelMelding.hidden = false;
}
 
function formaterDato(dato) {
    return new Date(dato + 'T00:00:00').toLocaleDateString('nb-NO');
}
 
function formaterTid(tid) {
    return new Date(tid.replace(' ', 'T')).toLocaleString('nb-NO', {
        dateStyle: 'short',
        timeStyle: 'short',
    });
}
 
function lagCelle(tekst) {
    const td = document.createElement('td');
    td.textContent = tekst; // textContent (ikke innerHTML) hindrer at navn kan kjøre som HTML
    return td;
}
 
async function lastStatus() {
    statusFeil.hidden = true;
    try {
        const respons = await fetch('api/status.php');
        const data = await respons.json();
        if (!respons.ok) {
            statusFeil.textContent = data.feil || 'Kunne ikke hente status.';
            statusFeil.hidden = false;
            return;
        }
        tegnTabell(data.tildelinger);
    } catch (feil) {
        statusFeil.textContent = 'Fikk ikke kontakt med serveren.';
        statusFeil.hidden = false;
    }
}
 
function tegnTabell(tildelinger) {
    const tall = { vasket: 0, gjenstar: 0, forsinket: 0 };
    rader.replaceChildren();
 
    if (tildelinger.length === 0) {
        const tr = document.createElement('tr');
        const td = lagCelle('Ingen tildelinger ennå.');
        td.colSpan = 6;
        tr.appendChild(td);
        rader.appendChild(tr);
    }
 
    for (const t of tildelinger) {
        tall[t.status]++;
        const tr = document.createElement('tr');
        tr.appendChild(lagCelle(t.rom));
        tr.appendChild(lagCelle(t.plassering));
        tr.appendChild(lagCelle(formaterDato(t.dato)));
        tr.appendChild(lagCelle(t.renholder));
 
        const statusCelle = document.createElement('td');
        const merke = document.createElement('span');
        merke.className = 'status status-' + t.status;
        merke.textContent = STATUSTEKST[t.status];
        statusCelle.appendChild(merke);
        tr.appendChild(statusCelle);
 
        tr.appendChild(lagCelle(
            t.vasket_tid ? formaterTid(t.vasket_tid) + ' av ' + t.vasket_av : '–'
        ));
        rader.appendChild(tr);
    }
 
    document.getElementById('antall-vasket').textContent = tall.vasket;
    document.getElementById('antall-gjenstar').textContent = tall.gjenstar;
    document.getElementById('antall-forsinket').textContent = tall.forsinket;
}
 
skjema.addEventListener('submit', async (e) => {
    e.preventDefault();
    tildelMelding.hidden = true;
 
    const rom_id = skjema.rom_id.value;
    const renholder_id = skjema.renholder_id.value;
    const dato = skjema.dato.value;
 
    if (!rom_id || !renholder_id || !dato) {
        visTildelMelding('Velg rom, renholder og dato.');
        return;
    }
 
    try {
        const respons = await fetch('api/tildel.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ rom_id, renholder_id, dato }),
        });
        const data = await respons.json();
 
        if (respons.ok) {
            visTildelMelding('Rommet er fordelt.', 'info');
            skjema.rom_id.value = '';
            lastStatus();
        } else {
            visTildelMelding(data.feil || 'Kunne ikke fordele rommet.');
        }
    } catch (feil) {
        visTildelMelding('Fikk ikke kontakt med serveren.');
    }
});
 
lastStatus();
 