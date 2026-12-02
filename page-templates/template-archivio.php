<?php
/**
 * Template Name: MOI Archivio
 * Template Post Type: page
 *
 * COSA FA: la pagina "Archivio" delle edizioni di Matter of Identity, dalle tavole Figma
 * «05 · ARCHIVIO · desktop» e «06 · Archivio delle edizioni» (chiaro e DARK BORDEAUX). Dall'alto:
 *   1. Apertura bordeaux: occhiello, titolo H1 "Archivio" e la legenda delle icone
 *   2. Edizione in corso (riquadro bordeaux): anno, tema, date e "Vai all'edizione" (pagina Il progetto)
 *   3. Le edizioni passate, dalla più recente: anno, tema e il link al sito di quell'anno
 *      (il 2025 ha due siti, Milano e Roma)
 *   4. Fascia rosa: "I racconti di quest'anno sono nella pagina Racconti" con il bottone
 * Tema scuro: l'elenco resta su un pannello bianco, apertura e fascia sono bordeaux.
 * Solo link, niente filtri: la pagina si capisce senza leggere (anno grande, freccia dritta = questo sito,
 * freccia obliqua = sito esterno, quadrato giallo = in corso).
 *
 * I siti delle edizioni passate sono quelli elencati su https://workshop.naba.it/.
 * Il tema viene dai siti stessi: 2025 «Between what is and what could be» (sito di Milano),
 * 2024 «Le intelligenze multiple» (pagina Chi siamo). Dal 2018 al 2023 i siti non dichiarano
 * un tema dell'edizione: 'tema' resta vuoto e la riga non si scrive.
 * Roma compare solo nel 2025: nel 2026 MOI è solo a Milano (vedi CLAUDE.md).
 *
 * Mobile first: telefono, poi tablet (da 768px), poi desktop (da 1200px).
 * CSS: css/custom.css, sezione "PAGINE · Archivio delle edizioni" (classi archivio-...).
 */

get_header();

