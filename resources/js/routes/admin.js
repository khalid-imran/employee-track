import AdminLogin from '../components/admin/AdminLogin.vue';
import AdminDashboard from '../components/admin/AdminDashboard.vue';
import EmployeeList from '../components/admin/EmployeeList.vue';
import EmployeeForm from '../components/admin/EmployeeForm.vue';
import Reports from '../components/admin/Reports.vue';

export default [
    {
        path: '/admin/login',
        name: 'admin.login',
        component: AdminLogin,
        meta: { requiresGuest: true }
    },
    {
        path: '/admin/dashboard',
        name: 'admin.dashboard',
        component: AdminDashboard,
        meta: { requiresAuth: true, requiresAdmin: true }
    },
    {
        path: '/admin/employees',
        name: 'admin.employees',
        component: EmployeeList,
        meta: { requiresAuth: true, requiresAdmin: true }
    },
    {
        path: '/admin/employees/create',
        name: 'admin.employees.create',
        component: EmployeeForm,
        meta: { requiresAuth: true, requiresAdmin: true }
    },
    {
        path: '/admin/employees/:id/edit',
        name: 'admin.employees.edit',
        component: EmployeeForm,
        meta: { requiresAuth: true, requiresAdmin: true }
    },
    {
        path: '/admin/reports',
        name: 'admin.reports',
        component: Reports,
        meta: { requiresAuth: true, requiresAdmin: true }
    }
];
