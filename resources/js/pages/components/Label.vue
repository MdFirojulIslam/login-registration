<script setup>
defineProps({
    labelName: {
        type: String,
        default: "Label Name"
    }
});
</script>

<template>
    <div class="label-container">
        <label class="form-label">
            {{ labelName }}
        </label>
    </div>
</template>

<style scoped></style>