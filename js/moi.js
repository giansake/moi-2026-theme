/* ==========================================================================
   MOI 2026 · moi.js
   Il JavaScript DEL TEMA. Lo gestisce chi insegna: prove e aggiunte vanno
   in js/custom.js. JavaScript semplice, niente jQuery.
   Viene caricato in fondo alla pagina, dopo il JS di Bootstrap.

   Indice
   1. Menu: la scia arancio tra le voci e il giallo della voce scelta
   2. Ricerca
   3. Menu del telefono
   4. Movimento: il bottone "Ferma movimento"
   5. Torna su
   6. Modo chiaro e scuro: il bottone luna/sole
   ========================================================================== */

// Tutto il codice sta qui dentro: parte quando la pagina è pronta.
document.addEventListener('DOMContentLoaded', function () {

  // Bootstrap (finestre e pannelli): il tema base lo mette dentro "understrap"
  var bootstrap = window.understrap || window.bootstrap || {};

  sciaDelMenu();
  ricerca();
  menuDelTelefono();
  fermaMovimento();
  tornaSu();
  modoChiaroScuro();


  /* ------------------------------------------------------------------------
     1. MENU: LA SCIA ARANCIO E IL GIALLO DELLA VOCE SCELTA
     Movimento di Loveth Redaelli (ramo loveth-redaelli). CSS:
     css/testata.css, "La scia arancio".

     LA SCIA: dietro le voci c'è un solo blocco arancio (uno <span> che
     creiamo qui). Segue il mouse o il Tab da una voce all'altra. Qui
     calcoliamo solo dove vanno i suoi due bordi (--scia-sinistra e
     --scia-destra) e in che verso viaggia; il movimento lo fa il CSS.
     Se c'è la pagina in cui ci si trova, il suo giallo si stacca e diventa
     la scia; quando il mouse esce, la scia torna lì e ridiventa gialla.

     IL CLIC: la voce scelta si riempie di giallo da sinistra e la pagina
     attuale si svuota, mentre il browser apre la pagina nuova.
     ------------------------------------------------------------------------ */
  function sciaDelMenu() {
    var voci = document.querySelector('.testata-voci');
    if (!voci) {
      return;
    }

    var scia = document.createElement('span');
    scia.className = 'testata-voci-scia';
    scia.setAttribute('aria-hidden', 'true');
    voci.appendChild(scia);
    // Da adesso l'arancio lo porta la scia, non più ogni voce da sola
    voci.classList.add('con-scia');

    var attuale = voci.querySelector('[aria-current]'); // la pagina in cui ci si trova
    var visibile = false;
    var chiusura = null;   // il timer della scia che si richiude
    var ritorno = null;    // il timer della scia che torna sulla pagina attuale
    var ultimaSinistra = null;
    var sottoIlMouse = null;
    var colTab = null;
    var destinazione = null;
    var ultimoX = null;    // dove era il mouse l'ultima volta (decide il lato)

    function bordi(voce) {
      var lista = voci.getBoundingClientRect();
      var box = voce.getBoundingClientRect();
      return { sinistra: box.left - lista.left, destra: lista.right - box.right };
    }

    function metti(b) {
      scia.style.setProperty('--scia-sinistra', b.sinistra + 'px');
      scia.style.setProperty('--scia-destra', b.destra + 'px');
      ultimaSinistra = b.sinistra;
    }

    // Mette la scia su una voce all'istante, senza viaggio. "aperta": già
    // aperta del tutto e gialla (quando prende il posto del giallo della
    // pagina attuale: poi, partendo, diventa arancio)
    function piazza(voce, aperta) {
      scia.classList.add('scia-subito');
      scia.classList.remove('scia-verso-destra', 'scia-verso-sinistra');
      metti(bordi(voce));
      if (aperta) {
        scia.classList.add('scia-visibile', 'scia-ritorno');
      }
      scia.getBoundingClientRect(); // il browser registra la posizione prima del viaggio
      scia.classList.remove('scia-subito');
    }

    // Porta la scia su una voce. "fermo": solo misure nuove, senza viaggio (la finestra è cambiata)
    function porta(voce, fermo) {
      window.clearTimeout(chiusura);
      window.clearTimeout(ritorno);
      chiusura = null;
      ritorno = null;
      scia.classList.remove('scia-ritorno');
      voci.classList.remove('scia-torna');

      // Prima entrata con una pagina attuale: il giallo si stacca dalla sua voce e parte da lì
      if (!visibile && attuale && !fermo) {
        piazza(attuale, true);
        voci.classList.add('scia-in-viaggio');
        visibile = true;
      }

      destinazione = voce;
      var b = bordi(voce);

      if (!visibile && !fermo) {
        // Prima entrata senza pagina attuale: si apre dal lato da cui arriva il mouse
        var box = voce.getBoundingClientRect();
        scia.style.setProperty('--scia-origine', ultimoX !== null && ultimoX > box.left + box.width / 2 ? 'right' : 'left');
      }
      if (!visibile || fermo) {
        scia.classList.remove('scia-verso-destra', 'scia-verso-sinistra');
      } else {
        // Il bordo davanti guida il viaggio
        var versoDestra = b.sinistra > ultimaSinistra;
        scia.classList.toggle('scia-verso-destra', versoDestra);
        scia.classList.toggle('scia-verso-sinistra', !versoDestra);
      }
      metti(b);
      visibile = true;
      scia.classList.add('scia-visibile');
      scia.classList.remove('scia-ritorno');
    }

    function nascondi() {
      destinazione = null;
      if (!visibile || chiusura !== null || ritorno !== null) {
        return;
      }

      // Con una pagina attuale la scia torna sulla sua voce, ridiventa gialla
      // e lascia il posto al giallo fisso, senza che si veda il passaggio
      if (attuale) {
        porta(attuale);
        destinazione = null;
        scia.classList.add('scia-ritorno');
        voci.classList.add('scia-torna');
        ritorno = window.setTimeout(function () {
          ritorno = null;
          visibile = false;
          scia.classList.add('scia-subito');
          scia.classList.remove('scia-visibile', 'scia-ritorno');
          voci.classList.add('scia-consegna');
          voci.classList.remove('scia-in-viaggio', 'scia-torna');
          scia.getBoundingClientRect();
          scia.classList.remove('scia-subito');
          voci.classList.remove('scia-consegna');
        }, 450);
        return;
      }

      // Senza pagina attuale si richiude verso il lato da cui esce il mouse
      var box = scia.getBoundingClientRect();
      var centro = box.left + box.width / 2;
      scia.style.setProperty('--scia-origine', ultimoX !== null && ultimoX > centro ? 'right' : 'left');
      scia.classList.remove('scia-visibile');
      chiusura = window.setTimeout(function () {
        visibile = false;
        chiusura = null;
      }, 250);
    }

    // Comanda l'ultima cosa successa: il mouse, oppure il Tab
    function aggiorna(voce) {
      var dove = voce || sottoIlMouse || colTab;
      if (dove) {
        porta(dove);
      } else {
        nascondi();
      }
    }

    // Il mouse (sul touch no: lì non c'è "sopra")
    voci.addEventListener('pointerover', function (evento) {
      if (evento.pointerType === 'touch') {
        return;
      }
      ultimoX = evento.clientX;
      sottoIlMouse = evento.target.closest('a');
      aggiorna(sottoIlMouse);
    });
    voci.addEventListener('pointerout', function (evento) {
      if (evento.pointerType === 'touch') {
        return;
      }
      ultimoX = evento.clientX;
      var verso = evento.relatedTarget;
      sottoIlMouse = verso && voci.contains(verso) ? verso.closest('a') : null;
      aggiorna(sottoIlMouse);
    });

    // La tastiera
    voci.addEventListener('focusin', function (evento) {
      var voce = evento.target.closest('a');
      colTab = voce && voce.matches(':focus-visible') ? voce : null;
      aggiorna(colTab);
    });
    voci.addEventListener('focusout', function () {
      colTab = null;
      aggiorna();
    });

    // Il clic su una voce (Ctrl, Cmd e Maiuscolo aprono un'altra scheda: lì
    // niente). Da qui la vecchia pagina non c'è più: uscendo, la scia non ci
    // torna, si richiude
    function azzeraScelta() {
      voci.classList.remove('scelta-fatta');
      voci.querySelectorAll('.voce-scelta').forEach(function (voce) {
        voce.classList.remove('voce-scelta');
      });
      attuale = voci.querySelector('[aria-current]');
    }
    voci.addEventListener('click', function (evento) {
      var voce = evento.target.closest('a');
      if (!voce || evento.metaKey || evento.ctrlKey || evento.shiftKey) {
        return;
      }
      azzeraScelta();
      voce.classList.add('voce-scelta');
      voci.classList.add('scelta-fatta');
      attuale = null;
    });
    // Tornando indietro col browser la pagina arriva dalla memoria: si azzera
    window.addEventListener('pageshow', function (evento) {
      if (evento.persisted) {
        azzeraScelta();
      }
    });

    // Finestra o font cambiati: si misura di nuovo, senza viaggio.
    // Se il menu sparisce (sotto i 1200px) si azzera tutto
    function rimisura() {
      if (!voci.getBoundingClientRect().width) {
        window.clearTimeout(chiusura);
        chiusura = null;
        visibile = false;
        sottoIlMouse = null;
        colTab = null;
        destinazione = null;
        ultimaSinistra = null;
        scia.classList.remove('scia-visibile', 'scia-verso-destra', 'scia-verso-sinistra');
        voci.classList.remove('scia-in-viaggio');
      } else if (destinazione) {
        porta(destinazione, true);
      }
    }
    if (window.ResizeObserver) {
      new window.ResizeObserver(rimisura).observe(voci);
    }
    window.addEventListener('resize', rimisura);
  }


  /* ------------------------------------------------------------------------
     2. RICERCA
     La barra la apre e la chiude Bootstrap (data-bs-toggle="modal" sulla
     lente). Qui: appena è aperta si può già scrivere, e mentre si scrive
     sotto il campo compaiono i racconti suggeriti.

     I SUGGERIMENTI (idea e primo codice di Loveth Redaelli). Dopo due
     lettere, e dopo una pausa di 220 millisecondi (non a ogni tasto),
     chiediamo a WordPress i racconti: /wp-json/moi/v1/suggerimenti
     (inc/suggerimenti.php). L'indirizzo e le frasi tradotte arrivano in
     window.moiCerca. Frecce su e giù per scegliere, Invio per aprire,
     Esc per chiudere l'elenco (un secondo Esc chiude la barra).
     ------------------------------------------------------------------------ */
  function ricerca() {
    var finestra = document.getElementById('cerca');
    if (!finestra) {
      return;
    }

    var campo = finestra.querySelector('.campo-ricerca-testo');

    // "shown.bs.modal" = la barra ha finito di aprirsi
    finestra.addEventListener('shown.bs.modal', function () {
      campo.focus();
      campo.select();
      cerca();
    });

    var dati = window.moiCerca;
    var pannello = finestra.querySelector('.cerca-suggerimenti');
    if (!dati || !window.fetch || !pannello) {
      return;
    }

    var modulo = campo.form;
    var stato = pannello.querySelector('.cerca-stato');
    var elenco = pannello.querySelector('.cerca-elenco');
    var tutti = pannello.querySelector('.cerca-tutti');
    var annuncio = finestra.querySelector('.cerca-annuncio');
    var attesa = null;      // il timer della pausa
    var richiesta = null;   // la richiesta in corso, per poterla annullare
    var risultati = [];
    var scelto = -1;        // il suggerimento scelto con le frecce (-1: nessuno)

    function chiudi() {
      window.clearTimeout(attesa);
      if (richiesta) {
        richiesta.abort();
      }
      pannello.hidden = true;
      campo.setAttribute('aria-expanded', 'false');
      campo.removeAttribute('aria-activedescendant');
      scelto = -1;
    }

    function scegli(numero) {
      scelto = numero;
      Array.prototype.forEach.call(elenco.children, function (voce, i) {
        voce.setAttribute('aria-selected', i === scelto ? 'true' : 'false');
      });
      campo.setAttribute('aria-activedescendant', elenco.children[scelto].id);
    }

    // Un suggerimento: simbolo del tema, titolo, docenti · tema. È un link
    // vero (anche per aprirlo in un'altra scheda), ma il Tab lo salta: si
    // sceglie con le frecce dal campo
    function voce(racconto, numero) {
      var li = document.createElement('li');
      li.className = 'cerca-voce';
      li.id = 'cerca-voce-' + numero;
      li.setAttribute('role', 'option');
      li.setAttribute('aria-selected', 'false');

      var link = document.createElement('a');
      link.href = racconto.indirizzo;
      link.tabIndex = -1;

      if (racconto.numero) {
        var simbolo = document.createElement('img');
        simbolo.src = dati.simboli + 'tema-' + String(racconto.numero).padStart(2, '0') + '.svg';
        simbolo.alt = '';
        link.append(simbolo);
      }

      var testi = document.createElement('span');
      testi.className = 'cerca-voce-testi';
      var titolo = document.createElement('span');
      titolo.className = 'cerca-voce-titolo';
      titolo.textContent = racconto.titolo;
      testi.append(titolo);

      var dettagli = [racconto.docenti, racconto.tema].filter(Boolean).join(' · ');
      if (dettagli) {
        var riga = document.createElement('span');
        riga.className = 'cerca-voce-dettagli';
        riga.textContent = dettagli;
        testi.append(riga);
      }

      link.append(testi);
      // Il clic non toglie il focus al campo prima di aprire il link
      link.addEventListener('mousedown', function (evento) {
        evento.preventDefault();
      });
      li.append(link);
      return li;
    }

    function cerca() {
      chiudi();
      var parola = campo.value.trim();
      if (parola.length < 2) {
        return;
      }

      attesa = window.setTimeout(function () {
        var indirizzo = new URL(dati.indirizzo);
        indirizzo.searchParams.set('cerca', parola.slice(0, 80));
        if (dati.lingua) {
          indirizzo.searchParams.set('lang', dati.lingua);
        }

        // "Vedi tutti": l'elenco dei racconti con la stessa parola
        var elencoCompleto = new URL(modulo.action, window.location.href);
        elencoCompleto.searchParams.set('cerca', parola);
        tutti.href = elencoCompleto.href;

        stato.textContent = dati.testi.cercando;
        elenco.replaceChildren();
        tutti.hidden = true;
        pannello.hidden = false;
        campo.setAttribute('aria-expanded', 'true');

        richiesta = new AbortController();
        window.fetch(indirizzo.href, { signal: richiesta.signal, credentials: 'omit' })
          .then(function (risposta) {
            if (!risposta.ok) {
              throw new Error('suggerimenti');
            }
            return risposta.json();
          })
          .then(function (risposta) {
            risultati = risposta.racconti;
            risultati.forEach(function (racconto, numero) {
              elenco.append(voce(racconto, numero));
            });
            stato.textContent = risultati.length ? dati.testi.trovati : dati.testi.nessuno;
            tutti.textContent = dati.testi.tutti.replace('%d', risposta.totale);
            tutti.hidden = !risultati.length;
            annuncio.textContent = risultati.length ?
              (risultati.length === 1 ? dati.testi.uno : dati.testi.tanti).replace('%d', risultati.length) :
              dati.testi.nessuno;
          })
          .catch(function (errore) {
            if (errore.name === 'AbortError') {
              return;
            }
            stato.textContent = dati.testi.errore;
            annuncio.textContent = dati.testi.errore;
          });
      }, 220);
    }

    campo.addEventListener('input', cerca);

    campo.addEventListener('keydown', function (evento) {
      var aperto = !pannello.hidden && risultati.length;
      if (evento.key === 'Escape' && !pannello.hidden) {
        // Il primo Esc chiude l'elenco, non la barra
        evento.preventDefault();
        evento.stopPropagation();
        chiudi();
      } else if ((evento.key === 'ArrowDown' || evento.key === 'ArrowUp') && aperto) {
        evento.preventDefault();
        var passo = evento.key === 'ArrowDown' ? 1 : -1;
        scegli((scelto + passo + risultati.length) % risultati.length);
      } else if (evento.key === 'Enter' && aperto && scelto >= 0) {
        // Invio su un suggerimento scelto: si apre quel racconto
        evento.preventDefault();
        window.location.assign(risultati[scelto].indirizzo);
      }
    });

    modulo.addEventListener('submit', chiudi);
    finestra.addEventListener('hidden.bs.modal', chiudi);
  }


  /* ------------------------------------------------------------------------
     3. MENU DEL TELEFONO
     Il pannello lo apre e lo chiude Bootstrap (data-bs-toggle="offcanvas"
     sul bottone "Menu"). Qui il contorno: dove parte il pannello, il bottone
     che diventa giallo, il focus su "Chiudi".
     ------------------------------------------------------------------------ */
  function menuDelTelefono() {
    var pannello = document.getElementById('menu-mobile');
    var bottone = document.querySelector('.testata-apri-menu');
    var barra = document.querySelector('.testata');
    if (!pannello || !bottone || !barra) {
      return;
    }

    var pagina = document.documentElement;

    // Chiude il pannello, se è aperto
    function chiudi() {
      var aperto = bootstrap.Offcanvas && bootstrap.Offcanvas.getInstance(pannello);
      if (aperto) {
        aperto.hide();
      }
    }

    // Sta per aprirsi: il pannello parte da dove finisce la barra in questo
    // momento, la barra resta sopra al velo e il bottone "Menu" diventa giallo
    pannello.addEventListener('show.bs.offcanvas', function () {
      pagina.style.setProperty('--testata-fondo', barra.getBoundingClientRect().bottom + 'px');
      pagina.classList.add('menu-aperto');
      bottone.setAttribute('aria-expanded', 'true');
    });

    // Si è aperto: il focus va su "Chiudi"
    pannello.addEventListener('shown.bs.offcanvas', function () {
      pannello.querySelector('.menu-mobile-chiudi').focus();
    });

    // Sta per chiudersi: il bottone "Menu" torna normale
    pannello.addEventListener('hide.bs.offcanvas', function () {
      bottone.setAttribute('aria-expanded', 'false');
    });

    // Si è chiuso: la barra torna al suo livello
    pannello.addEventListener('hidden.bs.offcanvas', function () {
      pagina.classList.remove('menu-aperto');
    });

    // Una voce porta a un punto di questa stessa pagina (#temi): il pannello si chiude
    pannello.addEventListener('click', function (evento) {
      if (evento.target.closest('a')) {
        chiudi();
      }
    });

    // Si apre la ricerca mentre il pannello è aperto: il pannello si chiude
    var finestra = document.getElementById('cerca');
    if (finestra) {
      finestra.addEventListener('show.bs.modal', chiudi);
    }

    // La finestra si allarga fino al desktop: lì c'è il menu nella barra, il pannello si chiude
    window.matchMedia('(min-width: 1200px)').addEventListener('change', function (evento) {
      if (evento.matches) {
        chiudi();
      }
    });
  }


  /* ------------------------------------------------------------------------
     4. MOVIMENTO: IL BOTTONE "FERMA MOVIMENTO"
     Il bottone sta nel footer (template-parts/piede/colonne.php). Quando è
     premuto, <html> ha la classe "movimento-fermo" e css/base.css spegne
     animazioni e transizioni. La scelta resta salvata nel browser.
     All'apertura della pagina la classe la mette già un pezzetto di JS nella
     <head> (inc/impostazioni.php, punto 3): qui pensiamo solo al bottone.
     ------------------------------------------------------------------------ */
  function fermaMovimento() {
    var bottone = document.querySelector('.piede-ferma');
    if (!bottone) {
      return;
    }

    var pagina = document.documentElement;

    // aria-pressed dice a tutti, anche ai lettori di schermo, se è premuto
    function aggiorna() {
      var fermo = pagina.classList.contains('movimento-fermo');
      bottone.setAttribute('aria-pressed', fermo ? 'true' : 'false');
    }

    // Nel template il bottone è nascosto: senza JS non farebbe nulla
    bottone.hidden = false;
    aggiorna();

    // Clic: ferma, o fa ripartire, il movimento e ricorda la scelta
    bottone.addEventListener('click', function () {
      var fermo = pagina.classList.toggle('movimento-fermo');
      try {
        window.localStorage.setItem('moi-movimento', fermo ? 'fermo' : 'libero');
      } catch (errore) {
        // Navigazione privata: la scelta vale solo per questa pagina
      }
      aggiorna();
    });
  }


  /* ------------------------------------------------------------------------
     5. TORNA SU
     Due link riportano all'inizio della pagina: "Torna su" in fondo al
     footer e la casella con la freccia che resta in basso a destra
     (template-parts/componenti/torna-su.php, per ora solo nella Home).
     La pagina risale piano (di colpo se il movimento è fermo) e il focus va
     sul link "Vai al contenuto", così chi usa la tastiera riparte dall'inizio.

     La casella si vede solo dopo uno schermo di scorrimento, e sparisce
     quando arriva il footer, che ha già il suo "Torna su".
     CSS: css/componenti.css, punto 9
     ------------------------------------------------------------------------ */
  function tornaSu() {
    var link = document.querySelectorAll('.piede-su, .torna-su');
    var casella = document.querySelector('.torna-su');
    var piede = document.querySelector('.piede');

    // Tutti i link "torna su" fanno la stessa cosa
    link.forEach(function (uno) {
      uno.addEventListener('click', function (evento) {
        evento.preventDefault();

        // La freccia della casella vola in alto (CSS: "torna-su-parte")
        if (uno === casella) {
          casella.classList.add('torna-su-parte');
        }

        var fermo = document.documentElement.classList.contains('movimento-fermo');
        window.scrollTo({ top: 0, behavior: fermo ? 'auto' : 'smooth' });

        // preventScroll: il focus si sposta senza far saltare la pagina
        var inizio = document.querySelector('.skip-link');
        if (inizio) {
          inizio.focus({ preventScroll: true });
        }
      });
    });

    if (!casella) {
      return;
    }

    // La casella si vede se si è scesi di almeno uno schermo e il footer
    // non è ancora entrato nello schermo
    function aggiorna() {
      var sceso = window.scrollY > window.innerHeight;
      var alPiede = piede && piede.getBoundingClientRect().top < window.innerHeight;
      casella.classList.toggle('torna-su-visibile', sceso && !alPiede);
    }

    // Quando la casella ha finito di sparire, la freccia torna al suo posto:
    // è pronta per la prossima volta
    casella.addEventListener('transitionend', function (evento) {
      var sparita = !casella.classList.contains('torna-su-visibile');
      if (evento.target === casella && evento.propertyName === 'opacity' && sparita) {
        casella.classList.remove('torna-su-parte');
      }
    });

    // passive: diciamo al browser che qui non blocchiamo lo scorrimento, così resta fluido
    window.addEventListener('scroll', aggiorna, { passive: true });
    window.addEventListener('resize', aggiorna);
    aggiorna();
  }



  /* ------------------------------------------------------------------------
     6. MODO CHIARO E SCURO: IL BOTTONE LUNA/SOLE
     Il bottone sta nella barra in alto (template-parts/testata/azioni.php).
     Il modo lo dice data-modo su <html> ("chiaro" o "scuro"): all'apertura
     della pagina lo mette già un pezzetto di JS nella <head>
     (inc/impostazioni.php, punto 4). Qui: il bottone cambia modo e ricorda
     la scelta; finché non si è scelto, il sito segue il modo del sistema
     anche se cambia mentre la pagina è aperta (per esempio al tramonto).
     ------------------------------------------------------------------------ */
  function modoChiaroScuro() {
    var bottone = document.querySelector('.testata-modo');
    var pagina = document.documentElement;
    var sistema = window.matchMedia('(prefers-color-scheme: dark)');

    function metti(modo) {
      pagina.setAttribute('data-modo', modo);
      // Il fondo messo nella <head> (inc/impostazioni.php) segue il nuovo modo
      pagina.style.backgroundColor = modo === 'scuro' ? '#561317' : '#ffffff';
      pagina.style.colorScheme = modo === 'scuro' ? 'dark' : 'light';
      if (bottone) {
        // aria-pressed="true": il modo scuro è acceso
        bottone.setAttribute('aria-pressed', modo === 'scuro' ? 'true' : 'false');
      }
    }

    function sceltaSalvata() {
      try {
        return window.localStorage.getItem('moi-modo');
      } catch (errore) {
        return null;
      }
    }

    // Il sistema cambia modo: lo seguiamo solo se non c'è una scelta
    sistema.addEventListener('change', function (evento) {
      if (!sceltaSalvata()) {
        metti(evento.matches ? 'scuro' : 'chiaro');
      }
    });

    if (!bottone) {
      return;
    }

    // Nel template il bottone è nascosto: senza JS non farebbe nulla
    bottone.hidden = false;
    metti(pagina.getAttribute('data-modo') === 'scuro' ? 'scuro' : 'chiaro');

    // Clic: l'altro modo, e il browser se lo ricorda
    bottone.addEventListener('click', function () {
      var modo = pagina.getAttribute('data-modo') === 'scuro' ? 'chiaro' : 'scuro';
      metti(modo);
      try {
        window.localStorage.setItem('moi-modo', modo);
      } catch (errore) {
        // Navigazione privata: la scelta vale solo per questa pagina
      }
    });
  }

});
