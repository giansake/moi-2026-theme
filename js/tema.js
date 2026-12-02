/* ==========================================================================
   MOI 2026 · tema.js
   LA PAGINA DI UN TEMA: i chip delle lingue ("Tutti", "In italiano",
   "In inglese"). Lo gestisce chi insegna. Si carica solo nelle pagine con
   il template "MOI Tema", dopo js/moi.js. JavaScript semplice, niente jQuery.

   Senza questo file i chip funzionano lo stesso: sono link (?lingua=it) e la
   pagina si ricarica con le sole card di quella lingua. Con questo file le
   card si nascondono e ricompaiono subito, senza ricaricare, e l'indirizzo
   cambia insieme a loro: un link copiato apre la pagina con la stessa scelta.
   ========================================================================== */

// Tutto il codice sta qui dentro: parte quando la pagina è pronta.
document.addEventListener('DOMContentLoaded', function () {

  var chip = document.querySelectorAll('[data-lingua-chip]'); // i chip delle lingue
  var card = document.querySelectorAll('.tema-griglia > [data-lingua]'); // le colonne con le card
  var stato = document.getElementById('tema-stato'); // la riga che legge il lettore di schermo

  // Una pagina senza chip (un tema con workshop di una lingua sola): niente da fare
  if (!chip.length) {
    return;
  }

  // Mostra le card di una lingua ('' = tutte) e segna il chip scelto
  function scegli(lingua, scelto) {
    card.forEach(function (colonna) {
      colonna.hidden = lingua !== '' && colonna.dataset.lingua !== lingua;
    });

    chip.forEach(function (uno) {
      var questo = uno === scelto;
      uno.classList.toggle('chip-scelto', questo);
      if (questo) {
        uno.setAttribute('aria-current', 'true');
      } else {
        uno.removeAttribute('aria-current');
      }
    });

    // Chi usa un lettore di schermo sente quanti workshop si vedono ora
    if (stato) {
      stato.textContent = scelto.dataset.stato || '';
    }
  }

  chip.forEach(function (uno) {
    uno.addEventListener('click', function (evento) {
      // Con Ctrl, Cmd o Maiusc il link si apre in un'altra scheda, come sempre
      if (evento.metaKey || evento.ctrlKey || evento.shiftKey || evento.altKey) {
        return;
      }
      evento.preventDefault();

      scegli(uno.dataset.linguaChip, uno);

      // L'indirizzo del chip, senza "#tema-racconti": la pagina non deve saltare
      var indirizzo = new URL(uno.href);
      indirizzo.hash = '';
      window.history.replaceState(null, '', indirizzo.toString());
    });
  });
});
