<?php
/**
 * Plugin Configuration
 *
 * ─────────────────────────────────────────────────────────────────────────────
 * START HERE: This is the first file to edit when customizing this framework.
 * ─────────────────────────────────────────────────────────────────────────────
 *
 * Steps:
 *  1. Set WP_RP_SLUG   — kebab-case slug (must match your plugin directory name
 *                         and main plugin filename, e.g. "my-plugin" → my-plugin.php)
 *  2. Set WP_RP_NAME   — human-readable name shown in WP admin and error messages
 *  3. Set WP_RP_PREFIX — short unique prefix (3–6 chars, letters only, no hyphens)
 *                         used for PHP function names, script handles, and JS globals
 *  4. Set WP_RP_ROOT_ID — id attribute of the <div> React mounts into
 *  5. Update the WordPress plugin header in your main plugin file to match
 *
 * Everything else (REST namespace, shortcode tag, script handles, JS global name)
 * is derived from these constants automatically — you do not need to change anything else.
 */

defined( 'ABSPATH' ) || exit;

// ─── Identity ──────────────────────────────────────────────────────────────────

/** Kebab-case slug. Must match the plugin directory name and main PHP filename. */
define( 'WP_RP_SLUG',    'wp-react-plugin' );

/** Human-readable plugin name. Used in WP admin, error messages, and REST responses. */
define( 'WP_RP_NAME',    'WP React Plugin' );

/**
 * Short unique prefix (letters only, no hyphens, 3–6 chars recommended).
 * Derives: PHP function names (wprp_*), script handles (wprp-app),
 * and the JS global passed to React (window.wprpData).
 */
define( 'WP_RP_PREFIX',  'wprp' );

/** Semantic version. Used as the cache-buster for production JS/CSS assets. */
define( 'WP_RP_VERSION', '1.0.0' );

/** The id attribute of the <div> that React mounts into. Must match frontend/index.html. */
define( 'WP_RP_ROOT_ID', 'wprp-root' );

// ─── Development ──────────────────────────────────────────────────────────────

/**
 * Set to true while running `npm run dev` inside frontend/.
 * Set to false before building for production or deploying.
 *
 * true  → loads scripts from the Vite dev server (hot module replacement)
 * false → loads compiled assets from frontend/dist/ via manifest lookup
 */
define( 'WP_RP_DEV_MODE',   false );

/** URL of the Vite development server. Change port if you use a different one. */
define( 'WP_RP_DEV_SERVER', 'http://localhost:5173' );
