import { defineStore } from 'pinia'
import api from '../services/api'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: localStorage.getItem('token') || null,
    loading: false
  }),

  getters: {
    isAuthenticated: (state) => !!state.token && !!state.user
  },

  actions: {
    async login(email, password) {
      this.loading = true
      try {
        const response = await api.post('/auth/login', { email, password })
        if (response.data.success) {
          this.token = response.data.token
          this.user = response.data.user
          localStorage.setItem('token', response.data.token)
          return { success: true }
        }
        return { success: false, error: 'Error al iniciar sesión' }
      } catch (error) {
        return {
          success: false,
          error: error.response?.data?.error || 'Error al iniciar sesión'
        }
      } finally {
        this.loading = false
      }
    },

    async register(nombre, email, password) {
      this.loading = true
      try {
        const response = await api.post('/auth/register', { nombre, email, password })
        if (response.data.success) {
          return { success: true, message: response.data.message }
        }
        return { success: false, error: 'Error al registrar' }
      } catch (error) {
        return {
          success: false,
          error: error.response?.data?.error || 'Error al registrar'
        }
      } finally {
        this.loading = false
      }
    },

    async verify() {
      try {
        const response = await api.get('/auth/verify')
        if (response.data.success) {
          this.user = response.data.user
          return true
        }
        return false
      } catch {
        return false
      }
    },

    logout() {
      this.token = null
      this.user = null
      localStorage.removeItem('token')
    }
  }
})