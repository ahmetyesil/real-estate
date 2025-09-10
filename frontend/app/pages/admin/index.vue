<template>
  <div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Admin Panel</h1>
        <p class="mt-2 text-gray-600">Tüm emlak ilanlarını yönetin ve onaylayın</p>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-lg shadow-md">
          <div class="flex items-center">
            <div class="p-2 bg-blue-100 rounded-lg">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
              </svg>
            </div>
            <div class="ml-4">
              <h3 class="text-lg font-semibold text-gray-900">{{ totalProperties }}</h3>
              <p class="text-sm text-gray-600">Toplam İlan</p>
            </div>
          </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
          <div class="flex items-center">
            <div class="p-2 bg-green-100 rounded-lg">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-4">
              <h3 class="text-lg font-semibold text-gray-900">{{ approvedCount }}</h3>
              <p class="text-sm text-gray-600">Onaylı İlan</p>
            </div>
          </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
          <div class="flex items-center">
            <div class="p-2 bg-yellow-100 rounded-lg">
              <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-4">
              <h3 class="text-lg font-semibold text-gray-900">{{ pendingCount }}</h3>
              <p class="text-sm text-gray-600">Bekleyen İlan</p>
            </div>
          </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
          <div class="flex items-center">
            <div class="p-2 bg-purple-100 rounded-lg">
              <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
            </div>
            <div class="ml-4">
              <h3 class="text-lg font-semibold text-gray-900">{{ totalUsers }}</h3>
              <p class="text-sm text-gray-600">Toplam Kullanıcı</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Filters -->
      <div class="bg-white p-6 rounded-lg shadow-md mb-8">
        <div class="flex flex-col sm:flex-row gap-4 items-center">
          <div class="w-[200px]">
            <label class="block text-sm font-medium text-gray-700 mb-2">Durum</label>
            <select v-model="filters.status" @change="fetchProperties(1)" class="form-input">
              <option value="">Tümü</option>
              <option value="pending">Bekleyen</option>
              <option value="approved">Onaylı</option>
            </select>
          </div>
          <div class="pt-6">
            <button @click="clearFilters" class="btn-outline">
              Temizle
            </button>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-12">
        <div class="spinner w-12 h-12 mx-auto mb-4"></div>
        <p class="text-gray-600">İlanlar yükleniyor...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="text-center py-12">
        <div class="alert-error max-w-md mx-auto">
          <p>{{ error }}</p>
          <button @click="fetchProperties" class="btn-primary mt-4">
            Tekrar Dene
          </button>
        </div>
      </div>

      <!-- Properties Table -->
      <div v-else class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
          <h3 class="text-lg font-medium text-gray-900">
            İlanlar ({{ properties.length }} / {{ pagination.total || 0 }})
          </h3>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  İlan
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Kategori
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Konum
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Kullanıcı
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Durum
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Tarih
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  İşlemler
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="property in properties" :key="property.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="h-12 w-16 flex-shrink-0">
                      <img
                        v-if="property.image"
                        :src="getImageUrl(property.image)"
                        :alt="property.name"
                        class="h-12 w-16 rounded-md object-cover"
                        @error="onImageError"
                      >
                      <div v-else class="h-12 w-16 bg-gray-200 rounded-md flex items-center justify-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd" />
                        </svg>
                      </div>
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900 max-w-xs truncate">
                        {{ property.name }}
                      </div>
                      <div class="text-sm text-gray-500 font-mono">
                        {{ property.unique_number }}
                      </div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  {{ property.category?.name }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  {{ property.district }}, {{ property.city }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  {{ property.user?.name }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span 
                    v-if="property.is_approved"
                    class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800"
                  >
                    Onaylı
                  </span>
                  <span 
                    v-else
                    class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800"
                  >
                    Beklemede
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ formatDate(property.created_at) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                  <NuxtLink 
                    :to="`/properties/${property.id}`"
                    class="text-blue-600 hover:text-blue-900"
                  >
                    Görüntüle
                  </NuxtLink>
                  <button
                    v-if="!property.is_approved"
                    @click="updateApproval(property, true)"
                    :disabled="approvalLoading[property.id]"
                    class="text-green-600 hover:text-green-900 disabled:opacity-50"
                  >
                    Onayla
                  </button>
                  <button
                    v-if="property.is_approved"
                    @click="updateApproval(property, false)"
                    :disabled="approvalLoading[property.id]"
                    class="text-red-600 hover:text-red-900 disabled:opacity-50"
                  >
                    Reddet
                  </button>
                  <button
                    @click="confirmDelete(property)"
                    class="text-red-600 hover:text-red-900"
                  >
                    Sil
                  </button>
                </td>
              </tr>

              <!-- Empty State -->
              <tr v-if="!properties.length && !loading">
                <td colspan="7" class="px-6 py-12 text-center">
                  <div class="text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                  </div>
                  <h3 class="text-lg font-medium text-gray-900 mb-2">İlan Bulunamadı</h3>
                  <p class="text-gray-600">Filtreleme kriterlerinize uygun ilan bulunmamaktadır.</p>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="pagination.last_page > 1" class="bg-white px-4 py-3 border-t border-gray-200">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-700">
              {{ (pagination.current_page - 1) * 20 + 1 }} - {{ Math.min(pagination.current_page * 20, pagination.total) }} / {{ pagination.total }} sonuç
            </div>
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
              "{{ propertyToDelete?.name }}" adlı ilanı kalıcı olarak silmek istediğinizden emin misiniz?
            </p>
          </div>
          <div class="flex justify-center space-x-4 mt-6">
            <button @click="closeDeleteModal" class="btn-outline">İptal</button>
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
import categoryService from '~/services/categoryService'

// SEO
useHead({
  title: 'Admin Panel - Emlak Sitesi',
  meta: [
    { name: 'description', content: 'Emlak ilanlarını yönetin ve onaylayın.' }
  ]
})

// Auth check
const authStore = useAuthStore()

// Redirect if not authenticated or not admin
onMounted(() => {
  if (!authStore.isAuthenticated || !authStore.isAdmin) {
    navigateTo('/login')
  }
})

// Reactive data
const properties = ref([])
const categories = ref([])
const loading = ref(false)
const error = ref(null)
const pagination = ref({})
const approvalLoading = ref({})
const showDeleteModal = ref(false)
const propertyToDelete = ref(null)
const deleteLoading = ref(false)
const searchQuery = ref('')

const filters = ref({
  status: '',
  category_id: ''
})

const config = useRuntimeConfig()

// Computed stats
const totalProperties = computed(() => pagination.value.total || 0)
const approvedCount = computed(() => properties.value.filter(p => p.is_approved).length)
const pendingCount = computed(() => properties.value.filter(p => !p.is_approved).length)
const totalUsers = computed(() => {
  // This would normally come from an API call to get user stats
  const uniqueUsers = new Set(properties.value.map(p => p.user_id))
  return uniqueUsers.size
})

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

// Debounced search
let searchTimeout = null
const debouncedSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    fetchProperties(1)
  }, 500)
}

