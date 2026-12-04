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


/* ==========================================================================
   3. IL CRITTOGRAMMA (4 dicembre 2026)
   Solo nei racconti con il campo "Crittogramma" acceso (il bottone lo stampa
   template-parts/articolo/corpo.php). Il bottone "Leggi in crittogramma"
   cifra il titolo e il racconto: ogni lettera diventa sempre la stessa altra
   lettera, della stessa larghezza (strette con strette, tonde con tonde),
   così le parole cifrate hanno la sagoma di quelle vere. Si decifra:
     - la BANDA   una fascia ferma al 45% dello schermo, segnata da una
                  lineetta nel margine: le righe del racconto che ci passano
                  dentro si leggono. Scorrere è leggere. Computer e telefono
     - la LENTE   solo col mouse: un'ellisse 360 x 64 px intorno al puntatore
                  decifra le parole intere che tocca
     - il TITOLO  col mouse sopra; col dito, un tocco lo apre per 3 secondi
   Il testo non si muove mai: ogni lettera tiene le due forme nella stessa
   casella, larga quanto la lettera vera. Chi usa uno screen reader sente
   il testo vero (visually-hidden); le lettere sono aria-hidden. Premuto di
   nuovo, il bottone rimette i nodi di testo originali, identici.
   Prototipo e note: resources/2026/prototipi/crittogramma (Giammarco).
   CSS: css/articolo.css, punto 6
   ========================================================================== */

