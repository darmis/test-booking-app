import { createRouter, createWebHistory } from 'vue-router'
import BookingView from '@/views/BookingView.vue'
import AdminView from '@/views/AdminView.vue'
import BookingTestView from '@/views/BookingTestView.vue'

const routes = [
  {
    path: '/',
    name: 'booking',
    component: BookingView
  },
  {
    path: '/admin',
    name: 'admin',
    component: AdminView
  },
  {
    path: '/test',
    name: 'booking-test',
    component: BookingTestView
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router



