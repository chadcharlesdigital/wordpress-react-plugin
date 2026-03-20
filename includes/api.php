<?php
defined( 'ABSPATH' ) || exit;

/**
 * REST API
 *
 * Namespace: {WP_RP_SLUG}/v1  (default: wp-react-plugin/v1)
 *
 * Add your own endpoints by following the hello() example below.
 * The namespace is derived from WP_RP_SLUG in includes/constants.php automatically.
 *
 * Example endpoint URL: /wp-json/wp-react-plugin/v1/hello
 * Example from React:   fetch( window.wprpData.apiUrl + 'hello' )
 */
class WP_React_Plugin_API {

    private static $instance = null;

    private function __construct() {
        add_action( 'rest_api_init', [ $this, 'register_routes' ] );
    }

    public static function get_instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /** REST namespace derived from WP_RP_SLUG constant. */
    private function namespace(): string {
        return WP_RP_SLUG . '/v1';
    }

    public function register_routes() {
        // GET /wp-json/wp-react-plugin/v1/hello
        register_rest_route( $this->namespace(), '/hello', [
            'methods'             => 'GET',
            'callback'            => [ $this, 'hello' ],
            'permission_callback' => '__return_true',
        ] );
    }

    /**
     * GET /hello
     *
     * Sanity-check endpoint. Verifies that routing, nonce handling, and the
     * apiUrl JS global all wire up correctly end-to-end.
     *
     * Replace or supplement this with your real data endpoints.
     */
    public function hello( WP_REST_Request $request ) {
        return new WP_REST_Response( [
            'success' => true,
            'plugin'  => WP_RP_NAME,
            'message' => 'Hello from ' . WP_RP_NAME . '!',
        ], 200 );
    }
}

WP_React_Plugin_API::get_instance();