(function () {
  'use strict';

  var bottone = document.querySelector('.critto-bottone');
  var main = document.querySelector('main.articolo');
  if (!bottone || !main) {
    return;
  }
  var nota = document.querySelector('.critto-nota');
  var titolo = main.querySelector('.apertura-titolo');
  var conMouse = window.matchMedia('(hover: hover) and (pointer: fine)');

  var LENTE_L = 360; // larghezza della lente, px
  var ALTEZZA = 64;  // altezza della lente e della banda, px

  /* ------------------------------------------------------------------------
     DIVIDI E RIPRISTINA: ogni nodo di testo diventa il testo vero per gli
     screen reader + una <span> per lettera, raggruppate per parola
     ------------------------------------------------------------------------ */
  var segmentatore = window.Intl && Intl.Segmenter ? new Intl.Segmenter('it', { granularity: 'grapheme' }) : null;
  var lettere = function (parola) {
    if (segmentatore) {
      return Array.from(segmentatore.segment(parola), function (s) { return s.segment; });
    }
    return Array.from(parola);
  };

  var sostituiti = []; // [ [ span sostituto, nodo di testo originale ], ... ]
  var glifi = [];

  var dividi = function (radice) {
    var camminatore = document.createTreeWalker(radice, NodeFilter.SHOW_TEXT, {
      acceptNode: function (nodo) {
        return nodo.nodeValue.trim() ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT;
      }
    });
    var nodi = [];
    while (camminatore.nextNode()) {
      nodi.push(camminatore.currentNode);
    }
    nodi.forEach(function (nodo) {
      var involucro = document.createElement('span');
      involucro.className = 'critto';
      var vero = document.createElement('span');
      vero.className = 'visually-hidden';
      vero.textContent = nodo.nodeValue;
      involucro.appendChild(vero);
      var segni = document.createElement('span');
      segni.className = 'critto-segni';
      segni.setAttribute('aria-hidden', 'true');
      nodo.nodeValue.split(/(\s+)/).forEach(function (pezzo) {
        if (!pezzo) {
          return;
        }
        if (/^\s+$/.test(pezzo)) {
          segni.appendChild(document.createTextNode(' ')); // qui si può andare a capo
          return;
        }
        var parola = document.createElement('span');
        parola.className = 'critto-parola'; // non si spezza a metà
        lettere(pezzo).forEach(function (carattere) {
          var glifo = document.createElement('span');
          glifo.className = 'critto-glifo';
          glifo.dataset.vero = carattere;
          parola.appendChild(glifo);
          glifi.push(glifo);
        });
        segni.appendChild(parola);
      });
      involucro.appendChild(segni);
      nodo.parentNode.replaceChild(involucro, nodo);
      sostituiti.push([involucro, nodo]);
    });
  };

  var ripristina = function () {
    sostituiti.forEach(function (coppia) {
      coppia[0].replaceWith(coppia[1]);
    });
    sostituiti = [];
    glifi = [];
  };

  /* ------------------------------------------------------------------------
     LA CHIAVE: dentro ogni famiglia di larghezza ogni lettera prende la
     successiva (nessuna resta se stessa). Numeri e punteggiatura restano
     ------------------------------------------------------------------------ */
  var CHIAVE = {};
  ['ijlftr', 'acesvxyzk', 'bdghnopqu', 'mw'].forEach(function (gruppo) {
    for (var i = 0; i < gruppo.length; i++) {
      CHIAVE[gruppo.charAt(i)] = gruppo.charAt((i + 1) % gruppo.length);
    }
  });
  var cifra = function (carattere) {
    var base = carattere.normalize('NFD').charAt(0);
    var minuscola = base.toLowerCase();
    var nuova = CHIAVE[minuscola];
    if (!nuova) {
      return carattere;
    }
    return base === minuscola ? nuova : nuova.toUpperCase();
  };

  // La larghezza di un carattere in un font, misurata una volta sola
  var tela = document.createElement('canvas').getContext('2d');
  var misure = {};
  var larghezza = function (font, carattere) {
    var chiave = font + '|' + carattere;
    if (!(chiave in misure)) {
      tela.font = font;
      misure[chiave] = tela.measureText(carattere).width;
    }
    return misure[chiave];
  };

  // Ogni lettera: la forma vera (invisibile, dà la larghezza alla casella) e
  // sopra quella cifrata, centrata e stretta o allargata (--k) per occupare
  // lo stesso spazio. Decifrare cambia solo cosa si vede: niente si sposta
  var cifraTutto = function () {
    var fontDi = new Map();
    glifi.forEach(function (g) {
      var vero = g.dataset.vero;
      var finta = cifra(vero);
      var blocco = g.parentNode.parentNode;
      if (!fontDi.has(blocco)) {
        var stile = getComputedStyle(g);
        fontDi.set(blocco, stile.fontStyle + ' ' + stile.fontWeight + ' ' + stile.fontSize + ' ' + stile.fontFamily);
      }
      var font = fontDi.get(blocco);
      var k = finta === vero ? 1 : larghezza(font, vero) / Math.max(1, larghezza(font, finta));
      var formaVera = document.createElement('span');
      formaVera.className = 'critto-forma-vera';
      formaVera.textContent = vero;
      var formaCifrata = document.createElement('span');
      formaCifrata.className = 'critto-forma-cifrata';
      formaCifrata.textContent = finta;
      formaCifrata.style.setProperty('--k', Math.min(1.25, Math.max(0.7, k)).toFixed(2));
      g.appendChild(formaVera);
      g.appendChild(formaCifrata);
    });
  };

  /* ------------------------------------------------------------------------
     BANDA, LENTE E TITOLO: una parola si legge (critto-chiaro) se vale
     almeno una delle tre
     ------------------------------------------------------------------------ */
  var richiesta = null;
  var puntatore = null; // il centro della lente (solo mouse), o null
  var titoloAperto = false;
  var timerTitolo = null;

  var segnoBanda = document.createElement('div');
  segnoBanda.className = 'critto-banda';
  segnoBanda.setAttribute('aria-hidden', 'true');
  segnoBanda.hidden = true;
  main.appendChild(segnoBanda);

  var nellaLente = function (r, larga) {
    var x = Math.max(r.left, Math.min(puntatore.x, r.right));
    var y = Math.max(r.top, Math.min(puntatore.y, r.bottom));
    var dx = (x - puntatore.x) / (larga / 2);
    var dy = (y - puntatore.y) / (ALTEZZA / 2);
    return dx * dx + dy * dy <= 1;
  };

  var aggiorna = function () {
    richiesta = null;
    var colonna = main.querySelector('.articolo-colonna').getBoundingClientRect();
    var sopra = window.innerHeight * 0.45 - ALTEZZA / 2;
    var sotto = sopra + ALTEZZA;
    var larga = Math.min(LENTE_L, colonna.width); // la lente non è mai più larga del testo
    segnoBanda.hidden = !(colonna.top < sotto && colonna.bottom > sopra);
    segnoBanda.style.top = sopra + 'px';
    segnoBanda.style.height = ALTEZZA + 'px';
    segnoBanda.style.left = Math.max(4, colonna.left - 14) + 'px';

    main.querySelectorAll('.critto-parola').forEach(function (p) {
      var r = p.getBoundingClientRect();
      var nelTitolo = !!p.closest('.apertura-titolo');
      // nella banda: almeno metà dell'altezza della parola è nella fascia
      var nellaBanda = !nelTitolo && Math.min(r.bottom, sotto) - Math.max(r.top, sopra) > r.height / 2;
      var si = nellaBanda || (nelTitolo && titoloAperto) || (puntatore !== null && nellaLente(r, larga));
      if (si !== p.classList.contains('critto-chiaro')) {
        p.classList.toggle('critto-chiaro', si);
      }
    });
  };
  var chiedi = function () {
    if (!richiesta) {
      richiesta = requestAnimationFrame(aggiorna);
    }
  };

  var lenteMuovi = function (evento) {
    if (evento.pointerType === 'touch') {
      return; // col dito si scorre
    }
    puntatore = { x: evento.clientX, y: evento.clientY };
    chiedi();
  };
  var lenteEsce = function () {
    puntatore = null;
    chiedi();
  };

  var apriTitolo = function (si) {
    titoloAperto = si;
    chiedi();
  };
  var titoloEntra = function (evento) {
    if (evento.pointerType !== 'touch') {
      clearTimeout(timerTitolo);
      apriTitolo(true);
    }
  };
  var titoloEsce = function (evento) {
    if (evento.pointerType !== 'touch') {
      apriTitolo(false);
    }
  };
  var titoloTocco = function (evento) {
    if (evento.pointerType !== 'touch') {
      return;
    }
    apriTitolo(true);
    clearTimeout(timerTitolo);
    timerTitolo = setTimeout(function () {
      apriTitolo(false);
    }, 3000);
  };

  /* ------------------------------------------------------------------------
     IL BOTTONE: accende e spegne. Le scritte arrivano dal PHP (tradotte)
     ------------------------------------------------------------------------ */
  var accendi = function () {
    main.querySelectorAll('.apertura-titolo, .articolo-testo').forEach(dividi);
    cifraTutto();
    main.classList.add('critto-attivo');
    window.addEventListener('scroll', chiedi, { passive: true });
    window.addEventListener('resize', chiedi);
    if (conMouse.matches) {
      main.addEventListener('pointermove', lenteMuovi);
      main.addEventListener('pointerleave', lenteEsce);
    }
    if (titolo) {
      titolo.addEventListener('pointerenter', titoloEntra);
      titolo.addEventListener('pointerleave', titoloEsce);
      titolo.addEventListener('pointerup', titoloTocco);
    }
    if (nota) {
      nota.textContent = conMouse.matches ? nota.dataset.mouse : nota.dataset.dito;
      nota.hidden = false;
    }
    aggiorna();
  };

  var spegni = function () {
    window.removeEventListener('scroll', chiedi);
    window.removeEventListener('resize', chiedi);
    main.removeEventListener('pointermove', lenteMuovi);
    main.removeEventListener('pointerleave', lenteEsce);
    if (titolo) {
      titolo.removeEventListener('pointerenter', titoloEntra);
      titolo.removeEventListener('pointerleave', titoloEsce);
      titolo.removeEventListener('pointerup', titoloTocco);
    }
    clearTimeout(timerTitolo);
    cancelAnimationFrame(richiesta);
    richiesta = null;
    puntatore = null;
    titoloAperto = false;
    segnoBanda.hidden = true;
    main.classList.remove('critto-attivo');
    ripristina();
    if (nota) {
      nota.hidden = true;
    }
  };

  var acceso = false;
  bottone.addEventListener('click', function () {
    acceso = !acceso;
    if (acceso) {
      accendi();
    } else {
      spegni();
    }
    bottone.setAttribute('aria-pressed', acceso ? 'true' : 'false');
    bottone.textContent = acceso ? bottone.dataset.acceso : bottone.dataset.spento;
  });
}());
