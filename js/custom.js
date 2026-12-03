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

  // MENU DESKTOP CHE SI COLORA: al click su una voce, quella voce prende la classe
  // "testata-voce-scelta" (il blocco giallo si riempie da sinistra) e il menu "testata-voci-scelta"
  // (la pagina attuale si svuota), mentre il browser apre la nuova pagina.
  // Tornando indietro con il browser (pagina dalla cache) le classi si tolgono.
  var vociMenu = document.querySelector('.testata-voci');
  if (vociMenu) {
    var azzeraScelta = function () {
      vociMenu.classList.remove('testata-voci-scelta');
      vociMenu.querySelectorAll('.testata-voce-scelta').forEach(function (voce) {
        voce.classList.remove('testata-voce-scelta');
      });
    };
    vociMenu.addEventListener('click', function (evento) {
      var voce = evento.target.closest('a');
      // Ctrl/Cmd+click apre un'altra scheda: qui non cambia niente.
      // "Temi" apre la tendina e non cambia pagina: niente blocco giallo
      if (!voce || evento.metaKey || evento.ctrlKey || evento.shiftKey) return;
      azzeraScelta();
      voce.classList.add('testata-voce-scelta');
      vociMenu.classList.add('testata-voci-scelta');
    });
    window.addEventListener('pageshow', function (evento) {
      if (evento.persisted) azzeraScelta();
    });
  }

  // SCIA ARANCIO TRA LE VOCI: un blocco arancio (span decorativo) segue il mouse
  // o la tastiera da una voce all'altra. JS calcola solo dove deve andare
  // (variabili --scia-sinistra e --scia-destra) e la direzione del viaggio;
  // il movimento lo fa il CSS (sezione COPPIA 1, "SCIA ARANCIO TRA LE VOCI").
  if (vociMenu) {
    var scia = document.createElement('span');
    scia.className = 'testata-voci-scia';
    scia.setAttribute('aria-hidden', 'true');
    vociMenu.appendChild(scia);
    vociMenu.classList.add('testata-voci-con-scia');
    var sciaVisibile = false;
    var chiusuraScia = null;
    var ultimaSinistra = null;
    var voceSorvolata = null;
    var voceFocus = null;
    var voceAttuale = null;
    // La pagina in cui ci si trova: il suo giallo diventa la scia (un solo blocco colorato)
    var paginaAttiva = vociMenu.querySelector('[aria-current="page"]');
    var ritornoScia = null;
    // Ultima posizione orizzontale del mouse: decide da che lato la scia si apre e si chiude
    var ultimoX = null;
    var latoScia = function () {
      var box = scia.getBoundingClientRect();
      var centro = box.width ? box.left + box.width / 2 : null;
      if (ultimoX === null || centro === null) return 'left';
      return ultimoX < centro ? 'left' : 'right';
    };

    // Mette la scia sopra una voce all'istante, senza viaggio né salita
    var piazzaScia = function (voce) {
      var menuBox = vociMenu.getBoundingClientRect();
      var voceBox = voce.getBoundingClientRect();
      scia.classList.add('testata-voci-scia-subito');
      scia.classList.remove('testata-voci-scia-destra', 'testata-voci-scia-sinistra');
      scia.style.setProperty('--scia-sinistra', (voceBox.left - menuBox.left) + 'px');
      scia.style.setProperty('--scia-destra', (menuBox.right - voceBox.right) + 'px');
      ultimaSinistra = voceBox.left - menuBox.left;
      void scia.offsetWidth; // il browser registra la posizione prima del viaggio
      scia.classList.remove('testata-voci-scia-subito');
    };

    // Posiziona la scia: durante la chiusura conserva il viaggio orizzontale.
    var portaScia = function (voce, senzaViaggio) {
      window.clearTimeout(chiusuraScia);
      chiusuraScia = null;
      window.clearTimeout(ritornoScia);
      ritornoScia = null;
      scia.classList.remove('testata-voci-scia-ritorno');
      // Prima entrata con una pagina attiva: il giallo si stacca dalla sua voce
      // e parte da lì verso la voce sorvolata (il colore passa da una all'altra)
      if (!sciaVisibile && paginaAttiva && !senzaViaggio) {
        piazzaScia(paginaAttiva);
        scia.classList.add('testata-voci-scia-visibile');
        vociMenu.classList.add('testata-voci-in-viaggio');
        sciaVisibile = true;
      }
      voceAttuale = voce;
      var menuBox = vociMenu.getBoundingClientRect();
      var voceBox = voce.getBoundingClientRect();
      var sinistra = voceBox.left - menuBox.left;
      var destra = menuBox.right - voceBox.right;
      if (!sciaVisibile && !senzaViaggio) {
        // Entrata senza pagina attiva: si apre dal lato da cui arriva il mouse
        var centroVoce = voce.getBoundingClientRect();
        centroVoce = centroVoce.left + centroVoce.width / 2;
        scia.style.setProperty('--scia-origine', ultimoX !== null && ultimoX > centroVoce ? 'right' : 'left');
      }
      if (!sciaVisibile || senzaViaggio) {
        // Prima entrata e resize: aggiorna i bordi senza viaggio, mantenendo la salita.
        scia.classList.remove('testata-voci-scia-destra', 'testata-voci-scia-sinistra');
      } else {
        // Il bordo davanti guida il viaggio verso la nuova voce.
        var versoDestra = sinistra > ultimaSinistra;
        scia.classList.toggle('testata-voci-scia-destra', versoDestra);
        scia.classList.toggle('testata-voci-scia-sinistra', !versoDestra);
      }
      scia.style.setProperty('--scia-sinistra', sinistra + 'px');
      scia.style.setProperty('--scia-destra', destra + 'px');
      ultimaSinistra = sinistra;
      sciaVisibile = true;
      scia.classList.add('testata-voci-scia-visibile');
    };

    // La scia è nascosta solo quando sono trascorsi i 250 ms della discesa.
    var nascondiScia = function () {
      voceAttuale = null;
      if (!sciaVisibile || chiusuraScia !== null || ritornoScia !== null) return;
      // Con una pagina attiva la scia torna sulla sua voce, ridiventa gialla
      // e lascia il posto al giallo fisso della voce
      if (paginaAttiva) {
        portaScia(paginaAttiva);
        voceAttuale = null;
        scia.classList.add('testata-voci-scia-ritorno');
        ritornoScia = window.setTimeout(function () {
          ritornoScia = null;
          sciaVisibile = false;
          scia.classList.add('testata-voci-scia-subito');
          scia.classList.remove('testata-voci-scia-visibile', 'testata-voci-scia-ritorno');
          // Consegna: il giallo fisso riappare pieno all'istante, senza risalire
          vociMenu.classList.add('testata-voci-consegna');
          vociMenu.classList.remove('testata-voci-in-viaggio');
          void scia.offsetWidth;
          scia.classList.remove('testata-voci-scia-subito');
          vociMenu.classList.remove('testata-voci-consegna');
        }, 450);
        return;
      }
      // Uscita senza pagina attiva: si richiude verso il lato da cui esce il mouse
      scia.style.setProperty('--scia-origine', latoScia());
      scia.classList.remove('testata-voci-scia-visibile');
      chiusuraScia = window.setTimeout(function () {
        sciaVisibile = false;
        chiusuraScia = null;
      }, 250);
    };

    // L'ultima interazione guida la scia; se termina, resta l'altra voce attiva.
    var aggiornaScia = function (voce) {
      var destinazione = voce || voceSorvolata || voceFocus;
      if (destinazione) portaScia(destinazione);
      else nascondiScia();
    };

    // Il mouse segue le singole voci, compresi gli spazi vuoti tra loro.
    vociMenu.addEventListener('mouseover', function (evento) {
      ultimoX = evento.clientX;
      voceSorvolata = evento.target.closest('a');
      aggiornaScia(voceSorvolata);
    });
    // Uscendo da una voce conserva l'eventuale destinazione del mouse o il focus.
    vociMenu.addEventListener('mouseout', function (evento) {
      ultimoX = evento.clientX;
      var destinazione = evento.relatedTarget;
      voceSorvolata = destinazione && vociMenu.contains(destinazione)
        ? destinazione.closest('a') : null;
      aggiornaScia(voceSorvolata);
    });
    // Il focus da tastiera resta indipendente dal mouse.
    vociMenu.addEventListener('focusin', function (evento) {
      var voce = evento.target.closest('a');
      voceFocus = voce && voce.matches(':focus-visible') ? voce : null;
      aggiornaScia(voceFocus);
    });
    // Perdendo il focus, la scia torna alla voce ancora sorvolata.
    vociMenu.addEventListener('focusout', function () {
      voceFocus = null;
      aggiornaScia();
    });

    // Ricalcola i bordi senza viaggio; se il menu scompare, azzera ogni stato.
    var ridimensionaScia = function () {
      if (!vociMenu.getClientRects().length || !vociMenu.getBoundingClientRect().width) {
        window.clearTimeout(chiusuraScia);
        chiusuraScia = null;
        sciaVisibile = false;
        voceSorvolata = null;
        voceFocus = null;
        voceAttuale = null;
        ultimaSinistra = null;
        scia.classList.remove('testata-voci-scia-visibile', 'testata-voci-scia-destra', 'testata-voci-scia-sinistra');
        scia.style.removeProperty('--scia-sinistra');
        scia.style.removeProperty('--scia-destra');
      } else if (voceAttuale) {
        portaScia(voceAttuale, true);
      }
    };
    // Osserva anche i cambiamenti di dimensione dovuti al contenuto del menu.
    if (window.ResizeObserver) {
      var osservatoreScia = new ResizeObserver(ridimensionaScia);
      osservatoreScia.observe(vociMenu);
    }
    // Il resize della finestra copre anche gli spostamenti ai breakpoint.
    window.addEventListener('resize', ridimensionaScia);
  }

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
    // Rendiamo inerti solo i fratelli del pannello e dei suoi antenati.
    // Conserviamo i valori precedenti, anche per la barra amministrativa WordPress.
    var sfondoMenu = [];
    var scorrimentoPrima = '';
    var menuAperto = false;
    var apriMenu = function (apri) {
      if (apri === menuAperto) return;
      menuAperto = apri;
      bottoneMenu.setAttribute('aria-expanded', apri ? 'true' : 'false');
      if (apri) {
        scorrimentoPrima = document.body.style.overflow;
        menuMobile.hidden = false;
        velo.hidden = false;
        menuMobile.querySelector('a, button').focus();
        var ramo = menuMobile;
        while (ramo.parentElement) {
          Array.from(ramo.parentElement.children).forEach(function (elemento) {
            if (elemento !== ramo && elemento !== velo && !elemento.contains(velo)) {
              sfondoMenu.push({ elemento: elemento, inerte: elemento.inert });
              elemento.inert = true;
            }
          });
          ramo = ramo.parentElement;
          if (ramo === document.body) break;
        }
        document.body.style.overflow = 'hidden';
      } else {
        sfondoMenu.forEach(function (stato) { stato.elemento.inert = stato.inerte; });
        sfondoMenu = [];
        menuMobile.hidden = true;
        velo.hidden = true;
        document.body.style.overflow = scorrimentoPrima;
        bottoneMenu.focus({ preventScroll: true });
      }
    };
    // Uscendo dal layout mobile sblocchiamo la pagina senza lasciare un menu invisibile.
    window.matchMedia('(min-width: 1200px)').addEventListener('change', function (evento) {
      if (evento.matches && menuAperto) apriMenu(false);
    });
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

  // TEMA CHIARO / SCURO (header): header.php mette già data-tema su <html> prima del disegno.
  // Qui il bottone sole/luna lo cambia e salva la scelta in "moi-tema"; aria-pressed dice
  // ai lettori di schermo se il tema scuro è attivo. Il colore della barra del browser
  // (meta theme-color) segue il fondo della pagina.
  var bottoneTema = document.querySelector('.testata-tema');
  var metaColore = document.querySelector('meta[name="theme-color"]');
  var mostraTema = function () {
    var scuro = radice.dataset.tema === 'scuro';
    if (bottoneTema) {
      bottoneTema.setAttribute('aria-pressed', scuro ? 'true' : 'false');
    }
    if (metaColore) {
      metaColore.setAttribute('content', scuro ? '#561317' : '#ffffff');
    }
  };
  mostraTema();
  if (bottoneTema) {
    bottoneTema.addEventListener('click', function () {
      radice.dataset.tema = radice.dataset.tema === 'scuro' ? 'chiaro' : 'scuro';
      try {
        window.localStorage.setItem('moi-tema', radice.dataset.tema);
      } catch (errore) {
        // Navigazione privata: la scelta vale solo per questa pagina
      }
      mostraTema();
    });
  }

  // PATTERN IN MOVIMENTO e TITOLO STAMPATO: il linguaggio della splash, non uno slider.
  // Vedi css/custom.css "PATTERN IN MOVIMENTO" per i 12 principi usati.
  // - Fasce (.separatore-moduli, .piede-fascia): JS scarica l'SVG dello sfondo una volta,
  //   lo mette in linea come piastrelle e avvolge ogni modulo in un gruppo animabile.
  //   I moduli crescono a scalini, a chiazze (ordine dato da "chiazza", come patchAt della
  //   splash), quando la fascia arriva sullo schermo. A riposo, ogni 2,4 s, una piccola
  //   chiazza respira oppure un modulo fa il gesto dell'hover (come i moduli del ledwall).
  // - Campi a immagine: caselle del colore del fondo li coprono e si ritirano a chiazze.
  // - Titolo e date della copertina: un'onda di simboli dei temi "stampa" ogni riga.
  // Tutto aspetta che l'apertura (splash) sia chiusa. Con "movimento fermo" non succede niente.
  if (!radice.classList.contains('movimento-fermo') && 'IntersectionObserver' in window) {
    var cacheSvg = {};
    var scaricaSvg = function (indirizzo) {
      if (!cacheSvg[indirizzo]) {
        cacheSvg[indirizzo] = fetch(indirizzo).then(function (risposta) { return risposta.text(); })
          .then(function (testo) { return new DOMParser().parseFromString(testo, 'image/svg+xml').documentElement; });
      }
      return cacheSvg[indirizzo];
    };

    // Colore del fondo dietro un elemento: il primo antenato con un colore pieno
    var coloreFondo = function (elemento) {
      for (var nodo = elemento.parentElement; nodo; nodo = nodo.parentElement) {
        var colore = getComputedStyle(nodo).backgroundColor;
        if (colore && colore !== 'transparent' && !/rgba\(.*,\s*0\)$/.test(colore)) return colore;
      }
      return '#ffffff';
    };

    // Rumore a chiazze (0–1) per una casella in colonna i e riga j: la stessa formula della splash
    var seme = Math.random() * 10;
    var chiazza = function (i, j) {
      return (Math.sin(i * 0.37 + seme) * 0.5 + Math.cos(j * 0.53 - i * 0.11) * 0.5) * 0.5 + 0.5;
    };

    // Ritardi a chiazze: posizione in caselle di lato "lato", poi rumore + un piccolo scarto
    var daiRitardi = function (elementi, lato, passo) {
      var massimo = 0;
      elementi.forEach(function (el) {
        var scatola = el.getBoundingClientRect();
        var base = el.closest('.pattern-vivo, .pattern-velo').getBoundingClientRect();
        var i = Math.round((scatola.left - base.left) / lato);
        var j = Math.round((scatola.top - base.top) / lato);
        var ritardo = chiazza(i, j) * passo + Math.random() * 0.1;
        massimo = Math.max(massimo, ritardo);
        el.style.setProperty('--ritardo', ritardo.toFixed(3) + 's');
      });
      return massimo;
    };

    // L'apertura è chiusa (o non c'è): si può partire
    var paginaPronta = function () {
      return !radice.classList.contains('apertura-in-arrivo') && !radice.classList.contains('apertura-aperta');
    };
    var inAttesaApertura = [];
    var quandoPronta = function (fai) {
      if (paginaPronta()) fai();
      else inAttesaApertura.push(fai);
    };
    new MutationObserver(function () {
      if (!paginaPronta()) return;
      inAttesaApertura.splice(0).forEach(function (fai) { fai(); });
    }).observe(radice, { attributes: true, attributeFilter: ['class'] });

    // FASCE
    var osservaFasce = new IntersectionObserver(function (voci) {
      voci.forEach(function (voce) {
        var fascia = voce.target;
        var indice = fasceVisibili.indexOf(fascia);
        if (voce.isIntersecting) {
          if (indice < 0) fasceVisibili.push(fascia);
          if (fascia.classList.contains('pattern-entrato')) return;
          quandoPronta(function () {
            fascia.classList.add('pattern-entrato');
            // Finita l'entrata i moduli restano fermi: solo respiro e gesto li muovono
            window.setTimeout(function () { fascia.classList.add('pattern-riposo'); }, (fascia.ritardoMassimo + 1) * 1000);
          });
        } else if (indice >= 0) {
          fasceVisibili.splice(indice, 1);
        }
      });
    });

    var costruisciFascia = function (fascia) {
      var stile = getComputedStyle(fascia);
      var url = /url\(["']?([^"')]+)["']?\)/.exec(stile.backgroundImage);
      if (!url) return;
      scaricaSvg(url[1]).then(function (origine) {
        var vb = origine.getAttribute('viewBox').split(/[\s,]+/).map(Number);
        // Misura della piastrella come nello sfondo: "larghezza altezza", "auto altezza" o "auto"
        var misure = stile.backgroundSize.split(' ');
        var alta = vb[3];
        if (misure[0] === 'auto' && misure[1] && misure[1] !== 'auto') alta = parseFloat(misure[1]);
        else if (misure[0] !== 'auto') alta = misure[1] && misure[1] !== 'auto' ? parseFloat(misure[1]) : parseFloat(misure[0]) * vb[3] / vb[2];
        var larga = alta * vb[2] / vb[3];
        var posizione = stile.backgroundPosition.split(' ');
        fascia.style.setProperty('--pattern-x', posizione[0] === '0%' || posizione[0] === '0px' ? 'flex-start' : 'center');
        fascia.style.setProperty('--pattern-y', posizione[1] === '0%' || posizione[1] === '0px' ? 'flex-start' : 'center');
        // Una piastrella con ogni modulo avvolto in <g class="pattern-modulo">
        var piastrella = document.importNode(origine, true);
        piastrella.setAttribute('width', larga);
        piastrella.setAttribute('height', alta);
        piastrella.setAttribute('aria-hidden', 'true');
        Array.prototype.slice.call(piastrella.children).forEach(function (figlio) {
          var nome = figlio.localName;
          if (nome !== 'svg' && nome !== 'use') return;
          var gruppo = document.createElementNS('http://www.w3.org/2000/svg', 'g');
          gruppo.setAttribute('class', 'pattern-modulo');
          piastrella.insertBefore(gruppo, figlio);
          gruppo.appendChild(figlio);
        });
        var contenitore = document.createElement('div');
        contenitore.className = 'pattern-piastrelle';
        contenitore.setAttribute('aria-hidden', 'true');
        var copie = Math.ceil(fascia.clientWidth / larga) + 2;
        for (var c = 0; c < copie; c++) {
          var copia = piastrella.cloneNode(true);
          // Gli id dei simboli (<symbol id>) restano solo nella prima copia
          if (c > 0) Array.prototype.forEach.call(copia.querySelectorAll('[id]'), function (n) { n.removeAttribute('id'); });
          contenitore.appendChild(copia);
        }
        fascia.appendChild(contenitore);
        fascia.classList.add('pattern-vivo');
        var moduli = Array.prototype.slice.call(contenitore.querySelectorAll('.pattern-modulo'));
        // Lato di un modulo: il più piccolo che c'è (le fasce mescolano moduli grandi e piccoli)
        var lato = Math.max(8, Math.min.apply(null, moduli.map(function (m) { return m.getBoundingClientRect().height || alta; })));
        fascia.ritardoMassimo = daiRitardi(moduli, lato * 2, 1.1);
        fascia.latoModulo = lato;
        osservaFasce.observe(fascia);
      }).catch(function () {
        // Se l'SVG non arriva resta lo sfondo statico
      });
    };

    // Azione secondaria (ledwall): ogni 2,4 s, in una fascia visibile e già a riposo,
    // una piccola chiazza respira (il modulo scelto e i vicini, con un'onda dal centro);
    // una volta su tre, invece, un solo modulo fa il gesto dell'hover
    var fasceVisibili = [];
    window.setInterval(function () {
      if (radice.classList.contains('movimento-fermo') || document.hidden) return;
      var aRiposo = fasceVisibili.filter(function (f) { return f.classList.contains('pattern-riposo'); });
      if (!aRiposo.length) return;
      var fascia = aRiposo[Math.floor(Math.random() * aRiposo.length)];
      var moduli = Array.prototype.slice.call(fascia.querySelectorAll('.pattern-modulo'));
      var centro = moduli[Math.floor(Math.random() * moduli.length)];
      if (!centro) return;
      if (Math.random() < 0.34) {
        centro.classList.add('pattern-gira');
        window.setTimeout(function () { centro.classList.remove('pattern-gira'); }, 1150);
        return;
      }
      var c = centro.getBoundingClientRect();
      var raggio = fascia.latoModulo * 1.6;
      moduli.forEach(function (modulo) {
        var s = modulo.getBoundingClientRect();
        var distanza = Math.hypot(s.left + s.width / 2 - c.left - c.width / 2, s.top + s.height / 2 - c.top - c.height / 2);
        if (distanza > raggio) return;
        modulo.style.setProperty('--ritardo-respiro', (distanza / raggio * 0.3).toFixed(3) + 's');
        modulo.classList.add('pattern-respira');
        window.setTimeout(function () { modulo.classList.remove('pattern-respira'); }, 2100);
      });
    }, 2400);
    document.querySelectorAll('.separatore-moduli, .piede-fascia').forEach(costruisciFascia);

    // CAMPI: velo di caselle sopra l'immagine
    var veliInAttesa = [];
    var copriCampo = function (campo) {
      var lato = campo.offsetHeight > 200 ? 48 : 24;
      var colonne = Math.ceil(campo.offsetWidth / lato);
      var righe = Math.ceil(campo.offsetHeight / lato);
      if (!colonne || !righe) return;
      var velo = document.createElement('div');
      velo.className = 'pattern-velo';
      velo.setAttribute('aria-hidden', 'true');
      velo.style.left = campo.offsetLeft + 'px';
      velo.style.top = campo.offsetTop + 'px';
      velo.style.width = campo.offsetWidth + 'px';
      velo.style.height = campo.offsetHeight + 'px';
      velo.style.gridTemplateColumns = 'repeat(' + colonne + ', ' + lato + 'px)';
      velo.style.gridAutoRows = lato + 'px';
      velo.style.setProperty('--pattern-fondo', coloreFondo(campo));
      for (var k = 0; k < colonne * righe; k++) velo.appendChild(document.createElement('span'));
      campo.parentNode.insertBefore(velo, campo.nextSibling);
      veliInAttesa.push({ campo: campo, velo: velo, lato: lato });
    };
    document.querySelectorAll('.home-copertina-campo, .team-pattern img, .team-metodo-macchia')
      .forEach(function (campo) {
        if (campo.complete) copriCampo(campo);
        else campo.addEventListener('load', function () { copriCampo(campo); chiediControllo(); }, { once: true });
      });

    // Svela i campi che arrivano all'85% dello schermo o sono già stati superati
    var controlloCampi = false;
    var svelaCampi = function () {
      controlloCampi = false;
      if (!paginaPronta()) return;
      veliInAttesa = veliInAttesa.filter(function (voce) {
        if (voce.campo.getBoundingClientRect().top > window.innerHeight * 0.85) return true;
        var massimo = daiRitardi(Array.prototype.slice.call(voce.velo.children), voce.lato * 2, 0.9);
        voce.velo.classList.add('pattern-velo-via');
        window.setTimeout(function () { voce.velo.remove(); }, (massimo + 0.9) * 1000);
        return false;
      });
    };
    var chiediControllo = function () {
      if (controlloCampi) return;
      controlloCampi = true;
      window.requestAnimationFrame(svelaCampi);
    };
    window.addEventListener('scroll', chiediControllo, { passive: true });
    window.addEventListener('resize', chiediControllo);
    quandoPronta(chiediControllo);

    // TITOLO STAMPATO: titolo (3 righe nel disegno), "Intensive workshop", date.
    // Il contenuto va in .stampa-testo; accanto, .stampa-campo è una griglia di simboli dei
    // temi: ogni casella cresce a scalini e si ritira, da sinistra a destra con un po' di
    // rumore, riga dopo riga (0,32 s tra una riga e l'altra, 0,9 s per riga, come la splash).
    var simboli = [];
    var cartellaImg = (document.querySelector('.home-copertina-titolo img') || {}).src;
    if (cartellaImg) {
      cartellaImg = cartellaImg.replace(/[^/]*$/, '');
      for (var n = 1; n <= 10; n++) simboli.push('url("' + cartellaImg + 'tema-' + (n < 10 ? '0' : '') + n + '.svg")');
    }
    var daStampare = [];
    [['.home-copertina-titolo', 3], ['.home-copertina-workshop', 0], ['.home-copertina-periodo', 0]].forEach(function (voce) {
      var elemento = document.querySelector(voce[0]);
      if (!elemento || !simboli.length) return;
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
    var stampa = function () {
      var inizio = 0;
      daStampare.forEach(function (voce) {
        var alto = voce.riga.offsetHeight;
        var largo = voce.riga.offsetWidth;
        // Righe di testo: quelle del disegno, o altezza / interlinea
        var righe = voce.righe || Math.max(1, Math.round(alto / parseFloat(getComputedStyle(voce.elemento).fontSize)));
        var lato = alto / righe / 2; // due caselle per riga, come la griglia della splash
        var colonne = Math.ceil(largo / lato);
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
        // Le lettere compaiono quando la prima casella della riga è intera (0,4 s)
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
    if (daStampare.length) quandoPronta(function () { window.requestAnimationFrame(stampa); });

    // CAMPO A MODULI DELLE INTESTAZIONI (Redazione, Temi, Archivio, 404): come le fasce della Home.
    // L'entrata a scalini la fa il CSS (--d); finita l'entrata, ogni 2,4 s una piccola chiazza
    // di moduli vicini "respira" oppure un modulo solo fa il gesto dell'hover.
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
        if (window.matchMedia('(min-width: 1200px)').matches) {
          window.localStorage.setItem('moi-filtri', aperto ? 'aperto' : 'chiuso');
        }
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

  // GRUPPI DEI FILTRI (Giorno, Tema, Area, Docente): il titolo di ogni gruppo è un bottone che apre
  // o comprime i suoi chip. Si aprono da soli i gruppi con un filtro scelto (data-scelto="si");
  // se non c'è nessun filtro si apre il primo, così si vede subito che cosa sono i chip.
  // Senza JS tutti i chip restano visibili e il segno +/– nascosto.
  var gruppiFiltri = document.querySelectorAll('.archivio-gruppo');
  var nessunoScelto = !document.querySelector('.archivio-gruppo[data-scelto="si"]');
  gruppiFiltri.forEach(function (gruppo, posizione) {
    var bottoneGruppo = gruppo.querySelector('.archivio-gruppo-bottone');
    var chipGruppo = gruppo.querySelector('.archivio-chip');

    // Apre o chiude: aria-expanded cambia anche la parola "Mostra/Chiudi" e il segno (vedi custom.css)
    var mostraGruppo = function (aperto) {
      bottoneGruppo.setAttribute('aria-expanded', aperto ? 'true' : 'false');
      chipGruppo.hidden = !aperto;
    };

    mostraGruppo(gruppo.dataset.scelto === 'si' || (nessunoScelto && posizione === 0));
    gruppo.querySelector('.archivio-gruppo-azione').hidden = false;

    bottoneGruppo.addEventListener('click', function () {
      mostraGruppo(bottoneGruppo.getAttribute('aria-expanded') !== 'true');
    });
  });


  /* ------------------------------------------------------------------------
     COPPIA 5 · Singolo workshop
     ------------------------------------------------------------------------ */

  /* ---- ARTICOLO · Slider delle foto (pellicola) ----
     La pista scorre già da sola col dito e si ferma con una foto al centro (scroll-snap in custom.css).
     Qui: si mostrano i comandi, le frecce e i moduli portano una foto al centro, il contatore "03 / 12"
     e il modulo giallo seguono la foto al centro, le frecce della tastiera scorrono quando il focus
     è dentro lo slider. Non parte mai da solo. */
  document.querySelectorAll('.articolo-slider').forEach(function (slider) {
    var pista = slider.querySelector('.articolo-slider-pista');
    var voci = Array.prototype.slice.call(slider.querySelectorAll('.articolo-slider-voce'));
    var comandi = slider.querySelector('.articolo-slider-comandi');
    if (!pista || voci.length < 2 || !comandi) {
      return;
    }
    comandi.hidden = false;
    var adesso = slider.querySelector('.articolo-slider-adesso');
    var moduli = Array.prototype.slice.call(slider.querySelectorAll('.articolo-slider-modulo'));
    var attuale = 0;

    // Il bordo iniziale: foto e testo condividono lo stesso allineamento.
    var centro = function (elemento) {
      var riquadro = elemento.getBoundingClientRect();
      return riquadro.left;
    };

    // Porta al centro della pista la foto numero "indice" (dopo l'ultima si torna alla prima)
    var vaiA = function (indice) {
      indice = (indice + voci.length) % voci.length;
      verso = indice;
      mostra(indice);
      // Distanza tra il centro della foto e il centro della pista, misurata sullo schermo
      pista.scrollTo({ left: pista.scrollLeft + centro(voci[indice]) - centro(pista), top: 0 });
    };

    // Quale foto si vede: quella con il centro più vicino al centro della pista
    var aggiorna = function () {
      var vicina = 0;
      var distanza = Infinity;
      var mezzo = centro(pista);
      voci.forEach(function (voce, indice) {
        var d = Math.abs(centro(voce) - mezzo);
        if (d < distanza) {
          distanza = d;
          vicina = indice;
        }
      });
      if (vicina !== attuale) {
        mostra(vicina);
      }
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

    // Lo scorrimento chiede l'aggiornamento al massimo una volta per fotogramma.
    // Se lo scorrimento l'ha chiesto un comando (freccia, modulo), contatore e modulo mostrano
    // subito la foto d'arrivo e non le foto attraversate; si ricontrolla quando la pista si ferma
    var inAttesa = false;
    var verso = null;
    var fermo = null;
    var finito = function () {
      verso = null;
      aggiorna();
    };
    // "scrollend" arriva quando la pista si è fermata davvero; dove non esiste, si aspetta
    // mezzo secondo senza scorrimento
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

    slider.querySelectorAll('.articolo-slider-passo').forEach(function (bottone) {
      bottone.addEventListener('click', function () {
        vaiA(attuale + Number(bottone.dataset.passo));
      });
    });
    moduli.forEach(function (modulo) {
      modulo.addEventListener('click', function () {
        vaiA(Number(modulo.dataset.foto));
      });
    });

    // Frecce della tastiera quando il focus è su una foto o su un comando dello slider
    slider.addEventListener('keydown', function (evento) {
      if (evento.key === 'ArrowRight' || evento.key === 'ArrowLeft') {
        evento.preventDefault();
        vaiA(attuale + (evento.key === 'ArrowRight' ? 1 : -1));
      }
    });
  });

  /* ---- REDAZIONE · Finestre dei team ----
     Ogni card dei team è un bottone (aria-controls = id della finestra): il clic apre il <dialog>
     con le persone. Si chiude con «×», con Esc (lo fa già <dialog>) o con un clic sul fondo scuro;
     alla chiusura il focus torna alla card da cui si era partiti (lo fa già showModal). */
  document.querySelectorAll('.card-team[aria-controls]').forEach(function (card) {
    var finestra = document.getElementById(card.getAttribute('aria-controls'));
    if (!finestra || typeof finestra.showModal !== 'function') return;
    card.addEventListener('click', function () {
      finestra.showModal();
      // Il focus va alla finestra (il lettore di schermo legge il nome del team), non subito sul «×»
      finestra.focus();
    });
  });
  document.querySelectorAll('.team-finestra').forEach(function (finestra) {
    // Chiusura animata: la classe fa partire l'uscita (220ms), poi il <dialog> si chiude davvero.
    // Con il movimento fermo (o ridotto dal sistema) si chiude subito.
    var chiudi = function () {
      var fermo = radice.classList.contains('movimento-fermo') ||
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
      var fuori = evento.clientX < r.left || evento.clientX > r.right || evento.clientY < r.top || evento.clientY > r.bottom;
      if (fuori) chiudi();
    });
  });

  /* ---- ARTICOLO · Visore della galleria ----
     Ogni foto dello slider è un link all'immagine grande. Con JavaScript il clic apre
     il visore (<dialog>, che tiene il focus dentro e si chiude con Esc): frecce
     o bottoni per scorrere, alla chiusura il focus torna alla foto di partenza. */
  var visore = document.querySelector('.articolo-visore');
  var fotoGalleria = Array.prototype.slice.call(document.querySelectorAll('.articolo-slider-foto'));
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
    // La casella resta fissa in basso a destra per tutta la pagina, anche sopra il footer
    var aggiornaTornaSu = function () {
      tornaSu.classList.toggle('torna-su-visibile', window.scrollY > window.innerHeight);
    };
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

// Ingresso delle sezioni editoriali: una sola volta, senza nascondere contenuti
// prima dell'avvio e senza animare ricerca, filtri o navigazione.
document.addEventListener('DOMContentLoaded', function () {
  if (!('IntersectionObserver' in window) || !Element.prototype.animate) return;
  var root = document.documentElement;
  var preference = window.matchMedia('(prefers-reduced-motion: reduce)');
  var running = new Set();
  var stopped = function () { return preference.matches || root.classList.contains('movimento-fermo'); };
  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;
      observer.unobserve(entry.target);
      if (stopped() || entry.target.contains(document.activeElement)) return;
      var animation = entry.target.animate([
        { opacity: .35, transform: 'translateY(16px)' },
        { opacity: 1, transform: 'translateY(0)' }
      ], { duration: 500, easing: 'cubic-bezier(0.23, 1, 0.32, 1)' });
      running.add(animation);
      animation.onfinish = animation.oncancel = function () { running.delete(animation); };
    });
  }, { threshold: 0, rootMargin: '0px 0px -24px 0px' });
  document.querySelectorAll('.home-sezione, .template-team section, .separatore-moduli').forEach(function (section) {
    if (section.getBoundingClientRect().top >= window.innerHeight) observer.observe(section);
  });
  var stop = function () { if (stopped()) running.forEach(function (animation) { animation.cancel(); }); };
  new MutationObserver(stop).observe(root, { attributes: true, attributeFilter: ['class'] });
  preference.addEventListener('change', stop);
  document.addEventListener('focusin', function () { running.forEach(function (animation) { animation.cancel(); }); });
});


/* ==========================================================================
   PAGINE F7 · pagina del Tema (archive-workshop.php in modo "tema")
   ========================================================================== */

// IL FILTRO LINGUA E "MOSTRA GLI ALTRI" della pagina di un tema.
// Senza JavaScript si vedono tutte le card e i bottoni restano nascosti (attributo hidden).
// Con JavaScript: la griglia si chiude (4 card sul telefono, 6 sul tablet, vedi custom.css),
// compare "Mostra gli altri N workshop" e compaiono i tre bottoni della lingua.
// Un bottone della lingua nasconde le card dell'altra lingua; aria-pressed dice qual è scelto.
document.addEventListener('DOMContentLoaded', function () {
  var griglia = document.querySelector('.tema-griglia');
  if (!griglia) return;
  var mostra = document.querySelector('.tema-mostra');
  var filtro = document.querySelector('.filtro-lingua');

  // Apre tutta la griglia e toglie il bottone "Mostra gli altri"
  var apri = function () {
    griglia.classList.remove('tema-griglia-chiusa');
    if (mostra) mostra.hidden = true;
  };

  if (mostra) {
    griglia.classList.add('tema-griglia-chiusa');
    mostra.hidden = false;
    mostra.addEventListener('click', function () {
      // Il focus va alla prima card che prima non si vedeva, così con la tastiera si continua da lì
      var prima = Array.prototype.find.call(griglia.children, function (voce) {
        return voce.offsetParent === null && !voce.hidden;
      });
      apri();
      var link = prima && prima.querySelector('a');
      if (link) link.focus();
    });
  }

  if (filtro) {
    filtro.hidden = false;
    filtro.addEventListener('click', function (evento) {
      var bottone = evento.target.closest('.filtro-lingua-chip');
      if (!bottone) return;
      var lingua = bottone.dataset.lingua;
      filtro.querySelectorAll('.filtro-lingua-chip').forEach(function (altro) {
        altro.setAttribute('aria-pressed', altro === bottone ? 'true' : 'false');
      });
      Array.prototype.forEach.call(griglia.children, function (voce) {
        voce.hidden = lingua !== 'tutti' && voce.dataset.lingua !== lingua;
      });
      // Con una lingua scelta le card sono poche: si vedono tutte
      apri();
    });
  }
});

// RICERCA IN TEMPO REALE: suggerimenti dopo due caratteri, senza togliere il normale invio del modulo.
// Accanto al nome del tema c'è il suo quadratino (img/tema-NN.svg): la cartella img si ricava
// dall'indirizzo di questo file, il numero dall'ordine ufficiale dei dieci temi
var moiCartellaImg = document.currentScript ? document.currentScript.src.replace(/js\/custom\.js.*$/, 'img/') : '';
var moiTemiOrdine = ['Mondi possibili', 'Identità in movimento', 'La materia cambia forma', 'Oltre l’immagine', 'Storie da inventare',
  'Corpi, suoni, spazi', 'Nuove nature', 'Futuri artificiali', 'Progettare l’impossibile', 'Cambiare prospettiva'];
document.addEventListener('DOMContentLoaded', function () {
  if (!window.moiRicerca || !window.fetch) return;
  document.querySelectorAll('form[role="search"] input[name="s"]').forEach(function (campo, numero) {
    var form = campo.form;
    if (!form.querySelector('input[name="post_type"][value="workshop"]')) return;
    form.classList.add('ricerca-con-suggerimenti');
    var pannello = document.createElement('div');
    pannello.className = 'ricerca-suggerimenti'; pannello.hidden = true;
    var stato = document.createElement('p'); stato.className = 'ricerca-suggerimenti-stato';
    var lista = document.createElement('ul'); lista.id = 'moi-suggerimenti-' + numero;
    lista.setAttribute('role', 'listbox'); lista.setAttribute('aria-label', 'Workshop suggeriti');
    var tutti = document.createElement('a'); tutti.className = 'ricerca-suggerimenti-tutti';
    var annuncio = document.createElement('span'); annuncio.className = 'visually-hidden';
    annuncio.setAttribute('role', 'status'); annuncio.setAttribute('aria-live', 'polite');
    pannello.append(stato, lista, tutti); form.append(pannello, annuncio);
    campo.setAttribute('role', 'combobox'); campo.setAttribute('aria-autocomplete', 'list');
    campo.setAttribute('aria-controls', lista.id); campo.setAttribute('aria-expanded', 'false');
    campo.setAttribute('autocomplete', 'off');
    var timer, controller, versione = 0, attivo = -1, risultati = [], composizione = false;
    function chiudi() {
      clearTimeout(timer); versione++; if (controller) controller.abort();
      pannello.hidden = true; campo.setAttribute('aria-expanded', 'false');
      campo.removeAttribute('aria-activedescendant'); lista.removeAttribute('aria-busy'); attivo = -1;
    }
    function scegli(indice) {
      attivo = indice;
      Array.from(lista.children).forEach(function (voce, i) { voce.setAttribute('aria-selected', i === attivo ? 'true' : 'false'); });
      campo.setAttribute('aria-activedescendant', lista.children[attivo].id);
      lista.children[attivo].scrollIntoView({ block: 'nearest' });
    }
    function cerca() {
      chiudi(); risultati = []; lista.replaceChildren(); annuncio.textContent = '';
      var testo = campo.value.trim();
      if (testo.length < 2 || composizione) return;
      var corrente = versione;
      timer = setTimeout(function () {
        var url = new URL(moiRicerca.endpoint);
        url.searchParams.set('q', testo.slice(0, 80));
        ['tema', 'tipo'].forEach(function (nome) {
          var filtro = form.querySelector('input[name="' + nome + '"]');
          if (filtro && filtro.value) url.searchParams.set(nome, filtro.value);
        });
        var destinazione = new URL(form.action, location.href);
        new FormData(form).forEach(function (valore, nome) { destinazione.searchParams.set(nome, valore); });
        tutti.href = destinazione.href; tutti.hidden = false; tutti.textContent = 'Vedi tutti i risultati';
        stato.textContent = 'Ricerca in corso…'; pannello.hidden = false;
        campo.setAttribute('aria-expanded', 'true'); lista.setAttribute('aria-busy', 'true');
        controller = new AbortController();
        fetch(url.href, { signal: controller.signal, credentials: 'omit' }).then(function (risposta) {
          if (!risposta.ok) throw new Error('Ricerca non disponibile');
          return risposta.json();
        }).then(function (dati) {
          if (corrente !== versione || !form.contains(document.activeElement)) return;
          lista.removeAttribute('aria-busy'); risultati = dati.items;
          risultati.forEach(function (risultato, i) {
            var voce = document.createElement('li'); voce.id = lista.id + '-' + i;
            voce.setAttribute('role', 'option'); voce.setAttribute('aria-selected', 'false');
            var titolo = document.createElement('span'); titolo.className = 'ricerca-suggerimento-titolo'; titolo.textContent = risultato.title;
            var tema = document.createElement('span'); tema.className = 'ricerca-suggerimento-tema'; tema.textContent = risultato.theme;
            var numeroTema = moiTemiOrdine.indexOf(risultato.theme) + 1;
            if (numeroTema && moiCartellaImg) {
              var quadratino = document.createElement('img');
              quadratino.src = moiCartellaImg + 'tema-' + (numeroTema < 10 ? '0' : '') + numeroTema + '.svg';
              quadratino.alt = ''; quadratino.width = 16; quadratino.height = 16;
              tema.prepend(quadratino);
            }
            voce.append(titolo, tema);
            voce.addEventListener('mousedown', function (e) { e.preventDefault(); });
            voce.addEventListener('click', function () { window.location.assign(risultato.url); });
            lista.append(voce);
          });
          stato.textContent = risultati.length ? 'Suggerimenti' : 'Nessun workshop trovato. Prova un’altra parola.';
          tutti.textContent = 'Vedi tutti i risultati · ' + dati.total;
          tutti.hidden = !risultati.length;
          annuncio.textContent = risultati.length ? risultati.length + (risultati.length === 1 ? ' suggerimento. Usa le frecce per scegliere e Invio per aprire.' : ' suggerimenti. Usa le frecce per scegliere e Invio per aprire.') : stato.textContent;
        }).catch(function (errore) {
          if (errore.name === 'AbortError' || corrente !== versione) return;
          lista.removeAttribute('aria-busy'); tutti.hidden = false;
          stato.textContent = 'Suggerimenti non disponibili. Premi Invio per cercare.';
          annuncio.textContent = stato.textContent;
        });
      }, 220);
    }
    campo.addEventListener('input', cerca);
    campo.addEventListener('compositionstart', function () { composizione = true; chiudi(); });
    campo.addEventListener('compositionend', function () { composizione = false; cerca(); });
    campo.addEventListener('focus', cerca);
    campo.addEventListener('keydown', function (e) {
      if (e.isComposing) return;
      if (e.key === 'Escape' && !pannello.hidden) { e.preventDefault(); e.stopPropagation(); chiudi(); }
      else if ((e.key === 'ArrowDown' || e.key === 'ArrowUp') && risultati.length && !pannello.hidden) {
        e.preventDefault(); scegli(e.key === 'ArrowDown' ? (attivo + 1) % risultati.length : (attivo < 0 ? risultati.length - 1 : (attivo - 1 + risultati.length) % risultati.length));
      } else if (e.key === 'Enter' && attivo >= 0 && !pannello.hidden) {
        e.preventDefault(); window.location.assign(risultati[attivo].url);
      }
    });
    form.addEventListener('focusout', function () { setTimeout(function () { if (!form.contains(document.activeElement)) chiudi(); }, 0); });
    form.addEventListener('submit', chiudi);
    document.addEventListener('pointerdown', function (e) { if (!form.contains(e.target)) chiudi(); });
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
