<template>
  <div class="email-simulator">
    <div v-if="!bookingData" class="loading-state">
      <p>Loading email data...</p>
    </div>
    <div v-else>
      <div class="email-header">
        <h3>📧 Email Simulator</h3>
        <div class="email-status" :class="emailStatus">
          {{ emailStatusText }}
        </div>
      </div>

    <!-- Confirmation Email -->
    <div v-if="showConfirmationEmail && bookingData" class="email-container">
      <div class="email-meta">
        <strong>From:</strong> bookings@yourbusiness.com<br>
        <strong>To:</strong> {{ bookingData?.client_email || 'Not set' }}<br>
        <strong>Subject:</strong> Confirm Your Appointment Booking<br>
        <strong>Sent:</strong> {{ formatTime(bookingData?.confirmation_sent_at) }}
      </div>
      
      <div class="email-content">
        <h2>Hello {{ bookingData?.client_name || 'there' }}!</h2>
        <p>Thank you for booking an appointment with us. Please confirm your booking by clicking the button below:</p>
        
        <div class="appointment-details">
          <h3>Appointment Details:</h3>
          <p><strong>Service:</strong> {{ bookingData?.service?.name || 'Not set' }}</p>
          <p><strong>Date:</strong> {{ formatDate(bookingData?.date) }}</p>
          <p><strong>Time:</strong> {{ formatTime(bookingData?.time) }}</p>
          <p><strong>Duration:</strong> {{ bookingData?.service?.duration_minutes || 'Not set' }} minutes</p>
          <p><strong>Price:</strong> ${{ bookingData?.service?.price || 'Not set' }}</p>
        </div>
        
        <div class="confirmation-section">
          <button 
            @click="confirmAppointment" 
            class="confirm-button"
            :disabled="isExpired"
          >
            ✅ Confirm Appointment
          </button>
          
          <div v-if="isExpired" class="expired-warning">
            ⚠️ This confirmation link has expired (15 minutes passed)
          </div>
          <div v-else class="expiry-info">
            ⏰ Expires in {{ timeRemaining }} (at {{ formatTime(bookingData?.confirmation_expires_at) }})
          </div>
        </div>
      </div>
    </div>

    <!-- Confirmed Email -->
    <div v-if="showConfirmedEmail && bookingData" class="email-container confirmed">
      <div class="email-meta">
        <strong>From:</strong> bookings@yourbusiness.com<br>
        <strong>To:</strong> {{ bookingData?.client_email || 'Not set' }}<br>
        <strong>Subject:</strong> Appointment Confirmed - We're Waiting for You!<br>
        <strong>Sent:</strong> {{ formatTime(bookingData?.confirmed_at) }}
      </div>
      
      <div class="email-content">
        <h2>🎉 Your Appointment is Confirmed!</h2>
        <p>Great news, {{ bookingData?.client_name || 'there' }}! Your appointment has been successfully confirmed.</p>
        
        <div class="appointment-details">
          <h3>Confirmed Appointment:</h3>
          <p><strong>Service:</strong> {{ bookingData?.service?.name || 'Not set' }}</p>
          <p><strong>Date:</strong> {{ formatDate(bookingData?.date) }}</p>
          <p><strong>Time:</strong> {{ formatTime(bookingData?.time) }}</p>
          <p><strong>Duration:</strong> {{ bookingData?.service?.duration_minutes || 'Not set' }} minutes</p>
          <p><strong>Price:</strong> ${{ bookingData?.service?.price || 'Not set' }}</p>
          <p><strong>Confirmed at:</strong> {{ formatTime(bookingData?.confirmed_at) }}</p>
        </div>
        
        <div class="next-steps">
          <h3>What's Next?</h3>
          <ul>
            <li>📅 Add this appointment to your calendar</li>
            <li>📍 Save our address: [Your Business Address]</li>
            <li>📞 Contact us if you need to reschedule: [Phone Number]</li>
            <li>⏰ Please arrive 5 minutes early</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Testing Controls -->
    <div class="testing-controls">
      <button @click="simulateEmailDelay" class="btn btn-secondary">
        ⏱️ Simulate Email Delay (5s)
      </button>
      <button 
        @click="confirmAppointment" 
        class="btn btn-success"
        :disabled="!showConfirmationEmail || isExpired"
      >
        {{ isExpired ? '⏰ Link Expired' : '📧 Confirm Appointment' }}
      </button>
      <button @click="simulateExpiry" class="btn btn-warning">
        ⏰ Simulate Expiry (15min)
      </button>
      <button @click="resetSimulation" class="btn btn-danger">
        🔄 Reset Test
      </button>
    </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { format } from 'date-fns'
