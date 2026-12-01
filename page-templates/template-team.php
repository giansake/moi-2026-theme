<?php
/**
 * Template Name: MOI Team
 * Template Post Type: page
 *
 * COSA FA: la pagina di un team della redazione (figlia della pagina "Redazione"):
 * Team Copy, Social, Video, Motion, Web e Supervisori. Il team si riconosce dallo slug
 * della pagina: team-copy, team-social, team-video, team-motion, team-web, team-supervisori.
 *
 * L'IDEA: ogni team è un modulo del poster. Ha un suo colore (tra quelli dell'identità)
 * e la sua icona, che nell'apertura diventa una grande composizione animata.
 * La pagina alterna fasce bordeaux, sabbia e bianche, come un giornale:
 *   1. Apertura (bordeaux + colore del team): nome (H1), missione, tre dati, composizione
 *      (per il team Motion il video del ledwall)
 *   2. Cosa facciamo (sabbia): tre voci numerate
 *   3. Il lavoro (bianco): mosaico, una immagine grande e due piccole, con didascalie e crediti
 *   4. Come lavoriamo (bordeaux): quattro passi con i numeri dentro un modulo colorato
 *   5. Le persone (bianco): nome e ruolo di chi ha lavorato nel team
 *   6. In parole nostre (sabbia): il testo della pagina scritto dal team
 *   7. Racconti del team (bianco) e Gli altri team (sabbia)
 * Mobile first: telefono, poi tablet (da 768px), poi da 1024px apertura e mosaico affiancati.
 *
 * COSA SCRIVE IL TEAM IN BACHECA (Pagine > Redazione > Team ...), senza toccare il codice
 * e senza nuovi plugin o campi:
 * - IL TESTO della pagina = "In parole nostre": paragrafi e titoli H3;
 * - LA PRIMA GALLERIA del testo (blocco Galleria) = il mosaico "Il lavoro": la prima immagine
 *   è quella grande, le due dopo quelle piccole, le altre vanno in una fila sotto.
 *   Alt e didascalia di ogni immagine (nella didascalia anche il credito: "Foto: Nome Cognome").
 *   Nel testo la galleria non si ripete. Finché manca, al suo posto ci sono tre riquadri
 *   "Materiale in arrivo" nel colore del team;
 * - UN ELENCO puntato con la classe CSS "persone" (pannello Avanzate > Classi CSS aggiuntive)
 *   = la sezione "Le persone": una riga per persona, "Nome Cognome · ruolo".
 *   Nel testo l'elenco non si ripete. Finché manca, righe "Nome Cognome · ruolo" segnate come segnaposto;
 * - L'IMMAGINE IN EVIDENZA = la foto del team, accanto all'elenco delle persone (alt e didascalia
 *   dalla libreria media). Se manca, l'elenco prende tutta la larghezza: nessun riquadro vuoto.
 * Perché così: il plugin Secure Custom Fields nasconde i "Campi personalizzati" di WordPress
 * e non possiamo aggiungere campi o toccare functions.php; galleria ed elenco sono blocchi
 * che ogni studente sa già usare, e ogni lingua (Polylang) ha la sua copia della pagina.
 *
 * LA REGIA (colore, composizione, frasi fisse) sta nell'elenco $team qui sotto:
 * resta uguale per tutti e i testi fissi si traducono con il file .po.
 * Media del team Motion: img/team-motion/ (versioni web dei file del team, WebP, MP4 e WebM).
 *
 * CSS: css/custom.css, sezione "TEAM · Sottopagine dei team" (classi team-...), più le classi
 * della Home (home-sezione, home-sezione-sabbia, home-sezione-titolo, home-racconti-testa,
 * home-racconti-tutti, card-racconto, torna-su) e delle pagine (pagina-intro, pagina-contenuto).
 * JS: js/custom.js, sezione "TEAM" (video del ledwall: parte solo se il movimento è libero).
 */

get_header();

// Cartella del tema: da qui prendiamo le immagini in img/
$cartella_img = get_stylesheet_directory_uri() . '/img';

/*
 * I SEI TEAM. La chiave è lo slug della pagina senza "team-": dà l'icona (img/team-copy.svg),
 * il colore (classe team-tinta-copy in custom.css) e la composizione.
 * - nome, missione (una frase), strumenti, uscite (cosa produce il team): l'apertura;
 * - fare: tre voci di "Cosa facciamo" (titolo, frase);
 * - passi: quattro passi di "Come lavoriamo" (titolo, frase);
 * - ruoli: i ruoli del team, usati nei segnaposto "Nome Cognome · ruolo" finché mancano i nomi;
 * - attesi: tre materiali che arriveranno, scritti sotto i riquadri "Materiale in arrivo";
 * - forme: la grande composizione, ridisegnata dall'icona del team (griglia 96 × 96):
 *   array( x, y, larghezza, altezza, colore ) per i rettangoli,
 *   array( 'punti', 'x,y x,y x,y', colore ) per un triangolo; i colori sono classi team-forma-...;
 * - moduli: tre simboli dei temi (img/tema-NN.svg) accanto all'icona, come nel poster;
 * - gesto: come entrano le forme ("gira" = il gesto dei simboli dei temi, "scrive" = da sinistra);
 * - workshop: slug del racconto del team (un workshop), se c'è;
 * - lavori: materiale già pronto nel tema (solo Motion), usato se la pagina non ha una galleria.
 */
