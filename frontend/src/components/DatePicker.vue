<template>
  <div class="date-picker">
    <label class="form-label">Select Date</label>
    
    <div class="date-input-container">
      <input 
        type="text" 
        v-model="selectedDateString"
        @change="handleDateChange"
        @blur="handleDateChange"
        :min="minDate"
        :disabled="disabled"
        class="form-control"
        :class="{ error: !isValidDate && formSubmitted }"
        placeholder="YYYY-MM-DD"
        pattern="[0-9]{4}-[0-9]{2}-[0-9]{2}"
        required
      />
    </div>
    
    <div v-if="!isValidDate && formSubmitted" class="error-message">
      Please select a valid date
    </div>

    <!-- Calendar Grid -->
    <div v-if="showCalendar" class="calendar-view">
      <div class="calendar-header">
        <button @click="previousMonth" class="nav-button">&lt;</button>
        <h4>{{ currentMonthYear }}</h4>
        <button @click="nextMonth" class="nav-button">&gt;</button>
      </div>
      
      <div class="calendar-grid">
        <!-- Day headers -->
        <div class="calendar-weekdays">
          <div v-for="day in weekDays" :key="day" class="weekday">{{ day }}</div>
        </div>
        
        <!-- Calendar days -->
        <div class="calendar-days">
          <button 
            v-for="date in calendarDates" 
            :key="date.toISOString()"
            @click="selectDate(date)"
            class="calendar-date-button"
            :class="{ 
              active: isSameDate(date, modelValue),
              disabled: !isDateAvailable(date),
              today: isTodayDate(date),
              'other-month': !isCurrentMonth(date)
            }"
            :disabled="!isDateAvailable(date)"
          >
            {{ date.getDate() }}
          </button>
        </div>
      </div>
    </div>

    <!-- Selected Date Info -->
    <div v-if="modelValue" class="selected-date-info">
      <p><strong>Selected:</strong> {{ formatSelectedDate() }}</p>
      <div v-if="loading" class="loading-indicator">
        <div class="loading-spinner"></div>
        <span>Loading available times...</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { 
  format, 
  isSameDay, 
  isToday, 
  isPast, 
  addDays,
  startOfWeek,
  parseISO
} from 'date-fns'

const props = defineProps({
  modelValue: {
    type: Date,
    default: null
  },
  disabled: {
    type: Boolean,
    default: false
  },
  formSubmitted: {
    type: Boolean,
    default: false
  },
  showCalendar: {
    type: Boolean,
    default: true
  },
  loading: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['update:modelValue'])

const selectedDateString = ref('')
const currentMonth = ref(new Date())
const weekDays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']

const minDate = computed(() => {
  return format(new Date(), 'yyyy-MM-dd')
})

const currentMonthYear = computed(() => {
  return format(currentMonth.value, 'MMMM yyyy')
})

const calendarDates = computed(() => {
  const year = currentMonth.value.getFullYear()
  const month = currentMonth.value.getMonth()
  
  // Get first day of month and first day of week
  const firstDay = new Date(year, month, 1)
  const lastDay = new Date(year, month + 1, 0)
  const startDate = startOfWeek(firstDay, { weekStartsOn: 0 }) // Start week on Sunday
  
  const dates = []
  const currentDate = new Date(startDate)
  
  // Generate 42 days (6 weeks) to fill the calendar grid
  for (let i = 0; i < 42; i++) {
    dates.push(new Date(currentDate))
    currentDate.setDate(currentDate.getDate() + 1)
  }
  
  return dates
})

const isValidDate = computed(() => {
  return props.modelValue !== null && !isPast(props.modelValue)
})

const handleDateChange = () => {
  if (selectedDateString.value) {
    // Validate the date format (YYYY-MM-DD)
    const dateRegex = /^\d{4}-\d{2}-\d{2}$/
    if (dateRegex.test(selectedDateString.value)) {
      const date = parseISO(selectedDateString.value)
      if (!isNaN(date.getTime())) {
        emit('update:modelValue', date)
      }
    }
  } else {
    emit('update:modelValue', null)
  }
}

const selectDate = (date) => {
  if (isDateAvailable(date)) {
    emit('update:modelValue', date)
    selectedDateString.value = format(date, 'yyyy-MM-dd')
  }
}

const previousMonth = () => {
  currentMonth.value = new Date(currentMonth.value.getFullYear(), currentMonth.value.getMonth() - 1, 1)
}

const nextMonth = () => {
  currentMonth.value = new Date(currentMonth.value.getFullYear(), currentMonth.value.getMonth() + 1, 1)
}

const isCurrentMonth = (date) => {
  return date.getMonth() === currentMonth.value.getMonth() && 
         date.getFullYear() === currentMonth.value.getFullYear()
}


const isDateAvailable = (date) => {
  return !isPast(date) || isToday(date)
}

const isSameDate = (date1, date2) => {
  if (!date1 || !date2) return false
  return isSameDay(date1, date2)
}

const isTodayDate = (date) => {
  return isToday(date)
}


const formatSelectedDate = () => {
  if (!props.modelValue) return ''
  return format(props.modelValue, 'yyyy-MM-dd')
}

// Watch for external changes to modelValue
watch(() => props.modelValue, (newValue) => {
  if (newValue) {
    selectedDateString.value = format(newValue, 'yyyy-MM-dd')
  } else {
    selectedDateString.value = ''
  }
}, { immediate: true })

</script>

<style scoped>
.date-picker {
  margin-bottom: 1.5rem;
}

.date-input-container {
  margin-bottom: 1rem;
}

.week-view {
  margin-top: 1.5rem;
  padding-top: 1.5rem;
  border-top: 1px solid #e9ecef;
}

.week-view h4 {
  margin-bottom: 1rem;
  color: #333;
  font-size: 1rem;
}

.week-dates {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 0.5rem;
}

.date-button {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 0.75rem 0.5rem;
  border: 2px solid #e9ecef;
  border-radius: 8px;
  background-color: white;
  cursor: pointer;
  transition: all 0.3s ease;
  min-height: 70px;
}

.date-button:hover:not(.disabled) {
  border-color: #667eea;
  transform: translateY(-2px);
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.1);
}

