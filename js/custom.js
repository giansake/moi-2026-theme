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


  /* ------------------------------------------------------------------------
     HOME · Template Home: pulsante "torna su"
     ------------------------------------------------------------------------ */

  // Il cerchio "torna su": compare dopo uno schermo di scorrimento.
  // Al clic la pagina risale e il focus va sul link "Vai al contenuto",
  // così chi usa la tastiera riparte dall'inizio.
  var tornaSu = document.querySelector('.torna-su');
  if (tornaSu) {
    var aggiornaTornaSu = function () {
      tornaSu.classList.toggle('torna-su-visibile', window.scrollY > window.innerHeight);
    };
    window.addEventListener('scroll', aggiornaTornaSu, { passive: true });
    aggiornaTornaSu();

    tornaSu.addEventListener('click', function (evento) {
      evento.preventDefault();
      var menoMovimento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      window.scrollTo({ top: 0, behavior: menoMovimento ? 'auto' : 'smooth' });
      var vaiAlContenuto = document.querySelector('.skip-link');
      if (vaiAlContenuto) {
        vaiAlContenuto.focus({ preventScroll: true });
      }
    });
  }

});
