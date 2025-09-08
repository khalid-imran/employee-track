<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-success-50">
    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-sm shadow-lg border-b border-white/20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center space-x-4">
            <div class="h-10 w-10 bg-gradient-to-r from-success-500 to-primary-500 rounded-lg flex items-center justify-center">
              <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
              </svg>
            </div>
            <div>
              <h1 class="text-xl font-bold bg-gradient-to-r from-success-600 to-primary-600 bg-clip-text text-transparent">
                Activity History
              </h1>
              <p class="text-xs text-gray-500">View your work history</p>
            </div>
          </div>
          <div class="flex items-center space-x-4">
            <router-link
              to="/employee/dashboard"
              class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium"
            >
              Dashboard
            </router-link>
            <button
              @click="logout"
              class="bg-gradient-to-r from-danger-500 to-danger-600 hover:from-danger-600 hover:to-danger-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 transform hover:scale-105 shadow-lg"
            >
              Logout
            </button>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
      <div class="px-4 py-6 sm:px-0">
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
          <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-gradient-to-r from-primary-500 to-primary-600 rounded-xl flex items-center justify-center shadow-lg">
                  <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Days</p>
                <p class="text-2xl font-bold text-gray-900">{{ summary.total_days || 0 }}</p>
              </div>
            </div>
          </div>

          <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-gradient-to-r from-success-500 to-success-600 rounded-xl flex items-center justify-center shadow-lg">
                  <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Hours</p>
                <p class="text-2xl font-bold text-gray-900">{{ summary.total_hours || '0:00' }}</p>
              </div>
            </div>
          </div>

          <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-gradient-to-r from-warning-500 to-warning-600 rounded-xl flex items-center justify-center shadow-lg">
                  <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Late Arrivals</p>
                <p class="text-2xl font-bold text-gray-900">{{ summary.late_arrivals || 0 }}</p>
              </div>
            </div>
          </div>

          <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-gradient-to-r from-danger-500 to-danger-600 rounded-xl flex items-center justify-center shadow-lg">
                  <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Early Exits</p>
                <p class="text-2xl font-bold text-gray-900">{{ summary.early_exits || 0 }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Activity History -->
        <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 overflow-hidden">
          <div class="px-6 py-4 border-b border-gray-200/50">
            <h3 class="text-lg font-semibold text-gray-900">Your Activity History</h3>
          </div>
          
          <div v-if="loading" class="p-8 text-center">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary-500 mx-auto"></div>
            <p class="mt-4 text-gray-600">Loading history...</p>
          </div>

          <div v-else-if="attendanceLogs.length === 0" class="p-8 text-center text-gray-500">
            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
            <p>No activity history found</p>
          </div>

          <div v-else class="divide-y divide-gray-200">
            <div v-for="log in attendanceLogs" :key="log.id" class="p-6 hover:bg-gray-50">
              <div class="flex items-start justify-between">
                <div class="flex-1">
                  <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                      <div class="w-12 h-12 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                      </div>
                    </div>
                    <div class="flex-1">
                      <div class="flex items-center space-x-2 mb-2">
                        <h4 class="text-lg font-semibold text-gray-900">
                          {{ formatDate(log.login_time) }}
                        </h4>
                        <div class="flex space-x-2">
                          <span v-if="isLate(log.login_time)" class="px-2 py-1 text-xs font-medium bg-warning-100 text-warning-800 rounded-full">
                            Late
                          </span>
                          <span v-if="isEarlyExit(log.logout_time)" class="px-2 py-1 text-xs font-medium bg-danger-100 text-danger-800 rounded-full">
                            Early Exit
                          </span>
                        </div>
                      </div>
                      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                        <div>
                          <span class="font-medium">Login:</span> {{ formatTime(log.login_time) }}
                        </div>
                        <div>
                          <span class="font-medium">Logout:</span> {{ log.logout_time ? formatTime(log.logout_time) : 'In Progress' }}
                        </div>
                        <div>
                          <span class="font-medium">Work Hours:</span> {{ log.work_hours || 'N/A' }}
                        </div>
                        <div>
                          <span class="font-medium">Status Changes:</span> {{ log.status_logs?.length || 0 }}
                        </div>
                      </div>
                      
                      <!-- Status Timeline -->
                      <div v-if="log.status_logs && log.status_logs.length > 0" class="mt-4">
                        <h5 class="text-sm font-medium text-gray-700 mb-2">Status Timeline:</h5>
                        <div class="space-y-2">
                          <div
                            v-for="status in log.status_logs"
                            :key="status.id"
                            class="flex items-center space-x-3 text-sm"
                          >
                            <div :class="getStatusDotClass(status.status)" class="w-3 h-3 rounded-full"></div>
                            <span class="text-gray-600">{{ getStatusText(status.status) }}</span>
                            <span v-if="status.title" class="text-gray-500">- {{ status.title }}</span>
                            <span class="text-gray-400">{{ formatTime(status.created_at) }}</span>
                          </div>
                        </div>
                      </div>

                      <!-- Notes -->
                      <div v-if="log.late_reason || log.early_exit_reason" class="mt-4 p-3 bg-gray-50 rounded-lg">
                        <h5 class="text-sm font-medium text-gray-700 mb-1">Notes:</h5>
                        <div class="text-sm text-gray-600 space-y-1">
                          <div v-if="log.late_reason">
                            <span class="font-medium">Late Reason:</span> {{ log.late_reason }}
                          </div>
                          <div v-if="log.early_exit_reason">
                            <span class="font-medium">Early Exit Reason:</span> {{ log.early_exit_reason }}
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Pagination -->
          <div v-if="pagination" class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
            <div class="flex items-center justify-between">
              <div class="text-sm text-gray-700">
                Showing {{ pagination.from }} to {{ pagination.to }} of {{ pagination.total }} results
              </div>
              <div class="flex space-x-2">
                <button
                  v-if="pagination.prev_page_url"
                  @click="loadHistory(pagination.current_page - 1)"
                  class="px-3 py-1 text-sm border border-gray-300 rounded-md hover:bg-gray-50"
                >
                  Previous
                </button>
                <button
                  v-if="pagination.next_page_url"
                  @click="loadHistory(pagination.current_page + 1)"
                  class="px-3 py-1 text-sm border border-gray-300 rounded-md hover:bg-gray-50"
                >
                  Next
                </button>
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

export default {
  name: 'EmployeeHistory',
  data() {
    return {
      attendanceLogs: [],
      summary: {},
      loading: true,
      pagination: null
    }
  },
  async mounted() {
    await this.loadHistory();
  },
  methods: {
    async loadHistory(page = 1) {
      this.loading = true;
      try {
        const response = await api.get(`/attendance/history?page=${page}`);
        if (response.data.status) {
          this.attendanceLogs = response.data.attendance_logs.data;
          this.pagination = {
            current_page: response.data.attendance_logs.current_page,
            from: response.data.attendance_logs.from,
            to: response.data.attendance_logs.to,
            total: response.data.attendance_logs.total,
            prev_page_url: response.data.attendance_logs.prev_page_url,
            next_page_url: response.data.attendance_logs.next_page_url
          };
          
          // Calculate summary
          this.calculateSummary();
        }
      } catch (error) {
        console.error('Error loading history:', error);
      } finally {
        this.loading = false;
      }
    },
    calculateSummary() {
      const logs = this.attendanceLogs;
      this.summary = {
        total_days: logs.length,
        total_hours: this.calculateTotalHours(logs),
        late_arrivals: logs.filter(log => this.isLate(log.login_time)).length,
        early_exits: logs.filter(log => this.isEarlyExit(log.logout_time)).length
      };
    },
    calculateTotalHours(logs) {
      let totalMinutes = 0;
      logs.forEach(log => {
        if (log.logout_time) {
          const login = new Date(log.login_time);
          const logout = new Date(log.logout_time);
          totalMinutes += (logout - login) / (1000 * 60);
        }
      });
      
      const hours = Math.floor(totalMinutes / 60);
      const minutes = Math.floor(totalMinutes % 60);
      return `${hours}:${minutes.toString().padStart(2, '0')}`;
    },
    isLate(loginTime) {
      if (!loginTime) return false;
      const time = new Date(loginTime);
      return time.getHours() > 10 || (time.getHours() === 10 && time.getMinutes() > 10);
    },
    isEarlyExit(logoutTime) {
      if (!logoutTime) return false;
      const time = new Date(logoutTime);
      return time.getHours() < 17;
    },
    getStatusDotClass(status) {
      const classes = {
        'online': 'bg-success-500',
        'working': 'bg-primary-500',
        'break': 'bg-warning-500',
        'offline': 'bg-gray-500'
      };
      return classes[status] || 'bg-gray-500';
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
    formatDate(dateString) {
      if (!dateString) return 'N/A';
      return new Date(dateString).toLocaleDateString();
    },
    formatTime(dateString) {
      if (!dateString) return 'N/A';
      return new Date(dateString).toLocaleTimeString();
    },
    async logout() {
      try {
        await api.post('/logout');
      } catch (error) {
        console.error('Logout error:', error);
      } finally {
        localStorage.removeItem('auth_token');
        localStorage.removeItem('user');
        this.$router.push('/employee/login');
      }
    }
  }
}
</script>
