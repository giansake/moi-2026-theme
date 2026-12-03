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

Colori dell'identità usati nelle illustrazioni e nei moduli (SVG in `img/`):
verde acqua `#1ebaab`, lampone `#c63f5d`, corallo `#e43a5c`, rosa `#f182b3`, rosa chiaro `#eca3c8`, magenta `#eb0f8d`, salmone `#f15f65`, salmone scuro `#ef5457`.
Sei di questi sono anche in `css/token.css` (`--moi-corallo`, `--moi-salmone`, `--moi-salmone-scuro`, `--moi-magenta`, `--moi-rosa`, `--moi-verde-acqua`), ma servono solo a dare a ogni tema il suo colore.

### Colori dei temi

Il filetto in cima alla pagina di un workshop ha il colore del suo tema: `--moi-tema-01` ... `--moi-tema-10` in `css/token.css`, uguali nei due modi. In Figma è `color/tema/NN/sfondo`.

| Tema | Variabile | Colore | Da dove viene |
|---|---|---|---|
| 01 Mondi possibili | `--moi-tema-01` | arancio | proposta |
| 02 Identità in movimento | `--moi-tema-02` | giallo | proposta |
| 03 La materia cambia forma | `--moi-tema-03` | corallo | **Figma** |
| 04 Oltre l’immagine | `--moi-tema-04` | magenta | proposta |
| 05 Storie da inventare | `--moi-tema-05` | arancio | **Figma** |
| 06 Corpi, suoni, spazi | `--moi-tema-06` | salmone scuro | proposta |
| 07 Nuove nature | `--moi-tema-07` | corallo | proposta |
| 08 Futuri artificiali | `--moi-tema-08` | rosa | proposta |
| 09 Progettare l’impossibile | `--moi-tema-09` | verde acqua | proposta |
| 10 Cambiare prospettiva | `--moi-tema-10` | salmone | proposta |

Nel Figma copiato si leggono solo i colori dei temi 03 e 05. Gli altri otto sono una **proposta da confermare**: per ognuno un colore del suo simbolo (`img/temi/tema-NN.svg`). Per cambiarne uno basta la sua riga in `css/token.css`.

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
| Marchio footer | `.piede-marchio` | 24/32px · 1.5/2rem | 32/40px · 2/2.5rem | = | 700 |
| Nome sotto il marchio | `.piede-nome` | 18/24px · 1.125/1.5rem | = | = | 700 |
| Voce menu mobile | `.menu-mobile-voci a` | 24/32px · 1.5/2rem | = | - | 700 |
| Logo header | `.testata-logo` | 18/24px · 1.125/1.5rem | = | 22/32px · 1.375/2rem | 700 |
| Corpo, campi, bottoni | `body`, `.campo-ricerca-testo` | 16/24px · 1/1.5rem | = | = | 400 / 700 |
| Titolo card | `.card-racconto-titolo` | 16/24px · 1/1.5rem, max 2 righe | = | = | 700 |
| Voce menu desktop, link, etichette | `.testata-voci a`, `.testata-etichetta` | 14/20px · 0.875/1.25rem | = | = | 700 |
| Docente sotto il titolo della card | `.card-racconto-docenti` | 14/20px · 0.875/1.25rem, una riga | = | = | 400 |
| Titoli footer | `.piede-titolo` | 12/16px · 0.75/1rem | = | = | 700 |
| Articolo: titolo | `.apertura-titolo` | 32/40px · 2/2.5rem | 40/48px · 2.5/3rem | 48/56px · 3/3.5rem | 700 |
| Articolo: sottotitolo | `.apertura-sottotitolo` | 16/24px · 1/1.5rem | 20/32px · 1.25/2rem | = | 400 |
| Articolo: testo del racconto | `.articolo-testo` | 16/24px · 1/1.5rem | 18/32px · 1.125/2rem | = | 400 |
| Articolo: citazione | `.articolo-testo blockquote` | 24/32px · 1.5/2rem | 36/44px · 2.25/2.75rem | 44/52px · 2.75/3.25rem | 700 |
| Articolo: "Suggeriti", titoletti nel racconto | `.suggeriti-titolo` | 20/32px · 1.25/2rem | = | = | 700 |
| Articolo: occhiello, "Lettura 6 min", etichette della scheda | `.apertura-occhiello`, `.articolo-lettura`, `.scheda-etichetta` | 12/16px · 0.75/1rem, maiuscolo | = | = | 700 |
| Articolo: metadati (docenti, area, date) | `.apertura-metadati` | 14/20px · 0.875/1.25rem | = | = | 700 |
| Tema: nome del tema (maiuscolo, largo al massimo 720px) | `.tema-titolo` | 48/48px · 3/3rem | 80/84px · 5/5.25rem | 104/112px · 6.5/7rem | 800 |
| Tema: titoli delle sezioni ("I 4 workshop del tema") | `.tema-sezione-titolo` | 28/36px · 1.75/2.25rem | 36/44px · 2.25/2.75rem | 48/56px · 3/3.5rem | 800 |
| Tema: testo sotto il nome | `.tema-testo` | 16/24px · 1/1.5rem | 20/32px · 1.25/2rem | = | 400 |

