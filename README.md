# MOI 2026 · Tema del sito

Il tema WordPress del sito Matter of Identity 2026 di NABA Milano, costruito durante la settimana dei workshop (30 novembre - 4 dicembre 2026). Il sito racconta solo i workshop di Milano: Roma quest'anno ha un sito suo.

È il **tema MOI**, costruito sul tema base **[Understrap](https://understrap.com/)**, che porta con sé [Bootstrap 5](https://getbootstrap.com/docs/5.2/). Le regole del progetto sono in [CLAUDE.md](CLAUDE.md): valgono per noi e per qualsiasi strumento AI.

Questa guida esiste anche come pagina web, con l'anatomia del tema e un esempio interattivo della gerarchia dei template: [docs/guida.html](docs/guida.html) (scaricala, o aprila dalla cartella del tema, e aprila nel browser).

La guida segue un ordine: la **struttura** del tema, i **file** che contano, dove nascono i **dati**, dove si scrive lo **stile**, perché usiamo i **campi**, e infine i **template** che disegnano le pagine.

---

## 1. Struttura: due temi insieme

Un tema WordPress è una cartella di file PHP, CSS e JS dentro `wp-content/themes/`. WordPress prende i **contenuti** dal database (titoli, testi, immagini scritti in bacheca) e il tema decide **come mostrarli**.

Noi usiamo due temi insieme:

| | Cartella | Cosa fa | Si modifica? |
|---|---|---|---|
| **Tema base** | `themes/understrap` | Header, menu, footer, Bootstrap, tutti i template di partenza | **No**, mai. Si aggiorna da solo |
| **Tema MOI** | `themes/moi-child` | Le nostre modifiche | **Sì**, è questo repository |

La regola d'oro: **se nel tema MOI c'è un file con lo stesso nome di uno del tema base, vince quello del tema MOI**. Tutto quello che il tema MOI non ha, WordPress lo prende dal tema base.

I due temi si collegano con una riga sola, in cima a `style.css`:

```
Theme Name: MOI 2026       ← il nome in Aspetto > Temi
Template:   understrap     ← il tema base su cui si appoggia
```

Nella documentazione di WordPress, in inglese, questa coppia si chiama "parent theme" e "child theme". Per questo la cartella si chiama `moi-child` e il file di Bootstrap `child-theme.min.css`: sono nomi tecnici e restano così.

---

## 2. I file che contano

| File o cartella | Il suo compito |
|---|---|
| `style.css` | la carta d'identità: nome, versione, tema base. Il CSS non si scrive qui |
| `functions.php` | la sala macchine: cosa esiste e cosa si carica |
| `single-workshop.php`, `archive-workshop.php` | i template: la pagina di un workshop e l'elenco |
| `page-templates/` | i template a scelta per pagine e articoli |
| `snippets/` | pezzi di template riusabili (la card, la galleria...) |
| `css/`, `js/` | lo stile e le interazioni |
| `acf-json/` | i campi del Workshop, delle pagine (Il progetto, Tema, Redazione, Archivio) e dei Testi del sito, salvati come file |
| `languages/` | la traduzione inglese dei testi fissi dei template |
| `wpml-config.xml` | le istruzioni per Polylang: cosa si traduce e cosa resta uguale nelle due lingue |
| `setup/` | lo script che crea i workshop di prova |
| `esercizi/` | i tuoi esercizi: i file `.php` qui dentro vengono caricati dal tema ma non vanno su Git |

### functions.php, la sala macchine

Non disegna niente: dice a WordPress **cosa esiste** e **cosa caricare**. È diviso in quattro parti, con un indice in cima:

1. **CSS e JS**: quali file caricare e in che ordine. Prima Bootstrap, poi il nostro `custom.css`.
2. **Impostazioni**: la misura `card` delle immagini (`add_image_size( 'card', 900, 900 )`).
3. **Contenuti**: crea il Workshop e il Tipo, e decide l'ordine degli elenchi (vedi il punto 3).
4. **Protezione**: se manca il plugin dei campi, un messaggio chiaro invece di un errore.

### Gli agganci: action e filter

WordPress, mentre costruisce una pagina, passa per dei momenti con un nome. `functions.php` si aggancia a quei momenti:

```php
add_action( 'init', 'moi_contenuti' );
// quando WordPress si avvia, esegui moi_contenuti

add_filter( 'theme_mod_understrap_bootstrap_version', 'moi_bootstrap_5', 20 );
// quando Understrap chiede quale Bootstrap usare, rispondi: il 5
```

- **Action**: "a questo punto fai anche questo".
- **Filter**: "prima di usare questo valore, lascialo cambiare a me".

`functions.php` lo modifica solo chi insegna: se serve qualcosa, chiedi.

---

## 3. I dati: tipi di contenuto e tassonomie

WordPress nasce con due tipi di contenuto: **articoli** e **pagine**. Un sito che racconta workshop ha bisogno di un tipo suo, con la sua voce in bacheca e i suoi indirizzi. Si chiama **custom post type** e il nostro è **Workshop**. Per raggrupparli serve una **tassonomia**, come le categorie degli articoli: la nostra è **Tipo**, con indirizzi come `/tipo/nome-del-tipo/`.

### Costruisci un tipo di contenuto, passo per passo

Prima di guardare come è fatto Workshop, costruiscine uno tu: **Evento** (un talk, una mostra, un'apertura durante la settimana). Lo scrivi in un file tuo, `esercizi/evento.php`: il tema lo carica da solo, come se fosse scritto in `functions.php`, e Git lo ignora (vedi `esercizi/LEGGIMI.md`). Un passo alla volta: salva il file, ricarica la bacheca, guarda cosa cambia.

**Passo 1: il minimo.** Crea il file `esercizi/evento.php` con questo:

```php
<?php
function moi_esercizio_evento() {
    register_post_type( 'evento', array(
        'labels' => array(
            'name'          => 'Eventi',            // il nome nel menu
            'singular_name' => 'Evento',
            'add_new_item'  => 'Aggiungi evento',
        ),
        'public' => true,                           // si vede sul sito
    ) );
}
add_action( 'init', 'moi_esercizio_evento' );       // "quando WordPress si prepara, fai questo"
```

Ricarica la bacheca: nel menu a sinistra compare **Eventi**. `add_action( 'init', ... )` è un aggancio (sezione 2): dice a WordPress di eseguire la funzione nel momento in cui prepara i tipi di contenuto. Aggiungi un evento, scrivi due righe e pubblicalo.

**Passo 2: l'indirizzo.** Apri l'evento sul sito: "Pagina non trovata". WordPress non sa ancora che esistono indirizzi come `/evento/nome-evento/`. Impostazioni > Permalink > **Salva le modifiche**, senza cambiare nulla, e ricarica: ora c'è. Da ricordare: **ogni volta che aggiungi o cambi un tipo di contenuto o una tassonomia, salva i permalink**.

**Passo 3: l'elenco.** Aggiungi `'has_archive' => true,` sotto `'public'`. Salva i permalink: `/evento/` mostra tutti gli eventi. Il template è `archive.php` del tema base, perché il tema MOI non ha un `archive-evento.php` (sezione 6).

**Passo 4: in bacheca.** Aggiungi `'menu_icon' => 'dashicons-calendar-alt',` e `'menu_position' => 6,`: Eventi sale in alto, con l'icona del calendario. Le icone disponibili sono su [developer.wordpress.org/resource/dashicons](https://developer.wordpress.org/resource/dashicons/).

**Passo 5: l'editor.** Aggiungi `'supports' => array( 'title', 'editor', 'thumbnail' ),` e `'show_in_rest' => true,`. `supports` dice quali riquadri ci sono nella pagina di modifica (titolo, testo, immagine in evidenza); `show_in_rest` accende l'editor a blocchi (senza, c'è l'editor classico). Workshop invece ha solo `'title'`: tutto il resto sono campi (sezione 5).

**Passo 6: una tassonomia.** Dentro la stessa funzione, sotto `register_post_type( ... );`:

```php
    register_taxonomy( 'sala', 'evento', array(
        'labels'            => array( 'name' => 'Sale', 'singular_name' => 'Sala' ),
        'public'            => true,
        'hierarchical'      => false,               // come i tag (true: come le categorie)
        'show_in_rest'      => true,                // si vede nell'editor a blocchi
        'show_admin_column' => true,                // colonna "Sale" nell'elenco degli eventi
    ) );
```

Salva i permalink. In Eventi compare **Sale**: dai una sala a un evento (per esempio "Aula magna") e apri `/sala/aula-magna/`.

**Passo 7: confronta.** Apri `functions.php`, parte 3, e leggi `register_post_type( 'workshop', ... )` qui sotto: sono le stesse chiavi che hai scritto tu. Le differenze: Workshop ha `'supports' => array( 'title', 'revisions' )`, perché il resto sono campi, un indirizzo scelto con `'rewrite'`, e la sua tassonomia `tipo` è `'hierarchical' => true`.

**Per finire.** Cancella `esercizi/evento.php` (o rinominalo `evento.txt`): Eventi sparisce dalla bacheca, ma gli eventi scritti restano nel database e tornano se rimetti il file. Con Polylang attivo, Eventi esiste in una sola lingua: per tradurlo, Lingue > Impostazioni.

### Il nostro Workshop

Workshop e Tipo nascono nello stesso modo, in `functions.php`, nella parte 3:

```php
register_post_type( 'workshop', array(
    'labels'       => array( 'name' => 'Workshop', ... ),   // i nomi in bacheca
    'public'       => true,                                 // si vede sul sito
    'has_archive'  => true,                                 // esiste l'elenco /workshop/
    'menu_icon'    => 'dashicons-art',                      // l'icona nel menu
    'supports'     => array( 'title', 'revisions' ),        // solo il titolo: il resto sono campi
    'rewrite'      => array( 'slug' => 'workshop' ),        // l'indirizzo: /workshop/nome/
) );

register_taxonomy( 'tipo', 'workshop', array(
    'hierarchical' => true,                                 // come le categorie, non come i tag
    'rewrite'      => array( 'slug' => 'tipo' ),
) );
```

Non serve crearlo: arriva con il tema. Appena attivi **MOI 2026**, o fai Pull e ricarichi la bacheca, compare la voce **Workshop** nel menu a sinistra, con "Aggiungi workshop". Se `/workshop/` dà "Pagina non trovata", vale la regola del passo 2: Impostazioni > Permalink > Salva le modifiche. Se la voce non c'è, il tema attivo non è MOI 2026, oppure la tua copia del tema è vecchia (in GitHub Desktop: Fetch origin, poi Pull).

Sempre nella parte 3: gli elenchi mostrano tutti i workshop in ordine alfabetico (`pre_get_posts`) e le pagine di un tipo usano `archive-workshop.php` (`template_include`).

**Perché nel codice e non con un plugin.** Esistono plugin che creano tipi di contenuto dalla bacheca. Noi lo scriviamo nel tema perché così **sta su Git**: chi clona il repository ha subito la stessa struttura, ogni modifica è un commit che si può rileggere, e nessun sito resta diverso dagli altri.

Da sapere: se cambi tema, la voce Workshop sparisce dalla bacheca. I workshop però restano nel database e tornano appena riattivi il tema MOI.

---

## 4. Lo stile: nel codice, non in Personalizza

Tutto il nostro CSS va in **`css/custom.css`**, il JavaScript in **`js/custom.js`**. `functions.php` li carica **dopo** Bootstrap: a parità di selettore vince l'ultimo arrivato, cioè il nostro.

WordPress offre anche un'altra strada: **Aspetto > Personalizza**, con colori, opzioni e un campo "CSS aggiuntivo". Comodo, ma quello che scegli lì **finisce nel database del tuo sito**, non in un file. Ogni persona ha il suo sito su Local: una scelta fatta in Personalizza resta sul tuo computer e il gruppo non la vedrà mai.

| | Aspetto > Personalizza | `css/custom.css` |
|---|---|---|
| Dove si salva | nel database del tuo sito | in un file del tema |
| Arriva al gruppo | no | **sì**, con push e unione serale |
| Storia, annulla | no | **sì**, un commit per volta |
| Si rilegge insieme | difficile | **sì**, riga per riga |
| Arriva sul sito online | va rifatto a mano | **sì**, con il tema |

Un esempio vero: in Personalizza Understrap offre Bootstrap Version, Container Width, Responsive Navigation Type, Sidebar Positioning e Footer Site Info. La versione di Bootstrap l'abbiamo **fissata nel codice**, con il filter della parte 1 di `functions.php`, così nessuno la cambia per sbaglio. I temi a blocchi hanno anche l'Editor del sito: stesso discorso, anche lì le scelte finiscono nel database.

`custom.css` e `custom.js` sono divisi in sezioni, una per coppia (cerca "COPPIA"): **scrivi solo nella tua**, così su Git non ci sono conflitti. Non si toccano `child-theme.min.css` e `child-theme.min.js`: sono Bootstrap, già pronto.

### Bootstrap in 5 righe

Prima di scrivere CSS, guarda se Bootstrap ha già una classe che lo fa.

```html
<div class="container">              <!-- colonna centrata con margini ai lati -->
  <div class="row">                  <!-- una riga, divisa in 12 parti -->
    <div class="col-md-8">...</div>  <!-- 8 parti su 12, dal tablet in su -->
    <div class="col-md-4">...</div>  <!-- 4 parti su 12: 8 + 4 = 12 -->
  </div>                             <!-- sul telefono le colonne vanno una sotto l'altra -->
</div>
```

Altre classi utili: `mt-3` (margine sopra), `py-5` (spazio sopra e sotto), `d-flex` (flexbox), `text-center`, `img-fluid` (immagine che non esce dalla colonna). Tutto qui: [getbootstrap.com/docs/5.2](https://getbootstrap.com/docs/5.2/getting-started/introduction/).

---

## 5. I campi personalizzati

### Perché un modulo e non un testo libero

Ogni workshop ha gli stessi pezzi: chi lo tiene, dove, quando, una copertina, una galleria. Potremmo scriverli nell'editor come un testo unico ("Talking Objects, workshop di scrittura con Alice Plutino, il 2 dicembre in aula 14..."), ma ogni persona lo scriverebbe a modo suo, e il template riceverebbe un blocco unico senza sapere dov'è cosa.

Con i campi, chi compila riempie un modulo (Docenti, Luogo, Date, Copertina), senza HTML, e il template decide dove va ogni pezzo:

- **Pagine coerenti**: tutti i workshop escono con la stessa impaginazione, chiunque li abbia scritti.
- **Un dato, più posti**: la stessa `copertina` va nella card dell'elenco e in cima alla pagina del workshop.
- **Due lingue**: ogni campo si traduce da solo, il testo cambia e la struttura resta.

### SCF, il plugin dei campi

WordPress da solo ha titolo, testo e immagine in evidenza. **SCF** (Secure Custom Fields) aggiunge altri campi, con un nome e un tipo, e li mostra nella pagina di modifica. È gratuito, è mantenuto da WordPress.org ed è nato da ACF (Advanced Custom Fields): funziona allo stesso modo, ma ha anche il **Ripetitore** e la **Galleria**, che in ACF sono a pagamento.

Il viaggio di un'informazione: la scrivi in bacheca nel campo "Luogo e aula" → WordPress la salva nel database con il nome `luogo` → `the_field( 'luogo' )` nel template la stampa nella pagina.

Tre pezzi:

1. **Il gruppo di campi**: una scheda con dei campi dentro. Il nostro si chiama "Workshop" (docenti, date, copertina...). Si vede in bacheca, SCF > Gruppi di campi.
2. **La regola di posizionamento**: dove compare il gruppo. Il nostro dice "Mostra questo gruppo di campo se Post type è uguale a Workshop": per questo i campi compaiono solo nei workshop.
3. **Il template**: legge il campo con il suo **nome del campo** (`luogo`, `copertina`...), con `the_field()` o `get_field()`.

### I campi di un workshop

```php
<?php the_field( 'luogo' ); ?>            // stampa il campo

<?php $copertina = get_field( 'copertina' ); ?>   // prende il campo senza stamparlo
<img src="<?php echo esc_url( $copertina['url'] ); ?>" alt="">
```

| Campo | Nome nel codice |
|---|---|
| Sottotitolo (nella lingua della versione) | `sottotitolo` |
| Docenti (ripetitore: una riga per docente) | `docenti`, e in ogni riga `nome` e `bio` (vedi sotto) |
| Immagine di copertina | `copertina` (immagine: `['url']`, `['sizes']['card']`, `['sizes']['large']`) |
| Descrizione | `descrizione` |
| Luogo e aula / Date | `luogo` / `date` |
| Galleria | `galleria`: un elenco di immagini nell'ordine scelto in bacheca (vedi `snippets/galleria-workshop.php`) |
| Video (file MP4) | `video` (è l'indirizzo del file) |
| Crediti redazione | `crediti` |

Il **tipo di campo** decide che cosa restituisce `get_field()`:

| Tipo di campo | Cosa restituisce | Esempio |
|---|---|---|
| Testo, Area di testo | il testo | `the_field( 'luogo' )` |
| Editor WYSIWYG | HTML già pronto (paragrafi, grassetti) | `the_field( 'descrizione' )` |
| Immagine (Formato di ritorno: Array Immagine) | un elenco con `url`, `alt`, `sizes` | `$copertina['url']` |
| File | l'indirizzo del file | `get_field( 'video' )` |
| Galleria | un elenco di immagini, ognuna con `url`, `alt`, `sizes` | `foreach ( get_field( 'galleria' ) as $immagine )` |
| Ripetitore | delle righe, ognuna con i suoi sotto-campi | `have_rows( 'docenti' )`, vedi qui sotto |

### Il ripetitore: un Loop dentro il Loop

Un workshop può avere più docenti. Il campo `docenti` è un **Ripetitore**: in bacheca si preme "Aggiungi docente" e compare una riga nuova con Nome e Bio. Nel template si legge con un piccolo Loop, uguale a quello di WordPress (punto 6):

```php
<?php while ( have_rows( 'docenti' ) ) : ?>      // c'è ancora una riga?
    <?php the_row(); ?>                          // preparala
    <span><?php the_sub_field( 'nome' ); ?></span>   // un campo della riga
    <span><?php the_sub_field( 'bio' ); ?></span>
<?php endwhile; ?>
```

`have_rows()` e `the_row()` fanno per le righe quello che `have_posts()` e `the_post()` fanno per i contenuti. `the_sub_field()` è come `the_field()`, ma per un campo della riga. Lo trovi in `single-workshop.php` e in `snippets/card-workshop.php`.

### Anche i campi stanno nel codice

Per la stessa ragione dello stile: i campi sono nel tema, in `acf-json/group_workshop.json`. SCF li legge da lì (la cartella si chiama ancora `acf-json`), per questo arrivano con il clone del repository e funzionano subito. In SCF > Gruppi di campi vedrai "Sincronizzazione disponibile": per usare i campi non serve premere nulla. Si preme "Sincronizza" solo per vedere e modificare il gruppo in bacheca.

### I testi delle pagine

Titoli, occhielli, frasi d'apertura e descrizioni del sito non sono scritti fissi nel codice: si correggono in bacheca.

| Dove si vedono | Dove si scrivono |
|---|---|
| Il progetto, Redazione, Archivio | nei campi in fondo alla pagina (Pagine > apri la pagina), una scheda per sezione. Ogni lingua ha la sua pagina, quindi i suoi testi |
| Home, elenco dei racconti, pagine dei temi, footer | **Testi del sito**, nel menu a sinistra: italiano e inglese affiancati |
| Le persone dei team (Redazione) e le edizioni passate (Archivio) | solo nella pagina **italiana**: valgono per tutte e due le lingue |

Ogni campo si apre già scritto con il testo che oggi si vede sul sito, nella lingua della pagina: si corregge quello che serve e si preme Aggiorna. Un campo lasciato vuoto torna al testo di partenza. I testi di partenza e la funzione che li legge, `moi_testo()`, sono in `inc/testi.php`.

Restano nel codice, tradotte in `languages/en_US.po`, le etichette dell'interfaccia: bottoni, filtri, "Chiudi", i messaggi per il lettore di schermo.

### Esercizio: aggiungi un campo

Da provare sul tuo sito, **senza fare commit** dei campi (i campi del sito li decide chi insegna, insieme alla redazione).

1. SCF > Gruppi di campi > Sincronizza, poi apri il gruppo **Workshop**.
2. **Aggiungi campo**: Etichetta campo "Hashtag", Tipo di campo **Testo**. Il nome campo diventa `hashtag`. **Salva le modifiche**.
3. Workshop > apri un workshop: in fondo c'è il campo Hashtag. Scrivi `#moi2026` e aggiorna.
4. In `single-workshop.php`, dentro il Loop, aggiungi `<span class="workshop-hashtag"><?php the_field( 'hashtag' ); ?></span>` e ricarica la pagina del workshop.
5. Fine: in GitHub Desktop vedrai `acf-json/group_workshop.json` modificato. Tasto destro sul file > **Discard changes**. Se non sei della coppia 5, fai lo stesso con `single-workshop.php`. Fai commit solo dei file della tua coppia.

---

## 6. I template

Un **template** è un file PHP che prende i dati e li mette in pagina.

### Quale file disegna quale pagina

Quando apri un indirizzo, WordPress cerca il template più specifico che esiste, prima nel tema MOI e poi nel tema base. Si chiama **gerarchia dei template**.

| Indirizzo | Cosa mostra | File (il primo che esiste) |
|---|---|---|
| `/workshop/talking-objects/` | un workshop | `single-workshop.php` → `single.php` → `index.php` |
| `/workshop/` | tutti i workshop | `archive-workshop.php` → `archive.php` → `index.php` |
| `/tipo/nome-del-tipo/` | i workshop di un tipo | `archive-workshop.php` (lo decide `functions.php`) |
| `/chi-siamo/` | una pagina | il **template scelto nell'editor** → `page.php` → `index.php` |
| un articolo | un post | il **template scelto nell'editor** → `single.php` → `index.php` |

`single-workshop.php` e `archive-workshop.php` sono nel tema MOI, gli altri arrivano dal tema base.

Ogni template ha la stessa forma:

```php
<?php get_header(); ?>    // la parte alta: logo e menu (header.php del tema base)

   ... il contenuto della pagina ...

<?php get_footer(); ?>    // la parte bassa: footer e script (footer.php del tema base)
```

### Il Loop

Il **Loop** è il pezzo di codice che stampa i contenuti. Lo trovi in ogni template:

```php
<?php while ( have_posts() ) : ?>        // finché c'è un contenuto da mostrare...
    <?php the_post(); ?>                  // ...preparalo

    <h1><?php the_title(); ?></h1>        // il titolo
    <?php the_post_thumbnail(); ?>        // l'immagine in evidenza
    <?php the_content(); ?>               // il testo scritto nell'editor
    <a href="<?php the_permalink(); ?>">  // l'indirizzo del contenuto

<?php endwhile; ?>                        // fine del giro, si ricomincia dal prossimo
```

- Su **una pagina o un articolo** il giro si fa una volta sola.
- Su **un archivio** (`/workshop/`) si fa una volta per ogni workshop: per questo lì il Loop stampa una card a ogni giro.
- Dentro il Loop, `the_title()`, `the_content()` ecc. parlano sempre del contenuto "preparato" da `the_post()`.
- I workshop non hanno il testo dell'editor: dentro il Loop leggono i loro campi con `the_field()` e `get_field()` (punto 5).

### I pezzi riusabili: snippets/

Un pezzo che serve in più template si scrive una volta in `snippets/` e si chiama dove serve. La card di un workshop è in `snippets/card-workshop.php`; l'elenco la chiama a ogni giro del Loop:

```php
<?php get_template_part( 'snippets/card-workshop' ); ?>
```

### I template personalizzati

Nella cartella `page-templates/` ci sono due template che si possono scegliere **per qualsiasi pagina o articolo**:

| File | Nome nell'editor | Cosa fa |
|---|---|---|
| `template-copertina.php` | MOI Copertina | immagine in evidenza grande, testo in una colonna al centro |
| `template-due-colonne.php` | MOI Due colonne | testo a sinistra, immagine e info a destra |

**Come si usano.** In bacheca apri una pagina o un articolo. Nel pannello a destra, sotto **Template**, scegli "MOI Copertina" o "MOI Due colonne". Aggiorna e guarda il sito. Il template scelto vince su `page.php` del tema base.

**Perché compaiono lì.** Per via di queste righe in cima al file:

```php
/**
 * Template Name: MOI Copertina          ← il nome nel menu a tendina
 * Template Post Type: post, page        ← dove si può scegliere: articoli e pagine
 */
```

**Per crearne uno nuovo.** Copia uno dei due file dentro `page-templates/`, dagli un nome nuovo (`template-mio.php`), cambia la riga `Template Name:` e modifica l'HTML. Appare subito nel menu a tendina.

---

## 7. Al lavoro

Serve: [Local](https://localwp.com/) 10 o successivo, [GitHub Desktop](https://desktop.github.com/) con il tuo account GitHub (per fare push serve l'invito al repository), un editor come [Visual Studio Code](https://code.visualstudio.com/).

Il sito WordPress lo crea ogni persona sul proprio computer. Poi si installano i due temi: il tema base da WordPress, il tema MOI da GitHub.

### Creare il sito

1. **Nuovo sito in Local.** Pulsante "+" > "Create a new site", nome `moi-2026`, ambiente **"Custom" con PHP 8.2.36** (o più recente; web server e database lasciali come sono). Scegli utente e password della bacheca (per esempio `admin` e `admin`: è un sito solo tuo). Poi "WP Admin" apre la bacheca.
2. **Lingua e permalink.** Settings > General > Site Language: **Italiano**, salva (da qui la bacheca è in italiano). Poi Impostazioni > Permalink: **Nome articolo**, salva. Senza questo, `/workshop/` non funziona.
3. **Plugin dei campi.** Plugin > Aggiungi nuovo plugin, cerca **Secure Custom Fields** (di WordPress.org), Installa, Attiva. Gestisce i campi dei workshop. Se avevi già installato Advanced Custom Fields, va bene lo stesso: SCF lo spegne da solo.
4. **Tema base.** Aspetto > Temi > Aggiungi nuovo tema, cerca **Understrap**, Installa. **Non attivarlo**: lavora da sotto, attraverso il tema MOI.
5. **Tema MOI.** In Local, "Site folder" apre la cartella del sito: il tema MOI va in `app/public/wp-content/themes/moi-child`. In GitHub Desktop: File > Clone repository > URL, indirizzo `https://github.com/giansake/moi-2026-theme.git`, e come Local path la cartella `themes` del sito seguita da `moi-child`. **Attenzione al nome:** GitHub Desktop propone `moi-2026-theme`, va cambiato in `moi-child`.
6. **Attiva il tema MOI.** Aspetto > Temi: attiva **MOI 2026**. Compare il menu Workshop nella bacheca.
7. **Workshop di prova** (consigliato). In Local, tasto destro sul sito > "Open site shell", poi:

   ```
   wp eval-file wp-content/themes/moi-child/setup/contenuti-demo.php
   ```

   Crea 5 workshop dell'edizione 2025 con testi e immagini veri. Oppure aggiungine qualcuno a mano da Workshop > Aggiungi workshop.
8. **Menu** (facoltativo). Aspetto > Menu: crea un menu con "Workshop" e le pagine che vuoi, posizione **Primary Menu**, salva.
9. **Due lingue.** Installa e configura Polylang come spiegato nella sezione 8.

Apri `/workshop/`: devono comparire le card dei workshop.

### Se avevi già installato ACF

Il 1° dicembre il tema è passato da ACF a **Secure Custom Fields**, per avere Ripetitore e Galleria. Se il tuo sito usa ancora ACF:

1. In GitHub Desktop: Fetch origin, poi **Pull** (prendi il tema aggiornato).
2. Plugin > Aggiungi nuovo plugin: **Secure Custom Fields**, Installa, Attiva. Advanced Custom Fields si spegne da solo.
3. Se avevi i workshop di prova, rifalli con i campi nuovi. In Local, "Open site shell":

   ```
   wp eval-file wp-content/themes/moi-child/setup/contenuti-demo.php cancella
   wp eval-file wp-content/themes/moi-child/setup/contenuti-demo.php
   ```

   I workshop scritti a mano vanno aggiornati: in ognuno, compila di nuovo Docenti e Galleria.

### Lavorare

1. **Crea il ramo della tua coppia** in GitHub Desktop: `coppia-1` ... `coppia-5`.
2. **Lavora**: salva, ricarica il browser, guarda il risultato.
3. **Commit piccoli e frequenti**, con un messaggio che dice cosa è cambiato. Push a fine mattina e a fine giornata. La sera chi insegna unisce i rami.

| Coppia | Lavora su |
|---|---|
| 1 | header, menu, footer (solo CSS e JS: i file sono del tema base) |
| 2 | `page-templates/template-copertina.php` |
| 3 | `page-templates/template-due-colonne.php` |
| 4 | `archive-workshop.php`, `snippets/card-workshop.php` |
| 5 | `single-workshop.php` |

Solo chi insegna tocca `functions.php`, `snippets/` (tranne la card), `acf-json/`, `setup/`, `languages/` e `wpml-config.xml`.

### Dove si scrive

| Cosa | File |
|---|---|
| HTML e PHP | i template (`page-templates/`, `single-workshop.php`, `archive-workshop.php`) |
| CSS | **`css/custom.css`**, nella sezione della tua coppia |
| JavaScript | **`js/custom.js`**, nella sezione della tua coppia |

---

## 8. Due lingue: italiano e inglese

Il sito è in italiano, con una versione inglese. Ogni workshop e ogni pagina ha **una copia per lingua**, collegata all'originale: stesso gruppo di campi, testi diversi. L'italiano resta all'indirizzo di sempre, l'inglese ha `/en/` davanti:

| Italiano | Inglese |
|---|---|
| `/` | `/en/` |
| `/workshop/` | `/en/workshop/` |
| `/workshop/talking-objects/` | `/en/workshop/talking-objects-2/` |

Lo fa il plugin **Polylang**, gratuito. L'inglese lo scrive la redazione: non c'è traduzione automatica (si può partire da DeepL e poi rileggere).

### Configurare Polylang (una volta)

1. **Plugin > Aggiungi nuovo plugin**: cerca **Polylang**, Installa, Attiva.
2. **Lingue > Lingue**: aggiungi prima **Italiano**, poi **English**. La prima che aggiungi diventa la **Lingua predefinita**: deve essere l'italiano.
3. Se in cima compare l'avviso sul **Contenuto senza lingua**, accetta di assegnare tutto all'italiano: sono i workshop e le pagine che hai già.
4. **Lingue > Impostazioni > Modifiche dell'URL**: lascia l'inglese nella cartella `/en/`, lascia nascosta la lingua predefinita (l'italiano non ha `/it/`), e spunta **"L'URL della pagina iniziale contiene il codice della lingua invece del suo nome o del suo ID"**. Salva. Così la home inglese è `/en/`.
5. **Workshop** e **Tipi** sono già traducibili: lo dice il tema, nel file `wpml-config.xml`. Non c'è niente da spuntare.
6. **La home inglese.** Pagine: accanto alla pagina Home premi **+** nella colonna dell'inglese, titolo "Home", Pubblica.
7. **Il menu inglese.** Aspetto > Menu: crea un secondo menu (per esempio "Main") con le voci in inglese. In **Gestisci posizioni**, Primary Menu ha una riga per lingua: Italiano → il menu italiano, English → "Main".
8. **Il selettore di lingua** (IT / EN). In Aspetto > Menu, a sinistra c'è il riquadro **Selettore di lingua**: se non lo vedi, aprilo da **Impostazioni schermata** in alto a destra. Aggiungilo a tutti e due i menu; nelle sue opzioni scegli i codici delle lingue e nascondi la lingua corrente. Il selettore porta alla traduzione della pagina in cui sei.
9. Impostazioni > Permalink > **Salva le modifiche**, senza cambiare nulla.

### Tradurre un workshop

1. **Workshop > Tutti i workshop**: c'è una colonna per l'inglese, con un **+** accanto a ogni workshop.
2. Premi **+**: si apre la copia inglese, **già compilata con tutto quello che c'è in italiano**. Traduci titolo, sottotitolo, descrizione, luogo, date, crediti e la bio di ogni docente, poi Pubblica.
3. Le **foto** (copertina, galleria, video) restano uguali nelle due lingue: se cambi una foto o l'ordine della galleria in italiano, cambia anche in inglese.
4. I **testi**, dopo la copia, sono indipendenti: cambiare l'inglese non tocca l'italiano, e viceversa.
5. L'indirizzo della copia inglese finisce con `-2`: Polylang gratuito non permette lo stesso indirizzo nelle due lingue. Se vuoi, cambialo nel riquadro dell'indirizzo (slug), per esempio `talking-objects-en`.

Le pagine si traducono allo stesso modo: **+** nella colonna dell'inglese.

Chi decide cosa si copia e cosa si traduce è `wpml-config.xml` (il nome viene da un altro plugin, WPML, ma Polylang lo legge allo stesso modo):

```xml
<custom-field action="copy">galleria</custom-field>        ← uguale nelle due lingue
<custom-field action="translate">descrizione</custom-field> ← ogni lingua il suo testo
```

### Nei template non cambia niente

Sulla pagina inglese `the_field( 'descrizione' )` stampa la descrizione inglese, `have_rows( 'docenti' )` gira sulle righe inglesi. Il Loop, `get_field`, i template: tutto uguale. Se serve sapere in che lingua è la pagina, `pll_current_language()` restituisce `it` o `en`.

### I testi fissi dei template

"Docenti", "Tutti i workshop", "Redazione": sono scritti nei template, non in bacheca. Per questo si scrivono sempre in italiano dentro una funzione:

```php
<?php esc_html_e( 'Tutti i workshop', 'moi' ); ?>
```

Sulle pagine inglesi WordPress cerca la traduzione nel file `languages/en_US.po` del tema e stampa "All workshops". Se aggiungi un testo fisso nuovo, scrivilo così e avvisa chi insegna: lo aggiunge a `en_US.po` (vedi `snippets/testo-fisso.php`).

Due regole in più:

- niente testo dentro le immagini, perché non si traduce
- l'inglese è spesso più corto o più lungo dell'italiano: controlla che il layout regga in tutte e due le lingue

---

## Crediti

Il tema è stato progettato e costruito durante la settimana di workshop dal gruppo del sito. I pezzi fatti da ognuno sono stati riscritti nei file del tema (i rami di ognuno restano com'erano), e i commit che li portano dentro hanno i loro nomi come co-autori.

| Chi | Che cosa |
|---|---|
| Loveth Redaelli | Il design in Figma e il design system, la splash e la Home, la pagina "Il progetto" |
| Giada Trezzi e Alaaeddine Chkih (Aldin) | Le tessere dei temi e il movimento dei simboli, la riga dei giorni con le date, le prime versioni del footer e della pagina di un workshop; Giada anche il campo `sottotitolo` |
| Esmeralda Balliu, Giorgia De Salvo, Nicolò Carimati | Gli stati della card di un workshop |
| La classe | Il design della pagina "Archivio" (2 dicembre 2026) |

Le stesse righe sono nella pagina "Crediti" del sito (`/crediti/`, `/en/credits/`), che si cambia in bacheca.

## Se qualcosa non va

- **Il sito si apre ma la bacheca dà 404 o 502.** È la versione di PHP: in Local, nella scheda del sito (Overview), cambia **PHP version** in 8.2.36 o più recente, poi riavvia il sito.
- **Windows: la bacheca dà 502 e in "Open site shell" compare "Un criterio di controllo dell'applicazione ha bloccato il file".** Windows 11 (Smart App Control) blocca i file di PHP di Local. Sicurezza di Windows > Controllo app e browser > Impostazioni Smart App Control > **Disattivato**, poi riavvia Local e il sito. Attenzione: una volta spento non si riaccende senza reinstallare Windows, quindi decidi tu. Se l'opzione è grigia, il computer è gestito dalla scuola o dall'azienda: lavora insieme a un'altra persona del gruppo.
- **Il sito dice che serve Secure Custom Fields.** Il plugin dei campi non è attivo: Plugin > Aggiungi nuovo plugin, Secure Custom Fields, Installa, Attiva.
- **La bacheca dice che mancano Ripetitore e Galleria.** È attivo ACF free invece di SCF: installa e attiva Secure Custom Fields (ACF si spegne da solo).
- **Aspetto > Temi dice che manca il tema base.** Understrap non è installato: vedi il passo 4.
- **Il tema MOI 2026 non compare.** La cartella clonata non si chiama `moi-child` o non è dentro `wp-content/themes/`.
- **Pagina bianca o errore dopo una modifica.** Quasi sempre è un errore di PHP nell'ultimo file salvato (un `;` o un `?>` mancante). Il messaggio dice file e riga: correggi lì, oppure annulla l'ultima modifica.
- **Il CSS non cambia.** Hai salvato `css/custom.css`? Ricarica con Cmd+Shift+R (Mac) o Ctrl+F5 (Windows). Se Bootstrap vince ancora, il tuo selettore è meno specifico: aggiungi la classe del template davanti (`.template-copertina .mia-classe`).
- **Il JS non parte.** Tasto destro > Ispeziona > Console: deve comparire "MOI 2026: custom.js caricato", e gli errori sono in rosso.
- **"Pagina non trovata" su /workshop/.** In bacheca, Impostazioni > Permalink, premi "Salva le modifiche" senza cambiare nulla.
- **`/en/` mostra la home italiana o "Pagina non trovata".** Manca la home inglese: Pagine > Home > **+** nella colonna dell'inglese. Poi Impostazioni > Permalink > Salva le modifiche.
- **Il menu inglese è vuoto.** Aspetto > Menu > Gestisci posizioni: assegna il menu inglese alla riga English di Primary Menu.
- **Sulla pagina inglese le foto o i docenti non compaiono.** La copia inglese è stata fatta con una versione vecchia del tema: fai Pull, apri la copia inglese e premi Aggiorna.
- **I testi fissi restano in italiano sulle pagine inglesi.** Manca la loro traduzione in `languages/en_US.po`: avvisa chi insegna.
- **Il template non compare nel menu a tendina.** Controlla la riga `Template Name:` in cima al file e che il file sia dentro `page-templates/`.