// Methods
const fetchProperties = async (page = 1) => {
  loading.value = true
  error.value = null

  try {
    const params = {
      page,
      ...Object.fromEntries(
        Object.entries(filters.value).filter(([_, v]) => v !== '' && v !== null)
      )
    }

    if (searchQuery.value) {
      params.search = searchQuery.value
    }

    if (filters.value.status === 'pending') {
      params.is_approved = false
    } else if (filters.value.status === 'approved') {
      params.is_approved = true
    }

    const response = await propertyService.getAllProperties(params)
    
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

const fetchCategories = async () => {
  try {
    const response = await categoryService.getCategories()
    if (response.success) {
      categories.value = response.data
    }
  } catch (err) {
    console.error('Error fetching categories:', err)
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

const updateApproval = async (property, isApproved) => {
  approvalLoading.value[property.id] = true

  try {
    const response = await propertyService.updatePropertyApproval(property.id, isApproved)
    
    if (response.success) {
      // Update local property
      const index = properties.value.findIndex(p => p.id === property.id)
      if (index !== -1) {
        properties.value[index].is_approved = isApproved
      }
    }
  } catch (err) {
    console.error('Error updating approval:', err)
    alert('Onay durumu güncellenirken hata oluştu: ' + err.message)
  } finally {
    delete approvalLoading.value[property.id]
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
  } catch (err) {
    console.error('Error deleting property:', err)
    alert('İlan silinirken hata oluştu: ' + err.message)
  } finally {
    deleteLoading.value = false
  }
}

const clearFilters = () => {
  filters.value = {
    status: '',
    category_id: ''
  }
  searchQuery.value = ''
  fetchProperties(1)
}

const goToPage = (page) => {
  if (page >= 1 && page <= pagination.value.last_page) {
    fetchProperties(page)
  }
}

// Initialize
onMounted(async () => {
  await Promise.all([
    fetchProperties(),
    fetchCategories()
  ])
})

// Protect route
definePageMeta({
  middleware: 'admin'
})
</script>