<?php
/**
 * ARTICOLO · APERTURA: la prima cosa che si vede nella pagina di un workshop.
 *
 * Dall'alto in basso:
 *   la fascia       i moduli del poster, con il simbolo del tema che domina
 *   l'occhiello     il simbolo, il nome del tema (un link alla pagina del
 *                   tema) e il codice: "Storie da inventare · ITA-28"
 *   il titolo       il nome del workshop
 *   il sottotitolo  il campo "sottotitolo", se c'è
 *   i metadati      docenti, area, date
 *   la firma        "Testo di Greta Carrera", se il racconto è firmato (moi_autore)
 *
 * Tutto dipende dal tema del workshop (tassonomia "tipo"): il suo numero dice
 * quale fascia usare (img/pattern/apertura-04.svg) e quale simbolo.
 * Il colore del filetto lo mette la classe "tema-04" su <main>
 * (single-workshop.php).
 *
 * I moduli della fascia respirano: js/campo.js legge lo stesso SVG e lo
 * ridisegna su una tela, con ogni modulo che cresce e cala
 * (data-campo="apertura"). Con "Ferma movimento" resta l'immagine ferma.
 *
 * Si usa dentro il Loop. CSS: css/articolo.css, punto 2 "Apertura"
 */

defined( 'ABSPATH' ) || exit;

$tema   = moi_tema();
$numero = moi_numero_tema( $tema );

// La fascia del tema. Se il workshop non ha un tema, o il file non c'è, si
// usa quella disegnata in Figma, la 05
$fascia = '/img/pattern/apertura-' . sprintf( '%02d', $numero ) . '.svg';
if ( ! file_exists( get_stylesheet_directory() . $fascia ) ) {
	$fascia = '/img/pattern/apertura-05.svg';
}

// L'occhiello: il nome del tema (con il link alla sua pagina) e il codice
// ufficiale, quelli che ci sono. Ogni pezzo è già pronto da stampare
$occhiello = array();
if ( $tema ) {
	$occhiello[] = '<a class="apertura-tema" href="' . esc_url( moi_link_tema( $tema->slug ) ) . '">' . esc_html( moi_nome_termine( $tema ) ) . '</a>';
}
if ( moi_codice() ) {
	$occhiello[] = esc_html( moi_codice() );
}

// I nomi delle aree del workshop: una o due
$aree = array();
foreach ( moi_termini_del_workshop( 'area' ) as $area ) {
	$aree[] = moi_nome_termine( $area );
}
?>
<header class="articolo-apertura">

	<?php // La fascia è solo una decorazione: i lettori di schermo la saltano. Va da un bordo all'altro della finestra, fuori dal contenitore ?>
	<div class="apertura-fascia" data-campo="apertura" aria-hidden="true">
		<img src="<?php echo esc_url( get_stylesheet_directory_uri() . $fascia ); ?>" alt="" width="1296" height="288" decoding="async">
	</div>

	<div class="articolo-contenitore apertura-dentro">

		<div class="apertura-testi">

			<?php if ( $occhiello ) : ?>
				<p class="apertura-occhiello">
					<?php
					get_template_part(
						'template-parts/componenti/simbolo-tema',
						null,
						array(
							'numero' => $numero,
							'misura' => 'minimo',
						)
					);
					?>
					<span><?php echo implode( ' · ', $occhiello ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- i pezzi sono già passati da esc_html ed esc_url ?></span>
				</p>
			<?php endif; ?>

			<h1 class="apertura-titolo"><?php the_title(); ?></h1>

			<?php if ( get_field( 'sottotitolo' ) ) : ?>
				<p class="apertura-sottotitolo"><?php the_field( 'sottotitolo' ); ?></p>
			<?php endif; ?>

			<?php
			/*
			 * I METADATI: chi tiene il workshop, di che cosa si occupa, quando.
			 * Ogni voce comincia con una parola che non si vede ("Docenti:"):
			 * la legge chi usa un lettore di schermo, che altrimenti sentirebbe
			 * tre pezzi di testo senza sapere che cosa sono.
			 */
			?>
			<ul class="apertura-metadati list-unstyled">
				<?php if ( moi_docenti() ) : ?>
					<li><span class="visually-hidden"><?php esc_html_e( 'Docenti', 'moi' ); ?>: </span><?php echo esc_html( implode( ', ', moi_docenti() ) ); ?></li>
				<?php endif; ?>

				<?php if ( $aree ) : ?>
					<li><span class="visually-hidden"><?php esc_html_e( 'Area', 'moi' ); ?>: </span><?php echo esc_html( implode( ', ', $aree ) ); ?></li>
				<?php endif; ?>

				<?php // Le date: dai giorni spuntati in bacheca, oppure dal campo "Date" (moi_date in inc/tag-template.php) ?>
				<?php if ( moi_date() ) : ?>
					<li><span class="visually-hidden"><?php esc_html_e( 'Date', 'moi' ); ?>: </span><?php echo esc_html( moi_date() ); ?></li>
				<?php endif; ?>
			</ul>

			<?php
			/*
			 * LA FIRMA E IL TEMPO: "A cura di Nome Cognome · Lettura 3 min", in una
			 * riga sotto i metadati. Il nome arriva dalla firma del racconto
			 * (moi_autore) o, se manca, dal campo "crediti". I minuti: le parole
			 * del racconto diviso 200 (una persona legge circa 200 parole al minuto).
			 */
			$firma_en    = function_exists( 'pll_current_language' ) && 'en' === pll_current_language();
			// Prima la riga di firma dei crediti di questa copia (è nella sua lingua),
			// poi la firma del racconto (o della copia italiana)
			$firma_righe = preg_split( '/\R/', trim( wp_strip_all_tags( (string) get_field( 'crediti' ) ) ) );
			$firma_nome  = '';
			foreach ( $firma_righe as $firma_riga ) {
				$firma_nome = moi_firma_racconto( '<p>' . $firma_riga . '</p>' );
				if ( '' !== $firma_nome ) {
					break;
				}
			}
			if ( '' === $firma_nome ) {
				$firma_nome = moi_autore();
			}
			$firma_parole = str_word_count( wp_strip_all_tags( (string) get_field( 'descrizione' ) ) );
			$firma_minuti = $firma_parole ? max( 1, (int) ceil( $firma_parole / 200 ) ) : 0;
			?>
			<?php if ( $firma_nome || $firma_minuti ) : ?>
				<p class="apertura-autore">
					<?php if ( $firma_nome ) : ?>
						<?php echo esc_html( $firma_en ? 'Edited by' : 'A cura di' ); ?>
						<span class="apertura-autore-nome"><?php echo esc_html( $firma_nome ); ?></span>
					<?php endif; ?>
					<?php if ( $firma_nome && $firma_minuti ) : ?>
						<span aria-hidden="true"> · </span>
					<?php endif; ?>
					<?php if ( $firma_minuti ) : ?>
						<?php /* translators: %d: minuti di lettura */ printf( esc_html__( 'Lettura %d min', 'moi' ), (int) $firma_minuti ); ?>
					<?php endif; ?>
				</p>
			<?php endif; ?>

		</div>

	</div>
</header>
