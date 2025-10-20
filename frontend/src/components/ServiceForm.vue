<template>
  <div class="modal-overlay" @click="$emit('close')">
    <div class="modal-content" @click.stop>
      <div class="modal-header">
        <h3>{{ isEditing ? 'Edit Service' : 'Add New Service' }}</h3>
        <button @click="$emit('close')" class="close-button">&times;</button>
      </div>

      <form @submit.prevent="handleSubmit">
        <div class="form-group">
          <label class="form-label">Service Name *</label>
          <input 
            type="text" 
            v-model="form.name"
            class="form-control"
            :class="{ error: !form.name && formSubmitted }"
            required
          />
          <div v-if="!form.name && formSubmitted" class="error-message">
            Service name is required
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea 
            v-model="form.description"
            class="form-control"
            rows="3"
            placeholder="Brief description of the service..."
          ></textarea>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Duration (minutes) *</label>
            <input 
              type="number" 
              v-model.number="form.duration_minutes"
              class="form-control"
              :class="{ error: !isValidDuration && formSubmitted }"
              min="15"
              max="480"
              required
            />
            <div v-if="!isValidDuration && formSubmitted" class="error-message">
              Duration must be between 15 and 480 minutes
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Price ($) *</label>
            <input 
              type="number" 
              v-model.number="form.price"
              class="form-control"
              :class="{ error: !isValidPrice && formSubmitted }"
              min="0"
              max="9999.99"
              step="0.01"
              required
            />
            <div v-if="!isValidPrice && formSubmitted" class="error-message">
              Price must be between $0 and $9999.99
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
            Active Service
          </label>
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
            {{ loading ? 'Saving...' : (isEditing ? 'Update Service' : 'Create Service') }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'

const props = defineProps({
  service: {
    type: Object,
    default: null
  },
  loading: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['close', 'save'])

const form = ref({
  name: '',
  description: '',
  duration_minutes: 30,
  price: 0,
  is_active: true
})

const formSubmitted = ref(false)

const isEditing = computed(() => props.service !== null)

const isValidDuration = computed(() => {
  return form.value.duration_minutes >= 15 && form.value.duration_minutes <= 480
})

const isValidPrice = computed(() => {
  return form.value.price >= 0 && form.value.price <= 9999.99
})

const isFormValid = computed(() => {
  return form.value.name && isValidDuration.value && isValidPrice.value
})

// Watch for service prop changes (editing mode)
watch(() => props.service, (newService) => {
  if (newService) {
    form.value = {
      name: newService.name,
      description: newService.description || '',
      duration_minutes: newService.duration_minutes,
      price: newService.price,
      is_active: newService.is_active
    }
  } else {
    // Reset form for new service
    form.value = {
      name: '',
      description: '',
      duration_minutes: 30,
      price: 0,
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



