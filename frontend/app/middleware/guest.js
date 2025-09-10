export default defineNuxtRouteMiddleware((to, from) => {
  const { $auth } = useNuxtApp()
  
  // Check if user is authenticated
  if (process.client) {
    const authStore = useAuthStore()
    
    if (authStore.isAuthenticated) {
      // Redirect authenticated users based on their role
      if (authStore.isAdmin) {
        return navigateTo('/admin')
      } else {
        return navigateTo('/dashboard')
      }
    }
  }
})