<?php
/**
 * PAGINA DI UN TEMA · APERTURA: la prima cosa che si vede.
 *
 * A sinistra, dall'alto in basso:
 *   l'occhiello   il simbolo del tema e "Tema 07 · 4 workshop"
 *   il titolo     il nome del tema, maiuscolo, grande come i titoli delle altre pagine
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
		__( 'Dieci temi', 'moi' ),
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

/*
 * IL CAMPO DEI TEMI (solo nella pagina "Temi"): come il campo della
 * Redazione (template-parts/componenti/campo-moduli.php), ma fatto su misura
 * con i 10 simboli dei temi. Si addensa verso l'angolo in alto a destra e,
 * più debole, in basso a sinistra; lontano diventa polvere di quadratini.
 * Vicino all'angolo i moduli grandi sono i dieci temi, in ordine.
 * Movimento (css/tema.css, "Campo dei temi"): entrano a onda dall'angolo,
 * poi in loop i temi respirano, qualcuno gira di un quarto e la polvere
 * si accende e si spegne piano, come le luci di un albero.
 * Con "Ferma movimento" è tutto fermo. È una decorazione (aria-hidden).
 */
if ( ! function_exists( 'moi_campo_dei_temi' ) ) {
	function moi_campo_dei_temi( $seme ) {
		$caso = function () use ( &$seme ) {
			$seme = ( $seme * 1103515245 + 12345 ) % 2147483648;
			return $seme / 2147483648;
		};

		// I 10 simboli dei temi, dai file del tema (img/temi/), con i loro colori
		$simboli = '';
		for ( $n = 1; $n <= 10; $n++ ) {
			$file = get_stylesheet_directory() . '/img/temi/tema-' . sprintf( '%02d', $n ) . '.svg';
			$svg  = file_exists( $file ) ? file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			if ( preg_match( '/viewBox="([^"]+)"[^>]*>(.*)<\/svg>/s', $svg, $pezzi ) ) {
				$simboli .= '<symbol id="campo-tema-' . $n . '" viewBox="' . esc_attr( $pezzi[1] ) . '">' . $pezzi[2] . '</symbol>';
			}
		}
		if ( ! $simboli ) {
			return;
		}

		$polvere = array( '#e42d27', '#f15f65', '#f38023', '#1ebaab', '#f182b3', '#fab516', '#c63f5d' );

		// 28 x 12 caselle da 24px (7:3): largo, per riempire la metà destra
		$colonne   = 28;
		$righe     = 12;
		$passo     = 24;
		$fuochi    = array( array( $colonne - 1, 0, 0.95 ), array( 2, $righe - 1, 0.6 ) ); // due fuochi in diagonale: pieno in alto a destra, eco in basso a sinistra, respiro al centro
		$diagonale = sqrt( 18 * 18 + $righe * $righe ); // il raggio dei fuochi resta quello del campo 18 x 12: al centro resta vuoto
		$tema      = 0;
		$voci      = '';

		for ( $riga = 0; $riga < $righe; $riga++ ) {
			for ( $colonna = 0; $colonna < $colonne; $colonna++ ) {
				$t = 1;
				foreach ( $fuochi as $fuoco ) {
					$t = min( $t, sqrt( pow( $colonna - $fuoco[0], 2 ) + pow( $riga - $fuoco[1], 2 ) ) / ( $diagonale * 0.78 * $fuoco[2] ) );
				}
				if ( $caso() > 1.05 - $t * 0.75 ) {
					continue;
				}
				$forza   = 1 - $t + ( $caso() - 0.5 ) * 0.25;
				$ritardo = (int) ( $t * 1100 + $caso() * 160 );
				$respiro = round( 3 + $caso() * 3, 2 );
				$quando  = round( $caso() * 4, 2 );

				if ( $forza > 0.4 ) {
					// Un tema: grande vicino all'angolo, poi più piccolo
					$quota = $forza > 0.72 ? 1 : 0.66;
					$lato  = round( ( $passo - 2 ) * $quota, 1 );
					$n     = ( $tema++ % 10 ) + 1;
					$gira  = $quota >= 1 && $caso() < 0.25;
					$voci .= sprintf(
						'<use href="#campo-tema-%d" class="campo-modulo campo-tema-modulo%s" x="%s" y="%s" width="%s" height="%s" style="--d:%dms;--respiro:%ss;--quando:%ss%s"/>',
						$n,
						$gira ? ' campo-modulo-gira' : '',
						$colonna * $passo + ( $passo - $lato ) / 2,
						$riga * $passo + ( $passo - $lato ) / 2,
						$lato,
						$lato,
						$ritardo,
						$respiro,
						$quando,
						$gira ? ';--pausa:' . ( 5 + ( $tema % 4 ) * 2.5 ) . 's' : ''
					);
				} else {
					// La polvere: un quadratino che si accende e si spegne
					$lato  = $forza > 0.25 ? 8 : 4;
					$voci .= sprintf(
						'<rect class="campo-modulo campo-modulo-polvere campo-tema-luce" x="%s" y="%s" width="%d" height="%d" fill="%s" style="--d:%dms;--respiro:%ss;--quando:%ss"/>',
						$colonna * $passo + ( $passo - $lato ) / 2,
						$riga * $passo + ( $passo - $lato ) / 2,
						$lato,
						$lato,
						$polvere[ (int) floor( $caso() * count( $polvere ) ) ],
						$ritardo,
						$respiro,
						$quando
					);
				}
			}
		}

		echo '<div class="tema-campo tema-campo-temi" aria-hidden="true">';
		echo '<svg class="campo-moduli" viewBox="0 0 ' . (int) ( $colonne * $passo ) . ' ' . (int) ( $righe * $passo ) . '" preserveAspectRatio="xMaxYMin meet" focusable="false" xmlns="http://www.w3.org/2000/svg">';
		echo '<defs>' . $simboli . '</defs>' . $voci; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tracciati SVG del tema e numeri
		echo '</svg></div>';
	}
}
?>
<header class="tema-apertura">
	<div class="tema-contenitore tema-apertura-dentro">

		<div class="tema-apertura-testi">
			<?php // L'occhiello: il simbolo del tema (24px, come negli articoli) e "Tema 01 · 6 workshop" ?>
			<p class="tema-occhiello">
				<?php
				if ( $tema ) {
					get_template_part(
						'template-parts/componenti/simbolo-tema',
						null,
						array(
							'numero' => $numero,
							'misura' => 'minimo',
						)
					);
				}
				?>
				<span><?php echo esc_html( implode( ' · ', $occhiello ) ); ?></span>
			</p>

			<h1 class="tema-titolo"><?php the_title(); ?></h1>

			<?php // Il testo sul tema: quello scritto nell'editor della pagina ?>
			<?php if ( get_the_content() ) : ?>
				<div class="tema-testo">
					<?php the_content(); ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( ! $tema ) : ?>
			<?php moi_campo_dei_temi( 7 ); ?>
		<?php else : ?>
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
		<?php endif; ?>

	</div>
</header>
