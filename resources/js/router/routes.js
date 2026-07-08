import { createRouter, createWebHistory } from "vue-router";

const routes = [
    {
        path: "/",
        name: "Login",
        component: () => import("../login/Login.vue"),
    },
    {
        path: "/registration",
        name: "Registration",
        component: () => import("../login/Registration.vue"),
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;
