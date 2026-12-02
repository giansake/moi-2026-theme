/* ==========================================================================
   MOI 2026 · archivio.js
   L'ELENCO DEI RACCONTI: i filtri. Lo gestisce chi insegna.
   Si carica solo in quella pagina, dopo js/moi.js. JavaScript semplice,
   niente jQuery.

   Senza questo file la pagina funziona lo stesso: si spuntano i filtri e si
   preme "Mostra i racconti". Con questo file l'elenco si aggiorna da solo a
   ogni scelta, senza ricaricare la pagina, e l'indirizzo cambia insieme a
   lui: così il tasto "Indietro" e i link copiati continuano a funzionare.

   Indice
   1. Aprire e chiudere i filtri
   2. Dal modulo all'indirizzo
   3. Aggiornare la pagina
   4. Quando aggiornare
   ========================================================================== */

// Tutto il codice sta qui dentro: parte quando la pagina è pronta.
document.addEventListener('DOMContentLoaded', function () {

  // Bootstrap (finestre e pannelli): il tema base lo mette dentro "understrap"
  var bootstrap = window.understrap || window.bootstrap || {};

  var pagina = document.documentElement;
  var pannello = document.getElementById('filtri');        // il pannello dei filtri
  var modulo = document.getElementById('filtri-modulo');   // il <form> con le caselle
  var elenco = document.getElementById('archivio-elenco'); // il riquadro delle card

  // Non siamo nell'elenco dei racconti: non c'è niente da fare
  if (!pannello || !modulo || !elenco) {
    return;
  }

  var apri = document.querySelector('.archivio-apri');       // "Filtri", nella barra
  var nascondi = document.querySelector('.filtri-nascondi'); // "Nascondi filtri", nella colonna
  var titolo = document.getElementById('filtri-titolo');     // il titolo "Filtri" del pannello
  var cerca = document.getElementById('filtri-cerca');       // il campo di ricerca
  var ordina = document.getElementById('ordina');            // il menu "Ordina"

  // Quanto si aspetta, dopo l'ultima lettera scritta, prima di cercare (millisecondi)
  var PAUSA = 300;

  apriEChiudi();
  ascolta();


  /* ------------------------------------------------------------------------
     1. APRIRE E CHIUDERE I FILTRI
     Il pannello è lo stesso, ma si comporta in due modi:
     - telefono e tablet: un foglio che sale dal basso (lo muove Bootstrap);
     - desktop: una colonna, che si nasconde mettendo la classe
       "filtri-chiusi" su <html> (CSS: css/archivio.css, punto 1).
       Il browser ricorda la scelta, così resta uguale da una pagina all'altra.
     ------------------------------------------------------------------------ */

  // Siamo nel caso del foglio? Sì quando Bootstrap tiene il pannello "fisso" sopra la pagina
  function eUnFoglio() {
    return window.getComputedStyle(pannello).position === 'fixed';
  }

  // Il foglio di Bootstrap (null se Bootstrap non c'è)
  function foglio() {
    return bootstrap.Offcanvas ? bootstrap.Offcanvas.getOrCreateInstance(pannello) : null;
  }

  function apriEChiudi() {
    scriviStato();

    // "Filtri": apre il foglio, oppure fa tornare la colonna
    if (apri) {
      apri.addEventListener('click', function () {
        if (eUnFoglio()) {
          if (foglio()) {
            foglio().show();
          }
          return;
        }

        mostraColonna(true);

        // Il bottone premuto è sparito: si va su quello che lo sostituisce
        if (nascondi) {
          nascondi.focus();
        }
      });
    }

    // "Nascondi filtri": toglie la colonna
    if (nascondi) {
      nascondi.addEventListener('click', function () {
        mostraColonna(false);

        if (apri) {
          apri.focus();
        }
      });
    }

    // Quando il foglio ha finito di aprirsi o di chiudersi, e quando lo
    // schermo cambia misura, i bottoni dicono di nuovo come stanno le cose
    pannello.addEventListener('shown.bs.offcanvas', scriviStato);
    pannello.addEventListener('hidden.bs.offcanvas', scriviStato);
    window.addEventListener('resize', scriviStato);

    // Chiuso il foglio (con "Chiudi", con Esc, con "Mostra"), la tastiera
    // torna sul bottone "Filtri" che l'aveva aperto, se si vede
    pannello.addEventListener('hidden.bs.offcanvas', function () {
      if (apri && apri.offsetParent) {
        apri.focus();
      }
    });
  }

  // Mostra o nasconde la colonna del desktop, e lo ricorda
  function mostraColonna(aperta) {
    pagina.classList.toggle('filtri-chiusi', !aperta);

    try {
      window.localStorage.setItem('moi-filtri', aperta ? 'aperti' : 'chiusi');
    } catch (errore) {
      // Il browser non lascia ricordare: funziona lo stesso, per questa pagina
    }

    scriviStato();
  }

  // aria-expanded dice ai lettori di schermo se i filtri sono aperti
  function scriviStato() {
    var aperti = eUnFoglio()
      ? pannello.classList.contains('show')
      : !pagina.classList.contains('filtri-chiusi');

    [apri, nascondi].forEach(function (bottone) {
      if (bottone) {
        bottone.setAttribute('aria-expanded', aperti ? 'true' : 'false');
      }
    });
  }


  /* ------------------------------------------------------------------------
     2. DAL MODULO ALL'INDIRIZZO
     Legge che cosa è scritto e spuntato e ne fa l'indirizzo dell'elenco,
     scritto come lo scrive inc/archivio.php (moi_indirizzo_elenco):
       /workshop/?cerca=parola&aree=moda-e-abito&giorni=lunedi,martedi&ordina=titolo
     ------------------------------------------------------------------------ */
  function indirizzo() {
    var parti = [];

    // La parola cercata
    var parola = cerca ? cerca.value.trim() : '';
    if (parola) {
      parti.push('cerca=' + encodeURIComponent(parola));
    }

    // Le caselle spuntate, un gruppo alla volta. Una casella si chiama
    // "giorni[]": tolte le parentesi resta il nome del filtro
    var gruppi = {};
    var nomi = [];
    modulo.querySelectorAll('input[type="checkbox"]:checked').forEach(function (casella) {
      var nome = casella.name.replace('[]', '');
      if (!gruppi[nome]) {
        gruppi[nome] = [];
        nomi.push(nome);
      }
      gruppi[nome].push(encodeURIComponent(casella.value));
    });
    nomi.forEach(function (nome) {
      parti.push(nome + '=' + gruppi[nome].join(','));
    });

    // L'ordine si scrive solo se non è il primo del menu (i più recenti)
    if (ordina && ordina.selectedIndex > 0) {
      parti.push('ordina=' + encodeURIComponent(ordina.value));
    }

    // modulo.action è l'indirizzo dell'elenco, nella lingua della pagina
    return modulo.action.split('?')[0] + (parti.length ? '?' + parti.join('&') : '');
  }


  /* ------------------------------------------------------------------------
     3. AGGIORNARE LA PAGINA
     Chiede al sito la pagina dell'indirizzo nuovo, senza mostrarla, e ne
     copia in questa i pezzi che cambiano: sono quelli che nei template
     hanno l'attributo data-aggiorna (e un id, per ritrovarli): il numero
     dei racconti, le card, i filtri attivi, i numeri dentro i chip.

       url      l'indirizzo da mostrare
       storia   'nuova'   = una pagina in più nella cronologia ("Indietro" torna qui)
                'stessa'  = si cambia solo l'indirizzo (mentre si scrive nella ricerca)
                'nessuna' = l'indirizzo è già quello giusto ("Indietro" e "Avanti")
       tutto    true = si aggiornano anche il campo di ricerca e "Ordina"
                (serve quando il cambio NON arriva dal modulo: un link, "Indietro")
     ------------------------------------------------------------------------ */

  // Ogni richiesta ha un numero: se ne parte una più nuova, la vecchia non conta più
  var richiesta = 0;

  function aggiorna(url, storia, tutto) {
    var numero = ++richiesta;

    if (storia === 'nuova' && url !== window.location.href) {
      window.history.pushState(null, '', url);
    } else if (storia !== 'nessuna') {
      window.history.replaceState(null, '', url);
    }

    // aria-busy: i racconti stanno cambiando (il CSS li schiarisce)
    elenco.setAttribute('aria-busy', 'true');

    fetch(url, { credentials: 'same-origin' })
      .then(function (risposta) {
        if (!risposta.ok) {
          throw new Error('Risposta ' + risposta.status);
        }
        return risposta.text();
      })
      .then(function (html) {
        if (numero !== richiesta) {
          return;
        }

        copia(new DOMParser().parseFromString(html, 'text/html'), tutto);
        elenco.removeAttribute('aria-busy');
      })
      .catch(function () {
        // Qualcosa è andato storto: si apre la pagina nel modo normale
        window.location.href = url;
      });
  }

  // Copia in questa pagina i pezzi della pagina nuova
  function copia(nuova, tutto) {
    var aFuoco = document.activeElement;

    // Il titolo della scheda del browser segue la pagina
    if (nuova.title) {
      document.title = nuova.title;
    }

    // I pezzi segnati con data-aggiorna. Si tocca solo ciò che è cambiato:
    // così il lettore di schermo dice il numero dei racconti solo quando cambia
    document.querySelectorAll('[data-aggiorna]').forEach(function (pezzo) {
      var altro = nuova.getElementById(pezzo.id);
      if (!altro) {
        return;
      }
      if (pezzo.innerHTML !== altro.innerHTML) {
        pezzo.innerHTML = altro.innerHTML;
      }
      pezzo.hidden = altro.hidden;
    });

    // Le caselle: spuntate come nella pagina nuova (un link può averne tolta una)
    modulo.querySelectorAll('input[type="checkbox"]').forEach(function (casella) {
      var altra = nuova.getElementById(casella.id);
      if (altra) {
        casella.checked = altra.checked;
      }
    });

    // Il campo di ricerca e "Ordina": solo se il cambio non arriva da loro,
    // altrimenti si cancellerebbe quello che si sta scrivendo
    if (tutto) {
      [cerca, ordina].forEach(function (campo) {
        var altro = campo ? nuova.getElementById(campo.id) : null;
        if (altro) {
          campo.value = altro.value;
        }
      });
    }

    // Se l'elemento su cui si era (un filtro attivo, "Azzera") non c'è più,
    // la tastiera non resta nel vuoto: si va sul bottone "Filtri" se si vede,
    // altrimenti sul titolo del pannello
    if (aFuoco && aFuoco !== document.body && !document.contains(aFuoco)) {
      var foglioAperto = eUnFoglio() && pannello.classList.contains('show');
      var arrivo = (!foglioAperto && apri && apri.offsetParent) ? apri : titolo;
      if (arrivo) {
        arrivo.focus();
      }
    }
  }


  /* ------------------------------------------------------------------------
     4. QUANDO AGGIORNARE
     ------------------------------------------------------------------------ */
  function ascolta() {
    var attesa;

    // Una casella spuntata o tolta (e la ricerca, quando si esce dal campo)
    modulo.addEventListener('change', function () {
      aggiorna(indirizzo(), 'nuova', false);
    });

    // "Ordina" sta nell'intestazione, fuori dal modulo: si ascolta a parte
    if (ordina) {
      ordina.addEventListener('change', function () {
        aggiorna(indirizzo(), 'nuova', false);
      });
    }

    // La ricerca: mentre si scrive, dopo un attimo di pausa
    if (cerca) {
      cerca.addEventListener('input', function () {
        window.clearTimeout(attesa);
        attesa = window.setTimeout(function () {
          aggiorna(indirizzo(), 'stessa', false);
        }, PAUSA);
      });
    }

    // Invio nel campo di ricerca, oppure "Mostra N racconti": l'elenco è
    // già quello giusto, quindi basta chiudere il foglio
    modulo.addEventListener('submit', function (evento) {
      evento.preventDefault();
      window.clearTimeout(attesa);
      aggiorna(indirizzo(), 'nuova', false);

      if (eUnFoglio() && foglio()) {
        foglio().hide();
      }
    });

    // I link che cambiano i filtri (data-archivio-link): un filtro attivo da
    // togliere, "Azzera tutto", "Azzera". Con Ctrl, Cmd o Maiusc il link si
    // apre come sempre, in un'altra scheda
    document.addEventListener('click', function (evento) {
      var link = evento.target.closest('a[data-archivio-link]');
      if (!link || evento.button !== 0 || evento.metaKey || evento.ctrlKey || evento.shiftKey) {
        return;
      }

      evento.preventDefault();
      aggiorna(link.href, 'nuova', true);
    });

    // "Indietro" e "Avanti" del browser: l'indirizzo è già cambiato, si aggiorna la pagina
    window.addEventListener('popstate', function () {
      aggiorna(window.location.href, 'nessuna', true);
    });
  }

});
