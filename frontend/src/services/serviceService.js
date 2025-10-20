import api from './api'

export const serviceService = {
  async getAll() {
    try {
      const response = await api.get('/services')
      return response.data
    } catch (error) {
      console.error('Error fetching services:', error)
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to fetch services',
        data: []
      }
    }
  },

  async getById(id) {
    try {
      const response = await api.get(`/services/${id}`)
      return response.data
    } catch (error) {
      console.error('Error fetching service:', error)
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to fetch service',
        data: null
      }
    }
  },

  async create(serviceData) {
    try {
      const response = await api.post('/admin/services', serviceData)
      return response.data
    } catch (error) {
      console.error('Error creating service:', error)
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to create service',
        data: null
      }
    }
  },

  async update(id, serviceData) {
    try {
      const response = await api.put(`/admin/services/${id}`, serviceData)
      return response.data
    } catch (error) {
      console.error('Error updating service:', error)
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to update service',
        data: null
      }
    }
  },

  async delete(id) {
    try {
      const response = await api.delete(`/admin/services/${id}`)
      return response.data
    } catch (error) {
      console.error('Error deleting service:', error)
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to delete service',
        data: null
      }
    }
  }
}