$team = array(
	'copy'        => array(
		'nome'      => __( 'Team Copy', 'moi' ),
		'missione'  => __( 'Diamo parole ai workshop: interviste, racconti e testi del sito, in italiano e in inglese.', 'moi' ),
		'strumenti' => __( 'Registratore, taccuino, Google Docs, WordPress', 'moi' ),
		'uscite'    => __( 'Interviste, racconti, testi del sito in due lingue', 'moi' ),
		'fare'      => array(
			array( __( 'Interviste', 'moi' ), __( 'Parliamo con docenti e studenti durante il workshop. Ogni citazione è registrata e verificata prima di diventare testo.', 'moi' ) ),
			array( __( 'Racconti', 'moi' ), __( 'Ogni workshop diventa un racconto: cosa è successo in aula, chi c’era, cosa resta a chi legge.', 'moi' ) ),
			array( __( 'Due lingue', 'moi' ), __( 'Riscriviamo ogni testo in inglese: non parola per parola, ma lo stesso racconto per chi legge in un’altra lingua.', 'moi' ) ),
		),
		'passi'     => array(
			array( __( 'Ascoltare', 'moi' ), __( 'In aula prendiamo appunti e registriamo, con il permesso di chi parla.', 'moi' ) ),
			array( __( 'Scrivere', 'moi' ), __( 'La prima stesura arriva entro sera: titolo, sottotitolo, citazioni.', 'moi' ) ),
			array( __( 'Verificare', 'moi' ), __( 'Nomi, date e citazioni si controllano con chi le ha dette.', 'moi' ) ),
			array( __( 'Tradurre', 'moi' ), __( 'Scriviamo la versione inglese, poi il testo passa ai supervisori.', 'moi' ) ),
		),
		'ruoli'     => array( __( 'interviste', 'moi' ), __( 'scrittura', 'moi' ), __( 'traduzione in inglese', 'moi' ), __( 'revisione dei testi', 'moi' ), __( 'titoli e sottotitoli', 'moi' ), __( 'coordinamento', 'moi' ) ),
		'attesi'    => array( __( 'Le interviste in aula', 'moi' ), __( 'Taccuini e scalette', 'moi' ), __( 'Un racconto in due lingue', 'moi' ) ),
		'forme'     => array(
			array( 16, 22, 64, 12, 'bordeaux' ),
			array( 16, 42, 52, 12, 'bordeaux' ),
			array( 16, 62, 28, 12, 'bordeaux' ),
			array( 50, 58, 8, 20, 'bordeaux' ),
		),
		'moduli'    => array( 'tema-05', 'tema-02', 'tema-09' ),
		'gesto'     => 'scrive',
		'workshop'  => 'matter-of-identity-team-copy',
		'lavori'    => array(),
	),
	'social'      => array(
		'nome'      => __( 'Team Social', 'moi' ),
		'missione'  => __( 'Portiamo i racconti su Instagram e TikTok e riportiamo le persone sul sito.', 'moi' ),
		'strumenti' => __( 'Telefono, app di montaggio, Figma, Instagram, TikTok', 'moi' ),
		'uscite'    => __( 'Storie, caroselli, video verticali', 'moi' ),
		'fare'      => array(
			array( __( 'Storie dal vivo', 'moi' ), __( 'Durante i workshop raccontiamo l’aula in tempo reale, con brevi storie verticali.', 'moi' ) ),
			array( __( 'Caroselli e video brevi', 'moi' ), __( 'Ogni racconto del sito ha la sua versione social, con il link per leggerlo tutto.', 'moi' ) ),
			array( __( 'Una griglia riconoscibile', 'moi' ), __( 'I moduli dell’identità diventano la griglia dei post: chi scorre riconosce MOI prima di leggere.', 'moi' ) ),
		),
		'passi'     => array(
			array( __( 'Scegliere i momenti', 'moi' ), __( 'Ogni mattina decidiamo con la redazione cosa portare sui social.', 'moi' ) ),
			array( __( 'Girare in verticale', 'moi' ), __( 'Riprese brevi con il telefono, sempre con il permesso di chi è inquadrato.', 'moi' ) ),
			array( __( 'Comporre con i moduli', 'moi' ), __( 'Titoli, colori e moduli del design system, mai testo dentro le foto.', 'moi' ) ),
			array( __( 'Pubblicare', 'moi' ), __( 'Dopo il via libera dei supervisori, con sottotitoli e link al racconto.', 'moi' ) ),
		),
		'ruoli'     => array( __( 'storie', 'moi' ), __( 'riprese verticali', 'moi' ), __( 'grafica dei post', 'moi' ), __( 'testi dei post', 'moi' ), __( 'calendario', 'moi' ) ),
		'attesi'    => array( __( 'Le storie dal workshop', 'moi' ), __( 'Un carosello', 'moi' ), __( 'La griglia del profilo', 'moi' ) ),
		'forme'     => array(
			array( 10, 12, 46, 32, 'bordeaux' ),
			array( 10, 44, 12, 12, 'bordeaux' ),
			array( 40, 48, 46, 6, 'bordeaux' ),
			array( 40, 74, 46, 6, 'bordeaux' ),
			array( 40, 48, 6, 32, 'bordeaux' ),
			array( 80, 48, 6, 32, 'bordeaux' ),
			array( 74, 80, 12, 8, 'bordeaux' ),
		),
		'moduli'    => array( 'tema-08', 'tema-03', 'tema-10' ),
		'gesto'     => 'gira',
		'workshop'  => 'matter-of-identity-team-social',
		'lavori'    => array(),
	),
	'video'       => array(
		'nome'      => __( 'Team Video', 'moi' ),
		'missione'  => __( 'Riprendiamo, montiamo e sottotitoliamo i video dei workshop.', 'moi' ),
		'strumenti' => __( 'Camere leggere, microfoni, software di montaggio', 'moi' ),
		'uscite'    => __( 'Video brevi, interviste filmate, sottotitoli in due lingue', 'moi' ),
		'fare'      => array(
			array( __( 'Riprese in aula', 'moi' ), __( 'Seguiamo i workshop con camere leggere e microfoni discreti: il lavoro in aula viene prima della ripresa.', 'moi' ) ),
			array( __( 'Montaggio', 'moi' ), __( 'Da ore di girato a pochi minuti: scegliamo i gesti, le voci e i momenti che raccontano il workshop.', 'moi' ) ),
			array( __( 'Sottotitoli, sempre', 'moi' ), __( 'Ogni video ha i sottotitoli in italiano e in inglese e una trascrizione: si guarda anche senza audio.', 'moi' ) ),
		),
		'passi'     => array(
			array( __( 'Preparare', 'moi' ), __( 'Scaletta delle riprese e permessi firmati prima di accendere la camera.', 'moi' ) ),
			array( __( 'Riprendere', 'moi' ), __( 'Inquadrature fisse e mani al lavoro, senza disturbare la lezione.', 'moi' ) ),
			array( __( 'Montare', 'moi' ), __( 'Un primo montaggio in giornata, rivisto con il team Copy.', 'moi' ) ),
			array( __( 'Sottotitolare', 'moi' ), __( 'Sottotitoli in due lingue e trascrizione, poi la revisione.', 'moi' ) ),
		),
		'ruoli'     => array( __( 'riprese', 'moi' ), __( 'audio', 'moi' ), __( 'montaggio', 'moi' ), __( 'sottotitoli', 'moi' ), __( 'colore', 'moi' ) ),
		'attesi'    => array( __( 'Le riprese in aula', 'moi' ), __( 'Un fotogramma dal montaggio', 'moi' ), __( 'Un video con i sottotitoli', 'moi' ) ),
		'forme'     => array(
			array( 0, 0, 96, 96, 'bordeaux' ),
			array( 8, 8, 10, 8, 'sabbia' ),
			array( 26, 8, 10, 8, 'sabbia' ),
			array( 43, 8, 10, 8, 'sabbia' ),
			array( 60, 8, 10, 8, 'sabbia' ),
			array( 78, 8, 10, 8, 'sabbia' ),
			array( 8, 80, 10, 8, 'sabbia' ),
			array( 26, 80, 10, 8, 'sabbia' ),
			array( 43, 80, 10, 8, 'sabbia' ),
			array( 60, 80, 10, 8, 'sabbia' ),
			array( 78, 80, 10, 8, 'sabbia' ),
			array( 'punti', '34,28 34,68 68,48', 'arancio' ),
		),
		'moduli'    => array( 'tema-04', 'tema-06', 'tema-02' ),
		'gesto'     => 'gira',
		'workshop'  => 'matter-of-identity-team-video',
		'lavori'    => array(),
	),
	'motion'      => array(
		'nome'      => __( 'Team Motion', 'moi' ),
		'missione'  => __( 'Animiamo il titolo, i moduli e il ledwall di MOI 2026.', 'moi' ),
		'strumenti' => __( 'Illustrator, After Effects', 'moi' ),
		'uscite'    => __( 'Ledwall, trittico, serie dei numeri, immagine del profilo', 'moi' ),
		'fare'      => array(
			array( __( 'Il ledwall', 'moi' ), __( 'Tredici moduli animati e ripetuti su una griglia: quadrati, croci e diamanti si accendono a ondate intorno al titolo.', 'moi' ) ),
			array( __( 'Il trittico', 'moi' ), __( 'Tre poster verticali che, uno accanto all’altro, diventano un’immagine sola, con il titolo e le date.', 'moi' ) ),
			array( __( 'La curva del movimento', 'moi' ), __( 'Tutte le animazioni del sito usano la nostra curva: parte piano, accelera e si posa con calma.', 'moi' ) ),
		),
		'passi'     => array(
			array( __( 'Disegnare i moduli', 'moi' ), __( 'Tredici moduli in Illustrator, su una griglia di 96 pixel.', 'moi' ) ),
			array( __( 'Comporre il campo', 'moi' ), __( 'I moduli si ripetono e lasciano spazio al titolo e alle date.', 'moi' ) ),
			array( __( 'Animare', 'moi' ), __( 'In After Effects, con la curva cubic-bezier(0.66, 0, 0.34, 1).', 'moi' ) ),
			array( __( 'Esportare', 'moi' ), __( 'Un formato per ogni uscita: ledwall, poster, social e sito.', 'moi' ) ),
		),
		'ruoli'     => array( __( 'disegno dei moduli', 'moi' ), __( 'animazione', 'moi' ), __( 'ledwall', 'moi' ), __( 'poster', 'moi' ), __( 'esportazioni', 'moi' ) ),
		'attesi'    => array( __( 'Il trittico', 'moi' ), __( 'L’immagine del profilo', 'moi' ), __( 'La prova del ledwall', 'moi' ) ),
		'forme'     => array(
			array( 10, 74, 10, 10, 'bordeaux' ),
			array( 24, 56, 16, 16, 'bordeaux' ),
			array( 44, 34, 22, 22, 'bordeaux' ),
			array( 62, 8, 26, 26, 'bordeaux' ),
		),
		'moduli'    => array( 'tema-01', 'tema-07', 'tema-03' ),
		'gesto'     => 'gira',
		'workshop'  => 'matter-of-identity-team-motion',
		// Materiale pronto: tipo (trittico, immagine, serie), file in img/, misure, alt, didascalia
		'lavori'    => array(
			array(
				'tipo'       => 'trittico',
				'didascalia' => __( 'Il trittico per i social, tre tavole 1080 × 1350', 'moi' ),
			),
			array(
				'tipo'       => 'immagine',
				'file'       => 'team-motion/profilo.webp',
				'misure'     => array( 800, 800 ),
				'alt'        => __( 'Moduli rosa, arancio e verde acqua su fondo bordeaux, ritagliati in un quadrato', 'moi' ),
				'didascalia' => __( 'L’immagine del profilo social', 'moi' ),
			),
			array(
				'tipo'       => 'immagine',
				'file'       => 'team-motion/prova-ledwall.webp',
				'misure'     => array( 1200, 400 ),
				'alt'        => __( 'Il titolo Matter of Identity 2026 su un campo bordeaux di moduli colorati, in formato panoramico', 'moi' ),
				'didascalia' => __( 'Prova di impaginazione del ledwall', 'moi' ),
				'contieni'   => true,
			),
			array(
				'tipo'       => 'serie',
				'didascalia' => __( 'La serie dei numeri, da 1 a 5, per i post quadrati', 'moi' ),
				'immagini'   => array(
					array( 'team-motion/numero-1.webp', __( 'Il numero 1 in bordeaux su un campo chiaro di piccoli moduli colorati', 'moi' ) ),
					array( 'team-motion/numero-2.webp', __( 'Il numero 2 in rosso lampone su un campo chiaro di moduli', 'moi' ) ),
					array( 'team-motion/numero-3.webp', __( 'Il numero 3 in corallo su un campo chiaro di moduli', 'moi' ) ),
					array( 'team-motion/numero-4.webp', __( 'Il numero 4 in arancio su un campo chiaro di moduli', 'moi' ) ),
					array( 'team-motion/numero-5.webp', __( 'Il numero 5 in giallo su un campo chiaro di moduli', 'moi' ) ),
				),
			),
		),
	),
	'web'         => array(
		'nome'      => __( 'Team Web', 'moi' ),
		'missione'  => __( 'Progettiamo e sviluppiamo il sito in WordPress, accessibile e mobile first.', 'moi' ),
		'strumenti' => __( 'Figma, WordPress, Bootstrap 5', 'moi' ),
		'uscite'    => __( 'Il sito, il design system, i template delle pagine', 'moi' ),
		'fare'      => array(
			array( __( 'Il design system', 'moi' ), __( 'Colori, caratteri, spazi e componenti in Figma, tradotti in variabili del codice.', 'moi' ) ),
			array( __( 'Le pagine', 'moi' ), __( 'Un tema WordPress costruito su Bootstrap: ogni pagina è una griglia di moduli, come il poster.', 'moi' ) ),
			array( __( 'Accessibile da subito', 'moi' ), __( 'Contrasti, focus visibile, bersagli di 44 pixel, movimento che si ferma: le regole vengono prima del codice.', 'moi' ) ),
		),
		'passi'     => array(
			array( __( 'Progettare', 'moi' ), __( 'Prima il telefono, poi tablet e desktop, in Figma.', 'moi' ) ),
			array( __( 'Sviluppare', 'moi' ), __( 'Template, CSS e JavaScript semplice, una coppia per parte del sito.', 'moi' ) ),
			array( __( 'Controllare', 'moi' ), __( 'Con la sola tastiera e a 390, 834 e 1440 pixel, in Chrome e Safari.', 'moi' ) ),
			array( __( 'Pubblicare', 'moi' ), __( 'Codice, Figma e documentazione si aggiornano lo stesso giorno.', 'moi' ) ),
		),
		'ruoli'     => array( __( 'design system', 'moi' ), __( 'header e footer', 'moi' ), __( 'archivio', 'moi' ), __( 'articolo', 'moi' ), __( 'accessibilità', 'moi' ), __( 'contenuti', 'moi' ) ),
		'attesi'    => array( __( 'Il design system in Figma', 'moi' ), __( 'Le pagine sul telefono', 'moi' ), __( 'La prova con la tastiera', 'moi' ) ),
		'forme'     => array(
			array( 12, 12, 72, 72, 'sabbia' ),
			array( 12, 12, 72, 14, 'bordeaux' ),
			array( 12, 12, 4, 72, 'bordeaux' ),
			array( 80, 12, 4, 72, 'bordeaux' ),
			array( 12, 80, 72, 4, 'bordeaux' ),
			array( 20, 16, 6, 6, 'giallo' ),
			array( 30, 16, 6, 6, 'giallo' ),
			array( 40, 16, 6, 6, 'giallo' ),
			array( 22, 32, 24, 42, 'lampone' ),
			array( 50, 32, 24, 19, 'bordeaux' ),
			array( 50, 55, 24, 19, 'bordeaux' ),
		),
		'moduli'    => array( 'tema-03', 'tema-09', 'tema-06' ),
		'gesto'     => 'gira',
		'workshop'  => 'matter-of-identity-team-web',
		'lavori'    => array(),
	),
	'supervisori' => array(
		'nome'      => __( 'Team Supervisori', 'moi' ),
		'missione'  => __( 'Seguiamo la redazione e approviamo ogni pubblicazione.', 'moi' ),
		'strumenti' => __( 'Riunioni, revisioni, una lista di controllo', 'moi' ),
		'uscite'    => __( 'Revisioni, via libera, il metodo della redazione', 'moi' ),
		'fare'      => array(
			array( __( 'Accompagnare', 'moi' ), __( 'Seguiamo i cinque team per tutta la settimana: aiutiamo a scegliere, a tagliare, a tenere insieme un racconto solo.', 'moi' ) ),
			array( __( 'Rileggere', 'moi' ), __( 'Ogni pezzo passa da noi: fatti, nomi, crediti, testi alternativi e sottotitoli.', 'moi' ) ),
			array( __( 'Approvare', 'moi' ), __( 'Diamo il via libera alla pubblicazione, sul sito e sui social.', 'moi' ) ),
		),
		'passi'     => array(
			array( __( 'Riunione del mattino', 'moi' ), __( 'Tutti i team insieme: cosa si racconta oggi e chi lo fa.', 'moi' ) ),
			array( __( 'Revisione', 'moi' ), __( 'Leggiamo bozze e montaggi e lasciamo note precise.', 'moi' ) ),
			array( __( 'Correzioni', 'moi' ), __( 'Il team corregge; noi ricontrolliamo con la lista.', 'moi' ) ),
			array( __( 'Via libera', 'moi' ), __( 'Il pezzo è firmato, datato e pubblicato.', 'moi' ) ),
		),
		'ruoli'     => array( __( 'docente', 'moi' ), __( 'docente', 'moi' ), __( 'docente', 'moi' ) ),
		'attesi'    => array( __( 'La riunione del mattino', 'moi' ), __( 'Una bozza con le note', 'moi' ), __( 'La lista di controllo', 'moi' ) ),
		'forme'     => array(
			array( 14, 46, 14, 14, 'sabbia' ),
			array( 28, 60, 14, 14, 'sabbia' ),
			array( 42, 46, 14, 14, 'sabbia' ),
			array( 56, 32, 14, 14, 'sabbia' ),
			array( 70, 18, 14, 14, 'giallo' ),
		),
		'moduli'    => array( 'tema-05', 'tema-09', 'tema-01' ),
		'gesto'     => 'gira',
		'workshop'  => '',
		'lavori'    => array(),
	),
);

