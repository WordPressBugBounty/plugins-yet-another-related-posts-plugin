<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $yarpp, $wpdb;

// Make sure there is a saved list, but don't replace an existing one. It is always the list for the site's automatic
// display, so the domain is "website" here, not "metabox".
$yarpp->cache->enforce( (int) $reference_ID, false, array( 'domain' => 'website' ) );

// Collect the matching details before the loop below changes the global $post.
$match_details = array();

// This table doesn't exist when YARPP_CACHE_TYPE is "postmeta".
if ( defined( 'YARPP_TABLES_RELATED_TABLE' ) ) {
	// Let the database work out the age, because its time zone can differ from PHP's.
	$list_age = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT TIMESTAMPDIFF( SECOND, MAX( date ), NOW() ) FROM {$wpdb->prefix}" . YARPP_TABLES_RELATED_TABLE . ' WHERE reference_ID = %d',
			$reference_ID
		)
	);
	if ( ! is_null( $list_age ) ) {
		/* translators: %s: a length of time, such as "5 minutes" */
		$match_details[] = sprintf( __( 'Last updated: %s ago', 'yet-another-related-posts-plugin' ), human_time_diff( time() - (int) $list_age ) );
	}
}

$match_weight   = (array) $yarpp->get_option( 'weight' );
$matches_titles = ! empty( $match_weight['title'] );
$matches_bodies = ! empty( $match_weight['body'] );
$match_criteria = array();
if ( $matches_titles ) {
	$match_criteria[] = __( 'Titles', 'yet-another-related-posts-plugin' );
}
if ( $matches_bodies ) {
	$match_criteria[] = __( 'Bodies', 'yet-another-related-posts-plugin' );
}
if ( ! empty( $match_weight['tax'] ) ) {
	foreach ( array_keys( array_filter( (array) $match_weight['tax'] ) ) as $match_taxonomy ) {
		// Skip taxonomies that this type of post doesn't use.
		if ( is_object_in_taxonomy( get_post_type( $reference_ID ), $match_taxonomy ) ) {
			$match_criteria[] = get_taxonomy( $match_taxonomy )->labels->name;
		}
	}
}
if ( $match_criteria ) {
	/* translators: %s: what posts are compared by, such as "Titles, Categories, Tags" */
	$match_details[] = sprintf( __( 'Matching on: %s', 'yet-another-related-posts-plugin' ), implode( ', ', $match_criteria ) );
}

$match_details[] = __( 'Match threshold:', 'yet-another-related-posts-plugin' ) . ' ' . $yarpp->get_option( 'threshold' );

// The keywords come from the post's text, so only show them to people who can read that post.
if ( ( $matches_titles || $matches_bodies ) && $yarpp->cache->visitor_can_read( $reference_ID ) ) {
	$match_keywords = $yarpp->cache->get_keywords( (int) $reference_ID );
	if ( $matches_titles && ! empty( $match_keywords['title'] ) ) {
		/* translators: %s: comma-separated list of words */
		$match_details[] = sprintf( __( 'Title keywords: %s', 'yet-another-related-posts-plugin' ), str_replace( ' ', ', ', $match_keywords['title'] ) );
	}
	if ( $matches_bodies && ! empty( $match_keywords['body'] ) ) {
		/* translators: %s: comma-separated list of words */
		$match_details[] = sprintf( __( 'Body keywords: %s', 'yet-another-related-posts-plugin' ), str_replace( ' ', ', ', $match_keywords['body'] ) );
	}
}

$output .= '<p><strong>' . __( 'Related Posts:', 'yet-another-related-posts-plugin' ) . '</strong></p>';

if ( have_posts() ) {
	$output .= '<style>#yarpp-related-posts ol li { list-style-type: decimal; margin: 10px 0;} #yarpp-related-posts ol li a {text-decoration: none;} .yarpp-related-action {visibility: hidden;}</style>';
	$output .= '<ol id="yarpp-list">';
	while ( have_posts() ) {
		the_post();
		$output .= "<li id='yarpp-related-" . get_the_ID() . "'><a class='row-title' href='post.php?action=edit&post=" . get_the_ID() . "'>" . get_the_title() . '</a>';
		$output .= ' (' . round( (float) get_the_score(), 3 ) . ')';
		$output .= " <span class='yarpp-related-action' id=yarpp-related-" . get_the_ID() . "-action'><span class='edit'><a href='post.php?action=edit&post=" . get_the_ID() . "'>" . __( 'Edit', 'yet-another-related-posts-plugin' ) . "</a></span> | <span class='view'><a href='" . get_permalink() . "' target='_blank'>" . __( 'View', 'yet-another-related-posts-plugin' ) . '</a></span></span>';
		$output .= '</li>';
	}
	$output .= '</ol>';
	$output .= '<p>' . __( 'Whether all matches are actually displayed and how they are displayed depends on your YARPP display options.', 'yet-another-related-posts-plugin' ) . ' ' . __( 'Updating the post may change the matches.', 'yet-another-related-posts-plugin' ) . '</p>';
} else {
	$output .= '<p><em>' . __( 'No related posts matched.', 'yet-another-related-posts-plugin' ) . ' ' . __( 'Updating the post may change the matches.', 'yet-another-related-posts-plugin' ) . '</em></p>';
}

$output .= '<details class="yarpp-match-details"><summary>' . esc_html__( 'Matching details', 'yet-another-related-posts-plugin' ) . '</summary>';
$output .= '<p>' . implode( '<br />', array_map( 'esc_html', $match_details ) ) . '</p></details>';

$output .= '<p class="yarpp-metabox-options"><a href="' . esc_url( admin_url( 'options-general.php?page=yarpp' ) ) . '" class="button-secondary">' . __( 'Configure Options', 'yet-another-related-posts-plugin' ) . '</a> <a id="yarpp-refresh" href="#" class="button-secondary">' . __( 'Refresh', 'yet-another-related-posts-plugin' ) . '</a><span class="spinner"></span></p>';
