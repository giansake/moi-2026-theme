<?php
/**
 * ELENCO DEI RACCONTI · UN GRUPPO DI FILTRI: il titolo (Area, Giorno,
 * Docente, Tema) e sotto le sue voci, come "chip" da spuntare.
 *
 * Si usa così:
 *
 *   get_template_part( 'template-parts/archivio/filtro-gruppo', null, array( 'filtro' => 'aree' ) );
 *
 *   filtro   'aree', 'giorni', 'docenti' oppure 'temi' (inc/archivio.php, moi_filtri)
 *
 * Il titolo è un bottone che apre e chiude il gruppo ("collapse" di
 * Bootstrap). All'inizio sono aperti Area e Giorno, come nel design.
 * Quando un gruppo è chiuso, accanto al titolo si leggono le voci scelte:
 * "Giorno · 1 dic".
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
$aperto   = in_array( $filtro, array( 'aree', 'giorni' ), true );
$gruppo   = 'filtro-' . $filtro;

// Come si leggono le voci scelte: "1 dic, 2 dic"
$nomi_scelti = array();
foreach ( $scelti as $slug ) {
	if ( isset( $voci[ $slug ] ) ) {
		$nomi_scelti[] = $voci[ $slug ];
	}
}
?>
<section class="filtro-gruppo">

	<h3 class="filtro-gruppo-testa">
		<button class="filtro-gruppo-bottone<?php echo $aperto ? '' : ' collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo esc_attr( $gruppo ); ?>" aria-expanded="<?php echo $aperto ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $gruppo ); ?>">
			<span class="filtro-gruppo-titolo">
				<span id="<?php echo esc_attr( $gruppo ); ?>-nome"><?php echo esc_html( $filtri[ $filtro ]['nome'] ); ?></span>
				<span class="filtro-gruppo-scelti" id="<?php echo esc_attr( $gruppo ); ?>-scelti" data-aggiorna><?php echo $nomi_scelti ? esc_html( ' · ' . implode( ', ', $nomi_scelti ) ) : ''; ?></span>
			</span>
			<?php // "Comprimi" ed "Espandi" si vedono soltanto: ai lettori di schermo lo stato lo dice già aria-expanded ?>
			<span class="link-azione filtro-gruppo-azione filtro-gruppo-comprimi" aria-hidden="true"><?php esc_html_e( 'Comprimi', 'moi' ); ?> –</span>
			<span class="link-azione filtro-gruppo-azione filtro-gruppo-espandi" aria-hidden="true"><span class="filtro-gruppo-parola"><?php esc_html_e( 'Espandi', 'moi' ); ?> </span>+</span>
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
