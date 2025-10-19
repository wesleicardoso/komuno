<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';

const props = defineProps({
    pageTitle: String,
    items: Array,
});

const selectedText = ref('Toque num cartão para falar');
const utterance = ref(null);

onMounted(() => {
    utterance.value = new SpeechSynthesisUtterance();
    utterance.value.lang = 'pt-BR';
    utterance.value.rate = 0.9;
});

const selectItem = (item) => {
    selectedText.value = item.text;
    speakText(item.text);
};

const speakText = (textToSpeak) => {
    if (utterance.value) {
        window.speechSynthesis.cancel();
        utterance.value.text = textToSpeak;
        window.speechSynthesis.speak(utterance.value);
    }
};
</script>

<template>
    <Head :title="pageTitle" />

    <AuthenticatedLayout>
        <!-- Fundo principal com o novo tom de lavanda -->
        <div class="bg-violet-50 min-h-screen">
            <div class="max-w-4xl mx-auto p-4 sm:p-6">
                
                <header class="text-center mb-6">
                    <Link :href="route('dashboard')" class="text-violet-600 hover:text-violet-800 mb-4 inline-block font-medium">&larr; Voltar</Link>
                    <h1 class="text-4xl font-bold text-violet-900">{{ pageTitle }}</h1>
                </header>
                
                <!-- "Balão de fala" com novo estilo -->
                <div class="bg-violet-100 border border-violet-200 rounded-2xl shadow-sm p-4 mb-6 min-h-[80px] flex items-center justify-center text-center">
                    <h2 class="text-3xl font-semibold text-violet-800">{{ selectedText }}</h2>
                </div>

                <main v-if="items.length > 0" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 sm:gap-6">
                    <div v-for="item in items" :key="item.id || item.text" class="relative">
                        <!-- Cartões redesenhados para voltar a exibir imagens -->
                        <button 
                            @click="selectItem(item)"
                            class="w-full h-full bg-white p-2 rounded-2xl border flex flex-col items-center justify-center text-center transition-transform duration-200 ease-in-out hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-violet-500 aspect-square"
                        >
                            <!-- A tag de imagem está de volta e usa item.image -->
                            <img :src="item.image" :alt="item.text" class="w-24 h-24 object-cover rounded-lg mb-2">
                            <span class="font-semibold text-slate-700 flex-1">{{ item.text }}</span>
                        </button>

                        <!-- Botão de editar continua funcional -->
                        <Link
                            v-if="item.is_custom"
                            :href="route('custom.edit', item.id)"
                            class="absolute top-2 right-2 bg-white/80 backdrop-blur-sm rounded-full p-1.5 text-violet-600 hover:text-violet-900 hover:bg-white transition"
                            aria-label="Editar Frase"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 256 256"><path d="M227.31,73.37,182.63,28.68a16,16,0,0,0-22.63,0L36.69,152A15.86,15.86,0,0,0,32,163.31V208a16,16,0,0,0,16,16H92.69A15.86,15.86,0,0,0,104,219.31L227.31,96a16,16,0,0,0,0-22.63ZM92.69,208H48V163.31l88-88L180.69,120ZM192,108.68,147.31,64l24-24L216,84.68Z"></path></svg>
                        </Link>
                    </div>
                </main>
                
                <div v-else class="text-center bg-white rounded-2xl p-8 shadow-md">
                     <p class="text-slate-600 text-lg">Ainda não há frases aqui. Crie uma nova!</p>
                     <Link :href="route('custom.create')" class="mt-4 inline-block bg-violet-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-violet-700">
                         Criar Frase
                     </Link>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>

