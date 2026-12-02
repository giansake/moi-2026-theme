# MOI 2026 · Design system per chi sviluppa

Riassunto del design system Figma (pagina **02 · Design system e UI kit**) tradotto in codice per il tema WordPress.
Le misure sono in **px** (come in Figma) e in **rem** (1rem = 16px, quindi rem = px ÷ 16).

**Indice**
1. [Come si usa](#1-come-si-usa)
2. [Colori](#2-colori)
3. [Tipografia](#3-tipografia)
4. [Spazi, griglia e breakpoint](#4-spazi-griglia-e-breakpoint)
5. [Ombre, raggi e movimento](#5-ombre-raggi-e-movimento) (con light e dark mode)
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

### Light e dark mode

Stessi ruoli, due modi (Figma: collezione **MOI26 Tokens**, modi *Light* e *Dark*). Oggi il sito usa solo Light.
Il rosa (carta) non si usa mai come sfondo o testo: al suo posto la sabbia.

| Ruolo | Light (oggi) | Dark | Contrasto |
|---|---|---|---|
| Sfondo pagina | bianco | bordeaux | — |
| Testo, bordi, anello focus | bordeaux | sabbia | 14 : 1 · 10.7 : 1 |
| Sezioni in evidenza | sabbia, testo inchiostro | inchiostro, testo sabbia | 10.5 : 1 |
| Testo secondario | inchiostro 60 (solo su bianco) | `#c4b2ae` | 6.2 : 1 · 8 : 1 |
| Linee | `#e8dcdf` | `#7a3a3f` | — |
| Card, hover, premuto, colori dei temi | uguali nei due modi | | |

Quando si attiverà il dark: `@media (prefers-color-scheme: dark)` che cambia solo i valori delle variabili `--moi-*`, mai le regole dei componenti.

### Stati dei simboli dei temi

| Stato | Aspetto | File e CSS |
|---|---|---|
| Riposo | colori del tema | `img/tema-NN.svg` · `.simbolo-riposo` |
| Hover e tastiera | si rimpicciolisce al 50% mentre ruota di un quarto, 0.4s, `var(--moi-curva)`; togliendo il mouse torna grande | `transform: scale(0.5) rotate(90deg)` |
| Premuto | fondo giallo; forma principale bordeaux, forme secondarie rosa `#F182B3`; il quadrato di fondo sparisce (09: il quadratino centrale prende il colore del fondo) | `img/tema-NN-premuto.svg` · `.simbolo-premuto` (si vede con `:active`) |

Il rosa insieme al bordeaux si usa **solo** qui, nello stato premuto su giallo: il simbolo è decorativo (`alt=""`) e il nome del tema è sempre scritto accanto.

---

## 6. Componenti: dove stanno e come sono fatti

| Componente Figma | File | Classi principali | Misure chiave |
|---|---|---|---|
| 3 Organismi/Header/Desktop · /Mobile | `header.php` | `.testata` `.testata-barra` `.testata-logo` `.testata-voci` `.testata-lingue` `.testata-bottone` | barra 60px (3.75rem) → 72px (4.5rem) da 1200; lati 16 → 32 → 48px; bottoni 44px (2.75rem) |
| 3 Organismi/Navigazione/Menu desktop · 1 Atomi/Navigazione/Voce di menu | `header.php` | `.testata-menu` `.testata-voci` | voce alta 40px (2.5rem), padding 8/12px, gap 16px; hover e focus: **scia arancio** che passa da una voce all’altra (`.testata-voci-scia`, bordo davanti 220 ms, coda 380 ms + 40 ms: si allunga e si ricompatta), sale dal basso all’entrata e scende all’uscita; premuto giallo; attuale e voce cliccata: **blocco giallo che sale dal basso** (`::before`, `scaleY` 0 → 1, 300 ms), niente riga; con `.movimento-fermo` solo il cambio di colore |
| 3 Organismi/Navigazione/Menu mobile aperto | `header.php` + `js/custom.js` | `.menu-mobile` `.menu-mobile-velo` `.menu-mobile-chiudi` `.menu-mobile-voci` `.menu-mobile-lingue` | voce 56px (3.5rem), rientro 24px; attuale: barra 4px |
| 2 Molecole/Campo di ricerca | `header.php` + `js/custom.js` | `.testata-ricerca` `.campo-ricerca` `.campo-ricerca-testo` `.campo-ricerca-invia` | si apre **allungandosi dalla lente** verso sinistra (0,3 s, curva del brand): il menu resta visibile e al massimo si sposta un po'. Larga 360px (22,5rem) sul tablet e 400px (25rem) su desktop; sul telefono scende sotto l'header a tutta larghezza; campo e bottone 44px (2,75rem); focus 3px staccato di 2px; etichetta `visually-hidden` |
| 3 Organismi/Footer | `footer.php` | `.piede` `.piede-fascia` `.piede-colonne` `.piede-titolo` `.piede-elenco` `.piede-ferma` `.piede-legale` | fascia 72px (4.5rem); padding 40/16 → 48/32 → 48/64px |
| 3 Organismi/Evidenza/Copertina | `page-templates/template-home.php` | `.home-copertina` `.home-copertina-titolo` `.home-copertina-workshop` | da 768px poster in scala: `--u: calc(100cqw / 834)` (tablet), `/ 1440` (desktop) |
| 2 Molecole/Card/Giorno | `template-home.php` | `.card-giorno` `.card-giorno-pattern` `.card-giorno-nome` `.card-giorno-link` | alta 288px (18rem), padding 24px |
| 2 Molecole/Card/Workshop | `template-home.php`, `snippets/card-workshop.php` | `.card-racconto` `.card-racconto-immagine` `.card-racconto-barra` `.card-racconto-titolo` `.card-racconto-docenti` `.card-racconto-simbolo` | immagine 240px (15rem), barra 96px (6rem), bordo 1px; sotto il titolo **solo i docenti** (2 o più: separati da virgola, una riga con i puntini) |
| 1 Atomi/Etichetta tema (tessera) | `template-home.php` | `.card-tema` `.card-tema-simbolo` `.card-tema-nome` | simbolo 32px (2rem); mobile nome accanto, tablet su 2 righe, desktop 18px (1.125rem) con le maiuscole allineate al bordo alto del quadratino (`text-box: trim-both cap alphabetic`); premuto: fondo giallo |
| 1 Atomi/Simbolo tema | `template-home.php` | `.simbolo-riposo` `.simbolo-premuto` | 96px (6rem) nella card, 32px (2rem) nella tessera; 3 stati |
| 1 Atomi/Navigazione/Torna su | `template-home.php` + `js/custom.js` | `.torna-su` `.torna-su-visibile` `.torna-su-parte` | 48px (3rem), fisso a 32px dal fondo, 16px dal lato |
| 1 Atomi/Puntatore | `css/custom.css` GENERALE | — | `img/cursore.svg` (12 12), `img/cursore-link.svg` (16 16), solo `pointer: fine` |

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
| Archivio e risultati | `archive-workshop.php`, `snippets/card-workshop.php`; ricerca: `search.php` (carica lo stesso template, cerca solo nei racconti) | filtri a chip alti 44px: ogni chip è un link (`?tema=…`, `?tipo=…`), il filtro lavora sul server e la pagina si ricarica, quindi niente `aria-live`; il chip scelto ha `aria-current="true"` e la “x” per toglierlo; il numero nel chip = quanti racconti si vedono scegliendolo (con 0 il chip è spento, non è un link); senza JavaScript il pannello dei filtri resta aperto; con zero risultati frase chiara + “Togli i filtri” |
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
| Menu desktop che si colora | la voce attuale e quella cliccata si riempiono di giallo dal basso (`.testata-voci a::before`, `scaleY` 0 → 1, 300 ms); al click la voce attuale si svuota (`.testata-voci-scelta`, JS in COPPIA 1); niente riga che scorre; con `.movimento-fermo` solo il colore |
| Favicon | `img/favicon.svg` (modulo “Più con angoli” su bordeaux), `img/favicon-180.png` per iPhone, `theme-color` #561317; niente testo |
| Hover dei simboli | `scale(0.5) rotate(90deg)`, 400 ms |
| Card in hover | `translateY(-2px)` + ombra più larga, 200 ms |
| Pattern dei giorni | `translateY(-6px)`, 400 ms |
| Torna su | quadratini che salgono uno dopo l’altro, 600 ms |
| Header del tema | quadrati che crescono da sinistra, 1200 ms, una volta |
| Sempre | curva `var(--moi-curva)`, solo `transform` e `opacity`, niente lampeggi, tutto fermo con `.movimento-fermo` |

## 10. Pagine di servizio e pulizia (1 dic 2026)

| Cosa | Regola |
|---|---|
| Card dei giorni | giorno + data (“Lunedì · 30 nov”), **non sono link** finché non c’è un elenco per giorno |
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
| Aspetto | due modi secondo `prefers-color-scheme`: chiaro (fondo bianco, lockup bordeaux) e scuro (fondo bordeaux, lockup `#f9f1f2`); per provarli `?apertura=1&chiaro` o `&scuro`. Stanza dei 13 moduli, lockup `img/lockup-poster.svg` sulla parete (testo anche per i lettori di schermo). **Nessun bottone visibile** |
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
