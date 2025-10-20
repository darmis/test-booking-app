<template>
  <div class="booking-test-view">
    <div class="container">
      <div class="hero">
        <h1>🧪 Booking System Testing</h1>
        <p>Test the complete email confirmation booking flow</p>
      </div>

      <!-- Test Status -->
      <div class="test-status" :class="testStatus">
        <h3>{{ testStatusText }}</h3>
        <p>{{ testStatusDescription }}</p>
        
        <!-- Quick Confirmation Button -->
        <div v-if="currentBooking && currentBooking?.status === 'pending_confirmation'" class="quick-confirmation">
          <button @click="simulateConfirmation" class="btn btn-success btn-large">
            📧 Simulate Email Confirmation
          </button>
          <p class="help-text">Click this button to simulate clicking the confirmation link in the email</p>
        </div>
      </div>

      <div class="grid grid-2">
        <!-- Booking Form -->
        <div class="card">
          <h2>📝 Create Test Booking</h2>
          
          <form @submit.prevent="createTestBooking" v-if="!bookingCreated">
            <!-- Service Selection -->
            <div class="form-group">
              <label class="form-label">Select Service</label>
              <select 
                v-model="testBooking.service_id" 
                class="form-control"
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
            </div>

            <!-- Date Selection -->
            <div class="form-group">
              <label class="form-label">Select Date</label>
              <input 
                v-model="testBooking.date" 
                type="date" 
                class="form-control"
                :min="today"
                required
              />
            </div>

            <!-- Time Selection -->
            <div class="form-group">
              <label class="form-label">Select Time</label>
              <select 
                v-model="testBooking.time" 
                class="form-control"
                required
              >
                <option value="">Choose time...</option>
                <option value="09:00">9:00 AM</option>
                <option value="09:30">9:30 AM</option>
                <option value="10:00">10:00 AM</option>
                <option value="10:30">10:30 AM</option>
                <option value="11:00">11:00 AM</option>
                <option value="11:30">11:30 AM</option>
                <option value="12:00">12:00 PM</option>
                <option value="12:30">12:30 PM</option>
                <option value="13:00">1:00 PM</option>
                <option value="13:30">1:30 PM</option>
                <option value="14:00">2:00 PM</option>
                <option value="14:30">2:30 PM</option>
                <option value="15:00">3:00 PM</option>
                <option value="15:30">3:30 PM</option>
                <option value="16:00">4:00 PM</option>
                <option value="16:30">4:30 PM</option>
                <option value="17:00">5:00 PM</option>
                <option value="17:30">5:30 PM</option>
              </select>
            </div>

            <!-- Client Information -->
            <div class="form-group">
              <label class="form-label">Email Address</label>
              <input 
                v-model="testBooking.client_email" 
                type="email" 
                class="form-control"
                placeholder="test@example.com"
                required
              />
            </div>

            <div class="form-group">
              <label class="form-label">Full Name</label>
              <input 
                v-model="testBooking.client_name" 
                type="text" 
                class="form-control"
                placeholder="Test User"
                required
              />
            </div>

            <div class="form-group">
              <label class="form-label">Notes (Optional)</label>
              <textarea 
                v-model="testBooking.notes" 
                class="form-control"
                placeholder="Test booking notes..."
                rows="3"
              ></textarea>
            </div>

            <button type="submit" class="btn btn-primary" :disabled="loading">
              {{ loading ? 'Creating Booking...' : '🚀 Create Test Booking' }}
            </button>
          </form>

          <!-- Booking Created -->
          <div v-else class="booking-created">
            <h3>✅ Test Booking Created!</h3>
            <div class="booking-info">
              <p><strong>Appointment ID:</strong> {{ currentBooking.id }}</p>
              <p><strong>Status:</strong> {{ currentBooking.status }}</p>
              <p><strong>Service:</strong> {{ currentBooking?.service?.name || 'Not set' }}</p>
              <p><strong>Date:</strong> {{ formatDate(currentBooking?.date) }}</p>
              <p><strong>Time:</strong> {{ currentBooking?.time || 'Not set' }}</p>
            </div>
            
            <div class="test-actions">
              <button @click="checkBookingStatus" class="btn btn-info">
                🔍 Check Status
              </button>
              <button 
                @click="simulateConfirmation" 
                class="btn btn-success"
                :disabled="currentBooking?.status === 'confirmed'"
              >
                {{ currentBooking?.status === 'confirmed' ? '✅ Already Confirmed' : '📧 Simulate Email Confirmation' }}
              </button>
              <button @click="startNewTest" class="btn btn-secondary">
                🆕 New Test
              </button>
            </div>
          </div>
        </div>

        <!-- Email Simulator -->
        <div class="card">
          <h2>📧 Email Simulator</h2>
          <p>This simulates the email confirmation process</p>
          
          <EmailSimulator 
            v-if="currentBooking"
            :booking-data="currentBooking"
            @confirm="handleConfirmation"
            @reset="resetTest"
          />
        </div>
      </div>

      <!-- Test Results -->
      <div v-if="testResults.length > 0" class="card">
        <h2>📊 Test Results</h2>
        <div class="test-results">
          <div 
            v-for="(result, index) in testResults" 
            :key="index"
            class="test-result"
            :class="result.status"
          >
            <div class="result-header">
              <span class="result-time">{{ formatTime(result.timestamp) }}</span>
              <span class="result-status">{{ result.status.toUpperCase() }}</span>
            </div>
            <div class="result-message">{{ result.message }}</div>
            <div v-if="result.details" class="result-details">
              <pre>{{ JSON.stringify(result.details, null, 2) }}</pre>
            </div>
          </div>
        </div>
      </div>

      <!-- API Debugger -->
      <div class="card">
        <h2>🔧 API Connection Debugger</h2>
        <ApiDebugger />
      </div>

      <!-- API Testing Tools -->
      <div class="card">
        <h2>🔧 API Testing Tools</h2>
        <div class="api-tools">
          <div class="tool-group">
            <h4>Check Appointment Status</h4>
            <div class="tool-input">
              <input 
                v-model="statusCheckId" 
                type="number" 
                placeholder="Appointment ID"
                class="form-control"
              />
              <button @click="checkStatus" class="btn btn-info">
                Check Status
              </button>
            </div>
            <div v-if="statusResult" class="tool-result">
              <pre>{{ JSON.stringify(statusResult, null, 2) }}</pre>
            </div>
          </div>

          <div class="tool-group">
            <h4>Manual Confirmation Testing</h4>
            <div class="tool-input">
              <input 
                v-model="confirmToken" 
                type="text" 
                placeholder="Confirmation Token (optional)"
                class="form-control"
              />
              <input 
                v-model="confirmId" 
                type="number" 
                placeholder="Appointment ID (optional)"
                class="form-control"
              />
              <button @click="simulateConfirmation" class="btn btn-success">
                📧 Simulate Confirmation
              </button>
            </div>
            <div class="tool-help">
              <p><strong>Quick Test:</strong> Leave fields empty and click the button to simulate confirmation for the current booking.</p>
              <p><strong>Manual Test:</strong> Enter token and ID to test specific appointment confirmation.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useServicesStore } from '@/stores/services'
