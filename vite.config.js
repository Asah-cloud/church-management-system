import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                // Warm serif for headings — gives the portal real character
                bunny('Fraunces', {
                    weights: [400, 500, 600, 700],
                    styles: ['normal', 'italic'],
                }),
                // Clean body text
                bunny('Work Sans', {
                    weights: [400, 500, 600],
                }),
                // Monospace for dates/labels — subtle liturgical-calendar feel
                bunny('JetBrains Mono', {
                    weights: [400, 500],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});