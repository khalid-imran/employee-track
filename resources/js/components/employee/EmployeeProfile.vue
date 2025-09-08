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
                Profile Settings
              </h1>
              <p class="text-xs text-gray-500">Manage your account</p>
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
    <div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
      <div class="px-4 py-6 sm:px-0">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <!-- Profile Information -->
          <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Profile Information</h3>
            
            <div class="space-y-6">
              <!-- Profile Picture -->
              <div class="text-center">
                <div class="mx-auto h-24 w-24 bg-gradient-to-r from-success-500 to-primary-500 rounded-full flex items-center justify-center shadow-lg mb-4">
                  <span v-if="!profilePicturePreview" class="text-white text-2xl font-bold">
                    {{ user?.name?.charAt(0).toUpperCase() }}
                  </span>
                  <img v-else :src="profilePicturePreview" alt="Profile" class="h-24 w-24 rounded-full object-cover">
                </div>
                <input
                  type="file"
                  accept="image/*"
                  @change="handleFileChange"
                  class="hidden"
                  ref="fileInput"
                />
                <button
                  @click="$refs.fileInput.click()"
                  class="text-sm text-primary-600 hover:text-primary-500 font-medium"
                >
                  Change Profile Picture
                </button>
              </div>

              <!-- Name -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                <input
                  v-model="profileForm.name"
                  type="text"
                  class="w-full px-3 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-success-500 focus:border-transparent transition-all duration-200"
                />
              </div>

              <!-- Email -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                <input
                  v-model="profileForm.email"
                  type="email"
                  class="w-full px-3 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-success-500 focus:border-transparent transition-all duration-200"
                />
              </div>

              <!-- Mobile -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Mobile Number</label>
                <input
                  v-model="profileForm.mobile"
                  type="tel"
                  class="w-full px-3 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-success-500 focus:border-transparent transition-all duration-200"
                />
              </div>

              <!-- Save Button -->
              <button
                @click="updateProfile"
                :disabled="profileLoading"
                class="w-full bg-gradient-to-r from-success-500 to-primary-500 hover:from-success-600 hover:to-primary-600 text-white py-3 px-4 rounded-xl font-medium transition-all duration-200 transform hover:scale-105 shadow-lg disabled:opacity-50"
              >
                <span v-if="profileLoading" class="flex items-center justify-center">
                  <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  Updating...
                </span>
                <span v-else>Update Profile</span>
              </button>
            </div>
          </div>

          <!-- Change Password -->
          <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Change Password</h3>
            
            <form @submit.prevent="changePassword" class="space-y-6">
              <!-- Current Password -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
                <input
                  v-model="passwordForm.current_password"
                  type="password"
                  required
                  class="w-full px-3 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-success-500 focus:border-transparent transition-all duration-200"
                />
              </div>

              <!-- New Password -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                <input
                  v-model="passwordForm.new_password"
                  type="password"
                  required
                  class="w-full px-3 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-success-500 focus:border-transparent transition-all duration-200"
                />
              </div>

              <!-- Confirm Password -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
                <input
                  v-model="passwordForm.new_password_confirmation"
                  type="password"
                  required
                  class="w-full px-3 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-success-500 focus:border-transparent transition-all duration-200"
                />
              </div>

              <!-- Change Password Button -->
              <button
                type="submit"
                :disabled="passwordLoading"
                class="w-full bg-gradient-to-r from-warning-500 to-warning-600 hover:from-warning-600 hover:to-warning-700 text-white py-3 px-4 rounded-xl font-medium transition-all duration-200 transform hover:scale-105 shadow-lg disabled:opacity-50"
              >
                <span v-if="passwordLoading" class="flex items-center justify-center">
                  <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  Changing...
                </span>
                <span v-else>Change Password</span>
              </button>
            </form>
          </div>
        </div>

        <!-- Messages -->
        <div v-if="error" class="mt-6 bg-danger-50 border border-danger-200 text-danger-700 px-4 py-3 rounded-xl flex items-center space-x-2">
          <svg class="h-5 w-5 text-danger-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
          <span class="text-sm font-medium">{{ error }}</span>
        </div>

        <div v-if="success" class="mt-6 bg-success-50 border border-success-200 text-success-700 px-4 py-3 rounded-xl flex items-center space-x-2">
          <svg class="h-5 w-5 text-success-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
          <span class="text-sm font-medium">{{ success }}</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import api from '../../services/api';

export default {
  name: 'EmployeeProfile',
  data() {
    return {
      user: null,
      profileForm: {
        name: '',
        email: '',
        mobile: ''
      },
      passwordForm: {
        current_password: '',
        new_password: '',
        new_password_confirmation: ''
      },
      profilePicture: null,
      profilePicturePreview: null,
      profileLoading: false,
      passwordLoading: false,
      error: null,
      success: null
    }
  },
  async mounted() {
    this.user = JSON.parse(localStorage.getItem('user'));
    this.profileForm = {
      name: this.user.name,
      email: this.user.email,
      mobile: this.user.mobile || ''
    };
    if (this.user.profile_picture) {
      this.profilePicturePreview = `/storage/${this.user.profile_picture}`;
    }
  },
  methods: {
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
    async updateProfile() {
      this.profileLoading = true;
      this.error = null;
      this.success = null;

      try {
        const formData = new FormData();
        formData.append('name', this.profileForm.name);
        formData.append('email', this.profileForm.email);
        formData.append('mobile', this.profileForm.mobile);
        
        if (this.profilePicture) {
          formData.append('profile_picture', this.profilePicture);
        }

        const response = await api.post('/me', formData, {
          headers: { 'Content-Type': 'multipart/form-data' }
        });

        if (response.data.status) {
          this.success = 'Profile updated successfully!';
          // Update local storage
          const updatedUser = { ...this.user, ...this.profileForm };
          localStorage.setItem('user', JSON.stringify(updatedUser));
        }
      } catch (error) {
        this.error = error.response?.data?.message || 'Failed to update profile';
      } finally {
        this.profileLoading = false;
      }
    },
    async changePassword() {
      this.passwordLoading = true;
      this.error = null;
      this.success = null;

      try {
        const response = await api.post('/change-password', this.passwordForm);
        if (response.data.status) {
          this.success = 'Password changed successfully!';
          this.passwordForm = {
            current_password: '',
            new_password: '',
            new_password_confirmation: ''
          };
        }
      } catch (error) {
        this.error = error.response?.data?.message || 'Failed to change password';
      } finally {
        this.passwordLoading = false;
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
        this.$router.push('/employee/login');
      }
    }
  }
}
</script>
