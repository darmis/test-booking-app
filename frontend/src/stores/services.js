import { defineStore } from 'pinia'
import { ref } from 'vue'
import { serviceService } from '@/services/serviceService'

export const useServicesStore = defineStore('services', () => {
  // State
  const services = ref([])
  const loading = ref(false)
  const error = ref(null)

  // Actions
  const fetchServices = async () => {
    loading.value = true
    error.value = null

    try {
      const response = await serviceService.getAll()
      
      // Handle Laravel response structure
      if (response.success) {
        services.value = response.data || []
      } else {
        error.value = response.message || 'Failed to fetch services'
        services.value = []
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch services'
      console.error('Failed to fetch services:', err)
      services.value = []
    } finally {
      loading.value = false
    }
  }

  const createService = async (serviceData) => {
    loading.value = true
    error.value = null

    try {
      const response = await serviceService.create(serviceData)
      
      // Handle Laravel response structure
      if (response.success) {
        services.value.push(response.data)
        return response.data
      } else {
        error.value = response.message || 'Failed to create service'
        throw new Error(response.message)
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to create service'
      throw err
    } finally {
      loading.value = false
    }
  }

  const updateService = async (id, serviceData) => {
    loading.value = true
    error.value = null

    try {
      const response = await serviceService.update(id, serviceData)
      
      // Handle Laravel response structure
      if (response.success) {
        const index = services.value.findIndex(s => s.id === id)
        if (index !== -1) {
          services.value[index] = response.data
        }
        return response.data
      } else {
        error.value = response.message || 'Failed to update service'
        throw new Error(response.message)
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to update service'
      throw err
    } finally {
      loading.value = false
    }
  }

  const deleteService = async (id) => {
    loading.value = true
    error.value = null

    try {
      const response = await serviceService.delete(id)
      
      // Handle Laravel response structure
      if (response.success) {
        services.value = services.value.filter(s => s.id !== id)
      } else {
        error.value = response.message || 'Failed to delete service'
        throw new Error(response.message)
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to delete service'
      throw err
    } finally {
      loading.value = false
    }
  }

  const clearError = () => {
    error.value = null
  }

  return {
    // State
    services,
    loading,
    error,
    
    // Actions
    fetchServices,
    createService,
    updateService,
    deleteService,
    clearError
  }
})
