import { createApp } from 'vue'
import App from './src/App.vue'
import router from './src/router'
//import axios from 'axios'

import 'bootstrap/dist/css/bootstrap.css'
import 'bootstrap-vue-3/dist/bootstrap-vue-3.css'
import BootstrapVue3 from 'bootstrap-vue-3'

// Подключаем стили со шрифтами
import './src/assets/fonts.css'
import './src/assets/style.css'


const app = createApp(App)
app.use(router)
app.use(BootstrapVue3)

app.config.globalProperties.$apiDomain = 'https://****.ru'
//app.config.globalProperties.$axios = axios
app.mount('#app')
