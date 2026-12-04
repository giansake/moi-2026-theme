<?php
/**
 * IL PROGETTO · IL «COME SE»: il testo dell'edizione, di Guido Tattoni e
 * Simone Domenico Liscio. Prima era tutto testo lungo; ora si legge a tre
 * livelli, e ognuno basta a sé (rivelazione progressiva):
 *   1. a colpo d'occhio  la frase scelta, grande, e chi la firma
 *   2. in un minuto      il riassunto e il testo in quattro passi numerati,
 *                        ognuno con un titolo e una frase
 *   3. per chi vuole     ogni passo è una card che si apre e contiene il
 *                        suo pezzo di testo, con i minuti; in fondo
 *                        "Continua" porta al passo successivo
 * Il <details> funziona senza JavaScript e Cmd+F trova il testo anche chiuso.
 * Il JS in fondo fa una cosa sola: "Chiudi il testo" in fondo al testo lo
 * chiude e riporta al bottone, così non ci si perde nella pagina.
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

			<h3 class="comese-passi-titolo"><?php echo esc_html( $scritte['passi'] ); ?></h3>
			<ol class="comese-passi<?php echo $pezzi ? ' comese-passi-apribili' : ''; ?>">
				<?php foreach ( $passi as $numero => $passo ) : ?>
					<li class="comese-passo">
						<?php if ( $pezzi ) : ?>
							<?php // Ogni passo è una card che si apre: si legge un pezzo alla volta, e in fondo si passa al successivo ?>
							<details class="comese-apri" id="passo-<?php echo esc_attr( $numero + 1 ); ?>">
								<summary class="comese-apri-testa">
									<span class="comese-numero" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $numero + 1 ) ); ?></span>
									<span class="comese-passo-titolo"><?php echo esc_html( $passo[0] ); ?></span>
									<span class="comese-passo-testo"><?php echo esc_html( $passo[1] ); ?></span>
									<span class="comese-leggi"><?php echo esc_html( sprintf( $scritte['leggi'], $pezzi[ $numero ]['minuti'] ) ); ?></span>
								</summary>
								<div class="comese-apri-corpo">
									<?php echo wp_kses_post( $pezzi[ $numero ]['html'] ); ?>
									<?php if ( isset( $passi[ $numero + 1 ] ) ) : ?>
										<button class="bottone bottone-vuoto comese-avanti" type="button" data-passo="<?php echo esc_attr( $numero + 2 ); ?>"><?php echo esc_html( sprintf( $scritte['avanti'], $passi[ $numero + 1 ][0] ) ); ?></button>
									<?php else : ?>
										<button class="bottone bottone-vuoto comese-avanti" type="button"><?php echo esc_html( $scritte['fine'] ); ?></button>
									<?php endif; ?>
								</div>
							</details>
						<?php else : ?>
							<span class="comese-numero" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $numero + 1 ) ); ?></span>
							<p class="comese-passo-titolo"><?php echo esc_html( $passo[0] ); ?></p>
							<p class="comese-passo-testo"><?php echo esc_html( $passo[1] ); ?></p>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>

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
	// Porta un titolo al centro dello schermo e gli dà il focus
	function vai( titolo ) {
		titolo.scrollIntoView( { block: 'center', behavior: fermo() ? 'auto' : 'smooth' } );
		titolo.focus( { preventScroll: true } );
	}
	// "Chiudi il testo" (testo intero, se non è diviso)
	document.querySelectorAll( '.comese-chiudi' ).forEach( function ( bottone ) {
		bottone.addEventListener( 'click', function () {
			var dettagli = bottone.closest( 'details' );
			dettagli.open = false;
			vai( dettagli.querySelector( 'summary' ) );
		} );
	} );
	// "Continua": chiude il passo letto e apre il successivo; l'ultimo chiude e basta
	document.querySelectorAll( '.comese-avanti' ).forEach( function ( bottone ) {
		bottone.addEventListener( 'click', function () {
			var questo = bottone.closest( 'details' );
			var dopo = bottone.dataset.passo ? document.getElementById( 'passo-' + bottone.dataset.passo ) : null;
			questo.open = false;
			if ( dopo ) {
				dopo.open = true;
				vai( dopo.querySelector( 'summary' ) );
			} else {
				vai( questo.querySelector( 'summary' ) );
			}
		} );
	} );
}() );
</script>