import { useBookingStore } from '@/stores/booking'
import { bookingService } from '@/services/bookingService'
import EmailSimulator from '@/components/EmailSimulator.vue'
import ApiDebugger from '@/components/ApiDebugger.vue'
import { format } from 'date-fns'

const servicesStore = useServicesStore()
const bookingStore = useBookingStore()

// Test state
const testBooking = ref({
  service_id: '',
  date: '',
  time: '',
  client_email: 'test@example.com',
  client_name: 'Test User',
  notes: 'Test booking for email confirmation'
})

const currentBooking = ref(null)
const bookingCreated = ref(false)
const loading = ref(false)
const testResults = ref([])
const statusCheckId = ref('')
const statusResult = ref(null)
const confirmToken = ref('')
const confirmId = ref('')

const today = computed(() => {
  return new Date().toISOString().split('T')[0]
})

const testStatus = computed(() => {
  if (!currentBooking.value) return 'pending'
  if (currentBooking.value?.status === 'pending_confirmation') return 'waiting'
  if (currentBooking.value?.status === 'confirmed') return 'success'
  if (currentBooking.value?.status === 'expired') return 'expired'
  return 'unknown'
})

const testStatusText = computed(() => {
  switch (testStatus.value) {
    case 'pending': return 'Ready to Test'
    case 'waiting': return 'Pending Confirmation'
    case 'success': return 'Appointment Confirmed'
    case 'expired': return 'Confirmation Expired'
    default: return 'Unknown Status'
  }
})

const testStatusDescription = computed(() => {
  switch (testStatus.value) {
    case 'pending': return 'Create a test booking to start the email confirmation flow'
    case 'waiting': return 'Booking submitted but NOT confirmed yet. Check your email and click the confirmation button within 15 minutes'
    case 'success': return 'Appointment has been confirmed! You should receive a confirmation email'
    case 'expired': return 'The confirmation link has expired (15 minutes). The booking was automatically cancelled'
    default: return 'Something went wrong'
  }
})

