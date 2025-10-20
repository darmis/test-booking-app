<template>
  <div class="time-slot-picker">
    <label class="form-label">Select Time</label>
    
    <div v-if="availableSlots.length === 0 && !loading" class="no-slots">
      <p>No available time slots for this date.</p>
      <button @click="$emit('fetch-slots')" class="btn btn-secondary">
        Refresh
      </button>
    </div>

    <div v-else class="time-slots-container">
      <div v-if="loading" class="loading-overlay">
        <div class="loading"></div>
        <p>Updating available slots...</p>
      </div>
      
      <div class="time-slots-grid">
      <button 
        v-for="slot in availableSlots" 
        :key="slot.time"
        @click="selectTime(slot.time)"
        class="time-slot-button"
        :class="{ active: modelValue === slot.time }"
      >
        {{ slot.formatted_time }}
      </button>
      </div>
    </div>

    <div v-if="selectedSlotInfo" class="selected-time-info">
      <p><strong>Selected:</strong> {{ selectedSlotInfo.formatted_time }}</p>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { formatTime } from '@/utils/dateUtils'

const props = defineProps({
  modelValue: {
    type: String,
    default: null
  },
  availableSlots: {
    type: Array,
    default: () => []
  },
  loading: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['update:modelValue', 'fetch-slots'])

const selectedSlotInfo = computed(() => {
  if (!props.modelValue) return null
  return props.availableSlots.find(slot => slot.time === props.modelValue)
})

const selectTime = (time) => {
  emit('update:modelValue', time)
}
</script>

<style scoped>
.time-slot-picker {
  margin-bottom: 1.5rem;
}

.loading-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 2rem;
  color: #666;
}

.loading-container .loading {
  margin-bottom: 1rem;
}

.no-slots {
  text-align: center;
  padding: 2rem;
  color: #666;
}

.no-slots p {
  margin-bottom: 1rem;
}

.time-slots-container {
  position: relative;
}

.time-slots-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
  gap: 0.75rem;
  margin-top: 1rem;
}

.loading-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(255, 255, 255, 0.9);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  z-index: 10;
  border-radius: 8px;
}

.loading {
  width: 40px;
  height: 40px;
  border: 4px solid #f3f3f3;
  border-top: 4px solid #667eea;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin-bottom: 1rem;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

.time-slot-button {
  padding: 1rem;
  border: 2px solid #e9ecef;
  border-radius: 8px;
  background-color: white;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.3s ease;
  text-align: center;
}

.time-slot-button:hover {
  border-color: #667eea;
  transform: translateY(-2px);
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.1);
}

.time-slot-button.active {
  border-color: #667eea;
  background-color: rgba(102, 126, 234, 0.1);
  color: #667eea;
}

.selected-time-info {
  margin-top: 1rem;
  padding: 1rem;
  background-color: #f8f9fa;
  border-radius: 6px;
  border-left: 4px solid #667eea;
}

.selected-time-info p {
  margin: 0;
  color: #333;
}

@media (max-width: 768px) {
  .time-slots-grid {
    grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
    gap: 0.5rem;
  }
  
  .time-slot-button {
    padding: 0.75rem;
    font-size: 0.9rem;
  }
}
</style>
