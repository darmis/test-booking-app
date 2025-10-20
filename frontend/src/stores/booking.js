import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { bookingService } from '@/services/bookingService'
import { formatDateForAPI } from '@/utils/dateUtils'
import { isSameDay } from 'date-fns'

export const useBookingStore = defineStore('booking', () => {
  // State
  const selectedDate = ref(null)
  const selectedTime = ref(null)
  const selectedService = ref(null)
  const availableSlots = ref([])
  const loading = ref(false)
  const error = ref(null)
  const success = ref(null)

  // Getters
  const isDateSelected = computed(() => selectedDate.value !== null)
  const isTimeSelected = computed(() => selectedTime.value !== null)
  const isServiceSelected = computed(() => selectedService.value !== null)
  const canBook = computed(() => isDateSelected.value && isTimeSelected.value && isServiceSelected.value)

  // Actions
  const setSelectedDate = (date) => {
    selectedDate.value = date
    selectedTime.value = null // Reset time when date changes
    
    // Always fetch available slots when date is selected
    fetchAvailableSlots()
  }

  const setSelectedTime = (time) => {
    selectedTime.value = time
  }

  const setSelectedService = (service) => {
    selectedService.value = service
    if (selectedDate.value) {
      fetchAvailableSlots()
    }
  }

  const fetchAvailableSlots = async () => {
    if (!selectedDate.value) return

    loading.value = true
    error.value = null

    try {
      const response = await bookingService.getAvailableSlots(
        formatDateForAPI(selectedDate.value),
        selectedService.value?.id || null
      )
      
      if (response.success) {
        availableSlots.value = response.data?.available_slots || []
      } else {
        error.value = response.message || 'Failed to fetch available slots'
        availableSlots.value = []
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch available slots'
      availableSlots.value = []
    } finally {
      loading.value = false
    }
  }

  const bookAppointment = async (bookingData) => {
    loading.value = true
    error.value = null
    success.value = null

    try {
      const response = await bookingService.createBooking({
        date: formatDateForAPI(selectedDate.value), // Format as YYYY-MM-DD in local timezone
        time: selectedTime.value,
        service_id: selectedService.value.id,
        client_email: bookingData.email,
        client_name: bookingData.name,
        notes: bookingData.notes
      })

      if (response.success) {
        success.value = response.message || 'Booking created successfully!'
        
        selectedDate.value = null
        selectedTime.value = null
        selectedService.value = null
        availableSlots.value = []

        return response.data?.appointment || response.data
      } else {
        error.value = response.message || 'Failed to create booking'
        throw new Error(response.message)
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to book appointment'
      throw err
    } finally {
      loading.value = false
    }
  }

  const refreshAvailableSlots = async () => {
    if (selectedDate.value) {
      // Set loading to true to show refresh indicator
      loading.value = true
      await fetchAvailableSlots()
    }
  }

  const clearMessages = () => {
    error.value = null
    success.value = null
  }

  const reset = () => {
    selectedDate.value = null
    selectedTime.value = null
    selectedService.value = null
    availableSlots.value = []
    loading.value = false
    error.value = null
    success.value = null
  }

  return {
    // State
    selectedDate,
    selectedTime,
    selectedService,
    availableSlots,
    loading,
    error,
    success,
    
    // Getters
    isDateSelected,
    isTimeSelected,
    isServiceSelected,
    canBook,
    
    // Actions
    setSelectedDate,
    setSelectedTime,
    setSelectedService,
    fetchAvailableSlots,
    refreshAvailableSlots,
    bookAppointment,
    clearMessages,
    reset
  }
})