const createTestBooking = async () => {
  loading.value = true
  
  try {
    const data = await bookingService.createBooking(testBooking.value)
    
    if (data.success) {
      currentBooking.value = {
        id: data.data.appointment_id,
        status: data.data.status,
        ...testBooking.value,
        service: servicesStore.services.find(s => s.id == testBooking.value.service_id),
        confirmation_sent_at: new Date().toISOString(),
        confirmation_expires_at: new Date(Date.now() + 15 * 60 * 1000).toISOString()
      }
      
      bookingCreated.value = true
      addTestResult('success', 'Test booking submitted - pending confirmation', data)
      
    } else {
      addTestResult('error', 'Failed to create booking', data)
    }
    
  } catch (error) {
    addTestResult('error', 'Network error: ' + error.message, error)
  } finally {
    loading.value = false
  }
}

const checkBookingStatus = async () => {
  if (!currentBooking.value) {
    addTestResult('error', 'No current booking to check status for', null)
    return
  }
  
  try {
    const data = await bookingService.checkBookingStatus(currentBooking.value.id)
    
    if (data.success) {
      // Safely update the current booking with new data
      const updatedBooking = { ...currentBooking.value }
      if (data.data?.status) updatedBooking.status = data.data.status
      if (data.data?.confirmed_at) updatedBooking.confirmed_at = data.data.confirmed_at
      if (data.data?.confirmation_sent_at) updatedBooking.confirmation_sent_at = data.data.confirmation_sent_at
      if (data.data?.confirmation_expires_at) updatedBooking.confirmation_expires_at = data.data.confirmation_expires_at
      
      currentBooking.value = updatedBooking
      
      addTestResult('info', 'Status checked successfully', {
        status: data.data?.status,
        is_expired: data.data?.is_expired,
        confirmed_at: data.data?.confirmed_at
      })
    } else {
      addTestResult('error', 'Status check failed: ' + (data.message || data.error || 'Unknown error'), data)
    }
    
  } catch (error) {
    console.error('Status check error:', error)
    addTestResult('error', 'Failed to check status: ' + error.message, error)
  }
}

const handleConfirmation = (bookingData) => {
  currentBooking.value.status = 'confirmed'
  currentBooking.value.confirmed_at = new Date().toISOString()
  addTestResult('success', 'Appointment confirmed via email!', bookingData)
}


const resetTest = () => {
  currentBooking.value = null
  bookingCreated.value = false
  addTestResult('info', 'Test reset', null)
}

const startNewTest = () => {
  resetTest()
  testBooking.value = {
    service_id: '',
    date: '',
    time: '',
    client_email: 'test@example.com',
    client_name: 'Test User',
    notes: 'Test booking for email confirmation'
  }
}

const checkStatus = async () => {
  if (!statusCheckId.value) {
    statusResult.value = { 
      success: false, 
      error: 'Please enter an appointment ID',
      message: 'Please enter an appointment ID'
    }
    return
  }
  
  try {
    const data = await bookingService.checkBookingStatus(statusCheckId.value)
    statusResult.value = data
  } catch (error) {
    console.error('Manual status check error:', error)
    statusResult.value = { 
      success: false, 
      error: error.message,
      message: 'Failed to check status: ' + error.message
    }
  }
}

const simulateConfirmation = async () => {
  try {
    // If we have a current booking and no manual token/ID, simulate for current booking
    if (currentBooking.value && !confirmToken.value && !confirmId.value) {
      addTestResult('info', 'Simulating email confirmation for current booking...', null)
      
      // Simulate the confirmation process
      await new Promise(resolve => setTimeout(resolve, 1000)) // 1 second delay
      
      // Update the booking status
      currentBooking.value.status = 'confirmed'
      currentBooking.value.confirmed_at = new Date().toISOString()
      
      addTestResult('success', '✅ Appointment confirmed via simulation!', {
        appointment_id: currentBooking.value.id,
        status: 'confirmed',
        confirmed_at: currentBooking.value.confirmed_at
      })
      
    } else if (confirmToken.value && confirmId.value) {
      // Manual confirmation with token and ID
      const data = await bookingService.confirmAppointment(confirmToken.value, confirmId.value)
      addTestResult('info', 'Manual confirmation simulated', data)
    } else {
      addTestResult('error', 'Please provide both token and ID for manual testing, or use the quick confirmation button', null)
    }
  } catch (error) {
    addTestResult('error', 'Confirmation failed: ' + error.message, error)
  }
}

const addTestResult = (status, message, details = null) => {
  testResults.value.unshift({
    timestamp: new Date(),
    status,
    message,
    details
  })
}

