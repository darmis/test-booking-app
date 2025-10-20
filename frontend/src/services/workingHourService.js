import api from './api'

export const workingHourService = {
  async getAll() {
    try {
      const response = await api.get('/working-hours')
      return response.data
    } catch (error) {
      console.error('Error fetching working hours:', error)
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to fetch working hours',
        data: []
      }
    }
  },

  async getByDay(dayOfWeek) {
    try {
      const response = await api.get(`/working-hours/${dayOfWeek}`)
      return response.data
    } catch (error) {
      console.error('Error fetching working hours for day:', error)
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to fetch working hours for day',
        data: []
      }
    }
  },

  async create(workingHourData) {
    try {
      const response = await api.post('/admin/working-hours', workingHourData)
      return response.data
    } catch (error) {
      console.error('Error creating working hour:', error)
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to create working hour',
        data: null
      }
    }
  },

  async update(id, workingHourData) {
    try {
      const response = await api.put(`/admin/working-hours/${id}`, workingHourData)
      return response.data
    } catch (error) {
      console.error('Error updating working hour:', error)
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to update working hour',
        data: null
      }
    }
  },

  async delete(id) {
    try {
      const response = await api.delete(`/admin/working-hours/${id}`)
      return response.data
    } catch (error) {
      console.error('Error deleting working hour:', error)
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to delete working hour',
        data: null
      }
    }
  },

  async toggle(id) {
    try {
      const response = await api.patch(`/admin/working-hours/${id}/toggle`)
      return response.data
    } catch (error) {
      console.error('Error toggling working hour:', error)
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to toggle working hour',
        data: null
      }
    }
  }
}



