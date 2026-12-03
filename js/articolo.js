/* ==========================================================================
   MOI 2026 · articolo.js
   La pagina di un WORKSHOP (single-workshop.php). Si carica solo lì.

   1. La pellicola: le foto della galleria da scorrere
   2. Il visore: una foto a schermo intero

   Idea, disegno e codice di Loveth Redaelli (ramo loveth-redaelli).
   L'HTML è in template-parts/articolo/pellicola.php, il CSS in
   css/articolo.css (punti 3b e 3c).
   ========================================================================== */

(function () {
  'use strict';

  /* ------------------------------------------------------------------------
     1. LA PELLICOLA
     La pista scorre già da sola col dito e si ferma con una foto sul bordo
     sinistro del testo (scroll-snap, nel CSS). Qui: si mostrano i comandi;
     le frecce e i moduli portano una foto sul bordo; il contatore "03 / 12"
     e il modulo giallo seguono la foto sul bordo; le frecce della tastiera
     scorrono quando il focus è dentro. Non parte mai da sola.
     ------------------------------------------------------------------------ */
  document.querySelectorAll('.pellicola').forEach(function (pellicola) {
    var pista = pellicola.querySelector('.pellicola-pista');
    var voci = Array.prototype.slice.call(pellicola.querySelectorAll('.pellicola-voce'));
    var comandi = pellicola.querySelector('.pellicola-comandi');
    if (!pista || voci.length < 2 || !comandi) {
      return;
    }
    comandi.hidden = false;

    var adesso = pellicola.querySelector('.pellicola-adesso');
    var moduli = Array.prototype.slice.call(pellicola.querySelectorAll('.pellicola-modulo'));
    var attuale = 0;
    var verso = null; // la foto d'arrivo, mentre la pista scorre per un comando

    // Il bordo sinistro di un elemento sullo schermo: le foto si allineano lì
    var bordo = function (elemento) {
      return elemento.getBoundingClientRect().left;
    };

    // Segna come attuale la foto "indice": contatore "03" e modulo giallo
    var mostra = function (indice) {
      attuale = indice;
      adesso.textContent = String(attuale + 1).padStart(2, '0');
      moduli.forEach(function (modulo, numero) {
        if (numero === attuale) {
          modulo.setAttribute('aria-current', 'true');
        } else {
          modulo.removeAttribute('aria-current');
        }
      });
    };

    // Porta sul bordo della pista la foto "indice" (dopo l'ultima si torna alla prima)
    var vaiA = function (indice) {
      indice = (indice + voci.length) % voci.length;
      verso = indice;
      mostra(indice);
      pista.scrollTo({ left: pista.scrollLeft + bordo(voci[indice]) - bordo(pista), top: 0 });
    };

    // Quale foto si vede: quella col bordo più vicino al bordo della pista
    var aggiorna = function () {
      var vicina = 0;
      var distanza = Infinity;
      var inizio = bordo(pista);
      voci.forEach(function (voce, indice) {
        var d = Math.abs(bordo(voce) - inizio);
        if (d < distanza) {
          distanza = d;
          vicina = indice;
        }
      });
      if (vicina !== attuale) {
        mostra(vicina);
      }
    };

    // Lo scorrimento chiede l'aggiornamento al massimo una volta per fotogramma.
    // Se l'ha chiesto un comando, contatore e modulo mostrano subito la foto
    // d'arrivo, non quelle attraversate; si ricontrolla quando la pista si ferma.
    // "scrollend" arriva quando la pista si è fermata; dove non esiste si
    // aspetta mezzo secondo senza scorrimento
    var inAttesa = false;
    var fermo = null;
    var finito = function () {
      verso = null;
      aggiorna();
    };
    var conScrollend = 'onscrollend' in window;
    if (conScrollend) {
      pista.addEventListener('scrollend', finito);
    }
    pista.addEventListener('scroll', function () {
      if (!conScrollend) {
        window.clearTimeout(fermo);
        fermo = window.setTimeout(finito, 500);
      }
      if (verso === null && !inAttesa) {
        inAttesa = true;
        window.requestAnimationFrame(function () {
          inAttesa = false;
          aggiorna();
        });
      }
    }, { passive: true });

    pellicola.querySelectorAll('.pellicola-passo').forEach(function (bottone) {
      bottone.addEventListener('click', function () {
        vaiA(attuale + Number(bottone.dataset.passo));
      });
    });
    moduli.forEach(function (modulo) {
      modulo.addEventListener('click', function () {
        vaiA(Number(modulo.dataset.foto));
      });
    });

    // Frecce della tastiera quando il focus è su una foto o su un comando
    pellicola.addEventListener('keydown', function (evento) {
      if (evento.key === 'ArrowRight' || evento.key === 'ArrowLeft') {
        evento.preventDefault();
        vaiA(attuale + (evento.key === 'ArrowRight' ? 1 : -1));
      }
    });
  });


  /* ------------------------------------------------------------------------
     2. IL VISORE
     Ogni foto della pellicola è un link all'immagine originale. Con
     JavaScript il clic apre il visore (<dialog>: tiene il focus dentro e si
     chiude con Esc). Frecce o bottoni per scorrere; alla chiusura il focus
     torna alla foto che si stava guardando.
     ------------------------------------------------------------------------ */
  var visore = document.querySelector('.visore');
  var fotoGalleria = Array.prototype.slice.call(document.querySelectorAll('.pellicola-foto'));
  if (!visore || !fotoGalleria.length || typeof visore.showModal !== 'function') {
    return;
  }

  var didascalia = visore.querySelector('.visore-didascalia');
  var fotoAperta = 0;

  // L'immagine del visore la crea JS (nell'HTML un <img> senza src non va bene)
  var immagine = document.createElement('img');
  immagine.className = 'visore-immagine';
  immagine.alt = '';
  didascalia.parentNode.insertBefore(immagine, didascalia);

  // Mostra la foto "indice" (dopo l'ultima si torna alla prima), nella misura
  // "large" (data-grande): il file originale può essere molto pesante
  var mostraFoto = function (indice) {
    fotoAperta = (indice + fotoGalleria.length) % fotoGalleria.length;
    var link = fotoGalleria[fotoAperta];
    var miniatura = link.querySelector('img');
    immagine.src = link.dataset.grande || link.href;
    immagine.alt = miniatura ? miniatura.alt : '';
    // "3 / 6" e la didascalia, letti dai lettori di schermo a ogni cambio (aria-live)
    didascalia.textContent = (fotoAperta + 1) + ' / ' + fotoGalleria.length +
      (link.dataset.didascalia ? ' · ' + link.dataset.didascalia : '');
  };

  fotoGalleria.forEach(function (link, indice) {
    link.addEventListener('click', function (evento) {
      evento.preventDefault();
      mostraFoto(indice);
      visore.showModal();
    });
  });

  // Precedente e Successiva (data-passo = -1 o 1), e Chiudi
  visore.querySelectorAll('[data-passo]').forEach(function (bottone) {
    bottone.addEventListener('click', function () {
      mostraFoto(fotoAperta + Number(bottone.dataset.passo));
    });
  });
  visore.querySelector('.visore-chiudi').addEventListener('click', function () {
    visore.close();
  });

  // Frecce della tastiera per scorrere (Esc lo gestisce già <dialog>)
  visore.addEventListener('keydown', function (evento) {
    if (evento.key === 'ArrowRight') {
      mostraFoto(fotoAperta + 1);
    } else if (evento.key === 'ArrowLeft') {
      mostraFoto(fotoAperta - 1);
    }
  });

  // Alla chiusura (Chiudi o Esc) il focus torna alla foto che si stava guardando
  visore.addEventListener('close', function () {
    fotoGalleria[fotoAperta].focus();
  });
}());
