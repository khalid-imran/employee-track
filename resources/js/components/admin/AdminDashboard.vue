<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-primary-50">
    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-sm shadow-lg border-b border-white/20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center space-x-4">
            <div class="h-10 w-10 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-lg flex items-center justify-center">
              <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
              </svg>
            </div>
            <div>
              <h1 class="text-xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent">
                Employee Tracker
              </h1>
              <p class="text-xs text-gray-500">Admin Portal</p>
            </div>
          </div>
          <div class="flex items-center space-x-4">
            <!-- Real-time indicator -->
            <div class="flex items-center space-x-2">
              <div class="h-2 w-2 bg-success-500 rounded-full animate-pulse"></div>
              <span class="text-xs text-gray-500">Live</span>
              <button
                @click="testRealTime"
                class="ml-2 px-2 py-1 bg-blue-500 text-white text-xs rounded hover:bg-blue-600"
              >
                Test
              </button>
            </div>
            <div class="flex items-center space-x-3">
              <div class="text-right">
                <p class="text-sm font-medium text-gray-900">{{ user?.name }}</p>
                <p class="text-xs text-gray-500">Administrator</p>
              </div>
              <button
                @click="logout"
                class="bg-gradient-to-r from-danger-500 to-danger-600 hover:from-danger-600 hover:to-danger-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 transform hover:scale-105 shadow-lg"
              >
                <svg class="h-4 w-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
                Logout
              </button>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
      <div class="px-4 py-6 sm:px-0">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
          <!-- Total Employees Card -->
          <div class="bg-white/80 backdrop-blur-sm overflow-hidden shadow-xl rounded-2xl border border-white/20 hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
            <div class="p-6">
              <div class="flex items-center">
                <div class="flex-shrink-0">
                  <div class="w-12 h-12 bg-gradient-to-r from-primary-500 to-primary-600 rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                  </div>
                </div>
                <div class="ml-4 w-0 flex-1">
                  <dl>
                    <dt class="text-sm font-medium text-gray-600 truncate">Total Employees</dt>
                    <dd class="text-2xl font-bold text-gray-900 animate-fade-in">{{ stats.totalEmployees }}</dd>
                  </dl>
                </div>
              </div>
            </div>
          </div>

          <!-- Active Today Card -->
          <div class="bg-white/80 backdrop-blur-sm overflow-hidden shadow-xl rounded-2xl border border-white/20 hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
            <div class="p-6">
              <div class="flex items-center">
                <div class="flex-shrink-0">
                  <div class="w-12 h-12 bg-gradient-to-r from-success-500 to-success-600 rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                  </div>
                </div>
                <div class="ml-4 w-0 flex-1">
                  <dl>
                    <dt class="text-sm font-medium text-gray-600 truncate">Active Today</dt>
                    <dd class="text-2xl font-bold text-gray-900 animate-fade-in">{{ stats.activeToday }}</dd>
                  </dl>
                </div>
              </div>
            </div>
          </div>

          <!-- Late Arrivals Card -->
          <div class="bg-white/80 backdrop-blur-sm overflow-hidden shadow-xl rounded-2xl border border-white/20 hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
            <div class="p-6">
              <div class="flex items-center">
                <div class="flex-shrink-0">
                  <div class="w-12 h-12 bg-gradient-to-r from-warning-500 to-warning-600 rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                  </div>
                </div>
                <div class="ml-4 w-0 flex-1">
                  <dl>
                    <dt class="text-sm font-medium text-gray-600 truncate">Late Arrivals</dt>
                    <dd class="text-2xl font-bold text-gray-900 animate-fade-in">{{ stats.lateArrivals }}</dd>
                  </dl>
                </div>
              </div>
            </div>
          </div>

          <!-- Early Exits Card -->
          <div class="bg-white/80 backdrop-blur-sm overflow-hidden shadow-xl rounded-2xl border border-white/20 hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
            <div class="p-6">
              <div class="flex items-center">
                <div class="flex-shrink-0">
                  <div class="w-12 h-12 bg-gradient-to-r from-danger-500 to-danger-600 rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                  </div>
                </div>
                <div class="ml-4 w-0 flex-1">
                  <dl>
                    <dt class="text-sm font-medium text-gray-600 truncate">Early Exits</dt>
                    <dd class="text-2xl font-bold text-gray-900 animate-fade-in">{{ stats.earlyExits }}</dd>
                  </dl>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white shadow rounded-lg p-6 mb-8">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h3>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <router-link
              to="/admin/employees"
              class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-center font-medium"
            >
              Manage Employees
            </router-link>
            <router-link
              to="/admin/reports"
              class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-center font-medium"
            >
              View Reports
            </router-link>
            <button
              @click="exportReport"
              class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-md text-center font-medium"
            >
              Export Report
            </button>
          </div>
        </div>

        <!-- Real-time Employee Status -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <!-- Live Employee Status -->
          <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20">
            <div class="px-6 py-4 border-b border-gray-200/50">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Live Employee Status</h3>
                <div class="flex items-center space-x-3">
                  <button 
                    @click="loadLiveEmployees"
                    class="text-xs bg-primary-500 text-white px-3 py-1 rounded hover:bg-primary-600"
                  >
                    Refresh
                  </button>
                  <div class="flex items-center space-x-2">
                    <div class="h-2 w-2 bg-success-500 rounded-full animate-pulse"></div>
                    <span class="text-xs text-gray-500">Real-time</span>
                  </div>
                </div>
              </div>
            </div>
            <div class="p-6">
              <div v-if="liveEmployees.length === 0" class="text-center text-gray-500 py-8">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <p class="mt-2">No employees online</p>
              </div>
              <div v-else class="space-y-3">
                <div
                  v-for="employee in liveEmployees"
                  :key="employee.id"
                  class="flex items-center space-x-4 p-4 bg-gradient-to-r from-gray-50 to-white rounded-xl border border-gray-100 hover:shadow-md transition-all duration-200"
                >
                  <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-full flex items-center justify-center shadow-lg">
                      <span class="text-white text-sm font-bold">
                        {{ employee.name.charAt(0).toUpperCase() }}
                      </span>
                    </div>
                  </div>
                  <div class="flex-1">
                    <div class="flex items-center justify-between">
                      <p class="text-sm font-semibold text-gray-900">{{ employee.name }}</p>
                      <span :class="getStatusBadgeClass(employee.current_status?.status)" class="px-2 py-1 text-xs font-medium rounded-full">
                        {{ getStatusText(employee.current_status?.status) }}
                      </span>
                    </div>
                    <p v-if="employee.current_status?.title" class="text-xs text-gray-600 mt-1">
                      {{ employee.current_status.title }}
                    </p>
                    <p class="text-xs text-gray-500">
                      Last updated: {{ formatTime(employee.current_status?.created_at) }}
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Recent Activity -->
          <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20">
            <div class="px-6 py-4 border-b border-gray-200/50">
              <h3 class="text-lg font-semibold text-gray-900">Recent Activity</h3>
            </div>
            <div class="p-6">
              <div v-if="recentActivity.length === 0" class="text-center text-gray-500 py-8">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                <p class="mt-2">No recent activity</p>
              </div>
              <div v-else class="space-y-3">
                <div
                  v-for="activity in recentActivity"
                  :key="activity.id"
                  class="flex items-center space-x-4 p-4 bg-gradient-to-r from-gray-50 to-white rounded-xl border border-gray-100 hover:shadow-md transition-all duration-200"
                >
                  <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-full flex items-center justify-center shadow-lg">
                      <span class="text-white text-sm font-bold">
                        {{ activity.user.name.charAt(0).toUpperCase() }}
                      </span>
                    </div>
                  </div>
                  <div class="flex-1">
                    <p class="text-sm text-gray-900">
                      <span class="font-semibold">{{ activity.user.name }}</span>
                      {{ getActivityMessage(activity) }}
                    </p>
                    <p class="text-xs text-gray-500">
                      {{ formatDate(activity.created_at) }}
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import api from '../../services/api';
import echo from '../../services/pusher';

