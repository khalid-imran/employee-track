<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-success-50">
    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-sm shadow-lg border-b border-white/20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center space-x-4">
            <div class="h-10 w-10 bg-gradient-to-r from-success-500 to-primary-500 rounded-lg flex items-center justify-center">
              <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
              </svg>
            </div>
            <div>
              <h1 class="text-xl font-bold bg-gradient-to-r from-success-600 to-primary-600 bg-clip-text text-transparent">
                Employee Portal
              </h1>
              <p class="text-xs text-gray-500">Work Tracker</p>
            </div>
          </div>
          <div class="flex items-center space-x-4">
            <!-- Real-time indicator -->
            <div class="flex items-center space-x-2">
              <div class="h-2 w-2 bg-success-500 rounded-full animate-pulse"></div>
              <span class="text-xs text-gray-500">Live</span>
            </div>
            <div class="flex items-center space-x-3">
              <div class="text-right">
                <p class="text-sm font-medium text-gray-900">{{ user?.name }}</p>
                <p class="text-xs text-gray-500">Employee</p>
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
        <!-- Current Status Card -->
        <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-8 mb-8">
          <div class="text-center">
            <div class="mx-auto h-20 w-20 rounded-full flex items-center justify-center mb-4" :class="getStatusCardClass(currentStatus?.status)">
              <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path v-if="currentStatus?.status === 'online'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                <path v-else-if="currentStatus?.status === 'working'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                <path v-else-if="currentStatus?.status === 'break'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728"></path>
              </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">
              {{ getStatusText(currentStatus?.status) }}
            </h2>
            <p v-if="currentStatus?.title" class="text-gray-600 mb-4">
              {{ currentStatus.title }}
            </p>
            <p v-if="currentStatus?.break_reason" class="text-gray-600 mb-4">
              {{ currentStatus.break_reason }}
            </p>
            <p class="text-sm text-gray-500">
              Last updated: {{ formatTime(currentStatus?.created_at) }}
            </p>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
          <!-- Working Button -->
          <button
            v-if="isLoggedIn && (currentStatus?.status === 'online' || !currentStatus)"
            @click="showWorkingModal = true"
            class="bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white p-6 rounded-2xl shadow-xl transition-all duration-200 transform hover:scale-105"
          >
            <div class="text-center">
              <svg class="h-8 w-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
              <h3 class="font-semibold">Start Working</h3>
              <p class="text-xs opacity-90">Begin your tasks</p>
            </div>
          </button>

          <!-- Break Button -->
          <button
            v-if="isLoggedIn && currentStatus?.status === 'working'"
            @click="showBreakModal = true"
            class="bg-gradient-to-r from-warning-500 to-warning-600 hover:from-warning-600 hover:to-warning-700 text-white p-6 rounded-2xl shadow-xl transition-all duration-200 transform hover:scale-105"
          >
            <div class="text-center">
              <svg class="h-8 w-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <h3 class="font-semibold">Take Break</h3>
              <p class="text-xs opacity-90">Rest time</p>
            </div>
          </button>

          <!-- Back to Work Button -->
          <button
            v-if="isLoggedIn && currentStatus?.status === 'break'"
            @click="showBackToWorkModal = true"
            :disabled="loading"
            class="bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white p-6 rounded-2xl shadow-xl transition-all duration-200 transform hover:scale-105 disabled:opacity-50"
          >
            <div class="text-center">
              <svg class="h-8 w-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
              <h3 class="font-semibold">Back to Work</h3>
              <p class="text-xs opacity-90">Resume tasks</p>
            </div>
          </button>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <!-- Today's Summary -->
          <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Today's Summary</h3>
            <div class="space-y-4">
              <div class="flex justify-between items-center p-4 bg-gradient-to-r from-gray-50 to-white rounded-xl">
                <span class="text-sm font-medium text-gray-600">Login Time</span>
                <span class="text-sm font-semibold text-gray-900">{{ todayAttendance?.login_time ? formatTime(todayAttendance.login_time) : 'Not logged in' }}</span>
              </div>
              <div class="flex justify-between items-center p-4 bg-gradient-to-r from-gray-50 to-white rounded-xl">
                <span class="text-sm font-medium text-gray-600">Work Hours</span>
                <span class="text-sm font-semibold text-gray-900">{{ todayWorkingTime?.formatted || '0:00' }}</span>
              </div>
              <div class="flex justify-between items-center p-4 bg-gradient-to-r from-gray-50 to-white rounded-xl">
                <span class="text-sm font-medium text-gray-600">Status Changes</span>
                <span class="text-sm font-semibold text-gray-900">{{ statusHistory.length }}</span>
              </div>
            </div>
          </div>

          <!-- Quick Links -->
          <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Links</h3>
            <div class="space-y-3">
              <router-link
                to="/employee/history"
                class="flex items-center p-4 bg-gradient-to-r from-gray-50 to-white rounded-xl hover:shadow-md transition-all duration-200"
              >
                <svg class="h-5 w-5 text-primary-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                <span class="text-sm font-medium text-gray-900">View History</span>
              </router-link>
              <router-link
                to="/employee/profile"
                class="flex items-center p-4 bg-gradient-to-r from-gray-50 to-white rounded-xl hover:shadow-md transition-all duration-200"
              >
                <svg class="h-5 w-5 text-primary-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span class="text-sm font-medium text-gray-900">Profile Settings</span>
              </router-link>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Working Modal -->
    <div v-if="showWorkingModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-2xl p-6 w-full max-w-md mx-4">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Start Working</h3>
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">What are you working on?</label>
            <input
              v-model="workingTitle"
              type="text"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
              placeholder="Enter work title..."
            />
          </div>
          <div class="flex space-x-3">
            <button
              @click="changeStatus('working', workingTitle)"
              :disabled="!workingTitle || loading"
              class="flex-1 bg-primary-500 hover:bg-primary-600 text-white py-2 px-4 rounded-lg disabled:opacity-50"
            >
              Start Working
            </button>
            <button
              @click="showWorkingModal = false"
              class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded-lg"
            >
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Back to Work Modal -->
    <div v-if="showBackToWorkModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-2xl p-6 w-full max-w-md mx-4">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Back to Work</h3>
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">What will you be working on?</label>
            <input
              v-model="backToWorkTitle"
              type="text"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
              placeholder="Enter work title..."
            />
          </div>
          <div class="flex space-x-3">
            <button
              @click="changeStatus('working', backToWorkTitle)"
              :disabled="!backToWorkTitle || loading"
              class="flex-1 bg-primary-500 hover:bg-primary-600 text-white py-2 px-4 rounded-lg disabled:opacity-50"
            >
              Back to Work
            </button>
            <button
              @click="showBackToWorkModal = false"
              class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded-lg"
            >
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Break Modal -->
    <div v-if="showBreakModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-2xl p-6 w-full max-w-md mx-4">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Take Break</h3>
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Break reason</label>
            <textarea
              v-model="breakReason"
              rows="3"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-warning-500"
              placeholder="Enter break reason..."
            ></textarea>
          </div>
          <div class="flex space-x-3">
            <button
              @click="changeStatus('break', null, breakReason)"
              :disabled="!breakReason || loading"
              class="flex-1 bg-warning-500 hover:bg-warning-600 text-white py-2 px-4 rounded-lg disabled:opacity-50"
            >
              Take Break
            </button>
            <button
              @click="showBreakModal = false"
              class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded-lg"
            >
              Cancel
            </button>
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
  name: 'EmployeeDashboard',
  data() {
    return {
      user: null,
      currentStatus: null,
      todayAttendance: null,
      todayWorkingTime: null,
      statusHistory: [],
      isLoggedIn: false,
      loading: false,
      showWorkingModal: false,
      showBackToWorkModal: false,
      showBreakModal: false,
      workingTitle: '',
      backToWorkTitle: '',
      breakReason: ''
    }
  },
  async mounted() {
    this.user = JSON.parse(localStorage.getItem('user'));
    await this.loadDashboardData();
    this.setupRealTimeListeners();
  },
  beforeUnmount() {
    echo.leave('status-updates');
  },
  methods: {
    async loadDashboardData() {
      try {
        // Load attendance status first
        const attendanceResponse = await api.get('/attendance/status');
        if (attendanceResponse.data.status) {
          this.isLoggedIn = attendanceResponse.data.is_logged_in;
          this.todayAttendance = attendanceResponse.data.active_log;
          this.currentStatus = attendanceResponse.data.current_status;
          this.todayWorkingTime = attendanceResponse.data.today_working_time;

          console.log('Attendance Status:', {
            isLoggedIn: this.isLoggedIn,
            activeLog: this.todayAttendance,
            currentStatus: this.currentStatus,
            todayWorkingTime: this.todayWorkingTime
          });
        }

        // Load status history
        const historyResponse = await api.get('/status/history?per_page=10');
        if (historyResponse.data.status) {
          this.statusHistory = historyResponse.data.status_logs.data;
        }
      } catch (error) {
        console.error('Error loading dashboard data:', error);
        // If there's an error, assume not logged in
        this.isLoggedIn = false;
      }
    },
    setupRealTimeListeners() {
      console.log('Setting up employee real-time listeners...');

      echo.channel('status-updates')
        .listen('status.changed', (e) => {
          console.log('Employee status changed received:', e);
          if (e.user.id === this.user.id) {
            this.currentStatus = e.status_log;
            this.statusHistory.unshift(e.status_log);
            if (this.statusHistory.length > 10) {
              this.statusHistory = this.statusHistory.slice(0, 10);
            }
          }
        })
        .error((error) => {
          console.error('Employee status channel error:', error);
        });
    },
    async handleLogin() {
      this.loading = true;
      try {
        const response = await api.post('/attendance/login');
        if (response.data.status) {
          this.isLoggedIn = true;
          this.todayAttendance = response.data.attendance_log;
          this.currentStatus = { status: 'online' }; // Set initial status to online

          // Reload dashboard data to get updated status
          await this.loadDashboardData();

          if (response.data.requires_late_reason) {
            this.showLateReasonModal = true;
          }
        }
      } catch (error) {
        console.error('Login error:', error);
        alert('Error starting your day. Please try again.');
      } finally {
        this.loading = false;
      }
    },
    async handleLogout() {
      this.loading = true;
      try {
        const response = await api.post('/attendance/logout');
        if (response.data.status) {
          this.isLoggedIn = false;
          this.currentStatus = { status: 'offline' };

          if (response.data.requires_early_exit_reason) {
            this.showEarlyExitModal = true;
          }
        }
      } catch (error) {
        console.error('Logout error:', error);
      } finally {
        this.loading = false;
      }
    },
    async changeStatus(status, title = null, breakReason = null) {
      this.loading = true;
      try {
        const response = await api.post('/status/change', {
          status,
          title,
          break_reason: breakReason
        });

        if (response.data.status) {
          this.currentStatus = response.data.status_log;
          this.showWorkingModal = false;
          this.showBackToWorkModal = false;
          this.showBreakModal = false;
          this.workingTitle = '';
          this.backToWorkTitle = '';
          this.breakReason = '';
        }
      } catch (error) {
        console.error('Status change error:', error);
      } finally {
        this.loading = false;
      }
    },
    getStatusCardClass(status) {
      const classes = {
        'online': 'bg-gradient-to-r from-success-500 to-success-600',
        'working': 'bg-gradient-to-r from-primary-500 to-primary-600',
        'break': 'bg-gradient-to-r from-warning-500 to-warning-600',
        'offline': 'bg-gradient-to-r from-gray-500 to-gray-600'
      };
      return classes[status] || 'bg-gradient-to-r from-gray-500 to-gray-600';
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
    async logout() {
      try {
        // If user is logged in for the day, end the day first
        if (this.isLoggedIn) {
          await this.handleLogout();
        }

        // Then logout from the system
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
