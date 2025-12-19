import { Card, CardContent } from "@/components/ui/card";
import { Award, Clock, Headphones, Shield, Star, Truck } from "lucide-react";

export default function WhyChoose() {
    const features = [
        {
            icon: Shield,
            title: "Kualitas Terjamin",
            description:
                "Semua beras telah melalui proses quality control ketat untuk memastikan kualitas terbaik",
        },
        {
            icon: Truck,
            title: "Pengiriman Cepat",
            description:
                "Pengiriman same day untuk area Jakarta dan 1-3 hari untuk luar kota",
        },
        {
            icon: Star,
            title: "Harga Terbaik",
            description:
                "Harga kompetitif dengan sistem grosir yang menguntungkan untuk pembelian dalam jumlah besar",
        },
        {
            icon: Headphones,
            title: "Customer Service 24/7",
            description:
                "Tim customer service siap membantu Anda kapan saja melalui WhatsApp dan telepon",
        },
        {
            icon: Award,
            title: "Berpengalaman",
            description:
                "Lebih dari 10 tahun pengalaman dalam industri beras dengan ribuan pelanggan puas",
        },
        {
            icon: Clock,
            title: "Stok Selalu Ada",
            description:
                "Sistem inventory yang baik memastikan stok beras selalu tersedia untuk kebutuhan Anda",
        },
    ];
    return (
        <section className="py-16 bg-background">
            <div className="container mx-auto px-4">
                <div className="text-center mb-12">
                    <h2 className="text-3xl lg:text-4xl font-bold text-balance mb-4">
                        Mengapa Memilih{" "}
                        <span className="text-primary">RiceShop?</span>
                    </h2>
                    <p className="text-lg text-muted-foreground text-pretty max-w-2xl mx-auto">
                        Kami berkomitmen memberikan pelayanan terbaik dan produk
                        berkualitas untuk kepuasan pelanggan
                    </p>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {features.map((feature, index) => (
                        <Card
                            key={index}
                            className="group hover:shadow-lg transition-all duration-300 hover:-translate-y-1"
                        >
                            <CardContent className="p-6">
                                <div className="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary/20 transition-colors">
                                    <feature.icon className="h-6 w-6 text-primary" />
                                </div>
                                <h3 className="text-lg font-semibold mb-2 group-hover:text-primary transition-colors">
                                    {feature.title}
                                </h3>
                                <p className="text-sm text-muted-foreground text-pretty">
                                    {feature.description}
                                </p>
                            </CardContent>
                        </Card>
                    ))}
                </div>
            </div>
        </section>
    );
}
