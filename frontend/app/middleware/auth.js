export default defineNuxtRouteMiddleware((to, from) => {
  // Check if user is authenticated
  if (process.client) {
    const authStore = useAuthStore()
    
    if (!authStore.isAuthenticated) {
      // Redirect unauthenticated users to login page
      return navigateTo('/login')
    }
  }
})