<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

// Lista de ícones pré-definidos para escolha
const icons = [
    { name: 'Casa', svg: '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 256 256"><path d="M152,216V168a8,8,0,0,0-8-8H112a8,8,0,0,0-8,8v48a8,8,0,0,1-8,8H48a8,8,0,0,1-8-8V115.54a8,8,0,0,1,2.42-5.63l80-80.19a8,8,0,0,1,11.16,0l80,80.19A8,8,0,0,1,216,115.54V216a8,8,0,0,1-8,8H160A8,8,0,0,1,152,216Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></path></svg>' },
    { name: 'Escola', svg: '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 256 256"><path d="M224,95.2V208a8,8,0,0,1-8,8H40a8,8,0,0,1-8-8V95.22a8,8,0,0,1,2.62-5.91l88-72.12a8,8,0,0,1,10.76,0l88,72.12A8,8,0,0,1,224,95.2Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></path></svg>' },
    { name: 'Hospital', svg: '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 256 256"><path d="M216,88H40a8,8,0,0,0-8,8V208a8,8,0,0,0,8,8H216a8,8,0,0,0,8-8V96A8,8,0,0,0,216,88Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></path><path d="M168,88V48a16,16,0,0,0-16-16H104A16,16,0,0,0,88,48V88" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></path><line x1="128" y1="136" x2="128" y2="168" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></line><line x1="144" y1="152" x2="112" y2="152" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></line></svg>' },
    { name: 'Mercado', svg: '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 256 256"><path d="M62.63,85.18,48,184H208L193.37,85.18a16,16,0,0,0-15.83-13.18H78.46A16,16,0,0,0,62.63,85.18Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></path><path d="M88,104V64a40,40,0,0,1,80,0v40" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></path></svg>' },
    { name: 'Transporte', svg: '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 256 256"><path d="M184,176H160a8,8,0,0,1-8-8V104a8,8,0,0,1,8-8h24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></path><circle cx="68" cy="180" r="20" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></circle><circle cx="188" cy="180" r="20" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></circle><path d="M208,180h24a8,8,0,0,0,8-8V104a8,8,0,0,0-8-8H40a8,8,0,0,0-8,8v64a8,8,0,0,0,8,8H48" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></path><path d="M152,96H40a8,8,0,0,0-8,8v40" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></path></svg>' },
    { name: 'Restaurante', svg: '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 256 256"><line x1="128" y1="224" x2="128" y2="168" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></line><line x1="88" y1="224" x2="168" y2="224" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></line><path d="M208,168H48a16,16,0,0,1-16-16V48A16,16,0,0,1,48,32H208a16,16,0,0,1,16,16v104A16,16,0,0,1,208,168Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></path><line x1="88" y1="80" x2="168" y2="80" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></line></svg>' },
    { name: 'Lazer', svg: '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 256 256"><path d="M228,104a8,8,0,0,1-10.61,7.14l-42-17.5a8,8,0,0,1,0-14.28l42-17.5a8,8,0,0,1,10.61,7.14Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></path><path d="M139.75,72.3,164,62.19a8,8,0,0,1,9.8,1.44l16.1,20.81a8,8,0,0,1-1.45,11.24L164,116" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></path><path d="M164,62.19S128,48,108,48a40,40,0,0,0-28,72.3" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></path><path d="M80,120.3a40,40,0,0,0,28,72.3c20,0,56-14.19,56-14.19" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></path><path d="M164,116l24.45,20.37a8,8,0,0,1,1.45,11.24L173.8,168.42a8,8,0,0,1-9.8,1.44L140,161.7" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></path><path d="M28,152a8,8,0,0,0,10.61-7.14l42-17.5a8,8,0,0,0,0-14.28l-42-17.5A8,8,0,0,0,28,104Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></path></svg>' },
    { name: 'Estrela', svg: '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 256 256"><path d="M239.2,97.41a16,16,0,0,0-13.81-8.76l-58.63-3.32-23.44-55.36a16,16,0,0,0-29.13,0L90.75,85.33l-58.63,3.32A16,16,0,0,0,18.3,112.59l45.23,39.4-13.51,58.08a16,16,0,0,0,23.64,17.36L128,203.2l54.34,34.23a16,16,0,0,0,23.64-17.36l-13.51-58.08,45.23-39.4a16,16,0,0,0,5.49-15.18Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></path></svg>' },
];

