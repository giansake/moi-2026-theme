# MOI 2026 · Regole del progetto

Tema MOI, costruito sul tema base Understrap (Bootstrap 5.2), per il sito Matter of Identity 2026 di NABA Milano. Il sito riguarda solo Milano: niente città, niente Roma. La guida per gli studenti è in README.md.

## Codice
- Bootstrap 5.2 è disponibile: usare prima le sue classi (griglia, spaziature, card, badge, nav), poi CSS nostro
- Il CSS del tema è diviso per argomento e lo carica inc/file.php in quest'ordine: css/token.css (le variabili), css/base.css (la pagina), css/componenti.css (i pezzi usati in più pagine), css/testata.css (la barra in alto, il menu, la ricerca), css/piede.css (il footer), poi il file della pagina (css/home.css e css/splash.css solo nella Home, css/archivio.css solo nell'elenco dei racconti, css/articolo.css solo nel singolo workshop, css/tema.css solo nella pagina di un tema, css/redazione.css solo nella pagina "Redazione")
- css/custom.css e js/custom.js sono per prove e aggiunte, nella sezione della propria coppia: si caricano per ultimi e vincono
- Colori, testi, spazi, ombre e durate: sempre una variabile di css/token.css, mai un esadecimale; se manca, la si aggiunge lì
- Nei componenti si usano i ruoli (--moi-testo, --moi-sfondo, --moi-bordo, --moi-card-testo...), non la palette: così il modo scuro funziona da solo
- Il modo scuro lo sceglie il bottone luna/sole nella barra: mette data-modo="scuro" su <html>. Per provare un colore nel modo scuro si scrive [data-modo="scuro"] .mia-classe, mai @media (prefers-color-scheme: dark)
- Testi sempre in rem, con i ruoli tipografici: font: var(--moi-tipo-corpo)
- Mobile first; media query in px come Bootstrap: 768px (tablet), 1200px (desktop), 1024px solo per la copertina della Home
- Il design system (colori, tipografia, spazi, componenti, accessibilità) è in docs/design-system.md
- JavaScript semplice, niente jQuery, niente librerie esterne; js/moi.js è il JavaScript del tema (menu, ricerca, "Ferma movimento", "Torna su")
- L'unica libreria esterna è three.js (js/vendor/, versione 0.172.0, i due file ufficiali, non modificati): la usa solo js/splash.js per la splash della Home. Non si usa altrove e non se ne aggiungono altre
- Le icone si stampano con moi_icona( 'nome' ): il file SVG sta in img/icone/, una riga in css/componenti.css
- Niente Sass, npm o build: child-theme.min.css e child-theme.min.js non si modificano
- Classi nostre in italiano, minuscole, con trattino (card-racconto, copertina-titolo)
- Un commento in italiano sopra ogni blocco CSS o JS che spiega cosa succede

