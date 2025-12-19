import {
    Facebook,
    Instagram,
    Mail,
    MapPin,
    Phone,
    Twitter,
} from "lucide-react";
import { Button } from "./ui/button";
import { Link } from "@inertiajs/react";

export default function Footer() {
    return (
        <footer className="bg-card border-t">
            <div className="container mx-auto px-4 py-12">
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    {/* Company Info */}
                    <div className="space-y-4">
                        <div className="flex items-center space-x-2">
                            <div className="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                                <span className="text-primary-foreground font-bold">
                                    R
                                </span>
                            </div>
                            <div>
                                <h3 className="text-lg font-bold text-primary">
                                    RiceShop
                                </h3>
                                <p className="text-xs text-muted-foreground">
                                    Beras Berkualitas
                                </p>
                            </div>
                        </div>
                        <p className="text-sm text-muted-foreground text-pretty">
                            Penyedia beras berkualitas tinggi dengan pengalaman
                            lebih dari 10 tahun. Melayani kebutuhan beras untuk
                            rumah tangga dan bisnis di seluruh Indonesia.
                        </p>
                        <div className="flex space-x-2">
                            <Button variant="ghost" size="sm">
                                <Facebook className="h-4 w-4" />
                            </Button>
                            <Button variant="ghost" size="sm">
                                <Instagram className="h-4 w-4" />
                            </Button>
                            <Button variant="ghost" size="sm">
                                <Twitter className="h-4 w-4" />
                            </Button>
                        </div>
                    </div>

                    {/* Quick Links */}
                    <div className="space-y-4">
                        <h4 className="text-lg font-semibold">Tautan Cepat</h4>
                        <nav className="flex flex-col space-y-2">
                            <Link
                                href="/products"
                                className="text-sm text-muted-foreground hover:text-primary transition-colors"
                            >
                                Semua Produk
                            </Link>
                            <Link
                                href="/categories"
                                className="text-sm text-muted-foreground hover:text-primary transition-colors"
                            >
                                Kategori
                            </Link>
                            <Link
                                href="/about"
                                className="text-sm text-muted-foreground hover:text-primary transition-colors"
                            >
                                Tentang Kami
                            </Link>
                            <Link
                                href="/contact"
                                className="text-sm text-muted-foreground hover:text-primary transition-colors"
                            >
                                Kontak
                            </Link>
                            <Link
                                href="/faq"
                                className="text-sm text-muted-foreground hover:text-primary transition-colors"
                            >
                                FAQ
                            </Link>
                        </nav>
                    </div>

                    {/* Customer Service */}
                    <div className="space-y-4">
                        <h4 className="text-lg font-semibold">
                            Layanan Pelanggan
                        </h4>
                        <div className="space-y-3">
                            <div className="flex items-center gap-2">
                                <Phone className="h-4 w-4 text-primary" />
                                <span className="text-sm">0812-3456-7890</span>
                            </div>
                            <div className="flex items-center gap-2">
                                <Mail className="h-4 w-4 text-primary" />
                                <span className="text-sm">
                                    info@riceshop.com
                                </span>
                            </div>
                            <div className="flex items-start gap-2">
                                <MapPin className="h-4 w-4 text-primary mt-0.5" />
                                <span className="text-sm">
                                    Jl. Raya Beras No. 123
                                    <br />
                                    Jakarta Selatan 12345
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div className="border-t mt-8 pt-8">
                    <div className="flex flex-col md:flex-row justify-between items-center gap-4">
                        <p className="text-sm text-muted-foreground">
                            © 2024 RiceShop. Semua hak cipta dilindungi
                            undang-undang.
                        </p>
                        <div className="flex gap-4">
                            <Link
                                href="/privacy"
                                className="text-sm text-muted-foreground hover:text-primary transition-colors"
                            >
                                Kebijakan Privasi
                            </Link>
                            <Link
                                href="/terms"
                                className="text-sm text-muted-foreground hover:text-primary transition-colors"
                            >
                                Syarat & Ketentuan
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    );
}
