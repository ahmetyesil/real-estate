<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Loading State -->
    <div v-if="pageLoading" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div class="text-center">
        <div class="spinner w-12 h-12 mx-auto mb-4"></div>
        <p class="text-gray-600">İlan yükleniyor...</p>
      </div>
    </div>

    <!-- Error State -->
    <div v-else-if="loadError" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div class="text-center">
        <div class="alert-error max-w-md mx-auto">
          <p>{{ loadError }}</p>
          <div class="mt-4 space-x-2">
            <button @click="loadProperty" class="btn-primary">
              Tekrar Dene
            </button>
            <NuxtLink to="/dashboard" class="btn-outline">
              Dashboard'a Dön
            </NuxtLink>
          </div>
        </div>
      </div>
    </div>

    <!-- Edit Form -->
    <div v-else class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">İlanı Düzenle</h1>
        <p class="mt-2 text-gray-600">Emlak ilanınızın detaylarını güncelleyin</p>
      </div>

      <!-- Form -->
      <form @submit.prevent="handleSubmit" class="space-y-6">
        <!-- Basic Information -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <h2 class="text-xl font-semibold text-gray-900 mb-6">Temel Bilgiler</h2>
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Property Name -->
            <div class="md:col-span-2">
              <label for="name" class="form-label">
                İlan Başlığı <span class="text-red-500">*</span>
              </label>
              <input
                id="name"
                v-model="form.name"
                type="text"
                required
                class="form-input"
                :class="{ 'border-red-300 focus:ring-red-500': errors.name }"
                placeholder="Örn: Merkez'de Lüks 3+1 Daire"
              >
              <p v-if="errors.name" class="mt-1 text-sm text-red-600">
                {{ errors.name }}
              </p>
            </div>

            <!-- Category -->
            <div>
              <label for="category" class="form-label">
                Kategori <span class="text-red-500">*</span>
              </label>
              <select
                id="category"
                v-model="form.category_id"
                @change="onCategoryChange"
                required
                class="form-input"
                :class="{ 'border-red-300 focus:ring-red-500': errors.category_id }"
              >
                <option value="">Kategori Seçiniz</option>
                <option v-for="category in categories" :key="category.id" :value="category.id">
                  {{ category.name }}
                </option>
              </select>
              <p v-if="errors.category_id" class="mt-1 text-sm text-red-600">
                {{ errors.category_id }}
              </p>
            </div>


            <!-- City -->
            <div>
              <label for="city" class="form-label">
                Şehir <span class="text-red-500">*</span>
              </label>
              <input
                id="city"
                v-model="form.city"
                type="text"
                required
                class="form-input"
                :class="{ 'border-red-300 focus:ring-red-500': errors.city }"
                placeholder="Örn: İstanbul"
              >
              <p v-if="errors.city" class="mt-1 text-sm text-red-600">
                {{ errors.city }}
              </p>
            </div>

            <!-- District -->
            <div>
              <label for="district" class="form-label">
                İlçe <span class="text-red-500">*</span>
              </label>
              <input
                id="district"
                v-model="form.district"
                type="text"
                required
                class="form-input"
                :class="{ 'border-red-300 focus:ring-red-500': errors.district }"
                placeholder="Örn: Şişli"
              >
              <p v-if="errors.district" class="mt-1 text-sm text-red-600">
                {{ errors.district }}
              </p>
            </div>
          </div>

          <!-- Description -->
          <div class="mt-6">
            <label for="description" class="form-label">
              Açıklama <span class="text-red-500">*</span>
            </label>
            <textarea
              id="description"
              v-model="form.description"
              rows="5"
              required
              class="form-input"
              :class="{ 'border-red-300 focus:ring-red-500': errors.description }"
              placeholder="İlanınızın detaylarını açıklayın..."
            ></textarea>
            <p v-if="errors.description" class="mt-1 text-sm text-red-600">
              {{ errors.description }}
            </p>
            <p class="mt-1 text-sm text-gray-500">
              Minimum 50 karakter gerekli ({{ form.description.length }}/50)
            </p>
          </div>
        </div>

        <!-- Image Upload -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <h2 class="text-xl font-semibold text-gray-900 mb-6">Görsel</h2>
          
          <div class="space-y-4">
            <!-- Current Image -->
            <div v-if="currentImage && !imagePreview" class="space-y-2">
              <p class="text-sm font-medium text-gray-700">Mevcut Görsel:</p>
              <div class="relative inline-block">
                <img
                  :src="getImageUrl(currentImage)"
                  alt="Mevcut görsel"
                  class="w-32 h-32 object-cover rounded-lg border border-gray-300"
                >
                <button
                  type="button"
                  @click="removeCurrentImage"
                  class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm hover:bg-red-600"
                >
                  ×
                </button>
              </div>
            </div>

            <!-- New Image Upload -->
            <div>
              <label for="image" class="form-label">
                {{ currentImage && !imagePreview ? 'Yeni Görsel Yükle' : 'İlan Görseli' }}
              </label>
              <input
                id="image"
                type="file"
                accept="image/*"
                @change="onImageChange"
                class="form-input"
              >
              <p class="mt-1 text-sm text-gray-500">
                JPG, PNG formatlarında maksimum 2MB boyutunda görsel yükleyebilirsiniz.
              </p>
            </div>

            <!-- New Image Preview -->
            <div v-if="imagePreview" class="mt-4">
              <p class="text-sm font-medium text-gray-700 mb-2">Yeni Görsel Önizleme:</p>
              <div class="relative inline-block">
                <img
                  :src="imagePreview"
                  alt="Yeni görsel önizleme"
                  class="w-32 h-32 object-cover rounded-lg border border-gray-300"
                >
                <button
                  type="button"
                  @click="removeNewImage"
                  class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm hover:bg-red-600"
                >
                  ×
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Error Messages -->
        <div v-if="submitError" class="alert-error">
          <p>{{ submitError }}</p>
        </div>

        <!-- Submit Buttons -->
        <div class="flex justify-between items-center pt-6">
          <div class="flex space-x-4">
            <NuxtLink to="/dashboard" class="btn-outline">
              İptal
            </NuxtLink>
            <NuxtLink :to="`/properties/${propertyId}`" class="btn-outline">
              Görüntüle
            </NuxtLink>
          </div>
          <button
            type="submit"
            :disabled="loading"
            class="btn-primary"
          >
            <span v-if="loading" class="flex items-center">
              <div class="spinner w-5 h-5 mr-2 border-white border-t-transparent"></div>
              Güncelleniyor...
            </span>
            <span v-else>İlanı Güncelle</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import propertyService from '~/services/propertyService'
