import { createInertiaApp } from '@inertiajs/vue3';
import Layout from './Layouts/Layout.vue';



const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    progress: {
        color: 'green',
        showSpinner: true
    },
    layout: () => Layout,

});