const form = useForm({
    name: '',
    icon_svg: icons[0].svg, // Define o primeiro ícone como padrão
    color_classes: 'bg-blue-100 text-blue-800 border-blue-200',
});

const colorOptions = [
    { name: 'Azul', classes: 'bg-blue-100 text-blue-800 border-blue-200' },
    { name: 'Rosa', classes: 'bg-rose-100 text-rose-800 border-rose-200' },
    { name: 'Vermelho', classes: 'bg-red-100 text-red-800 border-red-200' },
    { name: 'Ciano', classes: 'bg-cyan-100 text-cyan-800 border-cyan-200' },
    { name: 'Cinza', classes: 'bg-slate-100 text-slate-800 border-slate-200' },
    { name: 'Amarelo', classes: 'bg-amber-100 text-amber-800 border-amber-200' },
    { name: 'Violeta', classes: 'bg-violet-100 text-violet-800 border-violet-200' },
    { name: 'Verde', classes: 'bg-green-100 text-green-800 border-green-200' },
];

const submit = () => {
    form.post(route('locations.store'));
};
</script>

<template>
    <Head title="Criar Local" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

                <!-- Secção de Pré-visualização no Topo -->
                <div class="flex flex-col items-center justify-center mb-8">
                    <h2 class="text-2xl font-semibold text-gray-800">Pré-visualização</h2>
                    <div class="w-40 h-40 mt-4">
                        <div
                           class="w-full h-full p-4 rounded-2xl border flex flex-col items-center justify-center text-center transition-all"
                           :class="form.color_classes"
                       >
                           <div v-html="form.icon_svg" class="inline-block"></div>
                           <span class="block mt-2 font-semibold text-lg">{{ form.name || 'Nome' }}</span>
                       </div>
                    </div>
                </div>
                
                <!-- Formulário num Cartão Único -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 md:p-8 text-gray-900">
                        <header>
                            <h2 class="text-2xl font-medium text-gray-900">Personalize o seu Local</h2>
                            <p class="mt-1 text-sm text-gray-600">
                                Escolha um nome, cor e ícone para o novo botão.
                            </p>
                        </header>

                        <form @submit.prevent="submit" class="mt-6 space-y-6">
                            <div>
                                <InputLabel for="name" value="Nome do Local" />
                                <TextInput id="name" type="text" class="mt-1 block w-full" v-model="form.name" required />
                                <InputError class="mt-2" :message="form.errors.name" />
                            </div>
                            
                            <div>
                                <InputLabel value="Cor do Cartão" />
                                <div class="mt-2 grid grid-cols-4 gap-2">
                                    <label v-for="color in colorOptions" :key="color.classes" class="cursor-pointer">
                                        <input type="radio" :value="color.classes" v-model="form.color_classes" class="sr-only" />
                                        <div 
                                            class="w-full h-10 rounded-md flex items-center justify-center text-xs font-bold transition-all"
                                            :class="[color.classes, { 'ring-2 ring-offset-2 ring-indigo-500': form.color_classes === color.classes }]"
                                        >
                                            {{ color.name }}
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div>
                                <InputLabel value="Ícone" />
                                <div class="mt-2 grid grid-cols-6 gap-2">
                                    <label v-for="icon in icons" :key="icon.name" class="cursor-pointer">
                                        <input type="radio" :value="icon.svg" v-model="form.icon_svg" class="sr-only" />
                                        <div
                                            class="w-full h-14 flex items-center justify-center rounded-md border bg-gray-50 transition-all"
                                            :class="{ 'ring-2 ring-indigo-500 bg-indigo-50 border-indigo-300 text-indigo-700': form.icon_svg === icon.svg }"
                                        >
                                            <div v-html="icon.svg"></div>
                                        </div>
                                    </label>
                                </div>
                                <InputError class="mt-2" :message="form.errors.icon_svg" />
                            </div>


                            <div class="flex items-center gap-4 pt-4">
                                <PrimaryButton :disabled="form.processing">Salvar Local</PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>

