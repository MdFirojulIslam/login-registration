<script setup>
import { ref } from 'vue';
import Label from '../pages/components/Label.vue';
import InputField from '../pages/components/InputField.vue';
import Button from '../pages/components/Button.vue';
import api from '@/api';

const error = ref("");

const form = ref({
    company_name: "",
    db_name: "",
    domain_name: ""
});


const submit = async () => {
    try {
        const res = await api.post("/make-tenant", form.value);
    } catch (err) {
        error.value = err.message || "An error occured";
    }
};

</script>

<template>
    <div class="container">
        <div class="card">

            <div class="header">
                <h3>Create Tenant Form</h3>
            </div>
            <form @submit.prevent="submit">
                <div class="form-group">
                    <Label labelName="Your Name" />
                    <InputField v-model="form.company_name" />
                </div>
                <div class="form-group">
                    <Label labelName="Your Number" />
                    <InputField v-model="form.db_name" />
                </div>
                <div class="form-group">
                    <Label labelName="Your Email" />
                    <InputField v-model="form.domain_name" />
                </div>
                <div class="registration">
                    <Button buttonName="Submit" />
                </div>
            </form>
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

.registration {
    margin: 10px;
}
</style>