import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
        input: [
    'resources/css/app.css',
    'resources/css/admin.css',
    'resources/css/kiosk.css',
    'resources/js/app.js',
    'resources/js/kiosk.js',
    'resources/css/auth.css',
],
        }),
    ],
});
