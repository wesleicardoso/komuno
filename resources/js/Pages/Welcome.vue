<script setup>
import { Head, Link } from '@inertiajs/vue3';
import Logo from '@images/image.png'; // Importa a sua logo

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <Head title="Bem-vindo a Komuno" />
    <!-- Fundo com gradiente mais suave -->
    <div class="bg-gradient-to-br from-violet-50 to-purple-100 text-slate-800">
        <div
            class="relative flex min-h-screen flex-col items-center justify-center selection:bg-purple-500 selection:text-white"
        >
            <div class="relative w-full max-w-2xl px-6 lg:max-w-7xl">
                
                <!-- Links de Login/Registo no canto superior direito -->
                <header v-if="canLogin" class="absolute top-0 right-0 p-6 text-right w-full">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="route('dashboard')"
                        class="rounded-md px-3 py-2 text-purple-800 ring-1 ring-transparent transition hover:text-purple-900 focus:outline-none focus-visible:ring-purple-500"
                    >
                        
                    </Link>

                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="rounded-md px-3 py-2 text-purple-800 ring-1 ring-transparent transition hover:text-purple-900 focus:outline-none focus-visible:ring-purple-500"
                        >
                            
                        </Link>

                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="ml-4 rounded-md px-3 py-2 text-purple-800 ring-1 ring-transparent transition hover:text-purple-900 focus:outline-none focus-visible:ring-purple-500"
                        >
                            
                        </Link>
                    </template>
                </header>

                <main class="mt-6 flex flex-col items-center justify-center text-center">
                    <!-- Logo Redimensionada -->
                    <img :src="Logo" class="w-60 h-60 drop-shadow-lg" alt="Komuno Logo" />
                    
                    <!-- Título e Subtítulo -->
                    <h1 class="mt-8 text-5xl font-bold tracking-tight text-violet-800 sm:text-6xl">
                        Bem-vindo ao Komuno
                    </h1>
                    <p class="mt-2 text-base leading-8 text-purple-600">
                        Uma só linguagem: a de se entender.
                    </p>

                    <!-- Botões de Ação para visitantes -->
                    <div v-if="!$page.props.auth.user" class="mt-10 flex items-center justify-center gap-x-6">
                        <Link
                            :href="route('register')"
                            class="rounded-md bg-violet-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-violet-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600"
                        >
                            Comece Agora
                        </Link>
                        <Link :href="route('login')" class="text-sm font-semibold leading-6 text-violet-800">
                            Já tenho conta <span aria-hidden="true">&rarr;</span>
                        </Link>
                    </div>

                     <!-- Botão de Ação para utilizadores autenticados -->
                    <div v-else class="mt-10">
                         <Link 
                            :href="route('dashboard')" 
                            class="rounded-md bg-violet-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-violet-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600"
                        >
                            Acessar Painel
                        </Link>
                    </div>
                </main>
            </div>
        </div>
    </div>
</template>

