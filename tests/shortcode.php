<?php
// Run from the CLI. Small stand-ins capture what the plugin sends to WordPress.
if ( PHP_SAPI !== 'cli' ) {
    exit;
}
define( 'ABSPATH', __DIR__ );
function add_action() {}
function register_activation_hook() {}
function register_deactivation_hook() {}
function add_shortcode( $key, $callback ) { $GLOBALS['shortcodes'][ $key ] = $callback; }
function shortcode_atts( $defaults, $attrs ) { return array_merge( $defaults, $attrs ); }
function sanitize_title( $value ) { return strtolower( trim( $value, ' !' ) ); }
function get_the_title( $post ) { return $post->title; }
function get_permalink() { return 'https://example.org/demo'; }
function get_the_excerpt() { return '<b>Store</b> & checkout'; }
function get_the_post_thumbnail() { return ''; }
function wp_strip_all_tags( $text ) { return strip_tags( $text ); }
function wp_trim_words( $text ) { return $text; }
function esc_html( $text ) { return htmlspecialchars( $text, ENT_QUOTES ); }
function esc_url( $url ) { return $url; }

class WP_Query {
    public static $args;
    public static $fixtures = [];
    public $posts;
    public function __construct( $args ) {
        self::$args = $args;
        $this->posts = self::$fixtures;
    }
}

require dirname( __DIR__ ) . '/custom-post.php';
function check( $condition, $message ) {
    if ( ! $condition ) {
        throw new RuntimeException( $message );
    }
    echo "PASS $message\n";
}

$render = $shortcodes['tud_studies'];
check( '' === $render( [] ), 'Empty results omit the list' );
check( 6 === WP_Query::$args['posts_per_page'], 'Default limit' );
check( 'publish' === WP_Query::$args['post_status'] && false === WP_Query::$args['has_password'], 'Public posts only' );
WP_Query::$fixtures = [ (object) [ 'title' => 'A < B' ] ];
$html = $render( [ 'limit' => '100', 'service' => 'Shop' ] );
check( 12 === WP_Query::$args['posts_per_page'], 'Maximum limit' );
check( [ 'shop' ] === WP_Query::$args['tax_query'][0]['terms'], 'Service filter' );
check( false !== strpos( $html, 'A &lt; B' ), 'Escaped title' );
check( false !== strpos( $html, 'Store &amp; checkout' ), 'Plain text excerpt' );
check( '' === $render( [ 'service' => '!!!' ] ), 'Invalid filter cannot select every post' );
$render( [ 'limit' => '-1' ] );
check( 1 === WP_Query::$args['posts_per_page'], 'Negative limit cannot disable pagination' );