const formatDate = (date) => {
  if (!date) return 'Not set'
  try {
    const dateObj = new Date(date)
    if (isNaN(dateObj.getTime())) return 'Invalid date'
    return format(dateObj, 'EEEE, MMMM d, yyyy')
  } catch (error) {
    console.error('Date formatting error:', error)
    return 'Invalid date'
  }
}

const formatTime = (date) => {
  if (!date) return 'Not set'
  try {
    const dateObj = new Date(date)
    if (isNaN(dateObj.getTime())) return 'Invalid time'
    return format(dateObj, 'h:mm:ss a')
  } catch (error) {
    console.error('Time formatting error:', error)
    return 'Invalid time'
  }
}

onMounted(() => {
  servicesStore.fetchServices()
})
</script>

<style scoped>
.booking-test-view {
  min-height: 100vh;
  background: #f8f9fa;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

.hero {
  text-align: center;
  margin-bottom: 30px;
}

.hero h1 {
  color: #333;
  margin-bottom: 10px;
}

.test-status {
  padding: 20px;
  border-radius: 8px;
  margin-bottom: 30px;
  text-align: center;
}

.test-status.pending {
  background: #f8f9fa;
  border: 2px solid #e9ecef;
}

.test-status.waiting {
  background: #fff3cd;
  border: 2px solid #ffc107;
}

.test-status.success {
  background: #d4edda;
  border: 2px solid #28a745;
}

.test-status.expired {
  background: #f8d7da;
  border: 2px solid #dc3545;
}

.quick-confirmation {
  margin-top: 20px;
  padding: 15px;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 6px;
  text-align: center;
}

.btn-large {
  padding: 12px 24px;
  font-size: 16px;
  font-weight: bold;
}

.help-text {
  margin-top: 8px;
  font-size: 12px;
  color: #666;
  font-style: italic;
}

.grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
  margin-bottom: 30px;
}

.card {
  background: white;
  border-radius: 8px;
  padding: 20px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.form-group {
  margin-bottom: 15px;
}

.form-label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
  color: #333;
}

.form-control {
  width: 100%;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 14px;
}

.btn {
  padding: 10px 20px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 14px;
  font-weight: bold;
  transition: all 0.3s ease;
}

.btn-primary {
  background: #007bff;
  color: white;
}

.btn-secondary {
  background: #6c757d;
  color: white;
}

.btn-info {
  background: #17a2b8;
  color: white;
}

.btn-success {
  background: #28a745;
  color: white;
}

.btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.booking-created {
  background: #d4edda;
  padding: 20px;
  border-radius: 8px;
  border: 1px solid #c3e6cb;
}

.booking-info {
  margin: 15px 0;
}

.booking-info p {
  margin: 5px 0;
}

.test-actions {
  display: flex;
  gap: 10px;
  margin-top: 15px;
}

.test-results {
  max-height: 400px;
  overflow-y: auto;
}

.test-result {
  padding: 15px;
  margin-bottom: 10px;
  border-radius: 6px;
  border-left: 4px solid;
}

.test-result.success {
  background: #d4edda;
  border-color: #28a745;
}

.test-result.error {
  background: #f8d7da;
  border-color: #dc3545;
}

.test-result.info {
  background: #d1ecf1;
  border-color: #17a2b8;
}

.result-header {
  display: flex;
  justify-content: space-between;
  margin-bottom: 5px;
}

.result-time {
  font-size: 12px;
  color: #666;
}

.result-status {
  font-weight: bold;
  font-size: 12px;
}

.result-message {
  font-weight: bold;
  margin-bottom: 10px;
}

.result-details {
  background: #f8f9fa;
  padding: 10px;
  border-radius: 4px;
  font-size: 12px;
  overflow-x: auto;
}

.api-tools {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
}

.tool-group h4 {
  margin-bottom: 10px;
  color: #333;
}

.tool-input {
  display: flex;
  gap: 10px;
  margin-bottom: 10px;
}

.tool-input input {
  flex: 1;
}

.tool-result {
  background: #f8f9fa;
  padding: 10px;
  border-radius: 4px;
  font-size: 12px;
  overflow-x: auto;
}

.tool-help {
  background: #e7f3ff;
  padding: 10px;
  border-radius: 4px;
  margin-top: 10px;
  font-size: 12px;
}

.tool-help p {
  margin: 5px 0;
  color: #0c5460;
}

@media (max-width: 768px) {
  .grid {
    grid-template-columns: 1fr;
  }
  
  .api-tools {
    grid-template-columns: 1fr;
  }
  
  .tool-input {
    flex-direction: column;
  }
}
</style>
