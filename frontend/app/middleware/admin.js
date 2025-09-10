export default defineNuxtRouteMiddleware((to, from) => {
  // Check if user is authenticated and is admin
  if (process.client) {
    const authStore = useAuthStore()
    
    if (!authStore.isAuthenticated) {
      // Redirect unauthenticated users to login page
      return navigateTo('/login')
    }
    
    if (!authStore.isAdmin) {
      // Redirect non-admin users to dashboard
      return navigateTo('/dashboard')
    }
  }
})