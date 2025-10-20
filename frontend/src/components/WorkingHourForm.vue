<template>
  <div class="modal-overlay" @click="$emit('close')">
    <div class="modal-content" @click.stop>
      <div class="modal-header">
        <h3>{{ isEditing ? 'Edit Working Hours' : 'Add Working Hours' }}</h3>
        <button @click="$emit('close')" class="close-button">&times;</button>
      </div>

      <form @submit.prevent="handleSubmit">
        <div class="form-group">
          <label class="form-label">Day of Week *</label>
          <select 
            v-model="form.day_of_week"
            class="form-control"
            :class="{ error: form.day_of_week === null && formSubmitted }"
            required
          >
            <option value="">Select a day...</option>
            <option 
              v-for="day in daysOfWeek" 
              :key="day.value" 
              :value="day.value"
            >
              {{ day.name }}
            </option>
          </select>
          <div v-if="form.day_of_week === null && formSubmitted" class="error-message">
            Please select a day of the week
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Start Time *</label>
            <input 
              type="time" 
              v-model="form.start_time"
              class="form-control"
              :class="{ error: !form.start_time && formSubmitted }"
              required
            />
            <div v-if="!form.start_time && formSubmitted" class="error-message">
              Start time is required
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">End Time *</label>
            <input 
              type="time" 
              v-model="form.end_time"
              class="form-control"
              :class="{ error: !isValidEndTime && formSubmitted }"
              required
            />
            <div v-if="!isValidEndTime && formSubmitted" class="error-message">
              End time must be after start time
            </div>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">
            <input 
              type="checkbox" 
              v-model="form.is_active"
              class="checkbox"
            />
            Active Working Hours
          </label>
        </div>

        <div v-if="form.start_time && form.end_time && isValidEndTime" class="preview">
          <h4>Preview</h4>
          <p>
            <strong>{{ getDayName(form.day_of_week) }}:</strong> 
            {{ formatTime(form.start_time) }} - {{ formatTime(form.end_time) }}
            <span class="status" :class="{ active: form.is_active }">
              {{ form.is_active ? 'Active' : 'Inactive' }}
            </span>
          </p>
        </div>

        <div class="modal-actions">
          <button type="button" @click="$emit('close')" class="btn btn-secondary">
            Cancel
          </button>
          <button 
            type="submit" 
            class="btn btn-primary"
            :disabled="loading"
          >
            <span v-if="loading" class="loading"></span>
            {{ loading ? 'Saving...' : (isEditing ? 'Update Working Hours' : 'Create Working Hours') }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import { getDaysOfWeek } from '@/utils/dateUtils'
import { formatTime } from '@/utils/dateUtils'

const props = defineProps({
  workingHour: {
    type: Object,
    default: null
  },
  loading: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['close', 'save'])

const daysOfWeek = getDaysOfWeek()

const form = ref({
  day_of_week: null,
  start_time: '',
  end_time: '',
  is_active: true
})

const formSubmitted = ref(false)

const isEditing = computed(() => props.workingHour !== null)

const isValidEndTime = computed(() => {
  if (!form.value.start_time || !form.value.end_time) return false
  return form.value.end_time > form.value.start_time
})

const isFormValid = computed(() => {
  return form.value.day_of_week !== null && 
         form.value.start_time && 
         form.value.end_time && 
         isValidEndTime.value
})

const getDayName = (dayOfWeek) => {
  const day = daysOfWeek.find(d => d.value === dayOfWeek)
  return day ? day.name : 'Unknown'
}

// Watch for workingHour prop changes (editing mode)
watch(() => props.workingHour, (newWorkingHour) => {
  if (newWorkingHour) {
    form.value = {
      day_of_week: newWorkingHour.day_of_week,
      start_time: newWorkingHour.start_time.substring(0, 5), // Remove seconds
      end_time: newWorkingHour.end_time.substring(0, 5), // Remove seconds
      is_active: newWorkingHour.is_active
    }
  } else {
    // Reset form for new working hour
    form.value = {
      day_of_week: null,
      start_time: '',
      end_time: '',
      is_active: true
    }
  }
}, { immediate: true })

const handleSubmit = () => {
  formSubmitted.value = true
  
  if (isFormValid.value) {
    emit('save', { ...form.value })
    formSubmitted.value = false
  }
}
</script>

<style scoped>
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  padding: 1rem;
}

.modal-content {
  background: white;
  border-radius: 10px;
  width: 100%;
  max-width: 500px;
  max-height: 90vh;
  overflow-y: auto;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 1px solid #e9ecef;
}

.modal-header h3 {
  margin: 0;
  color: #333;
}

.close-button {
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: #666;
  padding: 0;
  width: 30px;
  height: 30px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  transition: background-color 0.3s;
}

.close-button:hover {
  background-color: #f8f9fa;
}

form {
  padding: 1.5rem;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}

.checkbox {
  margin-right: 0.5rem;
  transform: scale(1.2);
}

.preview {
  margin-top: 1.5rem;
  padding: 1rem;
  background-color: #f8f9fa;
  border-radius: 6px;
  border-left: 4px solid #667eea;
}

.preview h4 {
  margin-bottom: 0.5rem;
  color: #333;
}

.preview p {
  margin: 0;
  color: #555;
}

.status {
  display: inline-block;
  margin-left: 1rem;
  padding: 0.25rem 0.75rem;
  border-radius: 15px;
  font-size: 0.8rem;
  background-color: #dc3545;
  color: white;
}

.status.active {
  background-color: #28a745;
}

.modal-actions {
  display: flex;
  gap: 1rem;
  justify-content: flex-end;
  padding-top: 1rem;
  border-top: 1px solid #e9ecef;
  margin-top: 1.5rem;
}

@media (max-width: 768px) {
  .form-row {
    grid-template-columns: 1fr;
  }
  
  .modal-actions {
    flex-direction: column;
  }
  
  .modal-actions .btn {
    width: 100%;
  }
}
</style>



