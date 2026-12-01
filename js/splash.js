/* ==========================================================================
   MOI 2026 · splash.js · APERTURA della Home (solo alla prima visita)

   Una stanza fatta di quadratini (i 13 moduli veri di MOI 2026) su fondo
   bordeaux; sulla parete di fondo il lockup del poster: MATTER OF IDENTITY
   2026 / INTENSIVE WORKSHOP / 30 NOV – 4 DEC. Dal prototipo del Team Web
   (splash-poster.html, variante A "Stanza", 30 nov 2026).

   Chi la apre: js/custom.js, sezione APERTURA, con un import dinamico.
   Così questo file e three.js (js/vendor/) si scaricano SOLO quando
   l'apertura si vede davvero: dalla seconda visita non pesano niente.
   CSS: css/custom.css, sezione "APERTURA (splash)" (classi apertura-...).

   Come si usa (per chi visita):
   - "Entra nel sito", Invio, Esc o un clic ovunque: si entra nella Home
   - scorrere verso il basso: la camera entra nella stanza e poi nella Home
   - bottone "Pausa" / "Riprendi" o Spazio: ferma e riprende il movimento
   - "riduci movimento" del sistema o "Ferma movimento" del footer:
     un'immagine ferma, niente animazioni
   - ?loop=0 nell'indirizzo: il titolo resta fermo dopo l'ingresso

   ECCEZIONE alla regola "niente librerie esterne": three.js, file locale
   nel tema (mai da CDN), approvata dal committente. Vedi docs/design-system.md.
   ========================================================================== */

/* --------------------------------------------------------------------------
   ATOMI · i 13 moduli di MOI 2026 (dal prototipo, senza titoli: qui sono decorazione).
   Ogni modulo è un SVG 53.917 × 53.917 che diventa una casella dell'atlante.
   -------------------------------------------------------------------------- */
const ATOMI = [
  '<rect x="0.609" y="41.014" width="12.309" height="12.294" fill="#dbcdc9"/><rect x="0.61" y="0.608" width="12.309" height="12.294" fill="#dbcdc9"/><rect x="41" y="0.608" width="12.309" height="12.294" fill="#dbcdc9"/><polygon points="31.421,22.496 53.308,22.496 53.308,31.422 31.421,31.422 31.421,53.309 22.495,53.309 22.495,31.422 0.608,31.422 0.608,22.496 22.495,22.496 22.495,0.609 31.421,0.609" fill="#f18221"/><rect x="40.999" y="41.014" width="12.309" height="12.294" fill="#dbcdc9"/>',
  '<rect width="53.917" height="53.917" fill="#f2b61a"/><path d="M44.52 45.121C30.945 31.546 22.972 31.546 9.397 45.121C22.972 31.546 22.972 23.573 9.397 9.998C22.972 23.573 30.945 23.573 44.52 9.998C30.945 23.573 30.945 31.546 44.52 45.121Z" fill="#ea3b5d"/>',
  '<rect x="0" y="35.945" width="17.972" height="17.972" fill="#c63f5d"/><rect x="0" y="17.972" width="17.972" height="17.972" fill="#1ebaab"/><rect x="17.973" y="17.972" width="17.972" height="17.972" fill="#c63f5d"/><rect x="17.973" y="35.945" width="17.972" height="17.972" fill="#1ebaab"/><rect x="35.945" y="17.972" width="17.972" height="17.972" fill="#1ebaab"/><rect x="0" y="0" width="17.972" height="17.972" fill="#c63f5d"/><rect x="17.973" y="0" width="17.972" height="17.972" fill="#1ebaab"/><rect x="35.945" y="0" width="17.972" height="17.972" fill="#c63f5d"/><rect x="35.945" y="35.945" width="17.972" height="17.972" fill="#c63f5d"/>',
  '<rect width="53.917" height="53.917" fill="#f15f65"/><polygon points="26.958,52.715 1.201,26.958 26.958,1.202 52.715,26.958" fill="#c63f5d"/><polygon points="26.958,41.299 12.617,26.958 26.958,12.617 41.299,26.958" fill="#eb0f8d"/>',
  '<rect width="53.917" height="53.917" fill="#dbcdc9"/><polygon points="26.997,53.917 14.519,41.439 26.997,28.961 39.475,41.439" fill="#ea3b5d"/><polygon points="26.92,24.956 14.442,12.478 26.92,0 39.398,12.478" fill="#ea3b5d"/><polygon points="41.439,39.475 28.961,26.997 41.439,14.519 53.917,26.997" fill="#f18221"/>',
  '<path d="M11.032 11.031H42.885V42.884H11.032ZM0.601 0.601H53.316V53.316H0.601Z" fill="#f05151" fill-rule="evenodd"/>',
  '<rect y="0.001" width="53.917" height="53.917" fill="#ea3b5d"/><polygon points="26.959,13.479 13.479,26.958 0,13.479 13.479,0" fill="#f18221"/><polygon points="40.438,26.958 26.959,13.479 40.438,-0.001 53.917,13.479" fill="#f18221"/><polygon points="26.959,40.438 40.437,26.959 53.917,40.438 40.437,53.917" fill="#f18221"/><polygon points="13.479,26.958 26.958,40.437 13.479,53.917 0,40.437" fill="#f18221"/>',
  '<polygon points="23.582,36.683 23.582,53.308 0.671,53.308 0.671,30.412 17.062,30.412 17.062,36.683" fill="#f182b3"/><polygon points="53.246,30.412 53.246,53.308 30.335,53.308 30.335,36.683 36.513,36.683 36.513,30.412" fill="#1ebaab"/><polygon points="23.582,0.609 23.582,17.234 17.062,17.234 17.062,23.52 0.671,23.52 0.671,0.609" fill="#1ebaab"/><polygon points="53.246,0.609 53.246,23.52 36.513,23.52 36.513,17.234 30.335,17.234 30.335,0.609" fill="#f182b3"/>',
  '<rect x="0.674" y="30.407" width="22.905" height="22.905" fill="#eca3c8"/><rect x="0.674" y="0.606" width="22.905" height="22.906" fill="#eca3c8"/><rect x="17.07" y="17.236" width="19.446" height="19.446" fill="#1ebaab"/><rect x="30.338" y="30.407" width="22.905" height="22.905" fill="#eca3c8"/><rect x="30.338" y="0.606" width="22.905" height="22.906" fill="#eca3c8"/>',
  '<rect width="53.917" height="53.917" fill="#f15f65"/><path d="M5.418 18.979L5.418 4.963L23.38 4.963L23.38 18.979C23.38 21.158 21.613 22.925 19.434 22.925L9.364 22.925C7.185 22.925 5.418 21.158 5.418 18.979Z" fill="#f2b61a"/><path d="M30.536 18.979L30.536 4.963L48.498 4.963L48.498 18.979C48.498 21.158 46.731 22.925 44.552 22.925L34.482 22.925C32.303 22.925 30.536 21.158 30.536 18.979Z" fill="#f2b61a"/><path d="M48.498 34.937L48.498 48.953L30.536 48.953L30.536 34.937C30.536 32.758 32.303 30.991 34.482 30.991L44.552 30.991C46.731 30.991 48.498 32.758 48.498 34.937Z" fill="#f2b61a"/><path d="M23.38 34.937L23.38 48.953L5.418 48.953L5.418 34.937C5.418 32.758 7.185 30.991 9.364 30.991L19.434 30.991C21.613 30.991 23.38 32.758 23.38 34.937Z" fill="#f2b61a"/>',
  '<rect width="53.917" height="53.917" fill="#1ebaab"/><path d="M15.651 24.945L4.181 24.945L4.181 4.487L24.639 4.487L24.639 15.957C24.639 20.921 20.615 24.945 15.651 24.945Z" fill="#f2b61a"/><path d="M38.266 24.945L49.736 24.945L49.736 4.487L29.278 4.487L29.278 15.957C29.278 20.921 33.302 24.945 38.266 24.945Z" fill="#f2b61a"/><path d="M38.266 28.972L49.736 28.972L49.736 49.43L29.278 49.43L29.278 37.96C29.278 32.996 33.302 28.972 38.266 28.972Z" fill="#f2b61a"/><path d="M15.651 28.972L4.181 28.972L4.181 49.43L24.639 49.43L24.639 37.96C24.639 32.996 20.615 28.972 15.651 28.972Z" fill="#f2b61a"/>',
  '<polygon points="22.983,26.966 0.593,49.341 0.593,4.576" fill="#f18221"/><polygon points="26.958,30.926 49.348,53.316 4.568,53.316" fill="#f18221"/><polygon points="26.958,22.991 4.568,0.601 49.348,0.601" fill="#f18221"/><polygon points="53.324,4.576 53.324,49.341 30.934,26.966" fill="#f18221"/>',
  '<polygon points="33.858,26.966 53.308,46.416 46.431,53.308 26.966,33.843 7.5,53.308 0.608,46.416 20.074,26.966 0.608,7.501 7.5,0.608 26.966,20.074 46.431,0.608 53.308,7.501" fill="#f15f65"/><rect x="0.61" y="22.411" width="9.096" height="9.096" fill="#e42d27"/><rect x="44.213" y="22.411" width="9.096" height="9.096" fill="#e42d27"/><rect x="22.411" y="0.61" width="9.096" height="9.096" fill="#e42d27"/><rect x="22.411" y="44.213" width="9.096" height="9.096" fill="#e42d27"/>',
];

