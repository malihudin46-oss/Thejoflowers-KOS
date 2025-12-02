<template>
    <Head :title="$trans('welcome')" />

    <AppLayout>
        <!-- Hero Section -->
        <section class="relative h-screen flex items-center justify-center overflow-hidden">
            <!-- Background Gradient -->
            <div class="absolute inset-0 bg-gradient-korean opacity-90"></div>

            <!-- Background Image (optional) -->
            <div class="absolute inset-0">
                <img src="/images/hero-bg.jpg" alt="Hero Background" class="w-full h-full object-cover opacity-30">
            </div>

            <!-- Content -->
            <div class="relative z-10 text-center px-4">
                <div class="animate-fade-in">
                    <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold text-soft-brown mb-6">
                        {{ $trans('welcome') }}
                    </h1>
                    <p class="text-xl md:text-2xl text-soft-brown opacity-90 mb-8 max-w-3xl mx-auto">
                        {{ $trans('hero.subtitle', 'Korean-inspired floral arrangements and gifts for every special moment') }}
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <Link :href="route('products.index')"
                              class="korean-button korean-button-primary text-lg px-8 py-4">
                            {{ $trans('hero.shop_now', 'Shop Now') }}
                        </Link>
                        <Link :href="route('about')"
                              class="korean-button korean-button-outline text-lg px-8 py-4">
                            {{ $trans('hero.learn_more', 'Learn More') }}
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Decorative Elements -->
            <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
                <svg class="w-6 h-6 text-soft-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                </svg>
            </div>
        </section>

        <!-- Featured Products -->
        <section class="korean-section bg-white">
            <div class="korean-container">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-soft-brown mb-4">
                        {{ $trans('home.featured_products', 'Featured Products') }}
                    </h2>
                    <p class="text-gray-600 max-w-2xl mx-auto">
                        {{ $trans('home.featured_description', 'Handpicked selections of our most beautiful arrangements') }}
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div v-for="product in featuredProducts" :key="product.id" class="product-card">
                        <Link :href="route('products.show', product.slug)">
                            <div class="product-image relative">
                                <img :src="product.primary_image_url" :alt="product.name" class="w-full h-48 object-cover">
                                <span v-if="product.is_featured" class="korean-badge korean-badge-featured absolute top-2 left-2">
                                    {{ $trans('product.featured') }}
                                </span>
                                <span v-if="product.discount_percentage" class="korean-badge korean-badge-sale absolute top-2 right-2">
                                    -{{ product.discount_percentage }}%
                                </span>
                            </div>
                            <div class="p-4">
                                <h3 class="product-title">{{ product.name }}</h3>
                                <div class="flex items-center justify-between mt-2">
                                    <span class="product-price">{{ product.formatted_price }}</span>
                                    <span v-if="product.compare_price" class="text-sm text-gray-500 line-through">
                                        {{ product.formatted_compare_price }}
                                    </span>
                                </div>
                                <button class="korean-button korean-button-secondary w-full mt-3">
                                    {{ $trans('product.add_to_cart') }}
                                </button>
                            </div>
                        </Link>
                    </div>
                </div>

                <div class="text-center mt-8">
                    <Link :href="route('products.index')" class="korean-button korean-button-outline">
                        {{ $trans('home.view_all_products', 'View All Products') }}
                    </Link>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section class="korean-section bg-gradient-to-br from-cloud-blue to-sky-blue-light">
            <div class="korean-container">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="order-2 lg:order-1">
                        <img src="/images/about-us.jpg" alt="About Thejoflowers" class="rounded-2xl shadow-xl">
                    </div>
                    <div class="order-1 lg:order-2">
                        <h2 class="text-3xl md:text-4xl font-bold text-soft-brown mb-6">
                            {{ $trans('about.title') }}
                        </h2>
                        <p class="text-gray-700 mb-6">
                            {{ $trans('home.about_description', 'Thejoflowers brings the elegance and beauty of Korean floral design to Indonesia. Each arrangement is carefully crafted to convey emotions and create lasting memories.') }}
                        </p>
                        <div class="grid grid-cols-2 gap-6 mb-8">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-sky-blue mb-2">1000+</div>
                                <div class="text-gray-600">{{ $trans('home.happy_customers', 'Happy Customers') }}</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-sky-blue mb-2">50+</div>
                                <div class="text-gray-600">{{ $trans('home.flower_varieties', 'Flower Varieties') }}</div>
                            </div>
                        </div>
                        <Link :href="route('about')" class="korean-button korean-button-primary">
                            {{ $trans('about.story', 'Our Story') }}
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <!-- Categories -->
        <section class="korean-section bg-white">
            <div class="korean-container">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-soft-brown mb-4">
                        {{ $trans('categories.title', 'Shop by Category') }}
                    </h2>
                    <p class="text-gray-600 max-w-2xl mx-auto">
                        {{ $trans('categories.description', 'Find the perfect arrangement for any occasion') }}
                    </p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    <Link v-for="category in categories" :key="category.id"
                          :href="route('categories.show', category.slug)"
                          class="group">
                        <div class="korean-card text-center p-6 hover:transform hover:scale-105 transition-all duration-300">
                            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-korean rounded-full flex items-center justify-center">
                                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 2a1 1 0 011 1v1.323l3.954 1.582 1.599-.8a1 1 0 01.894 1.79l-1.233.616 1.738 5.42a1 1 0 01-.285 1.05A3.989 3.989 0 0115 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.715-5.349L11 6.477V16h2a1 1 0 110 2H7a1 1 0 110-2h2V6.477L6.237 7.582l1.715 5.349a1 1 0 01-.285 1.05A3.989 3.989 0 015 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.738-5.42-1.233-.617a1 1 0 01.894-1.788l1.599.799L9 4.323V3a1 1 0 011-1z" />
                                </svg>
                            </div>
                            <h3 class="font-semibold text-soft-brown group-hover:text-sky-blue transition-colors">
                                {{ category.name }}
                            </h3>
                            <p class="text-sm text-gray-600 mt-1">
                                {{ category.products_count || 0 }} {{ $trans('products') }}
                            </p>
                        </div>
                    </Link>
                </div>
            </div>
        </section>

        <!-- Testimonials -->
        <section class="korean-section bg-gradient-to-br from-warm-beige to-white">
            <div class="korean-container">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-soft-brown mb-4">
                        {{ $trans('home.testimonials', 'What Our Customers Say') }}
                    </h2>
                    <p class="text-gray-600 max-w-2xl mx-auto">
                        {{ $trans('home.testimonials_description', 'Real stories from real customers') }}
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div v-for="testimonial in testimonials" :key="testimonial.id" class="korean-card p-6">
                        <div class="flex items-center mb-4">
                            <img :src="testimonial.avatar" :alt="testimonial.name" class="w-12 h-12 rounded-full mr-3">
                            <div>
                                <h4 class="font-semibold text-soft-brown">{{ testimonial.name }}</h4>
                                <div class="flex text-yellow-400">
                                    <svg v-for="i in 5" :key="i" class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-600 italic">"{{ testimonial.message }}"</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="korean-section bg-gradient-korean text-center">
            <div class="korean-container">
                <h2 class="text-3xl md:text-4xl font-bold text-soft-brown mb-4">
                    {{ $trans('home.cta_title', 'Ready to Brighten Someone\'s Day?') }}
                </h2>
                <p class="text-xl text-soft-brown opacity-90 mb-8 max-w-2xl mx-auto">
                    {{ $trans('home.cta_description', 'Browse our collection and find the perfect arrangement for your special occasion') }}
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <Link :href="route('products.index')" class="korean-button bg-white text-soft-brown hover:bg-gray-100">
                        {{ $trans('home.cta_shop', 'Shop Now') }}
                    </Link>
                    <Link :href="route('contact')" class="korean-button korean-button-outline">
                        {{ $trans('home.cta_contact', 'Contact Us') }}
                    </Link>
                </div>
            </div>
        </section>
    </AppLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

