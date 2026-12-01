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
    }, { passive: true });
  }


  /* ------------------------------------------------------------------------
     COPPIA 1 · Header, menu, footer
     ------------------------------------------------------------------------ */

  // BARRA DI RICERCA (header): la lente apre e chiude la barra accanto a sé.
  // Apertura: si toglie hidden, poi (al disegno successivo) la classe "testata-ricerca-aperta"
  // fa allungare la barra dalla lente. Chiusura: si toglie la classe e, finita l'animazione,
  // torna hidden. Con il movimento fermo tutto succede subito.
  // All'apertura il cursore va nel campo; Esc chiude e riporta il focus sulla lente.
  var lente = document.querySelector('.testata-cerca');
  var barraRicerca = document.getElementById('testata-ricerca');
  if (lente && barraRicerca) {
    var campoRicerca = barraRicerca.querySelector('input[type="search"]');
    var movimentoFermo = function () {
      return document.documentElement.classList.contains('movimento-fermo');
    };
    var apriRicerca = function (apri) {
      lente.setAttribute('aria-expanded', apri ? 'true' : 'false');
      if (apri) {
        barraRicerca.hidden = false;
        window.requestAnimationFrame(function () {
          window.requestAnimationFrame(function () {
            barraRicerca.classList.add('testata-ricerca-aperta');
          });
        });
        campoRicerca.focus({ preventScroll: true });
        return;
      }
      barraRicerca.classList.remove('testata-ricerca-aperta');
      if (movimentoFermo()) {
        barraRicerca.hidden = true;
        return;
      }
      window.setTimeout(function () {
        if (!barraRicerca.classList.contains('testata-ricerca-aperta')) {
          barraRicerca.hidden = true;
        }
      }, 320);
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

  // ARCHIVIO (archive-workshop.php, anche ricerca): il bottone "Filtri" apre il pannello
  // dei filtri, "Nascondi filtri" lo chiude. I filtri sono link: funzionano anche senza JS
  // (senza JS il pannello è sempre aperto e i due bottoni restano nascosti).
  // La scelta aperto/chiuso resta salvata tra le pagine; la prima volta il pannello
  // è aperto da 1200px in su e chiuso sul telefono e sul tablet. Il server scrive
  // data-filtri="auto" (pannello visibile); lo script piccolo in archive-workshop.php lo cambia
  // subito in "aperto" o "chiuso", prima che la pagina si disegni (niente salti): qui si legge.
  var archivio = document.querySelector('.archivio[data-filtri="aperto"], .archivio[data-filtri="chiuso"]');
  if (archivio) {
    var bottoneApri = archivio.querySelector('.filtri-apri');
    var bottoneNascondi = archivio.querySelector('.filtri-nascondi');
    var titoloFiltri = archivio.querySelector('.archivio-filtri-titolo');

    // Apre o chiude il pannello e aggiorna aria-expanded sui due bottoni
    var mostraFiltri = function (aperto) {
      archivio.dataset.filtri = aperto ? 'aperto' : 'chiuso';
      bottoneApri.setAttribute('aria-expanded', aperto ? 'true' : 'false');
      bottoneNascondi.setAttribute('aria-expanded', aperto ? 'true' : 'false');
    };

    // Stato iniziale: già scritto dal template (scelta salvata, altrimenti aperto da 1200px in su)
    var apertiAllInizio = archivio.dataset.filtri === 'aperto';
    mostraFiltri(apertiAllInizio);
    bottoneApri.hidden = false;
    bottoneNascondi.hidden = false;

    // Salva la scelta per le pagine successive
    var salvaFiltri = function (aperto) {
      try {
        window.localStorage.setItem('moi-filtri', aperto ? 'aperto' : 'chiuso');
      } catch (errore) {
        // Navigazione privata: la scelta vale solo per questa pagina
      }
    };

    // "Filtri": il pannello si apre e il focus va sul suo titolo, così si continua da lì
    bottoneApri.addEventListener('click', function () {
      mostraFiltri(true);
      salvaFiltri(true);
      titoloFiltri.focus();
    });

    // "Nascondi filtri": il pannello si chiude e il focus torna sul bottone "Filtri"
    bottoneNascondi.addEventListener('click', function () {
      mostraFiltri(false);
      salvaFiltri(false);
      bottoneApri.focus();
    });
  }


  /* ------------------------------------------------------------------------
     COPPIA 5 · Singolo workshop
     ------------------------------------------------------------------------ */

  /* ---- ARTICOLO · "Come vuoi leggerlo?" (single-workshop.php) ----
     Schede con role="tab": un clic (o Invio/Spazio) mostra il pannello della scheda
     e nasconde gli altri. Con la tastiera: frecce sinistra/destra per passare alla
     scheda vicina, Home e Fine per la prima e l'ultima (focus "a giro": solo la
     scheda scelta ha tabindex 0). Senza JavaScript il selettore resta nascosto
     e si legge il racconto completo. */
  var selettore = document.querySelector('.articolo-selettore');
  if (selettore) {
    var schede = Array.prototype.slice.call(selettore.querySelectorAll('[role="tab"]'));

    // I pannelli diventano tabpanel solo qui (senza JS non ci sono schede che li controllano):
    // role, nome dalla scheda e tabindex 0 solo se dentro non c'è niente che prende già il focus
    var elementiFocus = 'a[href], button, input, select, textarea, video[controls], audio[controls], [tabindex]:not([tabindex="-1"])';
    schede.forEach(function (scheda) {
      var pannello = document.getElementById(scheda.getAttribute('aria-controls'));
      pannello.setAttribute('role', 'tabpanel');
      pannello.setAttribute('aria-labelledby', scheda.id);
      if (!pannello.querySelector(elementiFocus)) {
        pannello.tabIndex = 0;
      }
    });

    // Sceglie una scheda: aria-selected, tabindex e pannello visibile
    var scegliScheda = function (scelta, spostaFocus) {
      schede.forEach(function (scheda) {
        var attiva = scheda === scelta;
        scheda.setAttribute('aria-selected', attiva ? 'true' : 'false');
        scheda.tabIndex = attiva ? 0 : -1;
        document.getElementById(scheda.getAttribute('aria-controls')).hidden = !attiva;
      });
      if (spostaFocus) {
        scelta.focus();
      }
    };

    selettore.hidden = false;

    schede.forEach(function (scheda, posizione) {
      scheda.addEventListener('click', function () {
        scegliScheda(scheda, false);
      });
      scheda.addEventListener('keydown', function (evento) {
        var nuova = null;
        if (evento.key === 'ArrowRight') {
          nuova = schede[(posizione + 1) % schede.length];
        } else if (evento.key === 'ArrowLeft') {
          nuova = schede[(posizione - 1 + schede.length) % schede.length];
        } else if (evento.key === 'Home') {
          nuova = schede[0];
        } else if (evento.key === 'End') {
          nuova = schede[schede.length - 1];
        }
        if (nuova) {
          evento.preventDefault();
          scegliScheda(nuova, true);
        }
      });
    });

    // "Leggi il racconto completo": sceglie la scheda del racconto completo e ci porta il focus
    var leggiTutto = document.querySelector('.articolo-leggi-tutto');
    if (leggiTutto) {
      leggiTutto.addEventListener('click', function () {
        scegliScheda(document.getElementById('articolo-scheda-' + leggiTutto.dataset.scheda), true);
      });
    }
  }

  /* ---- ARTICOLO · Visore della galleria ----
     Ogni foto della galleria è un link all'immagine grande. Con JavaScript il clic apre
     il visore (<dialog>, che tiene il focus dentro e si chiude con Esc): frecce
     o bottoni per scorrere, alla chiusura il focus torna alla foto di partenza. */
  var visore = document.querySelector('.articolo-visore');
  var fotoGalleria = Array.prototype.slice.call(document.querySelectorAll('.articolo-galleria-foto'));
  if (visore && fotoGalleria.length && typeof visore.showModal === 'function') {
    var didascaliaVisore = visore.querySelector('.articolo-visore-didascalia');
    var fotoAperta = 0;

    // L'immagine del visore la crea JS (nell'HTML non c'è un <img> senza src), prima della didascalia
    var immagineVisore = document.createElement('img');
    immagineVisore.className = 'articolo-visore-immagine';
    immagineVisore.alt = '';
    didascaliaVisore.parentNode.insertBefore(immagineVisore, didascaliaVisore);

    // Mostra la foto numero "indice" (dopo l'ultima si torna alla prima),
    // nella misura "large" (data-grande), non il file originale che può essere molto pesante
    var mostraFoto = function (indice) {
      fotoAperta = (indice + fotoGalleria.length) % fotoGalleria.length;
      var link = fotoGalleria[fotoAperta];
      var miniatura = link.querySelector('img');
      immagineVisore.src = link.dataset.grande || link.href;
      immagineVisore.alt = miniatura ? miniatura.alt : '';
      // "3 / 6" e la didascalia, letti dai lettori di schermo a ogni cambio (aria-live)
      didascaliaVisore.textContent = (fotoAperta + 1) + ' / ' + fotoGalleria.length +
        (link.dataset.didascalia ? ' · ' + link.dataset.didascalia : '');
    };

    fotoGalleria.forEach(function (link, indice) {
      link.addEventListener('click', function (evento) {
        evento.preventDefault();
        mostraFoto(indice);
        visore.showModal();
      });
    });

    // Bottoni Precedente e Successiva (data-passo = -1 o 1) e Chiudi
    visore.querySelectorAll('[data-passo]').forEach(function (bottone) {
      bottone.addEventListener('click', function () {
        mostraFoto(fotoAperta + Number(bottone.dataset.passo));
      });
    });
    visore.querySelector('.articolo-visore-chiudi').addEventListener('click', function () {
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
  }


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


  /* ------------------------------------------------------------------------
     TEAM · Sottopagine dei team (template-team.php)
     ------------------------------------------------------------------------ */

  // VIDEO DEI TEAM (il ledwall nell'apertura del team Motion): muti, in loop, decorativi.
  // Qui si tolgono i controlli del browser, il video si nasconde ai lettori di schermo
  // (la didascalia sotto lo racconta) e compare il bottone Pausa/Riproduci (WCAG 2.2.2).
  // Il video parte da solo solo se il movimento è libero e se si vede sullo schermo.
  // Con "Ferma movimento" o "riduci movimento" si ferma e torna al poster.
  // Chi preme Pausa o Riproduci decide lui, finché non cambia l'impostazione del movimento.
  var videoTeam = Array.prototype.slice.call(document.querySelectorAll('.team-video'));
  videoTeam.forEach(function (contenitore) {
    var video = contenitore.querySelector('video');
    var bottoneVideo = contenitore.querySelector('.team-video-bottone');
    if (!video || !bottoneVideo) {
      return;
    }
    var inVista = !('IntersectionObserver' in window);
    var sceltaVideo = ''; // '' = decide la pagina, 'pausa' o 'riproduci' = ha deciso chi guarda

    video.removeAttribute('controls');
    video.removeAttribute('aria-label');
    video.setAttribute('aria-hidden', 'true');
    bottoneVideo.hidden = false;

    // Scritta ed etichetta del bottone: dicono cosa succede se lo premi
    var aggiornaBottoneVideo = function () {
      var fermo = video.paused;
      bottoneVideo.textContent = fermo ? bottoneVideo.dataset.testoRiproduci : bottoneVideo.dataset.testoPausa;
      bottoneVideo.setAttribute('aria-label', fermo ? bottoneVideo.dataset.etichettaRiproduci : bottoneVideo.dataset.etichettaPausa);
    };

    // Fa partire o ferma il video: conta prima la scelta di chi guarda, poi il movimento
    var decidiVideo = function () {
      var movimentoFermo = document.documentElement.classList.contains('movimento-fermo');
      var parte = inVista && (sceltaVideo ? sceltaVideo === 'riproduci' : !movimentoFermo);
      if (parte && video.paused) {
        var promessa = video.play();
        if (promessa) {
          promessa.catch(function () {
            // Il browser non lo lascia partire: resta il poster e il bottone dice "Riproduci"
            aggiornaBottoneVideo();
          });
        }
      } else if (!parte && !video.paused) {
        video.pause();
      }
    };

    video.addEventListener('play', aggiornaBottoneVideo);
    video.addEventListener('pause', aggiornaBottoneVideo);

    bottoneVideo.addEventListener('click', function () {
      sceltaVideo = video.paused ? 'riproduci' : 'pausa';
      decidiVideo();
    });

    // Fuori dallo schermo il video si ferma (meno batteria), quando torna in vista riparte
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (voci) {
        inVista = voci[0].isIntersecting;
        decidiVideo();
      }).observe(video);
    }

    // "Ferma movimento" premuto nel footer: la classe su <html> cambia. Se il movimento si ferma,
    // il video si ferma e torna al poster (load); la scelta di chi guarda si azzera
    var eraFermo = document.documentElement.classList.contains('movimento-fermo');
    new MutationObserver(function () {
      var oraFermo = document.documentElement.classList.contains('movimento-fermo');
      if (oraFermo === eraFermo) {
        return;
      }
      eraFermo = oraFermo;
      sceltaVideo = '';
      if (oraFermo) {
        video.pause();
        video.load();
      }
      decidiVideo();
    }).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });

    aggiornaBottoneVideo();
    decidiVideo();
  });


  /* ------------------------------------------------------------------------
     APERTURA (splash) · js/splash.js
     ------------------------------------------------------------------------ */

  // APERTURA (solo Home): alla prima visita, sopra la pagina, la stanza di moduli MOI 2026.
  // Il template Home scrive in data-apertura l'indirizzo di js/splash.js: il modulo e three.js
  // si scaricano SOLO qui (import dinamico), quindi dalla seconda visita non pesano niente.
  // Si rivede con ?apertura=1 (link "Rivedi l'apertura" nel footer).
  // Niente apertura se: già vista ("moi-apertura" = "vista"), risparmio dati, niente WebGL 2.
  // Se splash.js non arriva in 5 secondi o non si carica, la pagina resta com'è.
  // La classe "apertura-in-arrivo" (fondo bordeaux, pagina nascosta) può essere già su <html>,
  // messa da header.php prima che la pagina si disegni: se l'apertura non parte, qui si toglie.
  var radiceApertura = document.documentElement;
  var lasciaPerdere = function () {
    radiceApertura.classList.remove('apertura-in-arrivo');
  };
  var aperturaPartita = false;
  var contenutoHome = document.querySelector('[data-apertura]');
  if (contenutoHome) {
    var rivediApertura = new URLSearchParams(window.location.search).get('apertura') === '1';
    var aperturaVista = false;
    try {
      aperturaVista = window.localStorage.getItem('moi-apertura') === 'vista';
    } catch (errore) {
      // Navigazione privata: niente memoria, l'apertura si vede
    }
    var risparmioDati = (navigator.connection && navigator.connection.saveData) ||
      window.matchMedia('(prefers-reduced-data: reduce)').matches;

    // WebGL 2 (serve a three.js): si prova su una tela di prova, poi la si libera
    var provaWebgl = function () {
      try {
        var contesto = document.createElement('canvas').getContext('webgl2');
        if (!contesto) {
          return false;
        }
        var libera = contesto.getExtension('WEBGL_lose_context');
        if (libera) {
          libera.loseContext();
        }
        return true;
      } catch (errore) {
        return false;
      }
    };

    if ((rivediApertura || (!aperturaVista && !risparmioDati)) && provaWebgl()) {
      // Mentre arriva splash.js: fondo bordeaux e pagina nascosta (css/custom.css, APERTURA)
      aperturaPartita = true;
      radiceApertura.classList.add('apertura-in-arrivo');
      var attesaApertura = window.setTimeout(lasciaPerdere, 5000);
      var testiApertura = {};
      try {
        testiApertura = JSON.parse(contenutoHome.dataset.aperturaTesti || '{}');
      } catch (errore) {
        // Testi illeggibili: splash.js usa i suoi testi italiani
      }
      import(contenutoHome.dataset.apertura).then(function (modulo) {
        window.clearTimeout(attesaApertura);
        // Arrivato troppo tardi: la pagina è già tornata visibile, niente apertura
        if (radiceApertura.classList.contains('apertura-in-arrivo')) {
          modulo.apriApertura(testiApertura);
        }
      }).catch(function (errore) {
        window.clearTimeout(attesaApertura);
        lasciaPerdere();
        console.warn('MOI 2026: apertura non disponibile', errore);
      });
    }
  }
  // Niente apertura (già vista, risparmio dati, niente WebGL, pagina senza data-apertura): pagina visibile
  if (!aperturaPartita) {
    lasciaPerdere();
  }

});