// Un modulo come indirizzo "data:" (immagine SVG di lato px), per <img> e per l'atlante
const indirizzoAtomo = (interno, lato) => 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(
  `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 53.917 53.917" width="${lato}" height="${lato}">${interno}</svg>`);

// Testi di riserva (italiano): quelli veri arrivano dal template Home, già tradotti (data-apertura-testi)
const TESTI = {
  etichetta: 'Apertura di MOI 2026',
  entra: 'Entra nel sito',
  descrizione: 'Matter of Identity 2026. Intensive workshop, 30 nov – 4 dic 2026, NABA Milano. Invio, Esc o un clic per entrare nel sito; Spazio ferma il movimento.',
  caricamento: 'Caricamento',
  pausa: 'Movimento fermo',
  ripresa: 'Movimento ripreso',
  bottonePausa: 'Pausa',
  bottoneRiprendi: 'Riprendi',
};

let aperta = false;   // una sola apertura alla volta


/* --------------------------------------------------------------------------
   APRI · crea il livello sopra la pagina, poi carica (vedi carica)
   -------------------------------------------------------------------------- */
export function apriApertura(testiDalTemplate) {
  if (aperta) return;
  aperta = true;
  const testi = { ...TESTI, ...testiDalTemplate };
  const radice = document.documentElement;
  const sceltaSalvata = (() => { try { return localStorage.getItem('moi-movimento'); } catch (errore) { return null; } })();
  // Fermo: classe del sito (sistema o "Ferma movimento"), oppure il sistema se chi visita non ha scelto "Riattiva"
  const fermo = radice.classList.contains('movimento-fermo') ||
    (matchMedia('(prefers-reduced-motion: reduce)').matches && sceltaSalvata !== 'libero');
  const ripeti = new URLSearchParams(location.search).get('loop') !== '0';

  // Il livello: dialogo modale con tela 3D, sfumatura dei bordi, caricamento e i due bottoni in basso a destra:
  // "Entra nel sito" (primo nell'HTML, quindi primo con Tab) e "Pausa" / "Riprendi" (aria-pressed)
  const livello = document.createElement('div');
  livello.className = 'apertura';
  livello.setAttribute('role', 'dialog');
  livello.setAttribute('aria-modal', 'true');
  livello.setAttribute('aria-label', testi.etichetta);
  livello.setAttribute('aria-describedby', 'apertura-descrizione');
  livello.innerHTML = `
    <canvas class="apertura-tela" aria-hidden="true"></canvas>
    <div class="apertura-sfumatura" aria-hidden="true"></div>
    <div class="apertura-caricamento" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
      <div class="apertura-griglia" aria-hidden="true"></div>
      <div class="apertura-barra" aria-hidden="true"><span></span></div>
      <p class="apertura-percentuale" aria-hidden="true"></p>
    </div>
    <p class="visually-hidden" id="apertura-descrizione"></p>
    <p class="visually-hidden apertura-annuncio" aria-live="polite"></p>
    <div class="apertura-comandi">
      <button class="apertura-entra" type="button"></button>
      <button class="apertura-pausa" type="button" aria-pressed="false"></button>
    </div>`;
  const $ = classe => livello.querySelector('.apertura-' + classe);
  $('caricamento').setAttribute('aria-label', testi.caricamento);
  livello.querySelector('#apertura-descrizione').textContent = testi.descrizione;
  $('entra').textContent = testi.entra;
  if (fermo) livello.classList.add('apertura-ferma');

  // La pagina dietro: non scorre, non si raggiunge con Tab né con il lettore di schermo (inert)
  const resiInerti = [...document.body.children].filter(el => !el.inert && el.tagName !== 'SCRIPT');
  resiInerti.forEach(el => { el.inert = true; });
  radice.classList.add('apertura-aperta');
  document.body.append(livello);
  radice.classList.remove('apertura-in-arrivo');   // il fondo bordeaux d'attesa (custom.js) non serve più
  const bottone = $('entra');
  const bottonePausa = $('pausa');
  bottonePausa.textContent = testi.bottonePausa;
  bottonePausa.hidden = fermo;                     // immagine ferma: non c'è niente da mettere in pausa
  bottone.focus();

  const stato = { stanza: null, chiusa: false, inPausa: false };

  /* ---- PAUSA · bottone "Pausa" / "Riprendi" e Spazio fanno la stessa cosa (WCAG 2.2.2) ---- */
  function cambiaPausa(conSpazio) {
    if (fermo || stato.chiusa) return;
    stato.inPausa = !stato.inPausa;
    if (stato.stanza) stato.stanza.pausa(stato.inPausa);   // se la stanza non c'è ancora, parte già ferma
    bottonePausa.setAttribute('aria-pressed', stato.inPausa ? 'true' : 'false');
    bottonePausa.textContent = stato.inPausa ? testi.bottoneRiprendi : testi.bottonePausa;
    // Con Spazio il focus può essere altrove: il lettore di schermo lo sente dalla riga aria-live
    if (conSpazio) $('annuncio').textContent = stato.inPausa ? testi.pausa : testi.ripresa;
  }
  bottonePausa.addEventListener('click', e => {
    e.stopPropagation();                           // il clic sul bottone non deve entrare nel sito
    cambiaPausa(false);
  });

  /* ---- ENTRA · dissolvenza (600 ms, curva del sito), poi la pagina torna com'era ---- */
  function entra(perTastiera) {
    if (stato.chiusa) return;
    stato.chiusa = true;
    try { localStorage.setItem('moi-apertura', 'vista'); } catch (errore) { /* navigazione privata */ }
    // ?apertura=1 si toglie dall'indirizzo: ricaricando la pagina l'apertura non torna
    const indirizzo = new URL(location.href);
    if (indirizzo.searchParams.has('apertura')) {
      indirizzo.searchParams.delete('apertura');
      history.replaceState(history.state, '', indirizzo);
    }
    if (stato.stanza) stato.stanza.entra();   // la camera avanza nella stanza mentre tutto sfuma
    livello.classList.add('apertura-esce');
    const finisci = () => chiudi(perTastiera);
    if (fermo) finisci();
    else {
      livello.addEventListener('transitionend', e => { if (e.target === livello) finisci(); });
      setTimeout(finisci, 700);                // se la transizione non arriva (es. "Ferma movimento")
    }
  }

  // Toglie il livello, ridà la pagina e il focus: al link "Vai al contenuto" (tastiera) o a <main>
  function chiudi(perTastiera) {
    if (!livello.isConnected) return;
    document.removeEventListener('keydown', tasto, true);
    document.removeEventListener('keyup', tastoSu, true);
    if (stato.stanza) stato.stanza.spegni();
    livello.remove();
    resiInerti.forEach(el => { el.inert = false; });
    radice.classList.remove('apertura-aperta', 'apertura-in-arrivo');
    aperta = false;
    const vaiAlContenuto = document.querySelector('.skip-link');
    const contenuto = document.getElementById('content');
    const destinazione = perTastiera && vaiAlContenuto ? vaiAlContenuto : contenuto || vaiAlContenuto;
    if (destinazione) destinazione.focus({ preventScroll: true });
  }

  /* ---- TASTIERA · Invio ed Esc entrano (Invio su "Pausa" la preme), Spazio ferma o riprende,
     Tab e Maiusc+Tab girano tra i due bottoni dentro il dialogo ---- */
  function tasto(e) {
    if (e.metaKey || e.ctrlKey || e.altKey) return;
    if (e.key === 'Enter' && e.target === bottonePausa) return;   // il clic nativo del bottone fa la pausa
    if (e.key === 'Enter' || e.key === 'Escape') { e.preventDefault(); entra(true); }
    else if (e.key === ' ') { e.preventDefault(); cambiaPausa(true); }
    else if (e.key === 'Tab') {
      e.preventDefault();
      const giro = [bottone, bottonePausa].filter(b => !b.hidden);
      const qui = giro.indexOf(document.activeElement);
      const prossimo = qui < 0 ? 0 : (qui + (e.shiftKey ? -1 : 1) + giro.length) % giro.length;
      giro[prossimo].focus();
    }
  }
  // Spazio sul bottone non deve "cliccarlo" (il clic arriva al rilascio del tasto)
  function tastoSu(e) { if (e.key === ' ') e.preventDefault(); }
  document.addEventListener('keydown', tasto, true);
  document.addEventListener('keyup', tastoSu, true);

  /* ---- PUNTATORE · tutta la finestra porta alla Home: un clic (non un trascinamento) entra ---- */
  const premuto = { x: 0, y: 0 };
  livello.addEventListener('pointerdown', e => { premuto.x = e.clientX; premuto.y = e.clientY; });
  livello.addEventListener('click', e => {
    if (e.detail === 0 || Math.hypot(e.clientX - premuto.x, e.clientY - premuto.y) < 8) entra(e.detail === 0);
  });

  /* ---- SCORRIMENTO · rotella o dito verso il basso: la camera entra nella stanza ---- */
  let ditoY = null;
  livello.addEventListener('wheel', e => {
    if (e.ctrlKey) return;
    e.preventDefault();
    if (stato.stanza) stato.stanza.scorri(e.deltaY * (e.deltaMode === 1 ? 16 : e.deltaMode === 2 ? innerHeight : 1));
  }, { passive: false });
  livello.addEventListener('touchstart', e => { ditoY = e.touches.length === 1 ? e.touches[0].clientY : null; }, { passive: true });
  livello.addEventListener('touchmove', e => {
    if (ditoY === null || e.touches.length !== 1) return;
    e.preventDefault();
    const y = e.touches[0].clientY;
    if (stato.stanza) stato.stanza.scorri((ditoY - y) * 2);
    ditoY = y;
  }, { passive: false });
  livello.addEventListener('touchend', () => { ditoY = null; }, { passive: true });

  // Se qualcosa non funziona (file, WebGL): niente apertura, la pagina torna subito com'era
  carica(livello, $, testi, fermo, ripeti, stato, () => entra(false)).catch(errore => {
    console.warn('MOI 2026: apertura non disponibile', errore);
    stato.chiusa = true;
    chiudi(false);
  });
}


