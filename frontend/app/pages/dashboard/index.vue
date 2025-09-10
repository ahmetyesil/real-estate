<template>
  <div class="min-h-screen">
    <div class="section-container py-12">
      <!-- Header -->
      <div class="text-center mb-16">
        <h1 class="heading-2 mb-4">
          <span class="text-gradient">İlanlarım</span>
        </h1>
        <p class="text-xl text-slate-600 max-w-2xl mx-auto">
          Emlak ilanlarınızı kolayca yönetin, düzenleyin ve takip edin
        </p>
      </div>

      <!-- Actions Bar -->
      <div class="glass backdrop-blur-md bg-white/80 border border-white/50 rounded-2xl shadow-lg p-6 mb-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
          <div class="flex items-center space-x-6">
            <div class="flex items-center space-x-3">
              <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
              </div>
              <div>
                <div class="text-2xl font-bold text-slate-800">{{ properties.length }}</div>
                <div class="text-sm text-slate-500">Toplam İlan</div>
              </div>
            </div>
          </div>
          <NuxtLink to="/properties/create" class="btn-primary flex">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Yeni İlan Ekle
          </NuxtLink>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-20">
        <div class="glass backdrop-blur-md bg-white/80 border border-white/50 rounded-3xl shadow-lg p-12 max-w-md mx-auto">
          <div class="spinner w-16 h-16 mx-auto mb-6"></div>
          <p class="text-xl font-semibold text-slate-600">İlanlar yükleniyor...</p>
          <p class="text-slate-500 mt-2">Lütfen bekleyin</p>
        </div>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="text-center py-20">
        <div class="glass backdrop-blur-md bg-white/80 border border-red-200/50 rounded-3xl shadow-lg p-12 max-w-md mx-auto">
          <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-pink-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" />
            </svg>
          </div>
          <div class="alert-error mb-6">
            <p class="font-semibold">{{ error }}</p>
          </div>
          <button @click="fetchProperties" class="btn-primary">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Tekrar Dene
          </button>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else-if="!properties.length" class="text-center py-20">
        <div class="glass backdrop-blur-md bg-white/80 border border-white/50 rounded-3xl shadow-lg p-16 max-w-2xl mx-auto">
          <div class="w-24 h-24 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-3xl flex items-center justify-center mx-auto mb-8">
            <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
          </div>
          <h3 class="heading-3 mb-4">Henüz İlanınız Yok</h3>
          <p class="text-xl text-slate-600 mb-8 max-w-lg mx-auto">İlk emlak ilanınızı oluşturun ve potansiyel alıcılarla buluşturun. Başlamak çok kolay!</p>
          <NuxtLink to="/properties/create" class="btn-primary text-lg px-8 py-4">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            İlk İlanınızı Oluşturun
          </NuxtLink>
        </div>
      </div>

      <!-- Properties Grid -->
      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div
          v-for="property in properties"
          :key="property.id"
          class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow"
        >
          <!-- Property Image -->
          <div class="relative h-48 bg-gray-200">
            <img
              v-if="property.image"
              :src="getImageUrl(property.image)"
              :alt="property.name"
              class="w-full h-full object-cover"
              @error="onImageError"
            >
            <div 
              v-else
              class="w-full h-full flex items-center justify-center bg-gray-100"
            >
              <svg class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd" />
              </svg>
            </div>

            <!-- Status Badge -->
            <div class="absolute top-2 right-2">
              <span 
                v-if="property.is_approved"
                class="bg-green-500 text-white px-2 py-1 rounded-full text-xs font-medium"
              >
                Onaylı
              </span>
              <span 
                v-else
                class="bg-yellow-500 text-white px-2 py-1 rounded-full text-xs font-medium"
              >
                Beklemede
              </span>
            </div>

            <!-- Category Badge -->
            <div class="absolute top-2 left-2">
              <span class="bg-blue-600 text-white px-2 py-1 rounded text-xs font-medium">
                {{ property.category?.name }}
              </span>
            </div>
          </div>

          <!-- Property Info -->
          <div class="p-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
              {{ property.name }}
            </h3>

            <div class="flex items-center text-gray-600 mb-2">
              <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
              </svg>
              <span class="text-sm">{{ property.district }}, {{ property.city }}</span>
            </div>

            <p class="text-gray-600 text-sm line-clamp-2 mb-4">
              {{ property.description }}
            </p>

            <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
              <span>{{ property.unique_number }}</span>
              <span>{{ formatDate(property.created_at) }}</span>
            </div>

            <!-- Actions -->
            <div class="flex space-x-2">
              <NuxtLink 
                :to="`/properties/${property.id}`"
                class="flex-1 btn-outline text-center text-sm"
              >
                Görüntüle
              </NuxtLink>
              <NuxtLink 
                :to="`/properties/edit/${property.id}`"
                class="flex-1 btn-secondary text-center text-sm"
              >
                Düzenle
              </NuxtLink>
              <button
                @click="confirmDelete(property)"
                class="px-3 py-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-md text-sm font-medium transition-colors"
              >
                Sil
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Pagination -->
      <div v-if="pagination.last_page > 1" class="mt-12 flex justify-center">
        <nav class="flex items-center space-x-2">
          <button
            @click="goToPage(pagination.current_page - 1)"
            :disabled="pagination.current_page <= 1"
            class="px-3 py-2 rounded-md text-sm font-medium text-gray-500 hover:text-gray-700 disabled:opacity-50"
          >
            Önceki
          </button>

          <template v-for="page in visiblePages" :key="page">
            <button
              @click="goToPage(page)"
              :class="{
                'bg-blue-600 text-white': page === pagination.current_page,
                'text-gray-700 hover:text-blue-600': page !== pagination.current_page
              }"
              class="px-3 py-2 rounded-md text-sm font-medium"
            >
              {{ page }}
            </button>
          </template>

          <button
            @click="goToPage(pagination.current_page + 1)"
            :disabled="pagination.current_page >= pagination.last_page"
            class="px-3 py-2 rounded-md text-sm font-medium text-gray-500 hover:text-gray-700 disabled:opacity-50"
          >
            Sonraki
          </button>
        </nav>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div
      v-if="showDeleteModal"
      class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
      @click="closeDeleteModal"
    >
      <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white" @click.stop>
        <div class="mt-3 text-center">
          <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
            <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.664-.833-2.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" />
            </svg>
          </div>
          <h3 class="text-lg font-medium text-gray-900 mt-5">İlanı Sil</h3>
          <div class="mt-2 px-7 py-3">
            <p class="text-sm text-gray-500">
              "{{ propertyToDelete?.name }}" adlı ilanı silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.
            </p>
          </div>
          <div class="flex justify-center space-x-4 mt-6">
            <button
              @click="closeDeleteModal"
              class="btn-outline"
            >
              İptal
            </button>
            <button
              @click="deleteProperty"
              :disabled="deleteLoading"
              class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md font-medium transition-colors disabled:opacity-50"
            >
              <span v-if="deleteLoading" class="flex items-center">
                <div class="spinner w-4 h-4 mr-2 border-white border-t-transparent"></div>
                Siliniyor...
              </span>
              <span v-else>Sil</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import propertyService from '~/services/propertyService'

