import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import { globSync } from 'node:fs';

/**
 * Entry CSS:
 *  - resources/css/app.css        -> CSS GLOBAL (dipakai semua halaman lewat layouts/app.blade.php)
 *  - resources/css/pages/*.css    -> CSS KHUSUS per halaman (di-push dari masing-masing blade)
 * Halaman baru cukup menambah file css di resources/css/pages/ — otomatis ikut ter-build.
 */
const pageCss = globSync('resources/css/pages/*.css');

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', ...pageCss],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