/* --------------------------------------------------------------------------
   CARICA · moduli, lockup e three.js, con il caricamento sullo schermo.
   three.js arriva qui con un import dinamico: il livello è già visibile prima.
   -------------------------------------------------------------------------- */
async function carica(livello, $, testi, fermo, ripeti, stato, entraDaScorrimento) {
  const caricamento = precaricatore($, testi, fermo);
  // Avanzamento reale: moduli 30 %, lockup 10 %, three.js 60 %
  const passi = { atomi: 0, lockup: 0, three: 0 };
  const aggiorna = () => caricamento.imposta(0.3 * passi.atomi / ATOMI.length + 0.1 * passi.lockup + 0.6 * passi.three);

  const promessaThree = import('./vendor/three.module.min.js').then(modulo => { passi.three = 1; aggiorna(); return modulo; });
  const promessaLockup = caricaLockup(livello).then(l => { passi.lockup = 1; aggiorna(); return l; });
  const immaginiAtomi = await Promise.all(ATOMI.map(interno => new Promise((fatto, errore) => {
    const img = new Image();
    img.onload = () => { passi.atomi++; aggiorna(); fatto(img); };
    img.onerror = () => errore(new Error('modulo non disegnato'));
    img.src = indirizzoAtomo(interno, 512);
  })));
  const [THREE, lockup] = await Promise.all([promessaThree, promessaLockup]);
  if (stato.chiusa) { caricamento.togli(); return; }   // chi visita è già entrato durante il caricamento

  const stanza = creaStanza(THREE, livello, { fermo, ripeti, immaginiAtomi, lockup, quandoDentro: entraDaScorrimento });
  stato.stanza = stanza;
  await caricamento.finisci();
  if (!stato.chiusa) { stanza.pausa(stato.inPausa); stanza.parti(); }
}

// Il lockup del poster (Proxima Nova in tracciati), img/lockup-poster.svg: 47 tracciati in quest'ordine:
// M A T T E R, I D E N T I T Y, 2 0 2 6, INTENSIVE (9) WORKSHOP (8), O F, le date (10)
async function caricaLockup(livello) {
  const risposta = await fetch(new URL('../img/lockup-poster.svg', import.meta.url));
  if (!risposta.ok) throw new Error('lockup ' + risposta.status);
  const doc = new DOMParser().parseFromString(await risposta.text(), 'image/svg+xml');
  const tracciati = [...doc.querySelectorAll('path')].map(p => p.getAttribute('d'));
  if (tracciati.length < 47) throw new Error('lockup con ' + tracciati.length + ' tracciati, ne servono 47');
  // getBBox misura solo dentro la pagina: un svg nascosto (non display:none) nel livello
  const NS = 'http://www.w3.org/2000/svg', svg = document.createElementNS(NS, 'svg');
  svg.setAttribute('style', 'position:absolute;width:0;height:0;overflow:hidden;visibility:hidden');
  svg.setAttribute('aria-hidden', 'true');
  livello.append(svg);
  const misurati = tracciati.map(d => {
    const el = document.createElementNS(NS, 'path'); el.setAttribute('d', d); svg.append(el);
    const b = el.getBBox();
    return { d, x0: b.x, y0: b.y, x1: b.x + b.width, y1: b.y + b.height };
  });
  svg.remove();
  return misurati;
}


/* --------------------------------------------------------------------------
   PRECARICATORE · griglia 5 × 5 di moduli che crescono con l'avanzamento reale.
   Si vede solo se il caricamento è lento (dopo 500 ms): un caricamento veloce
   resta un fondo bordeaux pulito, come nel prototipo approvato.
   Con movimento fermo: una barra e la percentuale, niente animazioni.
   -------------------------------------------------------------------------- */
