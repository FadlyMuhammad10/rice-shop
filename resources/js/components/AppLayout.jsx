import Footer from "./Footer";
import Navbar from "./Navbar";

export default function AppLayout({ children }) {
    return (
        <div className="min-h-screen bg-background">
            <Navbar />
            <main>{children}</main>
            <Footer />
        </div>
    );
}
