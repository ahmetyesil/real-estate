import api from './api'

class CategoryService {
  // Get all categories with subcategories
  async getCategories() {
    try {
      const response = await api.get('/categories')
      return response
    } catch (error) {
      throw error
    }
  }

  // Get single category with subcategories
  async getCategory(id) {
    try {
      const response = await api.get(`/categories/${id}`)
      return response
    } catch (error) {
      throw error
    }
  }

  // Get subcategories by category
  async getSubcategories(categoryId) {
    try {
      const response = await api.get(`/categories/${categoryId}/subcategories`)
      return response
    } catch (error) {
      throw error
    }
  }
}

export default new CategoryService()