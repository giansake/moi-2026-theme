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

  // BARRA DI RICERCA (header): la lente apre e chiude la barra sotto l'header.
  // In Home la barra si sposta subito sotto la copertina "Matter of Identity":
  // all'apertura la pagina scorre solo se la barra è fuori dallo schermo (senza animazione se il movimento è fermo).
  // All'apertura il cursore va nel campo; Esc chiude e riporta il focus sulla lente.
  var lente = document.querySelector('.testata-cerca');
  var barraRicerca = document.getElementById('testata-ricerca');
  var copertina = document.querySelector('.home-copertina');
  if (lente && barraRicerca) {
    if (copertina) {
      copertina.after(barraRicerca);
      barraRicerca.classList.add('testata-ricerca-home');
    }
    var apriRicerca = function (apri) {
      barraRicerca.hidden = !apri;
      lente.setAttribute('aria-expanded', apri ? 'true' : 'false');
      if (apri) {
        if (copertina) {
          var fermo = document.documentElement.classList.contains('movimento-fermo');
          barraRicerca.scrollIntoView({ behavior: fermo ? 'auto' : 'smooth', block: 'nearest' });
        }
        barraRicerca.querySelector('input[type="search"]').focus({ preventScroll: true });
      }
    };
    lente.addEventListener('click', function () {
      apriRicerca(barraRicerca.hidden);
    });
    barraRicerca.addEventListener('keydown', function (evento) {
      if (evento.key === 'Escape') {
        apriRicerca(false);
        lente.focus();
      }
    });
  }

  // MENU MOBILE (header): il bottone "Menu" apre il pannello; si chiude con "Chiudi",
  // con Esc o toccando il velo scuro. Mentre è aperto il tasto Tab resta dentro il pannello
  // e alla chiusura il focus torna sul bottone "Menu".
  var bottoneMenu = document.querySelector('.testata-apri-menu');
  var menuMobile = document.getElementById('menu-mobile');
  var velo = document.querySelector('.menu-mobile-velo');
  if (bottoneMenu && menuMobile && velo) {
    var apriMenu = function (apri) {
      menuMobile.hidden = !apri;
      velo.hidden = !apri;
      bottoneMenu.setAttribute('aria-expanded', apri ? 'true' : 'false');
      document.body.style.overflow = apri ? 'hidden' : '';
      if (apri) {
        menuMobile.querySelector('a, button').focus();
      } else {
        bottoneMenu.focus();
      }
    };
    bottoneMenu.addEventListener('click', function () {
      apriMenu(true);
    });
    menuMobile.querySelector('.menu-mobile-chiudi').addEventListener('click', function () {
      apriMenu(false);
    });
    velo.addEventListener('click', function () {
      apriMenu(false);
    });
    menuMobile.addEventListener('keydown', function (evento) {
      if (evento.key === 'Escape') {
        apriMenu(false);
        return;
      }
      // Tab sull'ultimo elemento torna al primo (e Maiusc+Tab sul primo va all'ultimo)
      if (evento.key === 'Tab') {
        var cliccabili = menuMobile.querySelectorAll('a, button');
        var primo = cliccabili[0];
        var ultimo = cliccabili[cliccabili.length - 1];
        if (evento.shiftKey && document.activeElement === primo) {
          evento.preventDefault();
          ultimo.focus();
        } else if (!evento.shiftKey && document.activeElement === ultimo) {
          evento.preventDefault();
          primo.focus();
        }
      }
    });
  }

  // FERMA MOVIMENTO (footer): se il sistema chiede meno movimento, o se qualcuno
  // ha premuto "Ferma movimento", la classe "movimento-fermo" su <html> spegne
  // tutte le animazioni (vedi css/custom.css, GENERALE). La scelta resta salvata.
  var radice = document.documentElement;
  var sistemaFermo = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var sceltaSalvata = null;
  try {
    sceltaSalvata = window.localStorage.getItem('moi-movimento');
  } catch (errore) {
    // Navigazione privata: niente memoria, si usa solo l'impostazione del sistema
  }
  var fermo = sceltaSalvata ? sceltaSalvata === 'fermo' : sistemaFermo;
  radice.classList.toggle('movimento-fermo', fermo);

  var bottoneFerma = document.querySelector('.piede-ferma');
  if (bottoneFerma) {
    var aggiornaBottone = function () {
      var attivo = radice.classList.contains('movimento-fermo');
      bottoneFerma.setAttribute('aria-pressed', attivo ? 'true' : 'false');
      bottoneFerma.textContent = attivo ? bottoneFerma.dataset.testoRiattiva : bottoneFerma.dataset.testoFerma;
    };
    aggiornaBottone();
    bottoneFerma.addEventListener('click', function () {
      var attivo = radice.classList.toggle('movimento-fermo');
      try {
        window.localStorage.setItem('moi-movimento', attivo ? 'fermo' : 'libero');
      } catch (errore) {
        // Navigazione privata: la scelta vale solo per questa pagina
      }
      aggiornaBottone();
    });
  }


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


  /* ------------------------------------------------------------------------
     HOME · Template Home: pulsante "torna su"
     ------------------------------------------------------------------------ */

  // Il cerchio "torna su": compare dopo uno schermo di scorrimento.
  // Al clic la pagina risale e il focus va sul link "Vai al contenuto",
  // così chi usa la tastiera riparte dall'inizio.
  var tornaSu = document.querySelector('.torna-su');
  if (tornaSu) {
    // Quando si vede la riga legale del footer la casella si nasconde:
    // lì c'è già il link "Torna su" e la casella lo coprirebbe
    var rigaLegale = document.querySelector('.piede-legale');
    var footerInVista = false;
    var aggiornaTornaSu = function () {
      tornaSu.classList.toggle('torna-su-visibile', window.scrollY > window.innerHeight && !footerInVista);
    };
    if (rigaLegale && 'IntersectionObserver' in window) {
      new IntersectionObserver(function (voci) {
        footerInVista = voci[0].isIntersecting;
        aggiornaTornaSu();
      }).observe(rigaLegale);
    }
    window.addEventListener('scroll', aggiornaTornaSu, { passive: true });
    aggiornaTornaSu();

    tornaSu.addEventListener('click', function (evento) {
      evento.preventDefault();
      var menoMovimento = document.documentElement.classList.contains('movimento-fermo');
      // I quadratini della freccia volano in alto, poi tornano al loro posto
      tornaSu.classList.add('torna-su-parte');
      window.setTimeout(function () {
        tornaSu.classList.remove('torna-su-parte');
      }, 600);
      window.scrollTo({ top: 0, behavior: menoMovimento ? 'auto' : 'smooth' });
      var vaiAlContenuto = document.querySelector('.skip-link');
      if (vaiAlContenuto) {
        vaiAlContenuto.focus({ preventScroll: true });
      }
    });
  }

});
