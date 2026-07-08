<script setup>
import Login from '../pages/login/Login.vue';
import Registration from '../pages/login/Registration.vue';

</script>

<template>
    <main class="content">
        <Login />
        <Registration />
    </main>
</template>

<style scoped>
.content {
    flex: 1;
    background-color: #f5f5f5;
    padding: 20px;
}
</style>