<template>
  <div class="min-h-screen">
    <!-- Loading State -->
    <div v-if="loading" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div class="text-center">
        <div class="spinner w-12 h-12 mx-auto mb-4"></div>
        <p class="text-gray-600">İlan yükleniyor...</p>
      </div>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div class="text-center">
        <div class="alert-error max-w-md mx-auto">
          <p>{{ error }}</p>
          <div class="mt-4 space-x-2">
            <button @click="fetchProperty" class="btn-primary">
              Tekrar Dene
            </button>
            <NuxtLink to="/" class="btn-outline">
              Ana Sayfaya Dön
            </NuxtLink>
          </div>
        </div>
      </div>
    </div>

    <!-- Property Detail -->
    <div v-else-if="property" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Breadcrumb -->
      <nav class="flex mb-8" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
          <li class="inline-flex items-center">
            <NuxtLink to="/" class="text-gray-700 hover:text-blue-600 inline-flex items-center">
              <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-9 9a1 1 0 101.414 1.414L8 5.414V17a1 1 0 102 0V5.414l6.293 6.293a1 1 0 001.414-1.414l-9-9z"/>
              </svg>
              Ana Sayfa
            </NuxtLink>
          </li>
          <li>
            <div class="flex items-center">
              <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
              </svg>
              <span class="ml-1 text-gray-500 md:ml-2">İlan Detayı</span>
            </div>
          </li>
        </ol>
      </nav>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
          <!-- Property Image -->
          <div class="relative h-96 bg-gray-200 rounded-lg overflow-hidden mb-6">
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
              <svg class="w-24 h-24 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd" />
              </svg>
            </div>

            <!-- Approval Status Badge -->
            <div class="absolute top-4 right-4">
              <span 
                v-if="property.is_approved"
                class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-medium"
              >
                ✓ Onaylı İlan
              </span>
              <span 
                v-else
                class="bg-yellow-500 text-white px-3 py-1 rounded-full text-sm font-medium"
              >
                ⏳ Onay Bekliyor
              </span>
            </div>
          </div>

          <!-- Property Title -->
          <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
              {{ property.name }}
            </h1>
            <div class="flex items-center text-gray-600 text-lg">
              <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
              </svg>
              {{ property.district }}, {{ property.city }}
            </div>
          </div>

          <!-- Property Details -->
          <div class="bg-white rounded-lg border border-gray-200 p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">İlan Detayları</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="flex items-center">
                <span class="font-medium text-gray-700 w-32">Kategori:</span>
                <span class="text-gray-900">{{ property.category?.name }}</span>
              </div>
              <div class="flex items-center">
                <span class="font-medium text-gray-700 w-32">Alt Kategori:</span>
                <span class="text-gray-900">{{ property.subcategory?.name }}</span>
              </div>
              <div class="flex items-center">
                <span class="font-medium text-gray-700 w-32">İlan No:</span>
                <span class="text-gray-900 font-mono">{{ property.unique_number }}</span>
              </div>
              <div class="flex items-center">
                <span class="font-medium text-gray-700 w-32">Yayın Tarihi:</span>
                <span class="text-gray-900">{{ formatDate(property.created_at) }}</span>
              </div>
            </div>
          </div>

          <!-- Description -->
          <div class="bg-white rounded-lg border border-gray-200 p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Açıklama</h2>
            <div class="prose max-w-none text-gray-700" v-html="formatDescription(property.description)"></div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
          <!-- Contact Info -->
          <div class="bg-white rounded-lg border border-gray-200 p-6 mb-6 sticky top-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">İletişim Bilgileri</h3>
            
            <div v-if="property.user" class="space-y-4">
              <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                  <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                  </svg>
                </div>
                <div>
                  <p class="font-medium text-gray-900">{{ property.user.name }}</p>
                  <p class="text-sm text-gray-600">İlan Sahibi</p>
                </div>
              </div>

              <div class="pt-4 border-t border-gray-200">
                <p class="text-sm text-gray-600 mb-4">
                  Bu ilan hakkında daha fazla bilgi almak için iletişime geçebilirsiniz.
                </p>
                
                <!-- Contact Actions -->
                <div class="space-y-2">
                  <button class="btn-primary w-full" @click="showContactInfo">
                    İletişim Bilgilerini Göster
                  </button>
                  <button class="btn-outline w-full" @click="reportProperty">
                    İlanı Bildir
                  </button>
                </div>
              </div>
            </div>

            <div v-else class="text-center text-gray-500">
              <p>İletişim bilgileri mevcut değil</p>
            </div>
          </div>

          <!-- Property Stats -->
          <div class="bg-white rounded-lg border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">İstatistikler</h3>
            <div class="space-y-3">
              <div class="flex justify-between">
                <span class="text-gray-600">Görüntülenme:</span>
                <span class="font-medium">{{ Math.floor(Math.random() * 1000) + 100 }}</span>
              </div>
              <div class="flex justify-between">
                <span class="text-gray-600">Favori:</span>
                <span class="font-medium">{{ Math.floor(Math.random() * 50) + 5 }}</span>
              </div>
              <div class="flex justify-between">
                <span class="text-gray-600">Son Güncelleme:</span>
                <span class="font-medium text-sm">{{ formatDate(property.updated_at) }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Back Button -->
      <div class="mt-8 text-center">
        <button @click="$router.go(-1)" class="btn-outline">
          ← Geri Dön
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import propertyService from '~/services/propertyService'

// Get property ID from route
const route = useRoute()
const propertyId = route.params.id

// Reactive data
const property = ref(null)
const loading = ref(false)
const error = ref(null)

// Runtime config
const config = useRuntimeConfig()

// SEO
const title = computed(() => {
  return property.value ? `${property.value.name} - Emlak İlanı` : 'İlan Detayı'
})

const description = computed(() => {
  if (!property.value) return 'Emlak ilanı detayları'
  
  const desc = property.value.description || ''
  return desc.length > 160 ? desc.substring(0, 160) + '...' : desc
})

useHead({
  title,
  meta: [
    { name: 'description', content: description },
    { property: 'og:title', content: title },
    { property: 'og:description', content: description }
  ]
})

// Methods
const fetchProperty = async () => {
  loading.value = true
  error.value = null

  try {
    const response = await propertyService.getProperty(propertyId)
    
    if (response.success) {
      property.value = response.data
    } else {
      error.value = 'İlan bulunamadı'
    }
  } catch (err) {
    error.value = err.message || 'İlan yüklenirken hata oluştu'
    console.error('Error fetching property:', err)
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
    month: 'long',
    day: 'numeric'
  })
}

const formatDescription = (description) => {
  if (!description) return ''
  
  // Convert line breaks to paragraphs
  return description.replace(/\n\n/g, '</p><p>').replace(/\n/g, '<br>')
}

const showContactInfo = () => {
  alert('İletişim: ' + (property.value.user?.email || 'Bilgi mevcut değil'))
}

const reportProperty = () => {
  alert('İlan bildirim sistemi yakında aktif olacak.')
}

// Initialize
onMounted(() => {
  if (propertyId) {
    fetchProperty()
  } else {
    error.value = 'Geçersiz ilan ID\'si'
  }
})
</script>