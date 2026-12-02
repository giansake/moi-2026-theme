<?php
/**
 * ARCHIVIO DEI RACCONTI (workshop) con i filtri, PAGINA DEL TEMA e RISULTATI DELLA RICERCA.
 * Un solo template per tre pagine con la stessa griglia di card:
 *   /workshop/                     tutti i racconti, con i filtri (Tema, Tipo) e il campo di ricerca
 *   /workshop/?tema=mondi-possibili  stessi racconti filtrati (anche /tipo/nome-del-tipo/)
 *   /tema/mondi-possibili/         pagina del tema: header del tema, nome, descrizione, racconti
 *   /?s=moda&post_type=workshop    risultati della ricerca (search.php carica questo file)
 * functions.php manda qui le pagine di un tema e di un tipo e mette tutti i racconti
 * in una pagina sola, in ordine alfabetico.
 *
 * I FILTRI funzionano senza JavaScript: ogni chip è un link con ?tema=... o ?tipo=...
 * (parametri che WordPress conosce già: la domanda la fa lui). Un solo valore per gruppo.
 * JavaScript (js/custom.js, sezione COPPIA 4 · ARCHIVIO) apre e chiude il pannello.
 * Dal prototipo Figma: "Pagina · Ricerca" desktop e mobile, 1 Atomi/Filtro/Chip,
 * 1 Atomi/Filtro/Interruttore, 3 Organismi/Header tema.
 * Mobile first: telefono, poi tablet (da 768px), poi desktop (da 1200px).
 * CSS: css/custom.css, sezione "COPPIA 4" (classi archivio-..., filtri-..., filtro-chip, tema-testata).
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

// Il filtro attivo di un gruppo ('tema' o 'tipo'), letto dall'indirizzo: un termine oppure null.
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
	'tipo' => $filtro_attivo( 'tipo' ),
);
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

// L'indirizzo con i filtri dati (slug o null): finisce con #archivio,
// così dopo il clic la pagina riparte dal titolo e dai risultati
$indirizzo_filtri = function ( $tema, $tipo ) use ( $indirizzo_base ) {
	$parametri = array_filter(
		array(
			'tema' => $tema,
			'tipo' => $tipo,
		)
	);
	return add_query_arg( $parametri, $indirizzo_base ) . '#archivio';
};

// I gruppi di filtri: nome visibile e termini con il numero di racconti.
// Il numero di ogni chip dice quanti racconti si vedono scegliendolo,
// tenendo conto della ricerca, del tema della pagina e dell'altro filtro attivo.
$gruppi = array();
if ( 'tema' !== $modo ) {
	$gruppi['tema'] = __( 'Tema', 'moi' );
}
$gruppi['tipo'] = __( 'Tipo', 'moi' );

$filtri = array();
foreach ( $gruppi as $tassonomia => $nome_gruppo ) {
	$termini = get_terms(
		array(
			'taxonomy'   => $tassonomia,
			'hide_empty' => true,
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
	$altro = ( 'tema' === $tassonomia ) ? 'tipo' : 'tema';
	$fisso = ( 'tema' === $altro && $tema_pagina ) ? $tema_pagina : $attivi[ $altro ];
	if ( $fisso ) {
		$domanda['tax_query'][] = array(
			'taxonomy' => $altro,
			'field'    => 'term_id',
			'terms'    => $fisso->term_id,
		);
	}
	$id_racconti = get_posts( $domanda );

	$conteggi = array();
	if ( $id_racconti ) {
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
	$scelta                = array(
		'tema' => $attivi['tema'] ? $attivi['tema']->slug : null,
		'tipo' => $attivi['tipo'] ? $attivi['tipo']->slug : null,
	);
	$scelta[ $tassonomia ] = ( $attivi[ $tassonomia ] && $attivi[ $tassonomia ]->term_id === $termine->term_id ) ? null : $termine->slug;
	return $indirizzo_filtri( $scelta['tema'], $scelta['tipo'] );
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
	 * HEADER DEL TEMA (solo nella pagina di un tema): un campo di moduli del simbolo del tema
	 * su righe e colonne di 24px, come "3 Organismi/Header tema" in Figma.
	 * I moduli piccoli (3px) sono un motivo che si ripete; quelli più grandi (6, 12, 22px)
	 * formano macchie che cambiano da tema a tema (sempre uguali per lo stesso tema).
	 * All'apertura i moduli grandi crescono da sinistra a destra, una volta sola
	 * (fermi con "riduci movimento" o "Ferma movimento"). Solo decorazione: aria-hidden.
	 */
	?>
	<?php if ( $tema_pagina ) : ?>
		<?php
		$posizione_tema = array_search( $tema_pagina->slug, $ordine_temi, true );
		$numero_tema    = ( false === $posizione_tema ) ? 1 : $posizione_tema + 1;
		$simbolo_tema   = get_stylesheet_directory_uri() . '/img/tema-' . sprintf( '%02d', $numero_tema ) . '.svg';

		// Le macchie: centro (colonna, riga) e raggio in caselle, scelti a caso ma sempre uguali per lo stesso tema.
		// Le prime due stanno nelle prime 14 colonne e 6 righe: così anche il telefono (390 × 144px) ne vede
		mt_srand( $numero_tema * 101 );
		$macchie = array();
		for ( $m = 0; $m < 16; $m++ ) {
			$macchie[] = ( $m < 2 )
				? array( mt_rand( 1, 14 ), mt_rand( 1, 5 ), mt_rand( 25, 45 ) / 10 )
				: array( mt_rand( 0, 79 ), mt_rand( 0, 11 ), mt_rand( 20, 50 ) / 10 );
		}

		// Ogni casella (80 colonne × 12 righe = 1920 × 288px): più è vicina al centro di una macchia,
		// più il modulo è grande. Le caselle lontane tengono solo il modulo piccolo del motivo.
		$moduli = array();
		for ( $colonna = 0; $colonna < 80; $colonna++ ) {
			for ( $riga = 0; $riga < 12; $riga++ ) {
				$forza = 0;
				foreach ( $macchie as $macchia ) {
					$distanza = sqrt( pow( $colonna - $macchia[0], 2 ) + pow( $riga - $macchia[1], 2 ) ) / $macchia[2];
					$forza    = max( $forza, 1 - $distanza );
				}
				$forza += mt_rand( -12, 12 ) / 100;
				if ( $forza > 0.6 ) {
					$lato = 22;
				} elseif ( $forza > 0.35 ) {
					$lato = 12;
				} elseif ( $forza > 0.1 ) {
					$lato = 6;
				} else {
					continue;
				}
				$moduli[] = array( $colonna, $riga, $lato );
			}
		}
		mt_srand();
		?>
		<div class="tema-testata" aria-hidden="true">
			<svg class="tema-testata-campo" width="1920" height="288" viewBox="0 0 1920 288" focusable="false">
				<defs>
					<symbol id="tema-modulo" viewBox="0 0 96 96">
						<image href="<?php echo esc_url( $simbolo_tema ); ?>" width="96" height="96"/>
					</symbol>
					<pattern id="tema-motivo" width="24" height="24" patternUnits="userSpaceOnUse">
						<use href="#tema-modulo" x="10.5" y="10.5" width="3" height="3"/>
					</pattern>
				</defs>
				<rect width="1920" height="288" fill="url(#tema-motivo)"/>
				<?php foreach ( $moduli as $modulo ) : ?>
					<?php $scarto = ( 24 - $modulo[2] ) / 2; ?>
					<use class="tema-testata-modulo" href="#tema-modulo" x="<?php echo esc_attr( $modulo[0] * 24 + $scarto ); ?>" y="<?php echo esc_attr( $modulo[1] * 24 + $scarto ); ?>" width="<?php echo esc_attr( $modulo[2] ); ?>" height="<?php echo esc_attr( $modulo[2] ); ?>" style="--c:<?php echo esc_attr( $modulo[0] ); ?>"/>
				<?php endforeach; ?>
			</svg>
		</div>
	<?php endif; ?>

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

			<p class="archivio-conteggio">
				<?php
				/* translators: %s: numero di racconti */
				echo esc_html( sprintf( _n( '%s racconto', '%s racconti', $totale, 'moi' ), number_format_i18n( $totale ) ) );
				?>
			</p>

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
						<a class="archivio-togli" href="<?php echo esc_url( $indirizzo_filtri( null, null ) ); ?>"><?php esc_html_e( 'Togli i filtri', 'moi' ); ?></a>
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
					<a class="archivio-togli d-inline-block" href="<?php echo esc_url( $indirizzo_filtri( null, null ) ); ?>"><?php esc_html_e( 'Togli i filtri', 'moi' ); ?></a>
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

				<?php // Un gruppo per tassonomia: titolo e chip ?>
				<?php foreach ( $filtri as $tassonomia => $gruppo ) : ?>
					<div class="archivio-gruppo">
						<h3 class="archivio-gruppo-titolo"><?php echo esc_html( $gruppo['nome'] ); ?></h3>
						<ul class="archivio-chip list-unstyled d-flex flex-wrap m-0">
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
						<a class="archivio-togli" href="<?php echo esc_url( $indirizzo_filtri( null, null ) ); ?>"><?php esc_html_e( 'Togli i filtri', 'moi' ); ?></a>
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
</main>

<?php
get_footer();
