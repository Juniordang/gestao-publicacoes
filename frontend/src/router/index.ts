import { createRouter, createWebHistory } from 'vue-router'
import LoginView from '@/views/LoginView.vue'
import PublicationsView from '@/views/PublicationsView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/login',
      name: 'login',
      component: LoginView,
    },

    {
      path: '/publications',
      name: 'publications',
      component: PublicationsView,
      meta: { requiresAuth: true },
    },
    {
      path: '/',
      redirect: '/publications',
    },
  ],
})

export default router
