<?php
/**
 * ARTICOLO · SCHEDA: le altre informazioni del workshop, sotto il racconto.
 *
 * Dall'alto in basso, ognuna solo se c'è:
 *   la copertina       16:9, solo se c'è (fino al 4 dicembre senza foto
 *                      restava un riquadro grigio)
 *   il video
 *   i docenti          nome e due righe su di loro
 *   dove e quando      il luogo e le date
 *   il tema e le aree  sono link: portano all'elenco dei racconti già filtrato
 *   la redazione       chi ha scritto e fotografato
 * In fondo, il link a tutti i racconti.
 * Le foto della galleria non sono qui: stanno dentro il racconto
 * (template-parts/articolo/corpo.php, la coppia e la pellicola).
 *
 * Tutto arriva dai campi del gruppo "Workshop", letti con get_field() e
 * the_field(), e dalle tassonomie del workshop.
 *
 * Si usa dentro il Loop. CSS: css/articolo.css, punto 4 "Scheda"
 */

defined( 'ABSPATH' ) || exit;

$copertina = get_field( 'copertina' );
$video     = get_field( 'video' );
$tema      = moi_tema();
$aree      = moi_termini_del_workshop( 'area' );
?>
<div class="articolo-scheda">

	<?php // Copertina: solo se c'è. Il riquadro lo fa template-parts/componenti/immagine.php ?>
	<?php if ( $copertina ) : ?>
	<figure class="articolo-foto">
		<?php
		get_template_part(
			'template-parts/componenti/immagine',
			null,
			array(
				'immagine' => $copertina,
				'misura'   => 'large',
				'forma'    => '16-9',
			)
		);
		?>
		<?php // La didascalia: quella della foto, altrimenti chi l'ha scattata ?>
		<figcaption><?php echo esc_html( $copertina['caption'] ? $copertina['caption'] : __( 'Foto: Team Media MOI 2026', 'moi' ) ); ?></figcaption>
	</figure>
	<?php endif; ?>

	<?php if ( $video ) : ?>
		<div class="articolo-video">
			<video src="<?php echo esc_url( $video ); ?>" controls playsinline preload="metadata"></video>
		</div>
	<?php endif; ?>

	<?php
	/*
	 * LA SCHEDA IN TRE GRUPPI, dal più utile al più accessorio:
	 *   Il workshop  chi lo tiene (con la bio) e dove e quando
	 *   Esplora      il tema e le aree, come chip che portano ad altri racconti
	 *   Crediti      chi ha scritto e fotografato
	 * Ogni gruppo ha un titolo (h2) e le sue voci (h3). Sul telefono stanno
	 * uno sotto l'altro, da desktop in tre colonne (css/articolo.css, punto 4).
	 * I titoli dei gruppi non sono ancora nel file .po: si scelgono qui.
	 */
	$scheda_en     = function_exists( 'pll_current_language' ) && 'en' === pll_current_language();
	$scheda_titoli = $scheda_en
		? array( 'workshop' => 'The workshop', 'esplora' => 'Explore', 'crediti' => 'Credits' )
		: array( 'workshop' => 'Il workshop', 'esplora' => 'Esplora', 'crediti' => 'Crediti' );
	?>
	<div class="scheda-gruppi">
	<?php if ( have_rows( 'docenti' ) || get_field( 'luogo' ) || moi_date() ) : ?>
	<section class="scheda-gruppo" aria-labelledby="scheda-workshop">
		<h2 class="scheda-gruppo-titolo" id="scheda-workshop"><?php echo esc_html( $scheda_titoli['workshop'] ); ?></h2>
	<?php if ( have_rows( 'docenti' ) ) : ?>
		<h3 class="scheda-etichetta"><?php esc_html_e( 'Docenti', 'moi' ); ?></h3>
		<?php
		/*
		 * IL RIPETITORE "docenti": un piccolo Loop dentro il Loop.
		 * have_rows( 'docenti' )  "c'è ancora un docente?"
		 * the_row()               "prepara il prossimo": da qui the_sub_field() parla di lui
		 * the_sub_field( 'nome' ) stampa un campo della riga
		 */
		?>
		<?php while ( have_rows( 'docenti' ) ) : ?>
			<?php the_row(); ?>
			<div class="scheda-docente">
				<p class="scheda-docente-nome"><?php the_sub_field( 'nome' ); ?></p>
				<?php if ( get_sub_field( 'bio' ) ) : ?>
					<p class="scheda-docente-bio"><?php the_sub_field( 'bio' ); ?></p>
				<?php endif; ?>
			</div>
		<?php endwhile; ?>
	<?php endif; ?>

	<?php if ( get_field( 'luogo' ) || moi_date() ) : ?>
		<h3 class="scheda-etichetta"><?php esc_html_e( 'Dove e quando', 'moi' ); ?></h3>
		<?php if ( get_field( 'luogo' ) ) : ?>
			<p class="scheda-riga"><?php the_field( 'luogo' ); ?></p>
		<?php endif; ?>
		<?php if ( moi_date() ) : ?>
			<p class="scheda-riga"><?php echo esc_html( moi_date() ); ?></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	/*
	 * IL TEMA E LE AREE sono "chip", gli stessi dei filtri (css/componenti.css,
	 * punto 10). Il tema porta alla sua pagina (moi_link_tema, inc/tag-template.php);
	 * un'area all'elenco dei racconti con quel filtro già scelto: moi_link_filtro()
	 * (inc/archivio.php).
	 */
	?>
	</section>
	<?php endif; ?>

	<?php if ( $tema || $aree ) : ?>
	<section class="scheda-gruppo" aria-labelledby="scheda-esplora">
		<h2 class="scheda-gruppo-titolo" id="scheda-esplora"><?php echo esc_html( $scheda_titoli['esplora'] ); ?></h2>
	<?php if ( $tema ) : ?>
		<h3 class="scheda-etichetta"><?php esc_html_e( 'Tema', 'moi' ); ?></h3>
		<ul class="scheda-voci list-unstyled">
			<li>
				<a class="chip" href="<?php echo esc_url( moi_link_tema( $tema->slug ) ); ?>">
					<span class="chip-nome"><?php echo esc_html( moi_nome_termine( $tema ) ); ?></span>
				</a>
			</li>
		</ul>
	<?php endif; ?>

	<?php if ( $aree ) : ?>
		<?php // _n() sceglie da solo tra singolare e plurale: "Area" se ce n'è una, "Aree" se sono di più ?>
		<h3 class="scheda-etichetta"><?php echo esc_html( _n( 'Area', 'Aree', count( $aree ), 'moi' ) ); ?></h3>
		<ul class="scheda-voci list-unstyled">
			<?php foreach ( $aree as $area ) : ?>
				<li>
					<a class="chip" href="<?php echo esc_url( moi_link_filtro( 'area', $area->slug ) ); ?>">
						<span class="chip-nome"><?php echo esc_html( moi_nome_termine( $area ) ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	</section>
	<?php endif; ?>

	<?php $autore = get_field( 'crediti' ) ? '' : moi_autore(); ?>
	</div>

	<a class="link-azione scheda-tutti" href="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>"><?php esc_html_e( 'Tutti i racconti', 'moi' ); ?></a>

</div>
