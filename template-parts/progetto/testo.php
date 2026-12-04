<?php
/**
 * IL PROGETTO · IL «COME SE»: il testo dell'edizione, di Guido Tattoni e
 * Simone Domenico Liscio. Prima era tutto testo lungo; ora si legge a tre
 * livelli, e ognuno basta a sé (rivelazione progressiva):
 *   1. a colpo d'occhio  la frase scelta, grande, e chi la firma
 *   2. in un minuto      il riassunto e il testo in quattro passi numerati,
 *                        ognuno con un titolo e una frase
 *   3. per chi vuole     una pila di card: quattro schede in alto e un
 *                        passo alla volta sotto, con il suo pezzo di testo,
 *                        i minuti e "Continua" / "Indietro" (schede ARIA,
 *                        frecce della tastiera). Senza JS si vede tutto.
 *
 * Riceve da page-templates/template-progetto.php:
 *   citazione   la frase scelta dal testo
 *   autori      chi lo firma, con il ruolo
 *   riassunto   due righe su che cosa dice
 *
 * I quattro passi riassumono il testo senza aggiungere niente: sono scritti
 * qui, in italiano e in inglese.
 *
 * CSS: css/progetto.css, punto 7 "Il come se"
 */

defined( 'ABSPATH' ) || exit;

$citazione = isset( $args['citazione'] ) ? $args['citazione'] : '';
$autori    = isset( $args['autori'] ) ? $args['autori'] : '';
$riassunto = isset( $args['riassunto'] ) ? $args['riassunto'] : '';

// Quanto ci vuole a leggere il testo completo: circa 200 parole al minuto
$parole = count( preg_split( '/\s+/u', trim( wp_strip_all_tags( get_the_content() ) ), -1, PREG_SPLIT_NO_EMPTY ) );
$minuti = max( 1, (int) round( $parole / 200 ) );

// I testi fissi e i quattro passi, in italiano...
$scritte = array(
	'passi'  => 'Il testo in quattro passi',
	'apri'   => 'Leggi il testo completo',
	'minuti' => '%d min di lettura',
	'chiudi' => 'Chiudi il testo',
	'leggi'  => 'Leggi · %d min',
	'passo'  => 'Passo %1$d di %2$d · %3$d min di lettura',
	'breve'  => 'In breve',
	'indietro' => 'Indietro',
	'avanti' => 'Continua: %s',
	'fine'   => 'Chiudi il passo',
);
$passi = array(
	array( 'Partire dalla percezione', 'I workshop tornano a chiedersi come percepiamo: è il punto di partenza per sperimentare tra i linguaggi.' ),
	array( 'Che cos’è la fantasia?', 'Husserl la studia a Gottinga nel 1904–1905: le idee di fantasia che ci portiamo dietro, dice, sono vaghe e ambigue.' ),
	array( 'Il teatro del «come se»', 'Lo spettatore sa che in scena le azioni non sono reali, eppure le segue: nessuno, in platea, può cambiare la sorte di Amleto.' ),
	array( 'Dalla scena all’Accademia', 'Vale per il design, il cinema, le nuove tecnologie: la fantasia diventa un dispositivo che genera progetti.' ),
);

// ...e in inglese, sul sito inglese
if ( function_exists( 'moi_lingua_dei_testi' ) && 'en' === moi_lingua_dei_testi() ) {
	$scritte = array(
		'passi'  => 'The text in four steps',
		'apri'   => 'Read the full text',
		'minuti' => '%d min read',
		'chiudi' => 'Close the text',
		'leggi'  => 'Read · %d min',
		'passo'  => 'Step %1$d of %2$d · %3$d min read',
		'breve'  => 'In short',
		'indietro' => 'Back',
		'avanti' => 'Next: %s',
		'fine'   => 'Close this step',
	);
	$passi = array(
		array( 'Start from perception', 'The workshops go back to how we perceive: it is the starting point for experimenting across languages.' ),
		array( 'What is fantasy?', 'Husserl studied it in Göttingen in 1904–1905: the everyday ideas of fantasy we carry around, he says, are vague and ambiguous.' ),
		array( 'The theatre of “as if”', 'The audience knows the actions on stage are not real, yet follows them: nobody in the stalls can change Hamlet’s fate.' ),
		array( 'From the stage to the Academy', 'The same holds for design, cinema and new technologies: fantasy becomes a device that generates projects.' ),
	);
}

