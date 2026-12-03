/* ==========================================================================
   MOI 2026 · moi.js
   Il JavaScript DEL TEMA. Lo gestisce chi insegna: prove e aggiunte vanno
   in js/custom.js. JavaScript semplice, niente jQuery.
   Viene caricato in fondo alla pagina, dopo il JS di Bootstrap.

   Indice
   1. Menu: il rettangolo che scorre tra le voci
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

  rettangoloDelMenu();
  ricerca();
  menuDelTelefono();
  fermaMovimento();
  tornaSu();
  modoChiaroScuro();


  /* ------------------------------------------------------------------------
     1. MENU: IL RETTANGOLO CHE SCORRE
     Dietro le voci del menu c'è un solo rettangolo arancio (CSS:
     css/testata.css, ".testata-voci::before"). Qui gli diciamo dietro quale
     voce stare: quella sotto il mouse, o quella raggiunta con il Tab.
     ------------------------------------------------------------------------ */
  function rettangoloDelMenu() {
    var voci = document.querySelector('.testata-voci');
    if (!voci) {
      return;
    }

    // La voce che ha il rettangolo dietro in questo momento (nessuna = nascosto)
    var accesa = null;

    // Da adesso le voci non si colorano più da sole: ci pensa il rettangolo
    voci.classList.add('sfondo-scorrevole');

    // Misura la voce accesa e passa al CSS posizione e larghezza del rettangolo
    function misura() {
      if (!accesa) {
        return;
      }
      var lista = voci.getBoundingClientRect();
      var voce = accesa.getBoundingClientRect();
      voci.style.setProperty('--sfondo-x', (voce.left - lista.left) + 'px');
      voci.style.setProperty('--sfondo-l', voce.width + 'px');
    }

    // Porta il rettangolo dietro una voce
    function accendi(voce) {
      var eraNascosto = !accesa;

      if (accesa) {
        accesa.classList.remove('voce-accesa');
      }
      accesa = voce;
      accesa.classList.add('voce-accesa');

      // Se era nascosto compare già al suo posto: per un attimo fermiamo lo
      // scorrimento, lo spostiamo, e poi lo facciamo ripartire
      if (eraNascosto) {
        voci.classList.add('sfondo-fermo');
      }
      misura();
      if (eraNascosto) {
        voci.getBoundingClientRect(); // il browser applica subito la nuova posizione
        voci.classList.remove('sfondo-fermo');
      }

      voci.classList.add('sfondo-visibile');
    }

    // Nasconde il rettangolo
    function spegni() {
      if (!accesa) {
        return;
      }
      accesa.classList.remove('voce-accesa');
      accesa = null;
      voci.classList.remove('sfondo-visibile');
    }

    // Il mouse entra in una voce: il rettangolo la raggiunge (sul touch no)
    voci.addEventListener('pointerover', function (evento) {
      var voce = evento.target.closest('a');
      if (voce && evento.pointerType !== 'touch') {
        accendi(voce);
      }
    });

    // Il mouse esce dal menu: il rettangolo sparisce,
    // oppure torna sulla voce che ha il focus della tastiera
    voci.addEventListener('pointerleave', function () {
      var conTastiera = voci.querySelector('a:focus-visible');
      if (conTastiera) {
        accendi(conTastiera);
      } else {
        spegni();
      }
    });

    // Il Tab arriva su una voce: il rettangolo la raggiunge
    voci.addEventListener('focusin', function (evento) {
      if (evento.target.matches('a:focus-visible')) {
        accendi(evento.target);
      }
    });

    // Il Tab esce dal menu: il rettangolo sparisce, oppure torna sotto il mouse.
    // Se il Tab passa a un'altra voce non facciamo nulla: ci pensa "focusin".
    voci.addEventListener('focusout', function (evento) {
      if (evento.relatedTarget && voci.contains(evento.relatedTarget)) {
        return;
      }
      var sottoIlMouse = voci.querySelector('a:hover');
      if (sottoIlMouse) {
        accendi(sottoIlMouse);
      } else {
        spegni();
      }
    });

    // Se le voci cambiano misura (finestra ridimensionata, font appena arrivato) si misura di nuovo
    window.addEventListener('resize', misura);
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(misura);
    }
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
