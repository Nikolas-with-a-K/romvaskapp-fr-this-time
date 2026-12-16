// renholder.js – viser dagens rom og lar renholderen markere dem som vasket.
 
const liste = document.getElementById('rom-liste');
const oppsummering = document.getElementById('oppsummering');
const feil = document.getElementById('feil');
 
const STATUSTEKST = { vasket: 'Vasket', gjenstar: 'Gjenstår', forsinket: 'Forsinket' };
 
function visFeil(tekst) {
    feil.textContent = tekst;
    feil.hidden = false;
}
 
function formaterDato(dato) {
    return new Date(dato + 'T00:00:00').toLocaleDateString('nb-NO');
}
 
function formaterKlokkeslett(tid) {
    return new Date(tid.replace(' ', 'T')).toLocaleTimeString('nb-NO', {
        hour: '2-digit',
        minute: '2-digit',
    });
}
 
async function lastRom() {
    feil.hidden = true;
    try {
        const respons = await fetch('api/dagens_rom.php');
        const data = await respons.json();
        if (!respons.ok) {
            visFeil(data.feil || 'Kunne ikke hente rommene.');
            return;
        }
        tegnListe(data.rom);
    } catch (e) {
        visFeil('Fikk ikke kontakt med serveren.');
    }
}
 
function tegnListe(rom) {
    liste.replaceChildren();
 
    const igjen = rom.filter((r) => r.status !== 'vasket').length;
    if (rom.length === 0) {
        oppsummering.textContent = 'Du har ingen rom å vaske i dag.';
    } else if (igjen === 0) {
        oppsummering.textContent = 'Alle rommene dine er vasket.';
    } else {
        oppsummering.textContent = igjen + ' av ' + rom.length + ' rom gjenstår.';
    }
 
    for (const r of rom) {
        const li = document.createElement('li');
        li.className = 'rom-kort';
 
        const tekst = document.createElement('div');
        const navn = document.createElement('strong');
        navn.className = 'rom-navn';
        navn.textContent = r.rom;               // textContent: aldri innerHTML med data
        const sted = document.createElement('span');
        sted.className = 'rom-sted';
        sted.textContent = r.plassering;
        tekst.append(navn, sted);
 
        const merke = document.createElement('span');
        merke.className = 'status status-' + r.status;
        merke.textContent = STATUSTEKST[r.status];
        tekst.appendChild(merke);
 
        if (r.status === 'forsinket') {
            const info = document.createElement('span');
            info.className = 'rom-sted';
            info.textContent = 'Skulle vært vasket ' + formaterDato(r.dato);
            tekst.appendChild(info);
        }
        if (r.status === 'vasket') {
            const info = document.createElement('span');
            info.className = 'rom-sted';
            info.textContent = 'Vasket kl. ' + formaterKlokkeslett(r.vasket_tid);
            tekst.appendChild(info);
        }
 
        li.appendChild(tekst);
 
        if (r.status !== 'vasket') {
            const knapp = document.createElement('button');
            knapp.type = 'button';
            knapp.className = 'primaer vask-knapp';
            knapp.textContent = 'Marker som vasket';
            knapp.addEventListener('click', () => markerVasket(r, knapp));
            li.appendChild(knapp);
        }
 
        liste.appendChild(li);
    }
}
 
async function markerVasket(r, knapp) {
    // Bekreftelse, så man ikke trykker feil på mobil (det finnes ingen angre-knapp ennå)
    if (!confirm('Marker rom ' + r.rom + ' som vasket?')) {
        return;
    }
 
    feil.hidden = true;
    knapp.disabled = true;
 
    try {
        const respons = await fetch('api/marker_vasket.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ tildeling_id: r.id }),
        });
        const data = await respons.json();
 
        if (respons.ok) {
            lastRom();
        } else {
            visFeil(data.feil || 'Kunne ikke markere rommet.');
            knapp.disabled = false;
        }
    } catch (e) {
        visFeil('Fikk ikke kontakt med serveren.');
        knapp.disabled = false;
    }
}
 
lastRom();
 