<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <!-- Header -->
      <div>
        <div class="mx-auto h-12 w-12 bg-blue-600 rounded-lg flex items-center justify-center">
          <span class="text-white font-bold text-xl">E</span>
        </div>
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
          Hesap Oluşturun
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
          Zaten hesabınız var mı?
          <NuxtLink to="/login" class="font-medium text-blue-600 hover:text-blue-500">
            Giriş yapın
          </NuxtLink>
        </p>
      </div>

      <!-- Register Form -->
      <form class="mt-8 space-y-6" @submit.prevent="handleRegister">
        <!-- Error Message -->
        <div v-if="authStore.error" class="alert-error">
          <p>{{ authStore.error }}</p>
          <button 
            @click="authStore.clearError()" 
            class="float-right text-red-600 hover:text-red-800"
          >
            ×
          </button>
        </div>

        <!-- Success Message -->
        <div v-if="successMessage" class="alert-success">
          <p>{{ successMessage }}</p>
        </div>

        <div class="space-y-4">
          <!-- Name -->
          <div>
            <label for="name" class="form-label">
              Ad Soyad
            </label>
            <input
              id="name"
              v-model="form.name"
              name="name"
              type="text"
              autocomplete="name"
              required
              class="form-input"
              :class="{ 'border-red-300 focus:ring-red-500': errors.name }"
              placeholder="Adınız ve soyadınız"
            >
            <p v-if="errors.name" class="mt-1 text-sm text-red-600">
              {{ errors.name }}
            </p>
          </div>

          <!-- Email -->
          <div>
            <label for="email" class="form-label">
              E-posta Adresi
            </label>
            <input
              id="email"
              v-model="form.email"
              name="email"
              type="email"
              autocomplete="email"
              required
              class="form-input"
              :class="{ 'border-red-300 focus:ring-red-500': errors.email }"
              placeholder="ornek@email.com"
            >
            <p v-if="errors.email" class="mt-1 text-sm text-red-600">
              {{ errors.email }}
            </p>
          </div>

          <!-- Password -->
          <div>
            <label for="password" class="form-label">
              Şifre
            </label>
            <div class="relative">
              <input
                id="password"
                v-model="form.password"
                name="password"
                :type="showPassword ? 'text' : 'password'"
                autocomplete="new-password"
                required
                class="form-input pr-10"
                :class="{ 'border-red-300 focus:ring-red-500': errors.password }"
                placeholder="En az 6 karakter"
              >
              <button
                type="button"
                @click="showPassword = !showPassword"
                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
              >
                <svg v-if="showPassword" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <svg v-else class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L12 12m-2.122-2.122L7.758 7.758M12 12l2.122 2.122m-2.122-2.122L14.242 14.242M12 12l2.121-2.121M14.243 14.243L12 12" />
                </svg>
              </button>
            </div>
            <p v-if="errors.password" class="mt-1 text-sm text-red-600">
              {{ errors.password }}
            </p>
          </div>

          <!-- Password Confirmation -->
          <div>
            <label for="password_confirmation" class="form-label">
              Şifre Onayı
            </label>
            <div class="relative">
              <input
                id="password_confirmation"
                v-model="form.password_confirmation"
                name="password_confirmation"
                :type="showPasswordConfirmation ? 'text' : 'password'"
                autocomplete="new-password"
                required
                class="form-input pr-10"
                :class="{ 'border-red-300 focus:ring-red-500': errors.password_confirmation }"
                placeholder="Şifrenizi tekrar giriniz"
              >
              <button
                type="button"
                @click="showPasswordConfirmation = !showPasswordConfirmation"
                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
              >
                <svg v-if="showPasswordConfirmation" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <svg v-else class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L12 12m-2.122-2.122L7.758 7.758M12 12l2.122 2.122m-2.122-2.122L14.242 14.242M12 12l2.121-2.121M14.243 14.243L12 12" />
                </svg>
              </button>
            </div>
            <p v-if="errors.password_confirmation" class="mt-1 text-sm text-red-600">
              {{ errors.password_confirmation }}
            </p>
          </div>
        </div>

        <!-- Submit Button -->
        <div>
          <button
            type="submit"
            :disabled="authStore.loading"
            class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
          >
            <span v-if="authStore.loading" class="flex items-center">
              <div class="spinner w-5 h-5 mr-2 border-white border-t-transparent"></div>
              Kayıt olunuyor...
            </span>
            <span v-else>Kayıt Ol</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
// SEO
useHead({
  title: 'Kayıt Ol - Emlak Sitesi',
  meta: [
    { name: 'description', content: 'Emlak sitesine kayıt olun ve ilan vermeye başlayın.' }
  ]
})

// Store
const authStore = useAuthStore()

// Check if already authenticated
onMounted(() => {
  if (authStore.isAuthenticated) {
    if (authStore.isAdmin) {
      navigateTo('/admin')
    } else {
      navigateTo('/dashboard')
    }
  }
})

// Reactive data
const showPassword = ref(false)
const showPasswordConfirmation = ref(false)
const errors = ref({})
const successMessage = ref('')

const form = ref({
  name: '',
  email: '',
  password: '',
  password_confirmation: ''
})

// Methods
const validateForm = () => {
  errors.value = {}

  if (!form.value.name || form.value.name.length < 2) {
    errors.value.name = 'Ad soyad en az 2 karakter olmalıdır'
  }

  if (!form.value.email) {
    errors.value.email = 'E-posta adresi zorunludur'
  } else if (!/\S+@\S+\.\S+/.test(form.value.email)) {
    errors.value.email = 'Geçerli bir e-posta adresi giriniz'
  }

  if (!form.value.password) {
    errors.value.password = 'Şifre zorunludur'
  } else if (form.value.password.length < 6) {
    errors.value.password = 'Şifre en az 6 karakter olmalıdır'
  }

  if (!form.value.password_confirmation) {
    errors.value.password_confirmation = 'Şifre onayı zorunludur'
  } else if (form.value.password !== form.value.password_confirmation) {
    errors.value.password_confirmation = 'Şifreler eşleşmiyor'
  }

  return Object.keys(errors.value).length === 0
}

const handleRegister = async () => {
  if (!validateForm()) {
    return
  }

  try {
    const response = await authStore.register({
      name: form.value.name,
      email: form.value.email,
      password: form.value.password,
      password_confirmation: form.value.password_confirmation
    })

    if (response.success) {
      successMessage.value = 'Kayıt başarılı! Yönlendiriliyorsunuz...'
    }
  } catch (error) {
    console.error('Registration error:', error)
    // Error will be shown via store
  }
}

// Prevent authenticated users from accessing register page
definePageMeta({
  middleware: 'guest'
})
</script>