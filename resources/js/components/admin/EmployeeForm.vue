<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-primary-50">
    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-sm shadow-lg border-b border-white/20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center space-x-4">
            <div class="h-10 w-10 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-lg flex items-center justify-center">
              <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
              </svg>
            </div>
            <div>
              <h1 class="text-xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent">
                {{ isEdit ? 'Edit Employee' : 'Add Employee' }}
              </h1>
              <p class="text-xs text-gray-500">Manage employee details</p>
            </div>
          </div>
          <div class="flex items-center space-x-4">
            <router-link
              to="/admin/employees"
              class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium"
            >
              Back to List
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
    <div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
      <div class="px-4 py-6 sm:px-0">
        <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-8">
          <form @submit.prevent="saveEmployee" class="space-y-6">
            <!-- Name Field -->
            <div>
              <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                Full Name *
              </label>
              <input
                id="name"
                v-model="form.name"
                type="text"
                required
                class="w-full px-3 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200"
                placeholder="Enter full name"
              />
            </div>

            <!-- Email Field -->
            <div>
              <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                Email Address *
              </label>
              <input
                id="email"
                v-model="form.email"
                type="email"
                required
                class="w-full px-3 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200"
                placeholder="Enter email address"
              />
            </div>

            <!-- Mobile Field -->
            <div>
              <label for="mobile" class="block text-sm font-medium text-gray-700 mb-2">
                Mobile Number
              </label>
              <input
                id="mobile"
                v-model="form.mobile"
                type="tel"
                class="w-full px-3 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200"
                placeholder="Enter mobile number"
              />
            </div>

            <!-- Password Fields -->
            <div v-if="!isEdit">
              <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                Password *
              </label>
              <input
                id="password"
                v-model="form.password"
                type="password"
                :required="!isEdit"
                class="w-full px-3 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200"
                placeholder="Enter password"
              />
            </div>

            <div v-if="!isEdit">
              <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                Confirm Password *
              </label>
              <input
                id="password_confirmation"
                v-model="form.password_confirmation"
                type="password"
                :required="!isEdit"
                class="w-full px-3 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200"
                placeholder="Confirm password"
              />
            </div>

            <!-- Profile Picture -->
            <div>
              <label for="profile_picture" class="block text-sm font-medium text-gray-700 mb-2">
                Profile Picture
              </label>
              <div class="flex items-center space-x-4">
                <div v-if="profilePicturePreview" class="flex-shrink-0">
                  <img :src="profilePicturePreview" alt="Profile preview" class="h-20 w-20 rounded-full object-cover">
                </div>
                <div class="flex-1">
                  <input
                    id="profile_picture"
                    type="file"
                    accept="image/*"
                    @change="handleFileChange"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100"
                  />
                  <p class="mt-1 text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                </div>
              </div>
            </div>

            <!-- Error Message -->
            <div v-if="error" class="bg-danger-50 border border-danger-200 text-danger-700 px-4 py-3 rounded-xl flex items-center space-x-2">
              <svg class="h-5 w-5 text-danger-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <span class="text-sm font-medium">{{ error }}</span>
            </div>

            <!-- Success Message -->
            <div v-if="success" class="bg-success-50 border border-success-200 text-success-700 px-4 py-3 rounded-xl flex items-center space-x-2">
              <svg class="h-5 w-5 text-success-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <span class="text-sm font-medium">{{ success }}</span>
            </div>

            <!-- Action Buttons -->
            <div class="flex space-x-4">
              <button
                type="submit"
                :disabled="loading"
                class="flex-1 bg-gradient-to-r from-primary-500 to-secondary-500 hover:from-primary-600 hover:to-secondary-600 text-white py-3 px-4 rounded-xl font-medium transition-all duration-200 transform hover:scale-105 shadow-lg disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <span v-if="loading" class="flex items-center justify-center">
                  <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  {{ loading ? 'Saving...' : (isEdit ? 'Update Employee' : 'Create Employee') }}
                </span>
                <span v-else>{{ isEdit ? 'Update Employee' : 'Create Employee' }}</span>
              </button>
              <router-link
                to="/admin/employees"
                class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-3 px-4 rounded-xl font-medium text-center transition-all duration-200"
              >
                Cancel
              </router-link>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import api from '../../services/api';

export default {
  name: 'EmployeeForm',
  data() {
    return {
      form: {
        name: '',
        email: '',
        mobile: '',
        password: '',
        password_confirmation: ''
      },
      profilePicture: null,
      profilePicturePreview: null,
      loading: false,
      error: null,
      success: null,
      isEdit: false,
      employeeId: null
    }
  },
  async mounted() {
    this.employeeId = this.$route.params.id;
    this.isEdit = !!this.employeeId;
    
    if (this.isEdit) {
      await this.loadEmployee();
    }
  },
  methods: {
    async loadEmployee() {
      try {
        const response = await api.get(`/employees/${this.employeeId}`);
        if (response.data.status) {
          const employee = response.data.employee;
          this.form = {
            name: employee.name,
            email: employee.email,
            mobile: employee.mobile || '',
            password: '',
            password_confirmation: ''
          };
          if (employee.profile_picture) {
            this.profilePicturePreview = `/storage/${employee.profile_picture}`;
          }
        }
      } catch (error) {
        console.error('Error loading employee:', error);
        this.error = 'Failed to load employee details';
      }
    },
    handleFileChange(event) {
      const file = event.target.files[0];
      if (file) {
        this.profilePicture = file;
        const reader = new FileReader();
        reader.onload = (e) => {
          this.profilePicturePreview = e.target.result;
        };
        reader.readAsDataURL(file);
      }
    },
    async saveEmployee() {
      this.loading = true;
      this.error = null;
      this.success = null;

      try {
        const formData = new FormData();
        formData.append('name', this.form.name);
        formData.append('email', this.form.email);
        formData.append('mobile', this.form.mobile);
        
        if (this.form.password) {
          formData.append('password', this.form.password);
          formData.append('password_confirmation', this.form.password_confirmation);
        }
        
        if (this.profilePicture) {
          formData.append('profile_picture', this.profilePicture);
        }

        let response;
        if (this.isEdit) {
          response = await api.post(`/employees/${this.employeeId}`, formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
          });
        } else {
          response = await api.post('/employees', formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
          });
        }

        if (response.data.status) {
          this.success = this.isEdit ? 'Employee updated successfully!' : 'Employee created successfully!';
          setTimeout(() => {
            this.$router.push('/admin/employees');
          }, 1500);
        }
      } catch (error) {
        this.error = error.response?.data?.message || 'An error occurred';
      } finally {
        this.loading = false;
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
