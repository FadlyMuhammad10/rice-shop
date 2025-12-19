import { Card, CardContent } from "@/components/ui/card";
import { CATEGORIES } from "@/const";

export default function Category() {
    return (
        <div className="py-16 bg-background">
            <div className="container mx-auto px-4">
                <div className="text-center mb-12">
                    <h2 className="text-3xl lg:text-4xl font-bold text-balance mb-4">
                        Kategori{" "}
                        <span className="text-primary">Beras Pilihan</span>
                    </h2>
                    <p className="text-lg text-muted-foreground text-pretty max-w-2xl mx-auto">
                        Temukan berbagai jenis beras berkualitas sesuai
                        kebutuhan Anda
                    </p>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    {CATEGORIES.map((category, index) => (
                        <Card className="group hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                            <CardContent className="p-6">
                                <div className="aspect-square mb-4 overflow-hidden rounded-lg">
                                    <img
                                        src={category.image}
                                        alt={"cat"}
                                        className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                    />
                                </div>
                                <h3 className="text-lg font-semibold mb-2 group-hover:text-primary transition-colors">
                                    {category.name}
                                </h3>
                                <p className="text-sm text-muted-foreground text-pretty">
                                    {category.description}
                                </p>
                            </CardContent>
                        </Card>
                    ))}
                </div>
            </div>
        </div>
    );
}
