import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

// https://vite.dev/config/
export default defineConfig({
  plugins: [react()],

  build: {
    // Generate dist/.vite/manifest.json so the PHP plugin can look up
    // hashed filenames at runtime without hardcoding them.
    manifest: true,

    outDir: 'dist',

    rollupOptions: {
      // Explicit entry so it appears in the manifest under "src/main.jsx"
      input: 'src/main.jsx',
    },
  },

  server: {
    port: 5173,

    // Allow WordPress (a different origin) to load scripts from this dev server.
    cors: true,

    // Ensures import URLs inside modules resolve correctly when loaded
    // from the WordPress origin.
    origin: 'http://localhost:5173',
  },
})
