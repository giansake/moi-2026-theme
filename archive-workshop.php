<?php
/**
 * ARCHIVIO DEI RACCONTI (workshop) con i filtri, PAGINA DEL TEMA e RISULTATI DELLA RICERCA.
 * Un solo template per tre pagine con la stessa griglia di card:
 *   /workshop/                     tutti i racconti, con i filtri (Area, Giorno, Tema) e il campo di ricerca
 *   /workshop/?tema=mondi-possibili  stessi racconti filtrati (anche ?tipo=area, ?giorno=2026-12-01)
 *   /tema/mondi-possibili/         pagina del tema (F7): apertura, workshop con filtro lingua, altri 9 temi
 *   /?s=moda&post_type=workshop    risultati della ricerca (search.php carica questo file)
 * functions.php manda qui le pagine di un tema e di un tipo e mette tutti i racconti
 * in una pagina sola, in ordine alfabetico.
 *
 * I FILTRI funzionano senza JavaScript: ogni chip è un link con ?tema=..., ?tipo=... (area) o ?giorno=...
 * (parametri che WordPress conosce già: la domanda la fa lui). Un solo valore per gruppo.
 * JavaScript (js/custom.js, sezione COPPIA 4 · ARCHIVIO) apre e chiude il pannello.
 * Dal prototipo Figma: "Pagina · Ricerca" desktop e mobile, 1 Atomi/Filtro/Chip,
 * 1 Atomi/Filtro/Interruttore; pagina del tema: F7 «Tema NN · Nome · Mobile 390 · Light».
 * Mobile first: telefono, poi tablet (da 768px), poi desktop (da 1200px).
 * CSS: css/custom.css, sezione "COPPIA 4" (classi archivio-..., filtri-..., filtro-chip);
 * pagina del tema: sezione "PAGINE F7" (fasce, campo di moduli, filtro-lingua, tessera-tema).
 */

get_header();

global $wp_query;

// I 10 temi nell'ordine ufficiale (come la Home e snippets/card-workshop.php):
// la posizione nell'elenco dà il numero del simbolo, img/tema-01.svg ... img/tema-10.svg
$ordine_temi = array(
	'mondi-possibili',
	'identita-in-movimento',
	'la-materia-cambia-forma',
	'oltre-limmagine',
	'storie-da-inventare',
	'corpi-suoni-spazi',
	'nuove-nature',
	'futuri-artificiali',
	'progettare-limpossibile',
	'cambiare-prospettiva',
);

// Quale pagina stiamo mostrando: ricerca, pagina di un tema oppure archivio
// (/workshop/?tema=... resta l'archivio con un filtro attivo, non la pagina del tema)
if ( is_search() ) {
	$modo = 'ricerca';
} elseif ( is_tax( 'tema' ) && ! is_post_type_archive( 'workshop' ) ) {
	$modo = 'tema';
} else {
	$modo = 'archivio';
}

// Il tema della pagina, letto dall'indirizzo (/tema/mondi-possibili/): con ?tipo=... get_queried_object()
// potrebbe dare il tipo invece del tema. Se il tema non si trova, la pagina resta un archivio
$tema_pagina = null;
if ( 'tema' === $modo ) {
	$tema_pagina = get_term_by( 'slug', sanitize_title( strtok( (string) get_query_var( 'tema' ), ',' ) ), 'tema' );
	if ( ! $tema_pagina || is_wp_error( $tema_pagina ) ) {
		$tema_pagina = null;
		$modo        = 'archivio';
	}
}

// Il filtro attivo di un gruppo ('tema', 'tipo' = area o 'giorno'), letto dall'indirizzo: un termine oppure null.
// Se nell'indirizzo ce ne sono più di uno (tema=a,b) vale il primo.
$filtro_attivo = function ( $tassonomia ) {
	$valore = get_query_var( $tassonomia );
	if ( ! $valore || ! is_string( $valore ) ) {
		return null;
	}
	$valori  = explode( ',', $valore );
	$termine = get_term_by( 'slug', sanitize_title( $valori[0] ), $tassonomia );
	return ( $termine && ! is_wp_error( $termine ) ) ? $termine : null;
};
$attivi = array(
	'tema' => ( 'tema' === $modo ) ? null : $filtro_attivo( 'tema' ),
	'tipo'   => $filtro_attivo( 'tipo' ),
	'giorno' => $filtro_attivo( 'giorno' ),
);

// Il docente non è una tassonomia ma un nome nel ripetitore "docenti" (vedi moi_docenti_dei_workshop()
// in functions.php): ogni docente diventa un oggetto con slug, name e term_id come i termini,
// così chip, link e barra dei filtri attivi lo trattano come gli altri.
$docenti_filtro = array();
foreach ( moi_docenti_dei_workshop() as $slug_docente => $docente ) {
	$docenti_filtro[ $slug_docente ] = (object) array(
		'slug'    => $slug_docente,
		'name'    => $docente['nome'],
		'term_id' => $slug_docente,
		'ids'     => $docente['ids'],
	);
}
$docente_scelto    = sanitize_title( (string) get_query_var( 'docente' ) );
$attivi['docente'] = isset( $docenti_filtro[ $docente_scelto ] ) ? $docenti_filtro[ $docente_scelto ] : null;

// L'ordine dei racconti: alfabetico (nessun parametro) o più recenti (?ordina=recenti, vedi functions.php)
$ordina = ( 'recenti' === get_query_var( 'ordina' ) ) ? 'recenti' : '';
$quanti_attivi = count( array_filter( $attivi ) );

