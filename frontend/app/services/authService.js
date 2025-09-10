import api from './api'

class AuthService {
  async login(credentials) {
    try {
      const response = await api.post('/auth/login', credentials)
      
      if (response.success) {
        // Store token in cookie
        const token = useCookie('auth-token', {
          default: () => null,
          httpOnly: false,
          secure: true,
          sameSite: 'strict',
          maxAge: 60 * 60 * 24 * 7 // 7 days
        })
        
        token.value = response.data.token
        
        return response
      }
      
      return response
    } catch (error) {
      throw error
    }
  }

  async register(userData) {
    try {
      const response = await api.post('/auth/register', userData)
      
      if (response.success) {
        // Store token in cookie
        const token = useCookie('auth-token', {
          default: () => null,
          httpOnly: false,
          secure: true,
          sameSite: 'strict',
          maxAge: 60 * 60 * 24 * 7 // 7 days
        })
        
        token.value = response.data.token
        
        return response
      }
      
      return response
    } catch (error) {
      throw error
    }
  }

  async logout() {
    try {
      await api.post('/auth/logout')
    } catch (error) {
      console.error('Logout error:', error)
    } finally {
      // Clear token from cookie
      const token = useCookie('auth-token')
      token.value = null
      
      // Redirect to home
      await navigateTo('/')
    }
  }

  async getCurrentUser() {
    try {
      const response = await api.get('/auth/user')
      return response
    } catch (error) {
      throw error
    }
  }

  isAuthenticated() {
    const token = useCookie('auth-token').value
    return !!token
  }

  getToken() {
    return useCookie('auth-token').value
  }
}

export default new AuthService()