// Sample data - in real app this would come from props
const featuredProducts = [
    {
        id: 1,
        name: 'Spring Bouquet',
        slug: 'spring-bouquet',
        price: 299000,
        formatted_price: 'IDR 299.000',
        compare_price: 399000,
        formatted_compare_price: 'IDR 399.000',
        discount_percentage: 25,
        is_featured: true,
        primary_image_url: '/images/products/spring-bouquet.jpg',
    },
    {
        id: 2,
        name: 'Rose Romance',
        slug: 'rose-romance',
        price: 450000,
        formatted_price: 'IDR 450.000',
        is_featured: true,
        primary_image_url: '/images/products/rose-romance.jpg',
    },
    {
        id: 3,
        name: 'Korean Garden',
        slug: 'korean-garden',
        price: 550000,
        formatted_price: 'IDR 550.000',
        is_featured: true,
        primary_image_url: '/images/products/korean-garden.jpg',
    },
    {
        id: 4,
        name: 'Sweet Memories',
        slug: 'sweet-memories',
        price: 350000,
        formatted_price: 'IDR 350.000',
        is_featured: true,
        primary_image_url: '/images/products/sweet-memories.jpg',
    },
];

const categories = [
    { id: 1, name: 'Wedding', slug: 'wedding', products_count: 25 },
    { id: 2, name: 'Birthday', slug: 'birthday', products_count: 18 },
    { id: 3, name: 'Anniversary', slug: 'anniversary', products_count: 15 },
    { id: 4, name: 'Sympathy', slug: 'sympathy', products_count: 12 },
    { id: 5, name: 'Congratulations', slug: 'congratulations', products_count: 20 },
    { id: 6, name: 'Get Well', slug: 'get-well', products_count: 10 },
    { id: 7, name: 'Love & Romance', slug: 'love-romance', products_count: 22 },
    { id: 8, name: 'Thank You', slug: 'thank-you', products_count: 16 },
];

const testimonials = [
    {
        id: 1,
        name: 'Sarah Kim',
        avatar: '/images/avatars/sarah.jpg',
        message: 'Beautiful arrangements and excellent service! My wife loved the anniversary flowers.',
    },
    {
        id: 2,
        name: 'Michael Lee',
        avatar: '/images/avatars/michael.jpg',
        message: 'The quality and freshness of the flowers exceeded my expectations. Highly recommend!',
    },
    {
        id: 3,
        name: 'Jessica Park',
        avatar: '/images/avatars/jessica.jpg',
        message: 'Perfect for my friend\'s wedding. The Korean-style arrangements were unique and stunning.',
    },
];
</script>