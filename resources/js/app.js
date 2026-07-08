import { createApp } from "vue";
import "./bootstrap";
import App from "./layouts/app/App.vue";
import router from "./router/routes.js";

createApp(App).use(router).mount("#app");
