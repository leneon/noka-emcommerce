import FixedHeader from '../components/home/FixedHeader';
import ShopByCategory from '../components/home/Categories';
import PromoSection from '../components/home/PromoSection';
import PopularProducts from '../components/home/PopularProducts';
import Features from '../components/home/Features';
import Faq from '../components/home/Faq';
import Footer from '../components/home/Footer';
import BackToTop from '../components/home/BackToTop';

export default function HomePage() {
    return (
        <div className="w-full min-h-screen overflow-x-hidden">
            {/* Header fixe avec TopBanner intégré (scroll-aware) */}
            <FixedHeader />

            <main id="main-content">
                <ShopByCategory />
                <PromoSection />
                <PopularProducts />
                <Features />
                <Faq />
                <BackToTop />
            </main>
            <Footer />
        </div>
    );
}
