<?php
/**
 * MOI 2026: funzioni del tema MOI (costruito sul tema base Understrap).
 *
 * QUESTO FILE LO GESTISCE SOLO CHI INSEGNA.
 * Qui si decide quali file CSS e JS vengono caricati
 * e quali contenuti esistono (workshop, tipo).
 * Se serve una modifica, chiedila a chi insegna.
 *
 * Indice
 * 1. CSS e JS: Understrap (Bootstrap) + i nostri custom.css e custom.js
 * 2. Impostazioni di base del tema
 * 3. Contenuti: workshop, tipo, tema
 * 4. Protezione se il plugin dei campi manca
 */

defined( 'ABSPATH' ) || exit;


/* -------------------------------------------------------------------------
 * 1. CSS e JS
 *
 * Ordine di caricamento in ogni pagina:
 *   css/child-theme.min.css   Bootstrap 5 + Understrap, già pronto, NON si modifica
 *   css/custom.css            il NOSTRO CSS, vince sul precedente
 *   js/child-theme.min.js     JS di Bootstrap (menu a tendina, ecc.), NON si modifica
 *   js/custom.js              il NOSTRO JS
 * ---------------------------------------------------------------------- */

// Understrap carica i file del tema base: li togliamo, usiamo quelli del tema MOI.
function moi_togli_file_base() {
	wp_dequeue_style( 'understrap-styles' );
	wp_deregister_style( 'understrap-styles' );
	wp_dequeue_script( 'understrap-scripts' );
	wp_deregister_script( 'understrap-scripts' );
}
add_action( 'wp_enqueue_scripts', 'moi_togli_file_base', 20 );

// Pagine più leggere: via jQuery (nessun nostro script lo usa), il CSS dei blocchi
// (il sito non usa l'editor a blocchi) e lo script delle emoji (chiama un server esterno).
function moi_alleggerisci() {
	if ( is_admin() ) {
		return;
	}
	wp_dequeue_script( 'jquery' );
	foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles' ) as $stile ) {
		wp_dequeue_style( $stile );
	}
}
add_action( 'wp_enqueue_scripts', 'moi_alleggerisci', 100 );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

// Sicurezza di base: non dire quale WordPress gira e non mostrare a tutti l'elenco degli utenti
// (nell'API e nella sitemap). Chi è collegato con i permessi lo vede ancora.
remove_action( 'wp_head', 'wp_generator' );
function moi_nascondi_utenti( $percorsi ) {
	if ( ! current_user_can( 'list_users' ) ) {
		unset( $percorsi['/wp/v2/users'], $percorsi['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $percorsi;
}
add_filter( 'rest_endpoints', 'moi_nascondi_utenti' );
function moi_sitemap_senza_utenti( $fornitore, $nome ) {
	return 'users' === $nome ? false : $fornitore;
}
add_filter( 'wp_sitemaps_add_provider', 'moi_sitemap_senza_utenti', 10, 2 );
// Nella sitemap solo temi e tipi: categorie e tag degli articoli normali qui non si usano
function moi_sitemap_tassonomie( $tassonomie ) {
	unset( $tassonomie['category'], $tassonomie['post_tag'] );
	return $tassonomie;
}
add_filter( 'wp_sitemaps_taxonomies', 'moi_sitemap_tassonomie' );

// L'archivio dei workshop si chiama "Racconti" anche nel titolo della scheda del browser
function moi_titolo_archivio( $titolo, $tipo ) {
	return 'workshop' === $tipo ? __( 'Racconti', 'moi' ) : $titolo;
}
add_filter( 'post_type_archive_title', 'moi_titolo_archivio', 10, 2 );

// ANTEPRIMA quando si condivide un link (social, chat) e descrizione per i motori di ricerca.
// Senza plugin: titolo, frase e immagine (la copertina del workshop, altrimenti il campo del poster).
function moi_anteprima() {
	$titolo      = wp_get_document_title();
	$descrizione = __( 'Matter of Identity · settimana di workshop intensivi di NABA Milano, 30 nov – 4 dic 2026, raccontata dalla redazione degli studenti.', 'moi' );
	$immagine    = get_stylesheet_directory_uri() . '/img/copertina-campo.png';
	$tipo        = 'website';
	if ( is_singular( 'workshop' ) ) {
		$tipo = 'article';
		$temi = get_the_terms( get_the_ID(), 'tema' );
		if ( $temi && ! is_wp_error( $temi ) ) {
			/* translators: %s: nome del tema */
			$descrizione = sprintf( __( 'Workshop del tema “%s” · MOI 2026, NABA Milano.', 'moi' ), $temi[0]->name );
		}
		$copertina = function_exists( 'get_field' ) ? get_field( 'copertina' ) : null;
		if ( $copertina && ! empty( $copertina['sizes']['large'] ) ) {
			$immagine = $copertina['sizes']['large'];
		}
	} elseif ( is_tax( 'tema' ) ) {
		$termine = get_queried_object();
		if ( $termine && ! empty( $termine->description ) ) {
			$descrizione = wp_strip_all_tags( $termine->description );
		}
	}
	$indirizzo = is_singular() ? get_permalink() : home_url( add_query_arg( array() ) );
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $descrizione ) );
	printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( $tipo ) );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $titolo ) );
	printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $descrizione ) );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $indirizzo ) );
	printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $immagine ) );
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'moi_anteprima', 5 );

