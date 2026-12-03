<?php
/**
 * GRIGLIA DEI TEMI: le dieci tessere dei temi, sulla sezione in evidenza
 * (sabbia nel modo chiaro, inchiostro nel modo scuro). È la griglia della
 * Home, con il movimento dei simboli di Giada e Aldin; la usano anche la
 * pagina "Il progetto" (page-templates/template-progetto.php) e le pagine
 * dei temi (template-parts/tema/altri.php: "Gli altri 9 temi").
 *
 * Ogni tessera porta alla pagina del suo tema (/temi/nuove-nature/).
 * I temi arrivano da inc/edizione.php, punto 3: qui si fa solo il giro.
 *
 * Si usa così:
 *
 *   get_template_part( 'template-parts/componenti/griglia-temi', null, array(
 *       'titolo' => __( 'Esplora per tema', 'moi' ),
 *       'testo'  => __( 'Dieci temi del workshop...', 'moi' ),
 *   ) );
 *
 *   titolo      il titolo della sezione
 *   testo       la frase sotto il titolo (facoltativa)
 *   occhiello   la scritta piccola sopra il titolo (facoltativa)
 *   id          l'id della sezione, per i link che portano qui (di solito "temi")
 *   classe      altre classi per la sezione (la Home aggiunge le sue)
 *   escludi     lo slug di un tema da non mostrare (nella pagina di un
 *               tema: il tema della pagina)
 *
 * Quante tessere per riga (classi di Bootstrap): 2 sul telefono, 5 da tablet in su.
 *
 * Tessera: template-parts/card/tema.php
 * CSS: css/componenti.css, punto 15 "Griglia dei temi"
 */

defined( 'ABSPATH' ) || exit;

$titolo    = isset( $args['titolo'] ) ? $args['titolo'] : __( 'Esplora per tema', 'moi' );
$testo     = isset( $args['testo'] ) ? $args['testo'] : '';
$occhiello = isset( $args['occhiello'] ) ? $args['occhiello'] : '';
$sezione   = ! empty( $args['id'] ) ? $args['id'] : 'temi';
$classe    = ! empty( $args['classe'] ) ? ' ' . $args['classe'] : '';
$escludi   = ! empty( $args['escludi'] ) ? $args['escludi'] : '';
?>
<section class="griglia-temi<?php echo esc_attr( $classe ); ?>" id="<?php echo esc_attr( $sezione ); ?>" aria-labelledby="<?php echo esc_attr( $sezione ); ?>-titolo">

	<?php if ( $occhiello ) : ?>
		<p class="griglia-temi-occhiello"><?php echo esc_html( $occhiello ); ?></p>
	<?php endif; ?>

	<h2 class="griglia-temi-titolo" id="<?php echo esc_attr( $sezione ); ?>-titolo"><?php echo esc_html( $titolo ); ?></h2>

	<?php if ( $testo ) : ?>
		<p class="griglia-temi-intro"><?php echo esc_html( $testo ); ?></p>
	<?php endif; ?>

	<ul class="griglia-temi-lista row row-cols-2 row-cols-md-5 g-3 list-unstyled mb-0">
		<?php foreach ( array_keys( moi_temi() ) as $slug ) : ?>
			<?php
			if ( $slug === $escludi ) {
				continue;
			}
			?>
			<li class="col">
				<?php get_template_part( 'template-parts/card/tema', null, array( 'slug' => $slug ) ); ?>
			</li>
		<?php endforeach; ?>
	</ul>

</section>
