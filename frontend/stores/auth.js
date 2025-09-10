import { defineStore } from 'pinia'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    isLoggedIn: false,
    token: null
  }),

  getters: {
    getUserName: (state) => {
      return state.user?.name || 'Kullanıcı'
    },
    getUserEmail: (state) => {
      return state.user?.email || ''
    }
  },

  actions: {
    // Login işlemi
    login(userData, token) {
      this.user = userData
      this.token = token
      this.isLoggedIn = true
      
      // Token'ı localStorage'a kaydet
      if (process.client) {
        localStorage.setItem('auth_token', token)
        localStorage.setItem('user_data', JSON.stringify(userData))
      }
    },

    // Logout işlemi
    logout() {
      this.user = null
      this.token = null
      this.isLoggedIn = false
      
      // localStorage'dan temizle
      if (process.client) {
        localStorage.removeItem('auth_token')
        localStorage.removeItem('user_data')
      }
    },

    // Uygulama başlarken kullanıcı bilgilerini yükle
    initializeAuth() {
      if (process.client) {
        const token = localStorage.getItem('auth_token')
        const userData = localStorage.getItem('user_data')
        console.log('token',token)
        if (token && userData) {
          try {
            this.user = JSON.parse(userData)
            this.token = token
            this.isLoggedIn = true
          } catch (error) {
            console.error('Auth initialization error:', error)
            this.logout()
          }
        }
      }
    },

    // Kullanıcı bilgilerini güncelle
    updateUser(userData) {
      this.user = { ...this.user, ...userData }
      
      if (process.client) {
        localStorage.setItem('user_data', JSON.stringify(this.user))
      }
    }
  }
})