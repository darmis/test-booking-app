import { defineStore } from 'pinia'
import { ref } from 'vue'
import { workingHourService } from '@/services/workingHourService'
import { useBookingStore } from './booking'

export const useWorkingHoursStore = defineStore('workingHours', () => {
  // State
  const workingHours = ref([])
  const loading = ref(false)
  const error = ref(null)

  // Actions
  const fetchWorkingHours = async () => {
    loading.value = true
    error.value = null

    try {
      const response = await workingHourService.getAll()
      
      // Handle Laravel response structure
      if (response.success) {
        workingHours.value = response.data || []
      } else {
        error.value = response.message || 'Failed to fetch working hours'
        workingHours.value = []
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch working hours'
      console.error('Failed to fetch working hours:', err)
      workingHours.value = []
    } finally {
      loading.value = false
    }
  }

  const createWorkingHour = async (workingHourData) => {
    loading.value = true
    error.value = null

    try {
      const response = await workingHourService.create(workingHourData)
      
      // Handle Laravel response structure
      if (response.success) {
        workingHours.value.push(response.data)
        
        // Refresh available slots in booking store if user is on booking page
        const bookingStore = useBookingStore()
        if (bookingStore.isDateSelected) {
          bookingStore.refreshAvailableSlots()
        }
        
        return response.data
      } else {
        error.value = response.message || 'Failed to create working hour'
        throw new Error(response.message)
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to create working hour'
      throw err
    } finally {
      loading.value = false
    }
  }

  const updateWorkingHour = async (id, workingHourData) => {
    loading.value = true
    error.value = null

    try {
      const response = await workingHourService.update(id, workingHourData)
      
      // Handle Laravel response structure
      if (response.success) {
        const index = workingHours.value.findIndex(wh => wh.id === id)
        if (index !== -1) {
          workingHours.value[index] = response.data
        }
        
        // Refresh available slots in booking store if user is on booking page
        const bookingStore = useBookingStore()
        if (bookingStore.isDateSelected) {
          bookingStore.refreshAvailableSlots()
        }
        
        return response.data
      } else {
        error.value = response.message || 'Failed to update working hour'
        throw new Error(response.message)
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to update working hour'
      throw err
    } finally {
      loading.value = false
    }
  }

  const deleteWorkingHour = async (id) => {
    loading.value = true
    error.value = null

    try {
      const response = await workingHourService.delete(id)
      
      // Handle Laravel response structure
      if (response.success) {
        workingHours.value = workingHours.value.filter(wh => wh.id !== id)
        
        // Refresh available slots in booking store if user is on booking page
        const bookingStore = useBookingStore()
        if (bookingStore.isDateSelected) {
          bookingStore.refreshAvailableSlots()
        }
      } else {
        error.value = response.message || 'Failed to delete working hour'
        throw new Error(response.message)
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to delete working hour'
      throw err
    } finally {
      loading.value = false
    }
  }

  const toggleWorkingHour = async (id) => {
    loading.value = true
    error.value = null

    try {
      const response = await workingHourService.toggle(id)
      
      // Handle Laravel response structure
      if (response.success) {
        const index = workingHours.value.findIndex(wh => wh.id === id)
        if (index !== -1) {
          workingHours.value[index] = response.data
        }
        
        // Refresh available slots in booking store if user is on booking page
        const bookingStore = useBookingStore()
        if (bookingStore.isDateSelected) {
          bookingStore.refreshAvailableSlots()
        }
        
        return response.data
      } else {
        error.value = response.message || 'Failed to toggle working hour'
        throw new Error(response.message)
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to toggle working hour'
      throw err
    } finally {
      loading.value = false
    }
  }

  const clearError = () => {
    error.value = null
  }

  // Helper to get working hours for a specific day
  const getWorkingHoursForDay = (dayOfWeek) => {
    return workingHours.value.filter(wh => wh.day_of_week === dayOfWeek)
  }

  return {
    // State
    workingHours,
    loading,
    error,
    
    // Actions
    fetchWorkingHours,
    createWorkingHour,
    updateWorkingHour,
    deleteWorkingHour,
    toggleWorkingHour,
    clearError,
    
    // Helpers
    getWorkingHoursForDay
  }
})
