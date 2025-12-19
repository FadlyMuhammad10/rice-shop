import { Button } from "@/components/ui/button";
import { Link } from "@inertiajs/react";
import { ArrowRight, Shield, Star, Truck } from "lucide-react";

export default function Hero() {
    return (
        <div className="relative bg-gradient-to-br from-card to-background py-20 lg:py-32">
            <div className="container mx-auto px-4">
                <div className="grid lg:grid-cols-2 gap-12 items-center">
                    {/* Content */}
                    <div className="space-y-8">
                        <div className="space-y-4">
                            <h1 className="text-4xl lg:text-6xl font-bold text-balance leading-tight">
                                Beras Berkualitas
                                <span className="text-primary block">
                                    Langsung ke Rumah
                                </span>
                            </h1>
                            <p className="text-lg text-muted-foreground text-pretty max-w-md">
                                Dapatkan beras premium, organik, dan lokal
                                terbaik dengan harga terjangkau. Gratis ongkir
                                untuk pembelian di atas Rp 500.000.
                            </p>
                        </div>

                        {/* Features */}
                        <div className="flex flex-wrap gap-6">
                            <div className="flex items-center gap-2">
                                <div className="w-8 h-8 bg-primary/10 rounded-full flex items-center justify-center">
                                    <Star className="h-4 w-4 text-primary" />
                                </div>
                                <span className="text-sm font-medium">
                                    Kualitas Premium
                                </span>
                            </div>
                            <div className="flex items-center gap-2">
                                <div className="w-8 h-8 bg-primary/10 rounded-full flex items-center justify-center">
                                    <Truck className="h-4 w-4 text-primary" />
                                </div>
                                <span className="text-sm font-medium">
                                    Pengiriman Cepat
                                </span>
                            </div>
                            <div className="flex items-center gap-2">
                                <div className="w-8 h-8 bg-primary/10 rounded-full flex items-center justify-center">
                                    <Shield className="h-4 w-4 text-primary" />
                                </div>
                                <span className="text-sm font-medium">
                                    Garansi Kualitas
                                </span>
                            </div>
                        </div>

                        {/* CTA */}
                        <div className="flex flex-col sm:flex-row gap-4">
                            <Button asChild size="lg" className="text-lg ">
                                <Link href="/products">
                                    Belanja Sekarang
                                    <ArrowRight className="ml-2 h-5 w-5" />
                                </Link>
                            </Button>
                        </div>

                        {/* Stats */}
                        <div className="flex gap-8 pt-8 border-t">
                            <div>
                                <div className="text-2xl font-bold text-primary">
                                    1000+
                                </div>
                                <div className="text-sm text-muted-foreground">
                                    Pelanggan Puas
                                </div>
                            </div>
                            <div>
                                <div className="text-2xl font-bold text-primary">
                                    50+
                                </div>
                                <div className="text-sm text-muted-foreground">
                                    Jenis Beras
                                </div>
                            </div>
                            <div>
                                <div className="text-2xl font-bold text-primary">
                                    24/7
                                </div>
                                <div className="text-sm text-muted-foreground">
                                    Customer Service
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Image */}
                    <div className="relative">
                        <div className="relative z-10">
                            <img
                                src="/images/premium-rice-bag1.jpg"
                                alt="Premium Rice"
                                className="w-full h-auto rounded-2xl shadow-2xl"
                            />
                        </div>
                        {/* Decorative elements */}
                        <div className="absolute -top-4 -right-4 w-24 h-24 bg-primary/20 rounded-full blur-xl"></div>
                        <div className="absolute -bottom-4 -left-4 w-32 h-32 bg-secondary/20 rounded-full blur-xl"></div>
                    </div>
                </div>
            </div>
        </div>
    );
}
