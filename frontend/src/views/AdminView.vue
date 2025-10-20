<template>
  <div class="admin-view">
    <div class="container">
      <div class="hero">
        <h1>Admin Panel</h1>
        <p>Manage services and working hours</p>
      </div>

      <!-- Error Messages -->
      <div v-if="error" class="alert alert-danger">
        {{ error }}
      </div>

      <div class="grid grid-2">
        <!-- Services Management -->
        <div class="card">
          <div class="card-header">
            <h2>Services Management</h2>
            <button @click="showServiceForm = true" class="btn btn-primary">
              Add New Service
            </button>
          </div>

          <div v-if="servicesStore.loading" class="text-center">
            <div class="loading"></div>
            <p>Loading services...</p>
          </div>

          <div v-else class="services-list">
            <div 
              v-for="service in servicesStore.services" 
              :key="service.id"
              class="service-item"
            >
              <div class="service-content">
                <h4>{{ service.name }}</h4>
                <p class="service-description">{{ service.description }}</p>
                <div class="service-details">
                  <span class="duration">{{ service.formatted_duration }}</span>
                  <span class="price">{{ service.formatted_price }}</span>
                  <span class="status" :class="{ active: service.is_active }">
                    {{ service.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </div>
              </div>
              <div class="service-actions">
                <button @click="editService(service)" class="btn btn-secondary btn-sm">
                  Edit
                </button>
                <button @click="deleteService(service.id)" class="btn btn-danger btn-sm">
                  Delete
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Working Hours Management -->
        <div class="card">
          <div class="card-header">
            <h2>Working Hours</h2>
            <button @click="showWorkingHourForm = true" class="btn btn-primary">
              Add Working Hours
            </button>
          </div>

          <div v-if="workingHoursStore.loading" class="text-center">
            <div class="loading"></div>
            <p>Loading working hours...</p>
          </div>

          <div v-else class="working-hours-list">
            <div 
              v-for="day in daysOfWeek" 
              :key="day.value"
              class="day-section"
            >
              <h4>{{ day.name }}</h4>
              <div class="working-hours-for-day">
                <div 
                  v-for="workingHour in getWorkingHoursForDay(day.value)" 
                  :key="workingHour.id"
                  class="working-hour-item"
                  :class="{ inactive: !workingHour.is_active }"
                >
                  <div class="time-range">
                    {{ formatTime(workingHour.start_time) }} - {{ formatTime(workingHour.end_time) }}
                  </div>
                  <div class="working-hour-actions">
                    <button @click="toggleWorkingHour(workingHour.id)" class="btn btn-sm">
                      {{ workingHour.is_active ? 'Deactivate' : 'Activate' }}
                    </button>
                    <button @click="editWorkingHour(workingHour)" class="btn btn-secondary btn-sm">
                      Edit
                    </button>
                    <button @click="deleteWorkingHour(workingHour.id)" class="btn btn-danger btn-sm">
                      Delete
                    </button>
                  </div>
                </div>
                <div v-if="getWorkingHoursForDay(day.value).length === 0" class="no-hours">
                  No working hours set
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Service Form Modal -->
      <ServiceForm 
        v-if="showServiceForm"
        :service="editingService"
        @close="closeServiceForm"
        @save="handleServiceSave"
      />

      <!-- Working Hour Form Modal -->
      <WorkingHourForm 
        v-if="showWorkingHourForm"
        :working-hour="editingWorkingHour"
        @close="closeWorkingHourForm"
        @save="handleWorkingHourSave"
      />
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useServicesStore } from '@/stores/services'
import { useWorkingHoursStore } from '@/stores/workingHours'
import { getDaysOfWeek } from '@/utils/dateUtils'
import { formatTime } from '@/utils/dateUtils'
import ServiceForm from '@/components/ServiceForm.vue'
import WorkingHourForm from '@/components/WorkingHourForm.vue'

const servicesStore = useServicesStore()
const workingHoursStore = useWorkingHoursStore()

const error = ref(null)
const showServiceForm = ref(false)
const showWorkingHourForm = ref(false)
const editingService = ref(null)
const editingWorkingHour = ref(null)

const daysOfWeek = getDaysOfWeek()

onMounted(async () => {
  await Promise.all([
    servicesStore.fetchServices(),
    workingHoursStore.fetchWorkingHours()
  ])
})

const getWorkingHoursForDay = (dayOfWeek) => {
  return workingHoursStore.getWorkingHoursForDay(dayOfWeek)
}

const editService = (service) => {
  editingService.value = service
  showServiceForm.value = true
}

const closeServiceForm = () => {
  showServiceForm.value = false
  editingService.value = null
}

const handleServiceSave = async (serviceData) => {
  try {
    if (editingService.value) {
      await servicesStore.updateService(editingService.value.id, serviceData)
    } else {
      await servicesStore.createService(serviceData)
    }
    closeServiceForm()
  } catch (err) {
    error.value = err.message || 'Failed to save service'
  }
}

const deleteService = async (id) => {
  if (confirm('Are you sure you want to delete this service?')) {
    try {
      await servicesStore.deleteService(id)
    } catch (err) {
      error.value = err.message || 'Failed to delete service'
    }
  }
}

const editWorkingHour = (workingHour) => {
  editingWorkingHour.value = workingHour
  showWorkingHourForm.value = true
}

const closeWorkingHourForm = () => {
  showWorkingHourForm.value = false
  editingWorkingHour.value = null
}

const handleWorkingHourSave = async (workingHourData) => {
  try {
    if (editingWorkingHour.value) {
      await workingHoursStore.updateWorkingHour(editingWorkingHour.value.id, workingHourData)
    } else {
      await workingHoursStore.createWorkingHour(workingHourData)
    }
    closeWorkingHourForm()
  } catch (err) {
    error.value = err.message || 'Failed to save working hour'
  }
}

const deleteWorkingHour = async (id) => {
  if (confirm('Are you sure you want to delete this working hour?')) {
    try {
      await workingHoursStore.deleteWorkingHour(id)
    } catch (err) {
      error.value = err.message || 'Failed to delete working hour'
    }
  }
}

const toggleWorkingHour = async (id) => {
  try {
    await workingHoursStore.toggleWorkingHour(id)
  } catch (err) {
    error.value = err.message || 'Failed to toggle working hour'
  }
}
</script>

<style scoped>
.admin-view {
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

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
  padding-bottom: 1rem;
  border-bottom: 1px solid #e9ecef;
}

.card-header h2 {
  margin: 0;
  color: #333;
}

.services-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.service-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.5rem;
  border: 1px solid #e9ecef;
  border-radius: 8px;
  background-color: #f8f9fa;
}

