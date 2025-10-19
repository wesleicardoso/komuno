<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import Logo from '@images/image.png'; // Caminho do seu logo

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Log in" />

        <div class="flex flex-col items-center">
            
            <img :src="Logo" alt="Logo da Empresa" class="w-60 h-" />

            <h1 class='mt-4 text-xl font-medium text-center text-slate-800'>
                Uma só linguagem:
            </h1>
            <h2 class="text-lg text-center text-slate-600">
                a de se entender
            </h2>
        </div>

        <div v-if="status" class="mt-6 mb-4 text-sm font-medium text-green-600">
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="mt-8">
            <div>
                <InputLabel for="email" value="Email" class="text-slate-700" />

                <TextInput 
                    id="email" 
                    type="email" 
                    class="mt-1 block w-full focus:border-indigo-500 focus:ring-indigo-500" 
                    v-model="form.email" 
                    required 
                    autofocus
                    autocomplete="username" 
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-4">
                <InputLabel for="password" value="Password" class="text-slate-700" />

                <TextInput 
                    id="password" 
                    type="password" 
                    class="mt-1 block w-full focus:border-indigo-500 focus:ring-indigo-500" 
                    v-model="form.password" 
                    required
                    autocomplete="current-password" 
                />

                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="mt-4 block">
                <label class="flex items-center">
                    <Checkbox name="remember" v-model:checked="form.remember" class="text-indigo-600 focus:ring-indigo-500" />
                    <span class="ms-2 text-sm text-slate-600">Remember me</span>
                </label>
            </div>

            <div class="flex flex-col items-center mt-8 space-y-4">
                
                <PrimaryButton 
                    class="w-full sm:w-1/2 justify-center py-3 bg-indigo-600 hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-800 focus:ring-indigo-500" 
                    :class="{ 'opacity-25': form.processing }" 
                    :disabled="form.processing"
                >
                    Log in
                </PrimaryButton>
                
                <Link 
                    v-if="canResetPassword" 
                    :href="route('password.request')"
                    class="rounded-md text-sm text-indigo-600 hover:text-indigo-800 underline focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                >
                    Forgot your password?
                </Link>
            </div>
        </form>
    </GuestLayout>
</template>w