import EmployeeLogin from '../components/employee/EmployeeLogin.vue';
import EmployeeDashboard from '../components/employee/EmployeeDashboard.vue';
import EmployeeProfile from '../components/employee/EmployeeProfile.vue';
import EmployeeHistory from '../components/employee/EmployeeHistory.vue';

export default [
    {
        path: '/employee/login',
        name: 'employee.login',
        component: EmployeeLogin,
        meta: { requiresGuest: true }
    },
    {
        path: '/employee/dashboard',
        name: 'employee.dashboard',
        component: EmployeeDashboard,
        meta: { requiresAuth: true, requiresEmployee: true }
    },
    {
        path: '/employee/profile',
        name: 'employee.profile',
        component: EmployeeProfile,
        meta: { requiresAuth: true, requiresEmployee: true }
    },
    {
        path: '/employee/history',
        name: 'employee.history',
        component: EmployeeHistory,
        meta: { requiresAuth: true, requiresEmployee: true }
    }
];
