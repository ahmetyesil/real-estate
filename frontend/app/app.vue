<template>
  <div>
    <NuxtRouteAnnouncer />
    <template>
      <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">
        <!-- Header Component -->
        <AppHeader />

        <!-- Main Content -->
        <main class="relative">
          <!-- Background decoration -->
          <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-1/2 -right-1/2 w-full h-full bg-gradient-to-bl from-blue-100/30 to-transparent rounded-full blur-3xl"></div>
            <div class="absolute -bottom-1/2 -left-1/2 w-full h-full bg-gradient-to-tr from-indigo-100/30 to-transparent rounded-full blur-3xl"></div>
          </div>
          <div class="relative z-10">
            <NuxtPage />
          </div>
        </main>

        <!-- Modern Footer -->
        <footer class="relative mt-20 bg-gradient-to-br from-slate-800 via-slate-900 to-indigo-900 text-white overflow-hidden">
          <!-- Background decoration -->
          <div class="absolute inset-0">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-gradient-to-br from-blue-500/10 to-purple-600/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-gradient-to-tl from-indigo-500/10 to-blue-600/10 rounded-full blur-3xl"></div>
          </div>
          
          <div class="relative z-10 section-container py-16">
            <!-- Footer content -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-12">
              <!-- Brand Section -->
              <div class="space-y-4">
                <div class="flex items-center space-x-3">
                  <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg">
                    <span class="text-white font-bold text-lg">E</span>
                  </div>
                  <span class="text-2xl font-bold text-gradient bg-gradient-to-r from-blue-400 to-indigo-400 bg-clip-text text-transparent">Emlak Sitesi</span>
                </div>
                <p class="text-slate-300 leading-relaxed">
                  Türkiye'nin en güvenilir emlak platformu. Hayalinizdeki evi bulmanın en kolay yolu.
                </p>
                <div class="flex space-x-4">
                  <div class="w-10 h-10 bg-white/10 backdrop-blur-sm rounded-xl flex items-center justify-center hover:bg-white/20 transition-all duration-300 cursor-pointer hover-lift">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                  </div>
                  <div class="w-10 h-10 bg-white/10 backdrop-blur-sm rounded-xl flex items-center justify-center hover:bg-white/20 transition-all duration-300 cursor-pointer hover-lift">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/></svg>
                  </div>
                  <div class="w-10 h-10 bg-white/10 backdrop-blur-sm rounded-xl flex items-center justify-center hover:bg-white/20 transition-all duration-300 cursor-pointer hover-lift">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.219-.359-1.219c0-1.142.662-1.995 1.488-1.995.702 0 1.041.219 1.041 1.219 0 .738-.469 1.844-.711 2.867-.203.855.428 1.553 1.271 1.553 1.524 0 2.695-1.615 2.695-3.944 0-2.061-1.48-3.5-3.597-3.5-2.449 0-3.896 1.837-3.896 3.739 0 .741.284 1.537.639 1.969a.310.310 0 01.071.297c-.078.315-.251 1.019-.285 1.160a.227.227 0 01-.331.227c-1.233-.574-2.005-2.379-2.005-3.83 0-3.123 2.268-5.992 6.548-5.992 3.435 0 6.105 2.45 6.105 5.709 0 3.413-2.154 6.157-5.142 6.157-1.004 0-1.951-.525-2.272-1.146 0 0-.497 1.9-.618 2.364-.224.864-.832 1.944-1.24 2.603C9.505 23.707 10.739 24 12.017 24c6.624 0 11.99-5.367 11.99-11.988C24.007 5.367 18.641.001 12.017.001z"/></svg>
                  </div>
                </div>
              </div>
              
              <!-- Quick Links -->
              <div class="space-y-4">
                <h3 class="text-xl font-semibold text-white">Hızlı Linkler</h3>
                <div class="space-y-3">
                  <a href="#" class="block text-slate-300 hover:text-white transition-colors duration-300 hover:translate-x-2 transform">Ana Sayfa</a>
                  <a href="#" class="block text-slate-300 hover:text-white transition-colors duration-300 hover:translate-x-2 transform">İlanlar</a>
                  <a href="#" class="block text-slate-300 hover:text-white transition-colors duration-300 hover:translate-x-2 transform">Hakkımızda</a>
                  <a href="#" class="block text-slate-300 hover:text-white transition-colors duration-300 hover:translate-x-2 transform">İletişim</a>
                </div>
              </div>
              
              <!-- Contact Info -->
              <div class="space-y-4">
                <h3 class="text-xl font-semibold text-white">İletişim</h3>
                <div class="space-y-3">
                  <div class="flex items-center space-x-3 text-slate-300">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                    <span>İstanbul, Türkiye</span>
                  </div>
                  <div class="flex items-center space-x-3 text-slate-300">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
                    <span>+90 (555) 123 45 67</span>
                  </div>
                  <div class="flex items-center space-x-3 text-slate-300">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                    <span>info@emlaksitesi.com</span>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Bottom bar -->
            <div class="pt-8 border-t border-slate-700/50">
              <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                <div class="text-center md:text-left">
                  <p class="text-slate-300">&copy; 2025 Emlak Sitesi. Tüm hakları saklıdır.</p>
                </div>
                <div class="flex space-x-6 text-sm text-slate-300">
                  <a href="#" class="hover:text-white transition-colors duration-300">Gizlilik Politikası</a>
                  <a href="#" class="hover:text-white transition-colors duration-300">Kullanım Şartları</a>
                  <a href="#" class="hover:text-white transition-colors duration-300">KVKK</a>
                </div>
              </div>
            </div>
          </div>
        </footer>
      </div>
    </template>

  </div>
</template>
<script setup lang="ts">
import AppHeader from "~~/components/AppHeader.vue";
</script>