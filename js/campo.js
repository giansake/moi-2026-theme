/* ==========================================================================
   MOI 2026 · campo.js
   I CAMPI DI MODULI CHE RESPIRANO. Lo gestisce chi insegna.
   JavaScript semplice, niente jQuery, niente librerie.

   Dal prototipo del primo giorno del workshop (30 nov 2026,
   resources/2026/prototype-atoms-noise, variante A "Breathe"): un campo di
   rumore di Perlin che cambia piano nel tempo decide quanto è grande ogni
   modulo. Qui però ogni modulo resta dove il Figma lo ha disegnato, con il
   suo tipo: cresce e cala intorno alla misura disegnata. Una casella vuota
   resta vuota, così sotto i titoli c'è sempre posto.
   In più, ogni tanto, qualche modulo "sfarfalla": per un attimo (120 ms)
   diventa un puntino o salta alla misura sopra, poi torna com'era.

   Dove (ogni pezzo ha l'attributo data-campo):
   - "copertina": il campo della copertina della Home (template-parts/home/copertina.php)
   - "fascia":    la fascia in cima al footer e sotto la barra dei racconti
                  (template-parts/componenti/fascia.php)
   - "apertura":  la fascia in cima alla pagina di un racconto
                  (template-parts/articolo/apertura.php)
   - "tema":      il campo 6 x 4 nella pagina di un tema (template-parts/tema/apertura.php)

   Come funziona, in breve:
   - L'immagine ferma resta nella pagina ed è quella che si vede senza
     JavaScript, con "Ferma movimento" o con "Riduci movimento" del sistema.
   - Per le immagini (copertina, fascia, apertura) questo file legge lo
     stesso SVG che la pagina sta già mostrando: un <symbol> per tipo di
     modulo e un <use> per ogni modulo. Ci mette sopra una tela (<canvas>)
     della stessa misura e ridisegna i moduli, ognuno con la sua misura del
     momento. Quale SVG usare (telefono, tablet, desktop) lo decide sempre il
     CSS: qui si legge quello scelto.
   - Il campo del tema è fatto di caselle HTML: lì si cambia solo la
     variabile CSS --campo-scala di ogni casella (css/tema.css).
   - Il primo fotogramma è identico all'immagine ferma: il movimento entra
     piano, in 1.2 secondi. Per questo il passaggio non si vede.
   - Si disegna solo quando il campo è sullo schermo e la scheda è aperta,
     al massimo 30 volte al secondo.

   Per provare quanto sfarfallano: ?sfarfallio=0.05 nell'indirizzo
   (0 = mai, 0.012 = di solito, 0.2 = tantissimo).

   CSS: css/componenti.css, punto 16 "Campi che respirano"; css/tema.css
   ========================================================================== */

