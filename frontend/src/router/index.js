import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const routes = [
  {
    path: '/login',
    name: 'Login',
    component: () => import('../components/Login.vue'),
    meta: { guest: true }
  },
  {
    path: '/register',
    name: 'Register',
    component: () => import('../components/Register.vue'),
    meta: { guest: true }
  },
  {
    path: '/perfil',
    name: 'Perfil',
    component: () => import('../components/PerfilUsuario.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/',
    name: 'Album',
    component: () => import('../components/AlbumCuaderno.vue'),
    meta: { requiresAuth: true }
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

router.beforeEach(async (to, from, next) => {
  const authStore = useAuthStore()

  if (to.meta.requiresAuth) {
    if (!authStore.isAuthenticated) {
      const verified = await authStore.verify()
      if (!verified) {
        authStore.logout()
        return next({ name: 'Login' })
      }
    }
    return next()
  }

  if (to.meta.guest && authStore.isAuthenticated) {
    return next({ name: 'Album' })
  }

  next()
})

export default router