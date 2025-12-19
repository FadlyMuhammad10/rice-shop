import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import react from "@vitejs/plugin-react";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/js/main.js", // CMS (Livewire)
                "resources/js/app.jsx", // Inertia (React)
            ],
            refresh: true,
        }),
        react(),
    ],
    // server: {
    //     host: "0.0.0.0",
    //     port: 5173,
    //     strictPort: true,

    //     // FIX HMR
    //     hmr: {
    //         host: "localhost", // browser akses via localhost
    //         protocol: "ws",
    //         port: 5173,
    //     },
    //     watch: {
    //         usePolling: true, // ⚡ untuk Windows Docker
    //     },
    // },
    resolve: {
        alias: {
            "@": "/resources/js",
        },
    },
});