// Versione di un file = data dell'ultima modifica,
// così il browser prende sempre l'ultima versione salvata.
function moi_versione( $file ) {
	return filemtime( get_stylesheet_directory() . $file );
}

function moi_file() {
	$cartella = get_stylesheet_directory_uri();

	wp_enqueue_style( 'child-understrap-styles', $cartella . '/css/child-theme.min.css', array(), moi_versione( '/css/child-theme.min.css' ) );
	wp_enqueue_style( 'moi-custom', $cartella . '/css/custom.css', array( 'child-understrap-styles' ), moi_versione( '/css/custom.css' ) );

	wp_enqueue_script( 'child-understrap-scripts', $cartella . '/js/child-theme.min.js', array(), moi_versione( '/js/child-theme.min.js' ), true );
	wp_enqueue_script( 'moi-custom', $cartella . '/js/custom.js', array( 'child-understrap-scripts' ), moi_versione( '/js/custom.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'moi_file' );

// Understrap: usare Bootstrap 5 (non il 4).
function moi_bootstrap_5() {
	return 'bootstrap5';
}
add_filter( 'theme_mod_understrap_bootstrap_version', 'moi_bootstrap_5', 20 );


/* -------------------------------------------------------------------------
 * 2. Impostazioni di base del tema
 * ---------------------------------------------------------------------- */

function moi_setup() {
	// Dimensione "card": larga al massimo 900px, proporzioni originali.
	// Si usa così: $copertina['sizes']['card']
	add_image_size( 'card', 900, 900, false );

	// I menu del footer (footer.php). Si riempiono dalla bacheca: Aspetto > Menu.
	// Se un menu non è assegnato, footer.php mostra i link di base.
	// Il menu principale ("primary", Understrap) si usa nell'header (header.php).
	register_nav_menus(
		array(
			'footer-esplora'       => 'Footer · Esplora',
			'footer-seguici'       => 'Footer · Seguici (social)',
			'footer-accessibilita' => 'Footer · Accessibilità',
			'footer-legale'        => 'Footer · Privacy, cookie, crediti',
		)
	);
}
add_action( 'after_setup_theme', 'moi_setup' );

// Le voci principali del sito, quando nel menu della bacheca non c'è niente:
// solo quelle che esistono davvero (le pagine si cercano per indirizzo, es. "redazione").
// Le usano header.php (menu desktop e mobile) e footer.php (colonna Esplora).
// Ogni voce: array( testo, indirizzo ).
function moi_voci_principali() {
	$voci = array(
		array( __( 'Racconti', 'moi' ), get_post_type_archive_link( 'workshop' ) ),
		// Temi: la pagina /temi/ (template MOI Temi); se non c'è ancora, la sezione della homepage
		array( __( 'Temi', 'moi' ), moi_pagina( 'temi' ) ? moi_pagina( 'temi' ) : home_url( '/#temi' ) ),
		array( __( 'Il progetto', 'moi' ), moi_pagina( 'il-progetto' ) ),
		array( __( 'Redazione', 'moi' ), moi_pagina( 'redazione' ) ),
		array( __( 'Archivio', 'moi' ), moi_pagina( 'archivio' ) ),
	);
	return moi_solo_esistenti( $voci );
}

// L'indirizzo di una pagina se esiste (es. moi_pagina( 'redazione' )), altrimenti vuoto.
function moi_pagina( $indirizzo ) {
	$trovata = get_page_by_path( $indirizzo );
	return $trovata ? get_permalink( $trovata ) : '';
}

// Toglie da un elenco le voci senza indirizzo.
function moi_solo_esistenti( $voci ) {
	return array_values(
		array_filter(
			$voci,
			function ( $voce ) {
				return ! empty( $voce[1] );
			}
		)
	);
}

// Stampa un elenco di link (array di array( testo, indirizzo )) con la classe data.
// La voce della pagina in cui ci si trova ha aria-current="page".
function moi_elenco_link( $voci, $classe ) {
	if ( ! $voci ) {
		return;
	}
	$qui = trailingslashit( home_url( add_query_arg( array() ) ) );
	echo '<ul class="' . esc_attr( $classe ) . '">';
	foreach ( $voci as $voce ) {
		$corrente = trailingslashit( $voce[1] ) === $qui ? ' aria-current="page"' : '';
		echo '<li><a href="' . esc_url( $voce[1] ) . '"' . $corrente . '>' . esc_html( $voce[0] ) . '</a></li>';
	}
	echo '</ul>';
}


/* -------------------------------------------------------------------------
 * 3. Contenuti: workshop, tipo, tema
 *
 * Dal 2026 il sito racconta solo i workshop di Milano (Roma ha un sito suo),
 * quindi non c'è più la tassonomia "città".
 * Il "tema" è una delle 10 macrocategorie ufficiali di MOI 2026
 * (Mondi possibili, Identità in movimento...): i termini li crea
 * setup/workshop-ufficiali.php.
 * ---------------------------------------------------------------------- */

function moi_contenuti() {
	// Il tipo di contenuto "workshop". Indirizzi: /workshop/ e /workshop/nome-del-workshop/
	register_post_type(
		'workshop',
		array(
			'labels'        => array(
				'name'          => 'Workshop',
				'singular_name' => 'Workshop',
				'add_new'       => 'Aggiungi workshop',
				'add_new_item'  => 'Aggiungi workshop',
				'edit_item'     => 'Modifica workshop',
				'all_items'     => 'Tutti i workshop',
				'search_items'  => 'Cerca workshop',
				'not_found'     => 'Nessun workshop trovato',
			),
			'public'        => true,
			'has_archive'   => true,
			'menu_position' => 5,
			'menu_icon'     => 'dashicons-art',
			'show_in_rest'  => true,
			// Solo il titolo: tutto il resto sono campi SCF (gruppo "Workshop").
			'supports'      => array( 'title', 'revisions' ),
			'rewrite'       => array( 'slug' => 'workshop' ),
		)
	);

	// Area: il campo del workshop (Animazione e motion, Moda e abito, Performance e corpo...).
	// Nel codice resta 'tipo', così indirizzi e filtri già scritti non cambiano. Indirizzo: /tipo/nome-dell-area/
	register_taxonomy(
		'tipo',
		'workshop',
		array(
			'labels'            => array(
				'name'          => 'Aree',
				'singular_name' => 'Area',
				'all_items'     => 'Tutte le aree',
				'edit_item'     => 'Modifica area',
				'add_new_item'  => 'Aggiungi area',
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'tipo' ),
		)
	);

	// Giorno: i giorni della settimana dei workshop (30 nov - 4 dic). Un workshop su più giorni li ha tutti.
	// Lo slug è la data (2026-11-30), così i giorni escono in ordine. Indirizzo: /giorno/2026-11-30/
	register_taxonomy(
		'giorno',
		'workshop',
		array(
			'labels'            => array(
				'name'          => 'Giorni',
				'singular_name' => 'Giorno',
				'all_items'     => 'Tutti i giorni',
				'edit_item'     => 'Modifica giorno',
				'add_new_item'  => 'Aggiungi giorno',
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'giorno' ),
		)
	);

	// Tema: le 10 macrocategorie ufficiali. Indirizzo: /tema/mondi-possibili/
	register_taxonomy(
		'tema',
		'workshop',
		array(
			'labels'            => array(
				'name'          => 'Temi',
				'singular_name' => 'Tema',
				'all_items'     => 'Tutti i temi',
				'edit_item'     => 'Modifica tema',
				'add_new_item'  => 'Aggiungi tema',
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'tema' ),
		)
	);
}
add_action( 'init', 'moi_contenuti' );

// Quando il tema viene attivato, WordPress ricalcola gli indirizzi.
function moi_attivazione() {
	moi_contenuti();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'moi_attivazione' );

// Elenchi di workshop (archivio, area, tema, giorno): tutti in una pagina, in ordine alfabetico.
// La ricerca no: lì l'ordine lo decide WordPress (prima i titoli che contengono le parole cercate).
function moi_tutti_i_workshop( $query ) {
	if ( is_admin() || ! $query->is_main_query() || $query->is_search() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'workshop' ) || $query->is_tax( array( 'tipo', 'tema', 'giorno' ) ) ) {
		$query->set( 'posts_per_page', -1 );
		$query->set( 'orderby', 'title' );
		$query->set( 'order', 'ASC' );
	}
}
add_action( 'pre_get_posts', 'moi_tutti_i_workshop' );

// I DOCENTI DEI WORKSHOP, per il filtro «Docente» dell'archivio: slug del nome => nome e ID dei workshop.
// I nomi stanno nel ripetitore "docenti" (campo "nome", chiavi docenti_0_nome, docenti_1_nome...):
// per averli tutti insieme si leggono in una volta dalla tabella dei campi, solo dei workshop pubblicati.
// Lo stesso nome scritto in due workshop diventa un solo docente. In ordine alfabetico.
function moi_docenti_dei_workshop() {
	global $wpdb;
	static $docenti = null;
	if ( null !== $docenti ) {
		return $docenti;
	}
	$righe   = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT pm.post_id, pm.meta_value FROM {$wpdb->postmeta} pm
			INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
			WHERE pm.meta_key LIKE %s AND p.post_type = 'workshop' AND p.post_status = 'publish' AND pm.meta_value <> ''",
			$wpdb->esc_like( 'docenti_' ) . '%' . $wpdb->esc_like( '_nome' )
		)
	);
	$docenti = array();
	foreach ( $righe as $riga ) {
		$nome = trim( $riga->meta_value );
		$slug = sanitize_title( $nome );
		if ( ! isset( $docenti[ $slug ] ) ) {
			$docenti[ $slug ] = array(
				'nome' => $nome,
				'ids'  => array(),
			);
		}
		$docenti[ $slug ]['ids'][] = (int) $riga->post_id;
	}
	uasort(
		$docenti,
		function ( $a, $b ) {
			return strcasecmp( remove_accents( $a['nome'] ), remove_accents( $b['nome'] ) );
		}
	);
	return $docenti;
}

