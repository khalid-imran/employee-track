import './bootstrap';
import { createApp } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import App from './components/App.vue';

// Import routes
import adminRoutes from './routes/admin';
import employeeRoutes from './routes/employee';

// Create router
const router = createRouter({
    history: createWebHistory(),
    routes: [
        ...adminRoutes,
        ...employeeRoutes,
        {
            path: '/',
            redirect: '/admin/login'
        }
    ]
});

// Router guards
router.beforeEach((to, from, next) => {
    const token = localStorage.getItem('auth_token');
    const user = JSON.parse(localStorage.getItem('user') || 'null');

    // Check if route requires authentication
    if (to.meta.requiresAuth) {
        if (!token || !user) {
            // Redirect to appropriate login page
            if (to.meta.requiresAdmin) {
                next('/admin/login');
            } else if (to.meta.requiresEmployee) {
                next('/employee/login');
            } else {
                next('/admin/login');
            }
            return;
        }

        // Check role-based access
        if (to.meta.requiresAdmin && user.role !== 'admin') {
            next('/employee/login');
            return;
        }

        if (to.meta.requiresEmployee && user.role !== 'employee') {
            next('/admin/login');
            return;
        }
    }

    // If user is already logged in, redirect to appropriate dashboard
    if (token && user) {
        if (to.path === '/admin/login' && user.role === 'admin') {
            next('/admin/dashboard');
            return;
        }
        if (to.path === '/employee/login' && user.role === 'employee') {
            next('/employee/dashboard');
            return;
        }
    }

    next();
});

// Create Vue app
const app = createApp(App);
app.use(router);
app.mount('#app');
