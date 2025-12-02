<template>
    <footer class="korean-footer mt-16">
        <div class="korean-container">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <!-- Company Info -->
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                            <span class="text-white font-bold text-lg">T</span>
                        </div>
                        <span class="text-xl font-bold text-white">Thejoflowers</span>
                    </div>
                    <p class="text-white text-opacity-80 mb-4">
                        {{ $trans('footer.description', 'Korean-inspired floral arrangements and gifts for every special moment. Bringing beauty and joy to your life.') }}
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-white text-opacity-80 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-white text-opacity-80 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-white text-opacity-80 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zM5.838 12a6.162 6.162 0 1112.324 0 6.162 6.162 0 01-12.324 0zM12 16a4 4 0 110-8 4 4 0 010 8zm4.965-10.405a1.44 1.44 0 112.881.001 1.44 1.44 0 01-2.881-.001z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-white font-semibold mb-4">{{ $trans('footer.quick_links') }}</h3>
                    <ul class="space-y-2">
                        <li>
                            <Link :href="route('home')" class="text-white text-opacity-80 hover:text-white transition-colors">
                                {{ $trans('navigation.home') }}
                            </Link>
                        </li>
                        <li>
                            <Link :href="route('about')" class="text-white text-opacity-80 hover:text-white transition-colors">
                                {{ $trans('navigation.about') }}
                            </Link>
                        </li>
                        <li>
                            <Link :href="route('products.index')" class="text-white text-opacity-80 hover:text-white transition-colors">
                                {{ $trans('products') }}
                            </Link>
                        </li>
                        <li>
                            <Link :href="route('contact')" class="text-white text-opacity-80 hover:text-white transition-colors">
                                {{ $trans('navigation.contact') }}
                            </Link>
                        </li>
                    </ul>
                </div>

                <!-- Customer Service -->
                <div>
                    <h3 class="text-white font-semibold mb-4">{{ $trans('footer.customer_service') }}</h3>
                    <ul class="space-y-2">
                        <li>
                            <Link :href="route('faq')" class="text-white text-opacity-80 hover:text-white transition-colors">
                                FAQ
                            </Link>
                        </li>
                        <li>
                            <Link :href="route('shipping')" class="text-white text-opacity-80 hover:text-white transition-colors">
                                {{ $trans('footer.shipping_info') }}
                            </Link>
                        </li>
                        <li>
                            <Link :href="route('returns')" class="text-white text-opacity-80 hover:text-white transition-colors">
                                {{ $trans('footer.returns') }}
                            </Link>
                        </li>
                        <li>
                            <Link :href="route('terms')" class="text-white text-opacity-80 hover:text-white transition-colors">
                                {{ $trans('footer.terms') }}
                            </Link>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Newsletter -->
            <div class="bg-white bg-opacity-10 rounded-lg p-6 mb-8">
                <div class="max-w-2xl mx-auto text-center">
                    <h3 class="text-white font-semibold mb-2">{{ $trans('footer.newsletter') }}</h3>
                    <p class="text-white text-opacity-80 mb-4">{{ $trans('footer.newsletter_description', 'Subscribe to get special offers and updates') }}</p>
                    <form @submit.prevent="subscribeNewsletter" class="flex flex-col sm:flex-row gap-2 max-w-md mx-auto">
                        <input type="email"
                               v-model="newsletterEmail"
                               :placeholder="$trans('footer.email_placeholder', 'Enter your email')"
                               class="flex-1 px-4 py-2 rounded-lg bg-white bg-opacity-20 text-white placeholder-white placeholder-opacity-60 border border-white border-opacity-20 focus:outline-none focus:ring-2 focus:ring-white focus:bg-opacity-30">
                        <button type="submit"
                                class="px-6 py-2 bg-white text-soft-brown rounded-lg font-medium hover:bg-gray-100 transition-colors">
                            {{ $trans('footer.subscribe') }}
                        </button>
                    </form>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="border-t border-white border-opacity-20 pt-6">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-white text-opacity-80 text-sm mb-2 md:mb-0">
                        © {{ new Date().getFullYear() }} Thejoflowers. {{ $trans('footer.all_rights_reserved') }}.
                    </p>
                    <div class="flex space-x-4">
                        <Link :href="route('privacy')" class="text-white text-opacity-80 hover:text-white text-sm transition-colors">
                            {{ $trans('footer.privacy') }}
                        </Link>
                        <Link :href="route('terms')" class="text-white text-opacity-80 hover:text-white text-sm transition-colors">
                            {{ $trans('footer.terms') }}
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</template>

<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const newsletterEmail = ref('');

const subscribeNewsletter = () => {
    if (!newsletterEmail.value.trim()) {
        return;
    }

    // Here you would normally make an API call to subscribe to newsletter
    // For now, we'll just show a success message

    // Reset form
    newsletterEmail.value = '';

    // Show success notification (you could emit an event or use a notification system)
    alert('Thank you for subscribing!');
};
</script>