// ?docente=nome-cognome e ?ordina=recenti sono parametri che WordPress deve leggere dall'indirizzo
function moi_parametri_archivio( $parametri ) {
	$parametri[] = 'docente';
	$parametri[] = 'ordina';
	return $parametri;
}
add_filter( 'query_vars', 'moi_parametri_archivio' );

// FILTRO DOCENTE e ORDINE dell'archivio (anche nelle pagine di tema, area e giorno e nella ricerca):
// con ?docente=... restano solo i workshop di quel docente; con ?ordina=recenti i più nuovi in cima
// (senza: ordine alfabetico, come prima).
function moi_docente_e_ordine( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	$archivio = $query->is_post_type_archive( 'workshop' ) || $query->is_tax( array( 'tipo', 'tema', 'giorno' ) )
		|| ( $query->is_search() && 'workshop' === $query->get( 'post_type' ) );
	if ( ! $archivio ) {
		return;
	}
	$docente = sanitize_title( (string) $query->get( 'docente' ) );
	if ( $docente ) {
		$docenti = moi_docenti_dei_workshop();
		// Docente sconosciuto: nessun racconto (array( 0 ) non corrisponde a niente)
		$query->set( 'post__in', isset( $docenti[ $docente ] ) ? $docenti[ $docente ]['ids'] : array( 0 ) );
	}
	if ( 'recenti' === $query->get( 'ordina' ) ) {
		$query->set( 'orderby', 'date' );
		$query->set( 'order', 'DESC' );
	}
}
add_action( 'pre_get_posts', 'moi_docente_e_ordine', 20 );

