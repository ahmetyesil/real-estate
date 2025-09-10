import api from './api'

class PropertyService {
  // Get public properties (approved only)
  async getProperties(params = {}) {
    try {
      const response = await api.get('/properties', { params })
      return response
    } catch (error) {
      throw error
    }
  }

  // Get single property
  async getProperty(id) {
    try {
      const response = await api.get(`/properties/${id}`)
      return response
    } catch (error) {
      throw error
    }
  }

  // Create new property
  async createProperty(propertyData) {
    try {
      const formData = new FormData()
      
      // Add all fields to FormData
      Object.keys(propertyData).forEach(key => {
        if (propertyData[key] !== null && propertyData[key] !== undefined) {
          formData.append(key, propertyData[key])
        }
      })
      
      const response = await api.post('/properties', formData, {
        headers: {
          'Content-Type': 'multipart/form-data'
        }
      })
      
      return response
    } catch (error) {
      throw error
    }
  }

  // Update property
  async updateProperty(id, propertyData) {
    try {
      const formData = new FormData()
      formData.append('_method', 'PUT')
      
      // Add all fields to FormData
      Object.keys(propertyData).forEach(key => {
        if (propertyData[key] !== null && propertyData[key] !== undefined) {
          formData.append(key, propertyData[key])
        }
      })
      
      const response = await api.post(`/properties/${id}`, formData, {
        headers: {
          'Content-Type': 'multipart/form-data'
        }
      })
      
      return response
    } catch (error) {
      throw error
    }
  }

  // Delete property
  async deleteProperty(id) {
    try {
      const response = await api.delete(`/properties/${id}`)
      return response
    } catch (error) {
      throw error
    }
  }

  // Get user's own properties
  async getMyProperties() {
    try {
      const response = await api.get('/my-properties')
      return response
    } catch (error) {
      throw error
    }
  }

  // Admin: Get all properties
  async getAllProperties(params = {}) {
    try {
      const response = await api.get('/admin/properties', { params })
      return response
    } catch (error) {
      throw error
    }
  }

  // Admin: Update property approval
  async updatePropertyApproval(id, isApproved) {
    try {
      const response = await api.patch(`/admin/properties/${id}/approval`, {
        is_approved: isApproved
      })
      return response
    } catch (error) {
      throw error
    }
  }
}

export default new PropertyService()