## WordPress
- Il tema base (themes/understrap) non si modifica mai
- I template personalizzati stanno in page-templates/ e iniziano con Template Name e Template Post Type
- I campi dei workshop (plugin Secure Custom Fields) si leggono solo con get_field e the_field; il ripetitore docenti con have_rows, the_row e the_sub_field
- Ogni workshop ha tre tassonomie: tipo (contiene i 10 temi ufficiali: "tipo" è solo il nome con cui è nata, non esistono tipi di racconto), area (di che cosa si occupa) e giorno (i giorni in cui si tiene). Si registrano in functions.php, parte 3; i termini e il loro ordine sono scritti in inc/edizione.php e il tema li crea da solo in bacheca. Non hanno una versione per lingua: il nome inglese sta in languages/en_US.po
- Nei template i termini di un workshop si leggono con moi_termini_del_workshop( 'area' ) e il nome si stampa con echo esc_html( moi_nome_termine( $termine ) ); il tema (il termine di "tipo") con moi_tema(), le date con echo esc_html( moi_date() ) (dai giorni spuntati, oppure dal campo Date), i docenti con moi_docenti(), il codice ufficiale (ITA-28) con moi_codice(). Sono tutte in inc/tag-template.php
- Usare gli snippet in snippets/ come base, non inventare nuove query
- Un'immagine dei workshop non si stampa con un tag img scritto a mano: si usa template-parts/componenti/immagine.php (vedi template-parts/card/racconto.php). Se l'immagine manca resta un riquadro grigio della stessa forma: nelle card alto 240px, nell'articolo 16:9
- La card di un workshop è una sola in tutto il sito: template-parts/card/racconto.php (Home, elenco, Suggeriti). snippets/card-workshop.php la chiama e basta: per cambiarla si lavora nel template part. Nell'elenco dei racconti si chiama con array( 'date' => true ): accanto ai docenti escono le date
- Il simbolo di un tema si stampa con template-parts/componenti/simbolo-tema.php (numero del tema da moi_numero_tema( moi_tema() )), mai con un tag img scritto a mano. Le misure sono tre: grande (96px), piccolo (32px), minimo (24px)
- Nella pagina di un workshop il tema decide tre cose, tutte a partire dal suo numero: la classe tema-05 su main (da lì il colore del filetto: css/token.css, --moi-tema-05), la fascia di moduli (img/pattern/apertura-05.svg) e il simbolo. Le fasce degli altri nove temi non si disegnano a mano: le scrive setup/fasce-dei-temi.php a partire dalla 05
- I workshop suggeriti si scelgono con moi_suggeriti() (inc/tag-template.php): prima quelli dello stesso tema
- Ogni tema ha la sua pagina (template "MOI Tema", page-templates/template-tema.php): /temi/nuove-nature/, in inglese /en/themes/new-natures/. Il campo "Tema" della pagina dice quale tema mostra; il testo sotto il titolo è il contenuto della pagina. La pagina "Temi" (/temi/) ha il campo vuoto e mostra tutti e dieci. Le 22 pagine (italiano e inglese) le crea setup/pagine-dei-temi.php, con i testi di setup/temi-testi.json; il vecchio indirizzo /tipo/nuove-nature/ porta alla pagina
- Un link a un tema si scrive sempre con moi_link_tema( $tema->slug ) (inc/tag-template.php): porta alla pagina del tema nella lingua giusta. La lingua in cui si tiene un workshop (ITA o ENG) la dà moi_lingua_workshop()
- Un link all'elenco dei racconti filtrato si scrive con moi_link_filtro( 'giorno', 'lunedi' ): i filtri stanno nell'indirizzo (/workshop/?giorni=lunedi) e li legge inc/archivio.php
- L'elenco dei racconti si filtra SOLO dall'indirizzo: aree, giorni, docenti, temi (più voci separate da una virgola), cerca, ordina. Niente query scritte nei template: quali workshop escono, i numeri dentro i chip e i filtri attivi li calcola inc/archivio.php
- Un pezzo dell'elenco che deve cambiare quando si sceglie un filtro ha un id e l'attributo data-aggiorna: js/archivio.js chiede la pagina nuova e ricopia quei pezzi, senza ricaricare. Un link che cambia i filtri ha data-archivio-link
- I filtri devono funzionare anche senza JavaScript: sono caselle vere dentro un form, e i filtri attivi sono link veri
- I pezzi di pagina stanno in template-parts/ (testata/: barra, menu, bottoni, lingue, ricerca, menu del telefono; piede/: fascia di moduli, colonne, riga legale; card/: racconto, giorno, tema; home/: copertina, giorni, racconti, temi; archivio/: intestazione, barra dei filtri, pannello dei filtri, gruppo di filtri, filtri attivi, griglia; articolo/: apertura, corpo, coppia di foto, pellicola con il visore, scheda, suggeriti; tema/: apertura con il campo di moduli, i workshop del tema con i chip delle lingue, gli altri temi; componenti/: immagine con il suo segnaposto, simbolo del tema, casella "Torna su", fascia di moduli; splash/: il livello della splash) e si richiamano con get_template_part; header.php, footer.php, front-page.php, archive-workshop.php e single-workshop.php sono solo l'ossatura
- I menu si gestiscono in Aspetto > Menu: posizione "Menu principale" e, per il footer, "Footer · Esplora", "Footer · Seguici", "Footer · Accessibilità", "Footer · Legale" (le voci di riserva sono in inc/menu.php); setup/pagine-e-menu.php crea pagine, voci del design e i menu "Seguici" e "Legale"
- Non modificare functions.php, non installare plugin