// RICERCA NEI RACCONTI: oltre a titolo e testo, trova anche i nomi dei docenti
// (ripetitore "docenti", campo "nome") e i nomi di temi e aree.
// Ogni parola cercata deve comparire in almeno uno di questi posti (come la ricerca normale).
function moi_cerca_docenti_e_temi( $search, $query ) {
	global $wpdb;
	// Vale per la lista dei risultati e anche per i conteggi dei filtri (che fanno query a parte)
	if ( is_admin() || ! $query->is_search() || '' === $search ) {
		return $search;
	}
	if ( 'workshop' !== $query->get( 'post_type' ) ) {
		return $search;
	}
	$parole = (array) $query->get( 'search_terms' );
	if ( empty( $parole ) ) {
		return $search;
	}
	$chiave = $wpdb->esc_like( 'docenti_' ) . '%' . $wpdb->esc_like( '_nome' );
	$condizioni = array();
	foreach ( $parole as $parola ) {
		$simile       = '%' . $wpdb->esc_like( $parola ) . '%';
		$condizioni[] = $wpdb->prepare(
			"({$wpdb->posts}.post_title LIKE %s OR {$wpdb->posts}.post_excerpt LIKE %s OR {$wpdb->posts}.post_content LIKE %s
			OR {$wpdb->posts}.ID IN ( SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key LIKE %s AND meta_value LIKE %s )
			OR {$wpdb->posts}.ID IN ( SELECT tr.object_id FROM {$wpdb->term_relationships} tr
				INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id
				INNER JOIN {$wpdb->terms} t ON t.term_id = tt.term_id
				WHERE tt.taxonomy IN ( 'tema', 'tipo' ) AND t.name LIKE %s ))",
			$simile,
			$simile,
			$simile,
			$chiave,
			$simile,
			$simile
		);
	}
	$search = ' AND (' . implode( ' AND ', $condizioni ) . ')';
	if ( ! is_user_logged_in() ) {
		$search .= " AND ({$wpdb->posts}.post_password = '')";
	}
	return $search;
}
add_filter( 'posts_search', 'moi_cerca_docenti_e_temi', 10, 2 );

