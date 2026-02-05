import { createRouter, createWebHistory } from 'vue-router'
import Home from '@/views/home.vue'
import Engelsa from '@/views/engelsa.vue'
import Shuvalova from '@/views/shuvalova.vue'
import Stremyannaya from '@/views/stremyannaya.vue'
import Utochkina from '@/views/utochkina.vue'
import Varshavskaya from '@/views/varshavskaya.vue'
import Dybenko from '@/views/dybenko.vue'

const routes = [
    { path: '/', name: 'Home', component: Home },
    { path: '/engelsa', name: 'Engelsa', component: Engelsa },
    { path: '/shuvalova', name: 'Shuvalova', component: Shuvalova },
    { path: '/stremyannaya', name: 'Stremyannaya', component: Stremyannaya },
    { path: '/utochkina', name: 'Utochkina', component: Utochkina },
    { path: '/varshavskaya', name: 'Varshavskaya', component: Varshavskaya },
    { path: '/dybenko', name: 'Dybenko', component: Dybenko }
]

const router = createRouter({
    history: createWebHistory('/cashier/'),// cashier_vue
    routes,
    scrollBehavior(to, from, savedPosition) {
        return savedPosition || { top: 0 };
    }
});

// Редирект без слеша на слеш
router.beforeEach((to, from, next) => {
    if (!to.path.endsWith('/') && to.path !== '/') {
        next({ path: to.path + '/', query: to.query, hash: to.hash });
    } else {
        next();
    }
});

export default router
