<script setup>
import { computed } from 'vue';
const props = defineProps({
    modelValue: {
        type: [String, Number],
        default: null
    }
});

const emit = defineEmits(['update:modelValue']);

const modelWrapper = computed({
    get: () => props.modelValue,
    set: (value) => emit('update:modelValue', value)
});

</script>

<template>
    <input v-model="modelWrapper" class="form-class">
</template>