import { format, addDays, startOfWeek, endOfWeek, isSameDay, isToday, isPast, parseISO } from 'date-fns'

export const formatDate = (date, formatString = 'yyyy-MM-dd') => {
  return format(date, formatString)
}

export const formatDateForAPI = (date) => {
  return date.getFullYear() + '-' + 
    String(date.getMonth() + 1).padStart(2, '0') + '-' + 
    String(date.getDate()).padStart(2, '0')
}

export const formatTime = (time) => {
  if (typeof time === 'string') {
    const [hours, minutes] = time.split(':')
    const date = new Date()
    date.setHours(parseInt(hours), parseInt(minutes))
    return format(date, 'h:mm a')
  }
  return format(time, 'h:mm a')
}

export const generateWeekDates = (startDate = new Date()) => {
  const start = startOfWeek(startDate, { weekStartsOn: 1 })
  const dates = []
  
  for (let i = 0; i < 7; i++) {
    dates.push(addDays(start, i))
  }
  
  return dates
}

export const isDateAvailable = (date) => {
  return !isPast(date) || isToday(date)
}

export const getDayName = (date) => {
  return format(date, 'EEEE')
}

export const getShortDayName = (date) => {
  return format(date, 'EEE')
}

export const isWeekend = (date) => {
  const day = date.getDay()
  return day === 0 || day === 6
}

export const getDaysOfWeek = () => {
  return [
    { value: 0, name: 'Sunday', short: 'Sun' },
    { value: 1, name: 'Monday', short: 'Mon' },
    { value: 2, name: 'Tuesday', short: 'Tue' },
    { value: 3, name: 'Wednesday', short: 'Wed' },
    { value: 4, name: 'Thursday', short: 'Thu' },
    { value: 5, name: 'Friday', short: 'Fri' },
    { value: 6, name: 'Saturday', short: 'Sat' }
  ]
}
