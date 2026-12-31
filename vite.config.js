import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/fonts/anek-bengali.woff2', 'resources/fonts/anek-latin.woff2'],
            refresh: true,
        }),
    ],
    server: {
        // CSP cannot name an IPv6 address, so the dev server is announced as "localhost".
        hmr: { host: 'localhost' },
        watch: { ignored: ['**/storage/framework/views/**'] },
    },
});
