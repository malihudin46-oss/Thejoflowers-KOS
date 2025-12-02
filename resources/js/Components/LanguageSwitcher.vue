<template>
    <div class="relative" x-data="{ open: false }">
        <button @click="open = !open"
                class="flex items-center space-x-1 p-2 bg-white rounded-full shadow-lg hover:shadow-xl transition-shadow">
            <svg class="w-4 h-4 text-soft-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" />
            </svg>
            <span class="text-sm font-medium text-soft-brown uppercase">{{ currentLocale }}</span>
        </button>

        <div x-show="open"
             @click.away="open = false"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform scale-95"
             x-transition:enter-end="opacity-100 transform scale-100"
             x-transition:leave="transition ease-in duration-75"
             x-transition:leave-start="opacity-100 transform scale-100"
             x-transition:leave-end="opacity-0 transform scale-95"
             class="absolute bottom-full mb-2 right-0 w-40 bg-white rounded-lg shadow-xl z-50">

            <div class="py-1">
                <button v-for="locale in locales"
                        :key="locale.code"
                        @click="switchLanguage(locale.code)"
                        :class="{ 'bg-sky-blue-light text-soft-brown': locale.code === currentLocale }"
                        class="flex items-center space-x-3 w-full px-4 py-2 text-sm text-gray-700 hover:bg-sky-blue-light hover:text-soft-brown transition-colors">
                    <span class="text-lg">{{ locale.flag }}</span>
                    <span>{{ locale.name }}</span>
                    <svg v-if="locale.code === currentLocale" class="w-4 h-4 text-sky-blue ml-auto" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();

const currentLocale = computed(() => page.props.locale || 'id');

const locales = ref([
    {
        code: 'id',
        name: 'Indonesia',
        flag: '🇮🇩',
    },
    {
        code: 'en',
        name: 'English',
        flag: '🇺🇸',
    },
]);

const switchLanguage = (localeCode) => {
    // Create form data
    const formData = new FormData();
    formData.append('locale', localeCode);

    // Make request to change language
    fetch(route('language.switch'), {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Reload the page to apply new language
            window.location.reload();
        }
    })
    .catch(error => {
        console.error('Error switching language:', error);
    });
};
</script>