function precaricatore($, testi, fermo) {
  const contenitore = $('caricamento'), griglia = $('griglia'), MIN_MS = 180, inizio = performance.now(), celle = [];
  for (let i = 0; i < 25; i++) {
    const cella = document.createElement('span'), img = new Image();
    img.alt = ''; img.src = indirizzoAtomo(ATOMI[(i * 5) % ATOMI.length], 120);
    cella.append(img); griglia.append(cella); celle.push(cella);
  }
  // Le celle si accendono dal centro verso fuori (a parità di distanza, in ordine di lettura)
  const ordine = [...celle.keys()].sort((a, b) => Math.hypot(a % 5 - 2, (a / 5 | 0) - 2) - Math.hypot(b % 5 - 2, (b / 5 | 0) - 2) || a - b);
  const lento = setTimeout(() => contenitore.classList.add('apertura-caricamento-lento'), 500);
  let reale = 0, accese = 0, percento = -1, timer = 0, allaFine = null;
  // Mostrato = reale, ma mai più veloce di MIN_MS per tutta la griglia
  function passo() {
    const mostrato = Math.min(reale, (performance.now() - inizio) / MIN_MS), n = Math.round(mostrato * 25), p = Math.round(mostrato * 100);
    while (accese < n) celle[ordine[accese++]].classList.add('accesa');
    if (p !== percento) {
      percento = p;
      contenitore.setAttribute('aria-valuenow', p);
      $('percentuale').textContent = `${testi.caricamento} ${p}%`;
      $('barra').firstElementChild.style.width = p + '%';
    }
    if (mostrato >= 1 && allaFine) { const vai = allaFine; allaFine = null; setTimeout(vai, 0); return; }
    timer = setTimeout(passo, 40);
  }
  passo();
  const togli = () => { clearTimeout(timer); clearTimeout(lento); contenitore.remove(); };
  return {
    imposta(f) { reale = Math.max(reale, Math.min(1, f)); },
    togli,
    // Si risolve quando la griglia comincia a uscire: la stanza parte sotto
    finisci() {
      reale = 1;
      return new Promise(fatto => {
        allaFine = () => {
          clearTimeout(timer); clearTimeout(lento);
          if (fermo) { togli(); fatto(); return; }
          contenitore.classList.add('apertura-caricamento-finito'); fatto();
          setTimeout(togli, 600);
        };
        clearTimeout(timer); passo();
      });
    },
  };
}


/* ==========================================================================
   LA STANZA (three.js) · il motore del prototipo, variante A "Stanza".
   Nomi interni come nel prototipo (inglese), commenti in italiano.
   ========================================================================== */
