<template>
  <div class="property-card">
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
      
      <!-- Approval Status Badge -->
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
      <!-- Title -->
      <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
        {{ property.name }}
      </h3>

      <!-- Location -->
      <div class="flex items-center text-gray-600 mb-2">
        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
        </svg>
        <span class="text-sm">{{ property.district }}, {{ property.city }}</span>
      </div>

      <!-- Subcategory -->
      <div class="flex items-center text-gray-600 mb-3">
        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.256 0 .512.098.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
        </svg>
        <span class="text-sm">{{ property.subcategory?.name }}</span>
      </div>

      <!-- Description -->
      <p class="text-gray-600 text-sm line-clamp-3 mb-4">
        {{ property.description }}
      </p>

      <!-- Footer -->
      <div class="flex items-center justify-between">
        <!-- Property Number -->
        <span class="text-xs text-gray-500 font-mono">
          {{ property.unique_number }}
        </span>

        <!-- Created Date -->
        <span class="text-xs text-gray-500">
          {{ formatDate(property.created_at) }}
        </span>
      </div>

      <!-- User Info (if available) -->
      <div v-if="property.user" class="mt-3 pt-3 border-t border-gray-200">
        <div class="flex items-center text-gray-600">
          <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
          </svg>
          <span class="text-sm">{{ property.user.name }}</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  property: {
    type: Object,
    required: true
  }
})

const config = useRuntimeConfig()

const getImageUrl = (imagePath) => {
  if (!imagePath) return ''
  
  // If it's already a full URL, return as is
  if (imagePath.startsWith('http')) {
    return imagePath
  }
  
  // Construct URL for storage images
  return `${config.public.apiUrl.replace('/api', '')}/storage/${imagePath}`
}

const onImageError = (event) => {
  // Hide broken image
  event.target.style.display = 'none'
}

const formatDate = (dateString) => {
  if (!dateString) return ''
  
  const date = new Date(dateString)
  const now = new Date()
  const diffTime = Math.abs(now - date)
  const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24))
  
  if (diffDays === 1) {
    return 'Dün'
  } else if (diffDays <= 7) {
    return `${diffDays} gün önce`
  } else if (diffDays <= 30) {
    const weeks = Math.floor(diffDays / 7)
    return `${weeks} hafta önce`
  } else {
    return date.toLocaleDateString('tr-TR', {
      year: 'numeric',
      month: 'short',
      day: 'numeric'
    })
  }
}
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>