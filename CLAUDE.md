# MOI 2026 · Regole del progetto

Tema MOI, costruito sul tema base Understrap (Bootstrap 5.2), per il sito Matter of Identity 2026 di NABA Milano. Il sito riguarda solo Milano: niente città, niente Roma. La guida per gli studenti è in README.md.

## Codice
- Bootstrap 5.2 è disponibile: usare prima le sue classi (griglia, spaziature, card, badge, nav), poi CSS nostro
- Tutto il CSS nostro va in css/custom.css, tutto il JS in js/custom.js, nella sezione della propria coppia
- JavaScript semplice, niente jQuery, niente librerie esterne
- Niente Sass, npm o build: child-theme.min.css e child-theme.min.js non si modificano
- Classi nostre in italiano, minuscole, con trattino (card-workshop, copertina-titolo)
- Un commento in italiano sopra ogni blocco CSS o JS che spiega cosa succede

## WordPress
- Il tema base (themes/understrap) non si modifica mai
- I template personalizzati stanno in page-templates/ e iniziano con Template Name e Template Post Type
- I campi dei workshop (plugin Secure Custom Fields) si leggono solo con get_field e the_field; il ripetitore docenti con have_rows, the_row e the_sub_field
- Usare gli snippet in snippets/ come base, non inventare nuove query
- Non modificare functions.php, non installare plugin

## Testi e lingue
- Il sito ha italiano (predefinito) e inglese, con il plugin Polylang: una copia per lingua di ogni workshop e pagina
- Nei template non si controlla la lingua: the_field e have_rows restituiscono già la lingua della pagina
- Ogni testo fisso scritto in un template va in italiano dentro esc_html_e( 'Testo', 'moi' ), vedi snippets/testo-fisso.php
- Niente Google Fonts, niente YouTube o Vimeo: font e video stanno nel tema o nella libreria media
- Niente testo dentro le immagini

## File e coppie
- Coppia 1: header, menu, footer (solo custom.css e custom.js, i template sono di Understrap)
- Coppia 2: page-templates/template-copertina.php
- Coppia 3: page-templates/template-due-colonne.php
- Coppia 4: archive-workshop.php, snippets/card-workshop.php
- Coppia 5: single-workshop.php
- Solo chi insegna: functions.php, snippets/ (tranne card-workshop.php), acf-json/, setup/, languages/, wpml-config.xml

## Lavoro con l'AI
- Prima di generare codice, chiedere quale template e quale sezione di custom.css si sta modificando
- Generare il minimo necessario, uno step alla volta
- Spiegare ogni regola CSS proposta in una riga