// L'indirizzo della pagina senza filtri: la ricerca tiene la parola cercata
if ( 'ricerca' === $modo ) {
	$indirizzo_base = add_query_arg(
		array(
			's'         => rawurlencode( get_search_query( false ) ),
			'post_type' => 'workshop',
		),
		home_url( '/' )
	);
} elseif ( 'tema' === $modo ) {
	$indirizzo_base = get_term_link( $tema_pagina );
} else {
	$indirizzo_base = get_post_type_archive_link( 'workshop' );
}

// L'indirizzo con i filtri dati (tassonomia => slug, i null si tolgono): finisce con #archivio,
// così dopo il clic la pagina riparte dal titolo e dai risultati
// L'ordine scelto resta anche cambiando i filtri.
$indirizzo_filtri = function ( $scelta ) use ( $indirizzo_base, $ordina ) {
	$scelta['ordina'] = $ordina;
	return add_query_arg( array_filter( $scelta ), $indirizzo_base ) . '#archivio';
};

// I gruppi di filtri: nome visibile e termini con il numero di racconti.
// Il numero di ogni chip dice quanti racconti si vedono scegliendolo,
// tenendo conto della ricerca, del tema della pagina e degli altri filtri attivi.
// Ordine nel pannello, dal percorso di chi visita: durante la settimana la prima domanda è
// "cosa c'è oggi?" (Giorno), poi l'idea del workshop (Tema), il campo (Area, la tassonomia 'tipo'),
// infine il Docente: la lista più lunga, che si trova anche scrivendo il nome nella ricerca.
$gruppi = array( 'giorno' => __( 'Giorno', 'moi' ) );
if ( 'tema' !== $modo ) {
	$gruppi['tema'] = __( 'Tema', 'moi' );
}
$gruppi['tipo']    = __( 'Area', 'moi' );
$gruppi['docente'] = __( 'Docente', 'moi' );

// Cosa contiene il gruppo, detto a gruppo chiuso: "5 giorni", "10 temi", "26 docenti"
$contenuto_gruppo = function ( $tassonomia, $quanti ) {
	$parole = array(
		/* translators: %s: numero di giorni */
		'giorno'  => _n( '%s giorno', '%s giorni', $quanti, 'moi' ),
		/* translators: %s: numero di temi */
		'tema'    => _n( '%s tema', '%s temi', $quanti, 'moi' ),
		/* translators: %s: numero di aree */
		'tipo'    => _n( '%s area', '%s aree', $quanti, 'moi' ),
		/* translators: %s: numero di docenti */
		'docente' => _n( '%s docente', '%s docenti', $quanti, 'moi' ),
	);
	return sprintf( $parole[ $tassonomia ], number_format_i18n( $quanti ) );
};

$filtri = array();
foreach ( $gruppi as $tassonomia => $nome_gruppo ) {
	$termini = ( 'docente' === $tassonomia ) ? array_values( $docenti_filtro ) : get_terms(
		array(
			'taxonomy'   => $tassonomia,
			'hide_empty' => true,
			// I giorni in ordine di data (lo slug è 2026-11-30), gli altri per nome
			'orderby'    => ( 'giorno' === $tassonomia ) ? 'slug' : 'name',
		)
	);
	if ( ! $termini || is_wp_error( $termini ) ) {
		continue;
	}

	// I temi nell'ordine ufficiale, non in ordine alfabetico
	if ( 'tema' === $tassonomia ) {
		usort(
			$termini,
			function ( $a, $b ) use ( $ordine_temi ) {
				return (int) array_search( $a->slug, $ordine_temi, true ) - (int) array_search( $b->slug, $ordine_temi, true );
			}
		);
	}

	// I racconti che restano con gli altri filtri (solo gli ID, per contarli)
	$domanda = array(
		'post_type'        => 'workshop',
		'posts_per_page'   => -1,
		'fields'           => 'ids',
		'no_found_rows'    => true,
		'suppress_filters' => false, // con Polylang conta solo i racconti della lingua della pagina
		'tax_query'        => array(),
	);
	if ( 'ricerca' === $modo ) {
		$domanda['s'] = get_search_query( false );
	}
	// Gli altri gruppi restano come sono: il tema della pagina e i filtri attivi
	foreach ( $attivi as $altro => $termine_altro ) {
		$fisso = ( 'tema' === $altro && $tema_pagina ) ? $tema_pagina : $termine_altro;
		if ( $altro === $tassonomia || ! $fisso ) {
			continue;
		}
		// Il docente scelto: solo i suoi workshop
		if ( 'docente' === $altro ) {
			$domanda['post__in'] = $fisso->ids;
			continue;
		}
		$domanda['tax_query'][] = array(
			'taxonomy' => $altro,
			'field'    => 'term_id',
			'terms'    => $fisso->term_id,
		);
	}
	$id_racconti = get_posts( $domanda );

	$conteggi = array();
	if ( $id_racconti && 'docente' === $tassonomia ) {
		// Per ogni docente: quanti dei suoi workshop restano con gli altri filtri
		foreach ( $docenti_filtro as $slug_docente => $docente ) {
			$quanti = count( array_intersect( $docente->ids, $id_racconti ) );
			if ( $quanti ) {
				$conteggi[ $slug_docente ] = $quanti;
			}
		}
	} elseif ( $id_racconti ) {
		foreach ( wp_get_object_terms( $id_racconti, $tassonomia, array( 'fields' => 'all_with_object_id' ) ) as $legame ) {
			$conteggi[ $legame->term_id ] = isset( $conteggi[ $legame->term_id ] ) ? $conteggi[ $legame->term_id ] + 1 : 1;
		}
	}

	// Se nessun chip del gruppo porta a qualcosa (e nessuno è scelto) il gruppo non si mostra
	if ( ! $conteggi && ! $attivi[ $tassonomia ] ) {
		continue;
	}

	$filtri[ $tassonomia ] = array(
		'nome'     => $nome_gruppo,
		'termini'  => $termini,
		'conteggi' => $conteggi,
	);
}