// Il testo completo diviso nei quattro passi: ogni passo apre solo il suo
// pezzo (paragrafi 1-2, 3-6, 7-10, 11-12; il 13 è la firma, già in alto).
// Le fonti tra parentesi (con un anno) diventano piccole, per non spezzare
// la lettura; i paragrafi che iniziano con le virgolette sono citazioni.
// Se il testo cambia e i paragrafi sono meno di 12, resta il testo intero.
preg_match_all( '#<p\b[^>]*>.*?</p>#s', apply_filters( 'the_content', get_the_content() ), $trovati );
$paragrafi = array_values( array_filter( $trovati[0], function ( $p ) { return '' !== trim( wp_strip_all_tags( $p ) ); } ) );
$pezzi     = array();
if ( count( $paragrafi ) >= 12 ) {
	foreach ( array( array( 0, 2 ), array( 2, 4 ), array( 6, 4 ), array( 10, 2 ) ) as $quali ) {
		$pezzo = array_slice( $paragrafi, $quali[0], $quali[1] );
		// Le fonti tra parentesi con un anno, anche con una parentesi dentro: (Rozzoni, ... (2017) ...)
		$pezzo = preg_replace( '#\((?=[^)]*\d{4})[^()]*(?:\([^()]*\)[^()]*)*\)#u', '<span class="comese-fonte">$0</span>', $pezzo );
		$pezzo = preg_replace( '#^<p( class="([^"]*)")?>(\s*(?:[“"«]|&\#8220;|&laquo;))#u', '<p class="$2 comese-citazione-breve">$3', $pezzo );
		// Le parole citate tra virgolette in grassetto: sono gli appigli per l'occhio
		$pezzo = preg_replace( '#(“|&\#8220;)(.+?)(”|&\#8221;)#u', '<strong class="comese-detto">$1$2$3</strong>', $pezzo );
		// Il primo paragrafo del passo è l'attacco: un po' più grande, peso medio
		$pezzo[0] = preg_replace( '#^<p( class="([^"]*)")?>#u', '<p class="$2 comese-attacco">', $pezzo[0] );
		$pezzi[] = array(
			'html'   => implode( "\n", $pezzo ),
			'minuti' => max( 1, (int) round( count( preg_split( '/\s+/u', trim( wp_strip_all_tags( implode( ' ', $pezzo ) ) ), -1, PREG_SPLIT_NO_EMPTY ) ) / 200 ) ),
		);
	}
}
?>
<section class="progetto-sezione progetto-testo progetto-comese" id="testo" aria-labelledby="testo-titolo">
	<div class="comese-griglia">

		<?php // 1. A colpo d'occhio: titolo, frase scelta, chi firma. Sul desktop resta ferma a sinistra mentre si legge ?>
		<div class="comese-lato">
			<div class="progetto-intestazione">
				<p class="progetto-occhiello"><?php echo esc_html( moi_testo( 'progetto', 'testo_occhiello' ) ); ?></p>
				<h2 class="progetto-titolo" id="testo-titolo"><?php echo esc_html( moi_testo( 'progetto', 'testo_titolo' ) ); ?></h2>
			</div>

			<?php if ( $citazione ) : ?>
				<blockquote class="progetto-citazione">
					<p>«<?php echo esc_html( trim( $citazione, '«»"“” ' ) ); ?>»</p>
				</blockquote>
			<?php endif; ?>

			<?php if ( $autori ) : ?>
				<p class="progetto-autori"><?php echo esc_html( $autori ); ?></p>
			<?php endif; ?>
		</div>

		<div class="comese-corpo">
			<?php // 2. In un minuto: il riassunto e i quattro passi ?>
			<?php if ( $riassunto ) : ?>
				<p class="progetto-riassunto"><?php echo esc_html( $riassunto ); ?></p>
			<?php endif; ?>

			<h3 class="comese-passi-titolo visually-hidden" id="comese-passi-titolo"><?php echo esc_html( $scritte['passi'] ); ?></h3>
			<?php if ( $pezzi ) : ?>
				<?php
				// La pila di card: le quattro schede in alto, un passo alla volta sotto.
				// Senza JavaScript si vedono tutti i passi, uno dopo l'altro.
				$totale = count( $passi );
				?>
				<div class="comese-pila" data-comese-pila>
					<div class="comese-schede" role="tablist" aria-labelledby="comese-passi-titolo">
						<?php foreach ( $passi as $numero => $passo ) : ?>
							<button class="comese-scheda" type="button" role="tab" id="scheda-<?php echo esc_attr( $numero + 1 ); ?>" aria-controls="passo-<?php echo esc_attr( $numero + 1 ); ?>" aria-selected="<?php echo 0 === $numero ? 'true' : 'false'; ?>" tabindex="<?php echo 0 === $numero ? '0' : '-1'; ?>">
								<span class="comese-numero" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $numero + 1 ) ); ?></span>
								<span class="comese-scheda-titolo"><?php echo esc_html( $passo[0] ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>

					<?php foreach ( $passi as $numero => $passo ) : ?>
						<section class="comese-pannello" id="passo-<?php echo esc_attr( $numero + 1 ); ?>" role="tabpanel" aria-labelledby="scheda-<?php echo esc_attr( $numero + 1 ); ?>">
							<p class="comese-pannello-conteggio"><?php echo esc_html( sprintf( $scritte['passo'], $numero + 1, $totale, $pezzi[ $numero ]['minuti'] ) ); ?></p>
							<h4 class="comese-pannello-titolo" tabindex="-1"><?php echo esc_html( $passo[0] ); ?></h4>
							<p class="comese-pannello-breve"><strong><?php echo esc_html( $scritte['breve'] ); ?></strong> <?php echo esc_html( $passo[1] ); ?></p>
							<div class="comese-pannello-testo">
								<?php echo wp_kses_post( $pezzi[ $numero ]['html'] ); ?>
							</div>
							<div class="comese-pannello-azioni">
								<?php if ( $numero > 0 ) : ?>
									<button class="bottone bottone-vuoto comese-vai comese-indietro" type="button" data-vai="<?php echo esc_attr( $numero ); ?>">← <?php echo esc_html( $scritte['indietro'] ); ?></button>
								<?php endif; ?>
								<?php if ( isset( $passi[ $numero + 1 ] ) ) : ?>
									<button class="bottone bottone-vuoto comese-vai comese-avanti" type="button" data-vai="<?php echo esc_attr( $numero + 2 ); ?>"><?php echo esc_html( sprintf( $scritte['avanti'], $passi[ $numero + 1 ][0] ) ); ?> →</button>
								<?php endif; ?>
							</div>
						</section>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<ol class="comese-passi">
					<?php foreach ( $passi as $numero => $passo ) : ?>
						<li class="comese-passo">
							<span class="comese-numero" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $numero + 1 ) ); ?></span>
							<p class="comese-passo-titolo"><?php echo esc_html( $passo[0] ); ?></p>
							<p class="comese-passo-testo"><?php echo esc_html( $passo[1] ); ?></p>
						</li>
					<?php endforeach; ?>
				</ol>
			<?php endif; ?>

			<?php // 3. Per chi vuole: il testo completo, con i minuti sul bottone (si sa prima quanto costa aprirlo) ?>
			<?php if ( ! $pezzi && get_the_content() ) : ?>
				<details class="progetto-completo comese-completo">
					<summary class="bottone bottone-vuoto progetto-esplora">
						<span class="progetto-completo-apri"><?php echo esc_html( $scritte['apri'] ); ?> <span class="comese-minuti">· <?php echo esc_html( sprintf( $scritte['minuti'], $minuti ) ); ?></span></span>
						<span class="progetto-completo-chiudi"><?php echo esc_html( $scritte['chiudi'] ); ?></span>
					</summary>
					<div class="progetto-completo-testo">
						<?php the_content(); ?>
						<button class="bottone bottone-vuoto comese-chiudi" type="button"><?php echo esc_html( $scritte['chiudi'] ); ?></button>
					</div>
				</details>
			<?php endif; ?>
		</div>

	</div>
