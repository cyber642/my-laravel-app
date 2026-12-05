import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

const runningInSail = process.env.LARAVEL_SAIL === '1';

export default defineConfig({
    server: {
        host: runningInSail ? '0.0.0.0' : '127.0.0.1',
        port: runningInSail ? 5174 : 5173,
        strictPort: runningInSail,
        hmr: runningInSail ? { host: '127.0.0.1' } : undefined,
        watch: runningInSail ? {
            usePolling: true,
            interval: 500,
            ignored: ['**/vendor/**', '**/storage/**', '**/bootstrap/cache/**'],
        } : undefined,
    },
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
});