.service-content h4 {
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
  gap: 1rem;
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

.status {
  padding: 0.25rem 0.75rem;
  border-radius: 15px;
  font-size: 0.8rem;
  background-color: #dc3545;
  color: white;
}

.status.active {
  background-color: #28a745;
}

.service-actions {
  display: flex;
  gap: 0.5rem;
}

.btn-sm {
  padding: 0.5rem 1rem;
  font-size: 0.875rem;
}

.working-hours-list {
  display: flex;
  flex-direction: column;
  gap: 2rem;
}

.day-section h4 {
  margin-bottom: 1rem;
  color: #333;
  padding-bottom: 0.5rem;
  border-bottom: 1px solid #e9ecef;
}

.working-hours-for-day {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.working-hour-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem;
  border: 1px solid #e9ecef;
  border-radius: 6px;
  background-color: #f8f9fa;
}

.working-hour-item.inactive {
  opacity: 0.6;
  background-color: #f1f3f4;
}

.time-range {
  font-weight: 500;
  color: #333;
}

.working-hour-actions {
  display: flex;
  gap: 0.5rem;
}

.no-hours {
  color: #6c757d;
  font-style: italic;
  padding: 1rem;
  text-align: center;
  background-color: #f8f9fa;
  border: 1px dashed #dee2e6;
  border-radius: 6px;
}

@media (max-width: 768px) {
  .card-header {
    flex-direction: column;
    gap: 1rem;
    align-items: stretch;
  }
  
  .service-item {
    flex-direction: column;
    gap: 1rem;
    align-items: stretch;
  }
  
  .service-details {
    flex-wrap: wrap;
  }
  
  .working-hour-item {
    flex-direction: column;
    gap: 1rem;
    align-items: stretch;
  }
  
  .working-hour-actions {
    justify-content: center;
  }
}
</style>



