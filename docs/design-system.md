# MOI 2026 · Design system per chi sviluppa

Riassunto del design system Figma (pagina **02 · Design system e UI kit**) tradotto in codice per il tema WordPress.
Le misure sono in **px** (come in Figma) e in **rem** (1rem = 16px, quindi rem = px ÷ 16).

**Indice**
1. [Come si usa](#1-come-si-usa)
2. [Colori](#2-colori)
3. [Tipografia](#3-tipografia)
4. [Spazi, griglia e breakpoint](#4-spazi-griglia-e-breakpoint)
5. [Ombre, raggi e movimento](#5-ombre-raggi-e-movimento) (con tema chiaro e scuro)
6. [Componenti: dove stanno e come sono fatti](#6-componenti-dove-stanno-e-come-sono-fatti)
7. [WordPress: file, menu e campi](#7-wordpress-file-menu-e-campi)
8. [Accessibilità: le regole del sito](#8-accessibilita-le-regole-del-sito)

---

## 1. Come si usa

| Dove | Cosa trovi |
|---|---|
| Figma, sezioni **1 → 6** della pagina 02 | 1 Fondamenta · 2 Identità · 3 Atomi · 4 Molecole e organismi · 5 UI kit · 6 Regole del sito |
| Figma, **Dev Mode** | Su ogni componente: nota *Development* (file, classi, px/rem, variabili) e nota *Accessibility* |
| `css/custom.css` | Variabili in `:root` (sezione GENERALE), poi una sezione per coppia |
| `js/custom.js` | JS semplice, una sezione per coppia |
| Questo file | Le stesse informazioni in tabelle da copiare |
| Figma Slides, deck *MOI 2026 · Design system e UI kit* | La versione da presentare a tutto il team, con indice: <https://www.figma.com/slides/qIc6COcsjekZsHjbYJIVKV> |

**Regola di aggiornamento:** codice del tema, file Figma (pagina 02), deck in Figma Slides e questo documento si aggiornano **sempre insieme**, nello stesso giorno.

Regola d'oro: **prima una classe Bootstrap 5.2** (`d-flex`, `gap-3`, `row-cols-md-2`, `mb-4`…), poi una classe nostra in `custom.css`.

---

## 2. Colori

Usare sempre la variabile, mai l'esadecimale: `color: var(--moi-bordeaux);`

| Variabile CSS | Hex | Variabile Figma | Uso |
|---|---|---|---|
| `--moi-bordeaux` | `#561317` | base/bordeaux | testo, bordi, link, sfondo footer |
| `--moi-inchiostro` | `#231f20` | base/inchiostro | titoli di sezione, testo su sabbia, torna su |
| `--moi-inchiostro-60` | `#6b5e62` | color/ink-60 | testo secondario, segnaposto (**solo su bianco**) |
| `--moi-bianco` | `#fff` | base/bianco | sfondo card, testo su bordeaux |
| `--moi-grigio-chiaro` | `#eaeaea` | color/neutro/100 | linee, segnaposto immagini |
| `--moi-sabbia` | `#dbcdc9` | identita/sabbia · color/sfondo/sezione | sfondo delle sezioni in evidenza |
| `--moi-arancio` | `#f38023` | identita/arancio | stato **hover** |
| `--moi-giallo` | `#fab516` | identita/giallo | stato **premuto / aperto** |

Colori dell'identità usati solo nelle illustrazioni e nei moduli (SVG in `img/`, non in CSS):
verde acqua `#1ebaab`, lampone `#c63f5d`, corallo `#e43a5c`, rosa `#f182b3`, rosa chiaro `#eca3c8`, magenta `#eb0f8d`, salmone `#f15f65`.

### Contrasti (WCAG 2.2 AA)

| Coppia | Rapporto | Esito |
|---|---|---|
| bordeaux su bianco | 14 : 1 | ✓ testo |
| bianco su bordeaux | 14 : 1 | ✓ testo |
| inchiostro su sabbia | 10.5 : 1 | ✓ testo |
| ink-60 su bianco | 6.2 : 1 | ✓ testo |
| ink-60 su sabbia | 4 : 1 | ✗ testo piccolo → usare inchiostro |
| bianco su arancio | 2.7 : 1 | ✗ → su arancio e giallo testo e icone **bordeaux** |
| bordeaux su arancio / giallo | 5.3 : 1 e 7.8 : 1 | ✓ |

---

## 3. Tipografia

Un solo font: **Proxima Nova** (400 regular, 700 bold, 800 extrabold), file in `fonts/`. Mai Montserrat, niente Google Fonts.
Interlinee sempre **multipli di 4px**. Titoli con `text-wrap: balance`, paragrafi con `text-wrap: pretty`.

| Ruolo | Classe | Mobile | Tablet (768) | Desktop (1200) | Peso |
|---|---|---|---|---|---|
| Titolo di sezione | `.home-sezione-titolo` | 24/32px · 1.5/2rem | 28/36px · 1.75/2.25rem | 32/40px · 2/2.5rem | 800 |
| Nome del giorno | `.card-giorno-nome` | 36/44px · 2.25/2.75rem | = | = | 800 |
| Marchio footer | `.piede-marchio` | 32/40px · 2/2.5rem | = | = | 800 |
| Voce menu mobile | `.menu-mobile-voci a` | 24/32px · 1.5/2rem | = | — | 700 |
| Logo header | `.testata-logo` | 18/24px · 1.125/1.5rem | = | 22/32px · 1.375/2rem | 800 |
| Corpo, campi, bottoni | `body`, `.campo-ricerca-testo` | 16/24px · 1/1.5rem | = | = | 400 / 700 |
| Titolo card | `.card-racconto-titolo` | 16/24px · 1/1.5rem, max 2 righe | = | = | 700 |
| Voce menu desktop, link, etichette | `.testata-voci a`, `.testata-etichetta` | 14/20px · 0.875/1.25rem | = | = | 700 |
| Docente sotto il titolo della card | `.card-racconto-docenti` | 14/20px · 0.875/1.25rem, una riga | = | = | 400 |
| Titoli footer | `.piede-titolo` | 12/16px · 0.75/1rem | = | = | 700 |

Formato "16/24px" = dimensione / interlinea. I campi di testo non scendono mai sotto 16px (iPhone ingrandisce la pagina).

---

## 4. Spazi, griglia e breakpoint

**Base 8**: tutte le distanze sono multipli di 8px.

| Token Figma | px | rem | Bootstrap |
|---|---|---|---|
| spacing/s | 8 | 0.5 | `*-2` |
| spacing/m | 16 | 1 | `*-3` |
| spacing/l | 24 | 1.5 | `*-4` |
| spacing/xl | 32 | 2 | — |
| spacing/xxl | 48 | 3 | `*-5` |
| spacing/3xl | 64 | 4 | — |

| Breakpoint | Media query | em | Bootstrap |
|---|---|---|---|
| Mobile (Figma 390) | nessuna (si scrive prima) | — | — |
| Tablet (Figma 834) | `@media (min-width: 768px)` | 48em | `md` |
| Copertina desktop | `@media (min-width: 1024px)` | 64em | `lg` |
| Desktop (Figma 1440) | `@media (min-width: 1200px)` | 75em | `xl` |

**Mobile first**: la regola senza media query è il telefono, poi si aggiunge solo ciò che cambia.

### Griglia flessibile (2 dic 2026)

In Figma ogni frame dei prototipi (pagine 03a, 03b, 03c) ha lo stile griglia del suo formato: colonne *Stretch* (fluide) + righe ogni 8px (base 8).

| Formato | Stile griglia Figma | Colonne | Margini | Gutter | Bootstrap 5.2 |
|---|---|---|---|---|---|
| Mobile 390 | Griglia/Mobile 390 | 4 | 16px · 1rem | 16px · 1rem | `.row.g-3`; 4 colonne Figma = `.col-12`, 2 = `.col-6` |
| Tablet 834 (da 768) | Griglia/Tablet 834 | 8 | 32px · 2rem | 24px · 1.5rem | `.row.g-md-4`; 4 colonne Figma = `.col-md-6`, 8 = `.col-md-12` |
| Desktop 1440 (da 1200) | Griglia/Desktop 1440 | 12 | 64px · 4rem | 24px · 1.5rem | `.row.g-4`; `.col-xl-*` = colonne Figma 1:1 |

Linee guida:
1. **Colonne fluide**: in codice sempre `.row` + `.col-*` (percentuali), mai contenitori larghi in px fissi.
2. **Margini**: oggi fissi per breakpoint (16 / 32 / 64px, vedi `.home-sezione`). Per un margine continuo tra un breakpoint e l'altro si può usare `padding-inline: clamp(1rem, 4.4vw, 4rem)` (16px a 360, ~32px a 768, 64px da 1440).
3. **Larghezza massima** del contenuto: 1312px (1440 − 2 × 64).
4. **Breakpoint**: 768 (`md`), 1024 (`lg`, solo copertina), 1200 (`xl`). Bootstrap ha sempre 12 colonne: il telefono "4 colonne" è un modo di contare in Figma, non una griglia diversa in codice.
5. **Base 8**: altezze, spazi e interlinee multipli di 8.

Nel deck Figma Slides la griglia è della slide (1920 × 1080): 12 colonne, margini 120, gutter 24, contenuti tra y 304 e 960, piede a y 1000.

### Spazi delle sezioni (`.home-sezione`)

| | Mobile | Tablet | Desktop |
|---|---|---|---|
| Padding sezione (sopra-sotto / lati) | 32 / 16px · 2 / 1rem | 48 / 32px · 3 / 2rem | 64px · 4rem |
| Titolo → testo | 16px · 1rem | = | = |
| Testo → contenuto | 24px · 1.5rem | = | = |
| Gap card | 16px (`g-3`) | 24px (`g-md-4`) | 24px |

Due sezioni bianche di fila: la seconda non ha spazio sopra (lo spazio non si somma). La sezione sabbia (`.home-sezione-sabbia`) ha sempre il suo spazio.

---

## 5. Ombre, raggi e movimento

| Stile Figma | CSS |
|---|---|
| Elevazione/Card riposo | `box-shadow: 0 2px 6px rgba(35,31,32,.08), 0 8px 24px rgba(35,31,32,.10);` |
| Elevazione/Card hover | `transform: translateY(-2px); box-shadow: 0 4px 10px rgba(35,31,32,.10), 0 16px 36px rgba(35,31,32,.16);` |
| Elevazione/Card premuto | `box-shadow: 0 1px 4px rgba(35,31,32,.12);` + barra gialla |

| Raggio | px | rem | Dove |
|---|---|---|---|
| radius/none | 0 | 0 | card, moduli, torna su |
| bottoni e campi | 8 | 0.5 | `.testata-bottone`, `.campo-ricerca` |
| voci menu | 4 | 0.25 | `.testata-voci a` |

**Movimento**: curva `var(--moi-curva)` = `cubic-bezier(0.66, 0, 0.34, 1)`, durate 200–600 ms.
Con `prefers-reduced-motion` o il bottone *Ferma movimento* JS mette `.movimento-fermo` su `<html>` e tutte le animazioni si spengono (l'unico `!important` del tema).

### Light e dark mode (attivo dal 2 dic 2026)

Il sito ha due temi, **chiaro** e **scuro** ("Dark bordeaux", Figma pagina *03d · F7 · responsive light-dark*).
- **Chi sceglie:** al primo accesso il tema del sistema (`prefers-color-scheme`); poi il bottone sole/luna nell'header (`.testata-tema`, `aria-pressed`), che salva la scelta in `localStorage` (`moi-tema`).
- **Come funziona:** `header.php` mette `data-tema="chiaro|scuro"` su `<html>` prima del disegno (niente lampo bianco). In `css/custom.css` il blocco `html[data-tema="scuro"]` cambia solo i valori delle variabili `--moi-*`, mai le regole dei componenti: il fondo (`--moi-bianco`) diventa bordeaux, il testo (`--moi-bordeaux`, `--moi-inchiostro`) diventa `#f9f1f2`.
- **Sezioni invertite** (footer, fasce a moduli, intestazioni di pagina, aperture e bande dei team): nel tema scuro restano scure, fondo `#3d0d10` e testo chiaro.
- **Su arancio e giallo** (hover, premuto) il testo resta sempre il bordeaux vero `#561317`.
- **Apertura (splash):** segue il tema del sito; `?apertura=1&scuro` o `&chiaro` la forzano per le prove.

| Ruolo | Chiaro | Scuro | Contrasto (scuro) |
|---|---|---|---|
| Sfondo pagina (`--moi-bianco`) | `#fff` | `#561317` bordeaux | — |
| Testo, bordi, anello focus (`--moi-bordeaux`, `--moi-inchiostro`) | `#561317` · `#231f20` | `#f9f1f2` | 12.6 : 1 |
| Testo secondario (`--moi-inchiostro-60`) | `#6b5e62` | `#e3cdd0` | 9.3 : 1 |
| Sezioni in evidenza (`--moi-sabbia`) e sezioni invertite | `#dbcdc9` · bordeaux | `#3d0d10` | 15 : 1 col testo chiaro |
| Linee (`--moi-grigio-chiaro`) | `#eaeaea` | `#f9f1f2` al 24% | — |
| Arancio, giallo, colori dei temi e dei team | uguali nei due modi (testo bordeaux vero sopra: 5.3 : 1 su arancio) | | |

#### Piani nel tema scuro (2 dic 2026)

Sul bordeaux le cose stanno su tre piani, come in un'interfaccia scura: più un elemento è in primo piano, più è chiaro.

| Piano | Colore | Dove | Testo chiaro sopra |
|---|---|---|---|
| Incavo | `#3d0d10` | copertine delle card ancora vuote, sezioni invertite | 15 : 1 |
| Fondo pagina | `#561317` | la pagina | 12.6 : 1 |
| Superficie | `#6b1f24` | card dei racconti e dei temi, pannello Filtri, segnaposto (`--moi-grigio-chiaro`) | 10.2 : 1 |

- **Card:** superficie + filo chiaro al 14% + ombra nera (`0 8px 24px` al 35%): il bordo si vede anche senza ombra.
- **Foto:** filo chiaro al 16% sul bordo, così foto chiare e scure si staccano allo stesso modo dal fondo.
- **Su giallo e arancio** (voce attiva del menu, hover, premuto, chip scelto) il testo torna bordeaux vero `#561317`: 7.8 : 1 su giallo, 5.3 : 1 su arancio. Il chiaro su giallo sarebbe 1.7 : 1.
- **Visore a schermo intero e video:** fondo inchiostro `#231f20` in tutti e due i temi.

#### Pagina articolo · layout F4 A1 (2 dic 2026)

`single-workshop.php` segue il frame Figma **F4 · Articolo solo testo A1 (chiaro e scuro)**, dall'alto:

1. **Apertura** (`.articolo-apertura`, alta il 70% dello schermo sul telefono): in alto il **campo di moduli del tema** (`img/campo-tema-01.svg` … `-10.svg`, 1296 × 288, una finestra alta 240px sul telefono e 288px da tablet), in basso occhiello (simbolo 20px, TEMA · CODICE), titolo 32/40 → 40/48 → 56/64, sottotitolo, firma 13/24 grassetto «Docenti · Tipo · Date · Luogo».
2. **Corpo** in colonna 680px, 20px tra i blocchi: «LETTURA N MIN» (12/16 maiuscolo), testo 16/24 → 18/28 → 20/32, citazione 24/32 rientrata di 32px, **fascia di moduli** alta 48px, **foto 16:9** (la copertina) con didascalia e crediti 12/16, slider, video, chi insegna.
3. **Suggeriti** (20/32): tre card dello stesso tema (due su telefono e tablet).

I campi di moduli sono generati dal componente Figma «3 Organismi/Header tema/05 Storie da inventare» (stesse 584 posizioni), con il simbolo del tema al posto del modulo 05. Le schede «Come vuoi leggerlo?» e «Solo immagini» sono state tolte: A1 non le prevede e lo slider mostra già tutte le foto.

#### Slider delle foto · pellicola (`.articolo-slider`, 2 dic 2026)

- **Tutte le foto alla stessa altezza, ognuna larga quanto le sue proporzioni**: la cornice ha la forma esatta della foto, quindi **niente bande** ai lati delle verticali e **niente ritagli**. Orizzontali e verticali stanno insieme come fotogrammi di una pellicola.
- Il template scrive le proporzioni: `--rapporto` su ogni foto, `--rapporto-max` (la più larga), `--primo` e `--ultimo` (per centrare anche la prima e l'ultima). Lo slider è un contenitore (`container-type: inline-size`).
- Altezza: telefono `min((100cqw − 48px) / rapporto-max, 70svh)`, a tutta larghezza dello schermo; tablet `(100cqw − 160px) / rapporto-max`, al massimo 480px; desktop dentro gli 880px, al massimo 560px. La foto più larga lascia 24px (telefono) o 80px per parte, dove si vedono le vicine.
- `scroll-snap` **al centro**: la foto attuale è sempre al centro; JS sceglie come attuale quella col centro più vicino al centro della pista.
- Comandi: frecce quadrate 44px come i bottoni dell'header, contatore `03 / 12` (`aria-live`), una fila di **moduli** quadrati, uno per foto: quello attivo è giallo con bordo bordeaux e più grande.
- Non parte mai da solo; frecce della tastiera quando il focus è dentro; clic sulla foto → visore a schermo intero. Senza JavaScript i comandi restano nascosti e la fila scorre lo stesso.
- In Figma: componente «Organismo · Slider pellicola (foto articolo)» (pagina 03b, accanto ai frame A1), con un'istanza in A1 chiaro e scuro dopo la foto 16:9.

#### Copertine (2 dic 2026)

- Le copertine sono **foto orizzontali** scelte per composizione e chiarezza: soggetto al centro, gesto del workshop leggibile, niente volti tagliati, niente scritte o loghi in primo piano.
- La card mostra la copertina sempre in **4:3** (`.card-racconto-immagine { aspect-ratio: 4 / 3 }`, come «Immagine 4:3» in Figma): una foto 3:2 perde solo un po' ai lati, a qualunque larghezza della colonna. Prima l'altezza fissa di 240px la tagliava quasi a quadrato nelle colonne strette.
- Nell'articolo la stessa copertina è la foto 16:9. Un workshop con sole foto verticali (19) ha una copertina ritagliata a mano in 16:9 sul punto che conta (il disegno sullo sketchbook).

### Stati dei simboli dei temi

| Stato | Aspetto | File e CSS |
|---|---|---|
| Riposo | colori del tema | `img/tema-NN.svg` · `.simbolo-riposo` |
| Hover e tastiera | si rimpicciolisce al 70% mentre ruota di un quarto, 0.4s, `var(--moi-curva)`; togliendo il mouse torna grande | `transform: scale(0.7) rotate(90deg)` |
| Premuto | fondo giallo; forma principale bordeaux, forme secondarie rosa `#F182B3`; il quadrato di fondo sparisce (09: il quadratino centrale prende il colore del fondo) | `img/tema-NN-premuto.svg` · `.simbolo-premuto` (si vede con `:active`) |

Il rosa insieme al bordeaux si usa **solo** qui, nello stato premuto su giallo: il simbolo è decorativo (`alt=""`) e il nome del tema è sempre scritto accanto.

---

## 6. Componenti: dove stanno e come sono fatti

| Componente Figma | File | Classi principali | Misure chiave |
|---|---|---|---|
<<<<<<< Updated upstream
| 3 Organismi/Header/Desktop · /Mobile | `header.php` | `.testata` `.testata-barra` `.testata-logo` `.testata-voci` `.testata-lingue` `.testata-bottone` | barra 60px (3.75rem) → 72px (4.5rem) da 1200; lati 16 → 32 → 48px; bottoni 44px (2.75rem) |
| 3 Organismi/Navigazione/Menu desktop · 1 Atomi/Navigazione/Voce di menu | `header.php` | `.testata-menu` `.testata-voci` | voce alta 40px (2.5rem), padding 8/12px, gap 16px; hover e focus: **scia arancio** che passa da una voce all’altra (`.testata-voci-scia`, bordo davanti 220 ms, coda 380 ms + 40 ms: si allunga e si ricompatta), con una pagina attuale la scia **parte dal suo giallo** e all’uscita torna lì ridiventando gialla (un solo blocco colorato alla volta, classi `.testata-voci-in-viaggio`, `-scia-ritorno`); senza pagina attuale si apre di lato dal bordo da cui arriva il mouse e si richiude verso il lato da cui esce (`scaleX`, `--scia-origine`); **mai movimento dal basso, solo laterale**; premuto giallo; attuale e voce cliccata: **blocco giallo che si riempie da sinistra** (`::before`, `scaleX` 0 → 1, origine sinistra, 300 ms), niente riga; con `.movimento-fermo` solo il cambio di colore |
| 3 Organismi/Navigazione/Menu mobile aperto | `header.php` + `js/custom.js` | `.menu-mobile` `.menu-mobile-velo` `.menu-mobile-chiudi` `.menu-mobile-voci` `.menu-mobile-lingue` | voce 56px (3.5rem), rientro 24px; attuale: barra 4px |
| 2 Molecole/Campo di ricerca | `header.php` + `js/custom.js` | `.testata-ricerca` `.campo-ricerca` `.campo-ricerca-testo` `.campo-ricerca-invia` | si apre **allungandosi dalla lente** verso sinistra (0,3 s, curva del brand): il menu resta visibile e al massimo si sposta un po'. Larga 360px (22,5rem) sul tablet e 400px (25rem) su desktop; sul telefono scende sotto l'header a tutta larghezza; campo e bottone 44px (2,75rem); focus 3px staccato di 2px; etichetta `visually-hidden` |
| 3 Organismi/Footer | `footer.php` | `.piede` `.piede-fascia` `.piede-colonne` `.piede-titolo` `.piede-elenco` `.piede-ferma` `.piede-legale` | fascia 72px (4.5rem); padding 40/16 → 48/32 → 48/64px |
| 3 Organismi/Evidenza/Copertina | `page-templates/template-home.php` | `.home-copertina` `.home-copertina-titolo` `.home-copertina-workshop` | da 768px poster in scala: `--u: calc(100cqw / 834)` (tablet), `/ 1440` (desktop) |
| 2 Molecole/Card/Giorno | `template-home.php` | `.card-giorno` `.card-giorno-pattern` `.card-giorno-nome` `.card-giorno-data` `.card-giorno-vai` | alta 288px (18rem), padding 24px |
| 2 Molecole/Card/Workshop | `template-home.php`, `snippets/card-workshop.php` | `.card-racconto` `.card-racconto-immagine` `.card-racconto-barra` `.card-racconto-titolo` `.card-racconto-docenti` `.card-racconto-simbolo` | immagine 240px (15rem), barra 96px (6rem), bordo 1px; sotto il titolo **solo i docenti** (2 o più: separati da virgola, una riga con i puntini) |
| 1 Atomi/Etichetta tema (tessera) | `template-home.php` | `.card-tema` `.card-tema-simbolo` `.card-tema-nome` | simbolo 32px (2rem); mobile nome accanto, tablet su 2 righe, desktop 18px (1.125rem) con il nome **centrato in altezza sul quadratino** (`align-items: center` + `text-box: trim-both cap alphabetic`: si centra il corpo delle maiuscole); hover: simbolo al 70% mentre ruota di un quarto; premuto: fondo giallo |
| 1 Atomi/Simbolo tema | `template-home.php` | `.simbolo-riposo` `.simbolo-premuto` | 96px (6rem) nella card, 32px (2rem) nella tessera; 3 stati |
| 1 Atomi/Navigazione/Torna su | `template-home.php` + `js/custom.js` | `.torna-su` `.torna-su-visibile` `.torna-su-parte` | 48px (3rem), fisso a 32px dal fondo, 16px dal lato |
| 1 Atomi/Puntatore | `css/custom.css` GENERALE | — | `img/cursore.svg` (12 12), `img/cursore-link.svg` (16 16), solo `pointer: fine` |
=======
| 3 Organismi/Header/Desktop · /Mobile | `header.php`, `template-parts/testata/` | `.testata` `.testata-barra` `.testata-logo` `.testata-voci` `.testata-lingue` `.testata-bottone` `.testata-modo` | barra 60px (3.75rem) → 72px (4.5rem) da 1200; lati 16 → 32 → 48px; bottoni 44px (2.75rem); a destra: lente, luna/sole (modo scuro, `aria-pressed`, icone `luna` e `sole` di **Loveth**), lingue (Menu sul telefono) |
| 3 Organismi/Navigazione/Menu desktop · 1 Atomi/Navigazione/Voce di menu | `template-parts/testata/menu.php` + `js/moi.js` | `.testata-menu` `.testata-voci` | voce alta 40px (2.5rem), padding 8/12px, gap 16px; hover e focus: una sola scia arancio che viaggia tra le voci, il bordo davanti in 220 ms e la coda in 380 ms (`--moi-scia-*`); attuale e voce cliccata: blocco giallo che si riempie da sinistra (300 ms); la scia parte dal giallo della pagina attuale e ci torna. Movimento di Loveth |
| 3 Organismi/Navigazione/Menu mobile aperto | `template-parts/testata/menu-mobile.php` + `js/moi.js` | `.menu-mobile` (offcanvas di Bootstrap) `.bottone-chiudi` `.menu-mobile-voci` `.menu-mobile-lingue` | voce 56px (3.5rem), rientro 24px; attuale: barra 4px |
| 2 Molecole/Campo di ricerca · suggerimenti, di **Loveth** | `template-parts/testata/cerca.php` + `js/moi.js` (punto 2) + `inc/suggerimenti.php` (solo chi insegna) | `.cerca` (modal di Bootstrap) `.cerca-riga` `.campo-ricerca` `.campo-ricerca-testo` `.campo-ricerca-invia` `.cerca-chiudi` · `.cerca-suggerimenti` `.cerca-stato` `.cerca-elenco` `.cerca-voce` `.cerca-voce-titolo` `.cerca-voce-dettagli` `.cerca-tutti` | la lente apre una barra alta quanto la barra del sito (60 → 72px) che scende sopra di lei, con il velo dietro; campo e bottone 44px, bordo 2px, raggio 8px, larghi al massimo come la colonna stretta. Dopo 2 lettere (pausa 220ms) sotto compaiono fino a 6 racconti da `/wp-json/moi/v1/suggerimenti?cerca=&lang=`, la stessa ricerca dell'elenco (prima quelli con la parola nel titolo): simbolo del tema 24px, titolo su una riga, "docente · tema"; in fondo "Vedi tutti i risultati · N" (porta a `/workshop/?cerca=`). Campo `role="combobox"`, elenco `role="listbox"`: frecce su e giù per scegliere (arancio), Invio apre, il primo Esc chiude l'elenco, il secondo la barra; il numero si legge in una riga `aria-live`. Senza JS niente elenco: "Cerca" porta all'elenco dei racconti |
| 3 Organismi/Footer | `footer.php`, `template-parts/piede/` + `js/moi.js` | `.piede` `.fascia-moduli` `.piede-colonne` `.piede-colonna` `.piede-titolo` `.piede-elenco` `.piede-ferma` `.piede-lingue` `.piede-legale` `.piede-legali` `.piede-su` | fascia 72px (4.5rem), un'immagine per il telefono e una da 768px; padding 40/16 → 48/32 → 48/64px; sul telefono ogni riga è alta 44px (2.75rem); "Ferma movimento" premuto (`aria-pressed`): giallo e sottolineato; anello della tastiera bianco |
| 3 Organismi/Evidenza/Copertina | `template-parts/home/copertina.php`, `css/home.css` | `.home-copertina` `.home-copertina-titolo` `.home-copertina-lettering` `.home-copertina-workshop` `.home-copertina-periodo` `.home-copertina-campo` | telefono: alta almeno 440px (27.5rem), testi in una colonna di 300px, fascia di moduli in fondo; il campo è un SVG dal Figma ("Campo poster", 615 moduli; `img/pattern/copertina-campo.svg`, `-tablet.svg`, `-mobile.svg`) e respira (`js/campo.js`, `data-campo="copertina"`); da 768px poster in scala: `--u: calc(100cqw / 834)` (tablet), `/ 1440` (da 1024px); il titolo è `img/titolo-moi-2026.svg` usato come maschera sul colore del testo, così segue chiaro e scuro; le date arrivano da `moi_periodo()` |
| 2 Molecole/Card/Giorno, design di **Loveth** | `template-parts/card/giorno.php`, in fila in `template-parts/home/giorni.php` (titolo "Giorno per giorno" visibile) | `.card-giorno` `.card-giorno-1…5` `.card-giorno-oggi` `.card-giorno-pattern` `.card-giorno-moduli` `.card-giorno-etichetta` `.card-giorno-titolo` `.card-giorno-nome` `.card-giorno-data` `.card-giorno-vai` `.card-giorno-freccia` · la fila: `.home-giorni-lista` `.home-giorni-voce` | rosa tenue (`--moi-giorno-sfondo`), angoli 8px, alta 288px (`--moi-card-giorno-altezza`), padding 24px; telefono e tablet: larga 248px (`--moi-card-giorno-larghezza`), la fila scorre in orizzontale senza barra e si aggancia (scroll-snap); da 1200px cinque colonne uguali. Un solo H3: nome 36/44 extra grassetto e data per esteso 18/24 ("30 novembre", da `moi_giorni()`); in fondo l'etichetta "32 racconti →" (32px, i racconti del giorno nella lingua della pagina, dall'indice di `inc/archivio.php`); un giorno senza racconti non è un link e non ha l'etichetta. Dietro, il pattern `img/pattern/giorno-1…5.svg` stampato nella pagina (id con il numero del giorno), nella metà bassa: i moduli prendono il colore del giorno (`--moi-giorno-1…5`: bordeaux, corallo, salmone scuro, arancio, giallo) e una trasparenza. **Oggi** (la `data` di `moi_giorni()` uguale a quella del sito): etichetta "Oggi" in alto a destra con un pallino che pulsa, `aria-current="date"`, la card si inverte (bordeaux; nel modo scuro corallo con testo bordeaux profondo). Modo scuro: card `#6b1f24` con filo chiaro e ombra, moduli più presenti, il lunedì chiaro. Hover e Tab: nome sottolineato, freccia avanti di 4px, pattern giù di 8px (`--moi-discesa-pattern`); premuto giallo; con il movimento fermo niente movimento e il pallino non pulsa. Colori in `css/token.css` ("La card di un giorno nella Home") |
| 2 Molecole/Card/Workshop | `template-parts/card/racconto.php`: una sola card per Home (`template-parts/home/racconti.php`), elenco (`snippets/card-workshop.php`) e Suggeriti (`template-parts/articolo/suggeriti.php`) | `.card-racconto` `.card-racconto-barra` `.card-racconto-testi` `.card-racconto-titolo` `.card-racconto-docenti` · dentro: `.immagine` e `.simbolo-tema` | immagine 240px (15rem), barra 96px (6rem), senza bordo (la stacca l'ombra); titolo al massimo 2 righe, sotto **solo il docente** su una riga (nell'elenco dei racconti anche le date, "Diego Terna · 30 nov – 1 dic"); hover: sale di 2px e l'ombra si allarga (0.2s), il simbolo fa il movimento di Giada e Aldin (vedi "Stati dei simboli dei temi"); premuto: barra gialla. Gli stessi stati (titolo su due righe, docente su una, salita, anello, barra gialla, simbolo premuto) li avevano disegnati in CSS anche **Esmeralda, Giorgia e Nicolò** nei loro rami; opzioni: `docenti` (false nei Suggeriti), `date` (true nell'elenco), `titolo` (`h2` oppure `h3`) |
| 1 Atomi/Media/Foto e segnaposto | `template-parts/componenti/immagine.php`, usato da `template-parts/card/racconto.php` e `single-workshop.php` | `.immagine` `.immagine-card` `.immagine-16-9` | il riquadro c'è sempre: grigio (`--moi-segnaposto`) se l'immagine manca o mentre carica; card 240px (`--moi-card-immagine`), articolo 16:9; l'immagine lo riempie ritagliata al centro |
| 1 Atomi/Etichetta tema (tessera) | `template-parts/card/tema.php`, in griglia in `template-parts/componenti/griglia-temi.php` (Home e "Il progetto") | `.card-tema` `.card-tema-nome` · dentro: `.simbolo-tema-piccolo` | simbolo 32px (2rem); telefono (2 per riga) e tablet (5 per riga): simbolo sopra, nome sotto 16/24, tessera alta almeno 140px (`--moi-tessera-altezza`); desktop (5 per riga): simbolo accanto, nome 18/24, tutte le tessere alte uguali, almeno 96px (`--moi-tessera-altezza-riga`: un nome su due righe ci sta); hover e Tab: nome sottolineato e il movimento del simbolo di **Giada e Aldin** (metà, un quarto di giro, colori premuti); premuto: fondo giallo; link alla pagina del tema (`moi_link_tema()`, `/temi/mondi-possibili/`). Una forma sola: la vecchia forma a riga delle pagine dei temi non c'è più |
| 1 Atomi/Simbolo tema | `template-parts/componenti/simbolo-tema.php` | `.simbolo-tema` `.simbolo-tema-grande` `.simbolo-tema-piccolo` `.simbolo-tema-minimo` `.simbolo-riposo` `.simbolo-premuto` | 96px (6rem) nella card, 32px (2rem) nella tessera, 24px (20px sul telefono) nell'occhiello dell'articolo; 3 stati |
| 1 Atomi/Navigazione/Torna su | `template-parts/componenti/torna-su.php` + `js/moi.js` (per ora chiamato solo da `front-page.php`) | `.torna-su` `.torna-su-freccia` `.torna-su-visibile` `.torna-su-parte` | 48px (`--moi-casella`), fisso a 32px dal fondo, 16px dal lato (32px da 768px); compare dopo uno schermo di scorrimento e sparisce quando arriva il footer; hover arancio, premuto giallo, freccia bordeaux; i quadratini salgono di 3px uno dopo l'altro (25 ms), al clic volano via di 32px |
| Pagina · Ricerca (elenco dei racconti) | `archive-workshop.php`, `template-parts/archivio/`, `css/archivio.css`, `js/archivio.js`, `inc/archivio.php` | `.archivio` `.archivio-corpo` `.archivio-pannello` `.archivio-risultati` `.archivio-testa` `.archivio-titolo` `.archivio-contatore` `.ordina` `.archivio-barra` `.archivio-elenco` `.archivio-griglia` `.archivio-vuoto` | la pagina comincia subito sotto la barra in alto (niente fascia di moduli); desktop: colonna dei filtri 456px (`--moi-pannello-larghezza`), grigia fino in fondo, risultati con padding 32/48px; titolo 32/40, contatore 4px sotto, griglia 24px sotto; card larghe almeno 260px (`--moi-card-minima`): 3 colonne da 280px con i filtri, 4 da 318px senza, 2 sul tablet, 1 sul telefono; il contatore ha `role="status"`; "Ordina" è un `<select>` vero senza il suo aspetto di sistema |
| 3 Organismi/Filtri/Pannello (colonna e foglio) | `template-parts/archivio/filtri.php`, `filtro-gruppo.php` | `.filtri` (`offcanvas-xl offcanvas-bottom` di Bootstrap) `.filtri-modulo` `.filtri-maniglia` `.filtri-testa` `.filtri-titolo` `.filtri-corpo` `.filtri-cerca` `.filtri-cerca-etichetta` `.filtri-cerca-riga` `.filtri-azioni` · `.filtro-gruppo` `.filtro-gruppo-bottone` `.filtro-gruppo-titolo` `.filtro-gruppo-nome` `.filtro-gruppo-sotto` `.filtro-gruppo-azione` `.filtro-gruppo-segno` `.filtro-voci` | aspetto e comportamento dal pannello di Loveth (ramo `loveth-redaelli`), sul nostro motore (più voci per gruppo, elenco che si aggiorna da solo, foglio sul telefono). Un solo codice, due comportamenti. Sotto 1200px: foglio dal basso che lascia 144px di pagina (`--moi-foglio-margine`), angoli 16px, maniglia 40 x 4px (decorativa), fondo grigio, "Filtri (2)" 20/24 e "Chiudi", in fondo "Azzera" e "Mostra N racconti" (48px); Esc chiude, il Tab resta dentro, alla chiusura la tastiera torna su "Filtri". Da 1200px: colonna grigia (`--moi-pannello-sfondo`) con ombra, "Filtri" 24/32 e "Nascondi filtri ←"; il pannello resta fermo sotto la barra mentre scorrono le card (sticky, padding 32px) e, se è più alto dello schermo, scorre dentro di sé. Ovunque: "Cerca nei racconti" (etichetta visibile) con campo e bottone "Cerca" (componente Campo di ricerca). Gruppi Giorno, Tema, Area, Docente (collapse di Bootstrap), ognuno un riquadro col fondo della pagina sul grigio, angoli 8px, 8px tra uno e l'altro; nome 20/28 extra grassetto (`--moi-tipo-titolo-gruppo`), a destra "Mostra"/"Chiudi" con il cerchio +/– (si riempie col mouse); sotto il nome, da chiuso, le voci scelte ("30 nov, 1 dic") o che cosa c'è dentro ("10 aree"); aperti i gruppi con una voce scelta, se non ce n'è nessuna solo il primo |
| 2 Molecole/Barra filtri · 1 Atomi/Interruttore filtri | `template-parts/archivio/barra.php`, `filtri-attivi.php` | `.archivio-barra` `.interruttore` `.archivio-apri` `.filtri-nascondi` `.interruttore-numero` `.filtri-attivi` `.filtri-attivi-lista` `.filtri-attivi-azzera` | interruttore 44px, raggio 8px, testo 14/20, icona 20px (`img/icone/filtri.svg`), `aria-expanded` e `aria-controls`; il numero (pillola 12/16) dice quanti filtri sono attivi. Telefono e tablet: la barra resta sotto la testata mentre si scorre (sticky) e scorre in orizzontale. Desktop: si vede solo con i filtri nascosti (`html.filtri-chiusi`, ricordato nel browser con `moi-filtri`), con i filtri attivi accanto e "Azzera tutto" |
| 1 Atomi/Chip filtro | `css/componenti.css`, punto 10 | `.chip` `.chip-nome` `.chip-numero` `.chip-scelto` · `<input class="btn-check">` + `<label class="chip">` | alto 44px, pillola, bordo 1px, 14/20 grassetto, numero non in grassetto; bianco con testo bordeaux nei due modi; scelto: bordeaux con testo bianco e la "x" (modo scuro: giallo con testo bordeaux); hover arancio, premuto giallo; il numero dice quanti racconti restano con gli ALTRI filtri attivi |
| 1 Atomi/Bottone pieno e vuoto · link d'azione | `css/componenti.css`, punti 11 e 12 | `.bottone` `.bottone-pieno` `.bottone-vuoto` `.link-azione` | bottoni 48px (`--moi-casella`), raggio 8px, 16/24 grassetto, bordo 2px; pieno: inchiostro con testo bianco (modo scuro: sabbia con testo inchiostro); link d'azione ("Comprimi –", "Chiudi", "Azzera tutto"): 14/20 grassetto sottolineato |
| 2 Molecole/Pattern fascia poster | `template-parts/componenti/fascia.php` | `.fascia-moduli` | 72px (`--moi-fascia-altezza`); i moduli respirano (`js/campo.js`, `data-campo="fascia"`); `img/pattern/fascia-moduli-mobile.svg` e, da 768px, `fascia-moduli.svg`; in cima al footer e sotto la testata nell'elenco dei racconti |
| Pagina · Articolo | `single-workshop.php` (solo l'ossatura), `template-parts/articolo/`, `css/articolo.css` | `.articolo` `.tema-01` ... `.tema-10` `.articolo-contenitore` `.articolo-corpo` `.articolo-colonna` | contenuto largo al massimo 1296px (`--moi-pagina-larghezza`), margini 16/32/64px come il resto del sito (72px a 1440); sul desktop griglia di Bootstrap: racconto sulle colonne 2-7 (`col-xl-6 offset-xl-1`), Suggeriti sulle 9-12; su telefono e tablet una colonna sola, righe di 640px al massimo (`--moi-colonna-lettura`); la classe `tema-NN` su `main` porta il colore del tema |
| Articolo · Apertura | `template-parts/articolo/apertura.php` | `.articolo-apertura` `.apertura-dentro` `.apertura-fascia` `.apertura-testi` `.apertura-occhiello` `.apertura-titolo` `.apertura-sottotitolo` `.apertura-metadati` | alta almeno 70svh, fascia in alto e testi in fondo; la fascia va da un bordo all'altro della finestra (fuori da `.articolo-contenitore`), i testi restano nella colonna; filetto di 8px (`--moi-filetto`) del colore del tema; fascia `img/pattern/apertura-NN.svg` (54 colonne per 12 righe): sul telefono se ne vedono 15 per 10, sul tablet 32 per 12, sul desktop tutta, mai un modulo tagliato a metà; occhiello "tema · codice" con il simbolo; metadati: una riga con i puntini su telefono e tablet, in fila a 24px sul desktop; decorativa (`aria-hidden`); i moduli respirano (`js/campo.js`, `data-campo="apertura"`) |
| Articolo · Corpo | `template-parts/articolo/corpo.php` | `.articolo-lettura` `.articolo-testo` `.articolo-vuoto` | "Lettura 6 min · 1300 battute" (le battute da tablet in su); dall'editor: citazione = `blockquote` (rientro 32px sul telefono, un sesto della colonna da tablet), pausa = `hr` (fascia `img/pattern/pausa.svg`, 48px), foto con didascalia 14/20; se il racconto non c'è ancora, una frase in grigio. Il testo è diviso in blocchi da `moi_impaginazione_racconto()` (`inc/tag-template.php`, punto 8; un titoletto resta col blocco dopo) e le foto della galleria entrano tra i blocchi: prima i primi 2 blocchi (3 se sono almeno 6), poi la coppia, il mezzo, la pellicola, l'ultimo blocco |
| Articolo · Coppia di foto, di **Loveth** | `template-parts/articolo/coppia.php` | `.articolo-coppia` `.articolo-coppia-foto` `.articolo-coppia-immagine` | le prime due foto della galleria affiancate dentro il racconto, anche sul telefono (8px tra loro, 16px da tablet), foto intere; c'è solo se la galleria ha almeno `MOI_COPPIA_FOTO_MINIME` foto (4) e il racconto almeno `MOI_COPPIA_BLOCCHI_MINIMI` blocchi (5): allora quelle due foto escono dalla pellicola |
| Articolo · Pellicola, di **Loveth** | `template-parts/articolo/pellicola.php`, `js/articolo.js` (solo nei workshop con la galleria) | `.pellicola` `.pellicola-testa` `.pellicola-pista` `.pellicola-voce` `.pellicola-foto` `.pellicola-comandi` `.pellicola-passo` `.pellicola-conta` `.pellicola-adesso` `.pellicola-moduli` `.pellicola-modulo` `.pellicola-nota` | testa "DAL WORKSHOP · 6 FOTO" con un modulo giallo; foto tutte alte uguali (la più larga lascia 24px per vedere la prossima, al massimo 380px e 55svh), ognuna con le sue proporzioni, niente ritagli; la foto attuale sul bordo sinistro del testo (scroll-snap); frecce 44px (arancio hover, giallo premuto), contatore "03 / 12" (`aria-live`), un modulo per foto (giallo 16px quello attuale); frecce della tastiera; non parte da sola; senza JS la fila scorre col dito e i comandi restano nascosti; "Ferma movimento" toglie lo scorrimento morbido |
| Articolo · Visore, di **Loveth** | in fondo a `template-parts/articolo/pellicola.php`, `js/articolo.js` | `.visore` `.visore-figura` `.visore-immagine` `.visore-didascalia` `.visore-comandi` `.visore-bottone` `.visore-chiudi` | `<dialog>` a schermo intero, scuro nei due modi; si apre col clic su una foto della pellicola (senza JS il link apre il file); "3 / 6" e la didascalia; Precedente, Successiva, Chiudi, frecce e Esc; alla chiusura il focus torna alla foto |
| Articolo · Scheda | `template-parts/articolo/scheda.php` | `.articolo-scheda` `.articolo-foto` `.articolo-video` `.scheda-etichetta` `.scheda-docente` `.scheda-docente-nome` `.scheda-docente-bio` `.scheda-riga` `.scheda-voci` `.scheda-tutti` | non è nel mockup "solo testo": copertina 16:9 (grigia se manca), video, docenti, dove e quando, tema e aree come chip (il tema porta alla sua pagina, un'area all'elenco filtrato), redazione, "Tutti i racconti"; le etichette sono `h2` |
| Articolo · Suggeriti | `template-parts/articolo/suggeriti.php`, `moi_suggeriti()` in `inc/tag-template.php` | `.suggeriti` `.suggeriti-titolo` | due card racconto senza docenti, prima quelle dello stesso tema; telefono: in fondo, una sotto l'altra; tablet: affiancate; desktop: colonna di destra, ferma a 24px dalla testata (`position: sticky`) se la finestra è alta almeno 860px |
| Pagina · Tema (una per tema, e la pagina "Temi") | `page-templates/template-tema.php` (template "MOI Tema", solo l'ossatura), `template-parts/tema/` (`apertura`, `racconti`, `altri`), `css/tema.css`, `js/tema.js`; pagine create da `setup/pagine-dei-temi.php` | `.tema-pagina` `.tema-01` ... `.tema-10` / `.tema-indice` `.tema-contenitore` `.tema-sezione` `.tema-sezione-titolo` `.tema-sezione-intro` · apertura: `.tema-apertura` `.tema-occhiello` `.tema-titolo` `.tema-testo` `.tema-campo` `.tema-casella-n/-s/-p` · workshop: `.tema-racconti` `.tema-lingue` `.lingua-quadratini` `.tema-griglia` · `.tema-altri` (la griglia dei temi) | design "Tema 07 · Nuove nature · Desktop 1440" (non è nel Figma). Apertura su fondo pagina: occhiello "Tema 07 · 4 workshop", nome del tema, testo dall'editor; a destra (sotto, fino a 1200px) il campo di moduli 6 × 4 da 64px con 8px tra le caselle (`--moi-campo-casella`, `--moi-campo-spazio`): `n` simbolo intero, `s` due terzi, `p` simbolo premuto su giallo, stesso disegno per tutti i temi; le caselle respirano (`--campo-scala` da 0.35 a 1) e ogni tanto passano per un attimo da riposo a premuto (`js/campo.js`, `data-campo="tema"`); nella pagina "Temi" i simboli girano da 1 a 10. Workshop su `--moi-tema-elenco-sfondo` (rosa appena accennato; scuro: bordeaux più scuro): chip delle lingue (la lingua dal codice ITA/ENG), un quadratino di 12px per workshop (`--moi-lingua-it` arancio, `--moi-lingua-en` verde acqua, "Tutti" del colore del chip), card racconto senza docenti, 1/2/4 per riga; i chip sono link `?lingua=en` e funzionano senza JavaScript. In fondo "Gli altri 9 temi" (nella pagina "Temi": "I 10 temi") con la griglia dei temi, la stessa della Home, senza il tema della pagina. Dal design restano diversi, come nel resto del sito: voce attuale del menu, footer, chip scelto bordeaux, copertina della card alta 240px invece di 4:3 |
| Pagina · Splash (apertura della Home, prototipo approvato del Team Web) | `template-parts/splash/splash.php` (chiamato da `front-page.php`), `css/splash.css`, `js/splash.js` + `js/vendor/three.*.min.js` (three.js 0.172.0, l'unica libreria del tema), `inc/splash.php` (solo chi insegna) | `.splash` `.splash-tela` `.splash-sfumatura` `.splash-caricamento` `.splash-griglia` `.splash-barra` `.splash-percentuale` `.splash-annuncio` `.splash-entra` · stati: `.splash-esce` `.splash-ferma` `.splash-caricamento-lento` `.splash-caricamento-finito` `.splash-accesa` · su `<html>`: `.splash-in-arrivo` `.splash-aperta` | copre tutta la finestra, sopra ogni cosa (`--moi-livello-splash`); fondo `--moi-sfondo`, titolo `--moi-testo`: segue da sola il modo chiaro e scuro; solo alla prima visita (il browser ricorda `moi-splash`), `?splash=1` la fa rivedere; si entra scorrendo, con un clic, con Invio o Esc; uscita in dissolvenza `--moi-durata-lunga` su `--moi-curva`; caricamento: griglia 5 × 5 di moduli (`--moi-splash-cella`), visibile solo se la rete è lenta, barra larga `--moi-splash-barra` con il movimento fermo; se un file manca o la stanza non parte, la Home si apre lo stesso |
| Griglia dei temi, di **Giada e Aldin** (Home "Esplora per tema", "Il progetto" "Dieci temi", in fondo alle pagine dei temi) | `template-parts/componenti/griglia-temi.php`, chiamato da `template-parts/home/temi.php`, `page-templates/template-progetto.php` e `template-parts/tema/altri.php`; `css/componenti.css`, punto 15 | `.griglia-temi` `.griglia-temi-occhiello` `.griglia-temi-titolo` `.griglia-temi-intro` `.griglia-temi-lista` | sezione in evidenza (sabbia; scuro: inchiostro), spazi `--moi-sezione-spazio` e `--moi-margine`; 2 tessere per riga sul telefono, 5 da 768px; argomenti: `titolo`, `testo`, `occhiello`, `id`, `classe`, `escludi` (lo slug di un tema da non mostrare) |
| Apertura di una pagina ("Il progetto", "Archivio") | `template-parts/componenti/apertura-pagina.php`, `css/componenti.css`, punto 14 | `.apertura-pagina` `.apertura-pagina-occhiello` `.apertura-pagina-titolo` `.apertura-pagina-testo` `.apertura-pagina-pillole` `.pillola` `.apertura-pagina-lato` | fondo `--moi-apertura-sfondo` (bordeaux; scuro: inchiostro), occhiello giallo 12/16, titolo `--moi-tipo-titolo-pagina` (40/48, 48/56, 56/64) maiuscolo, frase `--moi-tipo-sommario`; pillole: bordo 1.5px, 14/20 grassetto, non sono link; da 1200px il disegno (`lato`) va a destra, largo 640px |
| 2 Molecole/Illustrazione/MOI in moduli (Loveth) | `template-parts/componenti/moi-moduli.php` | `.moi-moduli` | un SVG 640 × 220 con 44 moduli da 20px su una griglia di 26px (Cornice, Stella concava, Piastrelle di `img/moduli/`, interi); decorativo (`aria-hidden`); fermo: il movimento "modulo per modulo" del Figma è per il punto 10 |
| Pagina · Il progetto (Fantasia), design di **Loveth** "03 · Il progetto / Edizione" | `page-templates/template-progetto.php` (template "MOI Progetto"), `template-parts/progetto/` (`indice`, `idee`, `testo`, `racconti`), `css/progetto.css`, campi `acf-json/group_progetto.json`; pagine preparate da `setup/pagine-2026.php` | `.progetto` `.progetto-sezione` `.progetto-intestazione` `.progetto-occhiello` `.progetto-titolo` `.progetto-intro` · `.progetto-indice` · `.card-idea` · `.progetto-citazione` `.progetto-autori` `.progetto-riassunto` `.progetto-completo` · `.progetto-azioni` | apertura con pillole (`moi_periodo()`, NABA Milano, workshop pubblicati in italiano, `count( moi_temi() )`) e MOI in moduli; indice con ancore `#tema #testo #temi #racconti`; tre card idea verde acqua (`--moi-idea-sfondo`), 1 o 3 per riga; il testo su `--moi-tema-elenco-sfondo` con la frase (barra 6px, `--moi-tipo-citazione-breve`) e il testo completo in un `<details>` ("Leggi tutto il testo"); la griglia dei temi; chiusura su `--moi-tema-altri-sfondo`. I rosa del Figma sono diventati i fondi delle pagine dei temi. Ogni testo è un campo della pagina: vuoto, si vede quello di partenza (tradotto) |
| Pagina · Redazione, design e primo codice di **Loveth** "04 · Redazione" | `page-templates/template-redazione.php` (template "MOI Redazione"), `template-parts/redazione/` (`team`, `foto`, `metodo`, `contatti`), `css/redazione.css`; template messo da `setup/pagine-2026.php` | `.redazione` `.redazione-sezione` `.redazione-fascia` `.redazione-intestazione` `.redazione-titolo` `.redazione-intro` · `.redazione-team` · `.redazione-foto` `.redazione-foto-immagine` `.redazione-foto-didascalia` `.redazione-foto-vuota` · `.redazione-metodo` `.redazione-passi` `.redazione-passo-modulo` `.redazione-passo-titolo` `.redazione-passo-testo` · `.redazione-contenuto` `.redazione-social` | apertura della pagina con il campo di moduli (seme 3); le fasce si alternano: apertura bordeaux, "I team" sabbia (`--moi-redazione-fascia-sfondo`), "Come lavoriamo" bordeaux (i colori dell'apertura), "Contatti" sabbia; nel modo scuro inchiostro, bordeaux, inchiostro, bordeaux. Sei card team: 1, 2, 3 per riga. "La redazione al lavoro": l'immagine in evidenza della pagina, 16:9, con la didascalia della libreria media; senza foto la sezione non c'è (chi può modificare vede un riquadro tratteggiato "Solo per chi modifica"). Tre passi con il modulo 96px (`img/redazione/passo-*.svg`), 1 o 3 per riga. Contatti: il testo della pagina (vuoto: una frase di riserva) e i bottoni pieni dei social, presi dal menu "Footer · Seguici" (icona dall'indirizzo). La card di un team apre la sua finestra quando il team ha dei nomi (campi "Persone" e "Supervisione" della pagina "Redazione" italiana, `acf-json/group_redazione.json`, un nome per riga; la pagina inglese li prende da lì); senza nomi porta alla pagina del team quando esiste (figlia di Redazione, `team-copy`...): le pagine dei team del ramo di Loveth non sono ancora portate |
| 2 Molecole/Card/Team, di **Loveth** | `template-parts/card/team.php`, `css/redazione.css`, punto 2 | `.card-team` `.card-team-testi` `.card-team-nome` `.card-team-testo` `.card-team-simbolo` | come la card dei workshop: bianca nei due modi, angoli vivi, `--moi-ombra-card`, 16px dentro; nome 18/24 grassetto e che cosa fa 16/24 a sinistra, il modulo del team a destra (`img/redazione/team-*.svg`, 88px poi 112px, `--moi-team-simbolo`); con una finestra è un bottone che la apre (`.card-team-attiva`, `aria-haspopup="dialog"`), altrimenti con un indirizzo è un link: hover e Tab nome sottolineato e il movimento dei simboli di **Giada e Aldin**, premuto giallo; senza nessuno dei due è solo una card; argomenti: `nome`, `testo`, `simbolo`, `indirizzo`, `finestra` |
| Finestra di un team (modal) | `template-parts/redazione/team-persone.php`, `css/redazione.css`, punto 2b | `.team-finestra` `.team-finestra-contenuto` `.team-finestra-testa` `.team-finestra-simbolo` `.team-finestra-titolo` `.team-finestra-testo` `.team-finestra-chiudi` `.team-finestra-corpo` `.team-finestra-gruppo` `.team-finestra-etichetta` `.team-finestra-nomi` `.team-finestra-supervisori` | "modal" di Bootstrap centrata, larga al massimo 640px (`--moi-colonna-lettura`), angoli vivi, fondo e colori della pagina, velo del sito; Esc e "Chiudi" la chiudono, il Tab resta dentro, alla chiusura si torna sulla card; testa: modulo del team 48px poi 64px, nome 24/32 (titolo di sezione), che cosa fa, "Chiudi ×" (sul telefono solo ×); corpo che scorre se i nomi sono tanti: "Supervisione" (nomi in grassetto) e "Il team · N persone", un nome per riga, su due colonne da tablet in su con più di cinque nomi; etichette 12/16 maiuscole spaziate |
| 2 Molecole/Illustrazione/Campo di moduli, di **Loveth** | `template-parts/componenti/campo-moduli.php`, nel `lato` di `apertura-pagina.php` (argomento `lato_argomenti`); `css/componenti.css`, punto 17 | `.campo-moduli` `.campo-modulo` `.campo-modulo-polvere` `.campo-modulo-gira` | un SVG scritto nella pagina: griglia 20 × 13 da 24, i 13 moduli di `img/pattern/giorno-1.svg`, grandi verso l'angolo in alto a destra e polvere lontano; `seme` cambia la composizione (sempre la stessa per lo stesso seme); telefono e tablet striscia da bordo a bordo alta 120 poi 160px, desktop a destra alto 320px (`--moi-campo-moduli-altezza`), si taglia tenendo l'angolo in alto a destra; entrata una volta sola (ritardo `--d`, 600ms, curva del sito), qualche modulo poi gira di un quarto ogni tanto; con "Ferma movimento" è fermo; decorativo (`aria-hidden`) |
| Pagina · Archivio a blocchi (3 dicembre 2026) | `page-templates/template-archivio.php`, `css/custom.css` ("PAGINE · Archivio delle edizioni", blocchi "2 e 3 BIS", "STATO PREMUTO E BOTTONI", "LA SCIA TRA LE EDIZIONI"), `js/custom.js` ("ARCHIVIO · LA SCIA"), icone `img/anno-AAAA.svg`, frecce `img/icona-link-*.svg`, `img/bollino-citta.svg` | `.archivio-edizioni` `.archivio-edizione` `.archivio-in-corso` `.archivio-icona` `.archivio-anno` `.archivio-tema` `.archivio-vai` `.archivio-sito` `.archivio-bollino` `.archivio-con-scia` `[data-scia]` | griglia 1/2/3 colonne (16/24/32px); blocco bianco, filo bordeaux 1px, angoli 8px, 24px dentro: icona 40px · anno · tema · bottoni in fondo; 2026 bordeaux con "Edizione in corso" giallo e bottone giallo "Vai all'edizione" (freccia dritta); passate: "Apri il sito" (freccia obliqua a quadratini), 2025 due link separati Milano/Roma con bollino; nomi: 2025 «Between what is and what could be», 2024 «Le intelligenze multiple», 2018 «NABA Rivista». Movimento: entrata dall'alto dal 2026 al 2018 (110ms l'una); col mouse il bordeaux entra dal lato da cui arriva il mouse ed esce verso quello da cui esce (scia come il menu); su un altro anno il 2026 si deseleziona (bianco). Stati bottone (chiaro): sul bordeaux contorno chiaro; hover Milano arancio 5.3:1, Roma verde acqua 5.8:1, "Apri il sito" #f9f1f2 12.6:1; premuto giallo + filo bordeaux 2px 7.8:1; premere non colora il blocco. Scuro: blocchi #6b1f24, scia corallo con testo #3d0d10 4.8:1, bottone hover #f9f1f2 con testo bordeaux, colore città solo nel bollino |
| Articolo · Tag in fondo e footer scuro | `single-workshop.php` (dopo il testo), `css/custom.css` (COPPIA 5 "TAG IN FONDO AL RACCONTO", COPPIA 1 footer) | `.articolo-tag` `.articolo-tag-etichetta` `.articolo-tag-tema` `.articolo-tag-credito` `.articolo-tag-tutti` | in fondo al racconto: TEMA (pillola con contorno bordeaux 2px, alta 64px; scuro piena #f9f1f2 con testo bordeaux; hover arancio, premuto giallo), REDAZIONE (una riga per credito, 22px), link sottolineato «Tutti i racconti». Tema scuro: footer invertito, sopra bordeaux profondo #3d0d10, barra NABA più scura #2b0809, senza ombra; header bordeaux profondo |
| Campi che respirano (prototipo del primo giorno, variante A "Breathe", `resources/2026/prototype-atoms-noise`) | `js/campo.js`; `css/componenti.css`, punto 16; `css/tema.css` | `[data-campo]` `.campo-tela` `.campo-vivo` · tema: `--campo-scala` `.campo-lampo` | un campo di rumore di Perlin che cambia nel tempo (grana 168px, 2 ottave, velocità 0.2) fa crescere e calare ogni modulo da poco meno di metà a poco più del doppio della misura disegnata (ampiezza 1.25), mai oltre la misura più grande del campo: ogni modulo resta al suo posto e con il suo tipo, le caselle vuote restano vuote; il movimento entra in 1.2 s, così il primo fotogramma è l'immagine ferma. Sfarfallio: poco più di 1 modulo su 100 alla volta, per 120 ms, diventano un puntino o saltano alla misura sopra (prova: `?sfarfallio=0.05`). La tela legge lo stesso SVG che il CSS ha scelto per lo schermo; si disegna solo quando il campo si vede, al massimo 30 volte al secondo. "Ferma movimento" e "Riduci movimento": l'immagine ferma. La splash ha il suo movimento (salti tra le misure, `js/splash.js`) |
| 1 Atomi/Puntatore | `css/base.css`, punto 6 (e `css/splash.css`) | - | la freccia normale nei colori del sito: `img/icone/cursore.svg` bordeaux con il bordo bianco, sui link `img/icone/cursore-link.svg` arancio con il bordo bordeaux; punta in (4 3); solo `pointer: fine` |
>>>>>>> Stashed changes

Stati dei controlli (uguali ovunque):

| Stato | Aspetto | CSS |
|---|---|---|
| Riposo | bordo / testo bordeaux, fondo bianco | — |
| Hover (solo dove c'è il mouse) | fondo arancio | `@media (hover: hover) { …:hover }` |
| Premuto / aperto | fondo giallo | `:active`, `[aria-expanded="true"]` |
| Tastiera | contorno 3px bordeaux, staccato 2px | `:focus-visible { outline: 3px solid var(--moi-bordeaux); outline-offset: 2px; }` |
| Pagina attuale | blocco giallo pieno (desktop) o barra 4px (mobile) | `[aria-current="page"]` |

### Pagine

| Pagina | File | Regole |
|---|---|---|
| Articolo | `single-workshop.php` | occhiello → H1 → sottotitolo → firma → “Come vuoi leggerlo?” (`role="tablist"`) → corpo in colonna 680px (42.5rem), 20/32px (1.25/2rem) → racconti vicini |
| Archivio e risultati | `archive-workshop.php`, `snippets/card-workshop.php`; ricerca: `search.php` (carica lo stesso template, cerca solo nei racconti) | filtri a chip alti 44px in quattro gruppi comprimibili (Area, Giorno, Docente, Tema): ogni chip è un link (`?tipo=…` per l'area, `?giorno=2026-12-01`, `?docente=nome-cognome`, `?tema=…`); accanto al numero di racconti «Ordina: A–Z · Più recenti» (`?ordina=recenti`), il filtro lavora sul server e la pagina si ricarica, quindi niente `aria-live`; il chip scelto ha `aria-current="true"` e la “x” per toglierlo; il numero nel chip = quanti racconti si vedono scegliendolo (con 0 il chip è spento, non è un link); senza JavaScript il pannello dei filtri resta aperto; con zero risultati frase chiara + “Togli i filtri” |
| Pagina del tema | stesso template dell’archivio (tassonomia `tema`) | header del tema generato dal simbolo del tema (campo di moduli che crescono una volta sola, fermi con “riduci movimento”), H1 = nome del tema, stessa griglia |
| Chi siamo · Redazione | pagina WordPress (da creare) | indice con ancore, 6 team (icona + nome), foto con alt, sezione sull’uso dell’AI |

### Contenuti

| Cosa | Regola |
|---|---|
| Titoli | maiuscola solo all’inizio, niente punto finale |
| Date | `30 nov – 4 dic 2026` (mesi abbreviati minuscoli, trattino lungo) |
| Docenti | Nome Cognome; più docenti separati da virgola |
| Link e bottoni | il link dice dove porta (“Tutti i racconti →”), il bottone è un verbo breve |
| Immagini | card 4:3, apertura 16:9, colonna 3:2, gallerie 4:5 e 1:1; WebP o JPG max 1920px; alt obbligatorio; didascalia e credito; niente testo dentro |
| Video e audio | MP4 dalla libreria media, sottotitoli IT/EN, trascrizione, mai autoplay con audio; niente YouTube o Vimeo |

---

## 7. WordPress: file, menu e campi

| Cosa | Dove |
|---|---|
| Header, menu, ricerca | `header.php` (sostituisce quello di Understrap) |
| Footer | `footer.php` |
| Home | `page-templates/template-home.php` (Template Name: MOI Home) |
| Archivio workshop | `archive-workshop.php` + `snippets/card-workshop.php` |
| Singolo workshop | `single-workshop.php` |
| Tipi di contenuto, tassonomie *tipo* e *tema*, menu | `functions.php` (solo chi insegna) |
| Ricerca nei racconti | `functions.php` → `moi_cerca_docenti_e_temi()`: cerca in titolo, testo, nomi dei docenti e nomi di temi e tipi (ogni parola deve comparire), anche nei numeri dei filtri; ordine di pertinenza |
| Campi workshop (Secure Custom Fields) | `acf-json/`; nel template `get_field`, `the_field`, ripetitore docenti `have_rows` / `the_row` / `the_sub_field` |
| Workshop della lista ufficiale | `setup/workshop-ufficiali.json` + `setup/workshop-ufficiali.php` (WP-CLI) |

### Menu (Aspetto > Menu)

| Posizione | Dove si vede | Se è vuota |
|---|---|---|
| Primary Menu | header (desktop) e menu mobile | `moi_voci_principali()` |
| Footer · Esplora | footer, colonna Esplora | `moi_voci_principali()` |
| Footer · Seguici | footer, colonna Seguici (social) | se manca, footer.php mostra i link fissi Instagram (@matterofidentity), YouTube (@MatterofIdentity), TikTok (@workshop_naba), uguali in IT e EN |
| Footer · Accessibilità | footer | Dichiarazione di accessibilità, se la pagina esiste |
| Footer · Legale | riga legale | Privacy, Cookie, Crediti (solo quelli che esistono) |

### Testi e lingue

- Ogni testo fisso: `esc_html_e( 'Testo in italiano', 'moi' );` (attributi: `esc_attr_e`).
- Italiano e inglese con Polylang: una copia per lingua di ogni pagina e workshop; nei template non si controlla la lingua.
- Niente testo dentro le immagini, niente YouTube o Vimeo (video nella libreria media).

---

## 8. Accessibilità: le regole del sito

| Regola | Come si fa |
|---|---|
| Saltare al contenuto | primo link dell'header `.skip-link` → `#content` |
| Bersagli tattili | minimo 44 × 44px (2.75rem) |
| Focus visibile | `:focus-visible` contorno 3px, mai `outline: none` senza sostituto |
| Card cliccabili | tutta la card è **un solo** `<a>`, niente link annidati |
| Pagina attuale | `aria-current="page"` (menu), `aria-current="true"` (lingua) |
| Bottoni che aprono | `aria-expanded` + `aria-controls`; Esc chiude e il focus torna al bottone |
| Menu mobile | focus su *Chiudi*, Tab resta nel pannello, pagina dietro bloccata |
| Etichette dei campi | `<label for>` sempre visibile, il segnaposto non basta |
| Gruppi di link | `<nav aria-label>` o `<nav aria-labelledby>` con titolo `h2` |
| Immagini | `alt` che descrive; decorazioni con `aria-hidden="true"` o `alt=""` |
| Icone SVG | `aria-hidden="true" focusable="false"` + testo `visually-hidden` |
| Movimento | `prefers-reduced-motion` e bottone *Ferma movimento* (`aria-pressed`) |
| Contrasto | vedi tabella colori: testo ≥ 4.5:1, grafica ≥ 3:1 |
| Controllo | Chrome **e** Safari, a 390, 834, 1440px, anche con la sola tastiera |

## 9. Menu, favicon e animazioni

| Cosa | Regola |
|---|---|
| Bottone Menu (burger) | icona 3 × 3 quadratini 18px + parola “Menu”, alto 44px (2.75rem); hover arancio, aperto giallo |
| Menu desktop che si colora | la voce attuale e quella cliccata si riempiono di giallo da sinistra (`.testata-voci a::before`, `scaleX` 0 → 1, 300 ms); al passaggio una scia arancio scorre solo in orizzontale da una voce all’altra; al click la voce attuale si svuota (`.testata-voci-scelta`, JS in COPPIA 1); niente riga che scorre; con `.movimento-fermo` solo il colore |
| Favicon | `img/favicon.svg` (modulo “Più con angoli” su bordeaux), `img/favicon-180.png` per iPhone, `theme-color` #561317; niente testo |
| Hover dei simboli | `scale(0.7) rotate(90deg)`, 400 ms |
| Pattern in movimento | **il linguaggio della splash e del ledwall, mai uno slider**: i moduli non viaggiano, restano nella loro casella e cambiano solo misura e rotazione, con gli **scalini del poster** (10 → 26 → 55 → 100 %, `step-end`). L’ordine non va da sinistra a destra ma **a chiazze** (rumore `chiazza(i, j)`, stessa formula di `patchAt` nella splash). Fasce (`.separatore-moduli`, `.piede-fascia`): JS mette i moduli veri in linea al posto dello sfondo; quando la fascia arriva sullo schermo (e l’apertura è chiusa) crescono a scalini, poi un ottavo all’indietro (anticipazione) e sovraslancio `scale(1.08) rotate(6deg)` (`modulo-entra`, 900 ms). A riposo (`.pattern-riposo`), ogni 2,4 s in una fascia visibile: due volte su tre una piccola chiazza **respira** (100 → 55 → 26 → 55 → 100 %, onda dal centro, `modulo-respira` 1,6 s), una volta su tre un modulo fa il gesto dell’hover (`modulo-gira`: 0,7 e un quarto di giro). Campi a immagine (copertina, intestazioni, pattern dei team, macchia): caselle del colore del fondo (24 px, 48 px sui campi grandi) si ritirano a chiazze e a scalini girando di un quarto (`casella-esce`), sotto i testi. Principi: staging, timing, overlapping action, anticipazione, squash & stretch, follow through, azione secondaria, appeal. Con `.movimento-fermo` tutto resta fermo e intero |
| Titolo stampato (copertina Home) | titolo (3 righe del disegno), “Intensive workshop”, date: **come la splash stampa il titolo**. Sopra ogni riga passa un’onda di simboli dei temi (`tema-01…10.svg`, due caselle per riga di testo) che crescono a scalini 10 → 26 → 55 → 100 % e si ritirano (`stampa-casella`, 1,1 s), da sinistra con un po’ di rumore; 0,32 s tra una riga e l’altra, 0,9 s per riga. Sotto, le lettere si scoprono con una maschera morbida (`stampa-lettere`). Parte solo dopo la chiusura dell’apertura. Testo e `alt` restano veri nel codice; lo strato `.stampa-campo` è `aria-hidden` e si toglie alla fine. Con `.movimento-fermo` testo subito intero |
| Card in hover | `translateY(-2px)` + ombra più larga, 200 ms |
| Pattern dei giorni | `translateY(-6px)`, 400 ms |
| Torna su | quadratini che salgono uno dopo l’altro, 600 ms |
| Header del tema | quadrati che crescono da sinistra, 1200 ms, una volta |
| Sempre | curva `var(--moi-curva)`, solo `transform` e `opacity`, niente lampeggi, tutto fermo con `.movimento-fermo` |

## 10. Pagine di servizio e pulizia (1 dic 2026)

| Cosa | Regola |
|---|---|
| Card dei giorni | giorno + data (“Lunedì · 30 novembre”) + «N racconti →»: dal 3 dicembre **sono link** all’archivio filtrato per giorno (vedi sezione 41) |
| Pagina non trovata | `404.php`: intestazione bordeaux, ricerca nei racconti, 4 link per ripartire |
| Anteprima nei social e descrizione | `functions.php` → `moi_anteprima()`: meta description, Open Graph (titolo, frase, immagine: copertina del workshop o campo del poster) |
| Pagine leggere | via jQuery, CSS dei blocchi, global styles ed emoji (`moi_alleggerisci()`); font solo `local()` finché non ci sono i .woff2 con licenza |
| Sicurezza di base | niente generator, elenco utenti nascosto (API e sitemap), `.htaccess` che blocca .md/.json e le cartelle setup, docs, esercizi (solo Apache) |
| Movimento e filtri | `movimento-fermo` e classe `js` messe da uno script nell’head; stato dei filtri scritto subito nel template: niente animazioni o salti all’apertura |
| Card | nome del tema scritto per i lettori di schermo (`Tema: …`) |

## 11. Apertura della Home (splash) · eccezione three.js

**Eccezione approvata dal committente** alla regola “niente librerie esterne”: l’apertura della Home usa **three.js** (licenza MIT), solo come file locale nel tema (`js/vendor/three.module.min.js` + `js/vendor/three.core.min.js`, che il primo importa), **mai da CDN**. Vale solo per `js/splash.js`; il resto del sito resta JavaScript semplice.

| Cosa | Regola |
|---|---|
| Quando | solo Home, solo alla prima visita (`localStorage` `moi-apertura` = `vista`); di nuovo con `?apertura=1` (link “Rivedi l’apertura” nel footer); mai con risparmio dati o senza WebGL 2 |
| Caricamento | `js/custom.js` (sezione APERTURA) legge `data-apertura` su `<main>` e fa un `import()` di `js/splash.js`, che a sua volta scarica three.js: dalla seconda visita zero byte in più |
| Aspetto | **segue il tema del sito** (`data-tema` su `<html>`): chiara = fondo bianco, lockup bordeaux; scura = fondo bordeaux, lockup `#f9f1f2`. Per le prove: `?apertura=1&scuro` o `&chiaro`. Stanza dei 13 moduli, lockup `img/lockup-poster.svg` sulla parete (testo anche per i lettori di schermo). **Nessun bottone visibile** |
| Accessibilità | `role="dialog"` + `aria-modal` + descrizione (“Scorri, premi Invio o fai clic per entrare. Spazio mette in pausa.”), il dialogo riceve il focus (`tabindex="-1"`), pagina dietro `inert`; con Tab compare “Entra nel sito” (`visually-hidden-focusable`, 44px, colori invertiti del modo, hover arancio, premuto giallo, anello 3px); scorrimento, Invio, Esc o clic entrano, Spazio mette in pausa (annunciato); uscita in 600 ms con `var(--moi-curva)`, poi focus su “Vai al contenuto” (tastiera) o `<main>` |
| Movimento fermo | `prefers-reduced-motion` o `.movimento-fermo`: un’immagine ferma, nessuna animazione |

## 12. Sottopagine dei team

Idea: **ogni team è un modulo del poster**. Stessa griglia per tutti, ogni team con il suo colore e la sua icona ridisegnata in grande (come una copertina di rivista: stessa testata, immagine diversa).

| Cosa | Regola |
|---|---|
| Indirizzi | `/redazione/team-copy/`, `team-social`, `team-video`, `team-motion`, `team-web`, `team-supervisori` (figlie di Redazione) |
| Template | `page-templates/template-team.php`: il team si riconosce dallo slug; colore, composizione e frasi fisse nell’elenco `$team` del template (testi fissi in `__()`) |
| Struttura | 1 apertura (bordeaux + colore del team) → 2 Cosa facciamo (sabbia, 3 voci numerate) → 3 Il lavoro (bianco, mosaico 1 grande + 2 piccole) → 4 Come lavoriamo (bordeaux, 4 passi) → 5 Le persone (bianco) → 6 In parole nostre (sabbia, testo della pagina) → 7 Racconti del team (bianco) → 8 Gli altri team (sabbia) |
| Apertura | testi a sinistra: “← Tutta la redazione”, occhiello “Redazione · Team N di 6”, H1 48/56 → 64/72 (tablet) → 56/64 (1024) → 64/72 (1200), missione 20/28 → 24/32, tre dati (`dl`: Persone, Strumenti, Cosa esce) separati da linee bianche al 32%. A destra (da 1024px, metà e metà; sotto su telefono e tablet, in 4:3) il campo nel colore del team con l’icona ridisegnata (SVG 96 × 96) e tre simboli dei temi; alto almeno 560px (1024) e 640px (1200). Team Motion: al posto del campo il video del ledwall a tutta larghezza (2:1 ritagliato sul titolo al telefono, 3:1 da 768px) |
| Colori dei team | variabili locali nella sezione TEAM di `custom.css` (`--team-colore`, `--team-testo`, per Supervisori anche `--team-accento`): Copy giallo + bordeaux 7.8:1 · Social verde acqua `#1ebaab` + bordeaux 5.8:1 · Video lampone `#c63f5d` + bianco 4.9:1 · Motion salmone `#f15f65` + inchiostro 5.1:1 · Web arancio + bordeaux 5.3:1 · Supervisori bordeaux + bianco 14:1 (sulla fascia bordeaux: sabbia + bordeaux 9:1). Mai rosa come fondo |
| Cosa facciamo | riquadri bianchi su sabbia, barra di 8px nel colore del team, numero 32/40 → 40/48 → 56/64 bordeaux (decorativo, l’`ol` dà l’ordine), titolo H3 20/28 |
| Il lavoro | telefono: grande sopra, due piccole affiancate (4:3); da 1024px grande 2/3 alto quanto le due piccole. Didascalia sotto ogni riquadro: titolo 14/20 grassetto + credito grigio. Immagini in più: fila di 5 quadrati sotto |
| Materiale in arrivo | mai riquadri grigi vuoti: campo nel colore del team con le forme dell’icona (dettaglio, motivo ripetuto, icona intera) ed etichetta scritta “Materiale in arrivo” bianca/bordeaux; sotto, cosa arriverà (“Le interviste in aula”) |
| Come lavoriamo | fascia bordeaux, numero dentro un modulo di 56px nel colore del team; telefono: colonna con linea verticale; tablet due colonne; da 1200px quattro con linea orizzontale |
| Cosa scrive il team | **testo della pagina** = “In parole nostre” (titoli H3); **prima Galleria del testo** = mosaico (la prima immagine è la grande; alt e didascalia con il credito), nel testo non si ripete; **elenco puntato con classe CSS `persone`** (Avanzate > Classi CSS aggiuntive), una riga “Nome Cognome · ruolo” = Le persone, nel testo non si ripete; **immagine in evidenza** = foto del team accanto all’elenco (se manca l’elenco prende tutta la larghezza). Niente campi nuovi: Secure Custom Fields nasconde i Campi personalizzati e functions.php non si tocca |
| Segnaposto | persone: righe “Nome Cognome · ruolo” grigie con l’etichetta scritta “Segnaposto”; promemoria in sabbia solo per chi può modificare la pagina |
| Video | MP4 + WebM brevi (≤ 3 MB), senza audio, partono solo se il movimento è libero e sono sullo schermo; barra sotto con didascalia e bottone Pausa/Riproduci bianco (44px, hover arancio, premuto giallo, anello bianco 3px) |
| Movimento | le forme dell’apertura entrano una volta sola con il gesto dei simboli dei temi (`scale(0.5) rotate(90deg)` → ferme, 600 ms, una ogni 80 ms; Copy: le righe si scrivono da sinistra); solo transform e opacity, `var(--moi-curva)`, già ferme con `.movimento-fermo` |

## 13. Prototipi F5 · Redazione, Team, Il progetto, Archivio (2 dic 2026)

Prototipi ad alta fedeltà in Figma, sezione **F5** delle pagine 03a (desktop 1440), 03c (tablet 834) e 03b (mobile 390). Ogni frame ha lo stile griglia del suo formato, le variabili MOI26 (colori, spazi, tipografia con il modo Desktop / Tablet / Mobile) e un’annotazione *Development* con template e classi. Header e footer sono quelli del design system (frame clonati, voce attiva cambiata); card workshop, card giorno, icone team, simboli e moduli sono istanze dei componenti della pagina 02.

| Pagina | Template | Desktop | Tablet | Mobile |
|---|---|---|---|---|
| Redazione | `page-templates/template-redazione.php` | 447:45710 | 447:74444 | 447:92409 |
| Team (pagina tipo, esempio Copy) | `page-templates/template-team.php` | 449:47594 | 449:76440 | 449:94854 |
| L’edizione 2026 · Fantasia (prima «Il progetto») | `page-templates/template-progetto.php` | 450:48474 | 450:81706 | 450:103857 |
| Archivio | `archive-workshop.php` + `snippets/card-workshop.php` | 451:52875 | 451:87757 | 451:110416 |

Direzione creativa e architettura: tavola 453:54802 (03a, accanto ai frame).

**Direzione creativa.** Ogni pagina è un modulo del poster. Il tema 2026 è **fantasy**, raccontato con il metodo del poster (13 moduli che cambiano scala e girano di un quarto), non con illustrazioni a tema. Intestazione bordeaux con campo di moduli, poi fasce bianche e sabbia alternate (mai rosa come fondo). Colore pieno solo dove c’è un’identità: giallo per «da confermare», colori dei team, edizione in corso.

**Architettura.**

| Pagina | Ordine delle sezioni |
|---|---|
| L’edizione | sostituita dalla revisione: vedi sezione 14 |
| Archivio | intestazione → Le edizioni `#edizioni` (2026 in corso, anni passati segnaposto; ogni card filtra per anno) → I racconti `#racconti`: filtri Anno · Giorno · Tema, risultato, griglia, paginazione |
| Redazione | intestazione → indice → I team (6 card con icona e barra colore) → Foto di gruppo → Come lavoriamo (3 passi) → Intelligenza artificiale → Contatti |
| Team | apertura con campo del team → Cosa facciamo → Il lavoro (mosaico) → Come lavoriamo (4 passi) → Le persone → In parole nostre → Racconti del team → Gli altri team. Uguale per i 6 team: cambiano `--team-colore`, icona e testi di `$team` |

**Regole nuove.**

| Cosa | Regola |
|---|---|
| Testi da confermare | (superata in parte dalla sezione 14: il rettore diventa il testo del Dean) Le parole del rettore sono **segnaposto** finché il rettore non le conferma: badge giallo «Da confermare · testo segnaposto». «Perché fantasy» è una proposta del team Copy. I badge li vede solo chi può modificare la pagina (`current_user_can( 'edit_page' )`), mai il pubblico |
| Rettore (superata, vedi sezione 14) | `figure.progetto-rettore` > `blockquote` 24/32 → 32/40 (corsivo 800, inchiostro su sabbia) + `figcaption` con foto 1:1 72px `alt=""`, nome e ruolo. Testo dal blocco Citazione della pagina, IT ed EN con Polylang |
| Filtri dell’archivio | tre gruppi `fieldset`/`legend`: **Anno**, **Giorno**, **Tema**. Chip = link (`?anno=2026&giorno=lunedi&tema=…`), alti 44px, scelto con `aria-current="true"` e ×, numero = racconti che si vedono scegliendolo, 0 = spento e non link. Da 768px pannello sempre aperto; sul telefono bottone «Filtri · N attivi» che apre il foglio dal basso e chip attivi sotto. `p.archivio-risultato` dice quanti racconti e quali filtri, con «Togli i filtri». Paginazione «Altri racconti», mai scorrimento infinito |
| Edizioni | `a.card-edizione`: modulo 72px, anno 56/64, tema, date; in corso bordeaux, passate sabbia. Anni e temi delle edizioni passate sono segnaposto. Il filtro **anno** richiede una tassonomia nuova in `functions.php` (solo chi insegna) |
| Giorni e temi | sempre in griglia (`row-cols-md-3 row-cols-xl-5`, temi `row-cols-md-2 row-cols-xl-5`), mai slider o scorrimento orizzontale. Card giorno alta 160px sul telefono |
| Invito ai racconti | fascia bordeaux, bottone chiaro (bianco, testo bordeaux; hover arancio, premuto giallo, focus 3px **bianco**) + link testuale all’archivio delle edizioni + 3 card a caso |
| Movimento | un solo gesto: quarto di giro con cambio di scala. Intestazioni: moduli che entrano una volta (`scale(.5) rotate(90deg)` → fermi, 600 ms, 40–80 ms di scarto). Passi: il modulo del numero fa il gesto entrando nello schermo. Menu: giallo da sinistra e scia arancio laterale. Fermo con `.movimento-fermo` |

**Componenti di pagina F5** (pagina 03a, sezione 445:45705, testo Figtree): `F5/Bottone` (Primario, Secondario, Su bordeaux), `F5/Chip filtro` (Default, Selezionato, Spento), `F5/Badge` (Da confermare, Segnaposto), `F5/Immagine segnaposto`, `F5/Passo`, `F5/Card team`. Servono perché i componenti con testo Proxima Nova non accettano testi nuovi dall’API. **Da fare a mano in Figma:** cambiare il font di questi componenti e dei testi F5 da Figtree a Proxima Nova (seleziona i livelli di testo, per esempio con Seleziona livelli uguali, e cambia la famiglia nel pannello Testo); poi valutare se spostarli nella pagina 02 come componenti del design system.

## 14. Revisione F5 · naming, alberatura, principi (2 dic 2026)

Revisione delle quattro pagine F5 con i materiali dello Starter kit (testo «Matter of Identity · Fantasy» e timetable 2026). Gli stessi 12 frame della sezione 13 sono aggiornati (nome con «F5 rev»).

**Naming.**

| Prima | Dopo (IT · EN) | Perché |
|---|---|---|
| Il progetto | L’edizione · The 2026 edition | «progetto» per chi studia è il proprio progetto; «edizione» è la parola delle riviste e dice che ogni anno cambia tema |
| Fantasy | Fantasia · Fantasy | sito in italiano: il tema in italiano, l’inglese nella versione EN |
| `/redazione/team-copy/` | `/redazione/copy/` | il genitore dice già «team»; il vecchio indirizzo con reindirizzamento 301 (in WordPress, non nel tema) |
| Archivio (link esterno) | Archivio · Archive | Racconti = quest’anno, Archivio = tutti gli anni: le due voci non si sovrappongono |
| Redazione · Racconti · Temi | invariati | parole brevi già testate in F2 |

**Alberatura** (Figma, pagina 00 Alberatura e flussi, frame 455:130). Menu: Racconti · Temi · L’edizione · Redazione · Archivio. L’edizione: slug `/edizione/`, ancore `#tema #testo #giorni #temi #racconti`. Archivio: filtri `?anno= &tema= &giorno=` e ordine `?ordina=`. Profondità massima 2 livelli.

**Cosa cambia nelle pagine.**

| Pagina | Revisione |
|---|---|
| L’edizione | apertura bordeaux con H1 «Fantasia», domanda e 4 dati (`dl.edizione-dati`: 30 nov – 4 dic 2026, NABA Milano, 80 workshop, 10 temi) → indice → Il tema in breve (3 idee: percezione, come se, dispositivo) → Il testo (citazione breve da scegliere, firma Guido Tattoni, Dean · Simone Domenico Liscio, Short Programs Course Leader, testo completo in `details`/`summary` dal contenuto della pagina) → Cinque giorni (turni dal timetable: 21 · 11 · 11 · 21, calendari speciali 14, un giorno solo 2; tabella su desktop/tablet, lista su mobile; orari 9.30–18.30, aula sulla pagina workshop, redazione in B1.9) → Dieci temi con numero di workshop (link a `/racconti/?tema=`) → Leggi i racconti (una azione + archivio) |
| Redazione | ogni card team dice il docente (Copy: Gabriele Sassone · Social: Ada Senelli · Video: Marco Cassini · Motion: Samantha San Felice · Web: Gabriele Ruscelli e Giammarco Gaudenzi); Contatti con aula B1.9, date e orari |
| Team | occhiello con tema 02 Identità in movimento; riga «Docente» al posto di «Strumenti» (letta da un campo della pagina) |
| Archivio | edizioni 2026 Fantasia, 2025, 2024 (2023 tolta); ordine «più recenti / meno recenti / A–Z» con `select` nativo; stato vuoto annotato; su mobile bottone «Filtri · N attivi» fisso in basso |

**Principi applicati** (spiegati nel deck UX): leggi di Jakob, Hick, Fitts; chunking; Gestalt; divulgazione progressiva; piramide rovesciata; profumo d’informazione; riconoscimento invece di memoria; picco-fine; von Restorff; estetica-usabilità; euristiche di Nielsen (stato del sistema, controllo, prevenzione degli errori); WCAG 2.2 AA; service design prima / durante / dopo la settimana; gerarchia editoriale (occhiello, titolo, sommario, citazione, firma, tag, racconti vicini).

**Deck Figma Slides.**
- UX del sito, 16 slide: https://www.figma.com/slides/doTBDhVqsq4qgLc6Bfrgsl
- Brand manual dell’edizione: https://www.figma.com/slides/HXbMa3CliyAXECtPs4abk3

**Da fare.** Scegliere la citazione del Dean; rinominare voce e slug in WordPress; inserire temi e racconti 2025 e 2024; portare i testi Figtree a Proxima Nova.

**Dove sono le regole.** Figma, pagina 02 · Design system e UI kit, sezione 6: frame **DS · 9 Regole delle pagine F5** (464:43506), con le istanze dei componenti F5. Deck «MOI 2026 · Design system e UI kit»: slide 27 «L’edizione, Redazione, Team, Archivio» e «Cosa è cambiato» del 2 dic nella slide 34 (indice e numeri di pagina aggiornati, ora 34 slide).

## 15. Tono di voce e scrittura (2 dic 2026)

Regole per i testi del sito, dei deck e dei manuali. Valgono per l’italiano; l’inglese segue le stesse scelte di registro.

**Chi scrive e a chi.** Scrive la redazione MOI, cioè studenti e docenti NABA. Si rivolge a persone di lingue diverse, che spesso leggono in una lingua non loro. Per questo ogni frase deve funzionare anche tradotta parola per parola.

**Tono.** Chiaro, preciso, cordiale senza confidenza. Non vende e non esagera: descrive, spiega, motiva.

**Tipi di testo.**

| Dove | Tipo di testo | Come si scrive |
|---|---|---|
| Manuali, design system, deck | espositivo e regolativo | che cos’è, a che cosa serve, come si usa; le istruzioni all’infinito («Usare il bordeaux per il testo») o al presente («Il bottone porta alla pagina») |
| Slide di decisione | argomentativo | tesi nel titolo, motivo nel sottotitolo, conseguenze nel corpo |
| Pagine del sito | informativo | prima la risposta (che cosa, quando, dove), poi il contesto |
| Racconti dei workshop | narrativo e descrittivo | cronaca al presente, citazioni dei partecipanti, nessun giudizio di valore non motivato |
| Interfaccia (bottoni, filtri, messaggi) | microtesto | verbo all’infinito o nome breve; il link dice dove porta |

**Frasi.**
- Una idea per frase, al massimo 25 parole.
- Ordine soggetto, verbo, complemento. Verbi attivi, al presente.
- Gli elementi di un elenco hanno la stessa forma grammaticale (tutti nomi o tutti verbi).
- Il titolo di una slide è una frase che afferma qualcosa («Le edizioni si riconoscono dall’anno»), non un’etichetta («Edizioni»).

**Da evitare.** Formule generiche e da testo automatico: «non solo… ma anche», «un viaggio», «esperienza immersiva», «fondamentale», «a 360 gradi», terne di aggettivi, domande retoriche, punti esclamativi, metafore che non spiegano nulla. Anglicismi quando esiste la parola italiana d’uso: passaggio del mouse (non hover, salvo nei nomi delle classi), carosello (non slider), scorrimento (non scroll).

**Punteggiatura e forma.**
- Virgolette basse «» per citazioni ed etichette dell’interfaccia; apostrofo tipografico ’.
- Il punto mediano · solo nei metadati e nelle righe brevi (date, crediti), mai al posto della punteggiatura in una frase.
- Trattino medio con spazi per gli intervalli di date (30 nov – 4 dic 2026); senza spazi per gli orari (9.30–18.30).
- Maiuscola solo a inizio frase e nei nomi propri, anche nei titoli; nessun punto alla fine dei titoli.
- Numeri in cifre per dati e quantità (80 workshop, 10 temi); in lettere solo uno, due, tre nel testo corrente.
- Accenti e grafie: è, perché, né, sé, qual è, un’altra, ed/ad eufoniche solo davanti alla stessa vocale.

**Glossario.** workshop, team (invariabili al plurale) · racconto (il testo su un workshop) · redazione · tema (uno dei dieci) · edizione (un anno di MOI) · modulo (uno dei 13 quadrati dell’identità) · docente · partecipante.


## 16. Revisione 2 · persone, Archivio, font a moduli, superfici (2 dic 2026)

**Persone dei team (Redazione, sezione `#persone`).**
- Team Web, docente Giammarco Gaudenzi: Balliu Esmeralda, Carimati Nicolò, Chkih Alaa Eddine, De Salvo Giorgia, Redaelli Loveth, Trezzi Giada.
- Team Motion, docente Samantha Sanfelice: Aleandri Sofia, Cozzi Giulia, De Noia Anna, Incasa Elena, Pintucci Isabella, Pirri Elena, Soranno Lorenzo Maria.
- Team Media (prima Video), docente Marco Cassini: Marco Cappai, Desirée Petté, Alessia Pilo, Arianna Pomi, Marta Rizzardi, Alessandro Somaini, Sarah Maria Spadone, Mirea Turillo.
- Copy, Social e Supervisori: nomi da inserire. Slug e icona del team Media restano `video` finché non si decide il redirect.

**Archivio (revisione 2).** Solo link alle edizioni, senza filtri né racconti. Per ogni anno: anno nel font a moduli, una tessera rosa chiaro con segnaposto per ogni città (2026 Milano; 2025 Milano e Roma; 2024 Milano), freccia dritta per le pagine di questo sito e obliqua per i siti esterni, quadrato giallo che pulsa per l’edizione in corso. Si capisce senza leggere. Mancano gli indirizzi dei siti 2024 e 2025 e tema e date di quegli anni. Attenzione: CLAUDE.md dice «niente Roma»; Roma compare solo come città del 2025, va confermato con chi insegna. Figma: frame 451:52875, 451:87757, 451:110416.

**Font a moduli.** Griglia 5 × 7, modulo 16 px (8 px sotto 576 px), quadrato 12 px, raggio 2 px, una colonna di spazio tra le lettere. Maiuscole A–Z, cifre, trattino, punto, spazio; massimo 10 caratteri per riga. SVG decorativo con `aria-hidden="true"`; il testo vero in un `h1` o `span` con `.visually-hidden`. Classi proposte: `.titolo-moduli`, `.titolo-moduli--colori` (ciclo arancio, giallo, verde acqua, lampone, salmone, rosa). Entrata: un quarto di giro e scala da 50% a 100%, 400 ms, `cubic-bezier(0.66,0,0.34,1)`, 30 ms tra le colonne, una volta sola; fermo con `prefers-reduced-motion` e «Ferma movimento». Figma: DS · 10 (470:43518), componenti «Glifo/…».

**Superfici.**

| Superficie | Token Figma | Uso | Testo |
|---|---|---|---|
| Bianco | `color/sfondo/pagina` | fondo, card, elenchi | inchiostro, bordeaux |
| Sabbia | `color/sfondo/sezione` | informazioni pratiche: orari, aule, filtri, dati | inchiostro |
| Rosa chiaro | `color/sfondo/editoriale` | voce e persone: citazioni, persone, città delle edizioni | bordeaux 7,1 : 1, inchiostro 8,3 : 1, mai bianco (2 : 1) né inchiostro 60 (3,1 : 1) |
| Bordeaux | `base/bordeaux` | apertura, footer, edizione in corso | bianco, sabbia 9,1 : 1 |

Sabbia e rosa chiaro non si toccano mai (1,3 : 1); al massimo una fascia rosa chiaro per schermata. In dark: sezioni pratiche inchiostro con testo sabbia (10,5 : 1), rosa chiaro solo per la voce (consigliato). Variante con il rosa al posto della sabbia ovunque: da provare sul telefono, più abbagliante. Proposta CSS (non applicata, `custom.css` è in mano a un’altra sessione): `--moi-rosa-chiaro: #eca3c8` e la classe `.sezione-editoriale`. Figma: DS · 11 (476:43943).

**Deck e file.** Deck DS: nuova slide 28 «Titoli a moduli e superficie rosa chiaro», deck a 35 slide. Deck UX: slide 10 Archivio aggiornata; testi dei due deck riscritti secondo la sezione 15. Mockup Homepage per il team Copy: https://www.figma.com/design/DJgcQMtxU1lWr36hT6xhtx (tabella dei testi T1–T22).

### 16.1 Archivio rev3 · scia bordeaux e città a colori (2 dic 2026)

Sostituisce il paragrafo «Archivio (revisione 2)» qui sopra.
- **Edizioni:** dal 2026 al 2018, prese da workshop.naba.it. 2025 ha due tessere (milano/, roma/). Il 2019 è «luglio 2019» (slug `luglio2019`). Le città dal 2018 al 2024 sono da confermare: per ora è indicata Milano.
- **Righe:** sono separate da una linea. Ogni riga contiene l'anno nel font a moduli (12 px, 8 px sul telefono), il tema e le date, e le tessere delle città. Il link è la tessera, non la riga.
- **Scia bordeaux:** è uno `span.archivio-scia` con `aria-hidden`, che scorre in verticale verso la riga sotto il mouse o con il fuoco (300 ms, `cubic-bezier(0.66,0,0.34,1)`). A riposo sta sul 2026 e ci torna quando il mouse esce. Con il movimento ridotto salta senza viaggio. Sul telefono non si muove.
- **Colori delle città:** il colore è fisso, così il riconoscimento non dipende dalla lingua. Milano è arancio, con bordeaux a 5,3 : 1; Roma è verde acqua, con bordeaux a 5,8 : 1. Sulla riga con la scia la tessera è piena; sulle altre righe è bianca, con un bollino del colore della città e il testo in inchiostro. Il giallo resta per «in corso» e per lo stato premuto. Il rosa chiaro non si usa più nell'Archivio.
- **Fuoco:** sulla scia la tessera ha un anello bianco da 3 px.
- **Figma:** il desktop è 451:52875, gli stati della scia sono in 484:51367, il tablet è 451:87757, il mobile è 451:110416.
- **Ordine delle tavole:** nelle tre pagine dei prototipi l'ordine segue il menu: L'edizione, Redazione, Team, Archivio. I componenti master sparsi sono stati spostati nella colonna a x −2000 della pagina desktop.

## 17. Varianti pixel delle pagine nuove (F6, 2 dic 2026)

Otto varianti per scegliere la direzione delle pagine L'edizione, Redazione, Team e Archivio. Hanno uno stile da videogioco anni '80, ma usano solo pezzi dell'identità: moduli, font a moduli, bordeaux, colori dei team e delle città, bordo di 4 px e ombra piena di 6 px. Sono nel file Figma, pagina «03a · Prototipo desktop», da y 18000. La tavola di confronto è 487:54586.

| Pagina | Variante A | Variante B | Indicazione |
|---|---|---|---|
| L'edizione | Mappa della settimana: 5 caselle, «Sei qui», `aria-current="date"` (485:51367) | Selezione dei temi: statistiche a barre e 10 caselle (485:51685) | A, con i quattro numeri di B |
| Redazione | Scegli il team: schede con il colore del team, dettaglio sotto (485:52282) | Titoli di coda: elenco statico, scorre solo col bottone (485:52616) | A, con B come ultima sezione |
| Team | Scheda del team: cosa fa, strumenti, squadra (486:52998) | Diario delle missioni: stato scritto e barra di progresso (486:53211) | A; B solo se il team lo aggiorna |
| Archivio | Slot di salvataggio: griglia 3 × 3 (486:53359) | Mappa dei mondi: strada dal 2018 al 2026 (486:54322) | Elenco rev3; A in alternativa |

Regole comuni a tutte le varianti:
- Lo stato è sempre scritto («Concluso», «Oggi», «In corso»), non è indicato solo dal colore.
- Barre, sentieri e quadrati sono decorativi; il numero è sempre scritto accanto.
- Le animazioni partono una volta sola e si fermano con «Ferma movimento».
- L'ombra piena è solo decorativa: lo stato si indica con il riempimento (mouse sopra arancio, premuto giallo, fuoco con l'anello da 3 px).

**Versioni per telefono delle varianti consigliate (390 px, a x 3200 accanto alle desktop):**
- **L'edizione A, 488:56531:** la mappa diventa una colonna con il sentiero verticale; ogni giorno è una riga intera da toccare. I numeri stanno in una griglia 2 × 2.
- **Redazione A con i titoli di coda, 488:55431:** le schede dei team diventano una fisarmonica (`button` con `aria-expanded`, una sola aperta). Sotto ci sono i titoli di coda, statici.
- **Team A, 488:56328:** i riquadri si impilano in quest'ordine: cosa fa, strumenti in griglia 3 × 2, squadra. Gli altri team sono righe intere da toccare.
- **Archivio:** resta l'elenco rev3, che ha già la versione mobile (451:110416).

## 18. Archivio rev4, data viz e motion nel prototipo (2 dic 2026)

Questa sezione aggiorna le sezioni 16.1 e 17. Dove le regole si contraddicono, vale questa.

### Archivio rev4: la città solo dove serve
- Fino al 2024 Milano e Roma avevano un sito unico. Ogni edizione ha quindi una sola tessera bianca, «Apri il sito ↗», un link esterno.
- Solo nel 2025 ogni città ha fatto il suo sito. Il 2025 tiene due tessere: Milano arancio e Roma verde acqua.
- Nel 2026 Matter of Identity si è fatto solo a Milano. La tessera è gialla e dice «Vai all'edizione →». È un link interno, alla pagina L'edizione.
- La legenda dice «Milano e Roma (solo 2025)».
- **Verde acqua per Roma:** il manuale colori di Sara Caldas (pp. 212–214) abbina il bordeaux a verde acqua, turchese chiaro, giallo e oro. Il bordeaux su verde acqua è 5,8 : 1.
- La palette del Team Motion resta la base: bordeaux principale; lampone, salmone, arancio e giallo secondari; carta per testi e sfondo.
- **Figma:** desktop 451:52875, tablet 451:87757, mobile 451:110416. Le varianti A e B dell'Archivio sono allineate (2026 «Vai →», poi «Sito ↗»).
- **Da fare nel codice:** quando i file CSS e JS saranno liberi. Nel template servono la tessera `a.tessera-sito` (bianca), le tessere città solo nel 2025 e la tessera gialla del 2026.

### Data visualization (L'edizione A, da approvare)
- **Dove:** la sezione «#numeri · I workshop in numeri», su fascia bordeaux, prima dei dati chiave. In Figma è nel desktop 485:51367 e nel mobile 488:56531.
- **Dati:** sono presi da `setup/workshop-ufficiali.json`. Per tema: 13, 11, 11, 10, 10, 8, 5, 4, 4, 4. Per lingua: 48 ITA e 32 ENG. Per durata: turni 21 · 11 · 11 · 21, poi 14 speciali e 2 da un giorno. La corrispondenza fra turni e giorni è da verificare.
- **Forma:** unit chart, dove un modulo è un workshop. Si usano barre a moduli per tema, un waffle 10 × 8 per lingua e pile di moduli per durata. I moduli sono di 16 px su desktop e 10 px sul telefono.
- **Contrasto:** sul bordeaux tutti i colori del brand superano 3 : 1 come grafica, tranne il lampone, che non si usa per i dati. Sul bianco invece arancio, giallo, verde e rosa non arrivano a 3 : 1. Per questo i dati stanno sul bordeaux.
- **Accessibilità:**
  - il colore non è mai l'unico segnale: etichetta e numero sono sempre scritti;
  - nel codice si usa `<figure>` con `<figcaption>` e una `<table>` nascosta visivamente con gli stessi numeri;
  - i moduli hanno `aria-hidden="true"`.
- **Reference:** The Pudding, Dear Data (Lupi e Posavec), Federica Fragapane, thonik per la Dutch Design Week. L'elenco completo, con link e motivazioni, è nelle note condivise, nel file `reference-pixel-dataviz.md`.

### Motion nei prototipi (approvato)
Si ispira agli asset del Team Motion e alla splash. La curva è sempre `cubic-bezier(0.66, 0, 0.34, 1)`.

| Principio | Dove | Valori |
|---|---|---|
| Staging | ogni apertura | occhiello a 0 s, poi il titolo a pixel, poi il testo, poi il contenuto |
| Squash & stretch | moduli del titolo, ritratto del team, tag «Sei qui» | scala 0,5 → 1,12 → 1; caduta 0,9 × 1,15 → 1,2 × 0,8 → 1 |
| Overlapping action | testo a pixel | ogni modulo ruota da 90° a 0°, colonna dopo colonna ogni 30 ms (25 ms per gli anni dell'Archivio) |
| Anticipation | scelta (team scelto) | 0,96 → 1,04 → 1 |
| Follow through | barre e pile | ease-out-back; le pile cadono da −40 px |
| Timing | entrate | dissolvenza e 12 px dal basso in 350 ms; elenchi sfalsati di 60–90 ms |
| Straight ahead | waffle, sentiero | quadrati a scatti (HOLD), 12 ms e 70 ms |
| Secondary action | «in corso» nell'Archivio | due pulsazioni a 1,15 |

- **Tavole animate:**
  - L'edizione A: 485:51367 (8 s) e 488:56531 (7 s);
  - Archivio rev3: 451:52875 (9 s);
  - Redazione A: 485:52282 (7 s) e 488:55431 (20 s, con i titoli di coda);
  - Team A: 486:52998 e 488:56328 (5 s).
- **Glifi staccati:** per animarli, i glifi dei titoli a pixel in queste tavole sono stati staccati dal componente (`detachInstance`). Se il font a moduli cambia, vanno rifatti.
- **Scia bordeaux:** nella tavola è il riempimento della riga 2026, quindi qui non scorre. Il movimento è nella tavola degli stati 484:51367.
- **Nel codice:**
  - con `prefers-reduced-motion` restano solo dissolvenze da 150 ms;
  - il titolo vero è un `h1` di testo, la versione a pixel ha `aria-hidden`;
  - ogni animazione parte una volta sola, quando entra nella vista.

### Organizzazione del file Figma
- **F6:** le righe sono state riposizionate senza sovrapposizioni. In ordine: L'edizione (y 18200), Redazione (20961), Team (23829), Archivio (25623).
- **Sezione di sfondo:** 496:53700, «F6 · Varianti pixel (da decidere)».
- **Design system:** la nuova tavola DS · 12 (496:87349) contiene le regole di motion, data viz e tessere dell'Archivio, con alcuni campioni: pannello pixel, tag «Sei qui», unit chart e tessere.
- **Deck:** nel deck UX, slide 10, le tessere e i testi sono passati alla rev4. Nel deck DS sono aggiornati la slide 27 e «Cosa è cambiato».

## 19. Pagina Tema F7 (approvata, 2 dic 2026)

Una pagina per ognuno dei 10 temi: raccoglie i workshop del tema. Nel codice: `archive-workshop.php` in modo `tema` (indirizzo `/tema/slug/`), CSS e JS nella sezione «PAGINE F7» di `custom.css` e `custom.js`. La lingua di ogni workshop viene dal codice ufficiale (`ITA-05`, `ENG-01`) salvato da `setup/workshop-ufficiali.php`; il sommario è la descrizione del tema in bacheca o, se manca, la proposta della tabella qui sotto. Le card restano quelle di `snippets/card-workshop.php`, senza etichetta di lingua.

### Struttura, dall'alto
1. **Apertura:** occhiello `TEMA 01 · 10 WORKSHOP` (13 px Bold, maiuscolo), H1 con il nome del tema in maiuscolo, sommario di una riga (22 px), bottone «Il tema in breve».
2. **Campo di moduli:** il simbolo del tema ripetuto in griglia, decorativo (`alt=""`, `aria-hidden="true"`). Circa una cella su cinque è nello stato **premuto** (fondo giallo `#fab516`), alcune sono al 70%.
3. **Workshop del tema:** H2 «I 10 workshop del tema», introduzione, filtro lingua, griglia di card.
4. **Gli altri 9 temi:** tessere con simbolo a 32 px, nome e freccia; fascia `--sun`.
5. Footer.

### Misure per formato
| | Desktop 1440 | Tablet 834 | Mobile 390 |
|---|---|---|---|
| H1 | 112 px, scende di 4 in 4 finché la parola più lunga sta in 780 px | 72 px | 52 px |
| Campo di moduli | 4 × 6 celle da 64, spazio 8, accanto al titolo | 2 × 13 celle da 48, sotto il titolo | 2 × 8 celle da 36, spazio 6 |
| Card workshop | 4 colonne (`col-xl-3`), tutte | 2 colonne (`col-md-6`), le prime 6 | 1 colonna (`col-12`), le prime 4 |
| Tessere dei temi | 3 colonne (`col-xl-4`) | 2 colonne | 1 colonna, spazio 8 |

Sotto le card che non si vedono c'è il bottone «Mostra gli altri N workshop».

### Filtro lingua che fa anche da grafico
- Tre chip alti 44 px: **Tutti · N** (moduli bordeaux), **In italiano · N** (arancio `#f38023`), **In inglese · N** (verde acqua `#1ebaab`).
- Dentro ogni chip c'è un modulo quadrato per workshop (12 px; 8 px sul telefono): il chip è anche un piccolo unit chart.
- Se una lingua ha 0 workshop il chip non c'è (tema 04: solo italiano).
- Il numero è sempre scritto: il colore non è l'unico segnale.

### Card workshop (rivista il 2 dic 2026)
- È la stessa card di «2 Molecole/Card/Workshop» (`snippets/card-workshop.php`): copertina 4:3, barra alta 96 px con padding sinistro 20, titolo 16/24 Bold, docenti (in WordPress, dal ripetitore), simbolo del tema 96 × 96 a filo del bordo destro, bordo bordeaux 1 px e la stessa ombra.
- Niente etichetta di lingua e codice (`IN INGLESE · ENG-29`) e niente testo segnaposto: la lingua si sceglie con il filtro sopra la griglia. In `archive-workshop.php` la card si chiama senza `etichetta`.
- Gli ITA vengono prima degli ENG.

### Light e Dark
- Tutti i colori della pagina vengono dalla collezione F7 «Superfici e testo · light-dark» (`page`, `surface`, `editorial`, `sun`, `text`, `muted`, `accent`). Le card e le tessere restano bianche nei due modi.
- `sun` (fascia «Gli altri temi») nel modo Dark è il bordeaux profondo `#3d0d10`, lo stesso «incavo» del tema scuro di WordPress. Prima era `#634521`, un marrone fuori palette. Con il testo bianco il contrasto è 16 : 1.
- L'interruttore nell'header dice «Scuro» nel modo chiaro e «Chiaro» nel modo scuro: indica il modo in cui si va.

### Motion
- Apertura: occhiello, titolo, sommario e bottone salgono di 24 px e compaiono, sfalsati di 120 ms, in 600 ms, curva `cubic-bezier(0.66, 0, 0.34, 1)`.
- Campo di moduli: ogni cella cresce da 0 a 1 con ease-out-back in 500 ms, in diagonale (70 ms per passo), dopo 600 ms.
- Con `prefers-reduced-motion` restano solo dissolvenze da 150 ms.

### Testi da far approvare al Team Copy
I sommari dei temi sono proposte:

| Tema | Sommario |
|---|---|
| 01 Mondi possibili | Fantasia e astrazione: si progetta come se un altro mondo fosse vero. |
| 02 Identità in movimento | Chi siamo e come appariamo: suoni, immagini e racconti di sé. |
| 03 La materia cambia forma | Tessuti, inchiostri e oggetti: la materia si trasforma con le mani. |
| 04 Oltre l'immagine | Pixel, colore, lettere e cinema: come nasce e che cosa fa un'immagine. |
| 05 Storie da inventare | Editoria, teatro e marchi: si inventano storie e modi per raccontarle. |
| 06 Corpi, suoni, spazi | Performance, suono e spazio: il corpo diventa uno strumento di progetto. |
| 07 Nuove nature | Animali, piante e biomateriali: si immagina la natura che verrà. |
| 08 Futuri artificiali | Macchine, dati e intelligenza: la fantasia umana guida la tecnologia. |
| 09 Progettare l'impossibile | Negozi, marchi e progetti che sembrano impossibili, finché non si fanno. |
| 10 Cambiare prospettiva | Archivi, critica e confini: si guarda da un altro punto per cambiare idea. |

### Dove sono in Figma
- 03a «Pagine Tema · Desktop 1440 · Light e Dark affiancati · 10 temi» (584:85113)
- 03c «Pagine Tema · Tablet 834 · …» (587:57205)
- 03b «Pagine Tema · Mobile 390 · …» (589:42238)
- Una riga per tema, Light a sinistra e Dark a destra. Nome dei frame: `Tema NN · Nome · Formato · Light|Dark`.

## 20. Il progetto, Redazione e Team in F7 (2 dic 2026; Il progetto e Redazione sostituite dalla sezione 21)

Le tre pagine seguono i frame F7 mobile di Figma 03b (`Il progetto · Mobile · Light` 503:849, `Redazione · Mobile · Light` 503:1035, `Team Web · Mobile · Light` 503:1217) e condividono i blocchi della sezione «PAGINE F7» di `custom.css`.

### Blocchi comuni
| Classe | Cosa fa | Telefono / tablet / desktop |
|---|---|---|
| `fascia` | blocco a tutta larghezza, fondo bianco | padding 40·24 / 56·32 / 80·64 |
| `fascia-tenue`, `fascia-sole`, `fascia-rosa` | fondi `--moi-tenue` #f7f1f3, `--moi-sole` #fff0bd, `--moi-rosa` #f5d6e4 (Dark: #681d28, #3d0d10, #712d46) | |
| `fascia-bordeaux` | apertura dei team, testo bianco (Dark: #3d0d10) | |
| `fascia-apertura` + `fascia-apertura-titolo` | apertura con H1 maiuscolo | 52 / 72 / 112 px; da 1200 px testi a sinistra e campo a destra |
| `fascia-occhiello`, `fascia-sommario`, `fascia-titolo`, `fascia-intro` | 13 px maiuscolo, 18→22 px, H2 32/36/44 px, testo 18 px | |
| `campo-moduli` | simboli dei temi in griglia, uno su cinque `-premuto.svg`, decorativo | 2×8 da 36 / 2×13 da 48 / 4×6 da 64 |
| `riquadro`, `riquadro-rosa` | card bianca (o rosa) con numero, titolo 22 px, testo, link; resta chiara nel Dark | 1 / 2 / 3 colonne |
| `tessera-tema`, `tessera-tema-sole` | riga di un tema (simbolo o numero, nome, freccia) | 1 / 2 / 3 colonne |
| `bottone-pieno`, `bottone-chiaro` | bottoni alti 56 px, hover arancio, premuto giallo, focus arancio 3 px | |

### Le pagine
- **Il progetto:** apertura rosa «Fantasia», Cos'è MOI (testo della pagina), Da dove vuoi cominciare (ancore), la settimana (5 giorni, un solo «Vedi i workshop»: i workshop durano tutta la settimana), i 10 temi numerati, Perché la fantasia.
- **Redazione:** apertura bianca, sei team (`#team`), Come lavoriamo (3 passi), Parliamone (testo della pagina = contatti) con «Tutti i team».
- **Team:** apertura bordeaux «Redazione · Team X», Il lavoro del team (Web: 3 riquadri con link; gli altri: cosa realizzano, video del ledwall per Motion, mosaico se c'è una galleria), Persone strumenti cura (fascia sole), In parole nostre (fascia rosa), Continua in redazione. Il team Video si mostra come **Team Media** (la pagina resta `redazione/team-video`).
- Tolte rispetto alla versione precedente: indice della pagina, sezione AI della Redazione, «Cosa facciamo», «Come lavoriamo» e «Racconti del team» nei team, «Gli altri team».


## 21. Redazione 04, Il progetto 03 e tendina Temi (2 dic 2026)

Redazione e Il progetto tornano sui frame Figma «04 · REDAZIONE» (desktop 447:45710, dark 565:84677) e «03 · IL PROGETTO / EDIZIONE» (mobile 450:103857, desktop 450:48474, dark 565:84587). La pagina Team resta in F7 (sezione 20). CSS: sezione «PAGINE · Redazione e Il progetto» di `custom.css`.

### Blocchi
| Classe | Cosa fa | Telefono / tablet / desktop |
|---|---|---|
| `pagina-intestazione` (+ `-testi`, `-occhiello` giallo, `-titolo` maiuscolo, `-intro`) | apertura bordeaux; la usa anche `404.php` | H1 40 / 48 / 56 px; padding 56·16 / 64·32 / 96·64 |
| `pagina-intestazione-campo` | striscia di moduli 390×72; da desktop campo 480×320 a destra (Il progetto: `moi-in-moduli.png`, 480×165) | |
| `pagina-indice` (+ `-sabbia`, `-titolo`) | link alle sezioni, voci alte 44 px, hover arancio, premuto giallo | |
| `pagina-sezione` (+ `-sabbia`, `-bordeaux`) | sezione a tutta larghezza | 40·16 / 48·32 / 80·64 |
| `pagina-occhiello`, `pagina-titolo`, `pagina-intro` | 12 px maiuscolo; H2 24/32, 28/32, 32/40 extra grassetto; frase 18/24 | |
| `pagina-bottone` (+ `-pieno`) | bottone alto 48 px, bordo 2 px, raggio 24; largo quanto la colonna su telefono | |
| `card-team` | come la card dei workshop: nome 20 px, cosa fa, modulo 96×96 (`tema-NN.svg`); tutta la card porta a `redazione/team-…` | 1 / 2 / 3 colonne |
| `pagina-passo-numero` | numero nel modulo giallo 56 px | 1 / 3 / 3 colonne |
| `pagina-ai`, `pagina-elenco`, `pagina-nota` | riquadri sabbia con elenco a quadratini | 1 / 2 / 2 colonne |
| `edizione-etichette`, `edizione-idea`, `edizione-firme`, `edizione-testo`, `edizione-tema`, `edizione-bottoni` | blocchi di Il progetto | idee 1 / 1 / 3; temi 1 / 2 / 5 |

### Scelte
- Il progetto: sezioni sabbia e bordeaux su tutti i formati (il desktop Figma usava verde acqua e rosa, telefono e tablet no). Citazione segnaposto ed etichetta «frase da scegliere» tolte. «Leggi tutto il testo» è un `<details>` che apre il testo della pagina (bacheca). Il calendario segnato in Figma come «rimosso dalla revisione» non c'è.
- Dark: `pagina-sezione-bordeaux` sta con le sezioni invertite (#3d0d10), `card-team` usa la superficie #6b1f24; i riquadri sabbia diventano #3d0d10 da soli.
- Tolte le icone `img/team-*.svg` (non più usate).

### Tendina Temi (header)
- La voce «Temi» del menu apre la lista dei 10 temi (ordine ufficiale, simbolo 20 px + nome); ogni voce porta alla pagina del tema (es. Mondi possibili → `/tema/mondi-possibili/`).
- Le voci entrano a cascata (30 ms l'una, opacità e 8 px dall'alto); con «Ferma movimento» compaiono subito.
- Desktop: pannello sotto la voce, min 280 px, bordo bordeaux; Dark #6b1f24. Telefono: dentro il menu mobile, rientrate di 48 px. Esc chiude e torna sulla voce.

## 22. Header fisso, barra NABA, giorni e dark (2 dic 2026)

Figma: scheda «DS · 14c» nella pagina DS, componenti Header e Footer del UI kit aggiornati. Variabili nuove `base/bordeaux-profondo` e `color/bordeaux-profondo` = CSS `--moi-bordeaux-profondo: #3d0d10` (sostituisce tutti gli `#3d0d10` scritti a mano).

| Cosa | Regola |
|---|---|
| Header | `position: sticky` in cima (z-index 1030), ombra `0 6 24` inchiostro 14%; con `header-scorrimento` (custom.js, dopo 50px) `0 8 28` al 20%. Da loggati si ferma sotto la barra di WordPress |
| Header dark | filo chiaro 1px al 16%; scorrendo `0 8 28` nero al 55% |
| `--testata-altezza` | 60px telefono, 72px desktop: `scroll-padding-top` delle ancore, `top` del pannello filtri dell'archivio |
| Barra NABA (`piede-legale`) | fondo `--moi-bordeaux-profondo`, 24px sopra e sotto; dark: footer #561317, barra #3d0d10 |
| Giorni della Home | di nuovo le card di Figma: nome 36px, data, pattern `giorno-N.svg`; scorrono fino a 1199px, affiancate da 1200px. Non sono link (non c'è un elenco per giorno). Tolto il calendario compatto |
| Titolo della copertina in dark | `titolo-moi-2026.svg` è bordeaux: in dark `filter: brightness(0) invert(1)` |
| Card dark | bordo chiaro al 20%, ombra `0 12 32` nera al 50%; premuta: testo `#561317` sulla barra gialla |
| Copertine | 20 workshop hanno copertina e galleria dalle foto di Team Media («Foto per sito web», cartelle Teams); aggiunta Riot (ws95) |

Pagine Privacy, Cookie e Crediti non esistono ancora: finché mancano, i link non compaiono nella barra NABA.

## 23. Articoli con i testi, Il progetto come Figma 03, Archivio, Temi senza tendina (2 dicembre 2026)

**Testi degli articoli.** I 24 testi del team Copy (zip «Testi workshops») sono nel campo `descrizione` dei workshop; docenti nel ripetitore `docenti`; chi ha scritto il racconto nel campo `_moi_autore`; la versione inglese è conservata in `_moi_titolo_en` e `_moi_descrizione_en` per la futura copia EN. Correzioni evidenti: «Pesaro» → Pasero (Riot), «Marela» → Maresa Lippolis.

**Articolo (single-workshop.php), come «Pagina · Articolo · solo testo».** Ordine: «LETTURA N MIN · N BATTUTE», due paragrafi, fascia di moduli, un paragrafo, foto 16:9 con didascalia, il resto del testo. La citazione grande (`blockquote`, barra gialla di 4px) è solo una frase detta davvero, tra virgolette: esce dal paragrafo e il paragrafo continua sotto («Questo è ciò che ci racconta Asia…»), così il testo non si ripete. Firma dell'autore come nei giornali: «Testo di **Nome**» sotto i dati del workshop, con una linea sottile sopra. Desktop: griglia `articolo-griglia` con testo fino a 680px e colonna «Suggeriti» di 360px (due card); tablet due card affiancate sotto, telefono una sotto l'altra. I suggeriti scelgono prima i workshop con il racconto.

**Il progetto (Figma 03 desktop).** Idee su verde acqua `--moi-verde-acqua #1ebaab` (testo #561317), sezioni «Il testo» e «Racconti» rosa `--moi-rosa-editoriale #eca3c8` (`.pagina-sezione-rosa`), citazione con barra chiara ed etichetta, card dei temi bianche con angoli di 8px e bordo leggero, bianche anche nel tema scuro. Tema scuro: tutte le sezioni bordeaux.

**Card dei temi, stati.** Come le card «Esplora per tema» della Home: mouse sopra il nome si sottolinea, premuta diventa gialla, testo sempre bordeaux. Niente arancione e mai il blu dei link di Bootstrap (vale per `.edizione-tema`, `.tessera-tema` e i bottoni dell'Archivio).

**Archivio (template-archivio.php, pagina /archivio/).** Dalle tavole 05/06: apertura bordeaux con legenda (città, sito dell'edizione, su questo sito, in corso), riquadro «Edizione in corso 2026 Fantasia» con «Vai all'edizione» giallo, edizioni 2025–2018 su pannello bianco (bianco anche nel tema scuro), bollini città arancio Milano e verde acqua Roma, fascia rosa «Leggi i racconti». Icone a moduli in `img/icona-link-esterno.svg`, `icona-link-interno.svg`, `icona-in-corso.svg`, `bollino-citta.svg`. Siti collegati a workshop.naba.it (2025 Milano e Roma, 2024–2018). Temi letti dai siti: 2025 «Between what is and what could be», 2024 «Le intelligenze multiple»; 2018–2023 senza tema dichiarato, la riga non si scrive. Roma solo nel 2025: nel 2026 MOI è solo a Milano. Footer: niente Privacy e Cookie (non servono), resta Crediti se la pagina esiste. Archivio compare nel menu da solo, ora che la pagina esiste.

**Temi.** La tendina dell'header è tolta (header.php, js/custom.js, css/custom.css): la voce «Temi» porta alle card «Esplora per tema» della Home, ogni card apre la pagina del suo tema (es. /tema/mondi-possibili/).

## 24. Paginazione (2 dicembre 2026)

Nella ricerca (`archive-workshop.php`, `the_posts_pagination()`) i numeri di pagina sono caselle quadrate come i moduli del poster. CSS in `custom.css`, sezione «PAGINAZIONE».

| Stato | Aspetto |
|---|---|
| Numero | casella min 44×44, bordo bordeaux 1px, angoli 8px, 16/24 grassetto, fondo bianco |
| Pagina attuale (`.current`) | fondo bordeaux, numero bianco |
| Puntini (`.dots`) | senza bordo, non è un link |
| Mouse sopra | solo sottolineato, resta bordeaux (mai blu Bootstrap, mai arancio) |
| Premuto | fondo e bordo giallo, testo `#561317` anche in scuro |
| Tastiera | contorno bordeaux 3px, staccato 2px |

Riga allineata a sinistra come la griglia delle card, 8px tra le caselle, 48px sopra. In scuro i colori si invertono da soli con le variabili.

## 25. Articolo più ricco, Date, «Vai al contenuto» (2 dicembre 2026)

**Articolo** (`single-workshop.php`), in ordine: lettura · **attacco** · paragrafo · fascia di moduli · paragrafo · foto 16:9 · paragrafo · **coppia di foto** · paragrafi · **pellicola** · ultimo paragrafo · video · docenti · crediti.
- **Attacco:** primo paragrafo 20/30 (24/36 da tablet), prima frase in grassetto 700 bordeaux; se il paragrafo è una frase sola, grassetto fino alla prima virgola.
- **Grassetto nel testo** (`strong`): 700 bordeaux, per le parole che la redazione vuole far risaltare.
- **Coppia di foto:** con 4 foto o più, le prime due escono dalla pellicola e stanno affiancate nel testo (4:5, angoli 8, 8px tra loro sul telefono, 16px da tablet, 32/48px sopra e sotto).
- **Pellicola:** non chiude più la pagina; ha la testa «DAL WORKSHOP · N FOTO» (14/20 maiuscolo, modulo giallo 12px davanti) e dopo di lei l'ultimo paragrafo chiude il racconto.

**Home · Giorno per giorno:** card in riquadro `--moi-tenue` con angoli 8px; il pattern del giorno occupa il 55% basso della card, appoggiato al fondo.

**Archivio:** tolto «luglio 2019» (e il campo mese): ogni edizione ha solo anno, tema e link.

**«Vai al contenuto»:** nascosto finché non arriva il focus da tastiera, poi compare fisso in alto a sinistra sopra l'header (non lo spinge giù): giallo, testo `#561317`, 44px, angoli 8, contorno 3px.

**Regola:** ogni elemento che WordPress o l'accessibilità aggiungono (paginazione, skip link, focus, stati vuoti) si disegna nello stile MOI in tutti gli stati, chiaro e scuro, e va anche nei prototipi, nel DS e UI kit Figma e nel deck.

## 26. Archivio, rifinitura (2 dicembre 2026)

- **Temi passati:** letti dai siti delle edizioni. Dal 2019 al 2023 il sito non dichiara un tema (solo «Matter of Identity»): la riga resta senza tema, nessun testo inventato. Il 2018 si chiamava «NABA Rivista» e lo mostriamo.
- **Telefono, un solo sito:** `li.archivio-edizione-una` diventa una griglia 1fr | auto: anno a sinistra, «Apri il sito» a destra sulla stessa riga, il tema sotto. La lista è lunga circa la metà. Con due siti (2025) i bottoni restano in colonna.

## 27. Il progetto · sezione «Il testo» su due colonne (2 dicembre 2026)

Da 1200px `section.edizione-sezione-testo` è una griglia 1fr | 1fr con 96px tra le colonne: occhiello e titolo in alto su tutta la larghezza; a sinistra la citazione grande (32/40 extra grassetto, barra chiara 6px, etichetta 16px sotto); a destra firme, sintesi e «Leggi tutto il testo», che si apre nella stessa colonna. Telefono e tablet: tutto in colonna come prima. La frase della citazione è ancora un segnaposto da far scegliere al Team Copy.

## 28. Redazione · Contatti con i canali social (2 dicembre 2026)

La sezione Contatti diceva «scrivici sui canali social» ma non li mostrava, e il bottone portava a Il progetto. Ora sotto il testo ci sono tre bottoni `pagina-bottone` (Instagram, YouTube, TikTok, gli stessi indirizzi del footer) in `ul.contatti-social`: 8px tra loro, 24px sopra, icona a linee 20px con `stroke: currentColor` (segue il tema scuro). Sul telefono vanno a capo. Il resto della pagina (team, come lavoriamo, IA) non è cambiato.

## 29. Home in ordine di percorso, temi uguali ovunque, suggerimenti di ricerca (2 dicembre 2026)

**Home, ordine (user journey):** copertina (cos'è) → **Esplora per tema** (scegli cosa leggere; la voce «Temi» del menu porta qui, `#temi`) → Ultimi racconti (cosa c'è di nuovo) → Giorno per giorno (quando; le card non sono link, quindi in fondo). Tolta la fascia di moduli doppia prima del footer.

**Card dei temi, una sola:** Il progetto usa la stessa `card-tema` della Home (simbolo che gira e si rimpicciolisce, nome sottolineato, premuta gialla con simbolo «premuto») sullo stesso fondo sabbia. Eliminata la card `edizione-tema`.

**Il progetto, colori:** bordeaux (apertura) → bianco con idee verde acqua → rosa solo per «Il testo» → sabbia per i temi (come in Home) → bianco per «Leggi i racconti». Nuovo `pagina-bottone-pieno` su fondo chiaro: bordeaux con testo chiaro (in scuro si inverte da solo).

**Suggerimenti di ricerca:** «SUGGERIMENTI» 12/16 maiuscolo; sotto ogni titolo il tema con il suo quadratino 16px (`img/tema-NN.svg`, ordine ufficiale dei temi in `js/custom.js`); «Vedi tutti i risultati · N →» è un bottone pieno bordeaux alto 48px, angoli 8, mai blu; mouse sopra sottolineato, premuto giallo.

## 30. Archivio come il menu, card team, niente filetti (2 dicembre 2026)

**Archivio, righe:** niente filetti, né orizzontali né verticali, e niente spazio tra le righe (in scuro mostrerebbe il fondo come una riga). Ogni edizione ha angoli 8px. Mouse sopra o focus: un blocco bordeaux #561317 entra da sinistra (`scaleX` 0→1, 0.3s, `var(--moi-curva)`, come il menu) e il testo diventa bianco. Premuta: il blocco è arancio e il testo #561317. L'edizione in corso resta il suo riquadro, con 8px sotto.

**Archivio, entrata (cronologia a ritroso):** le righe scendono dall'alto una dopo l'altra, dalla più recente alla più vecchia (`--i` × 70ms). Principi usati: anticipazione (partono 24px sopra e un po' schiacciate, `scaleY(.96)`), slow in/slow out con un piccolo rimbalzo (`cubic-bezier(.2,.9,.3,1.15)`, 0.6s), follow-through (tema e bottone arrivano 80ms dopo l'anno), staging (una riga alla volta). Con «riduci movimento» o il pulsante pausa non si muove nulla.

**Testata:** la luna (tema scuro) sta prima della lingua: telefono luna · IT · cerca · Menu; desktop ricerca · cerca · luna · IT.

**Card team:** mai arancio. Mouse sopra: nome sottolineato, simbolo che si rimpicciolisce e gira (`scale(.8) rotate(90deg)`, 0.4s). Premuta: gialla, testo #561317, simbolo fermo. Uguale in chiaro e in scuro.

**Suggerimenti di ricerca:** tolta la barra a sinistra e la riga sotto ogni voce; la voce scelta è un blocco giallo con angoli 8px, 4px tra le voci.

## 31. Tema scuro: il verde acqua profondo al posto della sabbia; Il progetto ricolorato (2 dicembre 2026)

**Secondo colore del tema scuro:** dove nel chiaro c'è la sabbia (`--moi-sabbia`: temi in Home e Il progetto, sezioni in evidenza, riquadri della Redazione, nessun risultato), nel tema scuro ora c'è il **verde acqua profondo #0e3f3b**, non più un bordeaux appena più scuro che non si distingueva. È il verde acqua del brand portato al buio, complementare al bordeaux: testo chiaro #f9f1f2 a 10.9:1, card bordeaux #6b1f24 sopra ben staccate.

**Il progetto:** un solo colore forte per sezione. Le tre idee non sono più blocchi verde acqua pieni: fondo tenue (in scuro superficie bordeaux) con il numero in un quadratino verde acqua 48px. «Il testo» resta rosa; in scuro diventa il rosa scuro #712d46 (prima spariva nel fondo). Temi su sabbia (in scuro verde acqua profondo). Sequenza scura: bordeaux → bordeaux → rosa scuro → verde acqua profondo → bordeaux.

**Correzione (2 dicembre 2026):** il verde acqua profondo accanto al bordeaux ricordava il Natale. Nel tema scuro la sabbia diventa invece la **sabbia di notte #3f2e2a**: la stessa sabbia portata al buio, un marrone caldo e neutro. Si stacca dal fondo bordeaux per tono e saturazione, senza fargli concorrenza; testo chiaro 12.7:1. Il verde acqua resta solo come accento (quadratini dei numeri di Il progetto). Sequenza scura di Il progetto: bordeaux → rosa scuro → sabbia di notte → bordeaux.

**Scelta definitiva (2 dicembre 2026):** né verde (con il bordeaux faceva Natale) né marrone. Nel tema scuro la sabbia diventa il **corallo #ef5457**, il colore di «Corpi, suoni, spazi»: è nella palette ed è caldo come il bordeaux. Sul corallo il testo è bordeaux profondo #3d0d10 (5.4:1; il chiaro arriverebbe solo a 3.2:1). Le card sopra (temi, racconti, team) restano superfici bordeaux #6b1f24 con testo chiaro. Regola in `custom.css`: «TEMA SCURO · SEZIONI CORALLO».


## Revisione del 2 dicembre 2026 · illustrazioni e navigazione

Archivio: la legenda iniziale è sostituita dal campo modulare delle altre aperture, con la stessa animazione e gli stessi controlli per fermare il movimento. Le annate entrano in 900 ms, distanziate di 110 ms; i contenuti interni in 750 ms con un ulteriore ritardo di 80 ms. La riga 2026 resta bianca; le altre annate si colorano di corallo al passaggio del mouse o al focus. Il focus dei link è bordeaux profondo sulla riga attiva.

Redazione: rimosso l’indice interno. Il progetto e Come lavoriamo: i tre numeri decorativi sono sostituiti da campi quadrati composti con i moduli dell’identità. Le etichette testuali restano presenti e le immagini sono decorative (`alt=""`). I cinque giorni informativi sono rimossi dalla home, raggiunta dalla voce Temi; il resto della home è invariato.

### Linguaggio dei sei campi dei team

| Team | Composizione | Relazione con il lavoro |
|---|---|---|
| Copy | Alternanza di moduli in una griglia piena 3 × 3 | Collegare parole e passaggi del racconto |
| Social | Centro e moduli periferici in una griglia piena 3 × 3 | Diffusione e scambio |
| Media | Cornici laterali e asse centrale | Selezione e inquadratura |
| Motion | Variazione diagonale in un campo di moduli | Ritmo e trasformazione |
| Web | Due bande collegate da un asse orizzontale | Relazioni tra contenuti |
| Supervisori | Campo di moduli con un centro comune | Coordinamento dei contributi |

Sorgenti: `img/team-modulo-*.svg`, ottenuti componendo i moduli esistenti, senza simboli letterali di strumenti. Dimensioni: 112 px sulle card desktop, 88 px su mobile; 96 px nelle sezioni di testo.

### Verifiche svolte

Controllate 20 pagine (home, progetto, redazione, archivio, sei team e dieci temi) a 390 px in modalità scura; nessuno sbordamento orizzontale. A 1280 px, controllo dei testi su superfici uniformi: nessun contrasto sotto 4,5:1 per testo ordinario o 3:1 per testo grande tra gli elementi misurabili. Questo controllo non copre testi su immagini o sfondi compositi né certifica l’accessibilità completa. Verificati anche la riga 2026 attiva, il focus dei link e il comando Ferma movimento. Corretta la X del campo ricerca scuro. Sintassi PHP e `git diff --check` verificati.

La palette scura corrente include la modifica concorrente al corallo registrata nei commit f7521af e 62ecd9a; questa revisione la conserva.

## 32. Archivio: corallo al passaggio, righe raccolte, temi in maiuscolo (2 dicembre 2026)

- Mouse sopra / focus: il blocco che entra da sinistra è **corallo #ef5457** (il bordeaux si confondeva con il fondo), testo bordeaux profondo #3d0d10 (5.4:1). Premuta: arancio, testo #561317.
- Desktop: le righe sono larghe al massimo 1200px e centrate, 48px tra anno, tema e bottoni: niente vuoto in mezzo.
- Il tema di ogni edizione è extra grassetto maiuscolo come FANTASIA (18/24, desktop 24/32).
- Date delle edizioni passate: i siti non le indicano (solo Roma 2025: 24–28 novembre), quindi non sono scritte.

## 33. Simboli dei team, Redazione, filtri in scuro, animazioni (2 dicembre 2026)

- **Simboli dei team** (`img/team-modulo-*.svg`): sempre una griglia 3×3 di moduli piena, tutto il quadrato occupato (niente moduli sparsi o caselle vuote). Ogni team ha due moduli dell'identità in una composizione sua: Copy scacchiera (righe di testo), Social un modulo al centro della rete, Video colonne (fotogrammi), Motion diagonale (movimento), Web righe (una pagina), Supervisori cornice (tiene insieme).
- **Redazione:** tolta la sezione «Intelligenza artificiale».
- **Bottoni su sabbia / corallo** (Contatti): a riposo pieni bordeaux #561317 con testo chiaro; mouse sopra arancio; premuto giallo che si schiaccia (scale .96). I tre stati si distinguono a colpo d'occhio.
- **Pannello filtri, tema scuro:** arancio bruciato #8a3a12 (nel chiaro è il grigio neutro su bianco): si stacca dal bordeaux senza prevalere, testo chiaro 7.2:1.
- **Archivio:** il pannello bianco è largo al massimo 1200px e ogni riga lo occupa tutto, così il blocco corallo arriva ai bordi del bianco. L'edizione in corso non ha il blocco.
- **Animazioni:** due sole curve, come la splash. `--moi-curva` (ease-in-out) per tutti i passaggi di stato (hover, premuto, menu); `--moi-curva-rimbalzo` (il «pop» easeOutBack dei moduli della splash) per le entrate: righe dell'Archivio, moduli dei temi e dei team, campo dell'intestazione. Tutte le transizioni senza curva ora usano `--moi-curva`. Con «riduci movimento» o «Ferma movimento» nulla si muove.

Aggiornamento finale: conservate e ricontrollate le modifiche concorrenti del commit f77c928 (campi pieni 3 × 3, rimozione della sezione IA, riga 2026 bianca anche al passaggio, curve del movimento).

## 34. Icone fatte apposta per i team e per Come lavoriamo; Archivio bordeaux / corallo (2 dicembre 2026)

- **Icone:** non più collage di moduli. Ogni team e ogni passo ha un'icona sua: un solo quadrato 96px colorato, disegnato su una griglia 8×8 di caselle da 12px (lo stesso linguaggio a pixel dei moduli), solo colori del brand.
  - `team-icona-copy` giallo: righe di testo e cursore · `social` corallo: quattro nodi attorno a un centro · `video` (Media) verde acqua: inquadratura con il play · `motion` arancio: un quadrato che si sposta lasciando la scia · `web` rosa: finestra del browser con blocchi di pagina · `supervisori` sabbia: cornici una dentro l'altra.
  - `passo-icona-aula` giallo: l'occhio che osserva · `intervista` corallo: due fumetti che si rispondono · `revisione` verde acqua: la spunta.
- **Archivio, passaggio del mouse:** nel tema chiaro blocco **bordeaux** #561317 con testo bianco (14:1); nel tema scuro blocco **corallo** #ef5457 con testo bianco (3.2:1, valido per anno e tema grandi e in grassetto). Premuto arancio. Correzione della sezione 32.

**Correzione filtri (2 dicembre 2026):** l'arancio bruciato prevaleva sulle card. Nel tema scuro pannello e colonna dei filtri sono il **bordeaux profondo #3d0d10**, un gradino sotto il fondo, come il grigio è un gradino sotto il bianco nel chiaro. Corretto anche un errore: con i filtri chiusi le card si stringevano (restava un `width: 25%` del vecchio layout a righe); ora la larghezza la decide la griglia.


## Il progetto · copy per il sito e citazione senza cornice

La pagina racconta direttamente il tema di MOI: osservare, immaginare, dare forma. Eliminati i riferimenti al documento sorgente dal testo pubblico e la bibliografia dell’approfondimento. La citazione conserva le parole originali ed è attribuita a Guido Tattoni e Simone Domenico Liscio, senza badge né filetto. Il titolo della sezione è «Dentro un’altra possibilità».

Desktop: citazione e introduzione affiancate; l’approfondimento si apre sotto entrambe, con testo largo al massimo 68ch. Mobile e tablet: sequenza su una colonna. I titoli interni sono fra 24 e 32 px. Verificati 390, 768 e 1280 px, apertura del details e modalità chiara/scura.

Il contenuto esteso della pagina WordPress è conservato anche in `docs/testi/il-progetto.html`: va inserito nel contenuto di «Il progetto» in fase di trasferimento del sito; il solo aggiornamento del tema non modifica il database.

## 35. Il progetto: icone fatte apposta per le tre idee (2 dicembre 2026)

Al posto dei collage di moduli, tre icone su misura con lo stesso linguaggio di quelle dei team (quadrato 96px, griglia 8×8 da 12px, colori del brand): `idea-icona-osservare` verde acqua, una lente che ingrandisce un dettaglio giallo · `idea-icona-immaginare` rosa, una nuvola con un'idea magenta al centro · `idea-icona-forma` corallo, pezzi giallo, bordeaux, arancio e verde acqua che si incastrano in un blocco.

**Il progetto (2 dicembre 2026):** tolto l'indice della pagina (Il tema · Il «come se» · Dieci temi · Racconti) sotto l'apertura: la pagina è corta e si legge scorrendo.

## 36. Allineamento del testo sul telefono (2 dicembre 2026)

Regola: tutto il testo da leggere è **a bandiera a sinistra**, mai giustificato; centrato solo dentro i bottoni e nel contatore delle foto; a destra solo la data della copertina (Figma). Controllate da mobile (375px) Home, Il progetto, Redazione, pagine dei team, Archivio, Racconti, pagina del tema, articolo, ricerca e 404: nessun testo centrato o giustificato. Un solo margine sinistro per tutto il sito, **16px**: le fasce delle pagine dei team erano a 24px, ora sono allineate al resto.


## 37. Filtri per area e per giorno, gruppi comprimibili (3 dicembre 2026)

- **Area:** la tassonomia `tipo` (già registrata, vuota) ora si chiama «Area» in admin e nel pannello. Lo slug resta `tipo`, così indirizzi e codice esistenti non cambiano. Le aree (Animazione e motion, Moda e abito, Performance e corpo…) e la loro assegnazione ai workshop vanno inserite dall'admin.
- **Giorno:** tassonomia nuova `giorno` in `functions.php`, con 5 termini: Lunedì 30 nov … Venerdì 4 dic, slug = data (`2026-11-30`), così escono in ordine. Un workshop su più giorni li riceve tutti. Il campo testo «date» resta per la card. Per ora nessun workshop ha un giorno: il gruppo compare quando almeno uno è assegnato.
- **Ordine dei gruppi:** Area, Giorno, Tema. Ogni numero nei chip tiene conto di tutti gli altri filtri attivi.
- **Gruppi comprimibili** (`.archivio-gruppo`): ogni gruppo è una riga tra due linee bordeaux. Il titolo è un `button` dentro l'`h3`, largo quanto la riga e alto almeno 60px, con `aria-expanded` e `aria-controls`. A destra c'è la parola «Mostra» o «Chiudi» scritta per esteso, accanto a un cerchio con + o −. Al passaggio del mouse il cerchio si riempie di bordeaux. Da chiuso, il filtro scelto compare accanto al nome (« · Giovedì 3 dic»). Si apre da solo il gruppo con un filtro scelto. Senza JavaScript i chip si vedono sempre e «Mostra/Chiudi» resta nascosto.

## 38. Pagina Temi (3 dicembre 2026)

Prima la voce «Temi» del menu portava alla sezione `#temi` della homepage, sotto la copertina «Matter of Identity»: sembrava la home e la funzione non si capiva. Ora c'è una pagina a sé, `/temi/` (template `page-templates/template-temi.php`, «MOI Temi»):
- **Intestazione come la Redazione:** fondo bordeaux, occhiello «MOI 2026 · Dieci strade», H1 «Temi», una frase che dice cosa fare («Scegline uno per leggere i racconti dei suoi workshop»), campo di moduli decorativo. Niente copertina.
- **I dieci temi:** gli stessi riquadri della homepage (`card-tema`), con sotto al nome quanti racconti ha il tema (`.card-tema-racconti`, 14/20 normale, non si sottolinea con il nome).
- Menu (`moi_voci_principali()`) e pagina 404 portano a `/temi/`; se la pagina non esiste tornano a `/#temi`. La sezione dei temi resta anche nella homepage.


## 39. Filtro Docente e Ordina (3 dicembre 2026)

- **Docente:** quarto gruppo comprimibile, tra Giorno e Tema. I nomi vengono dal ripetitore «docenti» di ogni workshop pubblicato (`moi_docenti_dei_workshop()` in `functions.php`), in ordine alfabetico. Lo stesso nome scritto in due workshop diventa un solo chip. Il chip porta a `?docente=nome-cognome`. I nomi segnaposto dei workshop non pubblicati (come «Tizio Caio») non compaiono.
- **Ordina:** sulla riga del numero di racconti, a destra: «Ordina: A–Z · Più recenti». Sono due link, quindi funzionano anche senza JavaScript, e tengono i filtri attivi. Quello in uso ha `aria-current`, è in grassetto e ha un quadratino giallo di 8px davanti. L'ordine predefinito resta A–Z. «Ordina» non c'è nella ricerca (lì l'ordine è per pertinenza) né quando c'è un solo racconto.

## 40. Filtri senza filetti, pagina Temi più chiara, caselle dell'Archivio (3 dicembre 2026)

**Filtri: ogni gruppo è un riquadro, non una riga tra due filetti.**
- Ogni gruppo è un riquadro bianco sul grigio del pannello, con angoli di 8px e 8px tra un riquadro e l'altro. È lo sfondo comune a dire che quei chip vanno insieme (Gestalt, regione comune).
- Il bottone del titolo è alto 64px e occupa tutto il riquadro.
- **Ordine secondo il percorso di chi visita:** Giorno, Tema, Area, Docente. Durante la settimana la prima domanda è «cosa c'è oggi?». Il Docente va per ultimo: è la lista più lunga e si trova anche con la ricerca (legge di Hick).
- **Da chiuso, sotto il nome** c'è cosa contiene il gruppo («26 docenti», grigio 14/20) oppure il filtro scelto (bordeaux grassetto). Riconoscere è più facile che ricordare.
- **Apertura:** si aprono i gruppi con un filtro scelto. Se non c'è nessun filtro, si apre il primo, così si vede subito cosa sono i chip (svelamento progressivo, ma senza nascondere tutto).

**Pagina Temi**
- Sotto l'intestazione: H2 «Scegli un tema» e due passi numerati in moduli gialli di 32px («Scegli il tema che ti incuriosisce» · «Leggi i racconti dei suoi workshop»). Dicono cosa fare e cosa succede dopo il clic.
- **Riquadri grandi `card-tema-grande`**, una colonna sul telefono e due da 768px:
  - simbolo 48px e nome 20/28;
  - «Tra i workshop» con due titoli veri del tema, che fanno capire cosa c'è dentro prima di cliccare;
  - in fondo l'azione «Vedi i N racconti →».
- Tutto il riquadro è un solo link, con contorno bordeaux di 1px (legge di Fitts).
- Stati: hover con il testo sottolineato, la freccia che si sposta di 4px e il simbolo che gira; premuto giallo; focus con un anello di 3px.

**Archivio**
- Ogni anno è una casella con un contorno bordeaux di 1px e angoli di 8px; tra una casella e l'altra ci sono 12px.
- L'edizione in corso ha un contorno di 2px. Il pannello resta bianco anche nel tema scuro.

## 41. Giorni in Home, aree e giorni assegnati ai workshop (3 dicembre 2026)

**Home · Giorno per giorno.** La sezione torna in fondo alla Home, dopo «Ultimi racconti», con il titolo visibile «Giorno per giorno».
- Cinque card `a.card-giorno`: nome del giorno 36/44, data per esteso («30 novembre») e un'etichetta bianca «32 racconti →».
- Ogni card porta all'archivio filtrato su quel giorno: `/workshop/?giorno=2026-11-30#archivio`. È lo stesso filtro «Giorno» dei racconti, quindi Home e archivio parlano la stessa lingua.
- Il numero viene dal termine «giorno». Se un giorno non ha racconti, la card resta un `div` senza link (nessuna promessa falsa).
- Stati: hover e tastiera con il nome sottolineato, la freccia che avanza di 4px e il pattern che scende di 8px; premuto giallo. Con «Ferma movimento» non si sposta niente.
- Telefono e tablet: la fila scorre col dito. Desktop: cinque card affiancate.

**Giorni dei workshop.** Assegnati agli 80 workshop dal timetable ufficiale (Starter kit, `timetable.pdf`). Sono 5 termini, nomi per esteso («Lunedì 30 novembre»): lunedì 32, martedì 46, mercoledì 36, giovedì 44, venerdì 30 racconti. Un workshop sta in tutti i giorni in cui si svolge (turni di 2 giorni, calendari speciali, team su tutta la settimana).

**Aree (architettura dell'informazione).** La tassonomia `tipo` (etichetta «Area») ora ha 15 aree. I temi dicono *di che idea parla* un workshop, le aree *che cosa si fa*: sono due modi diversi di cercare, per questo stanno in due gruppi.
- **Etichette nella lingua di chi sceglie un workshop**: discipline e mestieri, non concetti («Tipografia e lettering», non «Segno»).
- **Due parole per area**, una più stretta e una più larga, così l'area copre i casi vicini senza crescere di numero.
- **Modello a faccette** (database), non gerarchico: un workshop ha 1 o 2 aree; nessuna sotto-area.
- **15 aree, sotto il limite che si scorre a colpo d'occhio** in un gruppo comprimibile; nessuna area è vuota, la più piccola ha 3 workshop.

| Area | Workshop |
|---|---|
| Design e spazi | 15 |
| Arte e fotografia | 13 |
| Moda e abito | 10 |
| Performance e teatro | 10 |
| Editoria e scrittura | 9 |
| Illustrazione e fumetto | 7 |
| Tecnologia e dati | 7 |
| Materiali e artigianato | 6 |
| Natura e sostenibilità | 6 |
| Brand e comunicazione | 5 |
| Cinema e video | 5 |
| Suono e musica | 4 |
| Animazione e motion | 3 |
| Carriera e professione | 3 |
| Tipografia e lettering | 3 |

La classificazione è una proposta fatta dai titoli e dai testi dei workshop: va riletta dalla redazione. Si corregge da WordPress, nella scheda del workshop, riquadro «Aree».

## 42. Copertine animate, giorni in alto, Archivio leggibile, tema scuro senza bianco (3 dicembre 2026)

**Una sola copertina per le pagine** (Redazione, Temi, Il progetto, Archivio, 404): `pagina-intestazione`.
- Desktop (da 1200px): due colonne uguali, testi a sinistra e illustrazione a destra, centrati in altezza; alta almeno 440px, 80px sopra e sotto, 64px ai lati. H1 64/72.
- Telefono e tablet: testi sopra, illustrazione sotto in una striscia che arriva ai bordi (120px telefono, 160px tablet).
- Archivio ora ha occhiello e frase come le altre pagine.

**Illustrazione a moduli** (`inc/intestazione-moduli.php`, classi `intestazione-moduli`, `intestazione-modulo`). È un SVG dentro la pagina, fatto con i 13 moduli dell'identità. Così ogni modulo si anima da solo e i colori restano giusti nel tema scuro. Solo decorazione (`aria-hidden`).
- `campo`: moduli grandi vicino all'angolo in alto a destra, polvere lontano. Un `seme` diverso per pagina: Redazione 3, 404 5, Temi 7, Archivio 11.
- `moi` (Il progetto): la scritta MOI in moduli, molto più grande di prima (tutta la colonna destra), con la polvere intorno.
- **Movimento, i 12 principi:**
  - staging: prima la massa, poi l'onda;
  - anticipation: il modulo parte piccolo e girato di −90°;
  - squash & stretch ed exaggeration: arriva al 115%, poi 95%, poi si assesta;
  - follow-through e overlapping action: ritardi sovrapposti, la polvere per ultima;
  - slow in / slow out: curva MOI;
  - arcs: crescita e rotazione insieme;
  - secondary action: a lettura iniziata, alcuni moduli simmetrici girano di un quarto ogni 5–12,5s;
  - le lettere di MOI cadono, si allungano cadendo e si schiacciano toccando terra.
- Con «Ferma movimento» o «riduci movimento» tutto è fermo al suo posto.

**Home · Giorno per giorno sale subito dopo la copertina.** Durante la settimana la prima domanda è «cosa c'è oggi?».
- Gerarchia della card: «Oggi» (etichetta gialla in alto a destra, `aria-current="date"`), poi il titolo H3 con il giorno 36/44 e la data 18/24, poi in fondo l'azione «N racconti →».
- Il giorno in corso ha il fondo giallo tenue e un contorno giallo di 2px.
- Il pattern è stampato nella pagina (`card-giorno-moduli`, colore `--colore-giorno`).
- Tema scuro: superficie #6b1f24 con filo chiaro e ombra; moduli al 75%; il lunedì ha i moduli chiari.

**Card dei temi** (`card-tema`, Home e Il progetto): freccia a quadratini dell'identità a destra (`card-tema-freccia`).
- Stati: a riposo al 64%; mouse e tastiera piena e avanti di 4px; premuta ferma sulla card gialla.
- Tablet: la freccia va in basso a destra.

**Archivio**
- Niente pannello bianco dietro: le caselle stanno sul fondo della pagina.
- Griglia fissa: icona · anno · tema · siti. Tablet 48 · 128 · 1fr · auto; desktop 56 · 160 · 1fr · auto, 32px tra le colonne. 16px tra le caselle, alte almeno 120px su desktop.
- Telefono: icona e anno sulla prima riga (con il bottone, se c'è un solo sito), poi il tema, poi i siti.
- **Icone degli anni** (`img/anno-2018.svg … anno-2026.svg`): piccoli disegni ridisegnati che ricordano l'identità di ogni edizione (è un test, non sono i loghi):

  | Anno | Icona |
  |---|---|
  | 2026 | modulo stella |
  | 2025 | righe blu |
  | 2024 | forme geometriche nere |
  | 2023 | raggi pop |
  | 2022 | pillole magenta e verdi |
  | 2021 | triangolo su grigio |
  | 2020 | onde rosa su blu notte |
  | 2019 | archi viola su verde acqua |
  | 2018 | barre e onda viola |

- Edizione in corso: fondo giallo tenue e contorno di 2px.
- **Tema scuro, niente bianco:** caselle #6b1f24 con filo chiaro e testo chiaro. Edizione in corso bordeaux profondo con contorno giallo. Bottoni dei siti bordeaux con filo chiaro. Le icone a fondo bianco diventano scure. Passaggio del mouse corallo con testo #3d0d10.

**Tema scuro, ovunque**
- L'header ha sempre il filo chiaro e un'ombra nera piena, anche in cima alla pagina.
- Niente bianco puro nei componenti F7: `riquadro`, `tessera-tema`, `bottone-chiaro` e `filtro-lingua-chip` diventano superfici #6b1f24. I bottoni principali sono chiaro rosato #f9f1f2.
- Corretti tre errori di leggibilità:
  - il chip del filtro scelto era bordeaux su bordeaux; ora è giallo;
  - `riquadro-link` era bordeaux su bordeaux;
  - il bottone «Leggi i racconti» era bianco puro.

**Controllo di tutte le pagine** (3 dicembre 2026): 19 indirizzi, chiaro e scuro, 1440 e 390px.
- Controllati: immagini rotte, `alt`, id doppi, un solo H1, link senza nome, scorrimento orizzontale, contrasto WCAG del testo, fondi bianchi nel tema scuro.
- Restano solo falsi allarmi: la voce attiva del menu ha il giallo in un `::before`, che il controllo non legge.


## 43. Tono di voce «Fantasia» e finestra dei team (3 dic 2026)

**Tono di voce.** Resta valida la sezione 15 (chiaro, preciso, cordiale senza confidenza). Il concept dell'edizione, *Fantasia* dentro *Matter of Identity*, aggiunge tre scelte:
- **Concreto prima che astratto.** Si parte da cose che si vedono e si toccano: mani, materiali, gesti, aule, errori. La fantasia si racconta mostrando che cosa produce, non con aggettivi.
- **La redazione dice «noi».** Chi scrive è dentro le aule («Entriamo nelle aule mentre il lavoro succede»). Chi legge viene invitato con un verbo chiaro («scegline una», «apri un team»).
- **Ritmo breve, un'immagine per frase.** Frasi di 10–20 parole, al massimo una piccola immagine per frase («Ogni tema è una strada dentro la fantasia»). Le domande solo se sono domande vere a cui il testo risponde.
Restano vietati punti esclamativi, «viaggio», «esperienza immersiva», terne di aggettivi. I nomi dei temi, i titoli dei workshop, le citazioni e i microtesti dell'interfaccia non cambiano. Home e racconti restano del Team Copy.

**Testi riscritti.** Redazione (apertura, descrizioni dei team, tre passi del metodo, contatti), Temi (apertura), Il progetto (apertura, tema in breve, idee, dieci temi, racconti), Archivio (apertura, chiusura), 404 («Questa pagina è rimasta un'idea»), pagina del tema (sommario di Futuri artificiali, altri temi). L'inglese (languages/en_US.po) va aggiornato da chi insegna: finché manca, le frasi nuove compaiono in italiano anche nella versione inglese.

**Finestra del team** (Redazione, `.team-finestra`, `<dialog>`). Le card dei team aprono una finestra; le pagine dei team sono nel cestino. Tre livelli: chi è il team (simbolo 64, nome, cosa fa), quante persone, le persone come schede senza filetti (fondo #f7f1f3, scuro #561317; una colonna sul telefono, due dal tablet). Ogni persona ha un'icona: uno dei 13 moduli con una coppia di colori dell'identità, scelta dal nome (sempre la stessa, mai due uguali nello stesso team). Instagram sotto il nome, con la freccia obliqua a pixel. Movimento: fondo che sfuma, finestra che sale e si assesta, simbolo che gira, schede in sequenza ogni 45 ms, icone che crescono a scalini; uscita in 220 ms. Esc, «×» e clic fuori chiudono; il focus va alla finestra e torna alla card.
