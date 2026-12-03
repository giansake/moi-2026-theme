<?php
/**
 * Template Name: MOI Redazione
 * Template Post Type: page
 *
 * COSA FA: la pagina "Redazione", dalle tavole Figma «04 · REDAZIONE» (mobile, tablet,
 * desktop, chiaro e DARK BORDEAUX). Dall'alto:
 *   1. Intestazione bordeaux: occhiello, titolo (H1), frase, campo di moduli decorativo
 *   2. Indice della pagina (sabbia): link alle sezioni
 *   3. I team (sabbia): sei card come la card dei workshop; il clic apre una finestra (<dialog>)
 *      con le persone del team e, se c'è, il link al loro profilo Instagram
 *   4. La redazione al lavoro (bianco): la foto di gruppo 16:9 con didascalia
 *   5. Come lavoriamo (bordeaux): tre passi con composizioni astratte dei moduli
 *   (la sezione Intelligenza artificiale è stata tolta il 2 dicembre 2026)
 *   7. Contatti (sabbia): il testo della pagina e i tre canali social
 * Mobile first: telefono, poi tablet (da 768px), poi desktop (da 1200px).
 * Contenuti dalla bacheca: la foto di gruppo è l'immagine in evidenza della pagina
 * (alt e didascalia dalla libreria media); i contatti sono il testo della pagina (the_content).
 * CSS: css/custom.css, sezione "PAGINE · Redazione e Il progetto".
 */

get_header();

// Cartella del tema: da qui prendiamo le immagini in img/
$cartella_img = get_stylesheet_directory_uri() . '/img';

// I sei team della redazione, nell'ordine di Figma (04 · REDAZIONE): nome, cosa fa, simbolo.
// La chiave dà l'icona del team (img/team-icona-copy.svg ...). Il team Video in Figma si chiama Media.
$team = array(
	'copy'        => array( __( 'Team Copy', 'moi' ), __( 'Le parole dei workshop', 'moi' ), '02' ),
	'social'      => array( __( 'Team Social', 'moi' ), __( 'La settimana, giorno per giorno', 'moi' ), '04' ),
	'video'       => array( __( 'Team Media', 'moi' ), __( 'Gesti e voci in video', 'moi' ), '03' ),
	'motion'      => array( __( 'Team Motion', 'moi' ), __( 'L’identità che si muove', 'moi' ), '01' ),
	'web'         => array( __( 'Team Web', 'moi' ), __( 'Il sito che raccoglie tutto', 'moi' ), '10' ),
	'supervisori' => array( __( 'Team Supervisori', 'moi' ), __( 'Lo sguardo che tiene insieme', 'moi' ), '06' ),
);

// Le persone di ogni team, dal foglio «Nomi e instagram» della redazione: nome e cognome,
// profilo Instagram (vuoto se la persona non l'ha dato). Ordine del foglio.
$persone_team = array(
	'copy'        => array(
		array( 'Greta Carrera', '' ),
		array( 'Elide Alessia Panzeri', '' ),
		array( 'Aurora Soragna', '' ),
		array( 'Elena Modelli', '' ),
		array( 'Asia Scalone', '' ),
		array( 'Olmo Marini', '' ),
		array( 'Emma Cometto', '' ),
		array( 'Michelle Diane Cerin', '' ),
	),
	'social'      => array(
		array( 'Matilde Tornaboni', '' ),
		array( 'Martina Oltolini', '' ),
		array( 'Maria Clara Naranti Alves', '' ),
		array( 'Alice Andreoli', '' ),
		array( 'Elena Farina', '' ),
		array( 'Hiya Bhandari', '' ),
	),
	'video'       => array(
		array( 'Mirea Turillo', '' ),
		array( 'Marta Rizzardi', '' ),
		array( 'Marco Cappai', '' ),
		array( 'Alessandro Somaini', '' ),
		array( 'Arianna Pomi', '' ),
		array( 'Alessia Pilo', 'alessiapiloo' ),
		array( 'Desirée Petté', 'desireedangelis_' ),
		array( 'Sarah Maria Spadone', 'sarahspadonee' ),
	),
	'motion'      => array(
		array( 'Giulia Cozzi', '' ),
		array( 'Lorenzo Maria Soranno', '' ),
		array( 'Isabella Pintucci', '' ),
		array( 'Anna De Noia', '_aikui_' ),
		array( 'Elena Incasa', '' ),
		array( 'Elena Pirri', '' ),
		array( 'Sofia Aleandri', '__.sof.i.a.__' ),
	),
	'web'         => array(
		array( 'Esmeralda Balliu', '' ),
		array( 'Alaa Eddine Chkih', '444.wayaladin._' ),
		array( 'Giada Trezzi', '' ),
		array( 'Giorgia De Salvo', '' ),
		array( 'Loveth Redaelli', 'loveth_redaelli' ),
		array( 'Nicolò Carimati', 'nico.carimati' ),
	),
	'supervisori' => array(
		array( 'Gabriele Ruscelli', '' ),
		array( 'Ada Senelli', 'adonabynite' ),
		array( 'Marco Cassini', 'marco.cassini' ),
		array( 'Giammarco Gaudenzi', 'hapto_studio' ),
		array( 'Gabriele Sassone', '' ),
		array( 'Samantha San Felice', 'astarte448' ),
	),
);

