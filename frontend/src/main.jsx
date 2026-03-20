import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import App from './App.jsx'

// The root element id must match:
//   - WP_RP_ROOT_ID in includes/constants.php  (WordPress context)
//   - The <div id="..."> in frontend/index.html  (standalone dev mode)
const rootEl = document.getElementById( 'wprp-root' )

if ( rootEl ) {
  createRoot( rootEl ).render(
    <StrictMode>
      <App />
    </StrictMode>
  )
}
