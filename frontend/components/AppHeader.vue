<template>
  <header class="glass backdrop-blur-xl bg-white/80 border-b border-white/20 sticky top-0 z-50 shadow-lg py-3">
    <div class="section-container">
      <div class="flex justify-between items-center h-20">
        <!-- Logo/Brand -->
        <div class="flex items-center">
          <NuxtLink to="/" class="flex items-center space-x-3 group">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300 group-hover:-rotate-3">
              <span class="text-white font-bold text-lg">E</span>
            </div>
            <span class="text-2xl font-bold text-gradient bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent group-hover:from-blue-600 group-hover:to-indigo-600 transition-all duration-300">Emlak Sitesi</span>
          </NuxtLink>
        </div>

        <!-- Navigation Menu -->
        <div class="flex items-center space-x-6">
          <!-- Navigation Links -->
          <nav class="hidden md:flex items-center space-x-8">
            <NuxtLink 
              to="/" 
              class="relative text-slate-700 hover:text-blue-600 transition-all duration-300 font-semibold text-lg px-4 py-2 rounded-xl hover:bg-blue-50/80 hover:backdrop-blur-sm"
              :class="{ 'text-blue-600 bg-blue-50/80': $route.path === '/' }"
            >
              Ana Sayfa
              <div v-if="$route.path === '/'" class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-6 h-1 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-full"></div>
            </NuxtLink>
            <NuxtLink 
              to="/dashboard" 
              class="relative text-slate-700 hover:text-blue-600 transition-all duration-300 font-semibold text-lg px-4 py-2 rounded-xl hover:bg-blue-50/80 hover:backdrop-blur-sm"
              :class="{ 'text-blue-600 bg-blue-50/80': $route.path === '/dashboard' }"
            >
              Dashboard
              <div v-if="$route.path === '/dashboard'" class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-6 h-1 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-full"></div>
            </NuxtLink>
            <NuxtLink 
              to="/admin" 
              class="relative text-slate-700 hover:text-blue-600 transition-all duration-300 font-semibold text-lg px-4 py-2 rounded-xl hover:bg-blue-50/80 hover:backdrop-blur-sm"
              :class="{ 'text-blue-600 bg-blue-50/80': $route.path === '/admin' }"
            >
              Admin
              <div v-if="$route.path === '/admin'" class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-6 h-1 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-full"></div>
            </NuxtLink>
          </nav>

          <!-- User Menu -->
          <div class="flex items-center space-x-4">
            <!-- Logged in user display -->
            <div v-if="authStore.isAuthenticated" class="flex items-center space-x-4">
              <div class="hidden sm:block text-right">
                <p class="text-sm font-semibold text-slate-800">{{ authStore.userName }}</p>
                <p class="text-xs text-slate-500">{{ authStore.userEmail }}</p>
              </div>
              <div class="relative">
                <button 
                  @click="showUserMenu = !showUserMenu"
                  class="flex items-center px-2 py-1 bg-gradient-to-r from-blue-500/10 to-indigo-500/10 backdrop-blur-sm rounded-xl border border-blue-200/50 space-x-2 text-slate-700 hover:from-blue-500/20 hover:to-indigo-500/20 hover:border-blue-300/50 transition-all duration-300 shadow-md hover:shadow-lg"
                >
                  <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-lg flex items-center justify-center text-white font-semibold text-sm">
                    {{ authStore.userName?.charAt(0)?.toUpperCase() }}
                  </div>
                  <span class="text-slate-800 font-medium">
                    {{ authStore.userName }}
                  </span>
                  <svg class="w-4 h-4 transition-transform duration-300" :class="{ 'rotate-180': showUserMenu }" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                  </svg>
                </button>
                
                <!-- User Dropdown Menu -->
                <div 
                  v-show="showUserMenu"
                  class="absolute right-0 mt-3 w-64 bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl py-2 z-50 border border-white/50 overflow-hidden"
                  @click.stop
                >
                  <div class="px-4 py-3 border-b border-slate-100">
                    <p class="text-sm font-semibold text-slate-800">{{ authStore.userName }}</p>
                    <p class="text-xs text-slate-500">{{ authStore.userEmail }}</p>
                  </div>
                  <button 
                    @click="handleLogout"
                    class="flex items-center w-full text-left px-4 py-3 text-sm text-slate-700 hover:bg-red-50 hover:text-red-600 transition-all duration-300 space-x-3"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Çıkış Yap</span>
                  </button>
                </div>
              </div>
            </div>

            <!-- Login button when not logged in -->
            <div v-else class="flex items-center space-x-3">
              <button 
                @click="handleLogin"
                class="flex btn-primary"
              >
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                </svg>
                Giriş Yap
              </button>
            </div>
          </div>

          <!-- Mobile Menu Button -->
          <button 
            @click="showMobileMenu = !showMobileMenu"
            class="md:hidden p-2 rounded-md text-gray-600 hover:text-blue-600 hover:bg-gray-100 transition-colors"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path 
                v-if="!showMobileMenu"
                stroke-linecap="round" 
                stroke-linejoin="round" 
                stroke-width="2" 
                d="M4 6h16M4 12h16M4 18h16"
              />
              <path 
                v-else
                stroke-linecap="round" 
                stroke-linejoin="round" 
                stroke-width="2" 
                d="M6 18L18 6M6 6l12 12"
              />
            </svg>
          </button>
        </div>
      </div>

      <!-- Mobile Menu -->
      <div v-show="showMobileMenu" class="md:hidden border-t border-gray-200 py-4">
        <nav class="flex flex-col space-y-4">
          <NuxtLink 
            to="/" 
            @click="showMobileMenu = false"
            class="text-gray-600 hover:text-blue-600 transition-colors font-medium px-2"
            :class="{ 'text-blue-600': $route.path === '/' }"
          >
            Ana Sayfa
          </NuxtLink>
          <NuxtLink 
            to="/dashboard" 
            @click="showMobileMenu = false"
            class="text-gray-600 hover:text-blue-600 transition-colors font-medium px-2"
            :class="{ 'text-blue-600': $route.path === '/dashboard' }"
          >
            Dashboard
          </NuxtLink>
          <NuxtLink 
            to="/admin" 
            @click="showMobileMenu = false"
            class="text-gray-600 hover:text-blue-600 transition-colors font-medium px-2"
            :class="{ 'text-blue-600': $route.path === '/admin' }"
          >
            Admin
          </NuxtLink>
          
          <!-- Mobile User Info -->
          <div v-if="authStore.isAuthenticated" class="pt-4 border-t border-gray-200 px-2 w-[200px]">
            <p class="text-sm font-medium text-gray-900 mb-1">{{ authStore.userName }}</p>
            <p class="text-xs text-gray-500 mb-3">{{ authStore.userEmail }}</p>
            <button 
              @click="handleLogout"
              class="text-sm text-red-600 hover:text-red-800 font-medium"
            >
              Çıkış Yap
            </button>
          </div>
          <div v-else class="pt-4 border-t border-gray-200 px-2 flex">
            <button 
              @click="handleLogin"
              class="btn-primary text-sm w-full"
            >
              Giriş Yap
            </button>
          </div>
        </nav>
      </div>
    </div>
  </header>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { useAuthStore } from '~/stores/auth'

const authStore = useAuthStore()
const showUserMenu = ref(false)
const showMobileMenu = ref(false)

// Close menus when clicking outside
const closeMenus = (event) => {
  if (!event.target.closest('.relative')) {
    showUserMenu.value = false
  }
  if (!event.target.closest('.md\\:hidden')) {
    showMobileMenu.value = false
  }
}

onMounted(() => {
  // Initialize auth store
  authStore.initializeAuth()
  
  // Add click listener to close menus
  document.addEventListener('click', closeMenus)
})

onUnmounted(() => {
  document.removeEventListener('click', closeMenus)
})

const handleLogin = async () => {
  try {
    // Redirect to login page for proper authentication
    await navigateTo('/login')
    showMobileMenu.value = false
  } catch (error) {
    console.error('Navigation error:', error)
  }
}

const handleLogout = () => {
  authStore.logout()
  showUserMenu.value = false
  showMobileMenu.value = false
  
  // Redirect to home page after logout
  navigateTo('/')
}
</script>