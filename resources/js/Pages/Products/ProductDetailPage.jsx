import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { formatPrice } from "@/lib/utils";
import { Link } from "@inertiajs/react";
import {
    Heart,
    Minus,
    Plus,
    RotateCcw,
    Share2,
    Shield,
    ShoppingCart,
    Star,
    TrendingDown,
    Truck,
} from "lucide-react";
import { useState } from "react";

export default function ProductDetailPage({ product }) {
    console.log("product", product);
    const [quantity, setQuantity] = useState(1);
    const [addingToCart, setAddingToCart] = useState(false);
    const [cartMessage, setCartMessage] = useState("");

    const getCurrentPrice = () => {
        if (!product?.tier_prices?.length) return 0;

        const tiers = [...product.tier_prices].sort(
            (a, b) => a.min_qty - b.min_qty
        );

        // Cari tier yang cocok
        const tier = tiers.find(
            (t) =>
                quantity >= t.min_qty &&
                (t.max_qty === null || quantity <= t.max_qty)
        );

        // Kalau tidak ketemu (qty > max terakhir)
        if (!tier) {
            return tiers[tiers.length - 1].price;
        }

        return tier.price;
    };

    const getTotalPrice = () => {
        return getCurrentPrice() * quantity;
    };

    const handleDecrement = () => {
        if (quantity > 1) {
            setQuantity(quantity - 1);
        }
    };
    const handleIncrement = () => {
        setQuantity(quantity + 1);
    };

    const handleAddToCart = async () => {};

    const calculateSavings = (tierPrice) => {
        if (product.base_price === 0) return 0;
        return Math.round(
            ((product.base_price - tierPrice) / product.base_price) * 100
        );
    };

    const sortedTiers = [...product.tier_prices].sort(
        (a, b) => a.min_qty - b.min_qty
    );
    return (
        <div className="container mx-auto px-4 py-8">
            {/* Breadcrumb */}
            <div className="flex items-center gap-2 text-sm mb-6">
                <Link href="/" className="text-primary hover:underline">
                    Beranda
                </Link>
                <span className="text-muted-foreground">/</span>
                <Link href="/products" className="text-primary hover:underline">
                    Produk
                </Link>
                <span className="text-muted-foreground">/</span>
                <span className="text-foreground font-medium">
                    {product.name}
                </span>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
                {/* Product Image */}
                <div className="flex flex-col gap-4">
                    <div className="aspect-square rounded-xl overflow-hidden border border-border bg-card">
                        <img
                            src={
                                product.image
                                    ? `/storage/${product.image}`
                                    : "/images/placeholder.png"
                            }
                            alt={product.name}
                            className="w-full h-full object-cover"
                        />
                    </div>

                    {/* Quick Links */}
                    <div className="flex gap-2">
                        <Button
                            variant="outline"
                            className="flex-1 bg-transparent gap-2"
                        >
                            <Heart className="h-4 w-4" />
                            <span className="hidden sm:inline">Wishlist</span>
                        </Button>
                        <Button
                            variant="outline"
                            className="flex-1 bg-transparent gap-2"
                        >
                            <Share2 className="h-4 w-4" />
                            <span className="hidden sm:inline">Bagikan</span>
                        </Button>
                    </div>
                </div>

                {/* Product Info */}
                <div className="flex flex-col gap-6">
                    {/* Category & Rating */}
                    <div className="flex items-center gap-3">
                        <Badge variant="outline">
                            {product.category?.category_name}
                        </Badge>
                        <div className="flex items-center gap-1 text-sm">
                            <Star className="h-4 w-4 fill-yellow-400 text-yellow-400" />
                            <span className="font-semibold">4.8</span>
                            <span className="text-muted-foreground">
                                (124 review)
                            </span>
                        </div>
                    </div>

                    {/* Title & Description */}
                    <div>
                        <h1 className="text-3xl lg:text-4xl font-bold mb-2 text-balance">
                            {product.name}
                        </h1>
                        <p className="text-muted-foreground text-lg">
                            {product.description}
                        </p>
                    </div>

                    {/* Pricing Section */}
                    <div className="space-y-2">
                        <div className="flex items-baseline gap-2">
                            <span className="text-4xl font-bold text-primary">
                                {formatPrice(getCurrentPrice())}
                            </span>
                            <span className="text-sm text-muted-foreground">
                                per {product.product_unit.symbol}
                            </span>
                        </div>
                        <p className="text-sm text-muted-foreground">
                            Total: {formatPrice(getTotalPrice())}
                        </p>
                    </div>

                    <Card className="border-primary/20">
                        <CardContent className="pt-6">
                            <div className="space-y-4">
                                {/* Quantity Selector */}
                                <div>
                                    <label className="text-sm font-semibold mb-2 block">
                                        Jumlah
                                    </label>
                                    <div className="flex items-center gap-3 bg-secondary p-1 rounded-lg w-fit">
                                        <Button
                                            variant="ghost"
                                            size="sm"
                                            onClick={handleDecrement}
                                            disabled={quantity <= 1}
                                            className="h-8 w-8 p-0"
                                        >
                                            <Minus className="h-4 w-4" />
                                        </Button>

                                        <input
                                            type="number"
                                            value={quantity}
                                            onChange={(e) => {
                                                setQuantity(
                                                    parseInt(e.target.value)
                                                );
                                            }}
                                            onBlur={() => {}}
                                            className="w-16 text-center border-0 bg-transparent font-semibold text-base"
                                            min="1"
                                            max={
                                                product.product_stocks.stock_now
                                            }
                                        />

                                        <Button
                                            variant="ghost"
                                            size="sm"
                                            onClick={handleIncrement}
                                            disabled={
                                                quantity >=
                                                product.product_stocks.stock_now
                                            }
                                            className="h-8 w-8 p-0"
                                        >
                                            <Plus className="h-4 w-4" />
                                        </Button>
                                    </div>
                                    <p className="text-xs text-muted-foreground mt-2">
                                        Stok tersedia:{" "}
                                        {Math.round(
                                            product.product_stocks.stock_now
                                        )}{" "}
                                        {product.product_unit.symbol}
                                    </p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    {product.tier_prices.length > 0 && (
                        <Card className="border-primary/20 bg-gradient-to-br from-primary/5 to-transparent">
                            <CardHeader>
                                <CardTitle className="flex items-center gap-2 text-lg">
                                    <TrendingDown className="h-5 w-5 text-primary" />
                                    Harga Bertingkat
                                </CardTitle>
                            </CardHeader>
                            <CardContent>
                                <div className="space-y-3">
                                    {/* Pricing Tiers Grid */}
                                    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2">
                                        {sortedTiers.map((tier, index) => {
                                            const isLastTier =
                                                index ===
                                                sortedTiers.length - 1;

                                            const isActive =
                                                quantity >= tier.min_qty &&
                                                (tier.max_qty === null ||
                                                    quantity <= tier.max_qty ||
                                                    isLastTier); // qty lewat max terakhir

                                            const savings = calculateSavings(
                                                tier.price
                                            );

                                            return (
                                                <div
                                                    key={tier.id}
                                                    className={`p-3 rounded-lg border-2 transition-all ${
                                                        isActive
                                                            ? "border-primary bg-primary/10 shadow-md"
                                                            : "border-border bg-background hover:border-primary/50"
                                                    }`}
                                                >
                                                    <div className="mb-2">
                                                        <p className="text-xs text-muted-foreground font-medium">
                                                            {tier.min_qty} -{" "}
                                                            {tier.max_qty
                                                                ? tier.max_qty
                                                                : "∞"}{" "}
                                                            {
                                                                product
                                                                    .product_unit
                                                                    .symbol
                                                            }
                                                        </p>
                                                    </div>

                                                    <div className="mb-2">
                                                        <div className="text-lg font-bold text-primary">
                                                            {formatPrice(
                                                                tier.price
                                                            )}
                                                        </div>
                                                        <div className="text-xs text-muted-foreground">
                                                            per{" "}
                                                            {
                                                                product
                                                                    .product_unit
                                                                    .symbol
                                                            }
                                                        </div>
                                                    </div>

                                                    {savings > 0 && (
                                                        <Badge className="w-full justify-center bg-green-600/20 text-green-700 hover:bg-green-600/30">
                                                            Hemat {savings}%
                                                        </Badge>
                                                    )}
                                                </div>
                                            );
                                        })}
                                    </div>

                                    {/* Tips */}
                                    <div className="p-2 bg-blue-50 border border-blue-200 rounded text-xs text-blue-900">
                                        <p className="font-semibold mb-1">
                                            Hemat lebih banyak dengan membeli
                                            dalam jumlah lebih besar
                                        </p>
                                        <p>
                                            Tambahkan lebih banyak ke keranjang
                                            untuk mendapatkan harga tier yang
                                            lebih murah.
                                        </p>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    )}

                    {/* Add to Cart */}
                    <div className="space-y-2">
                        <Button
                            size="lg"
                            className="w-full gap-2"
                            onClick={handleAddToCart}
                            disabled={
                                product.stock_quantity === 0 || addingToCart
                            }
                        >
                            <ShoppingCart className="h-5 w-5" />
                            {addingToCart
                                ? "Menambahkan..."
                                : "Tambah ke Keranjang"}
                        </Button>
                        {cartMessage && (
                            <div
                                className={`text-sm text-center font-medium ${
                                    cartMessage.includes("✓")
                                        ? "text-green-600"
                                        : "text-red-600"
                                }`}
                            >
                                {cartMessage}
                            </div>
                        )}
                    </div>

                    {/* Stock Status */}
                    <Card className="border-border/50">
                        <CardContent className="pt-4">
                            <div className="space-y-2 text-sm">
                                <div className="flex items-center justify-between">
                                    <span className="text-muted-foreground">
                                        Stok Tersedia:
                                    </span>
                                    <span className="font-semibold">
                                        {Math.round(
                                            product.product_stocks.stock_now
                                        )}{" "}
                                        {product.product_unit.symbol}
                                    </span>
                                </div>
                                <div className="w-full bg-secondary rounded-full h-2">
                                    <div
                                        className="bg-primary rounded-full h-2 transition-all"
                                        style={{
                                            width: `${Math.min(
                                                (product.stock_quantity / 100) *
                                                    100,
                                                100
                                            )}%`,
                                        }}
                                    ></div>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    {/* Benefits */}
                    <div className="grid grid-cols-2 gap-3 pt-4">
                        <div className="flex items-start gap-2">
                            <Truck className="h-5 w-5 text-primary flex-shrink-0 mt-1" />
                            <div className="text-sm">
                                <p className="font-semibold">
                                    Pengiriman Cepat
                                </p>
                                <p className="text-muted-foreground">
                                    1-3 hari kerja
                                </p>
                            </div>
                        </div>
                        <div className="flex items-start gap-2">
                            <Shield className="h-5 w-5 text-primary flex-shrink-0 mt-1" />
                            <div className="text-sm">
                                <p className="font-semibold">Aman</p>
                                <p className="text-muted-foreground">
                                    100% terverifikasi
                                </p>
                            </div>
                        </div>
                        <div className="flex items-start gap-2">
                            <RotateCcw className="h-5 w-5 text-primary flex-shrink-0 mt-1" />
                            <div className="text-sm">
                                <p className="font-semibold">Garansi</p>
                                <p className="text-muted-foreground">
                                    14 hari kembali
                                </p>
                            </div>
                        </div>
                        <div className="flex items-start gap-2">
                            <Heart className="h-5 w-5 text-primary flex-shrink-0 mt-1" />
                            <div className="text-sm">
                                <p className="font-semibold">Terpercaya</p>
                                <p className="text-muted-foreground">
                                    19.8K followers
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}
