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
