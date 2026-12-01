<?php
/**
 * CARD WORKSHOP: un racconto in breve, con link alla sua pagina.
 * È la stessa card della Home (page-templates/template-home.php, "Ultimi racconti"):
 * copertina, sotto il titolo SOLO i docenti (separati da virgola, una riga con i puntini),
 * a destra il simbolo del tema. Tutta la card è un solo link.
 * Si usa dentro il Loop: archive-workshop.php, search.php, single-workshop.php, loop-workshop.php.
 * CSS: le classi card-racconto-... stanno in css/custom.css, sezione HOME;
 * la virgola tra i docenti sta nella sezione COPPIA 4.
 */

// I 10 temi nell'ordine ufficiale (setup/workshop-ufficiali.json, uguale alla Home):
// la posizione nell'elenco dà il numero del simbolo, img/tema-01.svg ... img/tema-10.svg
$ordine_temi = array(
	'mondi-possibili',
	'identita-in-movimento',
	'la-materia-cambia-forma',
	'oltre-limmagine',
	'storie-da-inventare',
	'corpi-suoni-spazi',
	'nuove-nature',
	'futuri-artificiali',
	'progettare-limpossibile',
	'cambiare-prospettiva',
);

$copertina = get_field( 'copertina' );

// Il tema del racconto (uno dei 10): serve per il simbolo e per il nome letto dai lettori di schermo
$temi_racconto = get_the_terms( get_the_ID(), 'tema' );
$slug_tema     = ( $temi_racconto && ! is_wp_error( $temi_racconto ) ) ? $temi_racconto[0]->slug : '';
$posizione     = array_search( $slug_tema, $ordine_temi, true );
$simbolo       = '';
if ( false !== $posizione ) {
	$simbolo = get_stylesheet_directory_uri() . '/img/tema-' . sprintf( '%02d', $posizione + 1 );
}
?>
<a class="card-racconto d-flex flex-column h-100" href="<?php the_permalink(); ?>">

	<?php // Copertina: WordPress sceglie la misura giusta per lo schermo (srcset); alt vuoto, il titolo è scritto sotto ?>
	<div class="card-racconto-immagine">
		<?php if ( $copertina ) : ?>
			<?php echo wp_get_attachment_image( $copertina['ID'], 'card', false, array( 'class' => 'w-100 h-100', 'sizes' => '(min-width: 1200px) 400px, (min-width: 768px) 50vw, 100vw', 'alt' => '', 'loading' => 'lazy' ) ); ?>
		<?php endif; ?>
	</div>

	<?php // Barra in basso: titolo e docenti a sinistra, simbolo del tema a destra ?>
	<div class="card-racconto-barra d-flex align-items-center">
		<div class="card-racconto-testi flex-grow-1">
			<h3 class="card-racconto-titolo"><?php the_title(); ?></h3>
			<?php // Il tema si vede dal simbolo; chi usa il lettore di schermo lo sente scritto ?>
			<?php if ( $slug_tema ) : ?>
				<span class="visually-hidden"><?php echo esc_html( sprintf( __( 'Tema: %s', 'moi' ), $temi_racconto[0]->name ) ); ?></span>
			<?php endif; ?>
			<?php // Solo i docenti: un giro del ripetitore per ogni nome (la virgola la mette custom.css) ?>
			<?php if ( have_rows( 'docenti' ) ) : ?>
				<p class="card-racconto-docenti"><?php while ( have_rows( 'docenti' ) ) : the_row(); ?><span class="card-docente-nome"><?php the_sub_field( 'nome' ); ?></span><?php endwhile; ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $simbolo ) : ?>
			<?php // Il simbolo del tema (solo decorazione): a riposo e premuto, si scambiano in custom.css ?>
			<img class="card-racconto-simbolo simbolo-riposo flex-shrink-0"
				src="<?php echo esc_url( $simbolo . '.svg' ); ?>"
				alt="" width="96" height="96" loading="lazy">
			<img class="card-racconto-simbolo simbolo-premuto flex-shrink-0"
				src="<?php echo esc_url( $simbolo . '-premuto.svg' ); ?>"
				alt="" width="96" height="96" fetchpriority="low">
		<?php endif; ?>
	</div>

</a>
