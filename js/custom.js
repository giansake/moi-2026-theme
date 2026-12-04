/* ==========================================================================
   MOI 2026 · custom.js
   Il NOSTRO JavaScript. Viene caricato in fondo alla pagina, dopo
   il JS di Bootstrap. JavaScript semplice, niente jQuery.

   Regole:
   - Ognuno scrive solo nella sezione della sua coppia (cerca "COPPIA").
   - Un commento in italiano sopra ogni blocco: cosa succede.
   - Per vedere errori e messaggi: tasto destro sulla pagina >
     Ispeziona > scheda Console.
   ========================================================================== */

// Tutto il codice sta qui dentro: parte quando la pagina è pronta.
document.addEventListener('DOMContentLoaded', function () {

  // Prova: se vedi questo messaggio nella Console, custom.js funziona.
  console.log('MOI 2026: custom.js caricato');


  /* ------------------------------------------------------------------------
     ESEMPIO · quando si scorre la pagina, l'header prende la classe
     "header-scorrimento" (la si può usare in custom.css per cambiarlo)
     ------------------------------------------------------------------------ */
  var header = document.getElementById('wrapper-navbar');
  if (header) {
    window.addEventListener('scroll', function () {
      header.classList.toggle('header-scorrimento', window.scrollY > 50);
    });
  }


  /* ------------------------------------------------------------------------
     COPPIA 1 · Header, menu, footer
     ------------------------------------------------------------------------ */


  /* ------------------------------------------------------------------------
     COPPIA 2 · Template Copertina
     ------------------------------------------------------------------------ */


  /* ------------------------------------------------------------------------
     COPPIA 3 · Template Due colonne
     ------------------------------------------------------------------------ */


  /* ------------------------------------------------------------------------
     COPPIA 4 · Archivio workshop e card
     ------------------------------------------------------------------------ */


  /* ------------------------------------------------------------------------
     COPPIA 5 · Singolo workshop
     ------------------------------------------------------------------------ */

});


/* ARCHIVIO · IL CAMPO A MODULI DELL'APERTURA (inc/intestazione-moduli.php), come nel ramo di Loveth:
   finita l'entrata, ogni 2,4 s una piccola chiazza di moduli "respira" o un modulo fa il gesto dell'hover */
document.addEventListener('DOMContentLoaded', function () {
  var radice = document.documentElement;
    document.querySelectorAll('.intestazione-moduli-campo').forEach(function (campo) {
      var moduli = Array.prototype.slice.call(campo.querySelectorAll('.intestazione-modulo'))
        .filter(function (m) { return !m.classList.contains('intestazione-modulo-polvere'); });
      if (!moduli.length) return;
      var ultimo = moduli.reduce(function (max, m) {
        return Math.max(max, parseInt(m.style.getPropertyValue('--d'), 10) || 0);
      }, 0);
      // Toglie la classe a fine animazione, così lo stesso modulo può ripartire più tardi
      var togliAFine = function (m, classe) {
        m.addEventListener('animationend', function () { m.classList.remove(classe); m.style.animationDelay = ''; }, { once: true });
      };
      window.setTimeout(function () {
        window.setInterval(function () {
          if (document.hidden || radice.classList.contains('movimento-fermo')) return;
          var centro = moduli[Math.floor(Math.random() * moduli.length)];
          if (Math.random() < 0.4) {
            centro.classList.add('intestazione-gesto');
            togliAFine(centro, 'intestazione-gesto');
            return;
          }
          // Chiazza: i moduli entro 1,6 lati dal centro scelto
          var cx = +centro.getAttribute('x'), cy = +centro.getAttribute('y'), lato = +centro.getAttribute('width');
          moduli.forEach(function (m) {
            var dx = +m.getAttribute('x') - cx, dy = +m.getAttribute('y') - cy;
            if (Math.sqrt(dx * dx + dy * dy) <= lato * 1.6) {
              m.style.animationDelay = (Math.random() * 0.2).toFixed(2) + 's';
              m.classList.add('intestazione-respira');
              togliAFine(m, 'intestazione-respira');
            }
          });
        }, 2400);
      }, ultimo + 1200);
    });
});

/* ARCHIVIO · LA SCIA TRA LE EDIZIONI (come la scia del menu)
   Il blocco bordeaux dietro un'edizione entra dal lato da cui arriva il mouse (sopra, sotto,
   sinistra, destra) ed esce verso il lato da cui il mouse se ne va: passando da un blocco
   all'altro sembra che il colore viaggi nella griglia, in su, in giù e di lato.
   Il lato si scrive in data-scia sul blocco; il CSS (custom.css, "LA SCIA TRA LE EDIZIONI")
   sceglie da lì da dove cresce e dove si ritira. Con la tastiera entra da sinistra. */