function creaStanza(THREE, livello, { fermo, ripeti, immaginiAtomi, lockup, quandoDentro }) {

  /* ---- PARAMETRI · i valori approvati del prototipo ---- */
  // grid: caselle per lato di una faccia · scale e flow: rumore che decide le misure · empty: quota di vuoto
  // cluster: moduli uguali raggruppati · fade: sfumatura dei bordi · gap: spazio tra le caselle · depth e look: camera
  const P = { grid: 22, empty: 0.12, scale: 2.6, flow: 1.3, cluster: 0.8, fade: 0.3, gap: 0.08, fov: 70, depth: 0.9, look: 0.1, damping: 0.05 };
  const DESK_GRID = 22, PHONE_GRID = 12;            // telefono: caselle più grandi, metà dei quadratini da disegnare
  const isPhone = () => Math.min(innerWidth, innerHeight) < 640;
  if (isPhone()) P.grid = PHONE_GRID;
  const PALETTE = ['#f18221', '#f2b61a', '#1ebaab', '#c63f5d', '#dbcdc9', '#eca3c8', '#ea3b5d', '#e42d27', '#f15f65'];
  const SFONDO = getComputedStyle(document.documentElement).getPropertyValue('--moi-bordeaux').trim() || '#561317';
  const TESTO = '#f9f1f2';                          // colore del lockup sul bordeaux, come nel poster
  const seed = 2026;
  const loopOn = ripeti && !fermo;                  // il titolo esce e rientra; mai con movimento fermo
  const NATOMI = immaginiAtomi.length;

  /* ---- MATEMATICA · numeri casuali ripetibili, curve, rumore di Perlin ---- */
  function mulberry32(a) { return () => { a = (a + 0x6D2B79F5) | 0; let t = Math.imul(a ^ (a >>> 15), 1 | a); t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t; return ((t ^ (t >>> 14)) >>> 0) / 4294967296; }; }
  const clamp01 = v => Math.min(1, Math.max(0, v));
  const easeIO = t => t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
  const easeOutBack = t => 1 + 2.2 * Math.pow(t - 1, 3) + 1.2 * Math.pow(t - 1, 2);
  const softEase = x => { x = clamp01(x); return 0.5 - 0.5 * Math.cos(Math.PI * x); };
  const smooth = (a, b, x) => { const t = clamp01((x - a) / (b - a)); return t * t * (3 - 2 * t); };
  // Rumore di Perlin 2D classico (Ken Perlin), con seme: circa -0.7 .. 0.7
  function makePerlin(rnd) {
    const perm = [...Array(256).keys()];
    for (let i = 255; i > 0; i--) { const j = Math.floor(rnd() * (i + 1)); [perm[i], perm[j]] = [perm[j], perm[i]]; }
    const p = new Uint8Array(512); for (let i = 0; i < 512; i++) p[i] = perm[i & 255];
    const G = [[1, 1], [-1, 1], [1, -1], [-1, -1], [1, 0], [-1, 0], [0, 1], [0, -1]];
    const grad = (h, x, y) => { const g = G[h & 7]; return g[0] * x + g[1] * y; };
    const fade = t => t * t * t * (t * (t * 6 - 15) + 10), lerp = (a, b, t) => a + (b - a) * t;
    return (x, y) => {
      const fx = Math.floor(x), fy = Math.floor(y), X = fx & 255, Y = fy & 255; x -= fx; y -= fy;
      const u = fade(x), v = fade(y), a = p[X] + Y, b = p[X + 1] + Y;
      return lerp(lerp(grad(p[a], x, y), grad(p[b], x - 1, y), u), lerp(grad(p[a + 1], x, y - 1), grad(p[b + 1], x - 1, y - 1), u), v);
    };
  }
  let perlin = makePerlin(mulberry32(seed)), capNoise = null;
  // Due ottave del rumore, portate a 0..1
  const field01 = (x, y) => clamp01(0.5 + (perlin(x, y) + 0.5 * perlin(x * 2.1 + 17.3, y * 2.1 - 4.2)) * 0.75);
  // Le misure dei moduli dei poster: piena, 55 %, 26 %, puntino, niente
  function levelFor(n) {
    if (n < P.empty) return 0;
    const r = (n - P.empty) / (1 - P.empty);
    return r < 0.3 ? 0.1 : r < 0.45 ? 0.26 : r < 0.6 ? 0.55 : 1;
  }

  /* ---- SCENA · la stanza è larga e profonda S; in verticale (telefono) le pareti sono più alte,
     così la parete di fondo riempie lo schermo da bordo a bordo. Caselle sempre quadrate. ---- */
  const S = 10, HALF = S / 2, TALL = 2.6;
  let HY = HALF, ROWS = P.grid;
  const canvas = livello.querySelector('.apertura-tela');
  const renderer = new THREE.WebGLRenderer({ canvas, antialias: true });
  const pixelRatio = () => Math.min(window.devicePixelRatio || 1, isPhone() ? 1.5 : 2);   // telefono: max 1.5, risparmia la GPU
  renderer.setPixelRatio(pixelRatio());
  renderer.setClearColor(new THREE.Color(SFONDO));
  const maxAniso = renderer.capabilities.getMaxAnisotropy();
  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(P.fov, 1, 0.05, 300);
  camera.rotation.order = 'YXZ';
  const portrait = () => innerWidth < innerHeight;
  const roomRows = () => portrait() ? Math.ceil(P.grid * Math.max(TALL, 1.15 * innerHeight / innerWidth)) : P.grid;

  // Ogni faccia è una cerniera su un lato della faccia davanti; la parete di fondo pende dal lato destro.
  // Qui le facce restano sempre chiuse (la stanza non si apre più come nelle prime varianti).
  const root = new THREE.Group(); scene.add(root);
  function makeFace(parent, axis, angle) {
    const hinge = new THREE.Group(), content = new THREE.Group();
    hinge.add(content); parent.add(hinge);
    hinge.rotation[axis] = angle;
    return { hinge, content };
  }
  const front = makeFace(root, 'y', 0);
  const left = makeFace(root, 'y', Math.PI / 2);
  const right = makeFace(root, 'y', -Math.PI / 2);
  const top = makeFace(root, 'x', Math.PI / 2);
  const bottom = makeFace(root, 'x', -Math.PI / 2);
  const back = makeFace(right.hinge, 'y', -Math.PI / 2);
  const FACES = [front, left, right, top, bottom, back];
  // Posizione di cerniere e contenuti per l'altezza attuale delle pareti
  function placeFaces() {
    front.hinge.position.set(0, 0, -HALF);    front.content.position.set(0, 0, 0);
    left.hinge.position.set(-HALF, 0, -HALF); left.content.position.set(-HALF, 0, 0);
    right.hinge.position.set(HALF, 0, -HALF); right.content.position.set(HALF, 0, 0);
    top.hinge.position.set(0, HY, -HALF);     top.content.position.set(0, HALF, 0);
    bottom.hinge.position.set(0, -HY, -HALF); bottom.content.position.set(0, -HALF, 0);
    back.hinge.position.set(S, 0, 0);         back.content.position.set(HALF, 0, 0);
    for (const f of FACES) { const wall = f !== top && f !== bottom; f.cols = P.grid; f.rows = wall ? ROWS : P.grid; f.halfH = wall ? HY : HALF; }
  }

  /* ---- ATLANTE · i 13 moduli in una sola immagine 4 × 4 (512 px a casella, 8 px di margine
     perché le mipmap non si mescolino): una texture per tutte le caselle della stanza ---- */
  const ATLAS = 4, AC = 512, APAD = 8;
  const atlasCanvas = document.createElement('canvas'); atlasCanvas.width = atlasCanvas.height = ATLAS * AC;
  const ag = atlasCanvas.getContext('2d');
  immaginiAtomi.forEach((img, i) => ag.drawImage(img, (i % ATLAS) * AC + APAD, Math.floor(i / ATLAS) * AC + APAD, AC - 2 * APAD, AC - 2 * APAD));
  const atlasTex = new THREE.CanvasTexture(atlasCanvas); atlasTex.colorSpace = THREE.SRGBColorSpace; atlasTex.anisotropy = maxAniso;
  // Una casella dell'atlante come texture a sé (per i quadrati che coprono il titolo)
  const atomTex = [];
  function atomTexture(ai) {
    if (atomTex[ai]) return atomTex[ai];
    const t = atlasTex.clone(); t.needsUpdate = true;
    const inset = (AC - 2 * APAD) / AC / ATLAS; t.repeat.set(inset, inset);
    t.offset.set(((ai % ATLAS) * AC + APAD) / (ATLAS * AC), 1 - ((Math.floor(ai / ATLAS) + 1) * AC - APAD) / (ATLAS * AC));
    return (atomTex[ai] = t);
  }

  /* ---- LOCKUP · il testo del poster sulla parete di fondo, direttamente sullo sfondo:
     blocco del titolo tra i margini (2 caselle, 1 in verticale), in alto al 16 % della parete;
     le date nell'angolo in basso a destra ---- */
  const LINES = [
    { idx: [0, 1, 2, 3, 4, 5, 35, 36], block: 'main' },               // MATTER OF
    { idx: [6, 7, 8, 9, 10, 11, 12, 13], block: 'main' },             // IDENTITY
    { idx: [14, 15, 16, 17], block: 'main' },                         // 2026
    { idx: [18, 19, 20, 21, 22, 23, 24, 25, 26], block: 'main' },     // INTENSIVE
    { idx: [27, 28, 29, 30, 31, 32, 33, 34], block: 'main' },         // WORKSHOP
    { idx: [37, 38, 39, 40, 41, 42, 43, 44, 45, 46], block: 'dates' } // 30 NOV - 4 DEC
  ];
  const TEXT_MARGIN = 20, FOV_MAX = 110;            // px di margine del titolo ai lati dello schermo
  const lbox = idx => idx.reduce((b, i) => ({ x0: Math.min(b.x0, lockup[i].x0), y0: Math.min(b.y0, lockup[i].y0), x1: Math.max(b.x1, lockup[i].x1), y1: Math.max(b.y1, lockup[i].y1) }), { x0: Infinity, y0: Infinity, x1: -Infinity, y1: -Infinity });
  // Rettangoli delle righe sulla parete, in unità della faccia (y verso l'alto)
  function layoutLockup() {
    const cell = S / P.grid, m = (portrait() ? 1 : 2) * cell;
    const main = lbox(LINES.filter(l => l.block === 'main').flatMap(l => l.idx)), dates = lbox(LINES[5].idx);
    // In verticale la parete è più alta dello schermo: il testo va nella parte che si vede
    const H = portrait() ? Math.min(HY, HALF / Math.max(0.5, 1 - 2 * TEXT_MARGIN / innerWidth) * innerHeight / innerWidth) : HY;
    const k = (S - 2 * m) / (main.x1 - main.x0), topY = H - 0.16 * 2 * H;
    // In verticale le date salgono sopra il bottone "Entra nel sito" (altrimenti lo toccano):
    // spazio dal bordo basso alla cima del bottone + 16px, da px a unità della parete
    const bottone = livello.querySelector('.apertura-entra');
    const usable = Math.max(0.5, 1 - 2 * TEXT_MARGIN / innerWidth);
    const sopraBottone = portrait() && bottone ? (innerHeight - bottone.getBoundingClientRect().top + 16) * S / usable / innerWidth : 0;
    const map = {
      main: (x, y) => [-HALF + m + (x - main.x0) * k, topY - (y - main.y0) * k],
      dates: (x, y) => [HALF - m - (dates.x1 - x) * k, -H + Math.max(2 * m, sopraBottone) + (dates.y1 - y) * k],
    };
    for (const l of LINES) {
      const b = lbox(l.idx), [x0, y1] = map[l.block](b.x0, b.y0), [x1, y0] = map[l.block](b.x1, b.y1);
      l.rect = { x0, y0, x1, y1 }; l.k = k; l.box = b;
    }
  }
  // Ogni lettera è una texture trasparente su un piano davanti alla parete. Sopra ogni riga una fascia di
  // quadrati sulla STESSA griglia delle pareti cresce per i passi del poster (10 → 26 → 55 → 100 %) da
  // sinistra a destra e poi si ritira, mentre le lettere compaiono sotto: il campo "stampa" il titolo.
  const tileGeo = new THREE.PlaneGeometry(1, 1);
  const lineMeshes = [], lineCells = [];
  const patchAt = (i, j, li) => { const v = Math.sin(i * 0.37 + li * 1.7) * 0.5 + Math.cos(j * 0.53 - i * 0.11) * 0.5; return (v * 0.5 + 0.5) * 0.999; };
  function buildLines() {
    for (const g of [lineMeshes, lineCells]) { for (const o of g) { o.mesh.parent.remove(o.mesh); if (o.own) o.mesh.material.map.dispose(); o.mesh.material.dispose(); } g.length = 0; }
    const cell = S / P.grid, hy = front.halfH;
    LINES.forEach((l, li) => {
      const lw = l.rect.x1 - l.rect.x0;
      for (const gi of l.idx) {
        const gb = lockup[gi], pad = 2, gw = (gb.x1 - gb.x0) * l.k, gh = (gb.y1 - gb.y0) * l.k;
        const px = Math.min(1024 / ((gb.x1 - gb.x0) + 2 * pad), 4);
        const c = document.createElement('canvas');
        c.width = Math.ceil((gb.x1 - gb.x0 + 2 * pad) * px); c.height = Math.ceil((gb.y1 - gb.y0 + 2 * pad) * px);
        const g = c.getContext('2d'); g.fillStyle = TESTO;
        g.setTransform(px, 0, 0, px, (pad - gb.x0) * px, (pad - gb.y0) * px); g.fill(new Path2D(gb.d));
        const tex = new THREE.CanvasTexture(c); tex.colorSpace = THREE.SRGBColorSpace; tex.anisotropy = maxAniso;
        const m = new THREE.Mesh(tileGeo, new THREE.MeshBasicMaterial({ map: tex, transparent: true, depthWrite: false, opacity: 0 }));
        m.scale.set(gw + 2 * pad * l.k, gh + 2 * pad * l.k, 1);
        const x0 = l.rect.x0 + (gb.x0 - l.box.x0) * l.k, y1 = l.rect.y1 - (gb.y0 - l.box.y0) * l.k;
        m.position.set(x0 + gw / 2, y1 - gh / 2, 0.02); m.renderOrder = 3;
        front.content.add(m); lineMeshes.push({ mesh: m, line: li, xr: (x0 + gw / 2 - l.rect.x0) / lw, own: true });
      }
      // i quadrati: ogni casella della griglia con il centro dentro il rettangolo della riga
      const i0 = Math.floor((l.rect.x0 + HALF) / cell), i1 = Math.ceil((l.rect.x1 + HALF) / cell);
      const j0 = Math.floor((hy - l.rect.y1) / cell), j1 = Math.ceil((hy - l.rect.y0) / cell);
      for (let j = j0; j < j1; j++) for (let i = i0; i < i1; i++) {
        const cx = -HALF + (i + 0.5) * cell, cy = hy - (j + 0.5) * cell;
        const ai = Math.floor(patchAt(i, j, li) * NATOMI) % NATOMI;
        const m = new THREE.Mesh(tileGeo, new THREE.MeshBasicMaterial({ map: atomTexture(ai), transparent: true, depthWrite: false }));
        m.position.set(cx, cy, 0.03); m.renderOrder = 4; m.visible = false;
        front.content.add(m); lineCells.push({ mesh: m, line: li, xr: clamp01((cx - l.rect.x0) / lw), size: cell * (1 - P.gap), jit: ((i * 7 + j * 13) % 5) * 0.012 });
      }
    });
  }
  // Il testo non sta mai sopra i quadrati e lo spazio libero intorno non è un rettangolo: la misura massima
  // di una casella cresce con la distanza dalla riga più vicina (vuoto, puntino, 26 %, 55 %, piena),
  // con un bordo irregolare dato dal rumore; tra le righe restano pochi puntini, come nel poster.
  function textCap(face, x0, y0, x1, y1) {
    if (face !== front) return 1;
    const cell = S / P.grid, cx = (x0 + x1) / 2, cy = (y0 + y1) / 2;
    let d = Infinity, touch = false;
    for (const l of LINES) {
      if (x1 > l.rect.x0 && x0 < l.rect.x1 && y1 > l.rect.y0 && y0 < l.rect.y1) touch = true;
      const dx = Math.max(l.rect.x0 - cx, 0, cx - l.rect.x1), dy = Math.max(l.rect.y0 - cy, 0, cy - l.rect.y1);
      d = Math.min(d, Math.hypot(dx, dy) / cell - 0.5);
    }
    if (touch) return 0;
    const e = d + capNoise(cx * 0.9 + 11.7, cy * 0.9 - 3.1) * 2.2;
    const cap = e < 0.6 ? 0 : e < 1.6 ? 0.1 : e < 2.6 ? 0.26 : e < 3.8 ? 0.55 : 1;
    if (cap === 0 && d < 2 && capNoise(cx * 3.1 - 7.3, cy * 3.1 + 2.9) > 0.3) return 0.1;
    return cap;
  }

  /* ---- CASELLE · una InstancedMesh per faccia con l'atlante (sei disegni per tutta la stanza).
     Per casella: quale modulo (aAtom), quanto colore pieno si vede (aMix, all'ingresso), quel colore (aTint),
     la trasparenza (aAlpha) ---- */
  function atlasMaterial() {
    const mat = new THREE.MeshBasicMaterial({ map: atlasTex, transparent: true, side: THREE.DoubleSide });
    mat.onBeforeCompile = sh => {
      const inset = (AC - 2 * APAD) / AC, off = APAD / AC;
      sh.vertexShader = sh.vertexShader
        .replace('#include <common>', '#include <common>\nattribute float aAlpha;\nvarying float vAlpha;\nattribute float aAtom;\nattribute float aMix;\nattribute vec3 aTint;\nvarying float vMix;\nvarying vec3 vTint;')
        .replace('#include <uv_vertex>', `#include <uv_vertex>
          vMapUv = (vMapUv * ${inset.toFixed(5)} + ${off.toFixed(5)} + vec2(mod(aAtom, ${ATLAS}.0), ${ATLAS - 1}.0 - floor(aAtom / ${ATLAS}.0))) / ${ATLAS}.0;
          vAlpha = aAlpha; vMix = aMix; vTint = aTint;`);
      sh.fragmentShader = sh.fragmentShader
        .replace('#include <common>', '#include <common>\nvarying float vAlpha;\nvarying float vMix;\nvarying vec3 vTint;')
        .replace('#include <map_fragment>', '#include <map_fragment>\ndiffuseColor = mix(diffuseColor, vec4(vTint, 1.0), vMix); diffuseColor.a *= vAlpha;');
    };
    return mat;
  }

  let tiles = [];
  // Costruisce (o ricostruisce, se cambia lo schermo) tutte le caselle; withIntro = con l'ingresso animato
  function build(withIntro) {
    for (const f of FACES) if (f.inst) { f.content.remove(f.inst); f.inst.geometry.dispose(); f.inst.material.dispose(); f.inst = null; }
    tiles = [];
    ROWS = roomRows(); HY = ROWS * S / P.grid / 2;
    placeFaces();
    layoutLockup();
    buildLines();
    const rnd = mulberry32(seed), cell = S / P.grid;
    perlin = makePerlin(mulberry32(seed * 31 + 7));
    capNoise = makePerlin(mulberry32(seed * 977 + 5));
    const patch = makePerlin(mulberry32(seed * 131 + 3));   // campo più lento che raggruppa lo stesso modulo
    FACES.forEach((face, fi) => {
      const off = { x: fi * 37.1 + 3.3, y: fi * 19.7 - 8.1 };   // ogni faccia legge una zona diversa del rumore
      const cells = [];
      for (let y = 0; y < face.rows; y++) for (let x = 0; x < face.cols; x++) cells.push({ x, y });
      const order = [...Array(NATOMI).keys()].sort(() => rnd() - 0.5);
      const pv = cells.map(c => patch((c.x + 0.5) / P.grid * 1.6 + off.x, (c.y + 0.5) / P.grid * 1.6 + off.y));
      const rank = new Map([...pv.keys()].sort((a, b) => pv[a] - pv[b]).map((ci, i) => [ci, i]));
      const ft = cells.map((c, ci) => {
        const q = rank.get(ci) / cells.length;
        const atom = rnd() < P.cluster ? order[Math.min(order.length - 1, Math.floor(q * order.length))] : Math.floor(rnd() * NATOMI);
        const x0 = -HALF + c.x * cell, x1 = x0 + cell, y1 = face.halfH - c.y * cell, y0 = y1 - cell;
        const t = { face, atom, cap: textCap(face, x0, y0, x1, y1), delay: rnd() * 1.1, tint: new THREE.Color(PALETTE[Math.floor(rnd() * PALETTE.length)]),
                    x: (x0 + x1) / 2, y: (y0 + y1) / 2, fu: (c.x + 0.5) / P.grid, fv: (c.y + 0.5) / P.grid, off, k: 0, level: 0 };
        t.level = levelAt(t, 0);
        return t;
      });
      const n = ft.length, geo = new THREE.InstancedBufferGeometry().copy(tileGeo);
      geo.instanceCount = n;
      const aAtom = new Float32Array(n), aTint = new Float32Array(n * 3);
      ft.forEach((t, i) => { aAtom[i] = t.atom; aTint.set([t.tint.r, t.tint.g, t.tint.b], i * 3); });
      geo.setAttribute('aAtom', new THREE.InstancedBufferAttribute(aAtom, 1));
      geo.setAttribute('aTint', new THREE.InstancedBufferAttribute(aTint, 3));
      face.mix = new THREE.InstancedBufferAttribute(new Float32Array(n).fill(1), 1); face.mix.setUsage(THREE.DynamicDrawUsage);
      geo.setAttribute('aMix', face.mix);
      face.alpha = new THREE.InstancedBufferAttribute(new Float32Array(n).fill(1), 1); face.alpha.setUsage(THREE.DynamicDrawUsage);
      geo.setAttribute('aAlpha', face.alpha);
      const inst = new THREE.InstancedMesh(geo, atlasMaterial(), n);
      inst.instanceMatrix.setUsage(THREE.DynamicDrawUsage);
      inst.frustumCulled = false;                  // le misure cambiano a ogni fotogramma
      face.inst = inst; face.tiles = ft; face.content.add(inst);
      tiles.push(...ft);
    });
    introT = withIntro ? 0 : INTRO_END;
    titleT = withIntro ? -TITLE_AT : 0;
    flatReady = false;
  }
  // Misura di una casella al tempo s: il rumore scorre piano, i quadrati crescono e calano sul posto
  function levelAt(t, s) {
    const d = s * 0.05 * P.flow;
    return Math.min(t.cap, levelFor(field01(t.fu * P.scale + t.off.x + d, t.fv * P.scale + t.off.y + d * 0.6)));
  }

  /* ---- TEMPI DEL TITOLO · le righe entrano una dopo l'altra con l'onda di quadrati;
     in ciclo: restano 6 s, escono dall'ultima, 2 s di pausa, di nuovo ---- */
  const TEXT_LEAD = 0.6, TEXT_HOLD = 6, TEXT_GAP = 2;
  const IN_SPAN = (LINES.length - 1) * 0.32 + 0.9 + 0.8, OUT_SPAN = (LINES.length - 1) * 0.2 + 0.75 + 0.7;
  const LOOP = IN_SPAN + TEXT_HOLD + OUT_SPAN + TEXT_GAP;
  const LINE_GAP = 0.32, SWEEP = 0.9;              // secondi tra le righe, secondi perché l'onda attraversi una riga
  const STEPS = [0.1, 0.26, 0.55, 1];
  const stepUp = p => p <= 0 ? 0 : STEPS[Math.min(3, Math.floor(p * 4))];
  // → { cell: misura del quadrato 0..1, text: opacità della lettera 0..1 }
  function waveAt(tt, line, xr, jit) {
    let u = tt - TEXT_LEAD;
    if (loopOn && u > 0) u %= LOOP;
    const outAt = IN_SPAN + TEXT_HOLD;
    const start = line * LINE_GAP + xr * SWEEP + jit;
    if (!loopOn || u < outAt) {
      const s = u - start;
      const up = stepUp(s / 0.28), down = s > 0.42 ? stepUp(1 - (s - 0.42) / 0.3) : 1;
      return { cell: s < 0 ? 0 : Math.min(up, down), text: smooth(0.3, 0.7, s) };
    }
    const s = u - outAt - ((LINES.length - 1 - line) * LINE_GAP * 0.6 + (1 - xr) * SWEEP * 0.8 + jit);
    const up = stepUp(s / 0.24), down = s > 0.36 ? stepUp(1 - (s - 0.36) / 0.26) : 1;
    return { cell: s < 0 ? 0 : Math.min(up, down), text: 1 - smooth(0.12, 0.42, s) };
  }

  /* ---- CAMERA · vicina alla parete di fondo; il mouse la gira appena (solo mouse, non il dito) ---- */
  const cam = { yaw: 0, pitch: 0, z: 0 };
  const mouse = { x: 0, y: 0, type: 'mouse' };
  const dolly = { target: 0, value: 0 };           // 0 = posto normale, 1 = dentro la parete (si entra)
  const INTRO_END = 4.4, TITLE_AT = 3.1;           // fine dell'ingresso; il titolo parte mentre le ultime caselle si posano
  let introT = INTRO_END, titleT = 0, time = 0, paused = false, flatReady = false, dentro = false;
  const targetZ = () => P.depth * (HALF - 0.6);
  // Inquadratura: in verticale la larghezza della parete di fondo riempie lo schermo; altrimenti vale fov,
  // a meno che il titolo non stia nella larghezza con TEXT_MARGIN px per lato (fino a FOV_MAX)
  function framedFov(z) {
    const d = z + HALF, deg = r => THREE.MathUtils.radToDeg(r);
    const usable = Math.max(0.5, 1 - 2 * TEXT_MARGIN / innerWidth);
    if (portrait()) return deg(2 * Math.atan(HALF / usable / d / camera.aspect));
    const need = deg(2 * Math.atan((HALF - 2 * S / P.grid) / usable / d / camera.aspect));
    return Math.min(Math.max(P.fov, need), Math.max(P.fov, FOV_MAX));
  }
  function updateCamera(dt) {
    const k = fermo ? 1 : 1 - Math.exp(-dt * 60 * P.damping);
    const lx = !fermo && mouse.type === 'mouse' ? mouse.x : 0, ly = !fermo && mouse.type === 'mouse' ? mouse.y : 0;
    const tz = targetZ();
    cam.yaw += (-lx * P.look - cam.yaw) * k; cam.pitch += (ly * P.look - cam.pitch) * k; cam.z += (tz - cam.z) * k;
    const fov = framedFov(tz);
    if (Math.abs(fov - camera.fov) > 1e-3) { camera.fov += (fov - camera.fov) * k; camera.updateProjectionMatrix(); }
    const lookK = introT < INTRO_END ? easeIO(clamp01((introT - 3.4) / 1.0)) : 1;
    // Carrello: la camera si sposta davvero verso la parete di fondo, senza cambiare obiettivo
    dolly.value += (dolly.target - dolly.value) * (1 - Math.exp(-dt * 9));
    const travel = fermo ? 0 : dolly.value;
    camera.position.set(0, 0, THREE.MathUtils.lerp(cam.z, -HALF + 0.35, travel));
    camera.rotation.set(cam.pitch * lookK * (1 - dolly.value), cam.yaw * lookK * (1 - dolly.value), 0);
    if (dolly.value > 0.985 && !dentro) { dentro = true; quandoDentro(); }
  }

  /* ---- INGRESSO · le caselle partono da una griglia piatta davanti alla camera e volano al loro posto
     sulle pareti, in ordine di dove arriveranno sullo schermo (nessun incrocio) ---- */
  const _v = new THREE.Vector3(), _w = new THREE.Vector3(), _s = new THREE.Vector3(), _m = new THREE.Matrix4(), _fi = new THREE.Matrix4(), _q = new THREE.Quaternion(), _wq = new THREE.Quaternion();
  function prepFlat() {
    if (!tiles.length) return;
    camera.fov = framedFov(targetZ()); camera.updateProjectionMatrix();
    camera.position.set(0, 0, cam.z); camera.rotation.set(0, 0, 0); camera.updateMatrixWorld(); root.updateMatrixWorld(true);
    // La griglia sta su un piano vicino alla camera, poco più grande dello schermo: da lì ogni casella
    // può solo allontanarsi. Le caselle più vicine del piano (pareti accanto alla camera) crescono sul posto.
    const D = S * 0.18, h = 2 * D * Math.tan(THREE.MathUtils.degToRad(camera.fov) / 2) * 1.04, w = h * camera.aspect;
    const cell = S / P.grid;
    for (const t of tiles) {
      t.flat = null;
      t.face.content.localToWorld(_v.set(t.x, t.y, 0));
      const depth = -_v.clone().applyMatrix4(camera.matrixWorldInverse).z;
      if (depth < D * 1.6) continue;
      const p = _v.clone().project(camera);
      t.flat = new THREE.Vector3(p.x * w / 2, p.y * h / 2, cam.z - D);
      t.flatSize = cell * (1 - P.gap) * D / depth * 5.4;
      t.gdelay = t.delay * 1.7;
      t.fdelay = t.gdelay + 0.15;
    }
    flatReady = true;
  }

  /* ---- FOTOGRAMMA · misure delle caselle, ingresso, titolo, disegno ---- */
  let last = 0;
  function frame(now) {
    const dt = Math.min(0.1, (now - last) / 1000 || 0); last = now;
    if (!paused) { time += dt; introT += dt; titleT += dt; }
    updateCamera(dt);
    const cell = S / P.grid, ease = fermo ? 1 : 1 - Math.exp(-dt * 12);
    const fieldTime = fermo ? 0 : time;            // con movimento fermo il campo non scorre
    const intro = introT < INTRO_END && !fermo;
    if (intro && !flatReady) prepFlat();
    for (const f of FACES) {
      if (!f.inst) continue;
      const m = f.inst.instanceMatrix.array, mix = f.mix.array;
      for (let i = 0; i < f.tiles.length; i++) {
        const t = f.tiles[i];
        const pop = intro ? easeOutBack(clamp01((introT - t.delay) / 0.6)) : 1;
        if (!paused) t.level = levelAt(t, fieldTime);
        t.k += (t.level - t.k) * ease;
        f.alpha.array[i] = intro ? softEase((introT - (t.gdelay ?? t.delay * 1.7)) / 0.85) : 1;
        const o = i * 16;
        if (intro && flatReady && t.flat) {
          // fase della griglia: compare sul piano, poi vola sulla parete (posizione, misura e orientamento insieme)
          const k = softEase((introT - t.fdelay) / 2.4);
          f.content.updateWorldMatrix(true, false);
          f.content.localToWorld(_w.set(t.x, t.y, 0));
          f.content.getWorldQuaternion(_wq);
          const size = THREE.MathUtils.lerp(t.flatSize * Math.max(t.k, 0), cell * (1 - P.gap) * Math.max(t.k, 0), k);
          _m.compose(_v.copy(t.flat).lerp(_w, k), _q.identity().slerp(_wq, k), _s.set(size, size, 1));
          _fi.copy(f.content.matrixWorld).invert(); _m.premultiply(_fi);
          _m.toArray(m, o);
        } else {
          const grow = intro && flatReady ? softEase((introT - 2.4) / 1.2) : pop;
          const sc = cell * (1 - P.gap) * Math.max(grow * t.k, 0);
          m[o] = sc; m[o + 1] = 0; m[o + 2] = 0; m[o + 3] = 0; m[o + 4] = 0; m[o + 5] = sc; m[o + 6] = 0; m[o + 7] = 0;
          m[o + 8] = 0; m[o + 9] = 0; m[o + 10] = 1; m[o + 11] = 0; m[o + 12] = t.x; m[o + 13] = t.y; m[o + 14] = 0; m[o + 15] = 1;
        }
        mix[i] += (0 - mix[i]) * ease;             // dal colore pieno al modulo
      }
      f.inst.instanceMatrix.needsUpdate = true; f.mix.needsUpdate = true; f.alpha.needsUpdate = true;
    }
    // Il titolo sulla parete di fondo: riga dopo riga; mentre la camera avanza sparisce
    const vis = 1 - clamp01(dolly.value / 0.2), started = fermo || titleT > TEXT_LEAD - 0.1;
    for (const o of lineMeshes) {
      const w = fermo ? { text: 1 } : waveAt(titleT, o.line, o.xr, 0);
      o.mesh.material.opacity = w.text * vis; o.mesh.visible = started && o.mesh.material.opacity > 0.001;
    }
    for (const o of lineCells) {
      const w = fermo ? { cell: 0 } : waveAt(titleT, o.line, o.xr, o.jit);
      const k = w.cell * o.size; o.mesh.scale.set(k, k, 1); o.mesh.material.opacity = vis; o.mesh.visible = started && k > 0.0001;
    }
    renderer.render(scene, camera);
  }

  /* ---- MISURE · tela e sfumatura dei bordi seguono la finestra; in verticale e sul telefono la stanza si ricostruisce ---- */
  const sfumatura = livello.querySelector('.apertura-sfumatura');
  function fit() {
    renderer.setPixelRatio(pixelRatio());
    renderer.setSize(innerWidth, innerHeight, false);
    camera.aspect = innerWidth / innerHeight;
    camera.fov = framedFov(targetZ()); camera.updateProjectionMatrix();
    const g = isPhone() ? PHONE_GRID : DESK_GRID;
    let rebuild = false;
    if (g !== P.grid) { P.grid = g; rebuild = true; }
    if (tiles.length && (rebuild || roomRows() !== ROWS)) build(false);
    // Bordi che sfumano nel bordeaux: in verticale solo TEXT_MARGIN px (la parete resta un campo unico)
    const f = P.fade * 0.5;
    const w = portrait() ? Math.min(f * innerWidth, TEXT_MARGIN).toFixed(1) + 'px' : (f * 100).toFixed(1) + '%';
    sfumatura.style.background = ['right', 'left', 'bottom', 'top'].map(d => `linear-gradient(to ${d}, ${SFONDO}, ${SFONDO}00 ${w})`).join(', ');
    if (fermo && tiles.length) frame(performance.now());   // immagine ferma: si ridisegna solo qui
  }

  /* ---- CICLO E COMANDI · per apriApertura: parti, pausa, scorri, entra, spegni ---- */
  let raf = 0;
  const ciclo = now => { frame(now); raf = requestAnimationFrame(ciclo); };
  const muovi = e => { mouse.x = e.clientX / innerWidth * 2 - 1; mouse.y = -(e.clientY / innerHeight * 2 - 1); mouse.type = e.pointerType; };
  livello.addEventListener('pointermove', muovi);
  addEventListener('resize', fit);
  fit();

  return {
    // Costruisce la stanza: con movimento fermo un solo fotogramma, altrimenti ingresso e ciclo
    parti() {
      build(!fermo);
      if (fermo) frame(performance.now());
      else raf = requestAnimationFrame(ciclo);
    },
    // Bottone "Pausa" o Spazio: true ferma il tempo della stanza, false lo fa ripartire
    pausa(ferma) { paused = ferma; },
    // Rotella o dito: avvicina la camera; in fondo si entra (con movimento fermo dopo lo stesso scorrimento, senza carrello)
    scorri(delta) {
      if (!Number.isFinite(delta) || dentro) return;
      if (delta > 0 && dolly.target === 0) { introT = INTRO_END; flatReady = false; }   // la pausa resta com'è (bottone)
      dolly.target = clamp01(dolly.target + delta / Math.max(650, innerHeight * 0.9));
      if (fermo && dolly.target >= 1) { dentro = true; quandoDentro(); }
    },
    // Entra: la camera avanza nella parete mentre il livello sfuma
    entra() { dentro = true; introT = INTRO_END; paused = false; dolly.target = 1; },
    // Spegne tutto e libera la memoria della scheda video
    spegni() {
      cancelAnimationFrame(raf);
      removeEventListener('resize', fit);
      livello.removeEventListener('pointermove', muovi);
      scene.traverse(o => { if (o.geometry) o.geometry.dispose(); if (o.material) { if (o.material.map) o.material.map.dispose(); o.material.dispose(); } });
      atlasTex.dispose();
      renderer.dispose();
      renderer.forceContextLoss();
    },
  };
}
