<?php
/**
 * Plugin Name: WP React Plugin
 * Description: A starter framework for WordPress plugins powered by React + Vite.
 * Version:     1.0.0
 * Text Domain: wp-react-plugin
 */

defined( 'ABSPATH' ) || exit;

// ─── Configuration ────────────────────────────────────────────────────────────

require_once plugin_dir_path( __FILE__ ) . 'includes/constants.php';

// ─── Path Constants ───────────────────────────────────────────────────────────

define( 'WP_RP_PLUGIN_DIR',   plugin_dir_path( __FILE__ ) );
define( 'WP_RP_PLUGIN_URL',   plugin_dir_url( __FILE__ ) );
define( 'WP_RP_VITE_APP_DIR', WP_RP_PLUGIN_DIR . 'frontend/' );
define( 'WP_RP_VITE_APP_URL', WP_RP_PLUGIN_URL . 'frontend/' );

// ─── Includes ─────────────────────────────────────────────────────────────────

require_once WP_RP_PLUGIN_DIR . 'includes/activate.php';
require_once WP_RP_PLUGIN_DIR . 'includes/api.php';

// ─── Activation Hook ──────────────────────────────────────────────────────────

register_activation_hook( __FILE__, 'wprp_activate' );

// ─── Shortcode ────────────────────────────────────────────────────────────────

// Shortcode tag is derived from the slug: 'wp-react-plugin' → 'wp_react_plugin'
$wprp_shortcode_tag = str_replace( '-', '_', WP_RP_SLUG );
add_shortcode( $wprp_shortcode_tag, 'wprp_render_shortcode' );

function wprp_render_shortcode( $atts ) {
    wprp_enqueue_assets();

    $preamble = '';
    if ( WP_RP_DEV_MODE ) {
        $dev      = WP_RP_DEV_SERVER;
        $preamble = <<<HTML
<script type="module">
import RefreshRuntime from "{$dev}/@react-refresh"
RefreshRuntime.injectIntoGlobalHook(window)
window.\$RefreshReg\$ = () => {}
window.\$RefreshSig\$ = () => () => {}
window.__vite_plugin_react_preamble_installed__ = true
</script>
HTML;
    }

    return $preamble . '<div id="' . esc_attr( WP_RP_ROOT_ID ) . '"></div>';
}

// ─── Asset Enqueueing ─────────────────────────────────────────────────────────

function wprp_enqueue_assets() {
    $app_handle    = WP_RP_PREFIX . '-app';
    $client_handle = WP_RP_PREFIX . '-vite-client';

    if ( WP_RP_DEV_MODE ) {
        // The Vite HMR client — must load before the app entry point.
        wp_enqueue_script( $client_handle, WP_RP_DEV_SERVER . '/@vite/client', [], null, true );

        // The React app entry point.
        wp_enqueue_script( $app_handle, WP_RP_DEV_SERVER . '/src/main.jsx', [], null, true );
    } else {
        $manifest_path = WP_RP_VITE_APP_DIR . 'dist/.vite/manifest.json';

        if ( ! file_exists( $manifest_path ) ) {
            if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
                trigger_error(
                    WP_RP_NAME . ': dist/.vite/manifest.json not found. Run `npm run build` inside the frontend/ directory.',
                    E_USER_WARNING
                );
            }
            return;
        }

        $manifest = json_decode( file_get_contents( $manifest_path ), true );
        $entry    = $manifest['src/main.jsx'] ?? null;

        if ( ! $entry ) {
            return;
        }

        wp_enqueue_script(
            $app_handle,
            WP_RP_VITE_APP_URL . 'dist/' . $entry['file'],
            [],
            WP_RP_VERSION,
            true
        );

        foreach ( $entry['css'] ?? [] as $i => $css_file ) {
            wp_enqueue_style(
                WP_RP_PREFIX . '-css-' . $i,
                WP_RP_VITE_APP_URL . 'dist/' . $css_file,
                [],
                WP_RP_VERSION
            );
        }
    }

    // Pass runtime data to the React app.
    // Available in JS as window.{WP_RP_PREFIX}Data (e.g. window.wprpData).
    wp_localize_script( $app_handle, WP_RP_PREFIX . 'Data', [
        'apiUrl' => rest_url( WP_RP_SLUG . '/v1/' ),
        'nonce'  => wp_create_nonce( 'wp_rest' ),
    ] );
}

// ─── Add type="module" to Vite script tags ────────────────────────────────────

/**
 * WordPress doesn't support type="module" on enqueued scripts natively.
 * This filter injects it for the Vite script handles.
 */
add_filter( 'script_loader_tag', 'wprp_add_module_type', 10, 3 );

function wprp_add_module_type( $tag, $handle, $src ) {
    $handles = [ WP_RP_PREFIX . '-vite-client', WP_RP_PREFIX . '-app' ];
    if ( in_array( $handle, $handles, true ) ) {
        return '<script type="module" crossorigin src="' . esc_url( $src ) . '"></script>' . "\n";
    }
    return $tag;
}
