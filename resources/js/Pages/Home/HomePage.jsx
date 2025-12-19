import Category from "@/components/organisms/Category";
import Hero from "@/components/organisms/Hero";
import Product from "@/components/organisms/Product";
import WhyChoose from "@/components/organisms/WhyChoose";

export default function HomePage({ products }) {
    return (
        <div>
            <Hero />
            <Category />
            <Product products={products} />
            <WhyChoose />
        </div>
    );
}
