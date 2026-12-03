<?php
/**
 * ARCHIVIO · LA TESSERA DI UN'EDIZIONE.
 *
 * Due forme:
 *   'attuale' => true        l'edizione di quest'anno: bordeaux, "In corso"
 *                            con il quadratino giallo finché dura la
 *                            settimana (poi "Edizione"), il tema e le date,
 *                            "Apri l'edizione →" alla pagina "Il progetto"
 *   'edizione' => array(...)  un'edizione passata (pagina Archivio italiana,
 *                            campo "Le edizioni"; di partenza inc/edizione.php, punto 7):
 *                            sabbia, "Edizione", l'anno, il tema, e
 *                            - un sito: tutta la tessera è il link, "Apri il sito ↗"
 *                            - più siti: una pillola per città, ognuna con il suo link
 *
 * I siti delle edizioni passate sono di NABA e si aprono nella stessa finestra.
 *
 * CSS: css/edizioni.css, punto 2 "La tessera"
 */

defined( 'ABSPATH' ) || exit;

$citta = moi_citta();

// L'edizione di quest'anno: il tema lo dice la pagina "Il progetto"
if ( ! empty( $args['attuale'] ) ) {
	$progetto = moi_pagina_progetto();
	$tema     = $progetto ? moi_testo( 'progetto', 'titolo', $progetto ) : __( 'Fantasia', 'moi' );

	// "In corso" fino all'ultimo giorno della settimana compreso
	$giorni   = array_values( moi_giorni() );
	$ultimo   = end( $giorni );
	$fine     = mktime( 23, 59, 59, 12, (int) $ultimo['numero'], 2026 );
	$in_corso = current_time( 'timestamp' ) <= $fine; // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested
	$link     = $progetto ? get_permalink( $progetto ) : moi_home();
	?>
	<a class="edizione edizione-attuale" href="<?php echo esc_url( $link ); ?>">
		<span class="edizione-etichetta">
			<?php if ( $in_corso ) : ?>
				<span class="edizione-segno" aria-hidden="true"></span><?php esc_html_e( 'In corso', 'moi' ); ?>
			<?php else : ?>
				<?php esc_html_e( 'Edizione', 'moi' ); ?>
			<?php endif; ?>
		</span>
		<span class="edizione-anno">2026</span>
		<span class="edizione-tema"><?php echo esc_html( $tema . ', ' . moi_periodo() ); ?></span>
		<span class="edizione-azione"><?php esc_html_e( 'Apri l’edizione', 'moi' ); ?>&nbsp;<span aria-hidden="true">→</span></span>
	</a>
	<?php
	return;
}

$edizione = isset( $args['edizione'] ) ? $args['edizione'] : array();
if ( empty( $edizione['anno'] ) || empty( $edizione['siti'] ) ) {
	return;
}

$riga  = $edizione['tema'] ? $edizione['tema'] : $edizione['nota'];
$siti  = $edizione['siti'];
$unico = 1 === count( $siti );

// Che cosa dice il link a chi usa un lettore di schermo
/* translators: %d: l'anno dell'edizione */
$etichetta = sprintf( __( 'Edizione %d: apri il sito su workshop.naba.it', 'moi' ), $edizione['anno'] );
?>
<?php if ( $unico ) : ?>
	<a class="edizione edizione-passata" href="<?php echo esc_url( $siti[0]['indirizzo'] ); ?>" aria-label="<?php echo esc_attr( $etichetta ); ?>">
<?php else : ?>
	<div class="edizione edizione-passata edizione-citta-piu">
<?php endif; ?>

		<span class="edizione-etichetta"><?php esc_html_e( 'Edizione', 'moi' ); ?></span>
		<span class="edizione-anno"><?php echo (int) $edizione['anno']; ?></span>

		<?php if ( $riga ) : ?>
			<span class="edizione-tema"><?php echo esc_html( $riga ); ?></span>
		<?php endif; ?>

		<?php if ( $unico ) : ?>
			<span class="edizione-azione"><?php esc_html_e( 'Apri il sito', 'moi' ); ?>&nbsp;<span aria-hidden="true">↗</span></span>
		<?php else : ?>
			<span class="edizione-citta">
				<?php foreach ( $siti as $sito ) : ?>
					<?php
					$nome = isset( $citta[ $sito['citta'] ] ) ? $citta[ $sito['citta'] ] : ucfirst( $sito['citta'] );
					/* translators: 1: la città, 2: l'anno */
					$etichetta_citta = sprintf( __( '%1$s, edizione %2$d: apri il sito su workshop.naba.it', 'moi' ), $nome, $edizione['anno'] );
					?>
					<a class="edizione-citta-link edizione-citta-<?php echo esc_attr( $sito['citta'] ); ?>" href="<?php echo esc_url( $sito['indirizzo'] ); ?>" aria-label="<?php echo esc_attr( $etichetta_citta ); ?>">
						<span class="edizione-citta-segno" aria-hidden="true"></span><?php echo esc_html( $nome ); ?>
					</a>
				<?php endforeach; ?>
			</span>
			<span class="edizione-nota-siti"><?php esc_html_e( 'Due siti, uno per città', 'moi' ); ?></span>
		<?php endif; ?>

<?php if ( $unico ) : ?>
	</a>
<?php else : ?>
	</div>
<?php endif; ?>