// Quale team mostra questa pagina: lo slug senza "team-" (team-motion → motion)
$chiave    = preg_replace( '/^team-/', '', get_post_field( 'post_name', get_the_ID() ) );
$gruppo    = isset( $team[ $chiave ] ) ? $team[ $chiave ] : null;
$posizione = $gruppo ? array_search( $chiave, array_keys( $team ), true ) + 1 : 0;

// La pagina "Redazione" (la madre): per il link "Tutta la redazione" e per gli altri team
$redazione      = get_page_by_path( 'redazione' );
$link_redazione = $redazione ? get_permalink( $redazione ) : home_url( '/' );

/*
 * DAL TESTO DELLA PAGINA: la prima Galleria (mosaico "Il lavoro") e l'elenco con la classe
 * "persone" (sezione "Le persone"). parse_blocks legge i blocchi del testo, senza nuove query.
 */
$immagini_galleria = array(); // id delle immagini e didascalie scritte nella galleria
$persone           = array(); // array( nome, ruolo )
foreach ( parse_blocks( get_post_field( 'post_content', get_the_ID() ) ) as $blocco ) {
	if ( 'core/gallery' === $blocco['blockName'] && ! $immagini_galleria ) {
		foreach ( $blocco['innerBlocks'] as $interno ) {
			if ( ! empty( $interno['attrs']['id'] ) ) {
				// La didascalia scritta nella galleria vince su quella della libreria media
				$didascalia_blocco = preg_match( '/<figcaption[^>]*>(.*?)<\/figcaption>/s', $interno['innerHTML'], $trovata ) ? wp_strip_all_tags( $trovata[1] ) : '';
				$immagini_galleria[] = array( (int) $interno['attrs']['id'], $didascalia_blocco );
			}
		}
	}
	$classi_blocco = isset( $blocco['attrs']['className'] ) ? $blocco['attrs']['className'] : '';
	if ( 'core/list' === $blocco['blockName'] && preg_match( '/(^|\s)persone(\s|$)/', $classi_blocco ) && ! $persone ) {
		// Una riga per persona: "Nome Cognome · ruolo" (va bene anche il trattino al posto del punto)
		preg_match_all( '/<li[^>]*>(.*?)<\/li>/s', render_block( $blocco ), $voci );
		foreach ( $voci[1] as $voce ) {
			$parti = preg_split( '/\s+[·–—-]\s+/u', trim( wp_strip_all_tags( $voce ) ), 2 );
			if ( '' !== $parti[0] ) {
				$persone[] = array( $parti[0], isset( $parti[1] ) ? $parti[1] : '' );
			}
		}
	}
}

