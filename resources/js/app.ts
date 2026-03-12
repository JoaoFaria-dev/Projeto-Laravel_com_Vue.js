import { createInertiaApp, Head, Link } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import type { DefineComponent } from 'vue';
import { createApp, h } from 'vue';
import '../css/app.css';
import { initializeTheme } from '@/composables/useAppearance';
import { ZiggyVue } from '../../vendor/tightenco/ziggy'
import Layout from './layouts/Layout.vue';


createInertiaApp({
    title: (title: string): string => `Meu aplicativo ${title}`,
    resolve: (name) =>

        resolvePageComponent(
            `./pages/${name}.vue`,
            import.meta.glob<DefineComponent>('./pages/**/*.vue'),
        ).then((module) => {
            module.default.layout = module.default.layout || Layout
            return module
        }),
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .component('Head', Head)
            .component('Link', Link)
            .mount(el);
    },
    progress: {
        color: '#fff',
        includeCSS: true,
        showSpinner: true

    },
});

// This will set light / dark mode on page load...
initializeTheme();
