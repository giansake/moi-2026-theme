<?php
/**
 * Template Name: MOI Archivio
 * Template Post Type: page
 *
 * COSA FA: la pagina "Archivio" delle edizioni di Matter of Identity, dalle tavole Figma
 * «05 · ARCHIVIO · desktop» e «06 · Archivio delle edizioni» (chiaro e DARK BORDEAUX). Dall'alto:
 *   1. Apertura bordeaux: occhiello, titolo H1 "Archivio", frase e il campo di moduli animato (inc/intestazione-moduli.php)
 *   2. Edizione in corso (riquadro bianco): anno, tema, date e "Vai all'edizione" (pagina Il progetto)
 *   3. Le edizioni passate, dalla più recente: anno, tema e il link al sito di quell'anno
 *      (il 2025 ha due siti, Milano e Roma)
 *   4. Fascia rosa: "I racconti di quest'anno sono nella pagina Racconti" con il bottone
 * Ogni edizione è una casella con un contorno, sul fondo della pagina (niente pannello bianco dietro):
 * icona dell'identità di quell'anno, anno, tema, siti. Tema scuro: caselle bordeaux, niente bianco.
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
 * CSS: css/edizioni.css (si carica solo in questa pagina). JS: js/custom.js, "ARCHIVIO · LA SCIA".
 * Il campo di moduli dell'apertura: inc/intestazione-moduli.php.
 */

get_header();

// Cartella del tema: da qui leggiamo le icone a moduli in img/ (stampate dentro la pagina,
// così prendono il colore del testo con currentColor)
$cartella_img = get_stylesheet_directory() . '/img';
$icona_esterno = file_get_contents( $cartella_img . '/icona-link-esterno.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
$icona_interno = file_get_contents( $cartella_img . '/icona-link-interno.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
$icona_corso   = file_get_contents( $cartella_img . '/icona-in-corso.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
$bollino       = file_get_contents( $cartella_img . '/bollino-citta.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

// L'icona di ogni edizione (img/anno-2018.svg ... anno-2026.svg): un piccolo disegno che ricorda
// l'identità visiva di quell'anno, ridisegnato con forme semplici (non è il logo dell'edizione).
// Stampata nella pagina, così nel tema scuro i fondi bianchi diventano scuri (custom.css)
$icona_anno = function ( $anno ) use ( $cartella_img ) {
	$file = $cartella_img . '/anno-' . $anno . '.svg';
	return file_exists( $file ) ? file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
};

// Le edizioni passate, dalla più recente. Il tema c'è solo se il sito di quell'anno lo dichiara:
// 2023–2019 hanno solo il nome «Matter of Identity», il 2018 si chiamava «NABA Rivista».
// 'siti': uno per città; 'citta' vuota = un solo sito ("Apri il sito")
$edizioni = array(
	array(
		'anno' => '2025',
		'tema' => 'Between what is and what could be',
		'siti' => array(
			array( 'citta' => __( 'Milano', 'moi' ), 'colore' => 'arancio', 'url' => 'https://workshop.naba.it/2025/milano/' ),
			array( 'citta' => __( 'Roma', 'moi' ), 'colore' => 'verde-acqua', 'url' => 'https://workshop.naba.it/2025/roma/' ),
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
$progetto          = moi_pagina_progetto();
$pagina_edizione   = $progetto ? get_permalink( $progetto ) : home_url( '/' );
$archivio_workshop = get_post_type_archive_link( 'workshop' );
?>

<?php
// id="content": qui arriva il link "Vai al contenuto" di Understrap (tabindex -1 per ricevere il focus)
?>
<main class="wrapper template-archivio p-0" id="content" tabindex="-1">

	<?php // 1. APERTURA: titolo a sinistra, campo modulare animato accanto ?>
	<section class="pagina-intestazione archivio-apertura position-relative overflow-hidden" aria-labelledby="archivio-titolo">
		<div class="pagina-intestazione-testi">
			<p class="pagina-intestazione-occhiello"><?php esc_html_e( 'Matter of Identity · dal 2018', 'moi' ); ?></p>
			<h1 class="pagina-intestazione-titolo" id="archivio-titolo"><?php esc_html_e( 'Archivio', 'moi' ); ?></h1>
			<p class="pagina-intestazione-intro"><?php esc_html_e( 'Dal 2018 MOI cambia tema e identità ogni anno. Qui trovi tutte le edizioni, dalla più recente: apri un sito per tornare dentro quell’anno.', 'moi' ); ?></p>
		</div>
		<?php // L'illustrazione a moduli (solo decorazione, animata): inc/intestazione-moduli.php ?>
		<div class="pagina-intestazione-illustrazione">
			<?php get_template_part( 'inc/intestazione-moduli', null, array( 'variante' => 'campo', 'seme' => 11 ) ); ?>
		</div>
	</section>

	<?php // 2 e 3. LE EDIZIONI: un elenco, la prima è quella in corso ?>
	<section class="archivio-elenco" aria-labelledby="archivio-elenco-titolo">
		<h2 class="visually-hidden" id="archivio-elenco-titolo"><?php esc_html_e( 'Le edizioni', 'moi' ); ?></h2>
		<ol class="archivio-edizioni list-unstyled mb-0">

			<?php // --i: posizione nell'elenco, per l'entrata a cascata dall'alto (custom.css, ARCHIVIO · MOVIMENTO) ?>
			<li class="archivio-edizione archivio-in-corso" style="--i: 0;">
				<?php // L'icona dell'edizione: un modulo dell'identità 2026 (solo decorazione) ?>
				<span class="archivio-icona" aria-hidden="true"><?php echo $icona_anno( '2026' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG del tema ?></span>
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
				<li class="archivio-edizione archivio-edizione-<?php echo esc_attr( $edizione['anno'] ); ?><?php echo 1 === count( $edizione['siti'] ) ? ' archivio-edizione-una' : ''; ?>" style="--i: <?php echo (int) $posizione + 1; ?>;">
					<?php // L'icona dell'edizione: ricorda l'identità visiva di quell'anno (solo decorazione) ?>
					<span class="archivio-icona" aria-hidden="true"><?php echo $icona_anno( $edizione['anno'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG del tema ?></span>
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
										<span class="archivio-sito-nome"><?php echo esc_html( $sito['citta'] ? $sito['citta'] : __( 'Sito non disponibile', 'moi' ) ); ?></span>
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
			<p class="archivio-racconti-testo mb-0"><?php esc_html_e( 'Ogni edizione lascia domande aperte. Quelle di quest’anno sono nei racconti di MOI 2026.', 'moi' ); ?></p>
			<a class="archivio-racconti-bottone" href="<?php echo esc_url( $archivio_workshop ); ?>"><?php esc_html_e( 'Leggi i racconti', 'moi' ); ?></a>
		</div>
	</section>

</main>

<?php
get_footer();
