import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/css/eure-customer.css', 'resources/css/eure-luxury.css', 'resources/css/eure-panel.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
