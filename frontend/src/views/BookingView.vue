<template>
  <div class="booking-view">
    <div class="container">
      <div class="hero">
        <h1>Book Your Appointment</h1>
        <p>Choose a date, time, and service to book your appointment</p>
      </div>

      <!-- Success/Error Messages -->
      <div v-if="bookingStore.success" class="alert alert-success">
        {{ bookingStore.success }}
      </div>
      
      <div v-if="bookingStore.error" class="alert alert-danger">
        {{ bookingStore.error }}
      </div>

      <div class="grid grid-2">
        <!-- Booking Form -->
        <div class="card">
          <h2>Book Appointment</h2>
          
          <form @submit.prevent="handleSubmit" v-if="!bookingCompleted">
            <!-- Service Selection -->
            <div class="form-group">
              <label class="form-label">Select Service</label>
              <select 
                v-model="selectedServiceId" 
                @change="handleServiceChange"
                class="form-control"
                :class="{ error: !bookingStore.isServiceSelected && formSubmitted }"
                required
              >
                <option value="">Choose a service...</option>
                <option 
                  v-for="service in servicesStore.services" 
                  :key="service.id" 
                  :value="service.id"
                >
                  {{ service.name }} - {{ service.formatted_price }} ({{ service.formatted_duration }})
                </option>
              </select>
              <div v-if="!bookingStore.isServiceSelected && formSubmitted" class="error-message">
                Please select a service
              </div>
            </div>

            <!-- Date Selection -->
            <DatePicker 
              v-model="bookingStore.selectedDate"
              @update:model-value="bookingStore.setSelectedDate"
              :show-calendar="true"
              :loading="bookingStore.loading"
            />

            <!-- Time Selection -->
            <TimeSlotPicker 
              v-if="bookingStore.isDateSelected"
              v-model="bookingStore.selectedTime"
              @update:model-value="bookingStore.setSelectedTime"
              :available-slots="bookingStore.availableSlots"
              :loading="bookingStore.loading"
              @fetch-slots="bookingStore.fetchAvailableSlots"
            />

            <!-- Client Information -->
            <div v-if="bookingStore.canBook" class="client-info">
              <h3>Your Information</h3>
              
              <div class="form-group">
                <label class="form-label">Email Address *</label>
                <input 
                  type="text" 
                  v-model="clientForm.email"
                  class="form-control"
                  :class="{ error: !clientForm.email && formSubmitted }"
                  required
                />
                <div v-if="!clientForm.email && formSubmitted" class="error-message">
                  Email address is required
                </div>
              </div>

              <div class="form-group">
                <label class="form-label">Full Name</label>
                <input 
                  type="text" 
                  v-model="clientForm.name"
                  class="form-control"
                />
              </div>

              <div class="form-group">
                <label class="form-label">Notes (Optional)</label>
                <textarea 
                  v-model="clientForm.notes"
                  class="form-control"
                  rows="3"
                  placeholder="Any special requests or notes..."
                ></textarea>
              </div>

              <!-- Booking Summary -->
              <div class="booking-summary">
                <h4>Booking Summary</h4>
                <div class="summary-item">
                  <span class="label">Service:</span>
                  <span class="value">{{ bookingStore.selectedService?.name }}</span>
                </div>
                <div class="summary-item">
                  <span class="label">Date:</span>
                  <span class="value">{{ formatDate(bookingStore.selectedDate, 'yyyy-MM-dd') }}</span>
                </div>
                <div class="summary-item">
                  <span class="label">Time:</span>
                  <span class="value">{{ formatTime(bookingStore.selectedTime) }}</span>
                </div>
                <div class="summary-item">
                  <span class="label">Duration:</span>
                  <span class="value">{{ bookingStore.selectedService?.formatted_duration }}</span>
                </div>
                <div class="summary-item total">
                  <span class="label">Total:</span>
                  <span class="value">{{ bookingStore.selectedService?.formatted_price }}</span>
                </div>
              </div>

              <button 
                type="submit" 
                class="btn btn-primary btn-block"
                :disabled="bookingStore.loading"
              >
                <span v-if="bookingStore.loading" class="loading"></span>
                {{ bookingStore.loading ? 'Booking...' : 'Book Appointment' }}
              </button>
            </div>
          </form>

          <!-- Booking Submitted -->
          <div v-else class="booking-completed">
            <h3>📧 Booking Request Submitted!</h3>
            <p><strong>Important:</strong> Your appointment is NOT confirmed yet. Please check your email and click the confirmation link within 15 minutes to complete your booking.</p>
            <div class="booking-status">
              <p><strong>Status:</strong> Pending Confirmation</p>
              <p><strong>Next Step:</strong> Check your email for confirmation link</p>
              <p><strong>Time Limit:</strong> 15 minutes to confirm</p>
            </div>
            <button @click="startNewBooking" class="btn btn-primary">
              Book Another Appointment
            </button>
          </div>
        </div>

        <!-- Services Info -->
        <div class="card">
          <h2>Available Services</h2>
          <div v-if="servicesStore.loading" class="text-center">
            <div class="loading"></div>
            <p>Loading services...</p>
          </div>
          
          <div v-else class="services-list">
            <div 
              v-for="service in servicesStore.services" 
              :key="service.id"
              class="service-item"
              :class="{ active: bookingStore.selectedService?.id === service.id }"
              @click="selectServiceFromList(service)"
            >
              <h4>{{ service.name }}</h4>
              <p class="service-description">{{ service.description }}</p>
              <div class="service-details">
                <span class="duration">{{ service.formatted_duration }}</span>
                <span class="price">{{ service.formatted_price }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useBookingStore } from '@/stores/booking'