</section>

<?php // "Chiudi il testo" in fondo: chiude e riporta al bottone, con il focus lì (chi usa la tastiera riparte da dove era) ?>
<script>
( function () {
	// Movimento ridotto? Allora niente scorrimento morbido
	function fermo() {
		return window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches || document.documentElement.classList.contains( 'movimento-fermo' );
	}

	// "Chiudi il testo" (solo se il testo non si è potuto dividere)
	document.querySelectorAll( '.comese-chiudi' ).forEach( function ( bottone ) {
		bottone.addEventListener( 'click', function () {
			var dettagli = bottone.closest( 'details' );
			var titolo = dettagli.querySelector( 'summary' );
			dettagli.open = false;
			titolo.scrollIntoView( { block: 'center', behavior: fermo() ? 'auto' : 'smooth' } );
			titolo.focus( { preventScroll: true } );
		} );
	} );

	// LA PILA DI CARD: schede accessibili (role tab). Si vede un passo alla
	// volta; le frecce della tastiera passano da una scheda all'altra,
	// "Continua" e "Indietro" cambiano passo e portano il focus sul titolo
	document.querySelectorAll( '[data-comese-pila]' ).forEach( function ( pila ) {
		var schede = Array.prototype.slice.call( pila.querySelectorAll( '[role="tab"]' ) );
		var pannelli = Array.prototype.slice.call( pila.querySelectorAll( '[role="tabpanel"]' ) );
		pila.classList.add( 'comese-pila-pronta' );

		function mostra( indice, dove ) {
			schede.forEach( function ( scheda, i ) {
				var attiva = i === indice;
				scheda.setAttribute( 'aria-selected', attiva ? 'true' : 'false' );
				scheda.tabIndex = attiva ? 0 : -1;
				pannelli[ i ].hidden = ! attiva;
			} );
			pila.style.setProperty( '--comese-avanzamento', ( ( indice + 1 ) / schede.length * 100 ) + '%' );
			if ( 'scheda' === dove ) {
				schede[ indice ].focus();
			} else if ( 'titolo' === dove ) {
				var titolo = pannelli[ indice ].querySelector( '.comese-pannello-titolo' );
				if ( pila.getBoundingClientRect().top < 0 ) {
					pila.scrollIntoView( { block: 'start', behavior: fermo() ? 'auto' : 'smooth' } );
				}
				titolo.focus( { preventScroll: true } );
			}
		}

		schede.forEach( function ( scheda, i ) {
			scheda.addEventListener( 'click', function () {
				mostra( i );
			} );
			scheda.addEventListener( 'keydown', function ( evento ) {
				var vai = { ArrowRight: i + 1, ArrowDown: i + 1, ArrowLeft: i - 1, ArrowUp: i - 1, Home: 0, End: schede.length - 1 }[ evento.key ];
				if ( undefined === vai ) {
					return;
				}
				evento.preventDefault();
				mostra( ( vai + schede.length ) % schede.length, 'scheda' );
			} );
		} );

		pila.querySelectorAll( '.comese-vai' ).forEach( function ( bottone ) {
			bottone.addEventListener( 'click', function () {
				mostra( parseInt( bottone.dataset.vai, 10 ) - 1, 'titolo' );
			} );
		} );

		mostra( 0 );
	} );
}() );
</script>
