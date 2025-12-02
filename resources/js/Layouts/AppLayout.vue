<template>
    <div class="min-h-screen bg-gradient-to-br from-white via-cloud-blue-light to-warm-beige-light">
        <!-- Navigation -->
        <nav class="korean-nav">
            <div class="korean-container">
                <div class="flex items-center justify-between h-16">
                    <!-- Logo -->
                    <div class="flex items-center">
                        <Link :href="route('home')" class="flex items-center space-x-2">
                            <div class="w-8 h-8 bg-gradient-korean rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 2a1 1 0 011 1v1.323l3.954 1.582 1.599-.8a1 1 0 01.894 1.79l-1.233.616 1.738 5.42a1 1 0 01-.285 1.05A3.989 3.989 0 0115 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.715-5.349L11 6.477V16a1 1 0 11-2 0V6.477L6.237 7.582l1.715 5.349a1 1 0 01-.285 1.05A3.989 3.989 0 015 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.738-5.42-1.233-.617a1 1 0 01.894-1.788l1.599.799L9 4.323V3a1 1 0 011-1z"/>
                                </svg>
                            </div>
                            <span class="text-xl font-bold text-soft-brown">Thejoflowers</span>
                        </Link>
                    </div>

                    <!-- Desktop Navigation -->
                    <div class="hidden md:flex items-center space-x-8">
                        <Link :href="route('home')" class="korean-nav-link" :class="{ 'korean-nav-link-active': route().current('home') }">
                            {{ $trans('nav.home') }}
                        </Link>
                        <Link :href="route('about')" class="korean-nav-link" :class="{ 'korean-nav-link-active': route().current('about') }">
                            {{ $trans('nav.about') }}
                        </Link>
                        <Link :href="route('products.index')" class="korean-nav-link" :class="{ 'korean-nav-link-active': route().current('products.*') }">
                            {{ $trans('nav.products') }}
                        </Link>
                        <Link :href="route('gallery')" class="korean-nav-link" :class="{ 'korean-nav-link-active': route().current('gallery') }">
                            {{ $trans('nav.gallery') }}
                        </Link>
                        <Link :href="route('contact')" class="korean-nav-link" :class="{ 'korean-nav-link-active': route().current('contact') }">
                            {{ $trans('nav.contact') }}
                        </Link>
                    </div>

                    <!-- Right side items -->
                    <div class="flex items-center space-x-4">
                        <!-- Language Switcher -->
                        <LanguageSwitcher />

                        <!-- Search -->
                        <button class="p-2 text-soft-brown hover:text-sky-blue transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>

                        <!-- Cart -->
                        <Link :href="route('cart.index')" class="p-2 text-soft-brown hover:text-sky-blue transition-colors relative">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            <span v-if="cartCount > 0" class="absolute -top-1 -right-1 bg-coral-peach text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                {{ cartCount }}
                            </span>
                        </Link>

                        <!-- User Menu -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="p-2 text-soft-brown hover:text-sky-blue transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </button>

                            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50">
                                <template v-if="$page.props.auth.user">
                                    <Link :href="route('profile.show')" class="block px-4 py-2 text-soft-brown hover:bg-cloud-blue">
                                        {{ $trans('nav.profile') }}
                                    </Link>
                                    <Link :href="route('orders.index')" class="block px-4 py-2 text-soft-brown hover:bg-cloud-blue">
                                        {{ $trans('nav.orders') }}
                                    </Link>
                                    <div class="border-t border-cloud-blue my-2"></div>
                                    <Link :href="route('logout')" method="post" class="block px-4 py-2 text-soft-brown hover:bg-cloud-blue">
                                        {{ $trans('nav.logout') }}
                                    </Link>
                                </template>
                                <template v-else>
                                    <Link :href="route('login')" class="block px-4 py-2 text-soft-brown hover:bg-cloud-blue">
                                        {{ $trans('nav.login') }}
                                    </Link>
                                    <Link :href="route('register')" class="block px-4 py-2 text-soft-brown hover:bg-cloud-blue">
                                        {{ $trans('nav.register') }}
                                    </Link>
                                </template>
                            </div>
                        </div>

                        <!-- Mobile menu button -->
                        <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 text-soft-brown">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path v-if="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Navigation -->
            <div v-show="mobileMenuOpen" class="md:hidden bg-white border-t border-cloud-blue">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <Link :href="route('home')" class="block px-3 py-2 text-soft-brown hover:bg-cloud-blue rounded-md">
                        {{ $trans('nav.home') }}
                    </Link>
                    <Link :href="route('about')" class="block px-3 py-2 text-soft-brown hover:bg-cloud-blue rounded-md">
                        {{ $trans('nav.about') }}
                    </Link>
                    <Link :href="route('products.index')" class="block px-3 py-2 text-soft-brown hover:bg-cloud-blue rounded-md">
                        {{ $trans('nav.products') }}
                    </Link>
                    <Link :href="route('gallery')" class="block px-3 py-2 text-soft-brown hover:bg-cloud-blue rounded-md">
                        {{ $trans('nav.gallery') }}
                    </Link>
                    <Link :href="route('contact')" class="block px-3 py-2 text-soft-brown hover:bg-cloud-blue rounded-md">
                        {{ $trans('nav.contact') }}
                    </Link>
                </div>
            </div>
        </nav>

        <!-- Flash Messages -->
        <div v-if="$page.props.flash.success" class="korean-alert korean-alert-success mx-4 mt-4">
            {{ $page.props.flash.success }}
        </div>
        <div v-if="$page.props.flash.error" class="korean-alert korean-alert-error mx-4 mt-4">
            {{ $page.props.flash.error }}
        </div>

        <!-- Main Content -->
        <main>
            <slot />
        </main>

        <!-- Footer -->
        <footer class="korean-footer">
            <div class="korean-container">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <!-- Company Info -->
                    <div>
                        <div class="flex items-center space-x-2 mb-4">
                            <div class="w-6 h-6 bg-white rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-soft-brown" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 2a1 1 0 011 1v1.323l3.954 1.582 1.599-.8a1 1 0 01.894 1.79l-1.233.616 1.738 5.42a1 1 0 01-.285 1.05A3.989 3.989 0 0115 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.715-5.349L11 6.477V16a1 1 0 11-2 0V6.477L6.237 7.582l1.715 5.349a1 1 0 01-.285 1.05A3.989 3.989 0 015 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.738-5.42-1.233-.617a1 1 0 01.894-1.788l1.599.799L9 4.323V3a1 1 0 011-1z"/>
                                </svg>
                            </div>
                            <span class="text-white font-semibold">Thejoflowers</span>
                        </div>
                        <p class="text-white/80 text-sm">
                            {{ $trans('footer.description') }}
                        </p>
                    </div>

                    <!-- Quick Links -->
                    <div>
                        <h3 class="text-white font-semibold mb-4">{{ $trans('footer.quick_links') }}</h3>
                        <ul class="space-y-2">
                            <li><Link href="#" class="text-white/80 hover:text-white text-sm">{{ $trans('nav.about') }}</Link></li>
                            <li><Link href="#" class="text-white/80 hover:text-white text-sm">{{ $trans('nav.products') }}</Link></li>
                            <li><Link href="#" class="text-white/80 hover:text-white text-sm">{{ $trans('nav.contact') }}</Link></li>
                        </ul>
                    </div>

                    <!-- Customer Service -->
                    <div>
                        <h3 class="text-white font-semibold mb-4">{{ $trans('footer.customer_service') }}</h3>
                        <ul class="space-y-2">
                            <li><Link href="#" class="text-white/80 hover:text-white text-sm">{{ $trans('footer.shipping_info') }}</Link></li>
                            <li><Link href="#" class="text-white/80 hover:text-white text-sm">{{ $trans('footer.returns') }}</Link></li>
                            <li><Link href="#" class="text-white/80 hover:text-white text-sm">{{ $trans('footer.faq') }}</Link></li>
                        </ul>
                    </div>

                    <!-- Contact -->
                    <div>
                        <h3 class="text-white font-semibold mb-4">{{ $trans('footer.contact_us') }}</h3>
                        <div class="space-y-2 text-white/80 text-sm">
                            <p>{{ $trans('footer.email') }}: hello@thejoflowers.com</p>
                            <p>{{ $trans('footer.phone') }}: +62 812-3456-7890</p>
                            <div class="flex space-x-3 mt-4">
                                <a href="#" class="text-white hover:text-sky-blue-light transition-colors">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                    </svg>
                                </a>
                                <a href="#" class="text-white hover:text-sky-blue-light transition-colors">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                    </svg>
                                </a>
                                <a href="#" class="text-white hover:text-sky-blue-light transition-colors">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zM5.838 12a6.162 6.162 0 1112.324 0 6.162 6.162 0 01-12.324 0zM12 16a4 4 0 110-8 4 4 0 010 8zm4.965-10.405a1.44 1.44 0 112.881.001 1.44 1.44 0 01-2.881-.001z"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-white/20 mt-8 pt-8 text-center text-white/60 text-sm">
                    <p>&copy; 2024 Thejoflowers. {{ $trans('footer.rights') }}</p>
                </div>
            </div>
        </footer>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import LanguageSwitcher from '@/Components/LanguageSwitcher.vue';

const page = usePage();
const mobileMenuOpen = ref(false);

const cartCount = computed(() => {
    return page.props.cart?.items?.reduce((total, item) => total + item.quantity, 0) || 0;
});
</script>