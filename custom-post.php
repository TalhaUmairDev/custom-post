<?php
/**
 * Plugin Name: Case Study Library
 * Description: Publish case studies by service and embed selected work using a shortcode.
 * Version: 1.0.0
 * Requires PHP: 7.4
 * Text Domain: case-study-library
 */

namespace TalhaUmairDev\CaseStudies;

defined( 'ABSPATH' ) || exit;

const TYPE = 'tud_case_study';
const SERVICE = 'tud_service';

function register_content(): void {
    register_post_type(
        TYPE,
        [
            'labels' => [
                'name'          => __( 'Case Studies', 'case-study-library' ),
                'singular_name' => __( 'Case Study', 'case-study-library' ),
                'add_new_item'  => __( 'Add Case Study', 'case-study-library' ),
            ],
            'public'       => true,
            'show_in_rest' => true,
            'menu_icon'    => 'dashicons-portfolio',
            'has_archive'  => true,
            'rewrite'      => [ 'slug' => 'case-studies', 'with_front' => false ],
            'supports'     => [ 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ],
        ]
    );
    register_taxonomy(
        SERVICE,
        TYPE,
        [
            'label'             => __( 'Services', 'case-study-library' ),
            'public'            => true,
            'hierarchical'      => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'rewrite'           => [ 'slug' => 'case-service', 'with_front' => false ],
        ]
    );
}

function activate(): void {
    register_content();
    flush_rewrite_rules( false );
}

function deactivate(): void {
    unregister_taxonomy( SERVICE );
    unregister_post_type( TYPE );
    flush_rewrite_rules( false );
}

function render( $attributes ): string {
    $options = shortcode_atts( [ 'limit' => '6', 'service' => '' ], $attributes );
    $args = [
        'post_type'           => TYPE,
        'post_status'         => 'publish',
        'has_password'        => false,
        'posts_per_page'      => max( 1, min( 12, (int) $options['limit'] ) ),
        'no_found_rows'       => true,
        'ignore_sticky_posts' => true,
        'orderby'             => [ 'date' => 'DESC', 'ID' => 'DESC' ],
    ];
    if ( '' !== $options['service'] ) {
        $slug = sanitize_title( $options['service'] );
        if ( '' === $slug ) {
            return '';
        }
        $args['tax_query'] = [
            [
                'taxonomy' => SERVICE,
                'field'    => 'slug',
                'terms'    => [ $slug ],
            ],
        ];
    }

    $query = new \WP_Query( $args );
    $items = [];
    // Pass post objects directly so nested loops keep their current post.
    foreach ( $query->posts as $study ) {
        $title = get_the_title( $study ) ?: __( 'View case study', 'case-study-library' );
        $summary = wp_trim_words( wp_strip_all_tags( get_the_excerpt( $study ) ), 32, '…' );
        $items[] = sprintf(
            '<li><a href="%s">%s<strong>%s</strong></a>%s</li>',
            esc_url( get_permalink( $study ) ),
            get_the_post_thumbnail( $study, 'medium', [ 'alt' => '' ] ),
            esc_html( $title ),
            '' === $summary ? '' : '<p>' . esc_html( $summary ) . '</p>'
        );
    }
    return $items ? '<ul class="tud-studies">' . implode( '', $items ) . '</ul>' : '';
}

add_action( 'init', __NAMESPACE__ . '\\register_content' );
add_action( 'wp_enqueue_scripts', static function (): void {
    wp_enqueue_style( 'tud-studies', plugins_url( 'studies.css', __FILE__ ), [], '1.0.0' );
} );
add_shortcode( 'tud_studies', __NAMESPACE__ . '\\render' );
register_activation_hook( __FILE__, __NAMESPACE__ . '\\activate' );
register_deactivation_hook( __FILE__, __NAMESPACE__ . '\\deactivate' );
