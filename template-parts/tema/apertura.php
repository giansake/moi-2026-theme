<?php
/**
 * PAGINA DI UN TEMA · APERTURA: la prima cosa che si vede.
 *
 * A sinistra, dall'alto in basso:
 *   l'occhiello   "Tema 07 · 4 workshop"
 *   il titolo     il nome del tema, enorme e maiuscolo (il titolo della pagina)
 *   il testo      due righe sul tema: il contenuto della pagina, dall'editor
 * A destra (sotto, su telefono e tablet) il campo di moduli: 6 caselle per
 * 4 righe con il simbolo del tema, alcune più piccole, alcune "premute"
 * (gialle). Il disegno del campo è lo stesso per tutti i temi: cambia solo
 * il simbolo. Nella pagina "Temi" ogni casella ha il simbolo di un tema diverso.
 * Le caselle respirano: js/campo.js fa crescere e calare ogni simbolo e,
 * ogni tanto, lo fa passare per un attimo da riposo a premuto
 * (data-campo="tema"). Con "Ferma movimento" il campo resta fermo.
 *
 * Riceve da page-templates/template-tema.php:
 *   tema       il tema della pagina (null nella pagina "Temi")
 *   workshop   i suoi workshop
 *
 * CSS: css/tema.css, punto 2 "Apertura"
 */

defined( 'ABSPATH' ) || exit;

$tema     = isset( $args['tema'] ) ? $args['tema'] : null;
$workshop = isset( $args['workshop'] ) ? $args['workshop'] : array();
$numero   = moi_numero_tema( $tema );

// L'occhiello: "Tema 07 · 4 workshop" (senza workshop solo "Tema 07"),
// oppure, nella pagina "Temi", "MOI 2026 · 10 temi"
if ( $tema ) {
	/* translators: %s: il numero del tema con due cifre, 07 */
	$occhiello = array( sprintf( __( 'Tema %s', 'moi' ), sprintf( '%02d', $numero ) ) );
	if ( $workshop ) {
		/* translators: %d: quanti workshop ha il tema */
		$occhiello[] = sprintf( _n( '%d workshop', '%d workshop', count( $workshop ), 'moi' ), count( $workshop ) );
	}
} else {
	$occhiello = array(
		'MOI 2026',
		/* translators: %d: quanti temi ci sono */
		sprintf( _n( '%d tema', '%d temi', count( moi_temi() ), 'moi' ), count( moi_temi() ) ),
	);
}

/*
 * Il disegno del campo, una riga alla volta, come nel design:
 *   n  il simbolo, grande quanto la casella
 *   s  il simbolo più piccolo, al centro della casella
 *   p  il simbolo "premuto": bordeaux sul fondo giallo
 */
$campo = array(
	array( 'n', 's', 'p', 'n', 'n', 's' ),
	array( 'n', 'p', 'n', 's', 'n', 'n' ),
	array( 'p', 's', 'n', 'n', 'n', 'p' ),
	array( 'n', 'n', 'n', 's', 'p', 'n' ),
);
$casella = 0;
?>
<header class="tema-apertura">
	<div class="tema-contenitore tema-apertura-dentro">

		<div class="tema-apertura-testi">
			<p class="tema-occhiello"><?php echo esc_html( implode( ' · ', $occhiello ) ); ?></p>

			<h1 class="tema-titolo"><?php the_title(); ?></h1>

			<?php // Il testo sul tema: quello scritto nell'editor della pagina ?>
			<?php if ( get_the_content() ) : ?>
				<div class="tema-testo">
					<?php the_content(); ?>
				</div>
			<?php endif; ?>
		</div>

		<?php // Il campo è solo una decorazione: i lettori di schermo lo saltano ?>
		<div class="tema-campo" data-campo="tema" aria-hidden="true">
			<?php foreach ( $campo as $riga ) : ?>
				<?php foreach ( $riga as $tipo ) : ?>
					<?php
					// Nella pagina "Temi" i simboli girano: tema 1, 2, 3... 10, poi di nuovo 1
					$simbolo = $numero ? $numero : ( $casella % 10 ) + 1;
					++$casella;
					?>
					<span class="tema-casella tema-casella-<?php echo esc_attr( $tipo ); ?>">
						<?php
						get_template_part(
							'template-parts/componenti/simbolo-tema',
							null,
							array(
								'numero'  => $simbolo,
								'misura'  => 'campo',
								'premuto' => 'p' === $tipo,
							)
						);
						?>
					</span>
				<?php endforeach; ?>
			<?php endforeach; ?>
		</div>

	</div>
</header>