// Le pagine di un tipo o di un tema usano lo stesso template dell'archivio workshop.
function moi_template_tipo( $template ) {
	if ( is_tax( array( 'tipo', 'tema', 'giorno' ) ) ) {
		return get_stylesheet_directory() . '/archive-workshop.php';
	}
	return $template;
}
add_filter( 'template_include', 'moi_template_tipo' );


/* -------------------------------------------------------------------------
 * 4. Protezione se il plugin dei campi manca
 *
 * I campi dei workshop li gestisce il plugin Secure Custom Fields (SCF).
 * Senza un plugin dei campi, get_field e the_field non esistono e i template
 * darebbero un errore: così invece compare un messaggio chiaro.
 * Con ACF free i campi ci sono, ma mancano Ripetitore e Galleria.
 * ---------------------------------------------------------------------- */

function moi_avviso_campi() {
	if ( ! function_exists( 'get_field' ) ) {
		echo '<div class="notice notice-error"><p>Il tema MOI 2026 ha bisogno del plugin <strong>Secure Custom Fields</strong>: installalo e attivalo da Plugin &gt; Aggiungi nuovo plugin.</p></div>';
	} elseif ( ! acf_get_field_type( 'repeater' ) ) {
		echo '<div class="notice notice-error"><p>Il tema MOI 2026 usa i campi Ripetitore e Galleria, che ACF free non ha: installa e attiva il plugin <strong>Secure Custom Fields</strong> (ACF si spegne da solo).</p></div>';
	}
}
add_action( 'admin_notices', 'moi_avviso_campi' );