// Cartella del tema: da qui leggiamo le icone a moduli in img/ (stampate dentro la pagina,
// così prendono il colore del testo con currentColor)
$cartella_img = get_stylesheet_directory() . '/img';
$icona_esterno = file_get_contents( $cartella_img . '/icona-link-esterno.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
$icona_interno = file_get_contents( $cartella_img . '/icona-link-interno.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
$icona_corso   = file_get_contents( $cartella_img . '/icona-in-corso.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
$bollino       = file_get_contents( $cartella_img . '/bollino-citta.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

// Le edizioni passate, dalla più recente. Il tema c'è solo se il sito di quell'anno lo dichiara:
// 2023–2019 hanno solo il nome «Matter of Identity», il 2018 si chiamava «NABA Rivista».
// 'siti': uno per città; 'citta' vuota = un solo sito ("Apri il sito")
$edizioni = array(
	array(
		'anno' => '2025',
		'tema' => 'Between what is and what could be',
		'siti' => array(
			array( 'citta' => __( 'Milano', 'moi' ), 'colore' => 'arancio', 'url' => 'https://workshop.naba.it/milano/' ),
			array( 'citta' => __( 'Roma', 'moi' ), 'colore' => 'verde-acqua', 'url' => 'https://workshop.naba.it/roma/' ),
		),
	),
	array( 'anno' => '2024', 'tema' => __( 'Le intelligenze multiple', 'moi' ), 'siti' => array( array( 'citta' => '', 'url' => 'https://workshop.naba.it/2024/' ) ) ),
	array( 'anno' => '2023', 'tema' => '', 'siti' => array( array( 'citta' => '', 'url' => 'https://workshop.naba.it/2023/' ) ) ),
	array( 'anno' => '2022', 'tema' => '', 'siti' => array( array( 'citta' => '', 'url' => 'https://workshop.naba.it/2022/' ) ) ),
	array( 'anno' => '2021', 'tema' => '', 'siti' => array( array( 'citta' => '', 'url' => 'https://workshop.naba.it/2021/' ) ) ),
	array( 'anno' => '2020', 'tema' => '', 'siti' => array( array( 'citta' => '', 'url' => 'https://workshop.naba.it/2020/' ) ) ),
	array( 'anno' => '2019', 'tema' => '', 'siti' => array( array( 'citta' => '', 'url' => 'https://workshop.naba.it/luglio2019/' ) ) ),
	array( 'anno' => '2018', 'tema' => 'NABA Rivista', 'siti' => array( array( 'citta' => '', 'url' => 'https://workshop.naba.it/2018/' ) ) ),
);

// L'edizione in corso porta alla pagina Il progetto (se non c'è, alla Home)
$pagina_edizione   = moi_pagina( 'il-progetto' ) ? moi_pagina( 'il-progetto' ) : home_url( '/' );
$archivio_workshop = get_post_type_archive_link( 'workshop' );
?>

<?php
// id="content": qui arriva il link "Vai al contenuto" di Understrap (tabindex -1 per ricevere il focus)
?>
<main class="wrapper template-archivio p-0" id="content" tabindex="-1">

	<?php // 1. APERTURA: titolo a sinistra, legenda delle icone accanto ?>
	<section class="pagina-intestazione archivio-apertura d-flex flex-column flex-md-row align-items-md-center" aria-labelledby="archivio-titolo">
		<div class="pagina-intestazione-testi">
			<p class="pagina-intestazione-occhiello"><?php esc_html_e( 'Matter of Identity', 'moi' ); ?></p>
			<h1 class="pagina-intestazione-titolo archivio-titolo" id="archivio-titolo"><?php esc_html_e( 'Archivio', 'moi' ); ?></h1>
		</div>
		<?php // La legenda: cosa vogliono dire i segni della pagina ?>
		<ul class="archivio-legenda list-unstyled mb-0" aria-label="<?php esc_attr_e( 'Legenda', 'moi' ); ?>">
			<li><span class="archivio-legenda-citta" aria-hidden="true"></span><?php esc_html_e( 'Milano e Roma (solo 2025)', 'moi' ); ?></li>
			<li><?php echo $icona_esterno; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG del tema ?><?php esc_html_e( 'Sito dell’edizione', 'moi' ); ?></li>
			<li><?php echo $icona_interno; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG del tema ?><?php esc_html_e( 'Su questo sito', 'moi' ); ?></li>
			<li><?php echo $icona_corso; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG del tema ?><?php esc_html_e( 'In corso', 'moi' ); ?></li>
		</ul>
	</section>

	<?php // 2 e 3. LE EDIZIONI: un elenco, la prima è quella in corso ?>
	<section class="archivio-elenco" aria-labelledby="archivio-elenco-titolo">
		<h2 class="visually-hidden" id="archivio-elenco-titolo"><?php esc_html_e( 'Le edizioni', 'moi' ); ?></h2>
		<ol class="archivio-edizioni list-unstyled mb-0">

			<?php // --i: posizione nell'elenco, per l'entrata a cascata dall'alto (custom.css, ARCHIVIO · MOVIMENTO) ?>
			<li class="archivio-edizione archivio-in-corso d-flex flex-column flex-md-row align-items-md-center" style="--i: 0;">
				<p class="archivio-anno mb-0">2026</p>
				<div class="archivio-edizione-testi">
					<p class="archivio-in-corso-etichetta d-flex align-items-center mb-0">
						<?php echo $icona_corso; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG del tema ?>
						<?php esc_html_e( 'Edizione in corso', 'moi' ); ?>
					</p>
					<h3 class="archivio-in-corso-tema mb-0"><?php esc_html_e( 'Fantasia', 'moi' ); ?></h3>
					<p class="archivio-in-corso-date mb-0"><?php esc_html_e( '30 nov – 4 dic 2026', 'moi' ); ?></p>
				</div>
				<a class="archivio-vai d-flex align-items-center justify-content-between" href="<?php echo esc_url( $pagina_edizione ); ?>">
					<?php esc_html_e( 'Vai all’edizione', 'moi' ); ?>
					<?php echo $icona_interno; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG del tema ?>
				</a>
			</li>

			<?php foreach ( $edizioni as $posizione => $edizione ) : ?>
				<?php // Un solo sito: sul telefono anno e bottone stanno sulla stessa riga (classe archivio-edizione-una) ?>
				<li class="archivio-edizione d-flex flex-column flex-md-row align-items-md-center<?php echo 1 === count( $edizione['siti'] ) ? ' archivio-edizione-una' : ''; ?>" style="--i: <?php echo (int) $posizione + 1; ?>;">
					<p class="archivio-anno mb-0"><?php echo esc_html( $edizione['anno'] ); ?></p>
					<div class="archivio-edizione-testi">
						<?php if ( $edizione['tema'] ) : ?>
							<p class="archivio-tema mb-0"><?php echo esc_html( $edizione['tema'] ); ?></p>
						<?php endif; ?>
					</div>
					<ul class="archivio-siti list-unstyled d-flex flex-column flex-md-row mb-0">
						<?php foreach ( $edizione['siti'] as $sito ) : ?>
							<?php
							// Il nome del bottone: la città, oppure "Apri il sito"
							$nome_sito = $sito['citta'] ? $sito['citta'] : __( 'Apri il sito', 'moi' );
							?>
							<li>
								<?php if ( $sito['url'] ) : ?>
									<a class="archivio-sito d-flex align-items-center" href="<?php echo esc_url( $sito['url'] ); ?>">
								<?php else : ?>
									<span class="archivio-sito archivio-sito-vuoto d-flex align-items-center">
								<?php endif; ?>
									<?php if ( $sito['citta'] ) : ?>
										<?php // Il bollino della città: arancio Milano, verde acqua Roma (decorazione) ?>
										<span class="archivio-bollino archivio-bollino-<?php echo esc_attr( $sito['colore'] ); ?> flex-shrink-0"><?php echo $bollino; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG del tema ?></span>
									<?php endif; ?>
									<?php if ( $sito['url'] ) : ?>
										<span class="archivio-sito-nome">
											<?php echo esc_html( $nome_sito ); ?>
											<?php // Per chi usa il lettore di schermo: l'anno e che il link esce dal sito ?>
											<span class="visually-hidden"><?php echo esc_html( sprintf( /* translators: %s: anno */ __( '(edizione %s, sito esterno)', 'moi' ), $edizione['anno'] ) ); ?></span>
										</span>
										<?php echo $icona_esterno; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG del tema ?>
									<?php else : ?>
										<?php // Indirizzo non ancora scritto: niente link e niente freccia ?>
										<span class="archivio-sito-nome"><?php echo esc_html( $sito['citta'] ? $sito['citta'] : __( 'Sito da inserire', 'moi' ) ); ?></span>
									<?php endif; ?>
								<?php if ( $sito['url'] ) : ?>
									</a>
								<?php else : ?>
									</span>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</li>
			<?php endforeach; ?>

		</ol>
	</section>

	<?php // 4. FASCIA ROSA: i racconti di quest'anno ?>
	<section class="pagina-sezione pagina-sezione-rosa archivio-racconti" aria-label="<?php esc_attr_e( 'Racconti', 'moi' ); ?>">
		<div class="d-flex flex-column flex-md-row align-items-md-center archivio-racconti-riga">
			<p class="archivio-racconti-testo mb-0"><?php esc_html_e( 'I racconti di quest’anno sono nella pagina Racconti.', 'moi' ); ?></p>
			<a class="archivio-racconti-bottone" href="<?php echo esc_url( $archivio_workshop ); ?>"><?php esc_html_e( 'Leggi i racconti', 'moi' ); ?></a>
		</div>
	</section>

</main>

<?php
get_footer();
