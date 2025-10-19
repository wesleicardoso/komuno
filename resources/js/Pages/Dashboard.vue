<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    locations: Array,
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <div class="p-4 sm:p-6 bg-violet-50 min-h-screen">
            <div class="max-w-4xl mx-auto">
                <header class="text-center mb-8">
                    <h1 class="text-4xl font-bold text-violet-900">Onde estamos?</h1>
                    <p class="text-violet-700 mt-2 text-lg">Escolha uma opção abaixo</p>
                </header>

                <main class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 sm:gap-6">
                    <div v-for="location in locations" :key="location.slug">
                        <Link 
                            :href="route(location.routeName, location.routeParams)"
                            class="block p-4 rounded-2xl border text-center transition-transform duration-200 ease-in-out hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-violet-500 aspect-square flex flex-col items-center justify-center"
                            :class="location.color_classes"
                        >
                            <div v-html="location.icon_svg" class="inline-block"></div>
                            <span class="block mt-2 font-semibold text-lg">{{ location.name }}</span>
                        </Link>
                    </div>
                </main>

            </div>
        </div>
    </AuthenticatedLayout>
</template>

