<script setup>
defineProps({
    buttonName: {
        type: String,
        default: null
    }
});
</script>

<template>
    <div class="button">
        <button class="custom-button" type="submit">{{ buttonName }}</button>
    </div>
</template>

<style scoped>
.custom-button {
    padding: 5px;
    font-size: 14px;
}
</style>