// L'ICONA DI OGNI PERSONA: uno dei 13 moduli dell'identità (i simboli #im0 ... #im12 che l'illustrazione
// dell'intestazione mette già nella pagina) con una coppia di colori del sistema, fondo e segno.
// La scelta viene dal nome (crc32): ogni persona ha sempre la sua icona, a ogni visita;
// due persone non hanno mai la stessa icona (modulo + colori) in tutta la redazione,
// e nello stesso team non hanno mai lo stesso modulo.
$coppie_icone = array(
	array( '#fab516', '#e43a5c' ),
	array( '#f15f65', '#fab516' ),
	array( '#f38023', '#fab516' ),
	array( '#1ebaab', '#f182b3' ),
	array( '#f182b3', '#1ebaab' ),
	array( '#eca3c8', '#e42d27' ),
	array( '#fab516', '#f38023' ),
	array( '#1ebaab', '#fab516' ),
);
$icone_date  = array(); // le combinazioni modulo + colori già date, in tutta la redazione
$icona_persona = function ( $nome, &$usati ) use ( $coppie_icone, &$icone_date ) {
	$codice = crc32( $nome );
	$coppie = count( $coppie_icone );
	// 13 moduli × 8 coppie = 104 icone: si parte dal nome e si va avanti finché la combinazione
	// è libera in tutta la redazione e il modulo è libero nel team
	for ( $passo = 0; $passo < 13 * $coppie; $passo++ ) {
		$numero = ( $codice + $passo * 5 ) % ( 13 * $coppie );
		$modulo = $numero % 13;
		$coppia = intdiv( $numero, 13 );
		if ( ! isset( $icone_date[ $numero ] ) && ( ! in_array( $modulo, $usati, true ) || count( $usati ) >= 13 ) ) {
			break;
		}
	}
	$icone_date[ $numero ] = true;
	$usati[]               = $modulo;
	return array( $modulo, $coppie_icone[ $coppia ] );
};

