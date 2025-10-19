<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import Logo from '@images/image.png';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Register" />

        <img :src="Logo"></img>
        <div class="flex flex-col items-center">
            <h1 class='text-2xl font-medium text-center text-slate-800'>
                Crie sua conta
            </h1>
            <h2 class="mt-2 text-lg text-center text-slate-600">
                É rápido e fácil.
            </h2>
        </div>

        <form @submit.prevent="submit" class="mt-8">
            <div>
                <InputLabel for="name" value="Nome" class="text-slate-700" />

                <TextInput
                    id="name"
                    type="text"
                    class="mt-1 block w-full focus:border-indigo-500 focus:ring-indigo-500"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                />

                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div class="mt-4">
                <InputLabel for="email" value="Email" class="text-slate-700" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full focus:border-indigo-500 focus:ring-indigo-500"
                    v-model="form.email"
                    required
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-4">
                <InputLabel for="password" value="Senha" class="text-slate-700" />

                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full focus:border-indigo-500 focus:ring-indigo-500"
                    v-model="form.password"
                    required
                    autocomplete="new-password"
                />

                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="mt-4">
                <InputLabel
                    for="password_confirmation"
                    value="Confirmar Senha"
                    class="text-slate-700"
                />

                <TextInput
                    id="password_confirmation"
                    type="password"
                    class="mt-1 block w-full focus:border-indigo-500 focus:ring-indigo-500"
                    v-model="form.password_confirmation"
                    required
                    autocomplete="new-password"
                />

                <InputError
                    class="mt-2"
                    :message="form.errors.password_confirmation"
                />
            </div>

            <!-- 
                MUDANÇA: Bloco de Ações Centralizado e Estilizado
            -->
            <div class="flex flex-col items-center mt-8 space-y-4">
                <PrimaryButton
                    class="w-full sm:w-1/2 justify-center py-3 bg-indigo-600 hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-800 focus:ring-indigo-500"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Registrar
                </PrimaryButton>

                 <Link
                    :href="route('login')"
                    class="rounded-md text-sm text-indigo-600 hover:text-indigo-800 underline focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                >
                    Já possui uma conta?
                </Link>
            </div>
        </form>
    </GuestLayout>
</template>