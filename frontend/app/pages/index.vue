<template>
  <div class="min-h-screen">
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center">
          <h1 class="text-4xl md:text-6xl font-bold mb-6">
            Hayalinizdeki Evi Bulun
          </h1>
          <p class="text-xl md:text-2xl mb-8 text-blue-100">
            Binlerce onaylı emlak ilanı arasından size en uygun olanı keşfedin
          </p>
        </div>
      </div>
    </section>

    <!-- Search Filters -->
    <section class="relative -mt-16 z-20 pb-12">
      <div class="section-container">
        <div class="glass backdrop-blur-xl bg-white/90 border border-white/50 rounded-3xl shadow-2xl p-8 max-w-6xl mx-auto">
          <div class="text-center mb-8">
            <h2 class="heading-3 mb-2">Arama Filtreleri</h2>
            <p class="text-slate-600">Size en uygun emlakları bulmak için filtreleri kullanın</p>
          </div>
          
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <!-- Category Filter -->
            <div class="space-y-2">
              <label class="form-label">Kategori</label>
              <select
                v-model="filters.category_id"
                @change="onCategoryChange"
                class="form-select"
              >
                <option value="">Tüm Kategoriler</option>
                <option
                  v-for="category in categories"
                  :key="category.id"
                  :value="category.id"
                >
                  {{ category.name }}
                </option>
              </select>
            </div>

            <!-- City Filter -->
            <div class="space-y-2">
              <label class="form-label">Şehir</label>
              <input
                v-model="filters.city"
                type="text"
                placeholder="Şehir ara..."
                class="form-input"
              >
            </div>

            <!-- Price Range -->
            <div class="space-y-2">
              <label class="form-label">Fiyat Aralığı</label>
              <select class="form-select">
                <option value="">Tüm Fiyatlar</option>
                <option value="0-250000">0 - 250.000 ₺</option>
                <option value="250000-500000">250.000 - 500.000 ₺</option>
                <option value="500000-1000000">500.000 - 1.000.000 ₺</option>
                <option value="1000000+">1.000.000 ₺ +</option>
              </select>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <button 
              @click="searchProperties" 
              :disabled="loading"
              class="btn-primary px-8 py-3 text-lg w-full sm:w-auto"
            >
              <span v-if="loading" class="flex items-center justify-center">
                <div class="spinner w-5 h-5 mr-3"></div>
                Aranıyor...
              </span>
              <span v-else class="flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Ara
              </span>
            </button>

            <button 
              @click="clearFilters"
              class="flex btn-outline px-8 py-3 text-lg w-full sm:w-auto"
            >
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
              Temizle
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- Properties Section -->
    <section class="py-12">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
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

        <!-- Empty State -->
        <div v-else-if="!properties.length" class="text-center py-12">
          <div class="text-gray-400 mb-4">
            <svg class="w-16 h-16 mx-auto" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 3a7 7 0 100 14 7 7 0 000-14zM8 7a1 1 0 012 0v4a1 1 0 01-2 0V7zM10 15a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
            </svg>
          </div>
          <h3 class="text-lg font-medium text-gray-900 mb-2">İlan Bulunamadı</h3>
          <p class="text-gray-600">Arama kriterlerinize uygun ilan bulunmamaktadır.</p>
        </div>

        <!-- Properties Grid -->
        <div v-else>
          <!-- Results Info -->
          <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold text-gray-900">
              Emlak İlanları
            </h2>
            <p class="text-gray-600">
              {{ pagination.total || properties.length }} ilan bulundu
            </p>
          </div>

          <!-- Property Cards -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <PropertyCard
              v-for="property in properties"
              :key="property.id"
              :property="property"
              @click="goToProperty(property.id)"
            />
          </div>

          <!-- Pagination -->
          <div v-if="pagination.last_page > 1" class="mt-12 flex justify-center">
            <nav class="flex items-center space-x-2">
              <!-- Previous -->
              <button
                @click="goToPage(pagination.current_page - 1)"
                :disabled="pagination.current_page <= 1"
                class="px-3 py-2 rounded-md text-sm font-medium text-gray-500 hover:text-gray-700 disabled:opacity-50"
              >
                Önceki
              </button>

              <!-- Page Numbers -->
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

              <!-- Next -->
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
    </section>
  </div>
</template>

<script setup>
import propertyService from '~/services/propertyService'
import categoryService from '~/services/categoryService'

// SEO
useHead({
  title: 'Emlak İlanları - Ana Sayfa',
  meta: [
    { name: 'description', content: 'Onaylı emlak ilanları arasından size en uygun evi bulun. Konut, iş yeri ve arsa ilanları.' }
  ]
})

// Reactive data
const properties = ref([])
const categories = ref([])
const subcategories = ref([])
const loading = ref(false)
const error = ref(null)
const pagination = ref({})

const filters = ref({
  category_id: '',
  subcategory_id: '',
  city: ''
})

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
    const params = {
      page,
      ...Object.fromEntries(
        Object.entries(filters.value).filter(([_, v]) => v !== '' && v !== null)
      )
    }

    const response = await propertyService.getProperties(params)
    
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

const onCategoryChange = async () => {
  subcategories.value = []
  filters.value.subcategory_id = ''
  
  if (filters.value.category_id) {
    try {
      const response = await categoryService.getSubcategories(filters.value.category_id)
      if (response.success) {
        subcategories.value = response.data
      }
    } catch (err) {
      console.error('Error fetching subcategories:', err)
    }
  }
}

const searchProperties = () => {
  fetchProperties(1)
}

const clearFilters = () => {
  filters.value = {
    category_id: '',
    subcategory_id: '',
    city: ''
  }
  subcategories.value = []
  fetchProperties(1)
}

const goToPage = (page) => {
  if (page >= 1 && page <= pagination.value.last_page) {
    fetchProperties(page)
  }
}

const goToProperty = (id) => {
  navigateTo(`/properties/${id}`)
}

// Initialize
onMounted(async () => {
  await Promise.all([
    fetchProperties(),
    fetchCategories()
  ])
})
</script>