// L'icona della freccia obliqua (link esterno), la stessa dell'Archivio
$icona_esterna = file_get_contents( get_stylesheet_directory() . '/img/icona-link-esterno.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

// I tre passi del metodo: titolo e frase
$passi = array(
	array( __( 'In aula', 'moi' ), __( 'Entriamo nelle aule mentre il lavoro succede: una prova, un errore, un dettaglio. Prendiamo appunti, foto e domande.', 'moi' ) ),
	array( __( 'Intervista e riprese', 'moi' ), __( 'Chiediamo a chi partecipa che cosa sta cercando. Foto e riprese seguono le mani, i materiali, le idee che cambiano.', 'moi' ) ),
	array( __( 'Revisione e pubblicazione', 'moi' ), __( 'Mettiamo in ordine parole e immagini, controlliamo nomi e crediti. Così il racconto arriva anche a chi non era in aula.', 'moi' ) ),
);
?>

<?php
// id="content": qui arriva il link "Vai al contenuto" di Understrap (tabindex -1 per ricevere il focus).
// <main>: il contenuto principale della pagina, per chi si muove tra le zone con il lettore di schermo
?>
<main class="wrapper template-redazione p-0" id="content" tabindex="-1">

	<?php
	/*
	 * 1. INTESTAZIONE: fondo bordeaux, occhiello, titolo (l'unico H1) e frase di apertura.
	 * Il campo di moduli è solo decorazione: striscia sotto il testo su telefono e tablet,
	 * campo a destra del testo su desktop (da 1200px).
	 */
	?>
	<section class="pagina-intestazione position-relative overflow-hidden" aria-labelledby="redazione-titolo">
		<div class="pagina-intestazione-testi">
			<p class="pagina-intestazione-occhiello"><?php esc_html_e( 'MOI 2026 · Chi racconta', 'moi' ); ?></p>
			<h1 class="pagina-intestazione-titolo" id="redazione-titolo"><?php esc_html_e( 'Redazione', 'moi' ); ?></h1>
			<p class="pagina-intestazione-intro"><?php esc_html_e( 'Mentre ottanta workshop prendono forma, qualcuno ascolta, fotografa e scrive. Siamo la redazione di MOI 2026: studenti e docenti NABA che raccontano la settimana da dentro le aule.', 'moi' ); ?></p>
		</div>
		<?php // L'illustrazione a moduli (solo decorazione, animata): inc/intestazione-moduli.php ?>
		<div class="pagina-intestazione-illustrazione">
			<?php get_template_part( 'inc/intestazione-moduli', null, array( 'variante' => 'campo', 'seme' => 3 ) ); ?>
		</div>
	</section>

	<?php // Le sezioni seguono direttamente l’apertura. ?>

	<?php
	/*
	 * 3. I TEAM: sei card come la card dei workshop (testi a sinistra, modulo 96 × 96 a destra).
	 * Tutta la card è un bottone che apre la finestra del team (<dialog>, js/custom.js «REDAZIONE · Finestre dei team»):
	 * nome del team, cosa fa, le persone con il loro Instagram. Esc, «Chiudi» o il clic fuori la chiudono.
	 * Telefono: una colonna. Tablet: due. Desktop: tre.
	 */
	?>
	<section class="pagina-sezione pagina-sezione-sabbia" id="team" aria-labelledby="team-titolo">
		<h2 class="pagina-titolo" id="team-titolo"><?php esc_html_e( 'I team', 'moi' ); ?></h2>
		<p class="pagina-intro"><?php esc_html_e( 'Sei team, sei modi di guardare la stessa settimana. Apri un team per conoscere le persone che ci lavorano.', 'moi' ); ?></p>

		<ul class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 g-md-4 list-unstyled mb-0">
			<?php foreach ( $team as $chiave => $gruppo ) : ?>
				<li class="col">
					<button class="card-team d-flex align-items-center w-100 text-start" type="button"
						aria-haspopup="dialog" aria-controls="finestra-team-<?php echo esc_attr( $chiave ); ?>">
						<span class="card-team-testi flex-grow-1">
							<span class="card-team-nome d-block"><?php echo esc_html( $gruppo[0] ); ?></span>
							<span class="card-team-descrizione d-block"><?php echo esc_html( $gruppo[1] ); ?></span>
						</span>
						<?php // Il modulo del team: solo decorazione, il nome è scritto accanto ?>
						<img class="card-team-simbolo flex-shrink-0"
							src="<?php echo esc_url( $cartella_img . '/team-icona-' . $chiave . '.svg' ); ?>"
							alt="" width="96" height="96" loading="lazy">
					</button>
				</li>
			<?php endforeach; ?>
		</ul>

		<?php
		/*
		 * LE FINESTRE DEI TEAM: una per team, chiusa finché non si preme la card.
		 * Dall'alto: chi è il team (simbolo, nome, cosa fa), quante persone, poi le persone
		 * come piccole schede (icona a modulo, nome, Instagram sotto il nome).
		 * Niente filetti: a separare bastano lo spazio e le schede (legge di prossimità).
		 */
		?>
		<?php foreach ( $team as $chiave => $gruppo ) : ?>
			<?php
			$persone_qui   = $persone_team[ $chiave ];
			$moduli_usati  = array(); // i moduli già dati in questo team
			?>
			<dialog class="team-finestra team-finestra-<?php echo esc_attr( $chiave ); ?>" id="finestra-team-<?php echo esc_attr( $chiave ); ?>" aria-labelledby="finestra-team-<?php echo esc_attr( $chiave ); ?>-titolo" tabindex="-1">
				<div class="team-finestra-testa d-flex align-items-center">
					<img class="team-finestra-simbolo flex-shrink-0" src="<?php echo esc_url( $cartella_img . '/team-icona-' . $chiave . '.svg' ); ?>" alt="" width="64" height="64">
					<div class="flex-grow-1">
						<h3 class="team-finestra-titolo" id="finestra-team-<?php echo esc_attr( $chiave ); ?>-titolo"><?php echo esc_html( $gruppo[0] ); ?></h3>
						<p class="team-finestra-descrizione mb-0"><?php echo esc_html( $gruppo[1] ); ?></p>
					</div>
					<button class="team-finestra-chiudi d-inline-flex align-items-center justify-content-center flex-shrink-0" type="button" aria-label="<?php esc_attr_e( 'Chiudi', 'moi' ); ?>">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<p class="team-finestra-occhiello">
					<?php
					/* translators: %s: quante persone ci sono nel team */
					echo esc_html( sprintf( _n( '%s persona', '%s persone', count( $persone_qui ), 'moi' ), number_format_i18n( count( $persone_qui ) ) ) );
					?>
				</p>
				<ul class="team-finestra-persone list-unstyled mb-0">
					<?php foreach ( $persone_qui as $indice => $persona ) : ?>
						<?php list( $modulo_persona, $colori_persona ) = $icona_persona( $persona[0], $moduli_usati ); ?>
						<li class="team-finestra-persona d-flex align-items-center" style="--i: <?php echo (int) $indice; ?>;">
							<?php // L'icona della persona: un modulo dell'identità, solo decorazione (il nome è scritto accanto) ?>
							<svg class="team-finestra-icona flex-shrink-0" viewBox="0 0 96 96" aria-hidden="true" focusable="false"
								style="<?php echo esc_attr( '--s:' . $colori_persona[0] . ';--g:' . $colori_persona[1] ); ?>">
								<rect width="96" height="96" fill="<?php echo esc_attr( $colori_persona[0] ); ?>"/>
								<use href="#im<?php echo (int) $modulo_persona; ?>"/>
							</svg>
							<span class="team-finestra-chi d-flex flex-column">
								<span class="team-finestra-nome"><?php echo esc_html( $persona[0] ); ?></span>
								<?php if ( $persona[1] ) : ?>
									<?php // Il profilo Instagram: si apre in un'altra scheda; il nome della persona è nel testo nascosto ?>
									<a class="team-finestra-instagram d-inline-flex align-items-center align-self-start" href="<?php echo esc_url( 'https://www.instagram.com/' . $persona[1] . '/' ); ?>" target="_blank" rel="noopener">
										@<?php echo esc_html( $persona[1] ); ?>
										<span class="visually-hidden">
											<?php
											/* translators: %s: nome della persona */
											echo esc_html( sprintf( __( '(Instagram di %s, si apre in una nuova scheda)', 'moi' ), $persona[0] ) );
											?>
										</span>
										<?php echo $icona_esterna; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG del tema ?>
									</a>
								<?php endif; ?>
							</span>
						</li>
					<?php endforeach; ?>
				</ul>
			</dialog>
		<?php endforeach; ?>
	</section>

	<?php
	/*
	 * 4. LA REDAZIONE AL LAVORO: l'immagine in evidenza della pagina, in 16:9, con alt e didascalia
	 * dalla libreria media. Se manca, chi visita non vede la sezione;
	 * chi può modificare la pagina vede un riquadro che ricorda di aggiungerla.
	 */
	?>
	<?php if ( has_post_thumbnail() || current_user_can( 'edit_post', get_the_ID() ) ) : ?>
		<section class="pagina-sezione" aria-labelledby="foto-titolo">
			<h2 class="pagina-titolo mb-3" id="foto-titolo"><?php esc_html_e( 'La redazione al lavoro', 'moi' ); ?></h2>
			<?php if ( has_post_thumbnail() ) : ?>
				<?php
				$foto_id    = get_post_thumbnail_id();
				$foto_alt   = get_post_meta( $foto_id, '_wp_attachment_image_alt', true );
				$didascalia = wp_get_attachment_caption( $foto_id );
				?>
				<figure class="pagina-foto mb-0">
					<?php
					// Alt dalla libreria media; se è vuoto, una descrizione di riserva
					the_post_thumbnail(
						'full',
						array(
							'class' => 'pagina-foto-immagine d-block w-100',
							'sizes' => '(min-width: 1200px) 1312px, 100vw',
							'alt'   => $foto_alt ? $foto_alt : __( 'La redazione di MOI 2026 al lavoro', 'moi' ),
						)
					);
					?>
					<?php if ( $didascalia ) : ?>
						<figcaption class="pagina-didascalia"><?php echo esc_html( $didascalia ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php else : ?>
				<?php // Promemoria solo per chi modifica: chi visita non lo vede ?>
				<p class="pagina-foto-vuota d-flex flex-column align-items-center justify-content-center mb-0">
					<span class="pagina-foto-vuota-etichetta"><?php esc_html_e( 'Solo per chi modifica', 'moi' ); ?></span>
					<?php esc_html_e( 'Aggiungi la foto di gruppo come immagine in evidenza della pagina, con testo alternativo e didascalia.', 'moi' ); ?>
				</p>
			<?php endif; ?>
		</section>
	<?php endif; ?>

	<?php
	/*
	 * 5. COME LAVORIAMO: fondo bordeaux, tre passi numerati.
	 * Le composizioni dei moduli accompagnano i titoli, senza sostituire le etichette testuali.
	 * Telefono: uno sotto l'altro. Tablet e desktop: tre colonne.
	 */
	?>
	<section class="pagina-sezione pagina-sezione-bordeaux" id="metodo" aria-labelledby="metodo-titolo">
		<h2 class="pagina-titolo" id="metodo-titolo"><?php esc_html_e( 'Come lavoriamo', 'moi' ); ?></h2>
		<p class="pagina-intro"><?php esc_html_e( 'Ogni racconto nasce in aula, da una domanda o da un gesto. Poi diventa scrittura, immagine e revisione, in tre passi.', 'moi' ); ?></p>

		<ol class="row row-cols-1 row-cols-md-3 g-4 list-unstyled mb-0">
			<?php foreach ( $passi as $numero => $passo ) : ?>
				<li class="col">
					<img class="pagina-modulo" src="<?php echo esc_url( $cartella_img . '/passo-icona-' . array( 'aula', 'intervista', 'revisione' )[ $numero ] . '.svg' ); ?>" alt="" width="96" height="96">
					<h3 class="pagina-passo-titolo"><?php echo esc_html( $passo[0] ); ?></h3>
					<p class="pagina-passo-testo"><?php echo esc_html( $passo[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</section>


	<?php
	/*
	 * 6. CONTATTI: il testo della pagina, scritto in bacheca (cambia senza toccare il template),
	 * e i tre canali social di cui parla (Instagram, YouTube, TikTok). Niente email personali.
	 */
	?>
	<section class="pagina-sezione pagina-sezione-sabbia" id="contatti" aria-labelledby="contatti-titolo">
		<h2 class="pagina-titolo mb-3" id="contatti-titolo"><?php esc_html_e( 'Contatti', 'moi' ); ?></h2>
		<div class="pagina-contenuto">
			<?php
			while ( have_posts() ) :
				the_post();
				if ( get_the_content() ) {
					the_content();
				} else {
					// Pagina senza testo: una frase fissa al posto dei contatti
					echo '<p>' . esc_html__( 'Hai visto un errore o conosci un dettaglio che manca? Scrivici: durante la settimana dei workshop aggiorniamo i racconti.', 'moi' ) . '</p>';
				}
			endwhile;
			?>
		</div>
		<?php // I canali di cui parla il testo: gli stessi tre del footer, come bottoni con l'icona ?>
		<ul class="contatti-social list-unstyled d-flex flex-wrap mb-0" aria-label="<?php esc_attr_e( 'Canali social di MOI 2026', 'moi' ); ?>">
			<li><a class="pagina-bottone" href="https://www.instagram.com/matterofidentity/" rel="me noopener"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>Instagram</a></li>
			<li><a class="pagina-bottone" href="https://www.youtube.com/@MatterofIdentity" rel="me noopener"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="2" y="5" width="20" height="14" rx="4"/><path d="m10 9 6 3-6 3Z" fill="currentColor" stroke="none"/></svg>YouTube</a></li>
			<li><a class="pagina-bottone" href="https://www.tiktok.com/@workshop_naba" rel="me noopener"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M14 3v12a5 5 0 1 1-5-5v3a2 2 0 1 0 2 2V3h3c.4 3 2 5 6 5v3c-2.5 0-4.5-1-6-2.5"/></svg>TikTok</a></li>
		</ul>
	</section>

	<?php
	/*
	 * TORNA SU: lo stesso della Home (CSS sezione HOME, JS sezione HOME).
	 * La casella la fa comparire JS dopo uno schermo di scorrimento: senza JavaScript resta nascosta
	 * e per tornare su c'è il link "Torna su" nel footer.
	 */
	?>
	<a class="torna-su" href="#page" aria-label="<?php esc_attr_e( 'Torna all’inizio della pagina', 'moi' ); ?>">
		<?php // La freccia: 8 quadratini come i moduli del poster (--i = ordine per l'animazione) ?>
		<svg width="48" height="48" viewBox="0 0 48 48" fill="currentColor" aria-hidden="true" focusable="false">
			<rect x="21" y="11" width="6" height="6" style="--i:0"/>
			<rect x="15" y="17" width="6" height="6" style="--i:1"/>
			<rect x="27" y="17" width="6" height="6" style="--i:1"/>
			<rect x="21" y="17" width="6" height="6" style="--i:2"/>
			<rect x="9" y="23" width="6" height="6" style="--i:2"/>
			<rect x="33" y="23" width="6" height="6" style="--i:2"/>
			<rect x="21" y="23" width="6" height="6" style="--i:3"/>
			<rect x="21" y="29" width="6" height="6" style="--i:4"/>
		</svg>
	</a>

</main>

<?php
get_footer();
