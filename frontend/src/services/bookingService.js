import api from './api'

export const bookingService = {
  async getAvailableSlots(date, serviceId = null) {
    try {
      const params = { date }
      if (serviceId) {
        params.service_id = serviceId
      }
      
      const response = await api.get('/available-slots', { params })
      return response.data
    } catch (error) {
      console.error('Error fetching available slots:', error)
      // Return structured error response
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to fetch available slots',
        data: null
      }
    }
  },

  async createBooking(bookingData) {
    try {
      const response = await api.post('/bookings', bookingData)
      return response.data
    } catch (error) {
      console.error('Error creating booking:', error)
      // Return structured error response
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to create booking',
        data: null
      }
    }
  },

  async getBookings(startDate = null, endDate = null) {
    try {
      const params = {}
      if (startDate) params.start_date = startDate
      if (endDate) params.end_date = endDate
      
      const response = await api.get('/bookings', { params })
      return response.data
    } catch (error) {
      console.error('Error fetching bookings:', error)
      // Return structured error response
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to fetch bookings',
        data: []
      }
    }
  },

  async cancelBooking(id, reason = null) {
    try {
      const response = await api.patch(`/bookings/${id}/cancel`, { reason })
      return response.data
    } catch (error) {
      console.error('Error cancelling booking:', error)
      // Return structured error response
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to cancel booking',
        data: null
      }
    }
  },

  async checkBookingStatus(id) {
    try {
      if (!id) {
        throw new Error('Booking ID is required')
      }
      const response = await api.get(`/bookings/${id}/status`)
      return response.data
    } catch (error) {
      console.error('Error checking booking status:', error)
      // Return a structured error response instead of throwing
      return {
        success: false,
        error: error.message,
        message: 'Failed to check booking status: ' + error.message
      }
    }
  },

  async confirmAppointment(token, id) {
    try {
      const response = await api.get(`/appointments/confirm/${token}/${id}`)
      return response.data
    } catch (error) {
      console.error('Error confirming appointment:', error)
      throw error
    }
  }
}