Formato "16/24px" = dimensione / interlinea. I campi di testo non scendono mai sotto 16px (iPhone ingrandisce la pagina).

---

## 4. Spazi, griglia e breakpoint

**Base 8**: tutte le distanze sono multipli di 8px.

| Token Figma | px | rem | Bootstrap |
|---|---|---|---|
| spacing/s | 8 | 0.5 | `*-2` |
| spacing/m | 16 | 1 | `*-3` |
| spacing/l | 24 | 1.5 | `*-4` |
| spacing/xl | 32 | 2 | - |
| spacing/xxl | 48 | 3 | `*-5` |
| spacing/3xl | 64 | 4 | - |

| Breakpoint | Media query | em | Bootstrap |
|---|---|---|---|
| Mobile (Figma 390) | nessuna (si scrive prima) | - | - |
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

Due sezioni bianche di fila: la seconda non ha spazio sopra (lo spazio non si somma). La sezione in evidenza (`.home-sezione-evidenza`: sabbia nel modo chiaro, inchiostro nel modo scuro) ha sempre il suo spazio.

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
La splash della Home segue la stessa regola: con `.movimento-fermo` è un'immagine ferma (la stanza già composta, con il titolo) e si entra senza dissolvenza.

### Light e dark mode

Stessi ruoli, due modi (Figma: collezione **MOI26 Tokens**, modi *Light* e *Dark*). Il modo lo sceglie chi legge con il bottone luna/sole nella barra in alto (`.testata-modo`, l'idea è di **Loveth**); finché non sceglie, il sito segue il sistema.
Il rosa (carta) non si usa mai come sfondo o testo: al suo posto la sabbia.

| Ruolo | Light | Dark | Contrasto |
|---|---|---|---|
| Sfondo pagina | bianco | bordeaux | - |
| Testo, bordi, anello focus | bordeaux | sabbia | 14 : 1 · 10.7 : 1 |
| Sezioni in evidenza | sabbia, testo inchiostro | inchiostro, testo sabbia | 10.5 : 1 |
| Testo secondario | inchiostro 60 (solo su bianco) | `#c4b2ae` | 6.2 : 1 · 8 : 1 |
| Linee | `#e8dcdf` | `#7a3a3f` | - |
| Card, hover, premuto, colori dei temi | uguali nei due modi | | |

Come funziona: uno script nella `<head>` (`inc/impostazioni.php`, punto 4) mette `data-modo="chiaro"` o `"scuro"` su `<html>` prima che la pagina si disegni: la scelta salvata (`localStorage` `moi-modo`) oppure il modo del sistema. In `css/token.css` il blocco `:root[data-modo="scuro"]` cambia solo i valori delle variabili `--moi-*`, mai le regole dei componenti. Il bottone (`js/moi.js`, punto 6) cambia l'attributo, salva la scelta e dice il suo stato con `aria-pressed`. Senza JavaScript il sito resta chiaro e il bottone non si vede.

### Stati dei simboli dei temi

| Stato | Aspetto | File e CSS |
|---|---|---|
| Riposo | colori del tema | `img/temi/tema-NN.svg` · `.simbolo-riposo` |
| Hover e tastiera (solo quando il simbolo è dentro un link: card racconto, tessera e riga di un tema) | si rimpicciolisce a metà mentre ruota di un quarto, 0.4s (`--moi-durata-media`), `var(--moi-curva)`; dopo 250ms (`--moi-ritardo-dissolvenza`) prende in 150ms (`--moi-durata-dissolvenza`) i colori premuti; all'uscita torna com'era. Con "Ferma movimento" non si muove, cambiano solo i colori. Il movimento è di **Giada e Aldin** (ramo `branch_Aladin`) | `transform: scale(var(--moi-simbolo-scala)) rotate(90deg)` sulle due immagini, `opacity` per il cambio di colore |
| Premuto | fondo giallo; forma principale bordeaux, forme secondarie rosa `#F182B3`; il quadrato di fondo sparisce; sul touch il simbolo resta grande | `img/temi/tema-NN-premuto.svg` · `.simbolo-premuto` (sta sopra `.simbolo-riposo`, si vede con `:active`, con l'hover e con il Tab) |

Il rosa insieme al bordeaux si usa **solo** per lo stato premuto: sul giallo mentre si preme, e sul bianco della card o della tessera alla fine del movimento in hover. Il simbolo è decorativo (`alt=""`) e il nome del tema è sempre scritto accanto.

---

## 6. Componenti: dove stanno e come sono fatti

| Componente Figma | File | Classi principali | Misure chiave |
|---|---|---|---|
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
| Pagina · Archivio, design approvato **in classe** "Archivio · proposta 2" | `page-templates/template-archivio.php` (template "MOI Archivio"), `template-parts/edizioni/tessera.php`, `css/edizioni.css`, le edizioni in `moi_lista_edizioni()` (`inc/testi.php`, punto 5): il campo "Le edizioni" della pagina Archivio italiana, di partenza `moi_edizioni()` (`inc/edizione.php`, punto 7) | `.edizioni` `.edizioni-lista` `.edizione` `.edizione-attuale` `.edizione-passata` `.edizione-etichetta` `.edizione-segno` `.edizione-anno` `.edizione-tema` `.edizione-azione` `.edizione-citta` `.edizione-citta-link` | 1, 2, 3 tessere per riga, 32px tra loro da 1200px; tessera sabbia (`--moi-edizione-sfondo`), rientro 20px, anno `--moi-tipo-anno`; 2026 bordeaux (`--moi-edizione-attuale-sfondo`) con "In corso" fino al 4 dicembre; una città: tutta la tessera è il link, "Apri il sito ↗"; più città: una pillola per città con il quadratino (`--moi-citta-milano`, `--moi-citta-roma`); hover come le card dei racconti (sale di 2px, `--moi-ombra-card-hover`, "Apri il sito" sottolineato; con il movimento fermo non sale), premuto giallo con l'ombra stretta |
| Campi che respirano (prototipo del primo giorno, variante A "Breathe", `resources/2026/prototype-atoms-noise`) | `js/campo.js`; `css/componenti.css`, punto 16; `css/tema.css` | `[data-campo]` `.campo-tela` `.campo-vivo` · tema: `--campo-scala` `.campo-lampo` | un campo di rumore di Perlin che cambia nel tempo (grana 168px, 2 ottave, velocità 0.2) fa crescere e calare ogni modulo da poco meno di metà a poco più del doppio della misura disegnata (ampiezza 1.25), mai oltre la misura più grande del campo: ogni modulo resta al suo posto e con il suo tipo, le caselle vuote restano vuote; il movimento entra in 1.2 s, così il primo fotogramma è l'immagine ferma. Sfarfallio: poco più di 1 modulo su 100 alla volta, per 120 ms, diventano un puntino o saltano alla misura sopra (prova: `?sfarfallio=0.05`). La tela legge lo stesso SVG che il CSS ha scelto per lo schermo; si disegna solo quando il campo si vede, al massimo 30 volte al secondo. "Ferma movimento" e "Riduci movimento": l'immagine ferma. La splash ha il suo movimento (salti tra le misure, `js/splash.js`) |
| 1 Atomi/Puntatore | `css/base.css`, punto 6 (e `css/splash.css`) | - | la freccia normale nei colori del sito: `img/icone/cursore.svg` bordeaux con il bordo bianco, sui link `img/icone/cursore-link.svg` arancio con il bordo bordeaux; punta in (4 3); solo `pointer: fine` |

Stati dei controlli (uguali ovunque):

| Stato | Aspetto | CSS |
|---|---|---|
| Riposo | bordo / testo bordeaux, fondo bianco | - |
| Hover (solo dove c'è il mouse) | fondo arancio | `@media (hover: hover) { …:hover }` |
| Premuto / aperto | fondo giallo | `:active`, `[aria-expanded="true"]` |
| Tastiera | contorno 3px bordeaux, staccato 2px | `:focus-visible { outline: 3px solid var(--moi-bordeaux); outline-offset: 2px; }` |
| Pagina attuale | linea 3px (desktop) o barra 4px (mobile) | `[aria-current="page"]` |

---

## 7. WordPress: file, menu e campi

| Cosa | Dove |
|---|---|
| Header, menu, ricerca | `header.php` (sostituisce quello di Understrap) |
| Footer | `footer.php` (solo l'ossatura) + `template-parts/piede/` |
| Home | `front-page.php` (WordPress lo usa per la pagina iniziale) + `template-parts/home/` (copertina, giorni, racconti, temi) + `css/home.css` |
| Elenco dei racconti (archivio dei workshop), anche per le pagine di un tema, di un'area, di un giorno | `archive-workshop.php` (solo l'ossatura) + `template-parts/archivio/` (intestazione, barra, filtri, filtro-gruppo, filtri-attivi, griglia) + `css/archivio.css` + `js/archivio.js` |
| Filtri dall'indirizzo: `?aree=`, `?giorni=`, `?docenti=`, `?temi=` (più voci con la virgola), `?cerca=`, `?ordina=titolo` | `inc/archivio.php` (solo chi insegna): sceglie i workshop, conta i numeri dei chip, scrive gli indirizzi. I link si scrivono con `moi_link_filtro()`. La ricerca del sito (`/?s=`) porta qui |
| Singolo workshop (articolo) | `single-workshop.php` (solo l'ossatura) + `template-parts/articolo/` (apertura, corpo, scheda, suggeriti) + `css/articolo.css` |
| Tipo di contenuto *workshop* e tassonomie *tipo* (il tema), *area*, *giorno* | `functions.php`, parte 3 (solo chi insegna) |
| Elenchi dell'anno: giorni, temi, aree | `inc/edizione.php` (solo chi insegna) |
| Campi workshop (Secure Custom Fields) | `acf-json/`; nel template `get_field`, `the_field`, ripetitore docenti `have_rows` / `the_row` / `the_sub_field` |
| Workshop della lista ufficiale (80: codice, tema, titolo, docenti, giorni, aula) | `setup/workshop-ufficiali.json` + `setup/workshop-ufficiali.php` (WP-CLI) |
| Aree dei workshop ufficiali: una prima proposta, una o due aree per workshop | `setup/aree-workshop.json` + `setup/aree-workshop.php` (WP-CLI): scrive solo dove non c'è ancora nessuna area, quindi non tocca quello che la redazione ha già scelto |
| Splash della Home | `template-parts/splash/splash.php` + `css/splash.css` + `js/splash.js` + `js/vendor/` (three.js) + `img/lockup-poster.svg` (il titolo del poster). `inc/splash.php` (solo chi insegna) decide dalla `<head>` se chiederli: solo nella Home, solo alla prima visita o con `?splash=1`. Per spegnerla: togliere la riga di `inc/splash.php` da `functions.php` |
| Fasce di moduli dei dieci temi (`img/pattern/apertura-NN.svg`) | `setup/fasce-dei-temi.php` (WP-CLI): le scrive a partire dalla 05, l'unica disegnata in Figma, scambiando il simbolo del tema |

### Contenuti: come si classifica un workshop

| Tassonomia | Che cosa dice | Termini | Nel design |
|---|---|---|---|
| `tipo` | il tema: uno dei 10 ufficiali (la tassonomia si chiama "tipo", ma contiene i temi) | Mondi possibili ... Cambiare prospettiva | simbolo `img/temi/tema-NN.svg`, occhiello, fascia e filetto dell'articolo, card tema, filtro Tema |
| `area` | di che cosa si occupa | le 14 aree (Animazione e motion ... AI, dati e tecnologia) | metadati dell'articolo, filtro Area |
| `giorno` | i giorni in cui si tiene | Lunedì ... Venerdì (30 nov - 4 dic) | card giorno della home, filtro Giorno, date dell'articolo |

- Non esistono tipi di racconto (Articolo, Intervista...): la redazione non li usa, quindi il filtro *Tipo* del mockup non si costruisce.
- La lista ufficiale non dice l'area dei workshop. La prima assegnazione (2 dicembre 2026) è una proposta fatta leggendo titolo e descrizione nei due sillabi: 74 workshop hanno una o due aree, 6 restano senza perché non stanno bene in nessuna delle 14. La redazione la corregge dalla bacheca, nel riquadro "Aree" di ogni workshop.
- I termini e il loro ordine sono scritti in `inc/edizione.php`. Il tema crea da solo in bacheca quelli che mancano (quando cambia `MOI_EDIZIONE`); non rinomina e non cancella.
- I termini sono gli stessi in italiano e in inglese (`wpml-config.xml`, `translate="0"`). Il nome inglese sta in `languages/en_US.po`; nei template `moi_nome_termine( $termine )` e, per il tema di un workshop, `moi_tema()`.
- La versione inglese di un workshop riceve gli stessi termini della versione italiana, e restano uguali quando si cambiano (`functions.php`, parte 5).
- Le date si scrivono da sole dai giorni spuntati: `moi_date()` dà "30 novembre", "1–2 dicembre", "30 novembre – 1 dicembre". Senza giorni spuntati vale il campo *Date*.
- Il filtro Docente legge il ripetitore *docenti* (`moi_docenti()`); il codice (ITA-28) è il dato `_moi_ufficiale` della lista ufficiale (`moi_codice()`).

### Menu (Aspetto > Menu)

| Posizione | Dove si vede | Se è vuota |
|---|---|---|
| Primary Menu | header (desktop) e menu mobile; la voce "Temi" porta alla pagina "Temi" e resta segnata nelle pagine dei temi (pagina madre) | `moi_voci_principali()` |
| Footer · Esplora | footer, colonna Esplora | le voci del Primary Menu |
| Footer · Seguici | footer, colonna Seguici (social); davanti a ogni voce l'icona del social (24px, a 8px), riconosciuta dall'indirizzo: Instagram, YouTube, TikTok (`moi_icona_social()` in `inc/menu.php`, icone di Loveth in `img/icone/`); un altro link resta solo testo | la colonna non si vede |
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
| Saltare al contenuto | primo link dell'header `.skip-link` → `#contenuto` |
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
| Splash | è un dialogo (`role="dialog"`, `aria-modal="true"`) con nome e descrizione; la pagina dietro è `inert` e non scorre; Invio, Esc, clic o scorrimento entrano; Spazio ferma e riprende il movimento, annunciato in una riga `aria-live`; Tab porta al bottone *Entra nel sito*; alla chiusura il focus va a *Vai al contenuto* (tastiera) o all'inizio del contenuto |
| Contrasto | vedi tabella colori: testo ≥ 4.5:1, grafica ≥ 3:1 |
| Controllo | Chrome **e** Safari, a 390, 834, 1440px, anche con la sola tastiera |