import { bookingService } from '@/services/bookingService'

const props = defineProps({
  bookingData: {
    type: Object,
    required: true
  }
})

const emit = defineEmits(['confirm', 'reset'])

const showConfirmationEmail = ref(false)
const showConfirmedEmail = ref(false)
const isExpired = ref(false)
const timeRemaining = ref('')
const emailStatus = ref('pending')
const emailStatusText = ref('No emails sent')

let expiryTimer = null
let countdownTimer = null

const formatDate = (date) => {
  if (!date) return 'Not set'
  
  try {
    // Handle date strings like "2025-10-22"
    if (typeof date === 'string' && date.match(/^\d{4}-\d{2}-\d{2}$/)) {
      // It's a date string, format it directly
      const [year, month, day] = date.split('-')
      const dateObj = new Date(parseInt(year), parseInt(month) - 1, parseInt(day))
      return format(dateObj, 'EEEE, MMMM d, yyyy')
    }
    
    const dateObj = new Date(date)
    if (isNaN(dateObj.getTime())) {
      return 'Invalid date'
    }
    return format(dateObj, 'EEEE, MMMM d, yyyy')
  } catch (error) {
    console.error('Date formatting error:', error)
    return 'Invalid date'
  }
}

const formatTime = (time) => {
  if (!time) return 'Not set'
  
  try {
    // Handle time strings like "11:00" or "14:30"
    if (typeof time === 'string' && time.match(/^\d{1,2}:\d{2}$/)) {
      // It's a time string, format it directly
      const [hours, minutes] = time.split(':')
      const hour = parseInt(hours, 10)
      const minute = parseInt(minutes, 10)
      const period = hour >= 12 ? 'PM' : 'AM'
      const displayHour = hour === 0 ? 12 : hour > 12 ? hour - 12 : hour
      return `${displayHour}:${minute.toString().padStart(2, '0')} ${period}`
    }
    
    // Handle full datetime strings
    const timeObj = new Date(time)
    if (isNaN(timeObj.getTime())) {
      return 'Invalid time'
    }
    return format(timeObj, 'h:mm a')
  } catch (error) {
    console.error('Time formatting error:', error)
    return 'Invalid time'
  }
}

const startCountdown = () => {
  if (!props.bookingData?.confirmation_expires_at) return
  
  try {
    const expiresDate = new Date(props.bookingData.confirmation_expires_at)
    if (isNaN(expiresDate.getTime())) {
      console.warn('Invalid expiry date:', props.bookingData.confirmation_expires_at)
      return
    }
    
    countdownTimer = setInterval(() => {
      const now = new Date()
      const diff = expiresDate - now
      
      if (diff <= 0) {
        isExpired.value = true
        timeRemaining.value = 'Expired'
        clearInterval(countdownTimer)
        return
      }
      
      const minutes = Math.floor(diff / 60000)
      const seconds = Math.floor((diff % 60000) / 1000)
      timeRemaining.value = `${minutes}m ${seconds}s`
    }, 1000)
  } catch (error) {
    console.error('Countdown timer error:', error)
  }
}

const confirmAppointment = async () => {
  if (isExpired.value) return
  
  try {
    emailStatus.value = 'confirming'
    emailStatusText.value = 'Confirming appointment...'
    
    // Simulate API call with better error handling
    try {
      // If we have a real confirmation token, use the API
      if (props.bookingData.confirmation_token) {
        await bookingService.confirmAppointment(
          props.bookingData.confirmation_token, 
          props.bookingData.id
        )
      } else {
        // Otherwise just simulate the delay
        await new Promise(resolve => setTimeout(resolve, 1000))
      }
    } catch (apiError) {
      console.warn('API confirmation failed, simulating success:', apiError)
      // Continue with simulation even if API fails
      await new Promise(resolve => setTimeout(resolve, 1000))
    }
    
    showConfirmationEmail.value = false
    showConfirmedEmail.value = true
    emailStatus.value = 'confirmed'
    emailStatusText.value = 'Appointment confirmed!'
    
    emit('confirm', props.bookingData)
    
  } catch (error) {
    console.error('Confirmation failed:', error)
    emailStatus.value = 'error'
    emailStatusText.value = 'Confirmation failed: ' + error.message
  }
}

const simulateEmailDelay = () => {
  emailStatus.value = 'sending'
  emailStatusText.value = 'Sending confirmation email...'
  
  setTimeout(() => {
    showConfirmationEmail.value = true
    emailStatus.value = 'sent'
    emailStatusText.value = 'Confirmation email sent'
    startCountdown()
  }, 2000)
}