## Testi e lingue
- Il sito ha italiano (predefinito) e inglese, con il plugin Polylang: una copia per lingua di ogni workshop e pagina
- Nei template non si controlla la lingua: the_field e have_rows restituiscono già la lingua della pagina
- Ogni testo fisso scritto in un template va in italiano dentro esc_html_e( 'Testo', 'moi' ), vedi snippets/testo-fisso.php
- Questo vale per le etichette dell'interfaccia (bottoni, filtri, messaggi). Un titolo, un occhiello o una frase di una pagina si scrive in bacheca: va in inc/testi.php, con il suo campo in acf-json, e si stampa con moi_testo()
- Il font è Proxima Nova e arriva da Adobe Fonts (il codice del web project sta in inc/file.php); niente Google Fonts
- Niente YouTube o Vimeo: i video stanno nella libreria media
- Niente testo dentro le immagini

## File e coppie
- Coppia 1: header, menu, footer: header.php, footer.php, template-parts/testata/, template-parts/piede/, css/testata.css, css/piede.css
- Coppia 2: page-templates/template-copertina.php
- Coppia 3: page-templates/template-due-colonne.php
- Coppia 4: snippets/card-workshop.php (la versione finale dell'elenco è qui sotto)
- Coppia 5: single-workshop.php (la versione finale dell'articolo è qui sotto)
- Home, card e componenti (versione finale): front-page.php, template-parts/home/, template-parts/card/, template-parts/componenti/, css/home.css, css/componenti.css
- Elenco dei racconti con i filtri (versione finale): archive-workshop.php, template-parts/archivio/, css/archivio.css, js/archivio.js
- Articolo (versione finale): single-workshop.php, template-parts/articolo/, css/articolo.css
- Campi di moduli che respirano (copertina della Home, fascia del footer, apertura di un racconto e di un tema): js/campo.js, dal prototipo del primo giorno (variante A "Breathe"). Legge lo stesso SVG che la pagina mostra e lo ridisegna su una tela; l'immagine ferma resta per "Ferma movimento". Le immagini dei campi sono SVG con <symbol> e <use>, non PNG. Per provare lo sfarfallio: ?sfarfallio=0.05
- Pagina di un tema (versione finale): page-templates/template-tema.php, template-parts/tema/, css/tema.css, js/tema.js. Le righe "Gli altri 9 temi" sono la tessera tema con 'forma' => 'riga' (template-parts/card/tema.php)
- Splash della Home (versione finale): template-parts/splash/splash.php (il livello, chiamato da front-page.php), css/splash.css, js/splash.js, js/vendor/three.*.min.js, img/lockup-poster.svg. Si vede solo alla prima visita (il browser ricorda "moi-splash"); per rivederla si aggiunge ?splash=1 all'indirizzo della Home. js/splash.js e three.js non si caricano come gli altri file: li chiede inc/splash.php, solo quando la splash serve. Con "Ferma movimento" o il movimento ridotto del sistema la splash è un'immagine ferma
- Solo chi insegna: functions.php, inc/, css/token.css, css/base.css, js/moi.js, js/campo.js, js/archivio.js, js/tema.js, js/articolo.js, js/splash.js, js/vendor/, snippets/ (tranne card-workshop.php), acf-json/, setup/, languages/, wpml-config.xml

## Lavoro con l'AI
- Prima di generare codice, chiedere quale template e quale sezione di custom.css si sta modificando
- Generare il minimo necessario, uno step alla volta
- Spiegare ogni regola CSS proposta in una riga