export default {
  name: 'AdminDashboard',
  data() {
    return {
      user: null,
      stats: {
        totalEmployees: 0,
        activeToday: 0,
        lateArrivals: 0,
        earlyExits: 0
      },
      recentActivity: [],
      liveEmployees: []
    }
  },
  async mounted() {
    this.user = JSON.parse(localStorage.getItem('user'));
    await this.loadDashboardData();
    this.setupRealTimeListeners();
  },
  beforeUnmount() {
    // Clean up Pusher listeners
    echo.leave('status-updates');
    echo.leave('attendance-updates');
    echo.leave('admin-updates');
  },
  methods: {
    async loadDashboardData() {
      try {
        // Load summary stats
        const summaryResponse = await api.get('/reports/summary');
        if (summaryResponse.data.status) {
          this.stats = {
            ...this.stats,
            ...summaryResponse.data.summary
          };
        }

        // Load recent activity (last 10 attendance logs)
        const reportsResponse = await api.get('/reports?per_page=10');
        if (reportsResponse.data.status) {
          this.recentActivity = reportsResponse.data.attendance_logs.data || [];
        }

        // Load live employees
        await this.loadLiveEmployees();
      } catch (error) {
        console.error('Error loading dashboard data:', error);
      }
    },
    async loadLiveEmployees() {
      try {
        const response = await api.get('/employees');
        if (response.data.status) {
          this.liveEmployees = response.data.employees.filter(emp => 
            emp.current_status && emp.current_status.status !== 'offline'
          );
        }
      } catch (error) {
        console.error('Error loading live employees:', error);
      }
    },
    setupRealTimeListeners() {
      console.log('Setting up real-time listeners...');
      console.log('Echo object:', echo);
      
      // Listen for status changes
      echo.channel('status-updates')
        .listen('status.changed', (e) => {
          console.log('Status changed received on status-updates:', e);
          this.handleStatusUpdate(e);
        })
        .error((error) => {
          console.error('Status channel error:', error);
        });

      // Listen for attendance updates
      echo.channel('attendance-updates')
        .listen('attendance.updated', (e) => {
          console.log('Attendance updated received on attendance-updates:', e);
          this.handleAttendanceUpdate(e);
        })
        .error((error) => {
          console.error('Attendance channel error:', error);
        });

      // Listen for admin-specific updates (using public channel for now)
      echo.channel('admin-updates')
        .listen('status.changed', (e) => {
          console.log('Admin status changed received on admin-updates:', e);
          this.handleStatusUpdate(e);
        })
        .listen('attendance.updated', (e) => {
          console.log('Admin attendance updated received on admin-updates:', e);
          this.handleAttendanceUpdate(e);
        })
        .error((error) => {
          console.error('Admin channel error:', error);
        });

      console.log('Real-time listeners setup complete');
    },
    testRealTime() {
      console.log('Testing real-time connection...');
      console.log('Echo object:', echo);
      console.log('Current liveEmployees:', this.liveEmployees);
      
      // Test if we can manually trigger a fake event
      const testData = {
        status_log: {
          id: 999,
          status: 'working',
          title: 'Test Work',
          created_at: new Date().toISOString()
        },
        user: {
          id: 999,
          name: 'Test User',
          email: 'test@example.com'
        },
        timestamp: new Date().toISOString()
      };
      
      console.log('Manually triggering test event...');
      this.handleStatusUpdate(testData);
    },
    handleStatusUpdate(data) {
      console.log('Handling status update:', data);
      console.log('Current liveEmployees before update:', this.liveEmployees);
      
      // Update live employees list
      const employeeIndex = this.liveEmployees.findIndex(emp => emp.id === data.user.id);
      console.log('Employee index found:', employeeIndex);
      
      if (data.status_log.status === 'offline') {
        // Remove from live employees if going offline
        if (employeeIndex !== -1) {
          this.liveEmployees.splice(employeeIndex, 1);
          console.log('Removed employee from live list:', data.user.name);
        }
      } else {
        // Update or add to live employees
        const updatedEmployee = {
          ...data.user,
          current_status: data.status_log
        };
        
        if (employeeIndex !== -1) {
          this.liveEmployees.splice(employeeIndex, 1, updatedEmployee);
          console.log('Updated employee in live list:', data.user.name);
        } else {
          this.liveEmployees.unshift(updatedEmployee);
          console.log('Added employee to live list:', data.user.name);
        }
      }

      console.log('Current liveEmployees after update:', this.liveEmployees);
      
      // Update stats
      this.updateStats();
    },
    handleAttendanceUpdate(data) {
      // Add to recent activity
      this.recentActivity.unshift(data.attendance_log);
      if (this.recentActivity.length > 10) {
        this.recentActivity = this.recentActivity.slice(0, 10);
      }

      // Update stats
      this.updateStats();
    },
    async updateStats() {
      try {
        const response = await api.get('/reports/summary');
        if (response.data.status) {
          this.stats = {
            ...this.stats,
            ...response.data.summary
          };
        }
      } catch (error) {
        console.error('Error updating stats:', error);
      }
    },
    getStatusBadgeClass(status) {
      const classes = {
        'online': 'bg-success-100 text-success-800',
        'working': 'bg-primary-100 text-primary-800',
        'break': 'bg-warning-100 text-warning-800',
        'offline': 'bg-gray-100 text-gray-800'
      };
      return classes[status] || 'bg-gray-100 text-gray-800';
    },
    getStatusText(status) {
      const texts = {
        'online': 'Online',
        'working': 'Working',
        'break': 'On Break',
        'offline': 'Offline'
      };
      return texts[status] || 'Unknown';
    },
    formatTime(dateString) {
      if (!dateString) return 'Never';
      return new Date(dateString).toLocaleTimeString();
    },
    async exportReport() {
      try {
        const response = await api.get('/reports/export', {
          responseType: 'blob'
        });
        
        const url = window.URL.createObjectURL(new Blob([response.data]));
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', 'attendance_report.xlsx');
        document.body.appendChild(link);
        link.click();
        link.remove();
      } catch (error) {
        console.error('Error exporting report:', error);
      }
    },
    getActivityMessage(activity) {
      if (activity.logout_time) {
        return 'logged out';
      } else {
        return 'logged in';
      }
    },
    formatDate(dateString) {
      return new Date(dateString).toLocaleString();
    },
    async logout() {
      try {
        await api.post('/logout');
      } catch (error) {
        console.error('Logout error:', error);
      } finally {
        localStorage.removeItem('auth_token');
        localStorage.removeItem('user');
        this.$router.push('/admin/login');
      }
    }
  }
}
</script>