import categoryService from '~/services/categoryService'

// Get route params
const route = useRoute()
const propertyId = route.params.id

// SEO
useHead({
  title: 'İlanı Düzenle - Emlak Sitesi',
  meta: [
    { name: 'description', content: 'Emlak ilanınızı düzenleyin ve güncelleyin.' }
  ]
})

// Auth check
const authStore = useAuthStore()

// Redirect if not authenticated
onMounted(async () => {
  await authStore.initializeAuth()
  
  if (!authStore.isAuthenticated) {
    navigateTo('/login')
  }
})

// Reactive data
const categories = ref([])
const subcategories = ref([])
const pageLoading = ref(true)
const loading = ref(false)
const loadError = ref(null)
const submitError = ref(null)
const errors = ref({})
const imageFile = ref(null)
const imagePreview = ref(null)
const currentImage = ref(null)
const removeImageFlag = ref(false)

const form = ref({
  name: '',
  category_id: '',
  subcategory_id: '',
  description: '',
  city: '',
  district: ''
})

const config = useRuntimeConfig()

// Computed
const availableSubcategories = computed(() => {
  if (!form.value.category_id) return []
  return subcategories.value.filter(sub => sub.category_id == form.value.category_id)
})

// Methods
const getImageUrl = (imagePath) => {
  if (!imagePath) return ''
  
  if (imagePath.startsWith('http')) {
    return imagePath
  }
  
  return `${config.public.apiUrl.replace('/api', '')}/storage/${imagePath}`
}

const fetchCategories = async () => {
  try {
    const response = await categoryService.getCategories()
    if (response.success) {
      categories.value = response.data
    }
  } catch (error) {
    console.error('Error fetching categories:', error)
  }
}

const fetchSubcategories = async () => {
  try {
    const response = await categoryService.getSubcategories()
    if (response.success) {
      subcategories.value = response.data
    }
  } catch (error) {
    console.error('Error fetching subcategories:', error)
  }
}

