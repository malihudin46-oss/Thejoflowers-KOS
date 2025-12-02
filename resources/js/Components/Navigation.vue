<template>
    <nav class="korean-nav shadow-lg">
        <div class="korean-container">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <Link :href="route('home')" class="flex items-center space-x-2">
                        <div class="w-10 h-10 bg-gradient-korean rounded-full flex items-center justify-center">
                            <span class="text-white font-bold text-lg">T</span>
                        </div>
                        <span class="text-xl font-bold text-soft-brown">Thejoflowers</span>
                    </Link>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <Link :href="route('home')"
                          class="korean-nav-link"
                          :class="{ 'korean-nav-link-active': route().current('home') }">
                        {{ $trans('navigation.home') }}
                    </Link>

                    <div class="relative group">
                        <button class="korean-nav-link flex items-center space-x-1">
                            {{ $trans('navigation.shop') }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                            <Link :href="route('products.index')"
                                  class="block px-4 py-2 text-sm text-gray-700 hover:bg-sky-blue-light hover:text-soft-brown">
                                {{ $trans('products') }}
                            </Link>
                            <Link :href="route('categories.index')"
                                  class="block px-4 py-2 text-sm text-gray-700 hover:bg-sky-blue-light hover:text-soft-brown">
                                {{ $trans('categories') }}
                            </Link>
                        </div>
                    </div>

                    <Link :href="route('about')"
                          class="korean-nav-link"
                          :class="{ 'korean-nav-link-active': route().current('about') }">
                        {{ $trans('navigation.about') }}
                    </Link>

                    <Link :href="route('gallery')"
                          class="korean-nav-link"
                          :class="{ 'korean-nav-link-active': route().current('gallery') }">
                        {{ $trans('navigation.gallery') }}
                    </Link>

                    <Link :href="route('contact')"
                          class="korean-nav-link"
                          :class="{ 'korean-nav-link-active': route().current('contact') }">
                        {{ $trans('navigation.contact') }}
                    </Link>
                </div>

                <!-- Right Side Items -->
                <div class="flex items-center space-x-4">
                    <!-- Search -->
                    <button @click="toggleSearch" class="p-2 rounded-full hover:bg-cloud-blue-light">
                        <svg class="w-5 h-5 text-soft-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>

                    <!-- Cart -->
                    <Link :href="route('cart.index')" class="relative p-2 rounded-full hover:bg-cloud-blue-light">
                        <svg class="w-5 h-5 text-soft-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span v-if="$page.props.cart?.total_items > 0"
                              class="absolute -top-1 -right-1 bg-coral-peach text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            {{ $page.props.cart.total_items }}
                        </span>
                    </Link>

                    <!-- User Menu -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="p-2 rounded-full hover:bg-cloud-blue-light">
                            <svg class="w-5 h-5 text-soft-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </button>

                        <div x-show="open"
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform scale-95"
                             x-transition:enter-end="opacity-100 transform scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="opacity-100 transform scale-100"
                             x-transition:leave-end="opacity-0 transform scale-95"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl z-50">

                            <template v-if="$page.props.auth.user">
                                <div class="px-4 py-3 border-b border-gray-200">
                                    <p class="text-sm font-medium text-gray-900">{{ $page.props.auth.user.name }}</p>
                                    <p class="text-xs text-gray-500">{{ $page.props.auth.user.email }}</p>
                                </div>
                                <Link :href="route('profile.dashboard')"
                                      class="block px-4 py-2 text-sm text-gray-700 hover:bg-sky-blue-light hover:text-soft-brown">
                                    {{ $trans('navigation.dashboard') }}
                                </Link>
                                <Link :href="route('profile.orders')"
                                      class="block px-4 py-2 text-sm text-gray-700 hover:bg-sky-blue-light hover:text-soft-brown">
                                    {{ $trans('orders') }}
                                </Link>
                                <Link :href="route('profile.edit')"
                                      class="block px-4 py-2 text-sm text-gray-700 hover:bg-sky-blue-light hover:text-soft-brown">
                                    {{ $trans('navigation.account') }}
                                </Link>
                                <div class="border-t border-gray-200">
                                    <Link :href="route('logout')" method="post" as="button"
                                          class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-coral-peach-light hover:text-red-800">
                                        {{ $trans('logout') }}
                                    </Link>
                                </div>
                            </template>

                            <template v-else>
                                <Link :href="route('login')"
                                      class="block px-4 py-2 text-sm text-gray-700 hover:bg-sky-blue-light hover:text-soft-brown">
                                    {{ $trans('login') }}
                                </Link>
                                <Link :href="route('register')"
                                      class="block px-4 py-2 text-sm text-gray-700 hover:bg-sky-blue-light hover:text-soft-brown">
                                    {{ $trans('register') }}
                                </Link>
                            </template>
                        </div>
                    </div>

                    <!-- Mobile Menu Button -->
                    <button @click="toggleMobileMenu" class="md:hidden p-2 rounded-full hover:bg-cloud-blue-light">
                        <svg class="w-5 h-5 text-soft-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div v-show="mobileMenuOpen" class="md:hidden bg-white border-t border-gray-200">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <Link :href="route('home')"
                      class="block px-3 py-2 rounded-md text-base font-medium korean-nav-link"
                      @click="mobileMenuOpen = false">
                    {{ $trans('navigation.home') }}
                </Link>
                <Link :href="route('products.index')"
                      class="block px-3 py-2 rounded-md text-base font-medium korean-nav-link"
                      @click="mobileMenuOpen = false">
                    {{ $trans('navigation.shop') }}
                </Link>
                <Link :href="route('about')"
                      class="block px-3 py-2 rounded-md text-base font-medium korean-nav-link"
                      @click="mobileMenuOpen = false">
                    {{ $trans('navigation.about') }}
                </Link>
                <Link :href="route('gallery')"
                      class="block px-3 py-2 rounded-md text-base font-medium korean-nav-link"
                      @click="mobileMenuOpen = false">
                    {{ $trans('navigation.gallery') }}
                </Link>
                <Link :href="route('contact')"
                      class="block px-3 py-2 rounded-md text-base font-medium korean-nav-link"
                      @click="mobileMenuOpen = false">
                    {{ $trans('navigation.contact') }}
                </Link>
            </div>
        </div>

        <!-- Search Modal -->
        <div v-show="searchOpen" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-start justify-center pt-20">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4">
                <div class="p-4">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text"
                               v-model="searchQuery"
                               @keyup.enter="performSearch"
                               :placeholder="$trans('search_products')"
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-blue"
                               ref="searchInput">
                        <button @click="toggleSearch" class="p-2 hover:bg-gray-100 rounded-full">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</template>

<script setup>
import { ref, nextTick } from 'vue';
import { Link } from '@inertiajs/vue3';

const mobileMenuOpen = ref(false);
const searchOpen = ref(false);
const searchQuery = ref('');
const searchInput = ref(null);

const toggleMobileMenu = () => {
    mobileMenuOpen.value = !mobileMenuOpen.value;
};

const toggleSearch = () => {
    searchOpen.value = !searchOpen.value;
    if (searchOpen.value) {
        nextTick(() => {
            searchInput.value?.focus();
        });
    } else {
        searchQuery.value = '';
    }
};

const performSearch = () => {
    if (searchQuery.value.trim()) {
        window.location.href = route('products.search', { q: searchQuery.value });
    }
};
</script>