function moi_blocco_senza_campi() {
	if ( ! function_exists( 'get_field' ) ) {
		wp_die( 'Il tema MOI 2026 ha bisogno del plugin Secure Custom Fields. Installalo e attivalo in bacheca, da Plugin.' );
	}
}
add_action( 'template_redirect', 'moi_blocco_senza_campi' );


/* -------------------------------------------------------------------------
 * 5. Due lingue con Polylang: italiano e inglese
 *
 * Quali campi si copiano nella versione inglese lo dice wpml-config.xml.
 * SCF però, accanto a ogni campo, salva un "promemoria" nascosto
 * (per esempio _copertina = field_moi_copertina) che gli dice di che campo
 * si tratta. Polylang non copia i campi nascosti: qui li aggiungiamo,
 * altrimenti nella versione inglese immagini e docenti non si leggerebbero.
 * ---------------------------------------------------------------------- */

function moi_copia_promemoria_campi( $chiavi, $sincronizza, $da ) {
	foreach ( $chiavi as $chiave ) {
		$promemoria = get_post_meta( $da, '_' . $chiave, true );
		if ( is_string( $promemoria ) && 0 === strpos( $promemoria, 'field_' ) ) {
			$chiavi[] = '_' . $chiave;
		}
	}
	// I workshop di prova (setup/contenuti-demo.php): anche la versione inglese
	// resta segnata come prova, così "cancella" toglie anche lei.
	if ( ! $sincronizza && get_post_meta( $da, '_moi_demo', true ) ) {
		$chiavi[] = '_moi_demo';
	}
	return array_unique( $chiavi );
}
add_filter( 'pll_copy_post_metas', 'moi_copia_promemoria_campi', 30, 3 );

// I testi fissi dei template (esc_html_e( '...', 'moi' )) in inglese:
// le traduzioni stanno in languages/en_US.po e en_US.mo.
function moi_traduzioni() {
	load_child_theme_textdomain( 'moi', get_stylesheet_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'moi_traduzioni' );


/* -------------------------------------------------------------------------
 * 6. Esercizi
 *
 * Ogni file .php nella cartella esercizi/ viene caricato qui, come se fosse
 * scritto in questo file. Serve per provare codice (per esempio un tipo di
 * contenuto nuovo) senza toccare functions.php. I file .php di esercizi/
 * non vanno su Git: restano solo sul tuo computer.
 * ---------------------------------------------------------------------- */

foreach ( glob( get_stylesheet_directory() . '/esercizi/*.php' ) as $moi_esercizio ) {
	require_once $moi_esercizio;
}

// Tag e ricerca con suggerimenti, richiesti per i contenuti MOI.
require_once get_stylesheet_directory() . '/inc/ricerca-tag.php';
