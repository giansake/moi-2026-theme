# MOI 2026 · Tema del sito

Il tema WordPress del sito Matter of Identity 2026 di NABA Milano, costruito durante la settimana dei workshop (30 novembre - 4 dicembre 2026). Il sito racconta solo i workshop di Milano: Roma quest'anno ha un sito suo.

È un **tema figlio di [Understrap](https://understrap.com/)**, che porta con sé [Bootstrap 5](https://getbootstrap.com/docs/5.2/). Le regole del progetto sono in [CLAUDE.md](CLAUDE.md): valgono per noi e per qualsiasi strumento AI.

Questa guida esiste anche come pagina web, con un esempio interattivo della gerarchia dei template: [docs/guida.html](docs/guida.html) (scaricala, o aprila dalla cartella del tema, e aprila nel browser).

---

## 1. Come funziona un tema

Un tema WordPress è una cartella di file PHP, CSS e JS dentro `wp-content/themes/`. WordPress prende i **contenuti** dal database (titoli, testi, immagini scritti in bacheca) e il tema decide **come mostrarli**.

Noi usiamo due temi insieme:

| | Cartella | Cosa fa | Si modifica? |
|---|---|---|---|
| **Tema padre** | `themes/understrap` | Header, menu, footer, Bootstrap, tutti i template di base | **No**, mai. Si aggiorna da solo |
| **Tema figlio** | `themes/moi-child` | Le nostre modifiche | **Sì**, è questo repository |

La regola d'oro: **se nel figlio c'è un file con lo stesso nome di uno del padre, vince quello del figlio**. Tutto quello che il figlio non ha, WordPress lo prende dal padre.

---

## 2. Quale file disegna quale pagina

Quando apri un indirizzo, WordPress cerca il template più specifico che esiste, prima nel figlio e poi nel padre. Si chiama **gerarchia dei template**.

| Indirizzo | Cosa mostra | File (il primo che esiste) |
|---|---|---|
| `/workshop/talking-objects/` | un workshop | `single-workshop.php` → `single.php` → `index.php` |
| `/workshop/` | tutti i workshop | `archive-workshop.php` → `archive.php` → `index.php` |
| `/tipo/nome-del-tipo/` | i workshop di un tipo | `archive-workshop.php` (lo decide `functions.php`) |
| `/chi-siamo/` | una pagina | il **template scelto nell'editor** → `page.php` → `index.php` |
| un articolo | un post | il **template scelto nell'editor** → `single.php` → `index.php` |

`single-workshop.php` e `archive-workshop.php` sono nel nostro tema, gli altri arrivano da Understrap.

Ogni template ha la stessa forma:

```php
<?php get_header(); ?>    // la parte alta: logo e menu (header.php di Understrap)

   ... il contenuto della pagina ...

<?php get_footer(); ?>    // la parte bassa: footer e script (footer.php di Understrap)
```

---

## 3. Il Loop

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

### I workshop usano i campi (SCF)

I workshop non hanno il testo dell'editor: le loro informazioni sono campi (docenti, date, copertina...). Dentro il Loop si leggono così:

```php
<?php the_field( 'luogo' ); ?>            // stampa il campo

<?php $copertina = get_field( 'copertina' ); ?>   // prende il campo senza stamparlo
<img src="<?php echo esc_url( $copertina['url'] ); ?>" alt="">
```

| Campo | Nome nel codice |
|---|---|
| Sottotitolo inglese | `sottotitolo_en` |
| Docenti (ripetitore: una riga per docente) | `docenti`, e in ogni riga `nome` e `bio` (vedi sotto) |
| Immagine di copertina | `copertina` (immagine: `['url']`, `['sizes']['card']`, `['sizes']['large']`) |
| Descrizione | `descrizione` |
| Luogo e aula / Date | `luogo` / `date` |
| Galleria | `galleria`: un elenco di immagini nell'ordine scelto in bacheca (vedi `snippets/galleria-workshop.php`) |
| Video (file MP4) | `video` (è l'indirizzo del file) |
| Crediti redazione | `crediti` |

### Da dove arriva il Workshop

Il tipo di contenuto **Workshop** non si crea a mano: lo crea il tema, in `functions.php` (la funzione `register_post_type`). Appena attivi **MOI 2026** compare la voce **Workshop** nel menu a sinistra della bacheca, con "Aggiungi workshop". Se non la vedi, il tema attivo non è MOI 2026, oppure la tua copia del tema è vecchia (in GitHub Desktop: Fetch origin, poi Pull).

### Come funziona SCF (i campi)

WordPress da solo ha titolo, testo e immagine in evidenza. **SCF** (Secure Custom Fields) aggiunge altri campi, con un nome e un tipo, e li mostra nella pagina di modifica. È gratuito, è mantenuto da WordPress.org ed è nato da ACF (Advanced Custom Fields): funziona allo stesso modo, ma ha anche il **Ripetitore** e la **Galleria**, che in ACF sono a pagamento.

Tre pezzi:

1. **Il gruppo di campi**: una scheda con dei campi dentro. Il nostro si chiama "Workshop" (docenti, date, copertina...). Si vede in bacheca, SCF > Gruppi di campi.
2. **La regola di posizionamento**: dove compare il gruppo. Il nostro dice "Mostra questo gruppo di campo se Post type è uguale a Workshop": per questo i campi compaiono solo nei workshop.
3. **Il template**: legge il campo con il suo **nome del campo** (`luogo`, `copertina`...), con `the_field()` o `get_field()`.

Il viaggio di un'informazione: la scrivi in bacheca nel campo "Luogo e aula" → WordPress la salva nel database → `the_field( 'luogo' )` nel template la stampa nella pagina.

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

Un workshop può avere più docenti. Il campo `docenti` è un **Ripetitore**: in bacheca si preme "Aggiungi docente" e compare una riga nuova con Nome e Bio. Nel template si legge con un piccolo Loop, uguale a quello di WordPress:

```php
<?php while ( have_rows( 'docenti' ) ) : ?>      // c'è ancora un docente?
    <?php the_row(); ?>                          // preparalo
    <span><?php the_sub_field( 'nome' ); ?></span>   // un campo della riga
    <span><?php the_sub_field( 'bio' ); ?></span>
<?php endwhile; ?>
```

`have_rows()` e `the_row()` fanno per le righe quello che `have_posts()` e `the_post()` fanno per i contenuti. `the_sub_field()` è come `the_field()`, ma per un campo della riga. Lo trovi in `single-workshop.php` e in `snippets/card-workshop.php`.

**Dove stanno i campi.** Nel tema, in `acf-json/group_workshop.json`: SCF li legge da lì (la cartella si chiama ancora `acf-json`), per questo arrivano con il clone del repository e funzionano subito. In SCF > Gruppi di campi vedrai "Sincronizzazione disponibile": per usare i campi non serve premere nulla. Si preme "Sincronizza" solo per vedere e modificare il gruppo in bacheca.

### Esercizio: aggiungi un campo

Da provare sul tuo sito, **senza fare commit** dei campi (i campi del sito li decide il docente con la redazione).

1. SCF > Gruppi di campi > Sincronizza, poi apri il gruppo **Workshop**.
2. **Aggiungi campo**: Etichetta campo "Hashtag", Tipo di campo **Testo**. Il nome campo diventa `hashtag`. **Salva le modifiche**.
3. Workshop > apri un workshop: in fondo c'è il campo Hashtag. Scrivi `#moi2026` e aggiorna.
4. In `single-workshop.php`, dentro il Loop, aggiungi `<span class="workshop-hashtag"><?php the_field( 'hashtag' ); ?></span>` e ricarica la pagina del workshop.
5. Fine: in GitHub Desktop vedrai `acf-json/group_workshop.json` modificato. Tasto destro sul file > **Discard changes**. Se non sei della coppia 5, fai lo stesso con `single-workshop.php`. Fai commit solo dei file della tua coppia.

---

## 4. I template personalizzati

Nella cartella `page-templates/` ci sono due template che si possono scegliere **per qualsiasi pagina o articolo**:

| File | Nome nell'editor | Cosa fa |
|---|---|---|
| `template-copertina.php` | MOI Copertina | immagine in evidenza grande, testo in una colonna al centro |
| `template-due-colonne.php` | MOI Due colonne | testo a sinistra, immagine e info a destra |

**Come si usano.** In bacheca apri una pagina o un articolo. Nel pannello a destra, sotto **Template**, scegli "MOI Copertina" o "MOI Due colonne". Aggiorna e guarda il sito.

**Perché compaiono lì.** Per via di queste righe in cima al file:

```php
/**
 * Template Name: MOI Copertina          ← il nome nel menu a tendina
 * Template Post Type: post, page        ← dove si può scegliere: articoli e pagine
 */
```

**Per crearne uno nuovo.** Copia uno dei due file dentro `page-templates/`, dagli un nome nuovo (`template-mio.php`), cambia la riga `Template Name:` e modifica l'HTML. Appare subito nel menu a tendina.

---

## 5. Dove si scrive

| Cosa | File |
|---|---|
| HTML e PHP | i template (`page-templates/`, `single-workshop.php`, `archive-workshop.php`) |
| CSS | **`css/custom.css`** |
| JavaScript | **`js/custom.js`** |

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

## 6. Partire

Serve: [Local](https://localwp.com/) 10 o successivo, [GitHub Desktop](https://desktop.github.com/) con il tuo account GitHub (per fare push serve l'invito al repository), un editor come [Visual Studio Code](https://code.visualstudio.com/).

Il sito WordPress lo crea ognuno sul proprio computer. Poi si installano i due temi: il padre da WordPress, il figlio da GitHub.

### Creare il sito

1. **Nuovo sito in Local.** Pulsante "+" > "Create a new site", nome `moi-2026`, ambiente **"Custom" con PHP 8.2.36** (o più recente; web server e database lasciali come sono). Scegli utente e password della bacheca (per esempio `admin` e `admin`: è un sito solo tuo). Poi "WP Admin" apre la bacheca.
2. **Lingua e permalink.** Settings > General > Site Language: **Italiano**, salva (da qui la bacheca è in italiano). Poi Impostazioni > Permalink: **Nome articolo**, salva. Senza questo, `/workshop/` non funziona.
3. **Plugin dei campi.** Plugin > Aggiungi nuovo plugin, cerca **Secure Custom Fields** (di WordPress.org), Installa, Attiva. Gestisce i campi dei workshop. Se avevi già installato Advanced Custom Fields, va bene lo stesso: SCF lo spegne da solo.
4. **Tema padre.** Aspetto > Temi > Aggiungi nuovo tema, cerca **Understrap**, Installa. **Non attivarlo**: è il padre, lavora da sotto.
5. **Tema figlio.** In Local, "Site folder" apre la cartella del sito: il figlio va in `app/public/wp-content/themes/moi-child`. In GitHub Desktop: File > Clone repository > URL, indirizzo `https://github.com/giansake/moi-2026-theme.git`, e come Local path la cartella `themes` del sito seguita da `moi-child`. **Attenzione al nome:** GitHub Desktop propone `moi-2026-theme`, va cambiato in `moi-child`.
6. **Attiva il figlio.** Aspetto > Temi: attiva **MOI 2026**. Compare il menu Workshop nella bacheca.
7. **Workshop di prova** (consigliato). In Local, tasto destro sul sito > "Open site shell", poi:

   ```
   wp eval-file wp-content/themes/moi-child/setup/contenuti-demo.php
   ```

   Crea 5 workshop dell'edizione 2025 con testi e immagini veri. Oppure aggiungine qualcuno a mano da Workshop > Aggiungi workshop.
8. **Menu** (facoltativo). Aspetto > Menu: crea un menu con "Workshop" e le pagine che vuoi, posizione **Primary Menu**, salva.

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
3. **Commit piccoli e frequenti**, con un messaggio che dice cosa è cambiato. Push a fine mattina e a fine giornata. La sera il docente unisce i rami.

| Coppia | Lavora su |
|---|---|
| 1 | header, menu, footer (solo CSS e JS: i file sono di Understrap) |
| 2 | `page-templates/template-copertina.php` |
| 3 | `page-templates/template-due-colonne.php` |
| 4 | `archive-workshop.php`, `snippets/card-workshop.php` |
| 5 | `single-workshop.php` |

Solo il docente tocca `functions.php`, `snippets/` (tranne la card), `acf-json/`, `setup/` e `wpml-config.xml`.

---

## 7. Se qualcosa non va

- **Il sito si apre ma la bacheca dà 404 o 502.** È la versione di PHP: in Local, nella scheda del sito (Overview), cambia **PHP version** in 8.2.36 o più recente, poi riavvia il sito.
- **Windows: la bacheca dà 502 e in "Open site shell" compare "Un criterio di controllo dell'applicazione ha bloccato il file".** Windows 11 (Smart App Control) blocca i file di PHP di Local. Sicurezza di Windows > Controllo app e browser > Impostazioni Smart App Control > **Disattivato**, poi riavvia Local e il sito. Attenzione: una volta spento non si riaccende senza reinstallare Windows, quindi decidi tu. Se l'opzione è grigia, il computer è gestito dalla scuola o dall'azienda: lavora in coppia con un compagno.
- **Il sito dice che serve Secure Custom Fields.** Il plugin dei campi non è attivo: Plugin > Aggiungi nuovo plugin, Secure Custom Fields, Installa, Attiva.
- **La bacheca dice che mancano Ripetitore e Galleria.** È attivo ACF free invece di SCF: installa e attiva Secure Custom Fields (ACF si spegne da solo).
- **"Manca il tema padre" in Aspetto > Temi.** Understrap non è installato: vedi il passo 4.
- **Il tema MOI 2026 non compare.** La cartella clonata non si chiama `moi-child` o non è dentro `wp-content/themes/`.
- **Pagina bianca o errore dopo una modifica.** Quasi sempre è un errore di PHP nell'ultimo file salvato (un `;` o un `?>` mancante). Il messaggio dice file e riga: correggi lì, oppure annulla l'ultima modifica.
- **Il CSS non cambia.** Hai salvato `css/custom.css`? Ricarica con Cmd+Shift+R (Mac) o Ctrl+F5 (Windows). Se Bootstrap vince ancora, il tuo selettore è meno specifico: aggiungi la classe del template davanti (`.template-copertina .mia-classe`).
- **Il JS non parte.** Tasto destro > Ispeziona > Console: deve comparire "MOI 2026: custom.js caricato", e gli errori sono in rosso.
- **"Pagina non trovata" su /workshop/.** In bacheca, Impostazioni > Permalink, premi "Salva le modifiche" senza cambiare nulla.
- **Il template non compare nel menu a tendina.** Controlla la riga `Template Name:` in cima al file e che il file sia dentro `page-templates/`.

---

## Tre lingue

Il sito avrà italiano, inglese e cinese. Quindi:

- i testi fissi scritti nei template vanno in italiano dentro `esc_html_e( 'Testo', 'moi' )` (vedi `snippets/testo-fisso.php`)
- niente Google Fonts, YouTube o Vimeo (in Cina non funzionano): font nel tema, video come file MP4
- niente testo dentro le immagini, perché non si traduce
