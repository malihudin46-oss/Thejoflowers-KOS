import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            '@': '/resources/js',
            '@components': '/resources/js/Components',
            '@layouts': '/resources/js/Layouts',
            '@pages': '/resources/js/Pages',
            '@images': '/resources/images',
            '@assets': '/resources/assets',
        },
    },
});
