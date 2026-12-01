import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';
import { readdirSync, statSync } from 'node:fs';

// Setiap file di resources/js/pages/** dan resources/css/pages/** adalah entry sendiri (aset satu halaman).
const pageEntries = (dir) => readdirSync(dir).flatMap((name) => {
    const path = `${dir}/${name}`;
    if (statSync(path).isDirectory()) return pageEntries(path);
    return /\.(js|css)$/.test(path) ? [path] : [];
});

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/kadin.css',
                'resources/js/app.js',
                ...pageEntries('resources/js/pages'),
                ...pageEntries('resources/css/pages'),
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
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
