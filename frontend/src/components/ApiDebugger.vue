<template>
  <div class="api-debugger">
    <h3>🔧 API Connection Debugger</h3>
    
    <div class="debug-section">
      <h4>Test API Connection</h4>
      <button @click="testConnection" :disabled="testing" class="btn btn-primary">
        {{ testing ? 'Testing...' : 'Test Connection' }}
      </button>
      
      <div v-if="connectionResult" class="result" :class="connectionResult.success ? 'success' : 'error'">
        <h5>{{ connectionResult.success ? '✅ Connection Successful' : '❌ Connection Failed' }}</h5>
        <pre>{{ JSON.stringify(connectionResult, null, 2) }}</pre>
      </div>
    </div>

    <div class="debug-section">
      <h4>Test Services Endpoint</h4>
      <button @click="testServices" :disabled="testingServices" class="btn btn-secondary">
        {{ testingServices ? 'Testing...' : 'Test Services' }}
      </button>
      
      <div v-if="servicesResult" class="result" :class="servicesResult.success ? 'success' : 'error'">
        <h5>{{ servicesResult.success ? '✅ Services Loaded' : '❌ Services Failed' }}</h5>
        <pre>{{ JSON.stringify(servicesResult, null, 2) }}</pre>
      </div>
    </div>

    <div class="debug-section">
      <h4>Test Booking Creation</h4>
      <button @click="testBooking" :disabled="testingBooking" class="btn btn-warning">
        {{ testingBooking ? 'Testing...' : 'Test Booking' }}
      </button>
      
      <div v-if="bookingResult" class="result" :class="bookingResult.success ? 'success' : 'error'">
        <h5>{{ bookingResult.success ? '✅ Booking Created' : '❌ Booking Failed' }}</h5>
        <pre>{{ JSON.stringify(bookingResult, null, 2) }}</pre>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { bookingService } from '@/services/bookingService'
import api from '@/services/api'

const testing = ref(false)
const testingServices = ref(false)
const testingBooking = ref(false)
const connectionResult = ref(null)
const servicesResult = ref(null)
const bookingResult = ref(null)

const testConnection = async () => {
  testing.value = true
  connectionResult.value = null
  
  try {
    // Test basic connectivity
    const response = await api.get('/services')
    connectionResult.value = {
      success: true,
      message: 'API connection successful',
      status: response.status,
      data: response.data
    }
  } catch (error) {
    connectionResult.value = {
      success: false,
      message: 'API connection failed',
      error: error.message,
      details: error.response?.data || error.response
    }
  } finally {
    testing.value = false
  }
}

const testServices = async () => {
  testingServices.value = true
  servicesResult.value = null
  
  try {
    const data = await bookingService.getAvailableSlots('2025-10-21')
    servicesResult.value = {
      success: true,
      message: 'Services endpoint working',
      data: data
    }
  } catch (error) {
    servicesResult.value = {
      success: false,
      message: 'Services endpoint failed',
      error: error.message,
      details: error.response?.data || error.response
    }
  } finally {
    testingServices.value = false
  }
}

const testBooking = async () => {
  testingBooking.value = true
  bookingResult.value = null
  
  try {
    const bookingData = {
      date: '2025-10-21',
      time: '14:00',
      service_id: 17,
      client_email: 'debug@example.com',
      client_name: 'Debug User',
      notes: 'Debug test booking'
    }
    
    const data = await bookingService.createBooking(bookingData)
    bookingResult.value = {
      success: true,
      message: 'Booking creation successful',
      data: data
    }
  } catch (error) {
    bookingResult.value = {
      success: false,
      message: 'Booking creation failed',
      error: error.message,
      details: error.response?.data || error.response
    }
  } finally {
    testingBooking.value = false
  }
}
</script>

<style scoped>
.api-debugger {
  background: #f8f9fa;
  border: 2px solid #e9ecef;
  border-radius: 8px;
  padding: 20px;
  margin: 20px 0;
}

.debug-section {
  margin-bottom: 20px;
  padding-bottom: 15px;
  border-bottom: 1px solid #dee2e6;
}

.debug-section:last-child {
  border-bottom: none;
}

.debug-section h4 {
  margin-bottom: 10px;
  color: #333;
}

.btn {
  padding: 8px 16px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 14px;
  font-weight: bold;
  transition: all 0.3s ease;
}

.btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.btn-primary {
  background: #007bff;
  color: white;
}

.btn-secondary {
  background: #6c757d;
  color: white;
}

.btn-warning {
  background: #ffc107;
  color: #212529;
}

.btn:hover:not(:disabled) {
  transform: translateY(-1px);
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.result {
  margin-top: 10px;
  padding: 15px;
  border-radius: 6px;
  font-size: 12px;
}

.result.success {
  background: #d4edda;
  border: 1px solid #c3e6cb;
  color: #155724;
}

.result.error {
  background: #f8d7da;
  border: 1px solid #f5c6cb;
  color: #721c24;
}

.result h5 {
  margin: 0 0 10px 0;
  font-size: 14px;
}

.result pre {
  margin: 0;
  white-space: pre-wrap;
  word-break: break-all;
  max-height: 200px;
  overflow-y: auto;
}
</style>