/*
 * I RIQUADRI DEL MOSAICO, nell'ordine: prima le immagini della galleria della pagina,
 * altrimenti il materiale già pronto nel tema (Motion); i posti vuoti diventano "Materiale in arrivo".
 * Tre posti nel mosaico; le immagini in più vanno nella fila sotto ("serie").
 */
$riquadri = array();
$serie    = null;
if ( $gruppo && $immagini_galleria ) {
	foreach ( $immagini_galleria as $indice => $immagine ) {
		list( $id_immagine, $didascalia_blocco ) = $immagine;
		$riquadro = array(
			'tipo'       => 'allegato',
			'id'         => $id_immagine,
			'didascalia' => $didascalia_blocco ? $didascalia_blocco : wp_get_attachment_caption( $id_immagine ),
		);
		if ( $indice < 3 ) {
			$riquadri[] = $riquadro;
		} else {
			$serie = $serie ? $serie : array( 'tipo' => 'serie-allegati', 'immagini' => array() );
			$serie['immagini'][] = $riquadro;
		}
	}
} elseif ( $gruppo ) {
	foreach ( $gruppo['lavori'] as $lavoro ) {
		if ( 'serie' === $lavoro['tipo'] ) {
			$serie = $lavoro;
		} else {
			$riquadri[] = $lavoro;
		}
	}
}
$materiale_pronto = (bool) $riquadri;
if ( $gruppo ) {
	for ( $posto = count( $riquadri ); $posto < 3; $posto++ ) {
		$riquadri[] = array(
			'tipo'       => 'attesa',
			'didascalia' => $gruppo['attesi'][ $posto ],
		);
	}
}

/*
 * Stampa le forme della composizione (rettangoli e triangoli) dentro un <svg>.
 * $animate = true: ogni forma ha il suo numero (--i) per entrare una dopo l'altra.
 */
