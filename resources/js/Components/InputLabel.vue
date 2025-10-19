<script setup>
defineProps({
    value: {
        type: String,
    },
});
</script>

<template class="">
    <label class="block text-sm font-medium text-gray-700 xl">
        <span v-if="value">{{ value }}</span>
        <span v-else><slot /></span>
    </label>
</template>