document.addEventListener('DOMContentLoaded', function () {
  var griglia = document.querySelector('.archivio-edizioni');
  if (!griglia) return;
  griglia.classList.add('archivio-con-scia');

  // Il lato del blocco più vicino al punto in cui il mouse entra o esce
  function latoVicino(blocco, x, y) {
    var r = blocco.getBoundingClientRect();
    var distanze = { sinistra: x - r.left, destra: r.right - x, sopra: y - r.top, sotto: r.bottom - y };
    return Object.keys(distanze).reduce(function (a, b) { return distanze[a] <= distanze[b] ? a : b; });
  }

  // Cambia il lato senza animare: mentre il blocco è nascosto, il passaggio da "piatto in
  // orizzontale" a "piatto in verticale" non deve vedersi
  function latoSubito(blocco, lato) {
    blocco.classList.add('archivio-scia-subito');
    blocco.setAttribute('data-scia', lato);
    void blocco.offsetWidth; // il browser registra il lato prima di animare
    blocco.classList.remove('archivio-scia-subito');
  }

  griglia.querySelectorAll('.archivio-edizione').forEach(function (blocco) {
    blocco.setAttribute('data-scia', 'sinistra');
    blocco.addEventListener('mouseenter', function (e) {
      latoSubito(blocco, latoVicino(blocco, e.clientX, e.clientY));
    });
    // In uscita il blocco è pieno: cambiare il lato non si vede, poi si ritira verso quel lato
    blocco.addEventListener('mouseleave', function (e) {
      blocco.setAttribute('data-scia', latoVicino(blocco, e.clientX, e.clientY));
    });
    blocco.addEventListener('focusin', function () {
      if (!blocco.matches(':hover')) latoSubito(blocco, 'sinistra');
    });
  });
});


/* ==========================================================================
   TITOLO STAMPATO (copertina della Home), come in Local: dopo la splash,
   sopra ogni riga (titolo, "Intensive workshop", date) passa un'onda di
   simboli dei temi che crescono a scalini e si ritirano, mentre sotto
   compaiono le lettere. Il testo vero resta sempre nella pagina: l'onda è
   solo uno strato decorativo (aria-hidden). Con "Ferma movimento" niente.
   CSS: css/home.css, "Titolo stampato"
   ========================================================================== */
