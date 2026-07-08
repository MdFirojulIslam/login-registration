<script setup>
import Sidebar from './Sidebar.vue';
import Body from './Body.vue';
</script>

<template>
    <div class="main-container">
        <Sidebar />

        <Body />
    </div>
</template>

<style scoped>
.main-container {
    flex: 1;
    display: flex;
}
</style>