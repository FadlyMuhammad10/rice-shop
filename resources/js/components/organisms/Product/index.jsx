import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { Card, CardContent, CardFooter } from "@/components/ui/card";
import { Link } from "@inertiajs/react";
import { ShoppingCart, Star } from "lucide-react";

export default function Product({ products }) {
    return (
        <section className="py-16 bg-card">
            <div className="container mx-auto px-4">
                <div className="text-center mb-12">
                    <h2 className="text-3xl lg:text-4xl font-bold text-balance mb-4">
                        Produk <span className="text-primary">Unggulan</span>
                    </h2>
                    <p className="text-lg text-muted-foreground text-pretty max-w-2xl mx-auto">
                        Pilihan beras terbaik dengan kualitas premium dan harga
                        terjangkau
                    </p>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                    {products.map((product) => (
                        <Card
                            key={product.id}
                            className="group hover:shadow-lg transition-all duration-300"
                        >
                            <CardContent className="p-0">
                                <div className="aspect-square overflow-hidden rounded-t-lg">
                                    <img
                                        src={`/storage/${product.image}`}
                                        alt={product.name}
                                        className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                    />
                                </div>
                                <div className="p-6">
                                    <div className="flex items-center gap-2 mb-2">
                                        <Badge variant="outline">
                                            {product.category?.category_name}
                                        </Badge>
                                        <div className="flex items-center gap-1">
                                            <Star className="h-4 w-4 fill-yellow-400 text-yellow-400" />
                                            <span className="text-sm text-muted-foreground">
                                                4.8
                                            </span>
                                        </div>
                                    </div>
                                    <h3 className="text-lg font-semibold mb-2 group-hover:text-primary transition-colors">
                                        {product.name}
                                    </h3>
                                    <p className="text-sm text-muted-foreground mb-4 line-clamp-2">
                                        {product.desc}
                                    </p>
                                    <div className="flex items-center justify-between mb-4">
                                        <div>
                                            <div className="text-xl font-bold text-primary">
                                                {product.base_price.toLocaleString(
                                                    "id-ID",
                                                    {
                                                        style: "currency",
                                                        currency: "IDR",
                                                        minimumFractionDigits: 0,
                                                    }
                                                )}
                                            </div>
                                            <div className="text-sm text-muted-foreground">
                                                per{" "}
                                                {product.product_unit.symbol}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </CardContent>
                            <CardFooter className="p-6 pt-0">
                                <div className="flex gap-2 w-full">
                                    <Button
                                        variant="outline"
                                        className="flex-1 bg-transparent"
                                        onClick={() => addToCart(product)}
                                        disabled={
                                            product?.product_stocks
                                                ?.stock_now === 0
                                        }
                                    >
                                        <ShoppingCart className="h-4 w-4 mr-2" />
                                        {product?.product_stocks?.stock_now ===
                                        0
                                            ? "Habis"
                                            : "Keranjang"}
                                    </Button>
                                    <Button asChild className="flex-1">
                                        <Link href={`/products/${product.id}`}>
                                            Detail
                                        </Link>
                                    </Button>
                                </div>
                            </CardFooter>
                        </Card>
                    ))}
                </div>

                <div className="text-center">
                    <Button asChild size="lg" variant="outline">
                        <Link href="/products">Lihat Semua Produk</Link>
                    </Button>
                </div>
            </div>
        </section>
    );
}
