<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm, router } from '@inertiajs/vue3';

const props = defineProps({
    phrase: Object,
    locations: Array,
});

const form = useForm({
    text: props.phrase.text,
    image_path: props.phrase.image_path,
    location_slug: props.phrase.location_slug,
});

const submit = () => {
    form.patch(route('custom.update', props.phrase.id));
};

const destroy = () => {
    // NOTA: Evitei o `window.confirm` para ser compatível com todos os ambientes.
    // Numa aplicação real, poderia usar um componente de modal para uma melhor experiência.
    if (confirm('Tem a certeza que deseja apagar esta frase permanentemente?')) {
        router.delete(route('custom.destroy', props.phrase.id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="Editar Frase" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <header>
                            <h2 class="text-2xl font-medium text-gray-900">Editar Frase</h2>
                            <p class="mt-1 text-sm text-gray-600">
                                Atualize a imagem, o texto ou o local desta frase.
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
                                    <option v-for="location in locations" :key="location.slug" :value="location.slug">
                                        {{ location.name }}
                                    </option>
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
                                />
                                <InputError class="mt-2" :message="form.errors.text" />
                            </div>

                            <div>
                                <InputLabel for="image_path" value="URL da Imagem" />
                                <TextInput
                                    id="image_path"
                                    type="url"
                                    class="mt-1 block w-full"
                                    v-model="form.image_path"
                                    required
                                />
                                <InputError class="mt-2" :message="form.errors.image_path" />
                            </div>

                            <div class="flex items-center justify-between pt-4">
                                <PrimaryButton :disabled="form.processing">Salvar Alterações</PrimaryButton>
                                
                                <button @click.prevent="destroy" type="button" class="text-sm text-red-600 hover:underline">
                                    Apagar Frase
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

