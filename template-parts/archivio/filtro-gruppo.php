<?php
/**
 * ELENCO DEI RACCONTI · UN GRUPPO DI FILTRI: il titolo (Area, Giorno,
 * Docente, Tema) e sotto le sue voci, come "chip" da spuntare.
 *
 * Si usa così:
 *
 *   get_template_part( 'template-parts/archivio/filtro-gruppo', null, array( 'filtro' => 'giorni', 'aperto' => true ) );
 *
 *   filtro   'aree', 'giorni', 'docenti' oppure 'temi' (inc/archivio.php, moi_filtri)
 *   aperto   true = il gruppo parte aperto (lo decide filtri.php)
 *
 * Il pannello segue quello di Loveth (ramo loveth-redaelli): ogni gruppo è un
 * riquadro sul grigio del pannello. Il titolo è un bottone che apre e chiude
 * il gruppo ("collapse" di Bootstrap), con "Mostra" o "Chiudi" e il cerchio
 * +/– a destra. All'inizio sono aperti i gruppi con una voce scelta; se non
 * ce n'è nessuna, solo il primo.
 * Sotto il nome, a gruppo chiuso, una riga dice le voci scelte ("1 dic,
 * 2 dic") o, se non ce ne sono, che cosa c'è dentro ("10 aree").
 *
 * Ogni voce è una casella vera (<input type="checkbox">) con la sua
 * etichetta: "btn-check" di Bootstrap nasconde la casella e lascia vedere
 * solo l'etichetta, che è il chip. Il numero dice quanti racconti ha.
 *
 * Funzioni: inc/archivio.php, punti 3 e 4
 * CSS: css/archivio.css, punto 7; il chip è in css/componenti.css, punto 10
 */

defined( 'ABSPATH' ) || exit;

$filtro = ! empty( $args['filtro'] ) ? $args['filtro'] : '';
$filtri = moi_filtri();
$voci   = moi_voci_filtro( $filtro );

// Un filtro che non esiste, o senza voci: non si stampa nulla
if ( ! isset( $filtri[ $filtro ] ) || ! $voci ) {
	return;
}

$scelti   = moi_filtro_scelto( $filtro );
$conteggi = moi_conteggi( $filtro );
$aperto   = ! empty( $args['aperto'] );
$gruppo   = 'filtro-' . $filtro;

// Come si leggono le voci scelte: "1 dic, 2 dic"
$nomi_scelti = array();
foreach ( $scelti as $slug ) {
	if ( isset( $voci[ $slug ] ) ) {
		$nomi_scelti[] = $voci[ $slug ];
	}
}

// Che cosa c'è nel gruppo, detto a gruppo chiuso: "10 aree". Si contano le
// voci che portano ad almeno un racconto, con gli altri filtri scelti
$quante = count( array_filter( $conteggi ) );
$parole = array(
	/* translators: %s: numero di aree */
	'aree'    => _n( '%s area', '%s aree', $quante, 'moi' ),
	/* translators: %s: numero di giorni */
	'giorni'  => _n( '%s giorno', '%s giorni', $quante, 'moi' ),
	/* translators: %s: numero di docenti */
	'docenti' => _n( '%s docente', '%s docenti', $quante, 'moi' ),
	/* translators: %s: numero di temi */
	'temi'    => _n( '%s tema', '%s temi', $quante, 'moi' ),
);
$contenuto = isset( $parole[ $filtro ] ) ? sprintf( $parole[ $filtro ], number_format_i18n( $quante ) ) : '';
?>
<section class="filtro-gruppo">

	<h3 class="filtro-gruppo-testa">
		<button class="filtro-gruppo-bottone<?php echo $aperto ? '' : ' collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo esc_attr( $gruppo ); ?>" aria-expanded="<?php echo $aperto ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $gruppo ); ?>">
			<span class="filtro-gruppo-titolo">
				<span class="filtro-gruppo-nome" id="<?php echo esc_attr( $gruppo ); ?>-nome"><?php echo esc_html( $filtri[ $filtro ]['nome'] ); ?></span>
				<?php // La riga sotto il nome: la aggiorna js/archivio.js (data-aggiorna), che ne copia solo il contenuto ?>
				<span class="filtro-gruppo-sotto" id="<?php echo esc_attr( $gruppo ); ?>-scelti" data-aggiorna><?php if ( $nomi_scelti ) : ?><span class="filtro-gruppo-scelti"><?php echo esc_html( implode( ', ', $nomi_scelti ) ); ?></span><?php else : ?><?php echo esc_html( $contenuto ); ?><?php endif; ?></span>
			</span>
			<?php // "Mostra" e "Chiudi" si vedono soltanto: ai lettori di schermo lo stato lo dice già aria-expanded ?>
			<span class="filtro-gruppo-azione" aria-hidden="true">
				<span class="filtro-gruppo-mostra"><?php esc_html_e( 'Mostra', 'moi' ); ?></span>
				<span class="filtro-gruppo-chiudi"><?php esc_html_e( 'Chiudi', 'moi' ); ?></span>
				<?php // Il cerchio con il segno: + a gruppo chiuso, – aperto (la linea verticale si schiaccia, css/archivio.css punto 7) ?>
				<svg class="filtro-gruppo-segno" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" focusable="false">
					<circle cx="12" cy="12" r="11"/>
					<path d="M7 12H17"/>
					<path class="filtro-gruppo-segno-verticale" d="M12 7V17"/>
				</svg>
			</span>
		</button>
	</h3>

	<div class="collapse<?php echo $aperto ? ' show' : ''; ?>" id="<?php echo esc_attr( $gruppo ); ?>" role="group" aria-labelledby="<?php echo esc_attr( $gruppo ); ?>-nome">
		<ul class="filtro-voci list-unstyled">
			<?php foreach ( $voci as $slug => $nome ) : ?>
				<?php
				$id     = $filtro . '-' . $slug;
				$numero = isset( $conteggi[ $slug ] ) ? $conteggi[ $slug ] : 0;
				?>
				<li>
					<input class="btn-check" type="checkbox" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $filtro ); ?>[]" value="<?php echo esc_attr( $slug ); ?>"<?php checked( in_array( $slug, $scelti, true ) ); ?>>
					<label class="chip" for="<?php echo esc_attr( $id ); ?>">
						<span class="chip-nome"><?php echo esc_html( $nome ); ?></span>
						<span class="chip-numero" id="<?php echo esc_attr( $id ); ?>-numero" data-aggiorna><?php echo esc_html( $numero ); ?></span>
						<?php moi_icona( 'chiudi' ); ?>
					</label>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>

</section>
