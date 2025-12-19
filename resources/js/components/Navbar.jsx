import { Link } from "@inertiajs/react";
import { Button } from "./ui/button";
import { useState } from "react";
import { Menu, Phone, ShoppingCart, User } from "lucide-react";
import { Badge } from "./ui/badge";
import { Sheet, SheetContent, SheetTrigger } from "./ui/sheet";

export default function Navbar() {
    const [isOpen, setIsOpen] = useState(false);
    const cartItemsCount = 3; // This would come from cart state

    return (
        <header className="sticky top-0 z-50 w-full border-b bg-background/95 backdrop-blur supports-[backdrop-filter]:bg-background/60">
            {/* Top bar */}
            <div className="bg-primary text-primary-foreground py-2">
                <div className="container mx-auto px-4">
                    <div className="flex items-center justify-between text-sm">
                        <div className="flex items-center gap-4">
                            <div className="flex items-center gap-2">
                                <Phone className="h-4 w-4" />
                                <span>0812-3456-7890</span>
                            </div>
                            <span className="hidden sm:inline">|</span>
                            <span className="hidden sm:inline">
                                Gratis ongkir untuk pembelian di atas Rp 500.000
                            </span>
                        </div>
                        <div className="flex items-center gap-4">
                            <Link href="/login" className="hover:underline">
                                Masuk
                            </Link>
                            <span>|</span>
                            <Link href="/register" className="hover:underline">
                                Daftar
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            {/* Main header */}
            <div className="container mx-auto px-4 py-4">
                <div className="flex items-center justify-between">
                    {/* Logo */}
                    <Link href="/" className="flex items-center space-x-2">
                        <div className="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                            <span className="text-primary-foreground font-bold text-lg">
                                R
                            </span>
                        </div>
                        <div>
                            <h1 className="text-xl font-bold text-primary">
                                RiceShop
                            </h1>
                            <p className="text-xs text-muted-foreground">
                                Beras Berkualitas
                            </p>
                        </div>
                    </Link>

                    {/* Actions */}
                    <div className="flex items-center gap-4">
                        {/* Cart */}
                        <Link href="/cart">
                            <Button
                                variant="ghost"
                                size="sm"
                                className="relative"
                            >
                                <ShoppingCart className="h-5 w-5" />
                                {cartItemsCount > 0 && (
                                    <Badge className="absolute -top-2 -right-2 h-5 w-5 rounded-full p-0 flex items-center justify-center text-xs">
                                        {cartItemsCount}
                                    </Badge>
                                )}
                            </Button>
                        </Link>

                        {/* User menu */}
                        <Button variant="ghost" size="sm">
                            <User className="h-5 w-5" />
                        </Button>

                        {/* Mobile menu */}
                        <Sheet open={isOpen} onOpenChange={setIsOpen}>
                            <SheetTrigger asChild>
                                <Button
                                    variant="ghost"
                                    size="sm"
                                    className="md:hidden"
                                >
                                    <Menu className="h-5 w-5" />
                                </Button>
                            </SheetTrigger>
                            <SheetContent side="right" className="w-80">
                                <div className="flex flex-col space-y-4 mt-8">
                                    <nav className="flex flex-col space-y-2">
                                        <Link
                                            href="/"
                                            className="text-lg font-medium hover:text-primary"
                                        >
                                            Beranda
                                        </Link>
                                        <Link
                                            href="/products"
                                            className="text-lg font-medium hover:text-primary"
                                        >
                                            Produk
                                        </Link>
                                        <Link
                                            href="/categories"
                                            className="text-lg font-medium hover:text-primary"
                                        >
                                            Kategori
                                        </Link>
                                        <Link
                                            href="/about"
                                            className="text-lg font-medium hover:text-primary"
                                        >
                                            Tentang Kami
                                        </Link>
                                        <Link
                                            href="/contact"
                                            className="text-lg font-medium hover:text-primary"
                                        >
                                            Kontak
                                        </Link>
                                    </nav>
                                </div>
                            </SheetContent>
                        </Sheet>
                    </div>
                </div>

                {/* Navigation - Desktop */}
                <nav className="hidden md:flex items-center space-x-8 mt-4 pt-4 border-t">
                    <Link
                        href="/"
                        className="text-sm font-medium hover:text-primary transition-colors"
                    >
                        Beranda
                    </Link>
                    <Link
                        href="/products"
                        className="text-sm font-medium hover:text-primary transition-colors"
                    >
                        Semua Produk
                    </Link>
                    <Link
                        href="/categories/premium"
                        className="text-sm font-medium hover:text-primary transition-colors"
                    >
                        Beras Premium
                    </Link>
                    <Link
                        href="/categories/organic"
                        className="text-sm font-medium hover:text-primary transition-colors"
                    >
                        Beras Organik
                    </Link>
                    <Link
                        href="/categories/local"
                        className="text-sm font-medium hover:text-primary transition-colors"
                    >
                        Beras Lokal
                    </Link>
                    <Link
                        href="/about"
                        className="text-sm font-medium hover:text-primary transition-colors"
                    >
                        Tentang Kami
                    </Link>
                    <Link
                        href="/contact"
                        className="text-sm font-medium hover:text-primary transition-colors"
                    >
                        Kontak
                    </Link>
                </nav>
            </div>
        </header>
    );
}
