<script setup>
import { ref } from 'vue';
import api from '@/api';

import Label from '../pages/components/Label.vue';
import InputField from '../pages/components/InputField.vue';
import Button from '../pages/components/Button.vue';

const user_name = ref("");
const password = ref("");
const form = ref({
    user_name: "",
    password: ""
});

const error = ref("");

const login = async () => {
    try {
        const res = await api.post("/login", form);
    } catch (err) {
        error.value = err.message;
    }
}

</script>

<template>
    <div class="container">
        <div class="card">
            <div class="header">
                <h1>Login Section</h1>
            </div>
            <form @submit.prevent="submit">
                <div class="form-group">
                    <Label labelName="Username" />
                    <InputField :inputValue="user_name" />
                </div>
                <div class="form-group">
                    <Label labelName="Password" />
                    <InputField :inputValue="password" />
                </div>
                <div class="login">
                    <button type="submit">Login</button>
                </div>
            </form>
            <div class="text">You don't have an account? <span class="register">Register</span></div>
        </div>
    </div>
</template>

<style scoped>
.container {
    height: 100vh;
    display: grid;
    place-items: center;
}

.card {
    height: 400px;
    width: 400px;
    background-color: whitesmoke;
    padding: 20px;
}

.header {
    text-align: center;
}

.login {
    margin: 10px;
}
</style>