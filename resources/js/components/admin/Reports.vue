<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-primary-50">
    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-sm shadow-lg border-b border-white/20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center space-x-4">
            <div class="h-10 w-10 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-lg flex items-center justify-center">
              <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
              </svg>
            </div>
            <div>
              <h1 class="text-xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent">
                Reports & Analytics
              </h1>
              <p class="text-xs text-gray-500">Employee Performance Insights</p>
            </div>
          </div>
          <div class="flex items-center space-x-4">
            <router-link
              to="/admin/dashboard"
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
        <!-- Filters -->
        <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-6 mb-8">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Filter Reports</h3>
          <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
              <input
                v-model="filters.start_date"
                type="date"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
              <input
                v-model="filters.end_date"
                type="date"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Employee</label>
              <select
                v-model="filters.employee_id"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
              >
                <option value="">All Employees</option>
                <option v-for="employee in employees" :key="employee.id" :value="employee.id">
                  {{ employee.name }}
                </option>
              </select>
            </div>
            <div class="flex items-end space-x-2">
              <button
                @click="loadReports"
                class="bg-primary-500 hover:bg-primary-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200"
              >
                Apply Filters
              </button>
              <button
                @click="exportReport"
                class="bg-success-500 hover:bg-success-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200"
              >
                Export Excel
              </button>
            </div>
          </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
          <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-gradient-to-r from-primary-500 to-primary-600 rounded-xl flex items-center justify-center">
                  <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Logs</p>
                <p class="text-2xl font-bold text-gray-900">{{ summary.total_logs || 0 }}</p>
              </div>
            </div>
          </div>

          <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-gradient-to-r from-warning-500 to-warning-600 rounded-xl flex items-center justify-center">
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
                <div class="w-12 h-12 bg-gradient-to-r from-danger-500 to-danger-600 rounded-xl flex items-center justify-center">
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

          <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-gradient-to-r from-success-500 to-success-600 rounded-xl flex items-center justify-center">
                  <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Work Hours</p>
                <p class="text-2xl font-bold text-gray-900">{{ summary.totalWorkingTime?.formatted || '0:00' }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
          <!-- Attendance Trend Chart -->
          <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Attendance Trend</h3>
            <div class="h-64">
              <canvas ref="attendanceChart"></canvas>
            </div>
          </div>

          <!-- Working Hours Trend Chart -->
          <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Working Hours Trend</h3>
            <div class="h-64">
              <canvas ref="workingHoursChart"></canvas>
            </div>
          </div>

          <!-- Status Distribution Chart -->
          <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Distribution</h3>
            <div class="h-64">
              <canvas ref="statusChart"></canvas>
            </div>
          </div>

          <!-- Late Arrivals Trend Chart -->
          <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Late Arrivals Trend</h3>
            <div class="h-64">
              <canvas ref="lateArrivalsChart"></canvas>
            </div>
          </div>
        </div>

        <!-- Performance Tables -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
          <!-- Top Late Employees -->
          <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Late Employees</h3>
            <div class="space-y-3">
              <div
                v-for="(employee, index) in analytics.top_late_employees"
                :key="employee.name"
                class="flex items-center justify-between p-3 bg-gradient-to-r from-gray-50 to-white rounded-lg"
              >
                <div class="flex items-center space-x-3">
                  <div class="w-8 h-8 bg-gradient-to-r from-warning-500 to-warning-600 rounded-full flex items-center justify-center text-white text-sm font-bold">
                    {{ index + 1 }}
                  </div>
                  <span class="text-sm font-medium text-gray-900">{{ employee.name }}</span>
                </div>
                <span class="text-sm font-semibold text-warning-600">{{ employee.late_count }} times</span>
              </div>
            </div>
          </div>

          <!-- Most Productive Employees -->
          <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Most Productive Employees</h3>
            <div class="space-y-3">
              <div
                v-for="(employee, index) in analytics.most_productive_employees"
                :key="employee.name"
                class="flex items-center justify-between p-3 bg-gradient-to-r from-gray-50 to-white rounded-lg"
              >
                <div class="flex items-center space-x-3">
                  <div class="w-8 h-8 bg-gradient-to-r from-success-500 to-success-600 rounded-full flex items-center justify-center text-white text-sm font-bold">
                    {{ index + 1 }}
                  </div>
                  <span class="text-sm font-medium text-gray-900">{{ employee.name }}</span>
                </div>
                <span class="text-sm font-semibold text-success-600">{{ employee.formatted_time }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Reports Table -->
        <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20">
          <div class="px-6 py-4 border-b border-gray-200/50">
            <h3 class="text-lg font-semibold text-gray-900">Attendance Reports</h3>
          </div>
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50/50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employee</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Login Time</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Logout Time</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Work Hours</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="log in attendanceLogs" :key="log.id" class="hover:bg-gray-50">
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div class="flex-shrink-0 h-10 w-10">
                        <div class="h-10 w-10 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-full flex items-center justify-center">
                          <span class="text-white text-sm font-bold">{{ log.user.name.charAt(0).toUpperCase() }}</span>
                        </div>
                      </div>
                      <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900">{{ log.user.name }}</div>
                        <div class="text-sm text-gray-500">{{ log.user.email }}</div>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ formatDateTime(log.login_time) }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ log.logout_time ? formatDateTime(log.logout_time) : 'Still Active' }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ log.work_hours || '0:00' }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span v-if="log.late_reason" class="px-2 py-1 text-xs font-medium rounded-full bg-warning-100 text-warning-800">
                      Late
                    </span>
                    <span v-if="log.early_exit_reason" class="px-2 py-1 text-xs font-medium rounded-full bg-danger-100 text-danger-800">
                      Early Exit
                    </span>
                    <span v-if="!log.late_reason && !log.early_exit_reason" class="px-2 py-1 text-xs font-medium rounded-full bg-success-100 text-success-800">
                      On Time
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <button
                      @click="viewEmployeeReport(log.user.id)"
                      class="text-primary-600 hover:text-primary-900 mr-3"
                    >
                      View Details
                    </button>
                    <button
                      v-if="log.late_reason && !log.admin_late_note"
                      @click="showAdminNoteModal(log)"
                      class="text-warning-600 hover:text-warning-900 mr-3"
                    >
                      Add Note
                    </button>
                    <button
                      @click="exportEmployeeReport(log.user.id)"
                      class="text-success-600 hover:text-success-900"
                    >
                      Export
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Admin Note Modal -->
    <div v-if="showAdminNoteModalFlag" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
      <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900">Add Admin Note</h3>
            <button @click="closeAdminNoteModal" class="text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>
          
          <div class="mb-4">
            <p class="text-sm text-gray-600 mb-2">
              <strong>Employee:</strong> {{ selectedLog?.user?.name }}
            </p>
            <p class="text-sm text-gray-600 mb-2">
              <strong>Late Reason:</strong> {{ selectedLog?.late_reason }}
            </p>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Admin Note</label>
            <textarea
              v-model="adminNote"
              rows="4"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
              placeholder="Add your note about this late arrival..."
            ></textarea>
          </div>

          <div class="flex justify-end space-x-3">
            <button
              @click="closeAdminNoteModal"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors"
            >
              Cancel
            </button>
            <button
              @click="saveAdminNote"
              :disabled="!adminNote.trim()"
              class="px-4 py-2 text-sm font-medium text-white bg-primary-500 hover:bg-primary-600 disabled:bg-gray-300 disabled:cursor-not-allowed rounded-lg transition-colors"
            >
              Save Note
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Employee Details Modal -->
    <div v-if="showEmployeeDetailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
      <div class="relative top-10 mx-auto p-5 border w-11/12 max-w-6xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
          <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-semibold text-gray-900">
              Employee Details - {{ selectedEmployee?.name }}
            </h3>
            <button @click="showEmployeeDetailsModal = false" class="text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>
          
          <!-- Employee Info -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-gray-50 p-4 rounded-lg">
              <h4 class="font-semibold text-gray-700 mb-2">Personal Information</h4>
              <p class="text-sm text-gray-600"><strong>Name:</strong> {{ selectedEmployee?.name }}</p>
              <p class="text-sm text-gray-600"><strong>Email:</strong> {{ selectedEmployee?.email }}</p>
              <p class="text-sm text-gray-600"><strong>Mobile:</strong> {{ selectedEmployee?.mobile }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
              <h4 class="font-semibold text-gray-700 mb-2">Current Status</h4>
              <p class="text-sm text-gray-600">
                <span class="px-2 py-1 rounded-full text-xs font-medium" 
                      :class="getStatusBadgeClass(selectedEmployee?.current_status?.status)">
                  {{ getStatusText(selectedEmployee?.current_status?.status) }}
                </span>
              </p>
              <p v-if="selectedEmployee?.current_status?.title" class="text-sm text-gray-600 mt-1">
                <strong>Working on:</strong> {{ selectedEmployee?.current_status?.title }}
              </p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
              <h4 class="font-semibold text-gray-700 mb-2">Activity Summary</h4>
              <p class="text-sm text-gray-600"><strong>Total Records:</strong> {{ selectedEmployeeActivity.length }}</p>
              <p class="text-sm text-gray-600"><strong>Date Range:</strong> {{ filters.start_date }} to {{ filters.end_date }}</p>
            </div>
          </div>

          <!-- Activity Table -->
          <div class="bg-white border rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
              <h4 class="text-lg font-semibold text-gray-900">Activity History</h4>
            </div>
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Login Time</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Logout Time</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Work Hours</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notes</th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="log in selectedEmployeeActivity" :key="log.id" class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      {{ formatDate(log.login_time) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      {{ formatTime(log.login_time) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      {{ log.logout_time ? formatTime(log.logout_time) : 'Still Active' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      {{ log.work_hours || '0:00' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span v-if="log.late_reason" class="px-2 py-1 text-xs font-medium rounded-full bg-warning-100 text-warning-800">
                        Late
                      </span>
                      <span v-if="log.early_exit_reason" class="px-2 py-1 text-xs font-medium rounded-full bg-danger-100 text-danger-800">
                        Early Exit
                      </span>
                      <span v-if="!log.late_reason && !log.early_exit_reason" class="px-2 py-1 text-xs font-medium rounded-full bg-success-100 text-success-800">
                        On Time
                      </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      <div v-if="log.late_reason" class="text-xs">
                        <p><strong>Late Reason:</strong> {{ log.late_reason }}</p>
                        <p v-if="log.admin_late_note" class="text-blue-600"><strong>Admin Note:</strong> {{ log.admin_late_note }}</p>
                      </div>
                      <div v-if="log.early_exit_reason" class="text-xs">
                        <p><strong>Early Exit Reason:</strong> {{ log.early_exit_reason }}</p>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="flex justify-end mt-6">
            <button
              @click="showEmployeeDetailsModal = false"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors"
            >
              Close
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import api from '../../services/api';
import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

export default {
  name: 'Reports',
  data() {
    return {
      user: null,
      employees: [],
      attendanceLogs: [],
      summary: {},
      analytics: {},
      filters: {
        start_date: new Date(Date.now() - 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0],
        end_date: new Date().toISOString().split('T')[0],
        employee_id: ''
      },
      charts: {
        attendanceChart: null,
        workingHoursChart: null,
        statusChart: null,
        lateArrivalsChart: null
      },
      showAdminNoteModalFlag: false,
      selectedLog: null,
      adminNote: '',
      showEmployeeDetailsModal: false,
      selectedEmployee: null,
      selectedEmployeeActivity: []
    }
  },
  async mounted() {
    this.user = JSON.parse(localStorage.getItem('user'));
    await this.loadEmployees();
    await this.loadReports();
    await this.loadAnalytics();
  },
  beforeUnmount() {
    // Destroy charts to prevent memory leaks
    Object.values(this.charts).forEach(chart => {
      if (chart) chart.destroy();
    });
  },
  methods: {
    async loadEmployees() {
      try {
        const response = await api.get('/employees');
        if (response.data.status) {
          this.employees = response.data.employees;
        }
      } catch (error) {
        console.error('Error loading employees:', error);
      }
    },
    async loadReports() {
      try {
        const params = new URLSearchParams();
        if (this.filters.start_date) params.append('start_date', this.filters.start_date);
        if (this.filters.end_date) params.append('end_date', this.filters.end_date);
        if (this.filters.employee_id) params.append('employee_id', this.filters.employee_id);

        const response = await api.get(`/reports?${params.toString()}`);
        if (response.data.status) {
          this.attendanceLogs = response.data.attendance_logs.data || [];
          this.summary = response.data.summary || {};
        }
      } catch (error) {
        console.error('Error loading reports:', error);
      }
    },
    async loadAnalytics() {
      try {
        const params = new URLSearchParams();
        if (this.filters.start_date) params.append('start_date', this.filters.start_date);
        if (this.filters.end_date) params.append('end_date', this.filters.end_date);

        const response = await api.get(`/reports/analytics?${params.toString()}`);
        if (response.data.status) {
          this.analytics = response.data.analytics;
          this.createCharts();
        }
      } catch (error) {
        console.error('Error loading analytics:', error);
      }
    },
    createCharts() {
      this.createAttendanceChart();
      this.createWorkingHoursChart();
      this.createStatusChart();
      this.createLateArrivalsChart();
    },
    createAttendanceChart() {
      const ctx = this.$refs.attendanceChart.getContext('2d');
      if (this.charts.attendanceChart) {
        this.charts.attendanceChart.destroy();
      }
      
      this.charts.attendanceChart = new Chart(ctx, {
        type: 'line',
        data: {
          labels: this.analytics.attendance_trend?.labels || [],
          datasets: [{
            label: 'Daily Attendance',
            data: this.analytics.attendance_trend?.data || [],
            borderColor: '#3B82F6',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4,
            fill: true
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            }
          },
          scales: {
            y: {
              beginAtZero: true
            }
          }
        }
      });
    },
    createWorkingHoursChart() {
      const ctx = this.$refs.workingHoursChart.getContext('2d');
      if (this.charts.workingHoursChart) {
        this.charts.workingHoursChart.destroy();
      }
      
      this.charts.workingHoursChart = new Chart(ctx, {
        type: 'bar',
        data: {
          labels: this.analytics.working_hours_trend?.labels || [],
          datasets: [{
            label: 'Working Hours',
            data: this.analytics.working_hours_trend?.data || [],
            backgroundColor: '#10B981',
            borderColor: '#059669',
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            }
          },
          scales: {
            y: {
              beginAtZero: true
            }
          }
        }
      });
    },
    createStatusChart() {
      const ctx = this.$refs.statusChart.getContext('2d');
      if (this.charts.statusChart) {
        this.charts.statusChart.destroy();
      }
      
      this.charts.statusChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
          labels: this.analytics.status_distribution?.labels || [],
          datasets: [{
            data: this.analytics.status_distribution?.data || [],
            backgroundColor: this.analytics.status_distribution?.colors || []
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              position: 'bottom'
            }
          }
        }
      });
    },
    createLateArrivalsChart() {
      const ctx = this.$refs.lateArrivalsChart.getContext('2d');
      if (this.charts.lateArrivalsChart) {
        this.charts.lateArrivalsChart.destroy();
      }
      
      this.charts.lateArrivalsChart = new Chart(ctx, {
        type: 'line',
        data: {
          labels: this.analytics.late_arrivals_trend?.labels || [],
          datasets: [{
            label: 'Late Arrivals',
            data: this.analytics.late_arrivals_trend?.data || [],
            borderColor: '#F59E0B',
            backgroundColor: 'rgba(245, 158, 11, 0.1)',
            tension: 0.4,
            fill: true
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            }
          },
          scales: {
            y: {
              beginAtZero: true
            }
          }
        }
      });
    },
    formatDateTime(dateString) {
      if (!dateString) return 'N/A';
      return new Date(dateString).toLocaleString();
    },
    formatDate(dateString) {
      if (!dateString) return 'N/A';
      return new Date(dateString).toLocaleDateString();
    },
    formatTime(dateString) {
      if (!dateString) return 'N/A';
      return new Date(dateString).toLocaleTimeString();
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
    async exportReport() {
      try {
        const params = new URLSearchParams();
        if (this.filters.start_date) params.append('start_date', this.filters.start_date);
        if (this.filters.end_date) params.append('end_date', this.filters.end_date);
        if (this.filters.employee_id) params.append('employee_id', this.filters.employee_id);

        const response = await api.get(`/reports/export?${params.toString()}`, {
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
    async viewEmployeeReport(employeeId) {
      try {
        // Load employee details and their activity
        const [employeeResponse, activityResponse] = await Promise.all([
          api.get(`/employees/${employeeId}`),
          api.get(`/reports/employee/${employeeId}?start_date=${this.filters.start_date}&end_date=${this.filters.end_date}`)
        ]);

        if (employeeResponse.data.status && activityResponse.data.status) {
          this.selectedEmployee = employeeResponse.data.employee;
          this.selectedEmployeeActivity = activityResponse.data.attendance_logs.data || [];
          this.showEmployeeDetailsModal = true;
        }
      } catch (error) {
        console.error('Error loading employee details:', error);
        alert('Error loading employee details. Please try again.');
      }
    },
    async exportEmployeeReport(employeeId) {
      try {
        const params = new URLSearchParams();
        if (this.filters.start_date) params.append('start_date', this.filters.start_date);
        if (this.filters.end_date) params.append('end_date', this.filters.end_date);

        const response = await api.get(`/reports/employee/${employeeId}/export?${params.toString()}`, {
          responseType: 'blob'
        });
        
        const url = window.URL.createObjectURL(new Blob([response.data]));
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', `employee_report_${employeeId}.xlsx`);
        document.body.appendChild(link);
        link.click();
        link.remove();
      } catch (error) {
        console.error('Error exporting employee report:', error);
      }
    },
    showAdminNoteModal(log) {
      this.selectedLog = log;
      this.adminNote = '';
      this.showAdminNoteModalFlag = true;
    },
    closeAdminNoteModal() {
      this.showAdminNoteModalFlag = false;
      this.selectedLog = null;
      this.adminNote = '';
    },
    async saveAdminNote() {
      if (!this.adminNote.trim()) return;
      
      try {
        const response = await api.post(`/attendance/${this.selectedLog.id}/admin-note`, {
          admin_late_note: this.adminNote
        });
        
        if (response.data.status) {
          // Update the log in the local data
          const logIndex = this.attendanceLogs.findIndex(log => log.id === this.selectedLog.id);
          if (logIndex !== -1) {
            this.attendanceLogs[logIndex].admin_late_note = this.adminNote;
          }
          
          this.closeAdminNoteModal();
          alert('Admin note added successfully!');
        }
      } catch (error) {
        console.error('Error saving admin note:', error);
        alert('Error saving admin note. Please try again.');
      }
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