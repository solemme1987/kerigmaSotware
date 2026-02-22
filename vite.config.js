import { defineConfig } from 'vite';
import path from 'path';

export default defineConfig({
  root: '.', // El root es el theme kerigma
  base: process.env.NODE_ENV === 'production'
    ? '/wp-content/themes/kerigma/dist/'
    : '/', // MUY IMPORTANTE para dev

  server: {
    origin: 'http://localhost:5173',
    cors: true,
  },

  build: {
    manifest: true,
    outDir: 'dist',
    emptyOutDir: true,
    sourcemap: true,
    rollupOptions: {
      input: {
        main: path.resolve(__dirname, 'src/js/main.js'),
      },
      output: {
        entryFileNames: '[hash].js',
        chunkFileNames: '[hash].js',
        assetFileNames: '[hash].[ext]',
      },
    },
  },

  plugins: [
    {
      name: 'php',
      handleHotUpdate({ file, server }) {
        if (file.endsWith('.php')) {
          server.ws.send({
            type: 'full-reload',
          });
        }
      },
    },
  ],
});
