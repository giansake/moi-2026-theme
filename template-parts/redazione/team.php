<?php
/**
 * REDAZIONE · I TEAM: sei card, una per team, con il nome, che cosa fa e
 * il suo modulo (img/redazione/team-*.svg, disegnati da Loveth).
 * Telefono: una colonna. Tablet: due. Desktop: tre.
 *
 * Cliccando una card si apre la finestra del team, con chi lo segue e le
 * persone che ne fanno parte (template-parts/redazione/team-persone.php).
 * I nomi si scrivono in bacheca, nella pagina "Redazione" italiana: campi
 * "Persone" e "Supervisione" di ogni team (acf-json/group_redazione.json),
 * un nome per riga. La pagina inglese li prende da quella italiana.
 * Un team senza nomi non ha la finestra: allora la card porta alla pagina
 * del team, se c'è (una pagina figlia di "Redazione" con l'indirizzo
 * team-copy, team-social..., in inglese la sua traduzione in Polylang),
 * altrimenti non fa nulla.
 *
 * La card: template-parts/card/team.php
 * CSS: css/redazione.css, punti 1, 2 e 2b
 */

defined( 'ABSPATH' ) || exit;

// I sei team, nell'ordine del Figma: nome e che cosa fa, dai campi della
// pagina (inc/testi.php). La chiave dà il file del modulo e l'indirizzo
// della pagina del team. Il team Video nel Figma si chiama Media: la sua
// pagina resta team-video
$team = array();
foreach ( array( 'copy', 'social', 'video', 'motion', 'web', 'supervisori' ) as $chiave ) {
	$team[ $chiave ] = array(
		moi_testo( 'redazione', 'team_' . $chiave . '_nome' ),
		moi_testo( 'redazione', 'team_' . $chiave . '_descrizione' ),
	);
}

// Le pagine dei team stanno sotto la Redazione italiana
$madre = function_exists( 'pll_default_language' ) ? 'redazione' : get_post_field( 'post_name', get_the_ID() );

// Le persone si leggono dalla pagina italiana (Polylang), anche quando si guarda quella inglese
$pagina_nomi = moi_pagina_italiana( get_the_ID() );

// Un campo "un nome per riga" diventa un elenco di nomi, senza righe vuote
$nomi_del_campo = function ( $campo ) use ( $pagina_nomi ) {
	$testo = function_exists( 'get_field' ) ? (string) get_field( $campo, $pagina_nomi, false ) : '';
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', $testo ) ) ) );
};

