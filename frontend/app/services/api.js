import axios from 'axios'

// Create API instance factory function
const createApiInstance = () => {
  const config = useRuntimeConfig()
  
  const api = axios.create({
    baseURL: config.public.apiUrl,
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json'
    }
  })

  // Request interceptor - Add auth token to requests
  api.interceptors.request.use(
    (config) => {
      const token = useCookie('auth-token').value
      if (token) {
        config.headers.Authorization = `Bearer ${token}`
      }
      return config
    },
    (error) => {
      return Promise.reject(error)
    }
  )

  // Response interceptor - Handle responses and errors
  api.interceptors.response.use(
    (response) => {
      return response.data
    },
    async (error) => {
      // Handle common errors
      if (error.response) {
        const { status, data } = error.response
        
        switch (status) {
          case 401:
            // Unauthorized - clear auth and redirect to login
            // But don't call logout if we're already logging out to prevent infinite loop
            if (!error.config.url.includes('/auth/logout')) {
              const authStore = useAuthStore()
              authStore.logout()
              await navigateTo('/login')
            }
            break
          case 403:
            // Forbidden
            console.error('Access forbidden:', data.message)
            break
          case 404:
            // Not found
            console.error('Resource not found:', data.message)
            break
          case 422:
            // Validation error
            console.error('Validation error:', data.errors)
            break
          case 500:
            // Server error
            console.error('Server error:', data.message)
            break
          default:
            console.error('API Error:', data.message)
        }
        
        return Promise.reject({
          status,
          message: data.message || 'An error occurred',
          errors: data.errors || null,
          success: false
        })
      } else if (error.request) {
        // Network error
        console.error('Network error:', error.message)
        return Promise.reject({
          status: 0,
          message: 'Network error. Please check your connection.',
          success: false
        })
      } else {
        // Other errors
        console.error('Error:', error.message)
        return Promise.reject({
          status: 0,
          message: error.message || 'An unexpected error occurred',
          success: false
        })
      }
    }
  )

  return api
}

// Singleton pattern for API instance
let apiInstance = null

// Export a function that returns the API instance
const getApiInstance = () => {
  if (!apiInstance) {
    apiInstance = createApiInstance()
  }
  return apiInstance
}

// Export default as a proxy that forwards all method calls to the actual API instance
export default new Proxy({}, {
  get(target, prop, receiver) {
    const api = getApiInstance()
    const value = api[prop]
    
    if (typeof value === 'function') {
      return value.bind(api)
    }
    
    return value
  }
})