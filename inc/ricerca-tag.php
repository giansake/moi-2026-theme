<?php
/** Tag per media/workshop e suggerimenti di ricerca: dati solo pubblicati, massimo sei risultati. */
defined( 'ABSPATH' ) || exit;

// I tag organizzano la libreria e i workshop senza creare nuovi archivi pubblici.
add_action( 'init', function () {
 register_taxonomy( 'moi_tag', array( 'attachment', 'workshop' ), array(
  'labels' => array( 'name' => __( 'Tag dei contenuti', 'moi' ), 'singular_name' => __( 'Tag', 'moi' ), 'add_new_item' => __( 'Aggiungi tag', 'moi' ) ),
  'public' => false, 'show_ui' => true, 'show_in_rest' => true, 'show_admin_column' => true,
  'hierarchical' => false, 'rewrite' => false, 'query_var' => false,
  'update_count_callback' => '_update_generic_term_count',
 ) );
} );

// La stessa ricerca vale per suggerimenti e pagina risultati: include descrizione e tag.
add_filter( 'posts_search', function ( $search, $query ) {
 global $wpdb;
 if ( is_admin() || ! $query->is_search() || 'workshop' !== $query->get( 'post_type' ) || ! $search ) return $search;
 $words = (array) $query->get( 'search_terms' );
 if ( ! $words ) return $search;
 $clauses = array();
 foreach ( $words as $word ) {
  $negative = '-' === substr( $word, 0, 1 );
  if ( $negative ) $word = substr( $word, 1 );
  if ( '' === $word ) continue;
  $like = '%' . $wpdb->esc_like( $word ) . '%';
  $clause = $wpdb->prepare(
   "({$wpdb->posts}.post_title LIKE %s OR {$wpdb->posts}.post_excerpt LIKE %s OR {$wpdb->posts}.post_content LIKE %s
   OR EXISTS (SELECT 1 FROM {$wpdb->postmeta} pm WHERE pm.post_id = {$wpdb->posts}.ID AND (pm.meta_key IN ('descrizione', '_moi_ufficiale') OR pm.meta_key LIKE %s) AND pm.meta_value LIKE %s)
   OR EXISTS (SELECT 1 FROM {$wpdb->term_relationships} tr INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id=tr.term_taxonomy_id INNER JOIN {$wpdb->terms} t ON t.term_id=tt.term_id WHERE tr.object_id={$wpdb->posts}.ID AND tt.taxonomy IN ('tema','tipo','moi_tag') AND t.name LIKE %s))",
   $like, $like, $like, $wpdb->esc_like( 'docenti_' ) . '%' . $wpdb->esc_like( '_nome' ), $like, $like
  );
  $clauses[] = $negative ? 'NOT ' . $clause : $clause;
 }
 if ( ! $clauses ) return $search;
 $sql = ' AND (' . implode( ' AND ', $clauses ) . ')';
 if ( ! is_user_logged_in() ) $sql .= " AND ({$wpdb->posts}.post_password = '')";
 return $sql;
}, 20, 2 );

// Configurazione collegata allo script del tema; nessuna chiave o dato privato nel browser.
add_action( 'wp_enqueue_scripts', function () {
 wp_localize_script( 'moi-custom', 'moiRicerca', array( 'endpoint' => rest_url( 'moi/v1/suggerimenti' ) ) );
}, 20 );

add_action( 'rest_api_init', function () {
 register_rest_route( 'moi/v1', '/suggerimenti', array(
  'methods' => 'GET', 'permission_callback' => '__return_true',
  'args' => array(
   'q' => array( 'type'=>'string', 'required'=>true, 'minLength'=>2, 'maxLength'=>80, 'sanitize_callback'=>'sanitize_text_field', 'validate_callback'=>function ( $value ) { return is_string( $value ) && mb_strlen( trim( $value ) ) >= 2 && mb_strlen( $value ) <= 80; } ),
   'tema' => array( 'type'=>'string', 'sanitize_callback'=>'sanitize_title' ),
   'tipo' => array( 'type'=>'string', 'sanitize_callback'=>'sanitize_title' ),
   'giorno' => array( 'type'=>'string', 'sanitize_callback'=>'sanitize_title' ),
  ),
  'callback' => function ( $request ) {
   $term = trim( $request['q'] );
   if ( mb_strlen( $term ) < 2 ) return rest_ensure_response( array( 'items'=>array(), 'total'=>0 ) );
   $args = array( 'post_type'=>'workshop', 'post_status'=>'publish', 'has_password'=>false, 's'=>$term, 'posts_per_page'=>6, 'ignore_sticky_posts'=>true );
   $tax = array();
   foreach ( array( 'tema', 'tipo', 'giorno' ) as $name ) if ( $request[$name] ) $tax[] = array( 'taxonomy'=>$name, 'field'=>'slug', 'terms'=>$request[$name] );
   if ( $tax ) $args['tax_query'] = $tax;
   $query = new WP_Query( $args ); $items = array();
   foreach ( $query->posts as $post ) {
    $themes = wp_get_post_terms( $post->ID, 'tema', array( 'fields'=>'names' ) );
    $items[] = array( 'id'=>$post->ID, 'title'=>html_entity_decode( get_the_title($post), ENT_QUOTES, 'UTF-8' ), 'url'=>get_permalink($post), 'theme'=>is_wp_error($themes)?'':implode(', ', $themes) );
   }
   return rest_ensure_response( array( 'items'=>$items, 'total'=>(int)$query->found_posts ) );
  },
 ) );
} );
