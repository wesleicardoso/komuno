<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    locations: Array,
});

const form = useForm({
    text: '',
    image_path: '',
    location_slug: props.locations && props.locations.length > 0 ? props.locations[0].slug : '',
});

const submit = () => {
    form.post(route('custom.store'), {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <Head title="Criar Frase" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <header>
                            <h2 class="text-2xl font-medium text-gray-900">Criar Nova Frase</h2>
                            <p class="mt-1 text-sm text-gray-600">
                                Adicione uma nova imagem e frase a um dos locais.
                            </p>
                        </header>

                        <form @submit.prevent="submit" class="mt-6 space-y-6">
                            
                            <div>
                                <InputLabel for="location_slug" value="Local" />
                                <select 
                                    id="location_slug"
                                    v-model="form.location_slug"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                >
                                    <template v-if="locations">
                                        <option v-for="location in locations" :key="location.slug" :value="location.slug">
                                            {{ location.name }}
                                        </option>
                                    </template>
                                </select>
                                <InputError class="mt-2" :message="form.errors.location_slug" />
                            </div>

                            <div>
                                <InputLabel for="text" value="Texto da Frase" />
                                <TextInput
                                    id="text"
                                    type="text"
                                    class="mt-1 block w-full"
                                    v-model="form.text"
                                    required
                                    autofocus
                                />
                                <InputError class="mt-2" :message="form.errors.text" />
                            </div>

                            <div>
                                <!-- === CORREÇÃO AQUI === -->
                                <!-- Alterado de 'image_url' para 'image_path' para ser consistente -->
                                <InputLabel for="image_path" value="URL da Imagem" />
                                <TextInput
                                    id="image_path"
                                    type="url"
                                    class="mt-1 block w-full"
                                    v-model="form.image_path"
                                    required
                                    placeholder="https://exemplo.com/imagem.png"
                                />
                                <InputError class="mt-2" :message="form.errors.image_path" />
                            </div>

                            <div class="flex items-center gap-4">
                                <PrimaryButton :disabled="form.processing">Salvar Frase</PrimaryButton>

                                <Transition
                                    enter-active-class="transition ease-in-out"
                                    enter-from-class="opacity-0"
                                    leave-active-class="transition ease-in-out"
                                    leave-to-class="opacity-0"
                                >
                                    <p v-if="form.recentlySuccessful" class="text-sm text-gray-600">Salvo.</p>
                                </Transition>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