(function () {

  'use strict';

  /* ------------------------------------------------------------------------
     LE REGOLE DEL MOVIMENTO (dal prototipo; i nomi del prototipo tra parentesi)
     ------------------------------------------------------------------------ */
  var REGOLE = {
    grana: 168,          // px: quanto è grande una "macchia" del campo (noise size, 7 caselle da 24px)
    ottave: 2,           // quanti strati di rumore (octaves)
    velocita: 0.2,       // quanto cambia il campo in un secondo (il terzo asse del rumore, "Breathe"; nel prototipo 0.14)
    ampiezza: 1.25,      // di quanto cresce e cala un modulo: 1 = fino al doppio e fino alla metà, 1.25 un po' di più
    entrata: 1.2,        // secondi: il movimento entra piano, così il primo fotogramma è l'immagine ferma
    lampo: 0.12,         // secondi: quanto dura uno sfarfallio
    sfarfallio: 0.012,   // quanti moduli sfarfallano in ogni momento: poco più di 1 su 100
    puntino: 0.12,       // lo sfarfallio "spento": il modulo diventa grande così (0.12 della misura massima)
    minimo: 1.5,         // px: sotto questa misura il modulo non si disegna
    fotogrammi: 30,      // al massimo, al secondo
    ingresso: 1.1,       // secondi: l'ingresso a chiazze, come in Local (i moduli crescono dal nulla)
    scalino: 0.45        // secondi: quanto ci mette un modulo a crescere, a quattro scalini
  };

  // ?sfarfallio=0.05 nell'indirizzo cambia quanti moduli sfarfallano (per le prove)
  var richiesta = new URLSearchParams(window.location.search).get('sfarfallio');
  if (richiesta !== null && !isNaN(parseFloat(richiesta))) {
    REGOLE.sfarfallio = Math.min(1, Math.max(0, parseFloat(richiesta)));
  }

  var pagina = document.documentElement;
  var campi = [];          // tutti i campi della pagina
  var inizio = 0;          // quando è partito il tempo
  var giro = 0;            // il requestAnimationFrame in corso (0 = fermo)
  var ultimo = 0;          // quando si è disegnato l'ultimo fotogramma
  var misure = { fotogrammi: 0, millisecondi: 0 };   // per le prove: quanto costa disegnare


  /* ------------------------------------------------------------------------
     1. IL RUMORE DI PERLIN (Ken Perlin, 2002), in 3D, con un seme fisso.
     Uguale al prototipo. "uniforme" trasforma un valore del rumore in un
     numero da 0 a 1 distribuito in modo uguale, così "metà dei moduli
     cresce" vuol dire davvero metà.
     ------------------------------------------------------------------------ */
  function casuale(seme) {
    return function () {
      seme = (seme + 0x6D2B79F5) | 0;
      var t = Math.imul(seme ^ (seme >>> 15), 1 | seme);
      t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
      return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
    };
  }

  function creaPerlin(seme) {
    var rnd = casuale(seme);
    var p = new Uint8Array(512);
    var base = [];
    var i;
    for (i = 0; i < 256; i++) {
      base.push(i);
    }
    for (i = 255; i > 0; i--) {
      var j = Math.floor(rnd() * (i + 1));
      var scambio = base[i];
      base[i] = base[j];
      base[j] = scambio;
    }
    for (i = 0; i < 512; i++) {
      p[i] = base[i & 255];
    }
    function sfuma(t) { return t * t * t * (t * (t * 6 - 15) + 10); }
    function misto(a, b, t) { return a + (b - a) * t; }
    function gradiente(h, x, y, z) {
      h &= 15;
      var u = h < 8 ? x : y;
      var v = h < 4 ? y : (h === 12 || h === 14) ? x : z;
      return ((h & 1) ? -u : u) + ((h & 2) ? -v : v);
    }
    return function (x, y, z) {
      var X = Math.floor(x) & 255, Y = Math.floor(y) & 255, Z = Math.floor(z) & 255;
      x -= Math.floor(x); y -= Math.floor(y); z -= Math.floor(z);
      var u = sfuma(x), v = sfuma(y), w = sfuma(z);
      var A = p[X] + Y, AA = p[A] + Z, AB = p[A + 1] + Z, B = p[X + 1] + Y, BA = p[B] + Z, BB = p[B + 1] + Z;
      return misto(
        misto(misto(gradiente(p[AA], x, y, z), gradiente(p[BA], x - 1, y, z), u),
              misto(gradiente(p[AB], x, y - 1, z), gradiente(p[BB], x - 1, y - 1, z), u), v),
        misto(misto(gradiente(p[AA + 1], x, y, z - 1), gradiente(p[BA + 1], x - 1, y, z - 1), u),
              misto(gradiente(p[AB + 1], x, y - 1, z - 1), gradiente(p[BB + 1], x - 1, y - 1, z - 1), u), v),
        w);
    };
  }

  var perlin = creaPerlin(2026);

  // Più strati di rumore, uno sopra l'altro (fbm)
  function strati(x, y, z) {
    var somma = 0, peso = 1, totale = 0, f = 1;
    for (var o = 0; o < REGOLE.ottave; o++) {
      somma += peso * perlin(x * f, y * f, z * f);
      totale += peso;
      peso *= 0.5;
      f *= 2;
    }
    return somma / totale;
  }

  // Da un valore del rumore a un numero da 0 a 1 distribuito in modo uguale
  var uniforme = (function () {
    var rnd = casuale(99), N = 4000, campione = new Float32Array(N);
    for (var i = 0; i < N; i++) {
      campione[i] = strati(rnd() * 200, rnd() * 200, rnd() * 200);
    }
    campione.sort();
    return function (v) {
      var basso = 0, alto = N;
      while (basso < alto) {
        var m = (basso + alto) >> 1;
        if (campione[m] < v) { basso = m + 1; } else { alto = m; }
      }
      return basso / N;
    };
  })();

  // Un numero da 0 a 1 "a caso" ma sempre uguale per la stessa casella e lo stesso momento
  function sorte(a, b) {
    var h = Math.imul(a ^ 0x9E3779B9, 0x85EBCA6B) ^ Math.imul(b + 0x632BE5AB, 0xC2B2AE35);
    h ^= h >>> 15;
    h = Math.imul(h, 0x2C1B3C6D);
    h ^= h >>> 12;
    return (h >>> 0) / 4294967296;
  }


  /* ------------------------------------------------------------------------
     2. QUANTO È GRANDE UN MODULO ADESSO
     fattore 1 = la misura disegnata. Il rumore la porta da metà al doppio
     (REGOLE.ampiezza), entrando piano (forza, da 0 a 1). Poi lo sfarfallio:
     in ogni "lampo" di 120 ms qualche modulo diventa un puntino ("giu")
     oppure salta alla misura sopra ("su").
     ------------------------------------------------------------------------ */
  function fattore(x, y, t, forza) {
    var n = uniforme(strati(x / REGOLE.grana, y / REGOLE.grana, t * REGOLE.velocita)) * 2 - 1;
    return Math.pow(2, REGOLE.ampiezza * n * forza);
  }

  function sfarfalla(indice, t, forza) {
    if (forza < 1 || REGOLE.sfarfallio <= 0) {
      return '';
    }
    var lampo = Math.floor(t / REGOLE.lampo);
    if (sorte(indice, lampo) >= REGOLE.sfarfallio) {
      return '';
    }
    return sorte(indice + 7919, lampo) < 0.5 ? 'giu' : 'su';
  }

  // Quanto è forte il movimento: 0 all'inizio, 1 dopo REGOLE.entrata secondi (curva morbida)
  function forzaDi(campo, t) {
    var f = Math.min(1, Math.max(0, (t - campo.partito) / REGOLE.entrata));
    return f * f * (3 - 2 * f);
  }


  /* ------------------------------------------------------------------------
     3. LEGGERE UN SVG DI MODULI
     Ogni <symbol> diventa un'immagine pronta da disegnare (una volta sola),
     ogni <use> una casella: centro, misura disegnata, simbolo.
     ------------------------------------------------------------------------ */
  var letti = {};   // gli SVG già letti, per indirizzo

  function leggiSvg(indirizzo) {
    if (letti[indirizzo]) {
      return letti[indirizzo];
    }
    letti[indirizzo] = fetch(indirizzo)
      .then(function (risposta) {
        if (!risposta.ok) {
          throw new Error('campo: ' + indirizzo);
        }
        return risposta.text();
      })
      .then(function (testo) {
        var svg = new DOMParser().parseFromString(testo, 'image/svg+xml').documentElement;
        var scatola = (svg.getAttribute('viewBox') || '0 0 ' + svg.getAttribute('width') + ' ' + svg.getAttribute('height')).split(/[\s,]+/).map(Number);
        var celle = [];
        var massimo = 0;
        svg.querySelectorAll('use').forEach(function (uso) {
          var id = (uso.getAttribute('href') || uso.getAttribute('xlink:href') || '').slice(1);
          var lato = parseFloat(uso.getAttribute('width'));
          if (!id || !lato) {
            return;
          }
          massimo = Math.max(massimo, lato);
          celle.push({
            id: id,
            x: parseFloat(uso.getAttribute('x') || 0) + lato / 2 - scatola[0],
            y: parseFloat(uso.getAttribute('y') || 0) + lato / 2 - scatola[1],
            lato: lato
          });
        });

        // Le immagini dei simboli: grandi il doppio della misura massima, nitide anche quando crescono
        var pixel = Math.ceil(massimo * 2 * Math.min(window.devicePixelRatio || 1, 2));
        var simboli = {};
        var attese = [];
        svg.querySelectorAll('symbol').forEach(function (simbolo) {
          var interno = new XMLSerializer().serializeToString(simbolo).replace(/^<symbol[^>]*>/, '').replace(/<\/symbol>$/, '');
          var codice = '<svg xmlns="http://www.w3.org/2000/svg" width="' + pixel + '" height="' + pixel + '" viewBox="' + simbolo.getAttribute('viewBox') + '">' + interno + '</svg>';
          var immagine = new Image(pixel, pixel);
          immagine.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(codice);
          simboli[simbolo.id] = immagine;
          attese.push(immagine.decode ? immagine.decode() : Promise.resolve());
        });

        return Promise.all(attese).then(function () {
          celle.forEach(function (cella) { cella.immagine = simboli[cella.id]; });
          return {
            larghezza: scatola[2],
            altezza: scatola[3],
            massimo: massimo,
            celle: celle.filter(function (cella) { return cella.immagine; })
          };
        });
      });
    return letti[indirizzo];
  }


  /* ------------------------------------------------------------------------
     4. I CAMPI DISEGNATI SU UNA TELA (copertina, fascia, apertura)
     ------------------------------------------------------------------------ */

  // L'indirizzo dell'SVG che la pagina sta mostrando adesso (lo sceglie il CSS)
  function sorgenteDi(campo) {
    if (campo.immagine) {
      return campo.immagine.currentSrc || campo.immagine.src;
    }
    var sfondo = window.getComputedStyle(campo.elemento).backgroundImage;
    var trovato = /url\(["']?([^"')]+)["']?\)/.exec(sfondo);
    return trovato ? trovato[1] : '';
  }

  // Dove sta il disegno: il riquadro della tela e, dentro, il rettangolo dell'SVG
  function misuraTela(campo) {
    var tela = campo.tela;
    var disegno = campo.disegno;
    var riquadro;

    if (campo.immagine) {
      // La tela copre esattamente l'immagine (stesso genitore posizionato)
      var img = campo.immagine;
      riquadro = { x: img.offsetLeft, y: img.offsetTop, w: img.offsetWidth, h: img.offsetHeight };
      tela.style.left = riquadro.x + 'px';
      tela.style.top = riquadro.y + 'px';

      // object-fit: cover e object-position, come fa il browser con l'immagine
      var stile = window.getComputedStyle(img);
      var scala = riquadro.w / disegno.larghezza;
      var sy = riquadro.h / disegno.altezza;
      if (stile.objectFit === 'cover') {
        scala = Math.max(scala, sy);
      } else if (stile.objectFit === 'contain') {
        scala = Math.min(scala, sy);
      }
      var posizione = (stile.objectPosition || '50% 50%').split(' ');
      var px = parseFloat(posizione[0]) / 100;
      var py = parseFloat(posizione[1] || posizione[0]) / 100;
      if (stile.objectFit === 'fill' || stile.objectFit === '' || stile.objectFit === 'none') {
        campo.rettangolo = { x: 0, y: 0, sx: riquadro.w / disegno.larghezza, sy: sy, ripeti: 1 };
      } else {
        campo.rettangolo = {
          x: (riquadro.w - disegno.larghezza * scala) * (isNaN(px) ? 0.5 : px),
          y: (riquadro.h - disegno.altezza * scala) * (isNaN(py) ? 0.5 : py),
          sx: scala,
          sy: scala,
          ripeti: 1
        };
      }
    } else {
      // Fascia: l'SVG è alto quanto la fascia e si ripete in orizzontale, da sinistra
      riquadro = { w: campo.elemento.clientWidth, h: campo.elemento.clientHeight };
      var k = riquadro.h / disegno.altezza;
      campo.rettangolo = { x: 0, y: 0, sx: k, sy: k, ripeti: Math.ceil(riquadro.w / (disegno.larghezza * k)) };
    }

    var dpr = Math.min(window.devicePixelRatio || 1, 2);
    tela.style.width = riquadro.w + 'px';
    tela.style.height = riquadro.h + 'px';
    tela.width = Math.max(1, Math.round(riquadro.w * dpr));
    tela.height = Math.max(1, Math.round(riquadro.h * dpr));
    campo.dpr = dpr;
  }

  function disegnaTela(campo, t) {
    var disegno = campo.disegno;
    var r = campo.rettangolo;
    var ctx = campo.contesto;
    var forza = forzaDi(campo, t);
    var massimo = disegno.massimo;

    ctx.setTransform(1, 0, 0, 1, 0, 0);
    ctx.clearRect(0, 0, campo.tela.width, campo.tela.height);

    for (var volta = 0; volta < r.ripeti; volta++) {
      var spostamento = volta * disegno.larghezza;
      ctx.setTransform(r.sx * campo.dpr, 0, 0, r.sy * campo.dpr, (r.x + spostamento * r.sx) * campo.dpr, r.y * campo.dpr);

      for (var i = 0; i < disegno.celle.length; i++) {
        var cella = disegno.celle[i];
        // Ogni ripetizione della fascia legge un pezzo diverso del campo
        var lato = cella.lato * fattore(cella.x + spostamento + campo.scarto, cella.y, t, forza);
        var lampo = sfarfalla(i + volta * 100003 + campo.numero * 7, t, forza);
        if (lampo === 'giu') {
          lato = Math.min(lato, massimo * REGOLE.puntino);
        } else if (lampo === 'su') {
          lato = lato * 2;
        }
        lato = Math.min(lato, massimo) * ingressoDi(campo, cella.x + spostamento, cella.y, i, t);
        if (lato * r.sx < REGOLE.minimo) {
          continue;
        }
        ctx.drawImage(cella.immagine, cella.x - lato / 2, cella.y - lato / 2, lato, lato);
      }
    }
  }

  /* L'INGRESSO (come in Local): la prima volta che un campo si vede, dopo la
     splash, i moduli crescono dal nulla a chiazze e a scalini. Poi resta il
     respiro di sempre, in loop. Restituisce quanto è cresciuto un modulo (0-1). */
  function ingressoDi(campo, x, y, i, t) {
    if (campo.ingresso === null) {
      return 1;
    }
    var u = t - campo.ingresso;
    if (u > REGOLE.ingresso + REGOLE.scalino + 0.2) {
      campo.ingresso = null;            // finito: da qui in poi solo il loop
      return 1;
    }
    var passo = campo.disegno ? campo.disegno.massimo : 24;
    var ci = x / passo;
    var cj = y / passo;
    var chiazza = (Math.sin(ci * 0.37 + campo.seme) * 0.5 + Math.cos(cj * 0.53 - ci * 0.11) * 0.5) * 0.5 + 0.5;
    var ritardo = chiazza * REGOLE.ingresso + ((i * 9301 + 49297) % 233) / 2330;
    var p = (u - ritardo) / REGOLE.scalino;
    if (p <= 0) {
      return 0;
    }
    return p >= 1 ? 1 : Math.ceil(p * 4) / 4;
  }

  // Prepara (o rifà, se il CSS ha scelto un altro SVG) la tela di un campo
  function preparaTela(campo) {
    var indirizzo = sorgenteDi(campo);
    if (!indirizzo || indirizzo === campo.indirizzo) {
      if (campo.disegno) {
        misuraTela(campo);
      }
      return;
    }
    campo.indirizzo = indirizzo;
    leggiSvg(indirizzo).then(function (disegno) {
      if (campo.indirizzo !== indirizzo) {
        return;
      }
      campo.disegno = disegno;
      misuraTela(campo);
      campo.pronto = true;
      aggiorna();
    }).catch(function () {
      // Se l'SVG non arriva resta l'immagine ferma: niente di rotto
      campo.pronto = false;
      campo.ospite.classList.remove('campo-attesa');
    });
  }


  /* ------------------------------------------------------------------------
     5. IL CAMPO DEL TEMA: caselle HTML (template-parts/tema/apertura.php)
     Ogni casella ha la sua --campo-scala (da 0.35 a 1: non esce mai dalla
     sua casella) e, quando sfarfalla, la classe "campo-lampo": per un attimo
     il simbolo passa da riposo a premuto (o al contrario). CSS: css/tema.css
     ------------------------------------------------------------------------ */
  function disegnaCaselle(campo, t) {
    var forza = forzaDi(campo, t);
    campo.caselle.forEach(function (casella, i) {
      var colonna = i % 6;
      var riga = Math.floor(i / 6);
      // Le caselle sono grandi (64px): il campo si legge un po' più fitto, così le macchie
      // prendono due o tre caselle e non tutto il campo insieme
      var n = fattore(colonna * 56 + campo.scarto, riga * 56, t, forza);
      var scala = Math.min(1, Math.max(0.35, n * Math.pow(2, -0.35 * forza)));
      casella.style.setProperty('--campo-scala', scala.toFixed(3));
      casella.classList.toggle('campo-lampo', sfarfalla(i + campo.numero * 7, t, forza) !== '');
    });
  }

  function ripulisciCaselle(campo) {
    campo.caselle.forEach(function (casella) {
      casella.style.removeProperty('--campo-scala');
      casella.classList.remove('campo-lampo');
    });
  }


  /* ------------------------------------------------------------------------
     6. QUANDO SI MUOVE
     Un campo si muove se: il movimento non è fermo, il campo si vede sullo
     schermo, la scheda del browser è aperta, e (per le tele) l'SVG è letto.
     Quando smette, torna l'immagine ferma.
     ------------------------------------------------------------------------ */
  function fermo() {
    return pagina.classList.contains('movimento-fermo');
  }

  // Finché c'è la splash (inc/splash.php, js/splash.js) i campi aspettano: l'ingresso si vede dopo
  function splash() {
    return pagina.classList.contains('splash-in-arrivo') || pagina.classList.contains('splash-aperta');
  }

  function vivo(campo) {
    return !fermo() && !splash() && campo.visibile && !document.hidden && (campo.caselle || campo.pronto);
  }

  function aggiorna() {
    var t = (performance.now() - inizio) / 1000;
    var qualcuno = false;

    campi.forEach(function (campo) {
      var ora = vivo(campo);
      if (ora && !campo.acceso) {
        campo.partito = t;          // il movimento rientra piano: niente salti
        campo.acceso = true;
        if (!campo.entrato) {       // la prima volta: l'ingresso a chiazze
          campo.entrato = true;
          campo.ingresso = t;
        }
      } else if (!ora && campo.acceso) {
        campo.acceso = false;
        if (campo.caselle) {
          ripulisciCaselle(campo);
        } else {
          campo.ospite.classList.remove('campo-vivo');
        }
      }
      qualcuno = qualcuno || ora;
    });

    if (qualcuno && !giro) {
      giro = window.requestAnimationFrame(fotogramma);
    }
  }

  function fotogramma(adesso) {
    giro = 0;
    var accesi = campi.filter(function (campo) { return campo.acceso; });
    if (!accesi.length) {
      return;
    }
    giro = window.requestAnimationFrame(fotogramma);

    // Al massimo REGOLE.fotogrammi al secondo
    if (adesso - ultimo < 1000 / REGOLE.fotogrammi - 2) {
      return;
    }
    ultimo = adesso;

    var t = (adesso - inizio) / 1000;
    var prima = performance.now();
    accesi.forEach(function (campo) {
      if (campo.caselle) {
        disegnaCaselle(campo, t);
      } else {
        disegnaTela(campo, t);
        // Il primo fotogramma disegnato è uguale all'immagine: adesso la si può nascondere
        campo.ospite.classList.add('campo-vivo');
        campo.ospite.classList.remove('campo-attesa');
      }
    });
    misure.fotogrammi++;
    misure.millisecondi += performance.now() - prima;
  }


  /* ------------------------------------------------------------------------
     7. PARTENZA: cerca i campi nella pagina e li prepara
     ------------------------------------------------------------------------ */
  function avvia() {
    var elementi = document.querySelectorAll('[data-campo]');
    if (!elementi.length) {
      return;
    }
    inizio = performance.now();

    // Si muovono solo quando si vedono
    var guarda = new IntersectionObserver(function (voci) {
      voci.forEach(function (voce) {
        voce.target.campoMoi.visibile = voce.isIntersecting;
      });
      aggiorna();
    });

    // Cambia la misura (o il CSS sceglie un altro SVG): si rifà la tela
    var misura = new ResizeObserver(function (voci) {
      voci.forEach(function (voce) {
        var campo = voce.target.campoMoi;
        if (campo && campo.tela) {
          preparaTela(campo);
        }
      });
    });

    elementi.forEach(function (elemento, numero) {
      var campo = {
        tipo: elemento.getAttribute('data-campo'),
        elemento: elemento,
        numero: numero,
        scarto: numero * 4321,   // ogni campo della pagina legge una zona diversa del rumore
        visibile: false,
        acceso: false,
        partito: 0,
        entrato: false,
        ingresso: null,
        seme: (numero * 2.7) % 10
      };
      elemento.campoMoi = campo;

      if (campo.tipo === 'tema') {
        campo.caselle = Array.prototype.slice.call(elemento.querySelectorAll('.tema-casella'));
      } else {
        // La tela va accanto all'immagine ferma (o dentro la fascia)
        campo.immagine = elemento.tagName === 'IMG' ? elemento : elemento.querySelector('img');
        campo.ospite = campo.immagine || elemento;
        // Finché non entra, l'immagine ferma non si vede: l'ingresso parte dal fondo vuoto.
        // Se in 6 secondi la tela non è pronta, torna l'immagine
        if (!fermo()) {
          campo.ospite.classList.add('campo-attesa');
          window.setTimeout(function () {
            if (!campo.pronto) {
              campo.ospite.classList.remove('campo-attesa');
            }
          }, 6000);
        }
        campo.tela = document.createElement('canvas');
        campo.tela.className = 'campo-tela';
        campo.tela.setAttribute('aria-hidden', 'true');
        campo.contesto = campo.tela.getContext('2d');
        if (campo.immagine) {
          campo.immagine.insertAdjacentElement('afterend', campo.tela);
          if (!campo.immagine.complete) {
            campo.immagine.addEventListener('load', function () { preparaTela(campo); }, { once: true });
          }
        } else {
          elemento.appendChild(campo.tela);
        }
        misura.observe(campo.immagine || elemento);
        preparaTela(campo);
      }

      campi.push(campo);
      guarda.observe(elemento);
    });

    // "Ferma movimento" nel footer cambia la classe di <html>: si ferma o riparte subito
    new MutationObserver(aggiorna).observe(pagina, { attributes: true, attributeFilter: ['class'] });
    document.addEventListener('visibilitychange', aggiorna);
  }

  // Per le prove dalla console: quanto costa disegnare un fotogramma, in media
  window.moiCampi = {
    regole: REGOLE,
    costo: function () {
      return misure.fotogrammi ? +(misure.millisecondi / misure.fotogrammi).toFixed(2) : 0;
    },
    campi: campi
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', avvia);
  } else {
    avvia();
  }

})();
