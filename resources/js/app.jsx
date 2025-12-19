import "./bootstrap";
import "../css/app.css";
import { createInertiaApp } from "@inertiajs/react";
import { createRoot } from "react-dom/client";
import AppLayout from "./components/AppLayout";

createInertiaApp({
    resolve: (name) => {
        const pages = import.meta.glob("./Pages/**/*.jsx", { eager: true });
        const page = pages[`./Pages/${name}.jsx`];

        // Daftar page yang TIDAK pakai layout
        const noLayoutPages = [];

        // Cek apakah page ini perlu layout
        if (!page.default.layout && !noLayoutPages.includes(name)) {
            page.default.layout = (page) => <AppLayout>{page}</AppLayout>;
        }

        return page;
    },
    setup({ el, App, props }) {
        createRoot(el).render(<App {...props} />);
    },
});
