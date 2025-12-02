import './bootstrap';
import { createApp, h } from 'vue';
import { createInertiaApp, Link, Head } from '@inertiajs/vue3';
import { InertiaProgress } from '@inertiajs/progress';

// Import global components
import LanguageSwitcher from './Components/LanguageSwitcher.vue';
import NotificationToast from './Components/NotificationToast.vue';
import LoadingSpinner from './Components/LoadingSpinner.vue';

// Import Alpine.js for interactive components
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

const appName = import.meta.env.VITE_APP_NAME || 'Thejoflowers';

createInertiaApp({
    resolve: (name) => {
        const pages = import.meta.glob('./Pages/**/*.vue', { eager: true });
        return pages[`./Pages/${name}.vue`];
    },
    title: (title) => `${title} - ${appName}`,
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) })
            .use(plugin)
            .component('Link', Link)
            .component('Head', Head)
            .component('LanguageSwitcher', LanguageSwitcher)
            .component('NotificationToast', NotificationToast)
            .component('LoadingSpinner', LoadingSpinner);

        // Global properties
        app.config.globalProperties.$route = route;
        app.config.globalProperties.$trans = (key, replace = {}) => {
            let translation = window.translations?.[key] || key;

            Object.keys(replace).forEach(key => {
                translation = translation.replace(`:${key}`, replace[key]);
            });

            return translation;
        };

        app.mount(el);
    },
});

// Initialize Inertia progress bar
InertiaProgress.init({
    color: '#A7D8F0', // Sky Blue from our theme
    showSpinner: true,
    delay: 250,
});