// SEO
useHead({
  title: 'İlanlarım - Emlak Sitesi',
  meta: [
    { name: 'description', content: 'Emlak ilanlarınızı yönetin, düzenleyin ve takip edin.' }
  ]
})

// Auth check
const authStore = useAuthStore()

// Redirect if not authenticated or admin
onMounted(async () => {
  // Wait for auth initialization to complete
  await authStore.initializeAuth()

  if (!authStore.isAuthenticated || authStore.isAdmin) {
    navigateTo('/login')
  }
})

// Reactive data
const properties = ref([])
const loading = ref(false)
const error = ref(null)
const pagination = ref({})
const showDeleteModal = ref(false)
const propertyToDelete = ref(null)
const deleteLoading = ref(false)

const config = useRuntimeConfig()

// Computed
const visiblePages = computed(() => {
  const current = pagination.value.current_page || 1
  const last = pagination.value.last_page || 1
  const delta = 2
  
  let start = Math.max(1, current - delta)
  let end = Math.min(last, current + delta)
  
  const pages = []
  for (let i = start; i <= end; i++) {
    pages.push(i)
  }
  
  return pages
})

// Methods
const fetchProperties = async (page = 1) => {
  loading.value = true
  error.value = null

  try {
    const response = await propertyService.getMyProperties({ page })
    
    if (response.success) {
      properties.value = response.data.data || response.data
      pagination.value = {
        current_page: response.data.current_page || 1,
        last_page: response.data.last_page || 1,
        total: response.data.total || properties.value.length
      }
    }
  } catch (err) {
    error.value = err.message || 'İlanlar yüklenirken hata oluştu'
    console.error('Error fetching properties:', err)
  } finally {
    loading.value = false
  }
}

const getImageUrl = (imagePath) => {
  if (!imagePath) return ''
  
  if (imagePath.startsWith('http')) {
    return imagePath
  }
  
  return `${config.public.apiUrl.replace('/api', '')}/storage/${imagePath}`
}

const onImageError = (event) => {
  event.target.style.display = 'none'
}

const formatDate = (dateString) => {
  if (!dateString) return ''
  
  const date = new Date(dateString)
  return date.toLocaleDateString('tr-TR', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })
}

const goToPage = (page) => {
  if (page >= 1 && page <= pagination.value.last_page) {
    fetchProperties(page)
  }
}

const confirmDelete = (property) => {
  propertyToDelete.value = property
  showDeleteModal.value = true
}

const closeDeleteModal = () => {
  showDeleteModal.value = false
  propertyToDelete.value = null
}

const deleteProperty = async () => {
  if (!propertyToDelete.value) return

  deleteLoading.value = true

  try {
    await propertyService.deleteProperty(propertyToDelete.value.id)
    
    // Remove from local array
    properties.value = properties.value.filter(p => p.id !== propertyToDelete.value.id)
    
    closeDeleteModal()
    
    // Show success message (you could add a toast notification here)
    console.log('İlan başarıyla silindi')
    
  } catch (err) {
    console.error('Error deleting property:', err)
    alert('İlan silinirken hata oluştu: ' + err.message)
  } finally {
    deleteLoading.value = false
  }
}

// Initialize
onMounted(() => {
  fetchProperties()
})

// Protect route
definePageMeta({
  middleware: 'auth'
})
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>