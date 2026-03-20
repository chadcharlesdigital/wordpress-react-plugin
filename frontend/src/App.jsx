import { useEffect, useState } from 'react'
import './App.css'

const pluginData = window.wprpData ?? { apiUrl: null, nonce: null }

export default function App() {
  const [apiMessage, setApiMessage] = useState( null )
  const [apiError, setApiError]     = useState( null )

  useEffect( () => {
    if ( ! pluginData.apiUrl ) return

    fetch( pluginData.apiUrl + 'hello', {
      headers: { 'X-WP-Nonce': pluginData.nonce },
    } )
      .then( res => res.json() )
      .then( data => setApiMessage( data.message ) )
      .catch( () => setApiError( 'Could not reach the API.' ) )
  }, [] )

  return (
    <div className="wprp-welcome">
      <div className="wprp-hero">
        <h1>Welcome to WP React Plugin</h1>
        <p className="wprp-tagline">
          A starter framework for building WordPress plugins with React + Vite.
        </p>
        <div className="wprp-links">
          <a
            className="wprp-btn wprp-btn--primary"
            href="https://github.com/chadcharlesdigital/wordpress-react-plugin#quick-start"
            target="_blank"
            rel="noreferrer"
          >
            Getting Started
          </a>
          <a
            className="wprp-btn"
            href="https://github.com/chadcharlesdigital/wordpress-react-plugin"
            target="_blank"
            rel="noreferrer"
          >
            View on GitHub
          </a>
        </div>
      </div>

      <div className="wprp-api-status">
        <h2>API Status</h2>
        {! pluginData.apiUrl ? (
          <p className="wprp-status wprp-status--warn">
            Running outside WordPress — <code>window.wprpData</code> is not available.
          </p>
        ) : apiError ? (
          <p className="wprp-status wprp-status--error">{apiError}</p>
        ) : apiMessage ? (
          <p className="wprp-status wprp-status--ok">{apiMessage}</p>
        ) : (
          <p className="wprp-status wprp-status--loading">Calling <code>{pluginData.apiUrl}hello</code>…</p>
        )}
      </div>
    </div>
  )
}
