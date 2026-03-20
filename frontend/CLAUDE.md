# CLAUDE.md — frontend/

This file provides guidance to Claude Code when working inside the `frontend/` directory.

## Development Commands

```bash
npm run dev      # Start Vite dev server at http://localhost:5173 (hot module replacement)
npm run build    # Build for production → frontend/dist/
npm run lint     # ESLint check
npm run preview  # Preview the production build locally
```

## Architecture

### Entry Points
- **`src/main.jsx`** — mounts the React app into `#wprp-root`
- **`src/App.jsx`** — root component; start building here

### How PHP and React Connect
When activated in WordPress, the PHP plugin:
1. Enqueues the built JS/CSS from `frontend/dist/` (production) or the Vite dev server (dev mode)
2. Calls `wp_localize_script` to inject a JS global: `window.wprpData`
3. Renders `<div id="wprp-root"></div>` via a shortcode

`window.wprpData` contains:
```js
{
  apiUrl: 'https://yoursite.com/wp-json/wp-react-plugin/v1/',
  nonce:  'abc123'  // WP REST nonce for authenticated requests
}
```

Use it in React like:
```js
const { apiUrl, nonce } = window.wprpData ?? {}

fetch( apiUrl + 'hello', {
  headers: { 'X-WP-Nonce': nonce }
})
```

### Standalone Dev Mode
Running `npm run dev` outside WordPress works — `window.wprpData` will be `undefined`,
and `App.jsx` degrades gracefully by showing "Not available" instead of real values.

### Build Output
`npm run build` generates:
- `dist/assets/main-[HASH].js` — bundled React app
- `dist/assets/main-[HASH].css` — compiled CSS
- `dist/.vite/manifest.json` — used by PHP to locate the hashed filenames at runtime

The PHP plugin reads `dist/.vite/manifest.json` and looks up the `src/main.jsx` entry to find the actual asset filenames. This means you never need to hardcode hashed filenames.

## Customization

The root element id (`wprp-root`) is defined in two places — keep them in sync:
- `includes/constants.php` → `WP_RP_ROOT_ID`
- `frontend/index.html` → `<div id="wprp-root">`
- `frontend/src/main.jsx` → `document.getElementById('wprp-root')`

When you rename the plugin (change `WP_RP_PREFIX` in constants.php), update the JS global reference in `App.jsx` from `window.wprpData` to `window.{newPrefix}Data`.