// Le persone di ogni team, dal foglio «Nomi e instagram» della redazione:
// nome e cognome, profilo Instagram (vuoto se la persona non l'ha dato).
// Valgono finché i campi della pagina sono vuoti
$persone_team = array(
	'copy'        => array( array( 'Greta Carrera', 'gretaa.carrera' ), array( 'Elide Alessia Panzeri', '' ), array( 'Aurora Soragna', 'aurorasoragna' ), array( 'Elena Modelli', '' ), array( 'Asia Scalone', '' ), array( 'Olmo Marini', 'olmo.nadsat' ), array( 'Emma Cometto', '' ), array( 'Michelle Diane Cerin', 'michi.d.c' ) ),
	'social'      => array( array( 'Matilde Tornaboni', '_matildetornaboni_' ), array( 'Martina Oltolini', '' ), array( 'Maria Clara Naranti Alves', 'mcl_naranti' ), array( 'Alice Andreoli', '' ), array( 'Elena Farina', 'elenaafarinaa' ), array( 'Hiya Bhandari', 'hiyaaa_.07._' ) ),
	'video'       => array( array( 'Mirea Turillo', 'miry_tury_' ), array( 'Marta Rizzardi', 'marta.rizzardi' ), array( 'Marco Cappai', 'marcoocappai' ), array( 'Alessandro Somaini', '' ), array( 'Arianna Pomi', '' ), array( 'Alessia Pilo', 'alessiapiloo' ), array( 'Desirée Petté', 'desireedangelis_' ), array( 'Sarah Maria Spadone', 'sarahspadonee' ) ),
	'motion'      => array( array( 'Giulia Cozzi', 'ccrisalidee' ), array( 'Lorenzo Maria Soranno', '' ), array( 'Isabella Pintucci', '' ), array( 'Anna De Noia', '_aikui_' ), array( 'Elena Incasa', 'elenadsgn' ), array( 'Elena Pirri', 'helpigrfs' ), array( 'Sofia Aleandri', '__.sof.i.a.__' ) ),
	'web'         => array( array( 'Esmeralda Balliu', 'esmeraldaa.balliu' ), array( 'Alaa Eddine Chkih', '444.wayaladin._' ), array( 'Giada Trezzi', '_giadatrezzi_' ), array( 'Giorgia De Salvo', 'giorgia.de.salvo' ), array( 'Loveth Redaelli', 'loveth_redaelli' ), array( 'Nicolò Carimati', 'nico.carimati' ) ),
	'supervisori' => array( array( 'Gabriele Ruscelli', '' ), array( 'Ada Senelli', 'adonabynite' ), array( 'Marco Cassini', 'marco.cassini' ), array( 'Giammarco Gaudenzi', 'hapto_studio' ), array( 'Gabriele Sassone', '' ), array( 'Samantha San Felice', 'astarte448' ) ),
);

// Le finestre dei team con dei nomi: si stampano dopo l'elenco delle card
$finestre = array();
?>
<section class="redazione-sezione redazione-fascia" id="team" aria-labelledby="team-titolo">

	<div class="redazione-intestazione">
		<h2 class="redazione-titolo" id="team-titolo"><?php echo esc_html( moi_testo( 'redazione', 'team_titolo' ) ); ?></h2>
	</div>

	<ul class="redazione-team row row-cols-1 row-cols-md-2 row-cols-xl-3 list-unstyled">
		<?php foreach ( $team as $chiave => $gruppo ) : ?>
			<?php
			$pagina = get_page_by_path( $madre . '/team-' . $chiave );
			if ( $pagina && function_exists( 'pll_get_post' ) ) {
				$tradotta = pll_get_post( $pagina->ID );
				$pagina   = $tradotta ? get_post( $tradotta ) : null;
			}

			// Le persone del team: dai campi della pagina, se ci sono, altrimenti
			// dall'elenco della redazione qui sotto ($persone_team). Supervisione
			// è un team a sé, quindi i supervisori di un team si aggiungono in coda
			$persone = array_merge( $nomi_del_campo( 'team_' . $chiave . '_persone' ), $nomi_del_campo( 'team_' . $chiave . '_supervisori' ) );
			$persone = $persone ? array_map( function ( $nome ) { return array( $nome, '' ); }, $persone ) : $persone_team[ $chiave ];
			$finestra = $persone ? 'finestra-team-' . $chiave : '';
			if ( $finestra ) {
				$finestre[] = array(
					'id'      => $finestra,
					'nome'    => $gruppo[0],
					'testo'   => $gruppo[1],
					'simbolo' => 'team-' . $chiave,
					'persone' => $persone,
				);
			}
			?>
			<li class="col">
				<?php
				get_template_part(
					'template-parts/card/team',
					null,
					array(
						'nome'      => $gruppo[0],
						'testo'     => $gruppo[1],
						'simbolo'   => 'team-' . $chiave,
						'indirizzo' => $pagina ? get_permalink( $pagina ) : '',
						'finestra'  => $finestra,
					)
				);
				?>
			</li>
		<?php endforeach; ?>
	</ul>

	<?php foreach ( $finestre as $dati ) : ?>
		<?php get_template_part( 'template-parts/redazione/team-persone', null, $dati ); ?>
	<?php endforeach; ?>

</section>