const loadProperty = async () => {
  pageLoading.value = true
  loadError.value = null

  try {
    const response = await propertyService.getProperty(propertyId)
    
    if (response.success) {
      const property = response.data
      
      // Check if user owns this property (unless admin)
      if (!authStore.isAdmin && property.user_id !== authStore.user?.id) {
        navigateTo('/dashboard')
        return
      }
      
      // Populate form
      form.value = {
        name: property.name || '',
        category_id: property.category_id || '',
        subcategory_id: property.subcategory_id || '',
        description: property.description || '',
        city: property.city || '',
        district: property.district || ''
      }
      
      currentImage.value = property.image || null
      
    } else {
      loadError.value = response.message || 'İlan yüklenirken hata oluştu.'
    }
  } catch (error) {
    console.error('Error loading property:', error)
    loadError.value = error.message || 'İlan yüklenirken hata oluştu.'
  } finally {
    pageLoading.value = false
  }
}

const onCategoryChange = () => {
  // Reset subcategory when category changes
  form.value.subcategory_id = ''
}

const onImageChange = (event) => {
  const file = event.target.files[0]
  if (!file) return

  // Validate file size (2MB)
  if (file.size > 2 * 1024 * 1024) {
    errors.value.image = 'Görsel boyutu 2MB\'dan küçük olmalıdır.'
    return
  }

  // Validate file type
  if (!file.type.startsWith('image/')) {
    errors.value.image = 'Sadece görsel dosyaları yükleyebilirsiniz.'
    return
  }

  imageFile.value = file
  
  // Create preview
  const reader = new FileReader()
  reader.onload = (e) => {
    imagePreview.value = e.target.result
  }
  reader.readAsDataURL(file)
  
  // Clear any previous error
  delete errors.value.image
}

const removeNewImage = () => {
  imageFile.value = null
  imagePreview.value = null
  
  // Clear file input
  const fileInput = document.getElementById('image')
  if (fileInput) {
    fileInput.value = ''
  }
}

const removeCurrentImage = () => {
  removeImageFlag.value = true
  currentImage.value = null
}

const validateForm = () => {
  errors.value = {}

  if (!form.value.name || form.value.name.length < 5) {
    errors.value.name = 'İlan başlığı en az 5 karakter olmalıdır.'
  }

  if (!form.value.category_id) {
    errors.value.category_id = 'Kategori seçimi zorunludur.'
  }


  if (!form.value.description || form.value.description.length < 50) {
    errors.value.description = 'Açıklama en az 50 karakter olmalıdır.'
  }

  if (!form.value.city) {
    errors.value.city = 'Şehir bilgisi zorunludur.'
  }

  if (!form.value.district) {
    errors.value.district = 'İlçe bilgisi zorunludur.'
  }

  return Object.keys(errors.value).length === 0
}

const handleSubmit = async () => {
  if (!validateForm()) {
    submitError.value = 'Lütfen tüm zorunlu alanları doldurun.'
    return
  }

  loading.value = true
  submitError.value = null

  try {
    // Prepare property data as plain object
    const propertyData = {
      name: form.value.name,
      category_id: form.value.category_id,
      subcategory_id: form.value.subcategory_id,
      description: form.value.description,
      city: form.value.city,
      district: form.value.district
    }
    
    if (imageFile.value) {
      propertyData.image = imageFile.value
    }
    
    if (removeImageFlag.value) {
      propertyData.remove_image = '1'
    }

    const response = await propertyService.updateProperty(propertyId, propertyData)
    
    if (response.success) {
      // Success - redirect to dashboard
      await navigateTo('/dashboard')
    } else {
      submitError.value = response.message || 'İlan güncellenirken hata oluştu.'
    }
  } catch (error) {
    console.error('Update property error:', error)
    submitError.value = error.message || 'İlan güncellenirken hata oluştu.'
  } finally {
    loading.value = false
    loading.value = false
  }
}

// Initialize
onMounted(async () => {
  await Promise.all([
    fetchCategories(),
    fetchSubcategories(),
    loadProperty()
  ])
})

// Prevent unauthenticated access
definePageMeta({
  middleware: 'auth'
})
</script>