$disegna_forme = function ( $forme, $animate ) {
	foreach ( $forme as $i => $forma ) {
		$ordine = $animate ? ' style="--i:' . (int) $i . '"' : '';
		if ( 'punti' === $forma[0] ) {
			echo '<polygon class="team-forma team-forma-' . esc_attr( $forma[2] ) . '" points="' . esc_attr( $forma[1] ) . '"' . $ordine . '/>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} else {
			echo '<rect class="team-forma team-forma-' . esc_attr( $forma[4] ) . '" x="' . (int) $forma[0] . '" y="' . (int) $forma[1] . '" width="' . (int) $forma[2] . '" height="' . (int) $forma[3] . '"' . $ordine . '/>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}
};
?>

<?php
// id="content": qui arriva il link "Vai al contenuto" di Understrap (tabindex -1 per ricevere il focus).
// <main>: il contenuto principale. team-tinta-...: il colore del team (variabili --team-... in custom.css)
?>
<main class="wrapper template-team p-0<?php echo $gruppo ? ' team-tinta-' . esc_attr( $chiave ) : ''; ?>" id="content" tabindex="-1">

	<?php if ( $gruppo ) : ?>
		<?php
		// Le forme del team una volta sola, da riusare nei riquadri "Materiale in arrivo" (<use>). Solo decorazione
		?>
		<svg class="team-definizioni" aria-hidden="true" focusable="false">
			<symbol id="team-forme" viewBox="0 0 96 96">
				<?php $disegna_forme( $gruppo['forme'], false ); ?>
			</symbol>
		</svg>
	<?php endif; ?>

	<?php
	/*
	 * 1. APERTURA. Fondo bordeaux con i testi (bianco su bordeaux 14:1): link per tornare,
	 * occhiello con il numero del team, nome (l'unico H1), missione e tre dati (elenco dl).
	 * Accanto, la composizione nel colore del team: l'icona ridisegnata in grande e tre moduli.
	 * Team Motion: al posto della composizione il video del ledwall, a tutta larghezza.
	 * Telefono e tablet: testi sopra, composizione sotto. Da 1024px: testi e composizione a metà.
	 */
	$con_video = $gruppo && 'motion' === $chiave;
	?>
	<section class="team-apertura<?php echo $con_video ? ' team-apertura-video' : ''; ?>" aria-labelledby="team-titolo">
		<div class="row g-0">
			<div class="team-apertura-testo <?php echo $con_video ? 'col-12' : 'col-lg-6'; ?> d-flex flex-column">
				<p class="mb-0">
					<a class="team-torna" href="<?php echo esc_url( $link_redazione ); ?>">
						<span aria-hidden="true">←</span> <?php esc_html_e( 'Tutta la redazione', 'moi' ); ?>
					</a>
				</p>

				<div class="team-apertura-colonne">
					<div class="team-apertura-capo">
						<p class="team-occhiello">
							<?php esc_html_e( 'Redazione', 'moi' ); ?>
							<?php if ( $gruppo ) : ?>
								<?php // "Team 4 di 6": dove siamo tra i sei team ?>
								<span aria-hidden="true"> · </span><?php echo esc_html( sprintf( /* translators: 1: numero del team, 2: quanti team */ __( 'Team %1$d di %2$d', 'moi' ), $posizione, count( $team ) ) ); ?>
							<?php endif; ?>
						</p>
						<h1 class="team-titolo" id="team-titolo"><?php echo $gruppo ? esc_html( $gruppo['nome'] ) : esc_html( get_the_title() ); ?></h1>
						<?php if ( $gruppo ) : ?>
							<p class="team-missione"><?php echo esc_html( $gruppo['missione'] ); ?></p>
						<?php endif; ?>
					</div>

					<?php if ( $gruppo ) : ?>
						<?php // I DATI DEL TEAM: persone (dall'elenco "persone" della pagina), strumenti, cosa esce ?>
						<dl class="team-dati mb-0">
							<div class="team-dato">
								<dt><?php esc_html_e( 'Persone', 'moi' ); ?></dt>
								<dd>
									<?php
									echo $persone
										? esc_html( sprintf( /* translators: %d: quante persone */ _n( '%d persona', '%d persone', count( $persone ), 'moi' ), count( $persone ) ) )
										: esc_html__( 'Nomi in arrivo', 'moi' );
									?>
								</dd>
							</div>
							<div class="team-dato">
								<dt><?php esc_html_e( 'Strumenti', 'moi' ); ?></dt>
								<dd><?php echo esc_html( $gruppo['strumenti'] ); ?></dd>
							</div>
							<div class="team-dato">
								<dt><?php esc_html_e( 'Cosa esce', 'moi' ); ?></dt>
								<dd><?php echo esc_html( $gruppo['uscite'] ); ?></dd>
							</div>
						</dl>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( $con_video ) : ?>
				<?php
				/*
				 * VIDEO DEL LEDWALL: muto e in loop. Niente "autoplay" scritto qui: lo fa partire
				 * js/custom.js (sezione TEAM) solo se il movimento è libero, toglie i controlli del browser,
				 * mostra il bottone Pausa/Riproduci e nasconde il video ai lettori di schermo
				 * (aria-hidden: è decorativo, la didascalia lo racconta).
				 * Senza JavaScript restano i controlli del browser, il poster e il nome del video.
				 */
				?>
				<figure class="team-video col-12 mb-0">
					<video class="team-video-file d-block w-100" muted loop playsinline controls preload="metadata"
						poster="<?php echo esc_url( $cartella_img . '/team-motion/ledwall-poster.webp' ); ?>"
						width="1280" height="426" aria-label="<?php esc_attr_e( 'Animazione del ledwall di MOI 2026, senza audio', 'moi' ); ?>">
						<source src="<?php echo esc_url( $cartella_img . '/team-motion/ledwall.webm' ); ?>" type="video/webm">
						<source src="<?php echo esc_url( $cartella_img . '/team-motion/ledwall.mp4' ); ?>" type="video/mp4">
					</video>
					<figcaption class="team-video-barra d-flex align-items-center justify-content-between">
						<span class="team-video-didascalia"><?php esc_html_e( 'Il ledwall: 1536 × 512 pixel, 25 fotogrammi al secondo. Estratto di 6 secondi, senza audio · Team Motion', 'moi' ); ?></span>
						<?php // Pausa e riproduci (WCAG 2.2.2): il bottone lo mostra JS, insieme alle sue due scritte ?>
						<button class="team-video-bottone flex-shrink-0" type="button" hidden
							data-testo-pausa="<?php esc_attr_e( 'Pausa', 'moi' ); ?>"
							data-testo-riproduci="<?php esc_attr_e( 'Riproduci', 'moi' ); ?>"
							data-etichetta-pausa="<?php esc_attr_e( 'Pausa: animazione del ledwall', 'moi' ); ?>"
							data-etichetta-riproduci="<?php esc_attr_e( 'Riproduci: animazione del ledwall', 'moi' ); ?>">
							<?php esc_html_e( 'Riproduci', 'moi' ); ?>
						</button>
					</figcaption>
				</figure>

			<?php elseif ( $gruppo ) : ?>
				<?php
				/*
				 * LA COMPOSIZIONE (solo decorazione: aria-hidden). Campo nel colore del team,
				 * l'icona ridisegnata su 96 × 96 e, a destra, tre simboli dei temi in colonna.
				 * Le forme entrano una dopo l'altra (transform e opacity, var(--moi-curva)), una volta sola;
				 * con "Ferma movimento" o "riduci movimento" sono già al loro posto.
				 */
				?>
				<div class="team-campo col-lg-6" aria-hidden="true">
					<svg class="team-arte team-gesto-<?php echo esc_attr( $gruppo['gesto'] ); ?>" viewBox="8 4 116 88" focusable="false">
						<?php $disegna_forme( $gruppo['forme'], true ); ?>
						<?php foreach ( $gruppo['moduli'] as $i => $modulo ) : ?>
							<image class="team-forma team-modulo" href="<?php echo esc_url( $cartella_img . '/' . $modulo . '.svg' ); ?>"
								x="104" y="<?php echo (int) ( 8 + $i * 24 ); ?>" width="16" height="16"
								style="--i:<?php echo (int) ( count( $gruppo['forme'] ) + $i ); ?>"/>
						<?php endforeach; ?>
						<?php // Due quadratini sotto i moduli, come i punti del campo del poster ?>
						<rect class="team-forma team-forma-testo" x="104" y="80" width="4" height="4" style="--i:<?php echo (int) ( count( $gruppo['forme'] ) + 3 ); ?>"/>
						<rect class="team-forma team-forma-testo" x="116" y="80" width="4" height="4" style="--i:<?php echo (int) ( count( $gruppo['forme'] ) + 4 ); ?>"/>
					</svg>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( $gruppo ) : ?>

		<?php
		/*
		 * 2. COSA FACCIAMO (sabbia): tre voci numerate in riquadri bianchi.
		 * Il numero si vede ma non si legge (l'elenco <ol> lo dice già). Telefono una colonna, da 768px tre.
		 */
		?>
		<section class="home-sezione home-sezione-sabbia team-sezione" aria-labelledby="fare-titolo">
			<h2 class="home-sezione-titolo mb-4" id="fare-titolo"><?php esc_html_e( 'Cosa facciamo', 'moi' ); ?></h2>
			<ol class="row row-cols-1 row-cols-md-3 g-3 g-md-4 list-unstyled mb-0">
				<?php foreach ( $gruppo['fare'] as $numero => $voce ) : ?>
					<li class="col">
						<div class="team-fare h-100">
							<p class="team-fare-numero" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $numero + 1 ) ); ?></p>
							<h3 class="team-fare-titolo"><?php echo esc_html( $voce[0] ); ?></h3>
							<p class="team-fare-testo"><?php echo esc_html( $voce[1] ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</section>

		<?php
		/*
		 * 3. IL LAVORO (bianco): mosaico di tre riquadri, il primo grande.
		 * Telefono: il grande sopra, i due piccoli affiancati. Da 1024px: grande 2/3 a sinistra, piccoli a destra.
		 * Ogni riquadro ha la sua didascalia (titolo e credito). I riquadri "Materiale in arrivo"
		 * sono campi nel colore del team con le forme dell'icona e un'etichetta scritta (mai dentro un'immagine).
		 */
		$nome_team = $gruppo['nome'];
		?>
		<section class="home-sezione team-sezione" aria-labelledby="lavoro-titolo">
			<h2 class="home-sezione-titolo" id="lavoro-titolo"><?php esc_html_e( 'Il lavoro', 'moi' ); ?></h2>
			<p class="pagina-intro">
				<?php
				echo $materiale_pronto
					? esc_html__( 'Quello che il team ha preparato per MOI 2026.', 'moi' )
					: esc_html__( 'Il materiale arriva durante la settimana dei workshop. Ecco cosa aspettarsi.', 'moi' );
				?>
			</p>

			<ul class="team-mosaico list-unstyled mb-0">
				<?php foreach ( $riquadri as $posto => $riquadro ) : ?>
					<li class="team-mosaico-voce<?php echo 0 === $posto ? ' team-mosaico-grande' : ''; ?>">
						<?php if ( 'attesa' === $riquadro['tipo'] ) : ?>
							<?php
							// Tre disegni diversi per i tre posti: dettaglio dell'icona, motivo ripetuto, icona intera
							$viste = array( '18 14 60 45', '0 0 96 72', '-40 -12 176 132' );
							?>
							<div class="team-tessera">
								<div class="team-tessera-campo" aria-hidden="true">
									<svg class="team-tessera-arte" viewBox="<?php echo esc_attr( $viste[ $posto ] ); ?>" preserveAspectRatio="xMidYMid slice" focusable="false">
										<?php if ( 1 === $posto ) : ?>
											<defs>
												<pattern id="team-motivo" width="24" height="24" patternUnits="userSpaceOnUse" viewBox="0 0 96 96">
													<use href="#team-forme" width="96" height="96"/>
												</pattern>
											</defs>
											<rect x="0" y="0" width="96" height="72" fill="url(#team-motivo)"/>
										<?php else : ?>
											<use href="#team-forme" width="96" height="96"/>
										<?php endif; ?>
									</svg>
								</div>
								<p class="team-tessera-etichetta mb-0"><?php esc_html_e( 'Materiale in arrivo', 'moi' ); ?></p>
							</div>
							<p class="team-didascalia">
								<span class="team-didascalia-titolo"><?php echo esc_html( $riquadro['didascalia'] ); ?></span>
								<span class="team-didascalia-credito"><?php echo esc_html( $nome_team ); ?></span>
							</p>

						<?php elseif ( 'trittico' === $riquadro['tipo'] ) : ?>
							<?php // IL TRITTICO: tre poster affiancati su un muro sabbia, un po' sfalsati come appesi ?>
							<figure class="mb-0">
								<div class="team-trittico d-flex">
									<img src="<?php echo esc_url( $cartella_img . '/team-motion/trittico-1.webp' ); ?>" width="960" height="1200" loading="lazy"
										alt="<?php esc_attr_e( 'Prima tavola: le scritte Intensive Workshop su un campo bordeaux di moduli colorati', 'moi' ); ?>">
									<img src="<?php echo esc_url( $cartella_img . '/team-motion/trittico-2.webp' ); ?>" width="960" height="1200" loading="lazy"
										alt="<?php esc_attr_e( 'Seconda tavola: le date 30 novembre – 4 dicembre 2026 tra i moduli', 'moi' ); ?>">
									<img src="<?php echo esc_url( $cartella_img . '/team-motion/trittico-3.webp' ); ?>" width="960" height="1200" loading="lazy"
										alt="<?php esc_attr_e( 'Terza tavola: il titolo Matter of Identity e il logo NABA tra i moduli', 'moi' ); ?>">
								</div>
								<figcaption class="team-didascalia">
									<span class="team-didascalia-titolo"><?php echo esc_html( $riquadro['didascalia'] ); ?></span>
									<span class="team-didascalia-credito"><?php echo esc_html( $nome_team ); ?></span>
								</figcaption>
							</figure>

						<?php elseif ( 'immagine' === $riquadro['tipo'] ) : ?>
							<?php // Immagine del tema; "contieni": si vede tutta, sul fondo bordeaux (le panoramiche) ?>
							<figure class="mb-0">
								<img class="team-mosaico-immagine d-block w-100<?php echo ! empty( $riquadro['contieni'] ) ? ' team-mosaico-contieni' : ''; ?>"
									src="<?php echo esc_url( $cartella_img . '/' . $riquadro['file'] ); ?>"
									width="<?php echo (int) $riquadro['misure'][0]; ?>" height="<?php echo (int) $riquadro['misure'][1]; ?>"
									alt="<?php echo esc_attr( $riquadro['alt'] ); ?>" loading="lazy">
								<figcaption class="team-didascalia">
									<span class="team-didascalia-titolo"><?php echo esc_html( $riquadro['didascalia'] ); ?></span>
									<span class="team-didascalia-credito"><?php echo esc_html( $nome_team ); ?></span>
								</figcaption>
							</figure>

						<?php else : ?>
							<?php // Immagine della galleria della pagina: alt dalla libreria media, didascalia con il credito ?>
							<figure class="mb-0">
								<?php
								echo wp_get_attachment_image(
									$riquadro['id'],
									0 === $posto ? 'large' : 'medium_large',
									false,
									array(
										'class'   => 'team-mosaico-immagine d-block w-100',
										'sizes'   => 0 === $posto ? '(min-width: 1024px) 66vw, 100vw' : '(min-width: 1024px) 33vw, 50vw',
										'loading' => 'lazy',
									)
								);
								?>
								<?php if ( $riquadro['didascalia'] ) : ?>
									<figcaption class="team-didascalia">
										<span class="team-didascalia-titolo"><?php echo esc_html( $riquadro['didascalia'] ); ?></span>
									</figcaption>
								<?php endif; ?>
							</figure>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>

			<?php if ( $serie ) : ?>
				<?php // LA FILA SOTTO IL MOSAICO: le immagini in più (5 colonne, quadrate) con una didascalia sola ?>
				<figure class="team-serie mb-0">
					<ul class="team-serie-voci list-unstyled mb-0">
						<?php foreach ( $serie['immagini'] as $immagine ) : ?>
							<li>
								<?php if ( 'serie' === $serie['tipo'] ) : ?>
									<img class="d-block w-100 h-auto" src="<?php echo esc_url( $cartella_img . '/' . $immagine[0] ); ?>"
										width="1200" height="1200" alt="<?php echo esc_attr( $immagine[1] ); ?>" loading="lazy">
								<?php else : ?>
									<?php echo wp_get_attachment_image( $immagine['id'], 'medium', false, array( 'class' => 'd-block w-100 h-auto', 'loading' => 'lazy' ) ); ?>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
					<?php if ( ! empty( $serie['didascalia'] ) ) : ?>
						<figcaption class="team-didascalia">
							<span class="team-didascalia-titolo"><?php echo esc_html( $serie['didascalia'] ); ?></span>
							<span class="team-didascalia-credito"><?php echo esc_html( $nome_team ); ?></span>
						</figcaption>
					<?php endif; ?>
				</figure>
			<?php endif; ?>

			<?php if ( ! $materiale_pronto && current_user_can( 'edit_post', get_the_ID() ) ) : ?>
				<?php // Promemoria solo per chi modifica la pagina ?>
				<p class="team-promemoria"><?php esc_html_e( 'Per riempire il mosaico aggiungi un blocco Galleria nel testo della pagina: la prima immagine diventa quella grande. Ogni immagine con testo alternativo e didascalia con il credito.', 'moi' ); ?></p>
			<?php endif; ?>
		</section>

		<?php
		/*
		 * 4. COME LAVORIAMO (fascia bordeaux, testi bianchi 14:1): quattro passi.
		 * Il numero sta dentro un modulo quadrato nel colore del team (testo scelto per il contrasto,
		 * vedi le variabili --team-...). Telefono: passi in colonna legati da una linea verticale;
		 * da 768px due colonne; da 1200px quattro, legati da una linea orizzontale.
		 */
		?>
		<section class="team-banda team-sezione" aria-labelledby="metodo-titolo">
			<h2 class="home-sezione-titolo" id="metodo-titolo"><?php esc_html_e( 'Come lavoriamo', 'moi' ); ?></h2>
			<p class="pagina-intro"><?php esc_html_e( 'Dal workshop al materiale pubblicato, in quattro passi.', 'moi' ); ?></p>
			<ol class="team-passi row row-cols-1 row-cols-md-2 row-cols-xl-4 g-4 list-unstyled mb-0">
				<?php foreach ( $gruppo['passi'] as $numero => $passo ) : ?>
					<li class="col team-passo">
						<span class="team-passo-numero d-flex align-items-center justify-content-center" aria-hidden="true"><?php echo (int) ( $numero + 1 ); ?></span>
						<h3 class="team-passo-titolo"><?php echo esc_html( $passo[0] ); ?></h3>
						<p class="team-passo-testo"><?php echo esc_html( $passo[1] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</section>

		<?php
		/*
		 * 5. LE PERSONE (bianco): nome e ruolo, dall'elenco con la classe "persone" nel testo della pagina.
		 * Finché manca: righe "Nome Cognome · ruolo" con un'etichetta "Segnaposto" scritta.
		 * Con l'immagine in evidenza: foto a sinistra (7 colonne da 1024px) ed elenco a destra.
		 */
		$con_foto = has_post_thumbnail();
		?>
		<section class="home-sezione team-sezione team-persone-sezione" aria-labelledby="persone-titolo">
			<h2 class="home-sezione-titolo" id="persone-titolo"><?php esc_html_e( 'Le persone', 'moi' ); ?></h2>
			<p class="pagina-intro">
				<?php
				echo $persone
					? esc_html__( 'Chi ha lavorato nel team durante la settimana dei workshop.', 'moi' )
					: esc_html__( 'I nomi arrivano con i crediti finali. Intanto, i ruoli del team.', 'moi' );
				?>
			</p>

			<div class="row g-4">
				<?php if ( $con_foto ) : ?>
					<?php
					$foto_id    = get_post_thumbnail_id();
					$foto_alt   = get_post_meta( $foto_id, '_wp_attachment_image_alt', true );
					$didascalia = wp_get_attachment_caption( $foto_id );
					?>
					<div class="col-lg-7">
						<figure class="mb-0">
							<?php
							the_post_thumbnail(
								'large',
								array(
									'class'   => 'team-foto d-block w-100',
									'sizes'   => '(min-width: 1024px) 58vw, 100vw',
									'alt'     => $foto_alt ? $foto_alt : sprintf( /* translators: %s: nome del team */ __( '%s al lavoro durante la settimana dei workshop', 'moi' ), $gruppo['nome'] ),
									'loading' => 'lazy',
								)
							);
							?>
							<?php if ( $didascalia ) : ?>
								<figcaption class="team-didascalia"><span class="team-didascalia-titolo"><?php echo esc_html( $didascalia ); ?></span></figcaption>
							<?php endif; ?>
						</figure>
					</div>
				<?php endif; ?>

				<div class="<?php echo $con_foto ? 'col-lg-5' : 'col-12'; ?>">
					<?php if ( ! $persone ) : ?>
						<p class="team-segnaposto-etichetta"><?php esc_html_e( 'Segnaposto', 'moi' ); ?></p>
					<?php endif; ?>
					<ul class="team-persone<?php echo $con_foto ? '' : ' team-persone-larga'; ?> list-unstyled mb-0">
						<?php if ( $persone ) : ?>
							<?php foreach ( $persone as $persona ) : ?>
								<li class="team-persona d-flex flex-column">
									<span class="team-persona-nome"><?php echo esc_html( $persona[0] ); ?></span>
									<?php if ( $persona[1] ) : ?>
										<span class="team-persona-ruolo"><?php echo esc_html( $persona[1] ); ?></span>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						<?php else : ?>
							<?php foreach ( $gruppo['ruoli'] as $ruolo ) : ?>
								<li class="team-persona team-persona-segnaposto d-flex flex-column">
									<span class="team-persona-nome"><?php esc_html_e( 'Nome Cognome', 'moi' ); ?></span>
									<span class="team-persona-ruolo"><?php echo esc_html( $ruolo ); ?></span>
								</li>
							<?php endforeach; ?>
						<?php endif; ?>
					</ul>
					<?php if ( ! $persone && current_user_can( 'edit_post', get_the_ID() ) ) : ?>
						<?php // Promemoria solo per chi modifica la pagina ?>
						<p class="team-promemoria"><?php esc_html_e( 'Per i nomi aggiungi nel testo della pagina un elenco puntato con la classe CSS “persone” (Avanzate > Classi CSS aggiuntive): una riga per persona, “Nome Cognome · ruolo”.', 'moi' ); ?></p>
					<?php endif; ?>
				</div>
			</div>
		</section>

	<?php endif; ?>

	<?php
	/*
	 * 6. IN PAROLE NOSTRE (sabbia): il testo della pagina, scritto dal team in bacheca.
	 * Titoli dentro il testo: H3. La prima galleria e l'elenco "persone" sono già usati sopra:
	 * qui un filtro li toglie (solo durante questa stampa), così non si ripetono.
	 * Pagina senza testo: chi visita non vede la sezione, chi modifica vede un promemoria.
	 */
	$nascondi_blocchi = function ( $html, $blocco ) use ( &$galleria_saltata ) {
		$classi = isset( $blocco['attrs']['className'] ) ? $blocco['attrs']['className'] : '';
		if ( 'core/gallery' === $blocco['blockName'] && ! $galleria_saltata ) {
			$galleria_saltata = true;
			return '';
		}
		if ( 'core/list' === $blocco['blockName'] && preg_match( '/(^|\s)persone(\s|$)/', $classi ) ) {
			return '';
		}
		return $html;
	};
	$galleria_saltata = false;
	?>
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<?php
		add_filter( 'render_block', $nascondi_blocchi, 10, 2 );
		$testo_pagina = trim( wp_strip_all_tags( apply_filters( 'the_content', get_the_content() ) ) );
		$galleria_saltata = false;
		?>
		<?php if ( $testo_pagina ) : ?>
			<section class="home-sezione home-sezione-sabbia team-sezione" aria-labelledby="parole-titolo">
				<h2 class="home-sezione-titolo mb-4" id="parole-titolo"><?php esc_html_e( 'In parole nostre', 'moi' ); ?></h2>
				<div class="pagina-contenuto team-contenuto">
					<?php the_content(); ?>
				</div>
			</section>
		<?php elseif ( current_user_can( 'edit_post', get_the_ID() ) ) : ?>
			<section class="home-sezione home-sezione-sabbia team-sezione" aria-labelledby="parole-titolo">
				<h2 class="home-sezione-titolo mb-4" id="parole-titolo"><?php esc_html_e( 'In parole nostre', 'moi' ); ?></h2>
				<p class="mb-0"><?php esc_html_e( 'Scrivi qui il racconto del team: modifica il testo della pagina in bacheca.', 'moi' ); ?></p>
			</section>
		<?php endif; ?>
		<?php remove_filter( 'render_block', $nascondi_blocchi, 10 ); ?>
	<?php endwhile; ?>

	<?php
	/*
	 * 7. RACCONTI DEL TEAM: la card del racconto del team (un workshop, snippets/card-workshop.php,
	 * la stessa della Home) e il link a tutti i racconti. Se il team non ha un racconto, una frase.
	 */
	$racconto_team = ( $gruppo && $gruppo['workshop'] ) ? get_page_by_path( $gruppo['workshop'], OBJECT, 'workshop' ) : null;
	?>
	<section class="home-sezione team-sezione team-racconti" aria-labelledby="racconti-titolo">
		<div class="home-racconti-testa d-flex flex-column flex-md-row justify-content-md-between align-items-md-center">
			<h2 class="home-sezione-titolo" id="racconti-titolo"><?php esc_html_e( 'Racconti del team', 'moi' ); ?></h2>
			<a class="home-racconti-tutti" href="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>">
				<?php esc_html_e( 'Tutti i racconti', 'moi' ); ?> <span aria-hidden="true">→</span>
			</a>
		</div>
		<?php if ( $racconto_team ) : ?>
			<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 g-md-4">
				<div class="col">
					<?php
					// La card legge il racconto come se fosse nel Loop, poi si torna alla pagina
					global $post;
					$post = $racconto_team; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
					setup_postdata( $post );
					get_template_part( 'snippets/card-workshop' );
					wp_reset_postdata();
					?>
				</div>
			</div>
		<?php elseif ( $gruppo && ! $gruppo['workshop'] ) : ?>
			<?php // Team senza un racconto suo (Supervisori) ?>
			<p class="pagina-intro mb-0"><?php esc_html_e( 'I supervisori non firmano un racconto: il loro lavoro è in tutti gli altri.', 'moi' ); ?></p>
		<?php else : ?>
			<p class="pagina-intro mb-0"><?php esc_html_e( 'Il racconto di questo team arriverà dopo la settimana dei workshop.', 'moi' ); ?></p>
		<?php endif; ?>
	</section>

	<?php
	/*
	 * 8. GLI ALTRI TEAM (sabbia): un riquadro per team, con la sua icona, il suo colore
	 * (la linea in alto) e la missione. Tutto il riquadro è un solo link.
	 */
	?>
	<nav class="home-sezione home-sezione-sabbia team-sezione" aria-labelledby="altri-team-titolo">
		<h2 class="home-sezione-titolo mb-4" id="altri-team-titolo"><?php esc_html_e( 'Gli altri team', 'moi' ); ?></h2>
		<ul class="row row-cols-1 row-cols-md-2 row-cols-xl-5 g-3 list-unstyled mb-0">
			<?php foreach ( $team as $altra_chiave => $altro ) : ?>
				<?php
				if ( $altra_chiave === $chiave ) {
					continue;
				}
				// La pagina dell'altro team (redazione/team-...); se non c'è ancora, la Redazione con l'ancora del team
				$pagina_altro = get_page_by_path( 'redazione/team-' . $altra_chiave );
				$link_altro   = $pagina_altro ? get_permalink( $pagina_altro ) : $link_redazione . '#team-' . $altra_chiave;
				?>
				<li class="col team-tinta-<?php echo esc_attr( $altra_chiave ); ?>">
					<a class="team-altro d-flex flex-column h-100" href="<?php echo esc_url( $link_altro ); ?>">
						<?php // L'icona del team: solo decorazione, il nome è scritto accanto ?>
						<img class="team-altro-icona" src="<?php echo esc_url( $cartella_img . '/team-' . $altra_chiave . '.svg' ); ?>"
							alt="" width="40" height="40" loading="lazy">
						<span class="team-altro-nome"><?php echo esc_html( $altro['nome'] ); ?> <span aria-hidden="true">→</span></span>
						<span class="team-altro-missione"><?php echo esc_html( $altro['missione'] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>

	<?php // TORNA SU: lo stesso della Home (CSS e JS sezione HOME) ?>
	<a class="torna-su" href="#page" aria-label="<?php esc_attr_e( 'Torna all’inizio della pagina', 'moi' ); ?>">
		<svg width="48" height="48" viewBox="0 0 48 48" fill="currentColor" aria-hidden="true" focusable="false">
			<rect x="21" y="11" width="6" height="6" style="--i:0"/>
			<rect x="15" y="17" width="6" height="6" style="--i:1"/>
			<rect x="27" y="17" width="6" height="6" style="--i:1"/>
			<rect x="21" y="17" width="6" height="6" style="--i:2"/>
			<rect x="9" y="23" width="6" height="6" style="--i:2"/>
			<rect x="33" y="23" width="6" height="6" style="--i:2"/>
			<rect x="21" y="23" width="6" height="6" style="--i:3"/>
			<rect x="21" y="29" width="6" height="6" style="--i:4"/>
		</svg>
	</a>

</main>

<?php
get_footer();
