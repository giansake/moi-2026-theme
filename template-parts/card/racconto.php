<?php
/**
 * CARD RACCONTO: un workshop in breve. Tutta la card è un link alla sua pagina.
 * È la stessa nella Home, nell'elenco dei racconti e nei "Suggeriti".
 *
 * Si usa dentro il Loop, così:
 *
 *   get_template_part( 'template-parts/card/racconto' );
 *
 * oppure, per cambiare qualcosa:
 *
 *   get_template_part(
 *       'template-parts/card/racconto',
 *       null,
 *       array(
 *           'docenti' => false,
 *           'titolo'  => 'h3',
 *       )
 *   );
 *
 *   docenti   false = senza la riga dei docenti (nei "Suggeriti"). Di solito c'è
 *   date      true = dopo i docenti ci sono anche le date, "Diego Terna · 30 nov – 1 dic"
 *             (nell'elenco dei racconti). Di solito no
 *   titolo    'h3' quando la card sta sotto un titolo di sezione (un h2).
 *             Di solito è un h2
 *
 * Dall'alto in basso:
 *   la copertina, alta 240px (grigia se manca: template-parts/componenti/immagine.php)
 *   la barra, alta 96px: a sinistra titolo e docenti, a destra il simbolo
 *   del tema (template-parts/componenti/simbolo-tema.php)
 *
 * CSS: css/componenti.css, punto 1 "Card racconto"
 */

defined( 'ABSPATH' ) || exit;

$con_docenti = ! isset( $args['docenti'] ) || $args['docenti'];
$titolo      = ( isset( $args['titolo'] ) && 'h3' === $args['titolo'] ) ? 'h3' : 'h2';

// La riga sotto il titolo: i docenti, separati da una virgola, e se servono
// le date con il mese abbreviato (inc/tag-template.php). Tra i due un puntino
$riga = array();
if ( $con_docenti && moi_docenti() ) {
	$riga[] = implode( ', ', moi_docenti() );
}
if ( ! empty( $args['date'] ) && moi_date( 0, true ) ) {
	$riga[] = moi_date( 0, true );
}
?>
<a class="card-racconto" href="<?php the_permalink(); ?>">

	<?php
	// La copertina, oppure il riquadro grigio
	get_template_part(
		'template-parts/componenti/immagine',
		null,
		array(
			'immagine' => get_field( 'copertina' ),
			'misura'   => 'card',
			'forma'    => 'card',
		)
	);
	?>

	<div class="card-racconto-barra">

		<div class="card-racconto-testi">
			<<?php echo tag_escape( $titolo ); ?> class="card-racconto-titolo"><?php the_title(); ?></<?php echo tag_escape( $titolo ); ?>>

			<?php if ( $riga ) : ?>
				<p class="card-racconto-docenti"><?php echo esc_html( implode( ' · ', $riga ) ); ?></p>
			<?php endif; ?>
		</div>

		<?php
		// Il simbolo del tema del workshop. Senza tema, niente simbolo
		get_template_part(
			'template-parts/componenti/simbolo-tema',
			null,
			array(
				'numero' => moi_numero_tema( moi_tema() ),
				'misura' => 'grande',
			)
		);
		?>

	</div>

</a>