import { useServicesStore } from '@/stores/services'
import DatePicker from '@/components/DatePicker.vue'
import TimeSlotPicker from '@/components/TimeSlotPicker.vue'
import { formatDate, formatTime } from '@/utils/dateUtils'

const bookingStore = useBookingStore()
const servicesStore = useServicesStore()

const clientForm = ref({
  email: '',
  name: '',
  notes: ''
})

const formSubmitted = ref(false)
const bookingCompleted = ref(false)
const selectedServiceId = ref('')

onMounted(async () => {
  await servicesStore.fetchServices()
})

const handleServiceChange = () => {
  const service = servicesStore.services.find(s => s.id == selectedServiceId.value)
  bookingStore.setSelectedService(service || null)
}

const selectServiceFromList = (service) => {
  // Update the booking store
  bookingStore.setSelectedService(service)
  // Update the dropdown selection
  selectedServiceId.value = service.id
}

const handleSubmit = async () => {
  formSubmitted.value = true
  
  if (!bookingStore.canBook || !clientForm.value.email) {
    return
  }

  try {
    await bookingStore.bookAppointment(clientForm.value)
    bookingCompleted.value = true
    clientForm.value = { email: '', name: '', notes: '' }
    formSubmitted.value = false
  } catch (error) {
    // Error is handled in the store
  }
}

const startNewBooking = () => {
  bookingStore.reset()
  selectedServiceId.value = ''
  bookingCompleted.value = false
  formSubmitted.value = false
}
</script>

<style scoped>
.booking-view {
  padding: 2rem 0;
}

.hero {
  text-align: center;
  margin-bottom: 3rem;
}

.hero h1 {
  font-size: 2.5rem;
  margin-bottom: 1rem;
  color: #333;
}

.hero p {
  font-size: 1.2rem;
  color: #666;
}

.client-info {
  border-top: 2px solid #e9ecef;
  padding-top: 2rem;
  margin-top: 2rem;
}

.booking-summary {
  background-color: #f8f9fa;
  padding: 1.5rem;
  border-radius: 8px;
  margin: 1.5rem 0;
}

.booking-summary h4 {
  margin-bottom: 1rem;
  color: #333;
}

.summary-item {
  display: flex;
  justify-content: space-between;
  margin-bottom: 0.5rem;
  padding: 0.25rem 0;
}

.summary-item.total {
  border-top: 1px solid #dee2e6;
  padding-top: 0.75rem;
  margin-top: 0.75rem;
  font-weight: bold;
  font-size: 1.1rem;
}

.label {
  color: #666;
}

.value {
  color: #333;
  font-weight: 500;
}

.btn-block {
  width: 100%;
  margin-top: 1rem;
}

.booking-completed {
  background: #fff3cd;
  padding: 20px;
  border-radius: 8px;
  border: 1px solid #ffeaa7;
  border-left: 4px solid #ffc107;
  text-align: left;
}

.booking-completed h3 {
  color: #856404;
  margin-bottom: 1rem;
}

.booking-status {
  background: #f8f9fa;
  padding: 15px;
  border-radius: 6px;
  margin: 15px 0;
  border-left: 3px solid #6c757d;
}

.booking-status p {
  margin: 5px 0;
  font-size: 14px;
}

.services-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.service-item {
  padding: 1.5rem;
  border: 2px solid #e9ecef;
  border-radius: 8px;
  transition: all 0.3s ease;
  cursor: pointer;
}

.service-item:hover {
  border-color: #667eea;
  transform: translateY(-2px);
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.1);
}

.service-item.active {
  border-color: #667eea;
  background-color: rgba(102, 126, 234, 0.05);
}

.service-item h4 {
  margin-bottom: 0.5rem;
  color: #333;
}

.service-description {
  color: #666;
  margin-bottom: 1rem;
  font-size: 0.9rem;
}

.service-details {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.duration {
  background-color: #e9ecef;
  padding: 0.25rem 0.75rem;
  border-radius: 15px;
  font-size: 0.8rem;
  color: #495057;
}

.price {
  font-weight: bold;
  color: #28a745;
  font-size: 1.1rem;
}

@media (max-width: 768px) {
  .hero h1 {
    font-size: 2rem;
  }
  
  .hero p {
    font-size: 1rem;
  }
  
  .summary-item {
    flex-direction: column;
    gap: 0.25rem;
  }
  
  .service-details {
    flex-direction: column;
    gap: 0.5rem;
    align-items: flex-start;
  }
}
</style>