// Il pannello c'è se ci sono filtri da scegliere, e sempre nella ricerca (ha il campo per cercare di nuovo)
$con_filtri = $filtri || 'ricerca' === $modo;

// Quanti racconti si vedono
$totale = (int) $wp_query->found_posts;

// Il link di un chip: se il filtro è già attivo lo toglie, altrimenti lo mette (al posto dell'altro dello stesso gruppo)
$indirizzo_chip = function ( $tassonomia, $termine ) use ( $attivi, $indirizzo_filtri ) {
	$scelta = array();
	foreach ( $attivi as $nome => $attivo ) {
		$scelta[ $nome ] = $attivo ? $attivo->slug : null;
	}
	$scelta[ $tassonomia ] = ( $attivi[ $tassonomia ] && $attivi[ $tassonomia ]->term_id === $termine->term_id ) ? null : $termine->slug;
	return $indirizzo_filtri( $scelta );
};

// La "x" dei chip attivi: due linee bordeaux (o bianche sul bordeaux), solo decorazione
$icona_togli = '<svg class="filtro-chip-togli" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><path d="M3 3l10 10M13 3L3 13"/></svg>';
?>

<?php
// id="content": qui arriva il link "Vai al contenuto" dell'header (tabindex -1 per ricevere il focus).
// <main>: il contenuto principale della pagina, per chi si muove tra le zone con il lettore di schermo
?>
<main class="wrapper archivio-pagina archivio-<?php echo esc_attr( $modo ); ?> p-0" id="content" tabindex="-1">

	<?php
	/*
	 * LA PAGINA DI UN TEMA (prototipo F7, Figma 03b «Tema 01 · Mondi possibili · Mobile 390 · Light»,
	 * docs/design-system.md sezione 19): apertura con campo di moduli, i workshop del tema
	 * con il filtro lingua (che è anche un piccolo grafico), le tessere degli altri 9 temi.
	 */
	?>
	<?php if ( 'tema' === $modo ) : ?>
		<?php
		$posizione_tema = array_search( $tema_pagina->slug, $ordine_temi, true );
		$numero_tema    = ( false === $posizione_tema ) ? 1 : $posizione_tema + 1;
		$cartella_img   = get_stylesheet_directory_uri() . '/img';
		$simbolo_tema   = $cartella_img . '/tema-' . sprintf( '%02d', $numero_tema );

		// Il sommario del tema: la descrizione scritta in bacheca (Workshop > Temi); se manca, la proposta F7
		// (da far approvare al Team Copy, docs/design-system.md sezione 19)
		$sommari = array(
			__( 'Un foglio, una forma, un mondo da immaginare. Qui la fantasia incontra il progetto e mette alla prova ciò che potrebbe esistere.', 'moi' ),
			__( 'Chi siamo quando ci raccontiamo? Tra corpi, suoni e immagini, i workshop esplorano i modi in cui l’identità prende forma e cambia.', 'moi' ),
			__( 'Tessuti da riusare, inchiostri da preparare, oggetti da ripensare. La trasformazione comincia dalle mani e passa attraverso la materia.', 'moi' ),
			__( 'Che cosa può fare un’immagine? Lettere, colori, pixel e cinema diventano occasioni per osservare, sperimentare e cambiare lo sguardo.', 'moi' ),
			__( 'Una storia può abitare un libro, una scena o un marchio. Qui si esplorano le forme del racconto e i modi per condividerlo.', 'moi' ),
			__( 'Un gesto cambia lo spazio. Un suono cambia il modo di abitarlo. I workshop mettono in relazione corpi, ascolto e luoghi.', 'moi' ),
			__( 'Animali, piante, organismi e materiali: guardare la natura significa anche ripensare il nostro posto al suo interno.', 'moi' ),
			__( 'Dati, macchine e intelligenza artificiale entrano nel processo creativo. Quali possibilità aprono? E quali scelte restano nelle nostre mani?', 'moi' ),
			__( 'Si parte da un’idea ancora da mettere alla prova. Marchi, oggetti e spazi diventano occasioni per dare forma a possibilità inattese.', 'moi' ),
			__( 'Un archivio da rileggere, un confine da interrogare, un’immagine da discutere. Cambiare prospettiva comincia dal punto in cui scegliamo di guardare.', 'moi' ),
		);
		$sommario = trim( wp_strip_all_tags( term_description( $tema_pagina ) ) );
		$sommario = $sommario ? $sommario : $sommari[ $numero_tema - 1 ];

		/*
		 * I workshop del tema con la loro lingua: il codice ufficiale (ITA-05, ENG-01) lo salva
		 * setup/workshop-ufficiali.php nel dato _moi_ufficiale (non è un campo di Secure Custom Fields).
		 * Prima gli ITA, poi gli ENG, ognuno in ordine di numero.
		 */
		$lavori = array();
		foreach ( $wp_query->posts as $racconto ) {
			$codice   = (string) get_post_meta( $racconto->ID, '_moi_ufficiale', true );
			$lavori[] = array(
				'post'   => $racconto,
				'codice' => $codice,
				'lingua' => ( 0 === strpos( $codice, 'ENG' ) ) ? 'eng' : 'ita',
			);
		}
		usort(
			$lavori,
			function ( $a, $b ) {
				return strcmp( ( 'ita' === $a['lingua'] ? '0' : '1' ) . $a['codice'], ( 'ita' === $b['lingua'] ? '0' : '1' ) . $b['codice'] );
			}
		);
		$quanti = array(
			'tutti' => count( $lavori ),
			'ita'   => count( wp_list_filter( $lavori, array( 'lingua' => 'ita' ) ) ),
			'eng'   => count( wp_list_filter( $lavori, array( 'lingua' => 'eng' ) ) ),
		);
		$nomi_lingua = array(
			'tutti' => __( 'Tutti', 'moi' ),
			'ita'   => __( 'In italiano', 'moi' ),
			'eng'   => __( 'In inglese', 'moi' ),
		);
		?>

		<?php // 1. APERTURA: occhiello, il nome del tema (H1), sommario, bottone e campo di moduli (decorativo) ?>
		<section class="fascia-apertura tema-apertura" aria-labelledby="tema-titolo">
			<div class="tema-apertura-testi">
				<p class="fascia-occhiello">
					<?php
					/* translators: 1: numero del tema (01), 2: quanti workshop */
					echo esc_html( sprintf( _n( 'Tema %1$s · %2$s workshop', 'Tema %1$s · %2$s workshop', $quanti['tutti'], 'moi' ), sprintf( '%02d', $numero_tema ), number_format_i18n( $quanti['tutti'] ) ) );
					?>
				</p>
				<h1 class="fascia-apertura-titolo" id="tema-titolo"><?php echo esc_html( $tema_pagina->name ); ?></h1>
				<p class="fascia-sommario"><?php echo esc_html( $sommario ); ?></p>
				<?php $pagina_progetto = moi_pagina( 'il-progetto' ); ?>
				<?php if ( $pagina_progetto ) : ?>
					<a class="bottone-chiaro" href="<?php echo esc_url( $pagina_progetto . '#tema' ); ?>"><?php esc_html_e( 'Scopri il tema dell’edizione', 'moi' ); ?></a>
				<?php endif; ?>
			</div>
			<?php // Il campo: il simbolo del tema ripetuto, uno su cinque "premuto" (fondo giallo), alcuni più leggeri ?>
			<div class="campo-moduli" aria-hidden="true">
				<?php for ( $cella = 0; $cella < 26; $cella++ ) : ?>
					<?php $premuto = ( 0 === ( $cella * 7 + $numero_tema ) % 5 ); ?>
					<span class="campo-moduli-cella<?php echo ( ! $premuto && 3 === $cella % 4 ) ? ' campo-moduli-leggero' : ''; ?>" style="--i:<?php echo (int) $cella; ?>">
						<img src="<?php echo esc_url( $simbolo_tema . ( $premuto ? '-premuto' : '' ) . '.svg' ); ?>" alt="" width="48" height="48" loading="lazy">
					</span>
				<?php endfor; ?>
			</div>
		</section>

		<?php
		/*
		 * 2. I WORKSHOP DEL TEMA (fascia tenue). Il filtro lingua: tre bottoni con il numero scritto
		 * e un quadratino per workshop (il grafico è decorativo, il numero lo dice già).
		 * Lo mostra js/custom.js (sezione PAGINE F7), che nasconde le card dell'altra lingua;
		 * una lingua senza workshop non ha il bottone. Senza JavaScript si vedono tutte le card.
		 * "Mostra gli altri": telefono le prime 4, tablet le prime 6, desktop tutte (custom.css).
		 */
		?>
		<section class="fascia fascia-tenue tema-workshop" id="archivio" aria-labelledby="tema-workshop-titolo">
			<h2 class="fascia-titolo" id="tema-workshop-titolo">
				<?php
				/* translators: %s: quanti workshop */
				echo esc_html( sprintf( _n( 'Il workshop del tema', 'I %s workshop del tema', $quanti['tutti'], 'moi' ), number_format_i18n( $quanti['tutti'] ) ) );
				?>
			</h2>

			<?php if ( $quanti['ita'] && $quanti['eng'] ) : ?>
				<div class="filtro-lingua" role="group" aria-label="<?php esc_attr_e( 'Lingua dei workshop', 'moi' ); ?>" hidden>
					<?php foreach ( $quanti as $lingua => $numero ) : ?>
						<button class="filtro-lingua-chip filtro-lingua-<?php echo esc_attr( $lingua ); ?>" type="button" data-lingua="<?php echo esc_attr( $lingua ); ?>" aria-pressed="<?php echo 'tutti' === $lingua ? 'true' : 'false'; ?>">
							<span><?php echo esc_html( $nomi_lingua[ $lingua ] . ' · ' . number_format_i18n( $numero ) ); ?></span>
							<span class="filtro-lingua-unita" aria-hidden="true"><?php echo str_repeat( '<i></i>', (int) $numero ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( $lavori ) : ?>
				<ul class="tema-griglia row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 list-unstyled mb-0">
					<?php foreach ( $lavori as $indice => $lavoro ) : ?>
						<?php
						global $post;
						$post = $lavoro['post']; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
						setup_postdata( $post );
						$classi = 'col';
						$classi .= $indice >= 4 ? ' tema-oltre-4' : '';
						$classi .= $indice >= 6 ? ' tema-oltre-6' : '';
						?>
						<li class="<?php echo esc_attr( $classi ); ?>" data-lingua="<?php echo esc_attr( $lavoro['lingua'] ); ?>">
							<?php // La stessa card dei workshop: copertina, titolo, docenti, simbolo (niente lingua né codice) ?>
							<?php get_template_part( 'snippets/card-workshop' ); ?>
						</li>
					<?php endforeach; ?>
					<?php wp_reset_postdata(); ?>
				</ul>

				<?php if ( $quanti['tutti'] > 4 ) : ?>
					<?php // Il numero cambia con lo schermo: 4 card sul telefono, 6 sul tablet (custom.css mostra quello giusto) ?>
					<button class="bottone-chiaro tema-mostra" type="button" hidden>
						<span class="tema-mostra-telefono">
							<?php
							/* translators: %s: quanti workshop restano */
							echo esc_html( sprintf( _n( 'Mostra l’altro workshop', 'Mostra gli altri %s workshop', $quanti['tutti'] - 4, 'moi' ), number_format_i18n( $quanti['tutti'] - 4 ) ) );
							?>
						</span>
						<?php if ( $quanti['tutti'] > 6 ) : ?>
							<span class="tema-mostra-tablet">
								<?php
								/* translators: %s: quanti workshop restano */
								echo esc_html( sprintf( _n( 'Mostra l’altro workshop', 'Mostra gli altri %s workshop', $quanti['tutti'] - 6, 'moi' ), number_format_i18n( $quanti['tutti'] - 6 ) ) );
								?>
							</span>
						<?php endif; ?>
					</button>
				<?php endif; ?>
			<?php else : ?>
				<p class="fascia-intro mb-0"><?php esc_html_e( 'Ancora nessun racconto qui', 'moi' ); ?></p>
			<?php endif; ?>
		</section>

		<?php // 3. GLI ALTRI 9 TEMI (fascia sole): una tessera per tema, con simbolo, nome e freccia ?>
		<nav class="fascia temi-esplora-sabbia" aria-labelledby="altri-temi-titolo">
			<h2 class="fascia-titolo" id="altri-temi-titolo"><?php esc_html_e( 'Esplora gli altri temi', 'moi' ); ?></h2>
			<p class="fascia-intro"><?php esc_html_e( 'Altri nove percorsi, altre prospettive. Scegli un tema e continua tra le esperienze dei workshop.', 'moi' ); ?></p>
			<ul class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-2 list-unstyled mb-0">
				<?php foreach ( $ordine_temi as $indice => $slug ) : ?>
					<?php
					$altro_tema = ( $slug === $tema_pagina->slug ) ? null : get_term_by( 'slug', $slug, 'tema' );
					if ( ! $altro_tema ) {
						continue;
					}
					?>
					<li class="col">
						<a class="tessera-tema d-flex align-items-center h-100" href="<?php echo esc_url( get_term_link( $altro_tema ) ); ?>">
							<img class="tessera-tema-simbolo flex-shrink-0" src="<?php echo esc_url( $cartella_img . '/tema-' . sprintf( '%02d', $indice + 1 ) . '.svg' ); ?>" alt="" width="32" height="32" loading="lazy">
							<span class="tessera-tema-nome flex-grow-1"><?php echo esc_html( $altro_tema->name ); ?></span>
							<span aria-hidden="true">→</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>

	<?php else : ?>

	<?php
	/*
	 * L'ARCHIVIO: titolo e numero di racconti, pannello dei filtri, griglia di card.
	 * data-filtri dice se il pannello è aperto: "auto" (scelta del server: sempre aperto, così
	 * senza JavaScript i filtri si raggiungono), poi JS lo cambia in "aperto" o "chiuso"
	 * (la prima volta chiuso sotto i 1200px) e ricorda la scelta.
	 * "nessuno": la pagina del tema, senza filtri.
	 */
	?>
	<div class="archivio" id="archivio" data-filtri="<?php echo $con_filtri ? 'auto' : 'nessuno'; ?>">
		<?php if ( $con_filtri ) : ?>
			<?php // Subito, prima che il pannello si disegni: aperto o chiuso (scelta salvata, altrimenti aperto da 1200px). Senza JS resta "auto": filtri sempre visibili ?>
			<script>
				(function (archivio) {
					var scelta = null;
					try { scelta = window.localStorage.getItem('moi-filtri'); } catch (errore) {}
					var desktop = window.matchMedia('(min-width: 1200px)').matches;
					var aperto = desktop && (scelta ? scelta === 'aperto' : true);
					archivio.dataset.filtri = aperto ? 'aperto' : 'chiuso';
				}(document.getElementById('archivio')));
			</script>
		<?php endif; ?>

		<?php // Titolo, descrizione del tema, numero di racconti e barra dei filtri attivi ?>
		<div class="archivio-testa">
			<h1 class="archivio-titolo">
				<?php // Ricerca senza parola (/?s=): un titolo che invita a cercare, non "Risultati per «»" ?>
				<?php if ( 'ricerca' === $modo && '' === trim( get_search_query( false ) ) ) : ?>
					<?php esc_html_e( 'Cerca nei racconti', 'moi' ); ?>
				<?php elseif ( 'ricerca' === $modo ) : ?>
					<?php
					/* translators: %s: la parola cercata */
					printf( esc_html__( 'Risultati per «%s»', 'moi' ), esc_html( get_search_query( false ) ) );
					?>
				<?php elseif ( 'tema' === $modo ) : ?>
					<?php echo esc_html( $tema_pagina->name ); ?>
				<?php else : ?>
					<?php esc_html_e( 'Racconti', 'moi' ); ?>
				<?php endif; ?>
			</h1>

			<?php if ( $tema_pagina && $tema_pagina->description ) : ?>
				<div class="archivio-descrizione"><?php echo wp_kses_post( term_description( $tema_pagina ) ); ?></div>
			<?php endif; ?>

			<?php // Quanti racconti e, accanto, l'ordine (non nella ricerca: lì l'ordine è per pertinenza) ?>
			<div class="archivio-riga-conteggio d-flex flex-wrap align-items-baseline justify-content-between">
				<p class="archivio-conteggio">
					<?php
					/* translators: %s: numero di racconti */
					echo esc_html( sprintf( _n( '%s racconto', '%s racconti', $totale, 'moi' ), number_format_i18n( $totale ) ) );
					?>
				</p>
				<?php if ( 'ricerca' !== $modo && $totale > 1 ) : ?>
					<?php
					// I due ordini: link che tengono i filtri attivi; quello in uso ha aria-current
					$scelta_attuale = array();
					foreach ( $attivi as $nome_attivo => $attivo ) {
						$scelta_attuale[ $nome_attivo ] = $attivo ? $attivo->slug : null;
					}
					$ordini = array(
						''        => __( 'A–Z', 'moi' ),
						'recenti' => __( 'Più recenti', 'moi' ),
					);
					?>
					<nav class="archivio-ordina d-flex align-items-baseline" aria-label="<?php esc_attr_e( 'Ordina i racconti', 'moi' ); ?>">
						<span class="archivio-ordina-etichetta" aria-hidden="true"><?php esc_html_e( 'Ordina:', 'moi' ); ?></span>
						<?php foreach ( $ordini as $valore_ordine => $nome_ordine ) : ?>
							<?php $scelta_attuale['ordina'] = $valore_ordine; ?>
							<a class="archivio-ordina-voce"
								href="<?php echo esc_url( add_query_arg( array_filter( $scelta_attuale ), $indirizzo_base ) . '#archivio' ); ?>"
								<?php echo ( $valore_ordine === $ordina ) ? 'aria-current="true"' : ''; ?>><?php echo esc_html( $nome_ordine ); ?></a>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>
			</div>

			<?php if ( $con_filtri ) : ?>
				<?php // Pannello chiuso: il bottone "Filtri" (lo mostra JS) e i filtri attivi, ognuno con la sua "x" ?>
				<?php // Niente d-flex di Bootstrap qui: ha !important e non lascerebbe nascondere la barra (custom.css) ?>
				<div class="archivio-barra">
					<button class="filtri-interruttore filtri-apri" type="button" aria-expanded="false" aria-controls="archivio-filtri" hidden>
						<svg class="filtri-icona" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
							<path d="M3 5H17M3 10H17M3 15H17" stroke-linecap="round"/>
							<circle cx="7" cy="5" r="2"/><circle cx="13" cy="10" r="2"/><circle cx="9" cy="15" r="2"/>
						</svg>
						<?php esc_html_e( 'Filtri', 'moi' ); ?>
						<?php if ( $quanti_attivi ) : ?>
							<span class="filtri-numero"><?php echo esc_html( number_format_i18n( $quanti_attivi ) ); ?><span class="visually-hidden"> <?php esc_html_e( 'attivi', 'moi' ); ?></span></span>
						<?php endif; ?>
						<span aria-hidden="true">→</span>
					</button>

					<?php if ( $quanti_attivi ) : ?>
						<ul class="archivio-attivi list-unstyled d-flex flex-wrap m-0" aria-label="<?php esc_attr_e( 'Filtri attivi', 'moi' ); ?>">
							<?php foreach ( $attivi as $tassonomia => $termine ) : ?>
								<?php if ( $termine ) : ?>
									<li>
										<a class="filtro-chip" href="<?php echo esc_url( $indirizzo_chip( $tassonomia, $termine ) ); ?>" aria-current="true">
											<?php echo esc_html( $gruppi[ $tassonomia ] . ': ' . $termine->name ); ?>
											<span class="visually-hidden"><?php esc_html_e( '(togli il filtro)', 'moi' ); ?></span>
											<?php echo $icona_togli; // phpcs:ignore WordPress.Security.EscapeOutput -- SVG fisso scritto sopra ?>
										</a>
									</li>
								<?php endif; ?>
							<?php endforeach; ?>
						</ul>
						<a class="archivio-togli" href="<?php echo esc_url( $indirizzo_filtri( array() ) ); ?>"><?php esc_html_e( 'Togli i filtri', 'moi' ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php
		/*
		 * PANNELLO DEI FILTRI. Telefono e tablet: si apre sotto il titolo, sopra le card.
		 * Desktop: colonna grigia a sinistra delle card. Senza JavaScript è sempre aperto
		 * (si nasconde solo quando JS mette data-filtri="chiuso").
		 * Ogni chip è un link: scelto ha aria-current="true", fondo bordeaux e la "x" per toglierlo.
		 * Il numero dice quanti racconti si vedono scegliendolo; con zero il chip è spento (non è un link).
		 */
		?>
		<?php if ( $con_filtri ) : ?>
			<nav class="archivio-filtri" id="archivio-filtri" aria-labelledby="archivio-filtri-titolo">

				<div class="archivio-filtri-testa d-flex flex-wrap align-items-center justify-content-between">
					<h2 class="archivio-filtri-titolo" id="archivio-filtri-titolo" tabindex="-1"><?php esc_html_e( 'Filtri', 'moi' ); ?></h2>
					<button class="filtri-interruttore filtri-nascondi" type="button" aria-expanded="true" aria-controls="archivio-filtri" hidden>
						<svg class="filtri-icona" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
							<path d="M3 5H17M3 10H17M3 15H17" stroke-linecap="round"/>
							<circle cx="7" cy="5" r="2"/><circle cx="13" cy="10" r="2"/><circle cx="9" cy="15" r="2"/>
						</svg>
						<?php esc_html_e( 'Nascondi filtri', 'moi' ); ?>
						<span aria-hidden="true">←</span>
					</button>
				</div>

				<?php if ( $quanti_attivi ) : ?>
					<a class="archivio-togli d-inline-block" href="<?php echo esc_url( $indirizzo_filtri( array() ) ); ?>"><?php esc_html_e( 'Togli i filtri', 'moi' ); ?></a>
				<?php endif; ?>

				<?php // Il campo di ricerca (componente Figma "Campo di ricerca"): cerca nei racconti tenendo i filtri attivi ?>
				<form class="archivio-ricerca" role="search" aria-label="<?php esc_attr_e( 'Cerca nei racconti', 'moi' ); ?>" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="archivio-etichetta" for="archivio-campo"><?php esc_html_e( 'Cerca nei racconti', 'moi' ); ?></label>
					<div class="d-flex gap-2">
						<div class="campo-ricerca">
							<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
								<circle cx="10.5" cy="10.5" r="6.5"/>
								<path d="M15.5 15.5L21 21"/>
							</svg>
							<input class="campo-ricerca-testo" type="search" id="archivio-campo" name="s"
								value="<?php echo esc_attr( get_search_query( false ) ); ?>"
								placeholder="<?php esc_attr_e( 'Docente, tema, workshop', 'moi' ); ?>">
						</div>
						<button class="campo-ricerca-invia" type="submit"><?php esc_html_e( 'Cerca', 'moi' ); ?></button>
					</div>
					<input type="hidden" name="post_type" value="workshop">
					<?php foreach ( $attivi as $tassonomia => $termine ) : ?>
						<?php if ( $termine ) : ?>
							<input type="hidden" name="<?php echo esc_attr( $tassonomia ); ?>" value="<?php echo esc_attr( $termine->slug ); ?>">
						<?php endif; ?>
					<?php endforeach; ?>
					<?php if ( $tema_pagina ) : ?>
						<input type="hidden" name="tema" value="<?php echo esc_attr( $tema_pagina->slug ); ?>">
					<?php endif; ?>
				</form>

				<?php
				/*
				 * Un gruppo per tassonomia: titolo e chip. Il titolo è un bottone che comprime o apre i chip
				 * (vedi js/custom.js, COPPIA 4). Senza JavaScript i chip si vedono sempre e il segno +/– resta nascosto.
				 * Con JS si aprono i gruppi con un filtro scelto; se non c'è nessun filtro, il primo gruppo.
				 * Sotto il nome, a gruppo chiuso: il filtro scelto («Moda e abito») o cosa c'è dentro («26 docenti»).
				 * Ogni gruppo è un riquadro bianco sul grigio del pannello: niente filetti (vedi custom.css).
				 */
				?>
				<?php foreach ( $filtri as $tassonomia => $gruppo ) : ?>
					<div class="archivio-gruppo" data-scelto="<?php echo $attivi[ $tassonomia ] ? 'si' : 'no'; ?>">
						<h3 class="archivio-gruppo-titolo">
							<button class="archivio-gruppo-bottone" type="button" aria-expanded="true" aria-controls="archivio-gruppo-<?php echo esc_attr( $tassonomia ); ?>">
								<span class="archivio-gruppo-nome">
									<?php echo esc_html( $gruppo['nome'] ); ?>
									<?php if ( $attivi[ $tassonomia ] ) : ?>
										<span class="archivio-gruppo-sotto archivio-gruppo-scelto"><?php echo esc_html( $attivi[ $tassonomia ]->name ); ?></span>
									<?php else : ?>
										<span class="archivio-gruppo-sotto"><?php echo esc_html( $contenuto_gruppo( $tassonomia, count( $gruppo['conteggi'] ) ) ); ?></span>
									<?php endif; ?>
								</span>
								<span class="archivio-gruppo-azione" aria-hidden="true" hidden>
									<span class="archivio-gruppo-mostra"><?php esc_html_e( 'Mostra', 'moi' ); ?></span>
									<span class="archivio-gruppo-chiudi"><?php esc_html_e( 'Chiudi', 'moi' ); ?></span>
									<svg class="archivio-gruppo-segno" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
										<circle cx="12" cy="12" r="11"/>
										<path d="M7 12H17"/>
										<path class="archivio-gruppo-segno-verticale" d="M12 7V17"/>
									</svg>
								</span>
							</button>
						</h3>
						<ul class="archivio-chip list-unstyled d-flex flex-wrap m-0" id="archivio-gruppo-<?php echo esc_attr( $tassonomia ); ?>">
							<?php foreach ( $gruppo['termini'] as $termine ) : ?>
								<?php
								$scelto = $attivi[ $tassonomia ] && $attivi[ $tassonomia ]->term_id === $termine->term_id;
								$numero = isset( $gruppo['conteggi'][ $termine->term_id ] ) ? $gruppo['conteggi'][ $termine->term_id ] : 0;
								/* translators: %s: numero di racconti */
								$numero_letto = sprintf( _n( '%s racconto', '%s racconti', $numero, 'moi' ), number_format_i18n( $numero ) );
								?>
								<li>
									<?php if ( $scelto ) : ?>
										<a class="filtro-chip" href="<?php echo esc_url( $indirizzo_chip( $tassonomia, $termine ) ); ?>" aria-current="true">
											<?php echo esc_html( $termine->name ); ?>
											<span class="filtro-chip-numero" aria-hidden="true"><?php echo esc_html( number_format_i18n( $numero ) ); ?></span>
											<span class="visually-hidden"><?php echo esc_html( '(' . $numero_letto . ', ' . __( 'scelto: togli il filtro', 'moi' ) . ')' ); ?></span>
											<?php echo $icona_togli; // phpcs:ignore WordPress.Security.EscapeOutput -- SVG fisso scritto sopra ?>
										</a>
									<?php elseif ( $numero ) : ?>
										<a class="filtro-chip" href="<?php echo esc_url( $indirizzo_chip( $tassonomia, $termine ) ); ?>">
											<?php echo esc_html( $termine->name ); ?>
											<span class="filtro-chip-numero" aria-hidden="true"><?php echo esc_html( number_format_i18n( $numero ) ); ?></span>
											<span class="visually-hidden"><?php echo esc_html( '(' . $numero_letto . ')' ); ?></span>
										</a>
									<?php else : ?>
										<?php // Nessun racconto con questo filtro insieme agli altri: chip spento, non si può scegliere ?>
										<span class="filtro-chip filtro-chip-spento">
											<?php echo esc_html( $termine->name ); ?>
											<span class="filtro-chip-numero" aria-hidden="true">0</span>
											<span class="visually-hidden"><?php echo esc_html( '(' . $numero_letto . ')' ); ?></span>
										</span>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>

			</nav>
		<?php endif; ?>

		<?php
		/*
		 * I RACCONTI: una card per racconto (snippets/card-workshop.php, la stessa della Home).
		 * Telefono: una colonna. Tablet (da 768px): due. Desktop (da 1200px): tre accanto ai filtri,
		 * quattro con i filtri chiusi o nella pagina del tema (vedi custom.css).
		 */
		?>
		<section class="archivio-risultati" aria-labelledby="archivio-risultati-titolo">
			<h2 class="visually-hidden" id="archivio-risultati-titolo"><?php esc_html_e( 'Elenco dei racconti', 'moi' ); ?></h2>

			<?php
			// Prima i workshop già raccontati: con testo e foto, poi solo con testo, poi gli altri.
			// Dentro ogni gruppo resta l'ordine di WordPress (usort con il punteggio, a parità la posizione).
			global $wp_query;
			$punteggio = function ( $racconto ) {
				return ( get_field( 'descrizione', $racconto->ID ) ? 2 : 0 ) + ( get_field( 'copertina', $racconto->ID, false ) ? 1 : 0 );
			};
			$posizioni = array_flip( wp_list_pluck( $wp_query->posts, 'ID' ) );
			usort(
				$wp_query->posts,
				function ( $a, $b ) use ( $punteggio, $posizioni ) {
					return ( $punteggio( $b ) - $punteggio( $a ) ) ?: ( $posizioni[ $a->ID ] - $posizioni[ $b->ID ] );
				}
			);
			?>
			<?php if ( have_posts() ) : ?>
				<ul class="archivio-griglia row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 g-md-4 list-unstyled">
					<?php while ( have_posts() ) : ?>
						<?php the_post(); ?>
						<li class="col">
							<?php get_template_part( 'snippets/card-workshop' ); ?>
						</li>
					<?php endwhile; ?>
				</ul>

				<?php // Solo la ricerca in tutto il sito va su più pagine (gli elenchi di racconti stanno in una) ?>
				<?php the_posts_pagination(); ?>

			<?php else : ?>
				<?php // Nessun risultato: una frase chiara e la strada per uscirne ?>
				<div class="archivio-vuoto">
					<p class="archivio-vuoto-titolo">
						<?php if ( $quanti_attivi ) : ?>
							<?php esc_html_e( 'Nessun racconto con questi filtri', 'moi' ); ?>
						<?php elseif ( 'ricerca' === $modo ) : ?>
							<?php
							/* translators: %s: la parola cercata */
							printf( esc_html__( 'Nessun racconto per «%s»', 'moi' ), esc_html( get_search_query( false ) ) );
							?>
						<?php else : ?>
							<?php esc_html_e( 'Ancora nessun racconto qui', 'moi' ); ?>
						<?php endif; ?>
					</p>
					<?php if ( $quanti_attivi ) : ?>
						<p class="archivio-vuoto-testo"><?php esc_html_e( 'Prova a togliere un filtro o a sceglierne un altro.', 'moi' ); ?></p>
						<a class="archivio-togli" href="<?php echo esc_url( $indirizzo_filtri( array() ) ); ?>"><?php esc_html_e( 'Togli i filtri', 'moi' ); ?></a>
					<?php else : ?>
						<?php if ( 'ricerca' === $modo ) : ?>
							<p class="archivio-vuoto-testo"><?php esc_html_e( 'Prova con un’altra parola, per esempio il titolo di un workshop.', 'moi' ); ?></p>
						<?php endif; ?>
						<a class="archivio-togli" href="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>"><?php esc_html_e( 'Tutti i racconti', 'moi' ); ?> <span aria-hidden="true">→</span></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</section>

	</div>

	<?php endif; ?>

	<?php
	/*
	 * TORNA SU: lo stesso della Home (CSS sezione COPPIA 5 · TORNA SU, JS sezione HOME).
	 * Compare dopo uno schermo di scorrimento e resta fisso in basso a destra.
	 */
	?>
	<a class="torna-su" href="#page" aria-label="<?php esc_attr_e( 'Torna all’inizio della pagina', 'moi' ); ?>">
		<?php // La freccia: 8 quadratini come i moduli del poster (--i = ordine per l'animazione) ?>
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