const simulateExpiry = () => {
  if (props.bookingData.confirmation_expires_at) {
    // Set expiry to 1 second from now
    const newExpiry = new Date(Date.now() + 1000)
    props.bookingData.confirmation_expires_at = newExpiry.toISOString()
    startCountdown()
  }
}

const resetSimulation = () => {
  showConfirmationEmail.value = false
  showConfirmedEmail.value = false
  isExpired.value = false
  emailStatus.value = 'pending'
  emailStatusText.value = 'No emails sent'
  
  if (countdownTimer) {
    clearInterval(countdownTimer)
  }
  
  emit('reset')
}

onMounted(() => {
  try {
    if (props.bookingData?.confirmation_sent_at) {
      showConfirmationEmail.value = true
      emailStatus.value = 'sent'
      emailStatusText.value = 'Confirmation email sent'
      startCountdown()
    }
  } catch (error) {
    console.error('EmailSimulator mount error:', error)
  }
  
  if (props.bookingData?.confirmed_at) {
    showConfirmedEmail.value = true
    emailStatus.value = 'confirmed'
    emailStatusText.value = 'Appointment confirmed!'
  }
})

onUnmounted(() => {
  try {
    if (countdownTimer) {
      clearInterval(countdownTimer)
    }
  } catch (error) {
    console.error('EmailSimulator unmount error:', error)
  }
})
</script>

<style scoped>
.email-simulator {
  background: #f8f9fa;
  border: 2px solid #e9ecef;
  border-radius: 8px;
  padding: 20px;
  margin: 20px 0;
}

.loading-state {
  text-align: center;
  padding: 20px;
  color: #6c757d;
}

.email-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  padding-bottom: 10px;
  border-bottom: 1px solid #dee2e6;
}

.email-status {
  padding: 5px 10px;
  border-radius: 4px;
  font-size: 12px;
  font-weight: bold;
}

.email-status.pending {
  background: #f8f9fa;
  color: #6c757d;
}

.email-status.sending {
  background: #fff3cd;
  color: #856404;
}

.email-status.sent {
  background: #d1ecf1;
  color: #0c5460;
}

.email-status.confirmed {
  background: #d4edda;
  color: #155724;
}

.email-status.error {
  background: #f8d7da;
  color: #721c24;
}

.email-container {
  background: white;
  border: 1px solid #dee2e6;
  border-radius: 8px;
  margin: 15px 0;
  overflow: hidden;
}

.email-container.confirmed {
  border-color: #28a745;
  border-left: 4px solid #28a745;
}

.email-meta {
  background: #f8f9fa;
  padding: 15px;
  border-bottom: 1px solid #dee2e6;
  font-size: 14px;
  color: #6c757d;
}

.email-content {
  padding: 20px;
}

.appointment-details {
  background: #f8f9fa;
  padding: 15px;
  border-radius: 6px;
  margin: 15px 0;
  border-left: 4px solid #667eea;
}

.confirmation-section {
  text-align: center;
  margin: 20px 0;
}

.confirm-button {
  background: #28a745;
  color: white;
  border: none;
  padding: 15px 30px;
  border-radius: 6px;
  font-size: 16px;
  font-weight: bold;
  cursor: pointer;
  transition: all 0.3s ease;
}

.confirm-button:hover:not(:disabled) {
  background: #218838;
  transform: translateY(-2px);
}

.confirm-button:disabled {
  background: #6c757d;
  cursor: not-allowed;
}

.expired-warning {
  color: #dc3545;
  font-weight: bold;
  margin-top: 10px;
}

.expiry-info {
  color: #6c757d;
  font-size: 14px;
  margin-top: 10px;
}

.next-steps {
  background: #e7f3ff;
  padding: 15px;
  border-radius: 6px;
  margin: 15px 0;
}

.next-steps ul {
  margin: 10px 0;
  padding-left: 20px;
}

.next-steps li {
  margin: 5px 0;
}

.testing-controls {
  display: flex;
  gap: 10px;
  margin-top: 20px;
  padding-top: 20px;
  border-top: 1px solid #dee2e6;
}

.btn {
  padding: 8px 16px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 14px;
  transition: all 0.3s ease;
}

.btn-secondary {
  background: #6c757d;
  color: white;
}

.btn-warning {
  background: #ffc107;
  color: #212529;
}

.btn-danger {
  background: #dc3545;
  color: white;
}

.btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
</style>
