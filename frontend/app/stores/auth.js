import { defineStore } from 'pinia'
import authService from '~/services/authService'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: null,
    isAuthenticated: false,
    loading: false,
    error: null
  }),
  
  persist: {
    key: 'auth',
    paths: ['user', 'token', 'isAuthenticated']
  },

  getters: {
    isAdmin: (state) => {
      return state.user?.role === 'admin'
    },
    
    isUser: (state) => {
      return state.user?.role === 'user'
    },

    userName: (state) => {
      return state.user?.name || ''
    },

    userEmail: (state) => {
      return state.user?.email || ''
    }
  },

  actions: {
    async login(credentials) {
      this.loading = true
      this.error = null

      try {
        const response = await authService.login(credentials)
        
        if (response.success) {
          this.user = response.data.user
          this.token = response.data.token
          this.isAuthenticated = true
          
          // Redirect based on role
          if (this.isAdmin) {
            await navigateTo('/admin')
          } else {
            await navigateTo('/dashboard')
          }
        }

        return response
      } catch (error) {
        this.error = error.message || 'Login failed'
        throw error
      } finally {
        this.loading = false
      }
    },

    async register(userData) {
      this.loading = true
      this.error = null

      try {
        const response = await authService.register(userData)
        
        if (response.success) {
          this.user = response.data.user
          this.token = response.data.token
          this.isAuthenticated = true
          
          // Redirect to dashboard
          await navigateTo('/dashboard')
        }

        return response
      } catch (error) {
        this.error = error.message || 'Registration failed'
        throw error
      } finally {
        this.loading = false
      }
    },

    async logout() {
      this.loading = true

      try {
        await authService.logout()
      } catch (error) {
        console.error('Logout error:', error)
      } finally {
        // Clear state
        this.user = null
        this.token = null
        this.isAuthenticated = false
        this.loading = false
        this.error = null
      }
    },

    async fetchCurrentUser() {
      // Only fetch if we have a token but no user data
      if (!authService.isAuthenticated()) {
        this.clearAuth()
        return
      }

      if (this.user) {
        return
      }

      this.loading = true

      try {
        const response = await authService.getCurrentUser()
        
        if (response.success) {
          this.user = response.data
          this.isAuthenticated = true
        } else {
          // Invalid response, clear auth
          this.clearAuth()
        }
      } catch (error) {
        // Token might be invalid, clear auth
        this.clearAuth()
        console.error('Failed to fetch user:', error)
      } finally {
        this.loading = false
      }
    },

    async initializeAuth() {
      // Check if user is authenticated on app startup
      if (authService.isAuthenticated()) {
        this.isAuthenticated = true
        await this.fetchCurrentUser()
      } else {
        // Ensure state is cleared if no token
        this.clearAuth()
      }
    },

    clearAuth() {
      this.user = null
      this.token = null
      this.isAuthenticated = false
      this.error = null
      
      // Clear token
      const token = useCookie('auth-token')
      token.value = null
    },

    clearError() {
      this.error = null
    }
  }
})