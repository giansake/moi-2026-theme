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
| 3 Organismi/Navigazione/Menu desktop · 1 Atomi/Navigazione/Voce di menu | `header.php` | `.testata-menu` `.testata-voci` | voce alta 40px (2.5rem), padding 8/12px, gap 16px; attuale: linea 3px |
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
| Pagina attuale | linea 3px (desktop) o barra 4px (mobile) | `[aria-current="page"]` |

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
| Footer · Seguici | footer, colonna Seguici (social) | la colonna non si vede |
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
| Aspetto | fondo bordeaux, stanza dei 13 moduli, lockup `img/lockup-poster.svg` sulla parete (testo anche per i lettori di schermo), bottone “Entra nel sito” in basso a destra (44px, bianco/bordeaux, hover arancio, premuto giallo, anello bianco 3px) |
| Accessibilità | `role="dialog"` + `aria-modal`, pagina dietro `inert`; focus sul bottone; Invio, Esc o clic entrano, Spazio ferma; uscita in 600 ms con `var(--moi-curva)`, poi focus su “Vai al contenuto” (tastiera) o `<main>` |
| Movimento fermo | `prefers-reduced-motion` o `.movimento-fermo`: un’immagine ferma, nessuna animazione |

## 12. Sottopagine dei team

| Cosa | Regola |
|---|---|
| Indirizzi | `/redazione/team-copy/`, `team-social`, `team-video`, `team-motion`, `team-web`, `team-supervisori` (figlie di Redazione) |
| Template | `page-templates/template-team.php`: il team si riconosce dallo slug |
| Struttura | intestazione bordeaux con icona e “← Tutta la redazione” → 3–4 composizioni grandi (media 60%, testo 40% da 1024px, lati alternati) → testo della pagina → galleria → racconti del team → gli altri team |
| Cosa scrive il team | testo della pagina (con titoli H3 e blocco Galleria) e immagine in evidenza; finché manca, “Foto in arrivo” scritto (mai dentro un’immagine) |
| Video | MP4 + WebM brevi (≤ 3 MB), senza audio, partono solo se il movimento è libero e sono sullo schermo; bottone visibile Pausa/Riproduci |
| Moduli animati | solo transform e opacity, `var(--moi-curva)`, fermi con `.movimento-fermo` |