.date-button.active {
  border-color: #667eea;
  background-color: rgba(102, 126, 234, 0.1);
  color: #667eea;
}

.date-button.disabled {
  opacity: 0.5;
  cursor: not-allowed;
  background-color: #f8f9fa;
}

.date-button.today {
  border-color: #28a745;
}

.day-name {
  font-size: 0.75rem;
  font-weight: 500;
  margin-bottom: 0.25rem;
  color: #666;
}

.date-button.active .day-name,
.date-button.today .day-name {
  color: inherit;
}

.day-number {
  font-size: 1.1rem;
  font-weight: bold;
}

.selected-date-info {
  margin-top: 1rem;
  padding: 1rem;
  background-color: #f8f9fa;
  border-radius: 6px;
  border-left: 4px solid #667eea;
}

.selected-date-info p {
  margin: 0;
  color: #333;
}

.loading-indicator {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  margin-top: 0.5rem;
  padding: 0.5rem;
  background: rgba(102, 126, 234, 0.1);
  border-radius: 4px;
  font-size: 0.9rem;
  color: #667eea;
}

.loading-spinner {
  width: 16px;
  height: 16px;
  border: 2px solid #e3e3e3;
  border-top: 2px solid #667eea;
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

/* Calendar Grid Styles */
.calendar-view {
  margin-top: 1rem;
}

.calendar-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 1rem;
  padding: 0 0.5rem;
}

.calendar-header h4 {
  margin: 0;
  font-size: 1.1rem;
  font-weight: 600;
  color: #333;
}

.nav-button {
  background: #667eea;
  color: white;
  border: none;
  border-radius: 50%;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  font-size: 1rem;
  font-weight: bold;
  transition: all 0.2s ease;
}

.nav-button:hover {
  background: #5a67d8;
  transform: scale(1.05);
}

.calendar-grid {
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  overflow: hidden;
  background: white;
}

.calendar-weekdays {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  background: #f7fafc;
  border-bottom: 1px solid #e2e8f0;
}

.weekday {
  padding: 0.75rem 0.5rem;
  text-align: center;
  font-size: 0.8rem;
  font-weight: 600;
  color: #4a5568;
  border-right: 1px solid #e2e8f0;
}

.weekday:last-child {
  border-right: none;
}

.calendar-days {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
}

.calendar-date-button {
  background: white;
  border: none;
  border-right: 1px solid #e2e8f0;
  border-bottom: 1px solid #e2e8f0;
  padding: 0.75rem 0.5rem;
  cursor: pointer;
  font-size: 0.9rem;
  font-weight: 500;
  color: #2d3748;
  transition: all 0.2s ease;
  min-height: 44px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.calendar-date-button:nth-child(7n) {
  border-right: none;
}

.calendar-date-button:hover:not(.disabled) {
  background: #f7fafc;
  color: #667eea;
}

.calendar-date-button.active {
  background: #667eea;
  color: white;
  font-weight: 600;
}

.calendar-date-button.today {
  background: #e6fffa;
  color: #38b2ac;
  font-weight: 600;
}

.calendar-date-button.today.active {
  background: #667eea;
  color: white;
}

.calendar-date-button.disabled {
  background: #f7fafc;
  color: #a0aec0;
  cursor: not-allowed;
  opacity: 0.6;
}

.calendar-date-button.other-month {
  color: #a0aec0;
  background: #fafafa;
}

.calendar-date-button.other-month:hover {
  background: #f0f0f0;
}

@media (max-width: 768px) {
  .calendar-date-button {
    padding: 0.5rem 0.25rem;
    min-height: 40px;
    font-size: 0.8rem;
  }
  
  .weekday {
    padding: 0.5rem 0.25rem;
    font-size: 0.75rem;
  }
  
  .calendar-header h4 {
    font-size: 1rem;
  }
  
  .nav-button {
    width: 28px;
    height: 28px;
    font-size: 0.9rem;
  }
}
</style>