document.addEventListener('DOMContentLoaded', function () {
  var radice = document.documentElement;
  var copertina = document.querySelector('.home-copertina');
  if (!copertina || radice.classList.contains('movimento-fermo') ||
    window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    return;
  }

  // I simboli dei temi (img/temi/tema-01.svg ... tema-10.svg), dalla cartella del tema
  var foglio = document.querySelector('link[href*="/css/home.css"]');
  if (!foglio) return;
  var cartella = foglio.href.split('/css/home.css')[0] + '/img/temi/';
  var simboli = [];
  for (var n = 1; n <= 10; n++) simboli.push('url("' + cartella + 'tema-' + (n < 10 ? '0' : '') + n + '.svg")');

  // Rumore a chiazze (0-1), la stessa formula della splash
  var seme = Math.random() * 10;
  var chiazza = function (i, j) {
    return (Math.sin(i * 0.37 + seme) * 0.5 + Math.cos(j * 0.53 - i * 0.11) * 0.5) * 0.5 + 0.5;
  };

  // Ogni voce: il suo testo va in .stampa-testo, dentro una .stampa-riga
  var daStampare = [];
  [['.home-copertina-titolo', 3], ['.home-copertina-workshop', 0], ['.home-copertina-periodo', 0]].forEach(function (voce) {
    var elemento = copertina.querySelector(voce[0]);
    if (!elemento) return;
    var riga = document.createElement('span');
    riga.className = 'stampa-riga';
    var testo = document.createElement('span');
    testo.className = 'stampa-testo';
    while (elemento.firstChild) testo.appendChild(elemento.firstChild);
    riga.appendChild(testo);
    elemento.appendChild(riga);
    elemento.classList.add('stampa', 'stampa-attesa');
    daStampare.push({ elemento: elemento, riga: riga, testo: testo, righe: voce[1] });
  });

  // Riga dopo riga: 0,32 s tra una riga e l'altra, 0,9 s per riga
  var stampa = function () {
    var inizio = 0;
    daStampare.forEach(function (voce) {
      var alto = voce.riga.offsetHeight;
      var largo = voce.riga.offsetWidth;
      var righe = voce.righe || Math.max(1, Math.round(alto / parseFloat(getComputedStyle(voce.elemento).lineHeight || getComputedStyle(voce.elemento).fontSize)));
      var lato = alto / righe / 2;              // due caselle per riga di testo
      var colonne = Math.max(1, Math.ceil(largo / lato));
      var campo = document.createElement('span');
      campo.className = 'stampa-campo';
      campo.setAttribute('aria-hidden', 'true');
      campo.style.gridTemplateColumns = 'repeat(' + colonne + ', ' + lato + 'px)';
      campo.style.gridAutoRows = lato + 'px';
      var fine = 0;
      for (var j = 0; j < righe * 2; j++) {
        var partenzaRiga = inizio + Math.floor(j / 2) * 0.32;
        for (var i = 0; i < colonne; i++) {
          var casella = document.createElement('span');
          casella.style.backgroundImage = simboli[Math.floor(chiazza(i, j) * 9.99)];
          var ritardo = partenzaRiga + i / colonne * 0.9 + chiazza(i, j) * 0.2;
          fine = Math.max(fine, ritardo);
          casella.style.setProperty('--ritardo', ritardo.toFixed(3) + 's');
          campo.appendChild(casella);
        }
      }
      voce.riga.appendChild(campo);
      voce.testo.style.setProperty('--ritardo-testo', (inizio + 0.4).toFixed(3) + 's');
      voce.testo.style.setProperty('--durata-testo', (0.9 + (righe - 1) * 0.32).toFixed(3) + 's');
      voce.elemento.classList.add('stampa-via');
      voce.elemento.classList.remove('stampa-attesa');
      window.setTimeout(function () {
        campo.remove();
        voce.elemento.classList.remove('stampa-via');
      }, (fine + 1.2) * 1000);
      inizio += righe * 0.32;
    });
  };

  // Si parte quando la splash è chiusa (o subito, se non c'è)
  var pronta = function () {
    return !radice.classList.contains('splash-in-arrivo') && !radice.classList.contains('splash-aperta');
  };
  if (pronta()) {
    window.requestAnimationFrame(stampa);
  } else {
    var guarda = new MutationObserver(function () {
      if (!pronta()) return;
      guarda.disconnect();
      window.requestAnimationFrame(stampa);
    });
    guarda.observe(radice, { attributes: true, attributeFilter: ['class'] });
  }
});

/* ---- REDAZIONE · Finestre dei team ----
   Ogni card dei team è un bottone (aria-controls = id della finestra): il clic apre il <dialog>
   con le persone. Si chiude con «×», con Esc o con un clic sul fondo scuro, con l'uscita animata;
   alla chiusura il focus torna alla card da cui si era partiti (lo fa già showModal). */
(function () {
  document.querySelectorAll('.card-team[aria-controls]').forEach(function (card) {
    var finestra = document.getElementById(card.getAttribute('aria-controls'));
    if (!finestra || typeof finestra.showModal !== 'function') return;
    card.addEventListener('click', function () {
      finestra.showModal();
      // Il focus va alla finestra (il lettore di schermo legge il nome del team), non subito sul «×»
      finestra.focus();
    });
  });
  document.querySelectorAll('dialog.team-finestra').forEach(function (finestra) {
    // Chiusura animata: la classe fa partire l'uscita (220ms), poi il <dialog> si chiude davvero.
    // Con il movimento fermo (o ridotto dal sistema) si chiude subito.
    var chiudi = function () {
      var fermo = document.documentElement.classList.contains('movimento-fermo') ||
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (fermo) { finestra.close(); return; }
      finestra.classList.add('team-finestra-esce');
      window.setTimeout(function () {
        finestra.classList.remove('team-finestra-esce');
        finestra.close();
      }, 220);
    };
    finestra.querySelector('.team-finestra-chiudi').addEventListener('click', chiudi);
    // Esc: stessa uscita animata invece della chiusura secca
    finestra.addEventListener('cancel', function (evento) {
      evento.preventDefault();
      chiudi();
    });
    // Clic sul fondo: il clic arriva al <dialog> stesso solo fuori dal pannello
    finestra.addEventListener('click', function (evento) {
      if (evento.target !== finestra) return;
      var r = finestra.getBoundingClientRect();
      if (evento.clientX < r.left || evento.clientX > r.right || evento.clientY < r.top || evento.clientY > r.bottom) chiudi();
    });
  });
})();
